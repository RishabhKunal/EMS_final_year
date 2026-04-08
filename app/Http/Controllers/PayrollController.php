<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return $this->payrollGeneratorView($request);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        return $this->payrollGeneratorView($request);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // foreach ($request->employee_id as $index => $employeeId) {
        //     $data = [
        //         'employee_id' => $employeeId,
        //         'basic' => $request->basic[$index],
        //         'house_rent' => $request->house_rent[$index],
        //         'medical' => $request->medical[$index],
        //         'transport' => $request->transport[$index],
        //         'special' => $request->special[$index],
        //         'bonus' => $request->bonus[$index],
        //         'present' => $request->present[$index],
        //         'absent' => $request->absent[$index],
        //         'gross_salary' => $request->gross_salary[$index],
        //         'provident_fund' => $request->provident_fund[$index],
        //         'advanced' => $request->advanced[$index],
        //         'tax' => $request->tax[$index],
        //         'life_insurance' => $request->life_insurance[$index],
        //         'health_insurance' => $request->health_insurance[$index],
        //         'deduction' => $request->deduction[$index],
        //         'net_salary' => $request->net_salary[$index],
        //     ];
    
        //     // Create a new payroll entry
        //     Payroll::create($employees);
        // }
    
        // return redirect()->back()->with('success', 'Payroll data has been saved successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payroll $payroll)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payroll $payroll)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payroll $payroll)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payroll $payroll)
    {
        //
    }

    public function grossSalary() {
        $employees = Employee::all();
        return view('admin.payroll.gross', compact('employees'));
    }

    public function calculatePayroll(Request $request) {
        $selectedYear = (int) $request->input('year', now()->year);
        $selectedMonth = (int) $request->input('month', now()->month);

        if ($request->filled('payroll')) {
            foreach ($request->payroll as $employeeId => $payrollData) {
                if (! Employee::whereKey($employeeId)->exists()) {
                    continue;
                }

                Payroll::updateOrCreate(
                    [
                        'employee_id' => $employeeId,
                        'year' => $selectedYear,
                        'month' => $selectedMonth,
                    ],
                    [
                        'basic' => $payrollData['basic'] ?? 0,
                        'house_rent' => $payrollData['house_rent'] ?? 0,
                        'medical' => $payrollData['medical'] ?? 0,
                        'transport' => $payrollData['transport'] ?? 0,
                        'phone_bill' => $payrollData['phone_bill'] ?? 0,
                        'internet_bill' => $payrollData['internet_bill'] ?? 0,
                        'special' => $payrollData['special'] ?? 0,
                        'days_present' => $payrollData['days_present'] ?? 0,
                        'days_absent' => $payrollData['days_absent'] ?? 0,
                        'gross_salary' => $payrollData['gross_salary'] ?? 0,
                        'provident_fund' => $payrollData['provident_fund'] ?? 0,
                        'income_tax' => $payrollData['income_tax'] ?? 0,
                        'life_insurance' => $payrollData['life_insurance'] ?? 0,
                        'health_insurance' => $payrollData['health_insurance'] ?? 0,
                        'deduction' => $payrollData['deduction'] ?? 0,
                        'net_salary' => $payrollData['net_salary'] ?? 0,
                    ]
                );
            }
        }

        return back()->with('success', 'Payroll generated successfully.');
    }

    public function sheetReport()
    {
        $employees = Employee::with('designation')->get();
        $months = $this->months();
        $years = range(now()->year - 2, now()->year + 1);

        return view('admin.payroll.report', compact('employees', 'months', 'years'));
    }

    public function generateReport(Request $request)
    {
        $selectedYear = $request->input('year');
        $selectedMonth = $request->input('month');
        $employees = Employee::with('designation')->get();
        $months = $this->months();
        $years = range(now()->year - 2, now()->year + 1);
        $salaryData = [];

        if ($selectedYear && $selectedMonth) {
            $salaryData = Payroll::whereIn('employee_id', $employees->pluck('id'))
                ->where('year', $selectedYear)
                ->where('month', $selectedMonth)
                ->with('employee.designation')
                ->get();
        }

        // if ($selectedYear && $selectedMonth) {
        //     $salaryData = Payroll::whereYear('year', $selectedYear)
        //         ->whereMonth('month', $selectedMonth)
        //         ->with('employee') // Load the employee relationship
        //         ->get();
    
        //     return view('admin.payroll.report', compact('salaryData', 'selectedYear', 'selectedMonth'));
        // }
    
        // return view('admin.payroll.report');

        return view('admin.payroll.report', compact('employees', 'months', 'years', 'selectedYear', 'selectedMonth', 'salaryData'));
    }

    private function payrollGeneratorView(Request $request)
    {
        $selectedYear = (int) $request->input('year', now()->year);
        $selectedMonth = (int) $request->input('month', now()->month);
        $period = Carbon::createFromDate($selectedYear, $selectedMonth, 1);
        $daysInMonth = $period->daysInMonth;

        $presentDaysByEmployee = Attendance::query()
            ->selectRaw('employee_id, COUNT(*) as present_days')
            ->whereYear('attendance_date', $selectedYear)
            ->whereMonth('attendance_date', $selectedMonth)
            ->where('status', 1)
            ->groupBy('employee_id')
            ->pluck('present_days', 'employee_id');

        $employees = Employee::with(['salary', 'designation'])->get()->map(function ($employee) use ($presentDaysByEmployee, $daysInMonth) {
            $employee->payroll_present_days = (int) ($presentDaysByEmployee[$employee->id] ?? 0);
            $employee->payroll_absent_days = max($daysInMonth - $employee->payroll_present_days, 0);

            return $employee;
        });

        $months = $this->months();
        $years = range(now()->year - 2, now()->year + 1);

        return view('admin.payroll.index', compact('employees', 'selectedYear', 'selectedMonth', 'months', 'years'));
    }

    private function months(): array
    {
        return [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
    }
}
