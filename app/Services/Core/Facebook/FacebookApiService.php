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

            $search = request()->input('search');

            $postsUrl = $page_id.'/posts';

            $endpointData = [
                'fields' => 'id,full_picture,message,created_time,status_type',
                'access_token' => $access_Token,
                'limit' => 20
            ];

            if (!empty(request()->next)) {
                $endpointData = array_merge($endpointData, ['after' => request()->next]);
            }

            $posts = $this->facebookApi->connectToFacebook($postsUrl, $endpointData);

            $reelsUrl = $page_id.'/video_reels';
            
            $reels = $this->facebookApi->connectToFacebook($reelsUrl, [
                'fields' => 'id,created_time,picture,status_type',
                'access_token' => $access_Token,
                'limit' => 20
            ]);
            
            $postsData = $posts['data'] ?? [];
            $reelsData = $reels['data'] ?? [];
            
            foreach ($postsData as &$post) {
               // $message = mb_convert_encoding($post['message'], 'UTF-8', 'UTF-8');
                $post['message'] = truncateDescription(($post['message'] ?? ''), 150);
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
            
            return [
                'posts' => $combinedData,
                'paging' => $posts['paging']['cursors'] ?? null,
            ];
                
        } catch (\Throwable $th) {
            Log::error('Error fetching page posts', ['error' => $th->getMessage()]);
            return [];
        }
    }
    
    
}