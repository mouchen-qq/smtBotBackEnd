<?php

namespace App\Http\Controllers\Api\FbAutoReply;

use App\Filters\FbAutoReply\FbAutoReplyFilter;
use App\Models\FbAutoReply;
use App\Models\FbAutoReplyKeyword;
use App\Models\FbAutoReplyPost;
use App\Models\FbAutoReplyReply;
use App\Models\FbAutoReplySetting;
use App\Services\Core\Facebook\FacebookApiService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class FbAutoReplyController extends Controller
{ 
    protected $service;
    protected $filter;
    protected $facebookService;
    protected $fbAutoReplyFilter;

    public function __construct(FacebookApiService $facebookService,FbAutoReplyFilter $fbAutoReplyFilter)
    {   
        $this->facebookService = $facebookService;
        $this->fbAutoReplyFilter = $fbAutoReplyFilter;
    }

    public function index(Request $request, $tracking)
    {
        $user = $request->user();
        $account = $user->accounts()->where('tracking', $tracking)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }

        $automations = FbAutoReply::where('user_id', $user->id)
            ->filter($this->fbAutoReplyFilter)
            ->where('account_id', $account->id)
            ->with(['posts', 'keywords', 'replies'])
            ->latest()
            ->paginate();

        $data = $automations->map(function($automation) use ($user){

            return [
                'id' => $automation->id,
                'tracking' => $automation->account->tracking,
                'name' =>  $automation->name,
                'active' =>  $automation->active,
                'posts' =>  $automation->post_replies == 'all' ? __('All posts') : $automation->posts->count() . ' ' . __('posts'),
                'created_at' => $automation->created_at->format('d M Y'),
            ];
        });
    
        return [
            'has_automations' => $account->fbAutoReplies->isNotEmpty(),
            'total' => $automations->total(),
            'data' => $data,
            'current_page' => $automations->currentPage(),
            'last_page' => $automations->lastPage(),
            'per_page' => $automations->perPage(),
            'from' => $automations->firstItem(),
            'to' => $automations->lastItem(),
        ];
    }

    public function create(Request $request, $tracking)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'post_replies' => 'required|in:all,specific',
            'comment_replies' => 'required|in:all,specific',
            'posts' => 'nullable|array',
            'keywords' => 'nullable|array',
            'replies' => 'nullable|array',
        ]);
        
        $user = $request->user();
        $account = $user->accounts()->where('tracking', $tracking)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }

        $autoReply = $account->fbAutoReplies()->create([
            'user_id' => $user->id,
            'name' => $request->name,
            'post_replies' => $request->post_replies,
            'comment_replies' => $request->comment_replies,
            'like_comment' => $request->like_comment,
            'enable_replies' => $request->enable_replies,
            'delay_between_replies' => $request->delay_between_replies['enabled'] ?? false,
            'delay_between_replies_value' => $request->delay_between_replies['value'] ?? false,
            'delay_between_replies_selected' => $request->delay_between_replies['selected'] ?? false,
        ]);

        if ($request->post_replies === 'specific' && !empty($request->posts)) {
            foreach ($request->posts as $post) {
                FbAutoReplyPost::create(['fb_auto_reply_id' => $autoReply->id, 'post_id' => $post]);
            }
        }

        if ($request->comment_replies === 'specific' && !empty($request->keywords)) {
            foreach ($request->keywords as $keyword) {
                FbAutoReplyKeyword::create(['fb_auto_reply_id' => $autoReply->id, 'keyword' => $keyword]);
            }
        }

        if (is_array($request->replies) && count($request->replies) > 0) {
            foreach ($request->replies as $reply) {
                if (!empty($reply)) {
                    FbAutoReplyReply::create(['fb_auto_reply_id' => $autoReply->id, 'reply_text' => $reply]);
                }
            }
        }

        if (!empty($request->settings)) {
            foreach ($request->settings as $key => $setting) {
                FbAutoReplySetting::create([
                        'fb_auto_reply_id' => $autoReply->id,
                        'key' => $key,
                        'value' => $setting
                    ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => __('Automation created successfully')
        ]);
        

    }

    public function show(Request $request, $tracking, $id)
    {
        $user = $request->user();

        $account = $user->accounts()->where('tracking', $tracking)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }

        $automation = $user->fbAutoReplies()
                            ->with(['posts', 'keywords', 'replies'])
                            ->where('account_id', $account->id)
                            ->find($id);

        if (!$automation) {
            return response()->json([
                'status' => false,
                'message' => __('automation not found')
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $automation->id,
                'tracking' => $automation->account->tracking,
                'name' =>  $automation->name,
                'active' =>  $automation->active,
                'post_replies' =>  $automation->post_replies,
                'comment_replies' =>  $automation->comment_replies,
                'like_comment' =>  $automation->like_comment,
                'enable_replies' =>  $automation->enable_replies,
                'delay_between_replies' =>  [
                    'enabled' => $automation->delay_between_replies,
                    'value' => $automation->delay_between_replies_value,
                    'selected' => $automation->delay_between_replies_selected,
                ],
                'posts' =>  $automation->posts->pluck('post_id')->toArray(),
                'keywords' =>  $automation->keywords->pluck('keyword')->toArray(),
                'replies' =>  $automation->replies->pluck('reply_text')->toArray(),
                'settings' =>  $automation->settings->pluck('value', 'key')->toArray(),
            ]
        ]);
    }

    public function update(Request $request, $tracking, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'post_replies' => 'required|in:all,specific',
            'comment_replies' => 'required|in:all,specific',
            'posts' => 'nullable|array',
            'keywords' => 'nullable|array',
            'replies' => 'nullable|array',
        ]);

        $user = $request->user();
        

        $account = $user->accounts()->where('tracking', $tracking)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('account not found')
            ], 404);
        }

        $autoReply = $account->fbAutoReplies()
                            ->find($id);

        if (!$autoReply) {
            return response()->json([
                'status' => false,
                'message' => __('item not found')
            ], 404);
        }

        $autoReply->update([
            'user_id' => $user->id,
            'name' => $request->name,
            'post_replies' => $request->post_replies,
            'comment_replies' => $request->comment_replies,
            'like_comment' => $request->like_comment,
            'enable_replies' => $request->enable_replies,
            'delay_between_replies' => $request->delay_between_replies['enabled'] ?? false,
            'delay_between_replies_value' => $request->delay_between_replies['value'] ?? null,
            'delay_between_replies_selected' => $request->delay_between_replies['selected'] ?? null,
        ]);

        FbAutoReplyPost::where('fb_auto_reply_id', $autoReply->id)->delete();
        if ($request->post_replies == 'specific' && !empty($request->posts)) {
            foreach ($request->posts as $post) {
                FbAutoReplyPost::create(['fb_auto_reply_id' => $autoReply->id, 'post_id' => $post]);
            }
        }

        FbAutoReplyKeyword::where('fb_auto_reply_id', $autoReply->id)->delete();
        if ($request->comment_replies === 'specific' && !empty($request->keywords)) {
            foreach ($request->keywords as $keyword) {
                FbAutoReplyKeyword::create(['fb_auto_reply_id' => $autoReply->id, 'keyword' => $keyword]);
            }
        }

        FbAutoReplyReply::where('fb_auto_reply_id', $autoReply->id)->delete();
        if (is_array($request->replies) && count($request->replies) > 0) {
            foreach ($request->replies as $reply) {
                if (!empty($reply)) {
                    FbAutoReplyReply::create(['fb_auto_reply_id' => $autoReply->id, 'reply_text' => $reply]);
                }
            }
        }

        FbAutoReplySetting::where('fb_auto_reply_id', $autoReply->id)->delete();
        if (!empty($request->settings)) {
            foreach ($request->settings as $key => $setting) {
                FbAutoReplySetting::create([
                        'fb_auto_reply_id' => $autoReply->id,
                        'key' => $key,
                        'value' => $setting
                    ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => __('Automation updated successfully')
        ]);
    }

     public function delete(Request $request, $id)
    {
        $user = $request->user();
        $automation = FbAutoReply::where('user_id', $user->id)->findOrFail($id);
     
        $automation->delete();

        return response()->json([
            'status' => true,
            'message' => __('Auto reply deleted successfully')
        ]);
    }

    public function updateActiveStatus(Request $request, $id)
    {
        $user = $request->user();
        $automation = FbAutoReply::where('user_id', $user->id)->findOrFail($id);

        $automation->update([
            'active' => !$automation->active
        ]);

        return response()->json([
            'status' => true,
            'message' => __('Auto reply updated successfully')
        ]);

    }

    public function getFbPosts(Request $request, $id)
    {
        $user = $request->user();

        $account = $user->accounts()->where('tracking', $id)->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => __('someting_wrong')
            ], 404);
        }
         
        return response()->json([
            'status' => true,
            'data' => $this->facebookService->getPosts($account->page_id, $account->page_token)
        ]);
    }
    

}
