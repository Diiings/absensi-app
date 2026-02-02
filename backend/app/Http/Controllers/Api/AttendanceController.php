<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Holiday;

class AttendanceController extends Controller
{
    // Module Absensi
    public function store(Request $request) {
        $attendance = Attendance::create([
            'employee_id' => $request->employee_id,
            'date' => Carbon::now()->format('Y-m-d'),
            'time_in' => Carbon::now()->format('H:i:s'),
        ]);
        return response()->json(['message' => 'Absen Berhasil', 'data' => $attendance]);
    }

    // Module Laporan Bulanan
    public function report(Request $request) {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        // Hitung hari kerja dalam bulan tersebut (Senin-Jumat)
        $startOfMonth = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $startOfMonth->daysInMonth;

        // 1. AMBIL DAFTAR TANGGAL MERAH DI BULAN INI
        $holidays = Holiday::whereMonth('date', $month)
                           ->whereYear('date', $year)
                           ->pluck('date') // Ambil kolom tanggalnya saja
                           ->toArray(); 

        $workingDays = 0;

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::createFromDate($year, $month, $i);
            $dateString = $date->format('Y-m-d'); // Format ke string agar bisa dicek di array

            // Jika BUKAN Sabtu/Minggu (Weekend) DAN BUKAN Tanggal Merah (Holiday)
            if (!$date->isWeekend() && !in_array($dateString, $holidays)) {
                $workingDays++;
            }
        }

        $employees = Employee::with(['attendances' => function($query) use ($month, $year) {
            $query->whereMonth('date', $month)->whereYear('date', $year);
        }])->get();

        $report = $employees->map(function($emp) use ($workingDays) {
            $presentCount = $emp->attendances->count();
            // Jika masuk melebihi hari kerja (lembur weekend), tetap dihitung
            // Namun logic dasar: Absen = Hari Kerja - Hari Masuk
            $absentCount = max(0, $workingDays - $presentCount);

            return [
                'name' => $emp->name,
                'nip' => $emp->nip,
                'total_working_days' => $workingDays,
                'days_present' => $presentCount,
                'days_absent' => $absentCount
            ];
        });

        return response()->json($report);
    }

    public function exportPdf(Request $request) {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);

        $startOfMonth = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $startOfMonth->daysInMonth;
        $workingDays = 0;

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::createFromDate($year, $month, $i);
            if (!$date->isWeekend()) {
                $workingDays++;
            }
        }

        $employees = Employee::with(['attendances' => function($query) use ($month, $year) {
            $query->whereMonth('date', $month)->whereYear('date', $year);
        }])->get();

        $reportData = $employees->map(function($emp) use ($workingDays) {
            $presentCount = $emp->attendances->count();
            $absentCount = max(0, $workingDays - $presentCount);

            return [
                'nip' => $emp->nip,
                'name' => $emp->name,
                'position' => $emp->position, // Tambahkan ini
                'total_working_days' => $workingDays,
                'days_present' => $presentCount,
                'days_absent' => $absentCount
            ];
        });

        $pdf = Pdf::loadView('pdf.monthly_report', ['report' => $reportData]);

        return $pdf->download('laporan_bulanan.pdf');
    }
}
