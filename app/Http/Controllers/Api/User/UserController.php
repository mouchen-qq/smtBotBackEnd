<?php

namespace App\Http\Controllers\Api\User;

use App\Models\User;
use App\Services\App\User\UserService;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{ 
    protected $service;

    public function __construct(UserService $service)
    {   
        $this->service = $service;
    }

    public function fb_pages_list(Request $request){

        $user = $request->user();
        
        $hasFacebook = $user->userProviders()->where('provider', 'facebook')->exists();

        if (!$hasFacebook) {
           return response()->json([
                'status' => false,
                'message' => __('connect you facebook account first')
            ], 400);
        }

        $access_token = $user->userProviders()->where('provider', 'facebook')->first()->provider_token;

        $facebookApi = new FacebookGraphAPI();

        $endpointData = [
            'fields' => 'id,name,picture,access_token',
            'access_token' => $access_token,
            'limit' => 20
        ];
        if (!empty($request->next)) {
            $endpointData = array_merge($endpointData, ['after' => $request->next]);
        }

        $userData = $facebookApi->connectToFacebook('/me/accounts', $endpointData);
        
        if (isset($userData['data']) && !empty($userData['data'])) {
            $pages = [];

            foreach ($userData['data'] as $item) {
                $pages[] = [        
                    'id' => $item['id'],
                    'name' => $item['name'],
                    'image' => $item['picture']['data']['url'],
                    'connected' => $user->accounts()->where('page_id', $item['id'])->exists()
                ];
            }

            return response()->json([
                'status' => true,
                'fbPages' => $pages,
                'paging' => $userData['paging']['cursors'] ?? null
            ]);
        }

        return response()->json([
            'status' => true,
            'fbPages' => [],
            'paging' => null
        ]);
        

    }

}
