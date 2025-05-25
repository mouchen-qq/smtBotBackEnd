<?php

namespace App\Http\Controllers\Api\Account;

use App\Filters\Accounts\AccountFilter;
use App\Models\Account;
use App\Services\App\Account\AccountService;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class AccountController extends Controller
{ 
    protected $service;
    protected $filter;

    public function __construct(AccountService $service, AccountFilter $filter)
    {   
        $this->service = $service;
        $this->filter = $filter;
    } 

    public function index(Request $request)
    {
        $user = $request->user();

        $accounts = Account::where('user_id', $user->id)
                        ->filter($this->filter)
                        ->latest()
                        ->paginate();

        $data = $accounts->map(function($account) use ($user){

            $facebookApi = new FacebookGraphAPI();

            $access_token = $user->userProviders()->where('provider', 'facebook')->first()->provider_token;
            $pageInfo = $facebookApi->connectToFacebook($account->page_id, [
                'fields' => 'id,picture,access_token',
                'access_token' => $access_token,
            ]);
            
            return [
                'tracking' =>  $account->tracking,
                'title' =>  $account->title,
                'type' =>  $account->type,
                'page_id' =>  $account->page_id,
                'page_name' =>  $account->page_name,
                'is_favorite' =>  $account->is_favorite,
                'image' =>  $pageInfo['picture']['data']['url'] ?? asset('assets/images/default_avatar.png'),
                'created_at' => $account->created_at->format('Y-m-d'),
            ];
        });
    
        return [
            'has_accounts' => $user->accounts->isNotEmpty(),
            'total' => $accounts->total(),
            'data' => $data,
            'current_page' => $accounts->currentPage(),
            'last_page' => $accounts->lastPage(),
            'per_page' => $accounts->perPage(),
            'from' => $accounts->firstItem(),
            'to' => $accounts->lastItem(),
        ];
    }

    public function show(Request $request, $tracking)
    {
        $user = $request->user();
        $account = Account::where('tracking',$tracking)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }
        
        $facebookApi = new FacebookGraphAPI();

        $access_token = $user->userProviders()->where('provider', 'facebook')->first()->provider_token;
        $pageInfo = $facebookApi->connectToFacebook($account->page_id, [
            'fields' => 'id,picture,access_token',
            'access_token' => $access_token,
        ]);

       

        return response()->json([
            'status' => true,
            'data' => [
                'tracking' =>  $account->tracking,
                'title' =>  $account->title,
                'type' =>  $account->type,
                'page_id' =>  $account->page_id,
                'page_name' =>  $account->page_name,
                'image' =>  $pageInfo['picture']['data']['url'] ?? asset('assets/images/default_account_image.png'),
                'created_at' => $account->created_at->format('Y-m-d'),
            ]
        ]);
    }

    public function newFbAccount(Request $request)
    {
        $user = $request->user();

        $page_id = $request->id;

        if ($user->accounts()->where('page_id', $page_id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => __('page already connected')
            ], 400);
        }

        try {

            $facebookApi = new FacebookGraphAPI();

            $access_token = $user->userProviders()->where('provider', 'facebook')->first()->provider_token;
            $pageInfo = $facebookApi->connectToFacebook($page_id, [
                'fields' => 'id,name,access_token',
                'access_token' => $access_token,
            ]); 

            if (!$pageInfo || !isset($pageInfo['name'])) {
                return response()->json([
                    'status' => false,
                    'message' => __('something_wrong')
                ], 400);
            }

            //Subscribe to page
            $subLink = $page_id.'/subscribed_apps';
            $facebookApi->connectToFacebook($subLink, [
                'subscribed_fields' => 'feed',
                'access_token' => $access_token,
            ], 'POST');

            $user->accounts()->create([
                'tracking' => 'fb'.$page_id,
                'title' => $pageInfo['name'],
                'type' => 'facebook',
                'page_id' => $page_id,
                'page_name' => $pageInfo['name'],
                'page_token' => $pageInfo['access_token'],
                'status' => 'connected'
                
            ]);

            return response()->json([
                'status' => true,
                'message' => __('Account created successfully')
            ]);
        } catch (\Throwable $th) {
            Log::error('Error fetching page info to create new account:', ['error' => $th->getMessage()]);

            return response()->json([
                'status' => false,
                'message' => __('someting_wrong')
            ], 400);
        }
        

    }
    
    public function delete(Request $request, $id)
    {
        $user = $request->user();
        $account = $user->accounts()->where('tracking',$id)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }

        if ($account->user_id != $user->id) {
            return response()->json([
                'status' => false,
                'message' => __('unauthorized')
            ], 403);
        }

        $account->delete();

        return response()->json([
            'status' => true,
            'message' => __('Account deleted successfully')
        ]);
    }

}
