<?php

namespace App\Http\Resources;

use App\Models\UserToken;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin UserToken */
class UserTokenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'token' => $this->token,
            'is_used' => $this->is_used,
            'created_at' => $this->created_at,
            'expires_at' => $this->expires_at,
            'type' => $this->type,

            'user_id' => $this->user_id,
        ];
    }
}
