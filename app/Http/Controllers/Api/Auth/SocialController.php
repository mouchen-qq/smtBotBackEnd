<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\Role;
use App\Models\User;
use App\Models\UserProvider;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;

class SocialController extends Controller
{
    protected FacebookGraphAPI $facebookApi;
    
    public function __construct(FacebookGraphAPI $facebookApi)
    {
        $this->facebookApi = $facebookApi;
    }

    public function loginByFacebook(Request $request)
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        $accessToken = $this->exchangeToken($request->token);

        if (!$accessToken) {
            return $this->errorResponse('Unable to exchange token');
        }

        $userInfo = $this->getUserInfo($accessToken);
        
        if (!$userInfo) {
            return $this->errorResponse('Invalid Facebook response');
        }

        return $this->handleLogin($userInfo, $accessToken);
    }

    public function connectByFacebook(Request $request)
    {
        $user = $request->user();
        $request->validate([
            'token' => 'required|string'
        ]);

        $accessToken = $this->exchangeToken($request->token);

        if (!$accessToken) {
            return $this->errorResponse('Unable to exchange token');
        }

        $userInfo = $this->getUserInfo($accessToken);
        
        if (!$userInfo) {
            return $this->errorResponse('Invalid Facebook response');
        }

        return $this->handleConnection($user, $userInfo, $accessToken);
    }


    /**
     * Exchange short-lived token for long-lived token
     */
    protected function exchangeToken(string $token): ?string
    {
        $response = $this->facebookApi->connectToFacebook('oauth/access_token', [
            'client_id' => config('services.facebook.client_id'),
            'client_secret' => config('services.facebook.client_secret'),
            'grant_type' => 'fb_exchange_token',
            'fb_exchange_token' => $token,
        ]);

        logger()->debug('Facebook Token Exchange Response', ['response' => $response]);


        return $response['access_token'] ?? null;
    }

    /**
     * Get basic user info from Facebook
     */
    protected function getUserInfo(string $accessToken): ?array
    {
        $userInfo = $this->facebookApi->connectToFacebook('me', [
            'fields' => 'id,name,email',
            'access_token' => $accessToken,
        ]);

        return isset($userInfo['id']) ? $userInfo : null;
    }

    /**
     * Handle new user login
     */
    protected function handleLogin(array $userInfo, string $accessToken)
    {
        $user = $this->findOrCreateUser($userInfo);
        
        $this->updateOrCreateProvider($user, $userInfo['id'], $accessToken);

        return response()->json([
            'token' => $user->createToken('auth_token')->plainTextToken,
            'role' => $user->getRoleNames()->first()
        ]);
    }

    /**
     * Handle existing user connection
     */
    protected function handleConnection($user, array $userInfo, string $accessToken)
    {
        $existingProvider = UserProvider::where('provider', 'facebook')
            ->where('provider_id', $userInfo['id'])
            ->where('user_id', '!=', $user->id)
            ->first();

        if ($existingProvider) {
            return $this->errorResponse('This Facebook account is already connected to another user', 409);
        }

        $this->updateOrCreateProvider($user, $userInfo['id'], $accessToken);

        return response()->json([
            'status' => true,
            'message' => 'Facebook account connected successfully'
        ]);
    }

    /**
     * Find or create user account
     */
    protected function findOrCreateUser(array $userInfo): User
    {
        $email = $userInfo['email'] ?? time().'@facebook.example';

        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name' => $userInfo['name'],
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
            ]);
            
            $user->assignRole(Role::CUSTOMER);
        }

        return $user;
    }

    /**
     * Update or create provider record
     */
    protected function updateOrCreateProvider(User $user, string $providerId, string $accessToken): void
    {
        $user->userProviders()->updateOrCreate(
            [
                'provider_id' => $providerId,
                'provider' => 'facebook'
            ],
            [
                'provider_token' => $accessToken,
                'expires_at' => now()->addMonths(2)
            ]
        );
    }

    /**
     * Standard error response
     */
    protected function errorResponse(string $message, int $code = 400)
    {
        return response()->json([
            'status' => false,
            'message' => __($message)
        ], $code);
    }
}