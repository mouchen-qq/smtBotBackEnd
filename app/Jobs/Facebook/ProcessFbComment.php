<?php

namespace App\Jobs\Facebook;

use App\Models\Account;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;

class ProcessFbComment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3; // Example: Retry up to 3 times
    public $backoff = 60; // Example: Wait 60 seconds before retrying
    public $timeout = 120;

    public $accountId;
    public $commentData;
    public $facebookApi;

    public function __construct($accountId, array $commentData)
    {
        $this->accountId = $accountId;
        $this->commentData = $commentData;
        $this->facebookApi = new FacebookGraphAPI();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        try {
        
            Log::info('start job');
            $account = Account::find($this->accountId);
            if (!$account) return;
            
            $automation = $this->getAutomation($account, $this->commentData['post_id']);

            //  if (!$automation) continue;
            if (!$automation) {
                Log::info('ProcessFbAutoReply: No automation found for post or page.', [
                    'post_id' => $value['post_id'] ?? 'N/A',
                    //'page_id' => $facebookPageId
                ]);
                return;
            }

            if ($automation->delay_between_replies) {
                Log::info('with delay');
                $this->processWithDelay($automation); 
            } else {
                Log::info('with not');
                $this->processComment($automation); 
            }

        } catch (\Exception $e) {
             Log::error('ProcessFbAutoReply: Job failed.', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                if ($this->attempts() < $this->tries) {
                    $this->release($this->backoff); // Re-queue with backoff
                    return; // STOP further execution here
                }

                throw $e;
        }
        
    }

    private function processWithDelay($automation)
    {
        $lockKey = "fb_auto_reply_delay:{$automation->id}";
        $delaySeconds = $this->calculateDelaySeconds($automation);

        if (Redis::set($lockKey, 1, 'EX', $delaySeconds, 'NX')) {
            $this->processComment($automation);
        } else {
            $remainingTTL = Redis::ttl($lockKey);
            $releaseDelay = ($remainingTTL > 0) ? $remainingTTL : 5;

            Log::info('cooment: Redis lock active, re-queuing job with delay.', [
                'automation_id' => $automation->id,
                'comment_id' => $this->commentData['comment_id'] ?? 'N/A',
                'release_delay_seconds' => $releaseDelay
            ]);
            
            Log::info('make release');
            $this->release($releaseDelay);
            Log::info('after make realease');
        }
    }

    private function processComment($automation)
    {
        $value = $this->commentData;
        $postId = $value['post_id'];
        $parentId = $value['parent_id'];
        $comment_id = $value['comment_id'];
        $comment = $value['message'];

        //Process the comment
        //$automation = $this->getAutomation($account, $postId);//need search on this need update ithink
        $account = $automation->account;
        if ($automation) {
            
            //like comment first     
            if ($automation->like_comment) {
                $likeCommentUrl = $comment_id . '/likes';
                $this->facebookApi->connectToFacebook($likeCommentUrl, [
                    'access_token' => $account->page_token,
                ], 'POST');
            }
            //enbale reply to the comment
            $enable_comment_to_reply = $automation->settings()->where('key', 'enable_reply_to_reply')->first()?->value;
            if($parentId != $postId && $enable_comment_to_reply == 'false'){
                return;
            }   

            if ($automation->enable_replies && $automation->replies()->count() > 0) {
                //check if autoamtion has custom keywords
                if ($automation->comment_replies != 'all') {
                    $keywords = $automation->keywords()->pluck('keyword')->toArray();
                    if (count($keywords) > 0) {
                        $keywordFound = false;
                        foreach ($keywords as $keyword) {
                            if (stripos($comment, $keyword) !== false) {
                                $keywordFound = true;
                                break;
                            }
                        }
                        if (!$keywordFound) {
                            return;
                        }
                    }
                }
                
                $randomReply = $automation->replies->random()->reply_text;
                $replyCommentUrl = $comment_id . '/comments';
                $this->facebookApi->connectToFacebook($replyCommentUrl, [
                    'message' => $randomReply,
                    'access_token' => $account->page_token,
                ], 'POST');
                Log::info('comment sent !');
            }
        }
    }

    private function getAutomation($account, $postId)//ila null
    {
        return $account->fbAutoReplies()
                    ->isActive()
                    ->where(function ($query) use ($postId) {
                        $query->where('post_replies', 'all')
                        ->orWhereHas('posts', function ($query) use ($postId) {
                            $query->where('post_id', $postId);
                        });
                    })
                    ->first();
    }

    
    private function calculateDelaySeconds($automation)
    {
      
        return match($automation->delay_between_replies_selected) {
            'minutes' => $automation->delay_between_replies_value * 60,
            'hours'   => $automation->delay_between_replies_value * 3600,
            default   => $automation->delay_between_replies_value ?? 1,
        };
    }
     

    
}
