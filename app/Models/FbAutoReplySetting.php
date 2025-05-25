<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FbAutoReplySetting extends Model
{
    use HasFactory;
    protected $fillable = ['fb_auto_reply_id', 'key', 'value'];
}
