<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbAutoReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'name',
        'post_replies',
        'comment_replies',
        'like_comment',
        'enable_replies',
        'delay_between_replies',
        'delay_between_replies_value',
        'delay_between_replies_selected',
        'active'
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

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
    
    public function settings()
    {
        return $this->hasMany(FbAutoReplySetting::class);
    }

    public function scopeFilter(Builder $query, $filter)
    {
        return $filter->apply($query);
    }

    public function scopeIsActive($query)
    {
        return $query->where('active', 1);
    }

}
