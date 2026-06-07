<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Attendance, User, LeaveRequest, EmployeeSalary, Payroll, Shift};
use Illuminate\Http\{Request, JsonResponse};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HrController extends Controller
{
    // ─── ATTENDANCE ────────────────────────────────────────────────

    /** List absensi harian */
    public function attendanceIndex(Request $request): JsonResponse
    {
        $date  = $request->get('date', today()->toDateString());
        $month = $request->get('month', now()->month);
        $year  = $request->get('year',  now()->year);

        $q = Attendance::with('user:id,name,role')
            ->when($request->date,     fn($q) => $q->where('date', $request->date))
            ->when($request->month && !$request->date, fn($q) => $q->whereMonth('date', $month)->whereYear('date', $year))
            ->when($request->user_id,  fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->status,   fn($q) => $q->where('status', $request->status))
            ->orderBy('date', 'desc')
            ->orderBy('check_in');

        return response()->json([
            'status' => 'success',
            'data'   => $q->get(),
        ]);
    }

    /** Absen masuk / check-in */
    public function checkIn(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pin'     => 'nullable|string',
        ]);

        $today = today()->toDateString();

        // Cek sudah absen belum
        $existing = Attendance::where('user_id', $request->user_id)
            ->where('date', $today)->first();

        if ($existing && $existing->check_in) {
            return response()->json(['status' => 'error', 'message' => 'Sudah absen masuk hari ini'], 422);
        }

        $now      = now();
        $shift    = Shift::where('is_active', true)->first();
        $shiftStart = $shift ? Carbon::parse($today . ' ' . $shift->start_time) : Carbon::parse($today . ' 08:00');
        $lateMinutes = max(0, $now->diffInMinutes($shiftStart, false) * -1);

        $attendance = Attendance::updateOrCreate(
            ['user_id' => $request->user_id, 'date' => $today],
            [
                'check_in'          => $now->format('H:i:s'),
                'status'            => $lateMinutes > 15 ? 'late' : 'present',
                'late_minutes'      => $lateMinutes,
                'check_in_location' => $request->location,
            ]
        );

        return response()->json([
            'status'  => 'success',
            'message' => $lateMinutes > 15 ? "Terlambat {$lateMinutes} menit" : 'Absen masuk berhasil',
            'data'    => $attendance->load('user:id,name'),
        ]);
    }

    /** Absen keluar / check-out */
    public function checkOut(Request $request): JsonResponse
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        $today      = today()->toDateString();
        $attendance = Attendance::where('user_id', $request->user_id)
            ->where('date', $today)->first();

        if (!$attendance || !$attendance->check_in) {
            return response()->json(['status' => 'error', 'message' => 'Belum absen masuk hari ini'], 422);
        }
        if ($attendance->check_out) {
            return response()->json(['status' => 'error', 'message' => 'Sudah absen keluar hari ini'], 422);
        }

        $now       = now();
        $checkIn   = Carbon::parse($today . ' ' . $attendance->check_in);
        $workHours = $checkIn->diffInMinutes($now) / 60;

        // Hitung lembur (lebih dari 8 jam)
        $shift         = Shift::where('is_active', true)->first();
        $standardHours = $shift ? (strtotime($shift->end_time) - strtotime($shift->start_time)) / 3600 - ($shift->break_minutes / 60) : 8;
        $overtimeMinutes = max(0, ($workHours - $standardHours) * 60);

        $attendance->update([
            'check_out'            => $now->format('H:i:s'),
            'work_hours'           => round($workHours, 2),
            'overtime_minutes'     => round($overtimeMinutes),
            'check_out_location'   => $request->location,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Absen keluar berhasil',
            'data'    => [
                'work_hours'       => round($workHours, 2),
                'overtime_minutes' => round($overtimeMinutes),
            ],
        ]);
    }

    /** Rekap absensi karyawan per bulan */
    public function attendanceSummary(Request $request): JsonResponse
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year',  now()->year);

        $employees = User::where('is_active', true)->get(['id', 'name', 'role']);

        $summary = $employees->map(function ($emp) use ($month, $year) {
            $records = Attendance::where('user_id', $emp->id)
                ->whereMonth('date', $month)->whereYear('date', $year)->get();

            return [
                'user_id'          => $emp->id,
                'name'             => $emp->name,
                'role'             => $emp->role,
                'present_days'     => $records->whereIn('status', ['present', 'late'])->count(),
                'late_count'       => $records->where('status', 'late')->count(),
                'absent_days'      => $records->where('status', 'absent')->count(),
                'leave_days'       => $records->where('status', 'leave')->count(),
                'total_work_hours' => round($records->sum('work_hours'), 1),
                'total_overtime'   => $records->sum('overtime_minutes'),
                'total_late_min'   => $records->sum('late_minutes'),
            ];
        });

        return response()->json(['status' => 'success', 'data' => $summary]);
    }

    // ─── LEAVE REQUESTS ────────────────────────────────────────────

    public function leaveIndex(Request $request): JsonResponse
    {
        $leaves = LeaveRequest::with('user:id,name')
            ->when($request->status,  fn($q) => $q->where('status', $request->status))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->latest()->get();

        return response()->json(['status' => 'success', 'data' => $leaves]);
    }

    public function leaveStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'type'       => 'required|in:sick,annual,emergency,unpaid,other',
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'reason'     => 'required|string',
        ]);

        $days = Carbon::parse($validated['start_date'])->diffInWeekdays(
            Carbon::parse($validated['end_date'])->addDay()
        );
        $validated['days']   = $days;
        $validated['status'] = 'pending';

        $leave = LeaveRequest::create($validated);

        return response()->json(['status' => 'success', 'data' => $leave->load('user:id,name')], 201);
    }

    public function leaveApprove(Request $request, LeaveRequest $leave): JsonResponse
    {
        $request->validate(['status' => 'required|in:approved,rejected', 'notes' => 'nullable|string']);

        $leave->update([
            'status'      => $request->status,
            'approved_by' => $request->approved_by ?? 1,
            'notes'       => $request->notes,
        ]);

        // Buat attendance records jika disetujui
        if ($request->status === 'approved') {
            $start = Carbon::parse($leave->start_date);
            $end   = Carbon::parse($leave->end_date);
            while ($start->lte($end)) {
                if ($start->isWeekday()) {
                    Attendance::updateOrCreate(
                        ['user_id' => $leave->user_id, 'date' => $start->toDateString()],
                        ['status' => 'leave', 'notes' => "Izin: {$leave->type}"]
                    );
                }
                $start->addDay();
            }
        }

        return response()->json(['status' => 'success', 'data' => $leave->fresh('user')]);
    }

    // ─── PAYROLL ───────────────────────────────────────────────────

    public function payrollIndex(Request $request): JsonResponse
    {
        $payrolls = Payroll::with('user:id,name,role')
            ->when($request->month,   fn($q) => $q->where('month', $request->month))
            ->when($request->year,    fn($q) => $q->where('year',  $request->year))
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->status,  fn($q) => $q->where('status', $request->status))
            ->orderBy('year', 'desc')->orderBy('month', 'desc')
            ->get();

        return response()->json(['status' => 'success', 'data' => $payrolls]);
    }

    /** Generate payroll otomatis berdasarkan absensi */
    public function payrollGenerate(Request $request): JsonResponse
    {
        $request->validate([
            'month'    => 'required|integer|between:1,12',
            'year'     => 'required|integer',
            'user_ids' => 'nullable|array',
        ]);

        $month = $request->month;
        $year  = $request->year;

        $periodStart = Carbon::create($year, $month, 1)->startOfMonth();
        $periodEnd   = Carbon::create($year, $month, 1)->endOfMonth();
        $workingDays = $periodStart->copy()->diffInWeekdays($periodEnd->copy()->addDay());

        $employees = User::where('is_active', true)
            ->when($request->user_ids, fn($q) => $q->whereIn('id', $request->user_ids))
            ->get();

        $generated = [];

        foreach ($employees as $emp) {
            // Skip jika sudah ada
            if (Payroll::where('user_id', $emp->id)->where('month', $month)->where('year', $year)->exists()) {
                continue;
            }

            $salary = EmployeeSalary::where('user_id', $emp->id)->first();
            if (!$salary) continue;

            // Hitung dari absensi
            $attendances = Attendance::where('user_id', $emp->id)
                ->whereMonth('date', $month)->whereYear('date', $year)->get();

            $presentDays    = $attendances->whereIn('status', ['present', 'late'])->count();
            $absentDays     = max(0, $workingDays - $presentDays - $attendances->where('status', 'leave')->count());
            $lateCount      = $attendances->where('status', 'late')->count();
            $overtimeHours  = round($attendances->sum('overtime_minutes') / 60, 1);
            $totalLateMin   = $attendances->sum('late_minutes');

            // Hitung gaji
            $basicSalary      = $salary->basic_salary;
            $dailyRate        = $basicSalary / $workingDays;
            $absenceDeduction = $dailyRate * $absentDays;
            $lateDeduction    = ($salary->hourly_rate ?: ($dailyRate / 8)) * ($totalLateMin / 60);
            $overtimePay      = ($salary->hourly_rate ?: ($dailyRate / 8)) * 1.5 * $overtimeHours;

            $grossSalary = $basicSalary + $overtimePay;
            $totalDeduction = $absenceDeduction + $lateDeduction;
            $netSalary = max(0, $grossSalary - $totalDeduction);

            $payroll = Payroll::create([
                'payroll_number'    => 'PAY-' . $year . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad($emp->id, 3, '0', STR_PAD_LEFT),
                'user_id'           => $emp->id,
                'month'             => $month,
                'year'              => $year,
                'period_start'      => $periodStart,
                'period_end'        => $periodEnd,
                'working_days'      => $workingDays,
                'present_days'      => $presentDays,
                'absent_days'       => $absentDays,
                'late_count'        => $lateCount,
                'overtime_hours'    => $overtimeHours,
                'basic_salary'      => $basicSalary,
                'overtime_pay'      => $overtimePay,
                'total_allowance'   => 0,
                'total_deduction'   => $totalDeduction,
                'absence_deduction' => $absenceDeduction,
                'late_deduction'    => $lateDeduction,
                'gross_salary'      => $grossSalary,
                'net_salary'        => $netSalary,
                'status'            => 'draft',
                'created_by'        => $request->created_by ?? 1,
            ]);

            $generated[] = $payroll->load('user:id,name');
        }

        return response()->json([
            'status'  => 'success',
            'message' => count($generated) . ' slip gaji berhasil dibuat',
            'data'    => $generated,
        ]);
    }

    public function payrollShow(Payroll $payroll): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => $payroll->load(['user', 'createdBy:id,name'])]);
    }

    public function payrollApprove(Request $request, Payroll $payroll): JsonResponse
    {
        $payroll->update(['status' => 'approved']);
        return response()->json(['status' => 'success', 'message' => 'Payroll disetujui']);
    }

    public function payrollMarkPaid(Request $request, Payroll $payroll): JsonResponse
    {
        $payroll->update(['status' => 'paid', 'paid_date' => today()]);
        return response()->json(['status' => 'success', 'message' => 'Gaji ditandai sudah dibayar']);
    }

    // ─── SHIFTS ────────────────────────────────────────────────────

    public function shiftsIndex(): JsonResponse
    {
        return response()->json(['status' => 'success', 'data' => Shift::where('is_active', true)->get()]);
    }

    public function shiftsStore(Request $request): JsonResponse
    {
        $validated = $request->validate(['name' => 'required|string', 'start_time' => 'required', 'end_time' => 'required', 'break_minutes' => 'nullable|integer']);
        return response()->json(['status' => 'success', 'data' => Shift::create($validated)], 201);
    }

    // ─── SALARY SETUP ──────────────────────────────────────────────

    public function salaryIndex(): JsonResponse
    {
        $salaries = EmployeeSalary::with('user:id,name,role')->where('is_active', true)->get();
        return response()->json(['status' => 'success', 'data' => $salaries]);
    }

    public function salaryStore(Request $request): JsonResponse
    {
        $validated = $request->validate(['user_id' => 'required|exists:users,id', 'basic_salary' => 'required|numeric', 'daily_rate' => 'nullable|numeric', 'hourly_rate' => 'nullable|numeric', 'pay_type' => 'required|in:monthly,daily,hourly', 'leave_quota' => 'nullable|integer']);
        $salary = EmployeeSalary::updateOrCreate(['user_id' => $validated['user_id']], $validated);
        return response()->json(['status' => 'success', 'data' => $salary], 201);
    }

    /** Absen lewat kiosk (PIN based) */
    public function kiosk(Request $request): JsonResponse
    {
        $request->validate(['pin' => 'required|string|size:4']);

        // Cari user berdasarkan PIN (4 digit terakhir nomor HP)
        $users = User::where('is_active', true)->get();
        $user  = $users->first(fn($u) => substr(preg_replace('/\D/', '', $u->phone ?? ''), -4) === $request->pin);

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'PIN tidak ditemukan'], 404);
        }

        $today      = today()->toDateString();
        $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();

        // Toggle check-in / check-out
        if (!$attendance || !$attendance->check_in) {
            return $this->checkIn(new Request(['user_id' => $user->id]));
        } else {
            return $this->checkOut(new Request(['user_id' => $user->id]));
        }
    }
}
