<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Borrow;
use App\Models\Reader;
use App\Models\PurchasableBook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        // Lấy thống kê
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $newBooks = Book::whereYear('created_at', now()->year)->count();
        $popularBooks = Book::count(); // Giả sử tất cả sách đều phổ biến
        
        // Lấy danh sách thể loại
        $categories = Category::all();
        
        // Lấy sách mới nhất với phân trang (cho khu mượn sách)
        $books = Book::with(['category', 'borrows'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        // Lấy sách có thể mua (cho khu mua sách)
        $purchasableBooks = PurchasableBook::active()
            ->orderBy('so_luong_ban', 'desc')
            ->orderBy('danh_gia_trung_binh', 'desc')
            ->limit(6)
            ->get();
        
        // Lấy thông tin tác giả nếu đã đăng nhập
        $currentReader = null;
        if (auth()->check()) {
            $currentReader = Reader::where('user_id', auth()->id())->first();
        }
        
        return view('home', compact(
            'totalBooks',
            'totalCategories', 
            'newBooks',
            'popularBooks',
            'categories',
            'books',
            'purchasableBooks',
            'currentReader'
        ));
    }

    public function borrowBook(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để mượn sách'
            ], 401);
        }

        $reader = Reader::where('user_id', auth()->id())->first();
        if (!$reader) {
            // Tự động tạo Reader profile nếu chưa có
            $reader = Reader::create([
                'user_id' => auth()->id(),
                'ho_ten' => auth()->user()->name,
                'email' => auth()->user()->email,
                'so_dien_thoai' => '0123456789', // Mặc định
                'ngay_sinh' => '1990-01-01', // Mặc định
                'gioi_tinh' => 'Nam', // Mặc định
                'dia_chi' => 'Chưa cập nhật', // Mặc định
                'so_the_doc_gia' => 'RD' . strtoupper(Str::random(6)),
                'ngay_cap_the' => now(),
                'ngay_het_han' => now()->addYear(),
                'trang_thai' => 'Hoat dong',
            ]);
        }

        $book = Book::findOrFail($request->book_id);

        // Kiểm tra sách đã được mượn chưa
        $existingBorrow = Borrow::where('book_id', $book->id)
            ->where('trang_thai', 'Dang muon')
            ->first();

        if ($existingBorrow) {
            return response()->json([
                'success' => false,
                'message' => 'Sách này đang được mượn bởi tác giả khác'
            ], 400);
        }

        // Kiểm tra tác giả đã mượn sách này chưa
        $alreadyBorrowed = Borrow::where('reader_id', $reader->id)
            ->where('book_id', $book->id)
            ->where('trang_thai', 'Dang muon')
            ->first();

        if ($alreadyBorrowed) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn đã mượn sách này rồi'
            ], 400);
        }

        // Lấy số ngày mượn từ request
        $borrowDays = $request->input('borrow_days', 14);
        $note = $request->input('note', '');

        // Tạo phiếu mượn
        $borrow = Borrow::create([
            'reader_id' => $reader->id,
            'book_id' => $book->id,
            'librarian_id' => auth()->id(),
            'ngay_muon' => now()->toDateString(),
            'ngay_hen_tra' => now()->addDays($borrowDays)->toDateString(),
            'trang_thai' => 'Dang muon',
            'ghi_chu' => $note,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mượn sách thành công! Hạn trả: ' . $borrow->ngay_hen_tra->format('d/m/Y'),
            'data' => [
                'borrow_id' => $borrow->id,
                'due_date' => $borrow->ngay_hen_tra->format('d/m/Y')
            ]
        ]);
    }
}
