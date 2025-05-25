<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\Role;
use App\Models\User;
use App\Models\UserProvider;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SocialController extends Controller
{ 

    public function facebook(Request $request)
    {   
        $access_token = $request->token;

        $facebookApi = new FacebookGraphAPI();
        
        $getNewAccessToken = $facebookApi->connectToFacebook('oauth/access_token', [
            'client_id' => config('services.facebook.client_id'),
            'client_secret' => config('services.facebook.client_secret'),
            'grant_type' => 'fb_exchange_token',
            'fb_exchange_token' => $access_token,
        ]);

        if (!isset($getNewAccessToken['access_token'])) {
            return response()->json([
                'status' => false,
                'message' => __('somting went wrong')
            ], 400);
        }

        $access_token = $getNewAccessToken['access_token'];

        $userInfo = $facebookApi->connectToFacebook('me', [
            'fields' => 'id,name,email',
            'access_token' => $access_token,
        ]);

        if (!isset($userInfo['id'])) {
            return response()->json([
                'status' => false,
                'message' => __('Unable to authenticate with Facebook.')
            ], 400);
        }

        $facebook_id = $userInfo['id'] ?? '';
        $email = $userInfo['email'] ?? null;

        if (empty($facebook_id)) {
            return response()->json([
                'status' => false,
                'message' => __('Invalid Facebook response.')
            ], 400);
        }

        if (!$email) {
            $email = time() . '@example.com';
        }

        $userProvider = UserProvider::where('provider_id', $facebook_id)
            ->where('provider', 'facebook')
            ->first();

        if ($userProvider) {
            $user = $userProvider->user;
        } else {
            $user = User::where('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name'        => $userInfo['name'],
                    'email'       => $email,
                    'password'    => Hash::make($facebook_id.time()),
                ]);
        
                $user->assignRole(Role::CUSTOMER);
            }
        
        }

        $user->userProviders()->updateOrCreate(
            [
                'provider_id' => $facebook_id,
                'provider' => 'facebook'
            ],
            [
                'provider_token' => $access_token,
                'expires_at' => now()->addMonths(2)
            ]
        );

        return response()->json([
            'token' => $user->createToken('auth_token')->plainTextToken,
            'role' => $user->getRoleNames()->first()
        ]);
    }


}
