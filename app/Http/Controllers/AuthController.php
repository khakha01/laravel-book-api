<?php

namespace App\Http\Controllers;

use App\Enums\MemberStatus;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {

        $user = User::query()
                ->where('email', $request->get('email'))
                ->first();

        if(!$user){
            throw new NotFoundHttpException('User not found');
        }

        if(!Hash::check($request->get('password'), $user->password)) {
            throw new NotFoundHttpException('Password is correct');
        }

        $issueAt = time();
        $expiredAt = $issueAt + 60 * 60 * 24 * 365;
        $payload = [
            'sub' => $user->getKey(),
            'exp' => $expiredAt,
            'iat' => $issueAt,
        ];
        $authToken = JWT::encode($payload, config('app.key'), 'HS256');

        return $this->sendSuccessResponse([
            'auth_token' => $authToken,
            'token_type' => 'bearer',
            'expires' => $expiredAt,
            'user' => $this->formatUser($user),
        ]);
    }

    public function formatUser(User $user)
    {
        return [
            'id' => $user->getKey(),
            'email'=> $user->email,
            'name'=> $user->name,
        ];
    }
}
