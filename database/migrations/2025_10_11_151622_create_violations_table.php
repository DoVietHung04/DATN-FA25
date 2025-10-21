<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViolationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('violations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reader_id')->constrained('readers')->onDelete('cascade');
            $table->foreignId('borrow_id')->nullable()->constrained('borrows')->onDelete('set null');
            $table->enum('loai_vi_pham', ['overdue', 'damage', 'lost', 'noise', 'food_drink', 'smoking', 'other']);
            $table->text('mo_ta');
            $table->enum('muc_do', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->decimal('so_tien_phat', 10, 2)->default(0);
            $table->enum('trang_thai', ['pending', 'unpaid', 'paid', 'cancelled'])->default('pending');
            $table->date('ngay_vi_pham');
            $table->date('ngay_xu_phat')->nullable();
            $table->date('ngay_thanh_toan')->nullable();
            $table->text('ghi_chu')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('violations');
    }
}
