<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_complaints_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_type'); // نوع الشكوى
            $table->string('urgency_level'); // مستوى الأهمية
            $table->date('incident_date')->nullable(); // تاريخ الواقعة
            $table->string('title'); // عنوان الشكوى
            $table->text('description'); // التفاصيل
            $table->text('involved_parties')->nullable(); // الأطراف المعنية
            $table->string('submitter_name')->nullable(); // اسم المرسل (اختياري)
            $table->string('submitter_email')->nullable(); // بريد المرسل (اختياري)
            $table->enum('status', ['new', 'in_progress', 'resolved'])->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};