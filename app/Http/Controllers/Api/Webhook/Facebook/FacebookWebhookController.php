<?php

namespace App\Http\Controllers\Api\Webhook\Facebook;

use App\Http\Controllers\Controller;
use App\Jobs\Facebook\ProcessFbComment;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FacebookWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $verify_token = env('FACEBOOK_VERIFY_TOKEN', '123456789');

        if ($request->get('hub_mode') === 'subscribe' && $request->get('hub_verify_token') === $verify_token) {
            return response($request->get('hub_challenge'), 200);
        }
        if ($request->isMethod('post') && $request->has('entry')) {
            if (!isset($request['entry'])) {
                return response()->json(['message' => 'Invalid webhook data'], 400);
            }
            foreach ($request['entry'] as $entry) {
                $pageId = $entry['id'] ?? null;
                if ($pageId && Account::where('page_id', $pageId)->exists()) {//check first if we had the 
                    $this->facebookCommentHandle($entry);
                    //ProcessFbAutoReply::dispatch($entry)->onQueue('facebook_comments');//now start handle the data
                }else{
                    Log::error('No account found for page ID: ' . $pageId);
                }
            }
    
            return response('Webhook received and processed', 200);
        }

        return response()->json(['error' => 'Invalid verification token'], 403);
    }

    public function facebookCommentHandle($entry)
    {
        $pageId = $entry['id'] ?? null;
        
        if (!$pageId) return;

        $account = Account::where('page_id', $pageId)->first();
        if (!$account) { return; }
  
        foreach ($entry['changes'] as $change) {
            $value = $change['value'];
            if (!$this->isComment($value, $pageId)) {
                continue;
            }
            ProcessFbComment::dispatch($account->id, $value)->onQueue('facebook_comments');

        }
   
    }

    private function isComment($commentValue, $pageId)
    {
        if ($commentValue['verb'] !== 'add' || $commentValue['item'] !== 'comment') {
            return false;
        }

        $commenterId = $commentValue['from']['id'] ?? null;
        if ($commenterId === $pageId || empty($commenterId)) {
            return false;
        }

        return true;
    }
    
}
