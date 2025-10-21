<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Violation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reader_id',
        'borrow_id',
        'loai_vi_pham',
        'mo_ta',
        'muc_do',
        'so_tien_phat',
        'trang_thai',
        'ngay_vi_pham',
        'ngay_xu_phat',
        'ngay_thanh_toan',
        'ghi_chu',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'so_tien_phat' => 'decimal:2',
        'ngay_vi_pham' => 'date',
        'ngay_xu_phat' => 'date',
        'ngay_thanh_toan' => 'date',
    ];

    // Relationship với Reader
    public function reader()
    {
        return $this->belongsTo(Reader::class);
    }

    // Relationship với Borrow
    public function borrow()
    {
        return $this->belongsTo(Borrow::class);
    }

    // Relationship với User (người tạo)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relationship với User (người cập nhật)
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Relationship với Librarian (người tạo)
    public function librarian()
    {
        return $this->belongsTo(Librarian::class, 'created_by');
    }

    // Scope để lấy vi phạm theo trạng thái
    public function scopeByStatus($query, $status)
    {
        return $query->where('trang_thai', $status);
    }

    // Scope để lấy vi phạm theo loại
    public function scopeByType($query, $type)
    {
        return $query->where('loai_vi_pham', $type);
    }

    // Scope để lấy vi phạm theo mức độ
    public function scopeBySeverity($query, $severity)
    {
        return $query->where('muc_do', $severity);
    }

    // Scope để lấy vi phạm chưa thanh toán
    public function scopeUnpaid($query)
    {
        return $query->where('trang_thai', 'unpaid');
    }

    // Scope để lấy vi phạm đã thanh toán
    public function scopePaid($query)
    {
        return $query->where('trang_thai', 'paid');
    }

    // Scope để lấy vi phạm trong khoảng thời gian
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('ngay_vi_pham', [$startDate, $endDate]);
    }

    // Scope để lấy vi phạm quá hạn thanh toán
    public function scopeOverdue($query)
    {
        return $query->where('ngay_xu_phat', '<', Carbon::today())
                    ->where('trang_thai', 'unpaid');
    }

    // Kiểm tra vi phạm có quá hạn thanh toán không
    public function isOverdue()
    {
        return $this->ngay_xu_phat < Carbon::today() && $this->trang_thai === 'unpaid';
    }

    // Tính số ngày quá hạn
    public function getDaysOverdueAttribute()
    {
        if ($this->isOverdue()) {
            return Carbon::today()->diffInDays($this->ngay_xu_phat);
        }
        return 0;
    }

    // Format ngày vi phạm
    public function getFormattedViolationDateAttribute()
    {
        return $this->ngay_vi_pham ? $this->ngay_vi_pham->format('d/m/Y') : 'Chưa xác định';
    }

    // Format ngày xu phạt
    public function getFormattedPenaltyDateAttribute()
    {
        return $this->ngay_xu_phat ? $this->ngay_xu_phat->format('d/m/Y') : 'Chưa xác định';
    }

    // Format ngày thanh toán
    public function getFormattedPaymentDateAttribute()
    {
        return $this->ngay_thanh_toan ? $this->ngay_thanh_toan->format('d/m/Y') : 'Chưa thanh toán';
    }

    // Format trạng thái
    public function getStatusTextAttribute()
    {
        $statuses = [
            'unpaid' => 'Chưa thanh toán',
            'paid' => 'Đã thanh toán',
            'cancelled' => 'Đã hủy',
            'pending' => 'Chờ xử lý',
        ];
        return $statuses[$this->trang_thai] ?? 'Không xác định';
    }

    // Format trạng thái với badge
    public function getStatusBadgeAttribute()
    {
        $classes = [
            'unpaid' => 'bg-danger',
            'paid' => 'bg-success',
            'cancelled' => 'bg-secondary',
            'pending' => 'bg-warning',
        ];
        $class = $classes[$this->trang_thai] ?? 'bg-secondary';
        return "<span class='badge {$class}'>{$this->status_text}</span>";
    }

    // Format mức độ vi phạm
    public function getSeverityTextAttribute()
    {
        $severities = [
            'low' => 'Nhẹ',
            'medium' => 'Trung bình',
            'high' => 'Nặng',
            'critical' => 'Nghiêm trọng',
        ];
        return $severities[$this->muc_do] ?? 'Không xác định';
    }

    // Format mức độ vi phạm với badge
    public function getSeverityBadgeAttribute()
    {
        $classes = [
            'low' => 'bg-info',
            'medium' => 'bg-warning',
            'high' => 'bg-danger',
            'critical' => 'bg-dark',
        ];
        $class = $classes[$this->muc_do] ?? 'bg-secondary';
        return "<span class='badge {$class}'>{$this->severity_text}</span>";
    }

    // Format số tiền phạt
    public function getFormattedPenaltyAmountAttribute()
    {
        return number_format($this->so_tien_phat, 0, ',', '.') . ' VNĐ';
    }

    // Lấy tên loại vi phạm
    public function getViolationTypeTextAttribute()
    {
        $types = [
            'overdue' => 'Quá hạn trả sách',
            'damage' => 'Làm hỏng sách',
            'lost' => 'Mất sách',
            'noise' => 'Gây ồn ào',
            'food_drink' => 'Mang đồ ăn uống',
            'smoking' => 'Hút thuốc',
            'other' => 'Khác',
        ];
        return $types[$this->loai_vi_pham] ?? 'Không xác định';
    }
}

