<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BookApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::with('category');

        // Tìm kiếm theo tên sách hoặc tác giả
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ten_sach', 'like', "%{$search}%")
                  ->orWhere('tac_gia', 'like', "%{$search}%");
            });
        }

        // Lọc theo thể loại
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc theo năm xuất bản
        if ($request->filled('year')) {
            $query->where('nam_xuat_ban', $request->year);
        }

        // Phân trang
        $perPage = $request->get('per_page', 20);
        $books = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $books->items(),
            'pagination' => [
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
                'has_more' => $books->hasMorePages(),
            ]
        ]);
    }

    public function show($id): JsonResponse
    {
        $book = Book::with('category')->find($id);

        if (!$book) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy sách'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $book
        ]);
    }

    public function categories(): JsonResponse
    {
        $categories = Category::withCount('books')->get();

        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
    }

    public function featured(): JsonResponse
    {
        // Lấy sách mới nhất
        $newBooks = Book::with('category')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Lấy sách được mượn nhiều nhất
        $popularBooks = Book::with('category')
            ->withCount('borrows')
            ->orderBy('borrows_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'new_books' => $newBooks,
                'popular_books' => $popularBooks,
            ]
        ]);
    }

    public function toggleFavorite(Request $request): JsonResponse
    {
        $request->validate([
            'book_id' => 'required|exists:books,id'
        ]);

        $bookId = $request->book_id;
        $userId = Auth::id();

        // Kiểm tra xem user đã yêu thích sách này chưa
        $existingFavorite = Favorite::where('book_id', $bookId)
            ->where('user_id', $userId)
            ->first();

        if ($existingFavorite) {
            // Nếu đã yêu thích thì bỏ yêu thích
            $existingFavorite->delete();
            $message = 'Đã bỏ yêu thích sách';
            $isFavorited = false;
        } else {
            // Nếu chưa yêu thích thì thêm vào yêu thích
            Favorite::create([
                'book_id' => $bookId,
                'user_id' => $userId
            ]);
            $message = 'Đã thêm vào danh sách yêu thích';
            $isFavorited = true;
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'is_favorited' => $isFavorited
        ]);
    }
}