<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbAutoReply extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'post_replies', 'comment_replies', 'active'];

    public function posts()
    {
        return $this->hasMany(FbAutoReplyPost::class);
    }

    public function keywords()
    {
        return $this->hasMany(FbAutoReplyKeyword::class);
    }

    public function replies()
    {
        return $this->hasMany(FbAutoReplyReply::class);
    }
}
