@extends('layouts.admin')

@section('title')
  {{ __('Manage payroll') }}
@endsection

@section('header')
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-3">Payroll</h1>
  </div>
@endsection

@section('content')
  @php
    $roleSlug = Auth::user()->role->slug;
    $calculateRoute = $roleSlug === 'super-admin'
        ? route('calculate.payroll')
        : ($roleSlug === 'administrator'
            ? route('admin.calculate.payroll')
            : route('manager.calculate.payroll'));
    $pageRoute = $roleSlug === 'super-admin'
        ? route('payroll.create')
        : ($roleSlug === 'administrator'
            ? route('admin.payroll.create')
            : route('manager.payroll.create'));
  @endphp

  <section class="row">
    <div class="col-12">
      <div class="card flex-fill">
        <div class="card-header">
          <form action="{{ $pageRoute }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
              <label for="year" class="form-label">{{ __('Year') }}</label>
              <select name="year" id="year" class="form-select">
                @foreach ($years as $year)
                  <option value="{{ $year }}" @selected((int) $selectedYear === (int) $year)>{{ $year }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label for="month" class="form-label">{{ __('Month') }}</label>
              <select name="month" id="month" class="form-select">
                @foreach ($months as $monthNumber => $monthName)
                  <option value="{{ $monthNumber }}" @selected((int) $selectedMonth === (int) $monthNumber)>{{ $monthName }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <button type="submit" class="btn btn-outline-primary">{{ __('Load Payroll') }}</button>
            </div>
          </form>
          <h5 class="card-title mb-0 mt-3">
            {{ __('Payroll for') }} {{ $months[(int) $selectedMonth] ?? $selectedMonth }}, {{ $selectedYear }}
          </h5>
        </div>
        <div class="table-responsive">
          <table class="table table-hover my-0 table-bordered table-sm">
            <thead>
              <tr>
                <th scope="col" width="200px">{{ __('Employee Name') }}</th>
                <th scope="col">{{ __('Designation') }}</th>
                <th scope="col">{{ __('Basic Salary') }}</th>
                <th scope="col">{{ __('House Rent') }}</th>
                <th scope="col">{{ __('Medical') }}</th>
                <th scope="col">{{ __('Transport') }}</th>
                <th scope="col">{{ __('Phone Bill') }}</th>
                <th scope="col">{{ __('Internet') }}</th>
                <th scope="col">{{ __('Special') }}</th>
                <th scope="col">{{ __('Bonus') }}</th>
                <th scope="col">{{ __('Present') }}</th>
                <th scope="col">{{ __('Absent') }}</th>
                <th scope="col">{{ __('Gross Salary') }}</th>
                {{-- <th scope="col">Overtime</th> --}}
                <th scope="col">{{ __('Provident Fund') }}</th>
                <th scope="col">{{ __('Advanced') }}</th>
                <th scope="col">{{ __('Tax') }}</th>
                <th scope="col">{{ __('Life insurance') }} </th>
                <th scope="col">{{ __('Health insurance') }}</th>
                <th scope="col">{{ __('Deduction') }}</th>
                <th scope="col">{{ __('Net Salary') }}</th>
              </tr>
            </thead>
      
            <tbody>    
              <form action="{{ $calculateRoute }}" method="post">
                @csrf
                <input type="hidden" name="year" value="{{ $selectedYear }}">
                <input type="hidden" name="month" value="{{ $selectedMonth }}">
                <div class="m-2">
                  <button type="submit" class="btn btn-success">{{ __('Generate Payroll') }}</button>
                </div>
                @foreach ($employees as $employee)
                  <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                  <tr class="employee">
                    <td width="200px" class="py-0" >
                      <span style="width: 200px;">{{ $employee->firstname }} {{ $employee->lastname }}</span>
                    </td>
                    <td>{{ $employee->designation->title }}</td>  
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][basic]" class="form-control basic" id="" value="{{ isset($employee->salary->basic) ? $employee->salary->basic : 0 }}" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][house_rent]" class="form-control rent"  id="" value="{{ isset($employee->salary->house_rent) ? $employee->salary->house_rent : 0 }}" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][medical]" class="form-control medical" id="" value="{{ isset($employee->salary->medical) ? $employee->salary->medical : 0 }}" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][transport]" class="form-control transport" id="" value="{{ isset($employee->salary->transport) ? $employee->salary->transport : 0 }}" style="width: 100px" >
                    </td>  
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][phone_bill]" class="form-control mobile" id="" value="{{ isset($employee->salary->phone_bill) ? $employee->salary->phone_bill : 0 }}" style="width: 100px" >
                    </td>  
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][internet_bill]" class="form-control internet" id="" value="{{ isset($employee->salary->internet_bill) ? $employee->salary->internet_bill : 0 }}" style="width: 100px" >
                    </td>  
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][special]" class="form-control special" id="" value="{{ isset($employee->salary->special) ? $employee->salary->special : 0 }}" style="width: 100px" >
                    </td>
                    <td width="">
                        <input type="number" name="payroll[{{ $employee->id }}][bonus]" class="form-control bonus" id="" value="{{ isset($employee->salary->bonus) ? $employee->salary->bonus : 0 }}" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][days_present]" class="form-control present" id="" value="{{ $employee->payroll_present_days }}" readonly style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][days_absent]" class="form-control absent" id="" value="{{ $employee->payroll_absent_days }}" readonly style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][gross_salary]" class="form-control gross" id="" value="" readonly style="width: 100px">
                    </td>  
                    <td width="">
                        <input type="number" name="payroll[{{ $employee->id }}][provident_fund]" class="form-control pf" id="" value="{{ isset($employee->salary->provident_fund) ? $employee->salary->provident_fund : 0 }}" style="width: 100px">
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][advanced]" class="form-control advance" id="" value="0" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][income_tax]" class="form-control tax" id="" value="{{ isset($employee->salary->income_tax) ? $employee->salary->income_tax : 0 }}" style="width: 100px" >
                    </td>
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][life_insurance]" class="form-control life" id="lifeInsurance" value="{{ isset($employee->salary->life_insurance) ? $employee->salary->life_insurance : 0 }}" style="width: 100px" >
                    </td> 
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][health_insurance]" class="form-control health" id="healthInsrance" value="{{ isset($employee->salary->health_insurance) ? $employee->salary->health_insurance : 0 }}" style="width: 100px">
                    </td> 
                    <td width="">
                      <input type="number" name="payroll[{{ $employee->id }}][deduction]" class="form-control deduct" id="" readonly style="width: 100px" >
                    </td>
                    <td width="200px">
                      <input type="number" name="payroll[{{ $employee->id }}][net_salary]" class="form-control net" id="" readonly style="width: 100px" >
                    </td>
                  </tr>
                @endforeach
              </form>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('script')
<script>
  $(document).ready(function() {
      function parseValue($input) {
          return parseFloat($input.val()) || 0;
      }

      function calculateEmployeePayroll($employee) {
          var grossSalary =
              parseValue($employee.find(".basic")) +
              parseValue($employee.find(".rent")) +
              parseValue($employee.find(".medical")) +
              parseValue($employee.find(".transport")) +
              parseValue($employee.find(".mobile")) +
              parseValue($employee.find(".internet")) +
              parseValue($employee.find(".special")) +
              parseValue($employee.find(".bonus"));

          var deductSalary =
              parseValue($employee.find(".pf")) +
              parseValue($employee.find(".advance")) +
              parseValue($employee.find(".tax")) +
              parseValue($employee.find(".life")) +
              parseValue($employee.find(".health"));

          var netSalary = grossSalary - deductSalary;

          $employee.find(".gross").val(grossSalary.toFixed(2));
          $employee.find(".deduct").val(deductSalary.toFixed(2));
          $employee.find(".net").val(netSalary.toFixed(2));
      }

      $(".employee").each(function() {
          calculateEmployeePayroll($(this));
      });

      $(".employee").on("input", "input", function() {
          calculateEmployeePayroll($(this).closest(".employee"));
      });
  });
</script>
@endsection
