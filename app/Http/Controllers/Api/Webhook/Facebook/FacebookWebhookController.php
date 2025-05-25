<?php

namespace App\Http\Controllers\Api\Webhook\Facebook;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessFbAutoReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FacebookWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $verify_token = env('FACEBOOK_VERIFY_TOKEN', '123456789');
        Log::info('get all data', ['all' => $request->all()]);
        if ($request->get('hub_mode') === 'subscribe' && $request->get('hub_verify_token') === $verify_token) {
            
            return response($request->get('hub_challenge'), 200);
        }
        if ($request->isMethod('post') && $request->has('entry')) {
            if (!isset($request['entry'])) {
                return response()->json(['message' => 'Invalid webhook data'], 400);
            }
            foreach ($request['entry'] as $entry) {
                
                Log::info('Facebook Webhook Entry', ['entry' => $entry]);
                ProcessFbAutoReply::dispatch($entry)->onQueue('facebook_comments');
                
            }
    
            return response('Webhook received and processed', 200);
        }

        return response()->json(['error' => 'Invalid verification token'], 403);
    }
}
