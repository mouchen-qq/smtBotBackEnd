<?php

namespace App\Services\Core\Facebook;

use App\Services\Core\ApiProviders\FacebookGraphAPI;
use Illuminate\Support\Facades\Log;

class FacebookApiService 
{

    protected $facebookApi;

    public function __construct(FacebookGraphAPI $facebookApi)
    {
        $this->facebookApi = $facebookApi;
    }

    public function getPosts($page_id, $access_Token)
    {
        try {
            $postsUrl = $page_id.'/posts';
            $posts = $this->facebookApi->connectToFacebook($postsUrl, [
                'fields' => 'id,full_picture,message,created_time,status_type',
                'access_token' => $access_Token,
                'limit' => 30
            ]);
        
            $reelsUrl = $page_id.'/video_reels';
            $reels = $this->facebookApi->connectToFacebook($reelsUrl, [
                'fields' => 'id,created_time,picture,status_type',
                'access_token' => $access_Token,
                'limit' => 30
            ]);
            $postsData = $posts['data'] ?? [];
            $reelsData = $reels['data'] ?? [];

            foreach ($postsData as &$post) {
                if (isset($post['message'])) {
                    $post['message'] = substr($post['message'], 0, 200);
                    if (strlen($post['message']) == 200) {
                        $post['message'] .= '...';
                    }
                }
                $post['created_time'] = formatDate($post['created_time']);
            }

            foreach ($reelsData as &$reel) {
                $reel['status_type'] = 'added_video';
                $reel['created_time'] = formatDate($reel['created_time']);
            }

            $combinedData = array_merge($postsData, $reelsData);

            usort($combinedData, function ($a, $b) {
                return strtotime($b['created_time']) - strtotime($a['created_time']);
            });

            return $combinedData;
                
        } catch (\Throwable $th) {
            Log::error('Error fetching page posts', ['error' => $th->getMessage()]);
            return [];
        }
    }
    
    
}