<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Shifts (Jadwal Kerja) ────────────────────────────────
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name');                        // Shift Pagi, Shift Sore, dll
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('break_minutes')->default(60);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ─── Employee Schedules (Jadwal per karyawan) ─────────────
        Schema::create('employee_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->date('work_date');
            $table->enum('status', ['scheduled', 'present', 'absent', 'leave', 'holiday'])->default('scheduled');
            $table->timestamps();
            $table->unique(['user_id', 'work_date']);
        });

        // ─── Attendance (Absensi) ──────────────────────────────────
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->enum('status', ['present', 'late', 'absent', 'leave', 'half_day'])->default('present');
            $table->integer('late_minutes')->default(0);
            $table->integer('overtime_minutes')->default(0);
            $table->decimal('work_hours', 5, 2)->default(0);
            $table->string('check_in_location')->nullable();
            $table->string('check_out_location')->nullable();
            $table->string('pin', 6)->nullable();          // PIN absen
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'date']);
            $table->index(['date', 'status']);
        });

        // ─── Leave Requests (Izin/Cuti) ───────────────────────────
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['sick', 'annual', 'emergency', 'unpaid', 'other']);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('days');
            $table->text('reason');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // ─── Salary Components (Komponen Gaji) ───────────────────
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['allowance', 'deduction']); // Tunjangan / Potongan
            $table->boolean('is_fixed')->default(true);
            $table->decimal('default_amount', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ─── Employee Salaries (Gaji pokok per karyawan) ─────────
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('basic_salary', 12, 2)->default(0);  // Gaji pokok
            $table->decimal('daily_rate', 12, 2)->default(0);    // Upah harian
            $table->decimal('hourly_rate', 12, 2)->default(0);   // Upah lembur/jam
            $table->enum('pay_type', ['monthly', 'daily', 'hourly'])->default('monthly');
            $table->integer('leave_quota')->default(12);          // Jatah cuti per tahun
            $table->integer('leave_used')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ─── Payroll (Slip Gaji) ──────────────────────────────────
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_number', 30)->unique();
            $table->foreignId('user_id')->constrained();
            $table->integer('month');   // 1-12
            $table->integer('year');
            $table->date('period_start');
            $table->date('period_end');
            $table->integer('working_days');      // Hari kerja dalam periode
            $table->integer('present_days');      // Hari hadir
            $table->integer('absent_days');       // Hari tidak hadir
            $table->integer('late_count');        // Jumlah keterlambatan
            $table->integer('overtime_hours')->default(0); // Total jam lembur
            $table->decimal('basic_salary', 12, 2);
            $table->decimal('overtime_pay', 12, 2)->default(0);
            $table->decimal('total_allowance', 12, 2)->default(0);  // Total tunjangan
            $table->decimal('total_deduction', 12, 2)->default(0);  // Total potongan
            $table->decimal('absence_deduction', 12, 2)->default(0); // Potongan absen
            $table->decimal('late_deduction', 12, 2)->default(0);   // Potongan telat
            $table->decimal('gross_salary', 12, 2);  // Gaji kotor
            $table->decimal('net_salary', 12, 2);    // Gaji bersih
            $table->enum('status', ['draft', 'approved', 'paid'])->default('draft');
            $table->date('paid_date')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->json('components')->nullable(); // Detail komponen gaji
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('employee_salaries');
        Schema::dropIfExists('salary_components');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('employee_schedules');
        Schema::dropIfExists('shifts');
    }
};
