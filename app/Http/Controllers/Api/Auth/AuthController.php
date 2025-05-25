<?php

namespace App\Http\Controllers\Api\Auth;

use App\Enums\Role;
use App\Models\User;
use App\Services\App\User\UserService;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{ 
    protected $service;

    public function __construct(UserService $service)
    {   
        $this->service = $service;
    }

    public function register(Request $request, User $user){

        $request->validate([
            'name'    => 'required|min:3',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        $user = $user->create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($user) {
            
            $role = [Role::CUSTOMER]; 
            $user->assignRole($role); 
            
            return response()->json([
                'token' => $user->createToken('auth_token')->plainTextToken,
                'role' => $user->getRoleNames()->first(),
                'message' => __('account created successfully'),
            ]);
        }

        return response()->json(['message' => 'Something is wrong!'] , 400);

    }

    public function access(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);
        
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(
                [
                    'status' => false,
                    'message' => __('auth_error_401'),
                ],
                404
            );
        }

        return response()->json([
            'token' => $user->createToken('auth_token')->plainTextToken,
            'role' => $user->getRoleNames()->first(),
            'name' => $user->name,
            'email' => $user->email,
            'image' => $user->avatar_url,
            'expires' => now()->addMonths(1),
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => __('No authenticated user')], 401);
        }

        $data = [ 
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar_url,
            'user_providers' => $user->userProviders()->select('provider', 'provider_id')->get(),
            'created_at' => $user->created_at->format('Y-m-d'),
        ];

        return response()->json($data);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        
        $user->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => __('Logged out')
        ]);
    }

    public function forgetPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not Found'], 404);
        }
        
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status == Password::RESET_LINK_SENT) {
            return response()->json(['message' => __('Password reset link sent to your email.')]);
        }else{
            return response()->json(['message' => __('Unable to send password reset link. Please try again.')], 400);
        }
    }
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $user = User::where('email', $request->email)->first();

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
     
                $user->save();
     
            }
        );
     
        return $status === Password::PASSWORD_RESET
                    ? response()->json(['message' => __('Password has been reset.')])
                    : response()->json(['message' => __('Unable to reset password.')], 400);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);
        
        $user = $request->user();

        if(!Hash::check($request->old_password, $user->password)){
            return response()->json(
                ['message' => __('Old password does not match'), 'success' => false],
                400
            );
        }

        $user->update([
            'password' => Hash::make($request->new_password),    
            'remember_token' => null
        ]);

        return response()->json(['message' => 'User info updated','success' => true]);

    }

}
