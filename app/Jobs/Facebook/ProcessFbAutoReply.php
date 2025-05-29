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

    /**
     * Create a new job instance.
     */
    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = $this->payload;
        
        //$facebookApi = new FacebookGraphAPI();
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
