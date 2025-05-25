<?php

namespace App\Models;

use App\Filters\Accounts\AccountFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider_id',
        'provider_token',
        'provider',
        'expires_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
