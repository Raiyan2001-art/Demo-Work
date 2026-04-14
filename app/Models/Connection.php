<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Connection extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'status',
        'message',
    ];
}
