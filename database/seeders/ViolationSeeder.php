<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Violation;
use App\Models\Reader;
use App\Models\User;
use App\Models\Borrow;

class ViolationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Lấy một số reader và user để tạo vi phạm
        $readers = Reader::take(5)->get();
        $users = User::where('role', 'staff')->take(3)->get();
        $borrows = Borrow::take(3)->get();

        if ($readers->count() > 0 && $users->count() > 0) {
            $violations = [
                [
                    'reader_id' => $readers->first()->id,
                    'borrow_id' => $borrows->count() > 0 ? $borrows->first()->id : null,
                    'loai_vi_pham' => 'overdue',
                    'mo_ta' => 'Trả sách quá hạn 5 ngày',
                    'muc_do' => 'medium',
                    'so_tien_phat' => 10000,
                    'trang_thai' => 'unpaid',
                    'ngay_vi_pham' => now()->subDays(5)->format('Y-m-d'),
                    'ngay_xu_phat' => now()->subDays(3)->format('Y-m-d'),
                    'ngay_thanh_toan' => null,
                    'ghi_chu' => 'Vi phạm quy định trả sách đúng hạn',
                    'created_by' => $users->first()->id,
                    'updated_by' => null,
                ],
                [
                    'reader_id' => $readers->count() > 1 ? $readers[1]->id : $readers->first()->id,
                    'borrow_id' => $borrows->count() > 1 ? $borrows[1]->id : null,
                    'loai_vi_pham' => 'damage',
                    'mo_ta' => 'Làm hỏng trang sách',
                    'muc_do' => 'low',
                    'so_tien_phat' => 5000,
                    'trang_thai' => 'paid',
                    'ngay_vi_pham' => now()->subDays(10)->format('Y-m-d'),
                    'ngay_xu_phat' => now()->subDays(8)->format('Y-m-d'),
                    'ngay_thanh_toan' => now()->subDays(6)->format('Y-m-d'),
                    'ghi_chu' => 'Đã thanh toán phạt',
                    'created_by' => $users->count() > 1 ? $users[1]->id : $users->first()->id,
                    'updated_by' => null,
                ],
                [
                    'reader_id' => $readers->count() > 2 ? $readers[2]->id : $readers->first()->id,
                    'borrow_id' => $borrows->count() > 2 ? $borrows[2]->id : null,
                    'loai_vi_pham' => 'noise',
                    'mo_ta' => 'Gây ồn ào trong thư viện',
                    'muc_do' => 'low',
                    'so_tien_phat' => 2000,
                    'trang_thai' => 'pending',
                    'ngay_vi_pham' => now()->subDays(2)->format('Y-m-d'),
                    'ngay_xu_phat' => null,
                    'ngay_thanh_toan' => null,
                    'ghi_chu' => 'Chờ xử lý',
                    'created_by' => $users->count() > 2 ? $users[2]->id : $users->first()->id,
                    'updated_by' => null,
                ],
                [
                    'reader_id' => $readers->count() > 3 ? $readers[3]->id : $readers->first()->id,
                    'borrow_id' => null,
                    'loai_vi_pham' => 'food_drink',
                    'mo_ta' => 'Mang đồ ăn uống vào thư viện',
                    'muc_do' => 'low',
                    'so_tien_phat' => 3000,
                    'trang_thai' => 'unpaid',
                    'ngay_vi_pham' => now()->subDays(7)->format('Y-m-d'),
                    'ngay_xu_phat' => now()->subDays(5)->format('Y-m-d'),
                    'ngay_thanh_toan' => null,
                    'ghi_chu' => 'Vi phạm quy định không mang đồ ăn uống',
                    'created_by' => $users->first()->id,
                    'updated_by' => null,
                ],
                [
                    'reader_id' => $readers->count() > 4 ? $readers[4]->id : $readers->first()->id,
                    'borrow_id' => null,
                    'loai_vi_pham' => 'lost',
                    'mo_ta' => 'Mất sách đã mượn',
                    'muc_do' => 'high',
                    'so_tien_phat' => 50000,
                    'trang_thai' => 'unpaid',
                    'ngay_vi_pham' => now()->subDays(15)->format('Y-m-d'),
                    'ngay_xu_phat' => now()->subDays(10)->format('Y-m-d'),
                    'ngay_thanh_toan' => null,
                    'ghi_chu' => 'Phải bồi thường giá trị sách',
                    'created_by' => $users->count() > 1 ? $users[1]->id : $users->first()->id,
                    'updated_by' => null,
                ],
            ];

            foreach ($violations as $violation) {
                Violation::create($violation);
            }
        }
    }
}
