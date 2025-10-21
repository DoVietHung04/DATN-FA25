<?php

namespace App\Services;

use App\Models\NotificationTemplate;
use App\Models\NotificationLog;
use App\Models\User;
use App\Models\Reader;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Gửi thông báo đa kênh
     */
    public function sendNotification($type, $recipient, $data = [], $channels = ['database'])
    {
        $results = [];

        foreach ($channels as $channel) {
            try {
                $result = $this->sendByChannel($type, $recipient, $data, $channel);
                $results[$channel] = $result;
            } catch (\Exception $e) {
                Log::error("Failed to send notification via {$channel}: " . $e->getMessage());
                $results[$channel] = [
                    'success' => false,
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Gửi thông báo theo kênh cụ thể
     */
    public function sendByChannel($type, $recipient, $data = [], $channel = 'database')
    {
        $template = NotificationTemplate::active()
            ->byType($type)
            ->byChannel($channel)
            ->first();

        if (!$template) {
            throw new \Exception("No active template found for type: {$type}, channel: {$channel}");
        }

        // Render nội dung từ template
        $rendered = $template->renderContent($data);

        // Tạo log
        $log = NotificationLog::create([
            'template_id' => $template->id,
            'type' => $type,
            'channel' => $channel,
            'recipient' => $recipient,
            'subject' => $rendered['subject'],
            'content' => $rendered['content'],
            'status' => 'pending',
            'metadata' => $data,
        ]);

        try {
            switch ($channel) {
                case 'email':
                    $this->sendEmail($log, $rendered);
                    break;
                case 'sms':
                    $this->sendSms($log, $rendered);
                    break;
                case 'push':
                    $this->sendPush($log, $rendered);
                    break;
                case 'database':
                    $this->sendDatabase($log, $rendered);
                    break;
                default:
                    throw new \Exception("Unsupported channel: {$channel}");
            }

            $log->update([
                'status' => 'sent',
                'sent_at' => Carbon::now(),
            ]);

            return [
                'success' => true,
                'log_id' => $log->id,
                'message' => 'Notification sent successfully'
            ];

        } catch (\Exception $e) {
            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Gửi email
     */
    private function sendEmail($log, $rendered)
    {
        // Sử dụng Laravel Mail để gửi email
        Mail::raw($rendered['content'], function ($message) use ($log, $rendered) {
            $message->to($log->recipient)
                   ->subject($rendered['subject']);
        });
    }

    /**
     * Gửi SMS (cần tích hợp với SMS provider)
     */
    private function sendSms($log, $rendered)
    {
        // TODO: Tích hợp với SMS provider như Twilio, AWS SNS, etc.
        // Hiện tại chỉ log để demo
        Log::info("SMS sent to {$log->recipient}: {$rendered['content']}");
    }

    /**
     * Gửi Push notification
     */
    private function sendPush($log, $rendered)
    {
        // TODO: Tích hợp với Firebase, OneSignal, etc.
        // Hiện tại chỉ log để demo
        Log::info("Push notification sent to {$log->recipient}: {$rendered['content']}");
    }

    /**
     * Gửi thông báo database (Laravel Notifications)
     */
    private function sendDatabase($log, $rendered)
    {
        $user = User::where('email', $log->recipient)->first();
        
        if ($user) {
            $user->notify(new \App\Notifications\LibraryNotification(
                $rendered['subject'],
                $rendered['content'],
                $log->type,
                $log->metadata
            ));
        }
    }

    /**
     * Gửi thông báo nhắc nhở trả sách
     */
    public function sendBorrowReminders()
    {
        $borrows = \App\Models\Borrow::with(['book', 'reader'])
            ->where('trang_thai', 'Dang muon')
            ->where('ngay_hen_tra', '<=', Carbon::today()->addDays(2))
            ->get();

        $sentCount = 0;

        foreach ($borrows as $borrow) {
            $reader = Reader::where('email', $borrow->reader->email)->first();
            
            if ($reader) {
                $data = [
                    'reader_name' => $borrow->reader->ho_ten,
                    'book_title' => $borrow->book->ten_sach,
                    'due_date' => $borrow->ngay_hen_tra,
                    'days_remaining' => Carbon::today()->diffInDays($borrow->ngay_hen_tra, false),
                ];

                $this->sendNotification(
                    'borrow_reminder',
                    $borrow->reader->email,
                    $data,
                    ['email', 'database']
                );

                $sentCount++;
            }
        }

        return $sentCount;
    }

    /**
     * Gửi thông báo sách quá hạn
     */
    public function sendOverdueNotifications()
    {
        $borrows = \App\Models\Borrow::with(['book', 'reader'])
            ->where('trang_thai', 'Dang muon')
            ->where('ngay_hen_tra', '<', Carbon::today())
            ->get();

        $sentCount = 0;

        foreach ($borrows as $borrow) {
            $data = [
                'reader_name' => $borrow->reader->ho_ten,
                'book_title' => $borrow->book->ten_sach,
                'due_date' => $borrow->ngay_hen_tra,
                'days_overdue' => Carbon::today()->diffInDays($borrow->ngay_hen_tra),
            ];

            $this->sendNotification(
                'overdue_notification',
                $borrow->reader->email,
                $data,
                ['email', 'sms', 'database']
            );

            $sentCount++;
        }

        return $sentCount;
    }

    /**
     * Gửi thông báo sách đặt trước sẵn sàng
     */
    public function sendReservationReadyNotifications()
    {
        $reservations = \App\Models\Reservation::with(['book', 'reader', 'user'])
            ->where('status', 'ready')
            ->where('ready_date', Carbon::today())
            ->get();

        $sentCount = 0;

        foreach ($reservations as $reservation) {
            $data = [
                'reader_name' => $reservation->reader->ho_ten,
                'book_title' => $reservation->book->ten_sach,
                'ready_date' => $reservation->ready_date,
                'expiry_date' => $reservation->expiry_date,
            ];

            $this->sendNotification(
                'reservation_ready',
                $reservation->reader->email,
                $data,
                ['email', 'database']
            );

            $sentCount++;
        }

        return $sentCount;
    }

    /**
     * Gửi thông báo phạt
     */
    public function sendFineNotifications()
    {
        $fines = \App\Models\Fine::with(['reader', 'borrow.book'])
            ->where('status', 'pending')
            ->where('due_date', '<=', Carbon::today()->addDays(3))
            ->get();

        $sentCount = 0;

        foreach ($fines as $fine) {
            $data = [
                'reader_name' => $fine->reader->ho_ten,
                'book_title' => $fine->borrow->book->ten_sach,
                'fine_amount' => number_format($fine->amount, 0, ',', '.') . ' VND',
                'due_date' => $fine->due_date,
                'fine_type' => $this->getFineTypeText($fine->type),
            ];

            $this->sendNotification(
                'fine_notification',
                $fine->reader->email,
                $data,
                ['email', 'sms', 'database']
            );

            $sentCount++;
        }

        return $sentCount;
    }

    /**
     * Lấy text cho loại phạt
     */
    private function getFineTypeText($type)
    {
        $types = [
            'late_return' => 'Trả sách muộn',
            'damaged_book' => 'Làm hỏng sách',
            'lost_book' => 'Mất sách',
            'other' => 'Khác',
        ];

        return $types[$type] ?? 'Không xác định';
    }

    /**
     * Gửi email đơn giản
     */
    public function sendSimpleEmail($to, $subject, $body, $data = [])
    {
        // Thay thế các biến trong subject và body
        $renderedSubject = $this->renderTemplate($subject, $data);
        $renderedBody = $this->renderTemplate($body, $data);

        try {
            Mail::raw($renderedBody, function ($message) use ($to, $renderedSubject) {
                $message->to($to)->subject($renderedSubject);
            });

            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send email to {$to}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Render template với data
     */
    private function renderTemplate($template, $data)
    {
        foreach ($data as $key => $value) {
            $template = str_replace("{{$key}}", $value, $template);
        }
        return $template;
    }

    /**
     * Tạo template mặc định
     */
    public function createDefaultTemplates()
    {
        $templates = [
            [
                'name' => 'Nhắc nhở trả sách',
                'type' => 'borrow_reminder',
                'channel' => 'email',
                'subject' => 'Nhắc nhở trả sách - {{book_title}}',
                'content' => "Xin chào {{reader_name}},\n\nSách '{{book_title}}' của bạn sắp đến hạn trả vào ngày {{due_date}}.\nCòn {{days_remaining}} ngày nữa.\n\nVui lòng trả sách đúng hạn để tránh phí phạt.\n\nTrân trọng,\nThư viện",
                'variables' => ['reader_name', 'book_title', 'due_date', 'days_remaining'],
            ],
            [
                'name' => 'Thông báo quá hạn',
                'type' => 'overdue_notification',
                'channel' => 'email',
                'subject' => 'Cảnh báo: Sách quá hạn - {{book_title}}',
                'content' => "Xin chào {{reader_name}},\n\nSách '{{book_title}}' của bạn đã quá hạn trả {{days_overdue}} ngày.\nHạn trả: {{due_date}}\n\nVui lòng trả sách ngay để tránh phí phạt tăng cao.\n\nTrân trọng,\nThư viện",
                'variables' => ['reader_name', 'book_title', 'due_date', 'days_overdue'],
            ],
            [
                'name' => 'Sách đặt trước sẵn sàng',
                'type' => 'reservation_ready',
                'channel' => 'email',
                'subject' => 'Sách đặt trước sẵn sàng - {{book_title}}',
                'content' => "Xin chào {{reader_name}},\n\nSách '{{book_title}}' mà bạn đã đặt trước đã sẵn sàng để nhận.\nNgày sẵn sàng: {{ready_date}}\nHạn nhận: {{expiry_date}}\n\nVui lòng đến thư viện để nhận sách trong thời gian quy định.\n\nTrân trọng,\nThư viện",
                'variables' => ['reader_name', 'book_title', 'ready_date', 'expiry_date'],
            ],
            [
                'name' => 'Thông báo phạt',
                'type' => 'fine_notification',
                'channel' => 'email',
                'subject' => 'Thông báo phạt - {{fine_type}}',
                'content' => "Xin chào {{reader_name}},\n\nBạn có phạt {{fine_type}} cho sách '{{book_title}}'.\nSố tiền phạt: {{fine_amount}}\nHạn thanh toán: {{due_date}}\n\nVui lòng thanh toán phạt để tiếp tục sử dụng dịch vụ thư viện.\n\nTrân trọng,\nThư viện",
                'variables' => ['reader_name', 'book_title', 'fine_amount', 'due_date', 'fine_type'],
            ],
        ];

        foreach ($templates as $template) {
            NotificationTemplate::firstOrCreate(
                ['type' => $template['type'], 'channel' => $template['channel']],
                $template
            );
        }
    }
}

