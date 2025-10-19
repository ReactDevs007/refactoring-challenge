<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use stdClass;

class AccessTokenRepository
{
    public function findByToken(string $token): ?stdClass
    {
        return DB::table('access_tokens')
            ->where('token', $token)
            ->first();
    }
}
