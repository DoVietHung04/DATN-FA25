<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'template_id',
        'type',
        'channel',
        'recipient',
        'subject',
        'content',
        'status',
        'error_message',
        'metadata',
        'sent_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'sent_at' => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(NotificationTemplate::class, 'template_id');
    }

    // Scope để lấy log theo trạng thái
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // Scope để lấy log theo kênh
    public function scopeByChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }

    // Scope để lấy log theo loại
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Scope để lấy log thành công
    public function scopeSuccessful($query)
    {
        return $query->whereIn('status', ['sent', 'delivered']);
    }

    // Scope để lấy log thất bại
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }
}
