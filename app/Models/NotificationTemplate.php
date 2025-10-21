<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'channel',
        'subject',
        'content',
        'variables',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    public function logs()
    {
        return $this->hasMany(NotificationLog::class, 'template_id');
    }

    // Scope để lấy template hoạt động
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope để lấy template theo loại
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Scope để lấy template theo kênh
    public function scopeByChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }

    // Thay thế các biến trong template
    public function renderContent($data = [])
    {
        $content = $this->content;
        $subject = $this->subject;

        foreach ($data as $key => $value) {
            $content = str_replace("{{$key}}", $value, $content);
            $subject = str_replace("{{$key}}", $value, $subject);
        }

        return [
            'subject' => $subject,
            'content' => $content,
        ];
    }
}
