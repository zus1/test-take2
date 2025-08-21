<?php

namespace App\Repositories;

use App\Constants\UserTokenConstrains;
use App\Models\User;
use App\Models\UserToken;
use App\Services\TokenGenerator;
use Carbon\Carbon;
use Symfony\Component\HttpKernel\Exception\HttpException;

class UserTokenRepository extends BaseRepository
{
    private const REFRESH_TOKEN_EXPIRE_MARGIN = 5;

    protected const MODEL = UserToken::class;

    public function __construct(
        private TokenGenerator $generator,
    ){
    }

    public function create(User $user, string $type): UserToken
    {
        $userToken = new UserToken();
        $userToken->user()->associate($user);
        $userToken->type = $type;
        $userToken->token = $this->generator->generateToken(UserTokenConstrains::getLength($type));
        $userToken->created_at = Carbon::now();
        $userToken->expires_at = Carbon::now()->addSEconds(UserTokenConstrains::getDuration($type));

        $userToken->save();

        return $userToken;
    }

    public function findByString(string $tokenString): UserToken
    {
        /** @var UserToken $userToken */
        $userToken = $this->firstOr404(['token' => $tokenString]);

        if($userToken->is_used === true) {
            throw new HttpException(400, 'Token already used');
        }
        if($userToken->expires_at <= Carbon::now()) {
            throw new HttpException(400, 'Token expired');
        }

        return $userToken;
    }

    public function markAsUsed(UserToken $userToken): UserToken
    {
        $userToken->is_used = true;
        $userToken->save();

        return $userToken;
    }

    public function issueNewRefreshToken(UserToken $refreshToken): UserToken
    {
        if(Carbon::now()->diffInDays(Carbon::parse($refreshToken->expires_at)) < 30 + self::REFRESH_TOKEN_EXPIRE_MARGIN) {
            $user = $refreshToken->user;

            return $this->create($user, UserTokenConstrains::TYPE_REFRESH_TOKEN);
        }

        return $refreshToken;
    }

    public function invalidateTokens(User $user): int #updated rows
    {
        $qb = $this->getBuilder();

        return $qb->whereRelation('user', 'id', $user->id)
            ->whereIn('type', [UserTokenConstrains::TYPE_ACCESS_TOKEN, UserTokenConstrains::TYPE_REFRESH_TOKEN])
            ->update(['is_used' => true]);
    }
}
