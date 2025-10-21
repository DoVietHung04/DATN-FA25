<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WishlistItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'wishlist_id',
        'book_id',
        'note',
        'priority',
    ];

    public function wishlist()
    {
        return $this->belongsTo(Wishlist::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Scope để sắp xếp theo độ ưu tiên
    public function scopeByPriority($query)
    {
        return $query->orderBy('priority', 'desc');
    }
}
