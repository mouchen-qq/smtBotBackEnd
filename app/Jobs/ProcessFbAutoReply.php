<?php

namespace App\Jobs;

use App\Models\Account;
use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessFbAutoReply implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $payload;
    public $facebookApi;

    /**
     * Create a new job instance.
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
        $this->facebookApi = new FacebookGraphAPI();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = $this->payload;

        $facebookPageId = $data['id'] ?? null;
        $account = Account::where('page_id', $facebookPageId)->first();

        if (!$account) {
            Log::error('No account found for page ID: ' . $facebookPageId);
            return;
        }

        foreach ($data['changes'] as $change) {
            $value = $change['value'];
            $from = $value['from']['id'] ?? null;
            if ($value['item'] === 'comment' && $value['verb'] === 'add' && $from != $facebookPageId) {// && ($value['post_id'] == $value['parent_id'])
                $this->processComment($value, $account);
            }
        }
        
        
    }

    private function processComment($value, $account)
    {
        
        $postId = $value['post_id'];
        $parentId = $value['parent_id'];
        $comment_id = $value['comment_id'];
        $comment = $value['message'];

        //Process the comment
        $automation = $this->getAutomation($account, $postId);//CHECK NEW UPDATE WE NEED EDIT THIS CHECK NOTION.so

        if ($automation) {
            //enbale reply to the comment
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
                
                
                $enable_comment_to_reply = $automation->settings()->where('key', 'enable_reply_to_reply')->first();
                if($parentId != $postId && $enable_comment_to_reply == 'false'){
                    return;
                }   

                //enable like comment     
                if ($automation->like_comment) {
                    $likeCommentUrl = $comment_id . '/likes';
                    $this->facebookApi->connectToFacebook($likeCommentUrl, [
                        'access_token' => $account->page_token,
                    ], 'POST');
                }

                $randomReply = $automation->replies->random()->reply_text;
                $replyCommentUrl = $comment_id . '/comments';
                $this->facebookApi->connectToFacebook($replyCommentUrl, [
                    'message' => $randomReply,
                    'access_token' => $account->page_token,
                ], 'POST');

            }
        }
    }

    private function getAutomation($account, $postId)
    {
        return $account->fbAutoReplies()
                    ->where('active', 1)
                    ->where(function ($query) use ($postId) {
                        $query->where('post_replies', 'all')
                        ->orWhereHas('posts', function ($query) use ($postId) {
                            $query->where('post_id', $postId);
                        });
                    })
                    ->first();
    }
    
}
