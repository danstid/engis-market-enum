<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImermsNotification extends Model
{
    use HasFactory;

    protected $table = 'imerms_notifications';

    protected $fillable = [
        'user_type', 'user_id', 'type', 'title',
        'message', 'event_type', 'meta', 'status',
        'provider_ref', 'sent_at',
    ];

    protected $casts = [
        'meta'    => 'array',
        'sent_at' => 'datetime',
        'status'  => 'string',
        'type'    => 'string',
    ];

    public function notifiable()
    {
        return $this->morphTo('user', 'user_type', 'user_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
