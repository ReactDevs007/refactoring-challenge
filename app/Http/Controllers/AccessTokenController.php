<?php

namespace App\Http\Controllers;

use App\Repositories\AccessTokenRepository;
use App\Services\Permissions;
use Illuminate\Http\JsonResponse;

class AccessTokenController extends Controller
{
    public function __construct(
        private readonly AccessTokenRepository $tokenRepository
    ) {}

    public function checkPermission(string $token, string $permission): JsonResponse
    {
        $tokenData = $this->tokenRepository->findByToken($token);

        if (!$tokenData) {
            return response()->json([
                'has_permission' => false,
                'error' => 'Invalid token'
            ]);
        }

        $permissions = Permissions::fromString($tokenData->permissions);
        
        return response()->json([
            'has_permission' => $permissions->has($permission)
        ]);
    }
}
