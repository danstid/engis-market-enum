<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmsLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'recipient', 'message', 'provider', 'status',
        'provider_message_id', 'event_type', 'notifiable_id',
        'notifiable_type', 'provider_response',
    ];

    protected $casts = [
        'provider_response' => 'array',
    ];

    public function notifiable()
    {
        return $this->morphTo();
    }
}
