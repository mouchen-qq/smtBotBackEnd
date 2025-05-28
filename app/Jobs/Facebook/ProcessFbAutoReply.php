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
        
        if (!$facebookPageId) return;

        $account = Account::where('page_id', $facebookPageId)->first();
        if (!$account) {
            Log::warning('ProcessFbAutoReply: No account found for page ID.', ['page_id' => $facebookPageId]);
            return;
        }
  
        foreach ($data['changes'] as $change) {
            $value = $change['value'];
            if (!$this->isComment($value, $facebookPageId)) {
                Log::info('this is not a comment');
                continue;
            }
            ProcessFbComment::dispatch($account->id, $value)->onQueue('facebook_comments');

        }
   
    }

    

    private function isComment($commentValue, $pageId)
    {
        // Must be a new comment (not edit/delete)
        if ($commentValue['verb'] !== 'add' || $commentValue['item'] !== 'comment') {
            return false;
        }

        // Exclude comments from the page itself
        $commenterId = $commentValue['from']['id'] ?? null;
        if ($commenterId === $pageId || empty($commenterId)) {
            return false;
        }

        // Optional: Exclude specific users (admins/bots)
        // $excludedUsers = config('facebook.excluded_commenters', []);
        // if (in_array($commenterId, $excludedUsers)) {
        //     return false;
        // }

        return true;
    }

    
}
