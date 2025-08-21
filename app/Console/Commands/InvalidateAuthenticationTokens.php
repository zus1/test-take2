<?php

namespace App\Console\Commands;

use App\Repositories\UserRepository;
use App\Repositories\UserTokenRepository;
use Illuminate\Console\Command;

class InvalidateAuthenticationTokens extends Command
{
    public function __construct(
        private UserRepository $userRepository,
        private UserTokenRepository $userTokenRepository,
    ) {
        parent::__construct();
    }

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:invalidate-authentication-tokens {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Invalidate all users access and refresh tokens';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $user = $this->userRepository->findByEmail($this->argument('email'));

        $invalidated = $this->userTokenRepository->invalidateTokens($user);

        if($invalidated > 0) {
            $this->line('Tokens invalidated successfully');
        } else {
            $this->line('Tokens not invalidated');
        }

        return Command::SUCCESS;
    }
}
