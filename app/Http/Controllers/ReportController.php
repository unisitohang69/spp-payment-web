<?php

namespace App\Http\Controllers;

use App\Exports\ExpenseExport;
use App\Exports\IncomeExport;
use App\Exports\SppPerKelasExport;
use App\Exports\SppPerSiswaExport;
use App\Exports\SppPerTahunExport;
use App\Models\AcademicYear;
use App\Models\Expense;
use App\Models\Income;
use App\Models\MClass;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $data = User::selectRaw("users.*, academic_years.year, classes.name AS class_name")
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->leftJoin('academic_years', 'users.academic_year_id', '=', 'academic_years.id')
                ->leftJoin('classes', 'users.class_id', '=', 'classes.id')
                ->where('roles.name', '=', 'Siswa')
                ->get();

            foreach ($data as $key => $x) {
                $x['no'] = $key + 1;
            }

            $classes = MClass::all();
            $academicYears = AcademicYear::all();

            return view("pages.report.index", compact('data', 'classes', 'academicYears'));
        } catch (\Throwable $th) {
            return redirect()->route('report.index')->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    public function indexIncome()
    {
        try {
            $data = Income::all();

            foreach ($data as $key => $x) {
                $x['no'] = $key + 1;
            }

            return view("pages.report.income", compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route('report.income.index')->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    public function indexExpense()
    {
        try {
            $data = Expense::all();

            foreach ($data as $key => $x) {
                $x['no'] = $key + 1;
            }

            return view("pages.report.expense", compact('data'));
        } catch (\Throwable $th) {
            return redirect()->route('report.expense.index')->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    public function exportStudent(string $student) {
        try {
            $user = User::find($student);
            $filename = 'Laporan Transaksi SPP ' . $user->first_name . ' ' . $user->last_name . '.xlsx';

            return Excel::download(new SppPerSiswaExport($student), $filename);
        } catch (\Throwable $th) {
            return redirect()->route('report.index')->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    public function exportClass(Request $request) {
        try {
            $classId = $request->query('class_id');
            $academicYearId = $request->query('academic_year_id');

            $class = MClass::find($classId);
            $academicYear = AcademicYear::find($academicYearId);

            $sanitizedYear = str_replace(['/', '\\'], '-', $academicYear->year);
            $filename = 'Laporan Transaksi SPP Kelas ' . $class->name . ' Tahun ' . $sanitizedYear . '.xlsx';

            return Excel::download(new SppPerKelasExport($classId, $academicYearId), $filename);
        } catch (\Throwable $th) {
            return redirect()->route('report.index')->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    public function exportYear(string $academic_year_id) {
        try {

            $academicYear = AcademicYear::find($academic_year_id);

            $sanitizedYear = str_replace(['/', '\\'], '-', $academicYear->year);
            $filename = 'Laporan Transaksi SPP Tahun ' . $sanitizedYear . '.xlsx';

            return Excel::download(new SppPerTahunExport($academic_year_id), $filename);
        } catch (\Throwable $th) {
            return redirect()->route('report.index')->with('error', 'Terjadi kesalahan saat mengambil data.');
        }
    }

    public function exportIncome(Request $request) {
        try {
            $from = $request->from;
            $to = $request->to;

            return Excel::download(new IncomeExport($from, $to), 'Laporan Pemasukan.xlsx');
        } catch (\Throwable $th) {
            return redirect()->route('report.income.index')->with('error', 'Terjadi kesalahan saat export data.');
        }
    }

    public function exportExpense(Request $request) {
        try {
            $from = $request->from;
            $to = $request->to;

            return Excel::download(new ExpenseExport($from, $to), 'Laporan Pengeluaran.xlsx');
        } catch (\Throwable $th) {
            return redirect()->route('report.expense.index')->with('error', 'Terjadi kesalahan saat export data.');
        }
    }
}
