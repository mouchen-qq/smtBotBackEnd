<?php

namespace App\Http\Controllers\Api\FbAutoReply;

use App\Models\FbAutoReply;
use App\Models\FbAutoReplyKeyword;
use App\Models\FbAutoReplyPost;
use App\Models\FbAutoReplyReply;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use App\Services\Core\Facebook\FacebookApiService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class FbAutoReplyController extends Controller
{ 
    protected $service;
    protected $filter;
    protected $facebookService;

    public function __construct(FacebookApiService $facebookService)
    {   
        $this->facebookService = $facebookService;
    }

    public function index(Request $request)
    {

        
    }

    public function newFbAutoReply(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'post_replies' => 'required|in:all,specific',
            'comment_replies' => 'required|in:all,specific',
            'posts' => 'array',
            'keywords' => 'array',
            'replies' => 'array',
        ]);

        $user = $request->user();

        $autoReply = FbAutoReply::create($request->only(['name', 'post_replies', 'comment_replies', 'active']));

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

        if (!empty($request->replies)) {
            foreach ($request->replies as $reply) {
                FbAutoReplyReply::create(['fb_auto_reply_id' => $autoReply->id, 'reply_text' => $reply]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => __('Auto-reply created successfully')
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
