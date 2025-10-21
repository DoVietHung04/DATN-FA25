<?php

namespace App\Http\Controllers;

use App\Models\PurchasableBook;
use Illuminate\Http\Request;

class PurchasableBookController extends Controller
{
    public function index(Request $request)
    {
        $query = PurchasableBook::active();

        // Tìm kiếm
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function($q) use ($keyword) {
                $q->where('ten_sach', 'like', "%{$keyword}%")
                  ->orWhere('tac_gia', 'like', "%{$keyword}%")
                  ->orWhere('nha_xuat_ban', 'like', "%{$keyword}%");
            });
        }

        // Lọc theo giá
        if ($request->filled('min_price')) {
            $query->where('gia', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('gia', '<=', $request->max_price);
        }

        // Lọc theo định dạng
        if ($request->filled('format')) {
            $query->where('dinh_dang', $request->format);
        }

        // Sắp xếp
        $sortBy = $request->get('sort_by', 'so_luong_ban');
        $sortOrder = $request->get('sort_order', 'desc');
        
        switch ($sortBy) {
            case 'price':
                $query->orderByPrice($sortOrder);
                break;
            case 'rating':
                $query->orderByRating($sortOrder);
                break;
            case 'sales':
                $query->orderBySales($sortOrder);
                break;
            case 'views':
                $query->orderBy('so_luot_xem', $sortOrder);
                break;
            case 'name':
                $query->orderBy('ten_sach', $sortOrder);
                break;
            default:
                $query->orderBySales('desc');
        }

        $books = $query->paginate(12);

        return view('purchasable-books.index', compact('books'));
    }

    public function show($id)
    {
        $book = PurchasableBook::active()->findOrFail($id);
        
        // Tăng lượt xem
        $book->incrementViews();
        
        // Lấy sách liên quan (cùng tác giả hoặc định dạng)
        $relatedBooks = PurchasableBook::active()
            ->where('id', '!=', $id)
            ->where(function($q) use ($book) {
                $q->where('tac_gia', $book->tac_gia)
                  ->orWhere('dinh_dang', $book->dinh_dang);
            })
            ->limit(4)
            ->get();

        return view('purchasable-books.show', compact('book', 'relatedBooks'));
    }
}
