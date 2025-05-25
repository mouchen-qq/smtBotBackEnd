<?php

namespace App\Models;

use App\Filters\Accounts\AccountFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tracking',
        'title',
        'type',
        'page_id',
        'page_name',
        'page_token',
        'status', 
        'is_favorite',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilter(Builder $query, AccountFilter $filter)
    {
        return $filter->apply($query);
    }

    public function fbAutoReplies()
    {
        return $this->hasMany(FbAutoReply::class, 'account_id', 'id');
    }

}
