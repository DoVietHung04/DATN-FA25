<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(WishlistItem::class);
    }

    public function books()
    {
        return $this->hasManyThrough(Book::class, WishlistItem::class, 'wishlist_id', 'id', 'id', 'book_id');
    }

    // Scope để lấy wishlist công khai
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    // Scope để lấy wishlist của user
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
