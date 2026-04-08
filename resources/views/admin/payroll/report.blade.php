@extends('layouts.admin')

@section('title')
  {{ __('Manage payroll') }}
@endsection

@section('header')
  @php
    $roleSlug = Auth::user()->role->slug;
    $reportRoute = $roleSlug === 'super-admin'
        ? route('payroll.report')
        : ($roleSlug === 'administrator'
            ? route('admin.payroll.report')
            : route('manager.payroll.report'));
    $generateRoute = $roleSlug === 'super-admin'
        ? route('generate.payroll')
        : ($roleSlug === 'administrator'
            ? route('admin.generate.payroll')
            : route('manager.generate.payroll'));
  @endphp
  <div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-3">Payroll</h1>
    <a href="{{ $reportRoute }}" class="btn btn-secondary">
      <i class="fas fa-arrow-left"></i>
      <span class="ps-1">{{ __('Back') }}</span>
    </a>
  </div>
@endsection

@section('content')
<section class="row">
  <div class="col-12">
    <div class="card flex-fill">
      <div class="card-header">              
        <h5 class="card-title mb-0">{{ __('Employees Daily Attendance') }}</h5>
      </div>
      <div class="card-body">
        <form action="{{ $generateRoute }}" method="POST">
          @csrf
          <div class="row g-3">
            <div class="col-3">
              <select name="year" class="form-select" id="year">
                <option value="">{{ __('Choose Year') }}</option>
                @foreach ($years as $year)
                  <option value="{{ $year }}" @selected(isset($selectedYear) && (int) $selectedYear === (int) $year)>{{ $year }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-3">
              <select name="month" class="form-select" id="month">
                <option value="">{{ __('Choose Month') }}</option>
                @foreach ($months as $monthNumber => $monthName)
                  <option value="{{ $monthNumber }}" @selected(isset($selectedMonth) && (int) $selectedMonth === (int) $monthNumber)>{{ $monthName }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-6">
              <button type="submit" class="btn btn-primary">{{ __('Generate') }}</button>
            </div>
          </div>
      </form>
      </div>
      <div class="table-responsive">
        @if(isset($selectedYear) && isset($selectedMonth))
          <h2 class="px-3">Salary Sheet for {{ $months[(int) $selectedMonth] ?? $selectedMonth }}/{{ $selectedYear }}</h2>
          <table class="table table-hover my-0 table-bordered">
            <thead>
              <tr>
                <th scope="col" width="200px">{{ __('Employee Name') }}</th>
                <th scope="col">{{ __('Employee Position') }}</th>
                <th scope="col">Basic Salary</th>
                <th scope="col">House rent</th>
                <th scope="col">Medical Allowance</th>
                <th scope="col">Transport Allowance</th>
                <th scope="col">Phone Bill</th>
                <th scope="col">Internet Bill</th>
                <th scope="col">special Allowance</th>
                <th scope="col">Present</th>
                <th scope="col">Absent</th>
                <th scope="col">Gross Salary</th>
                <th scope="col">Provident Fund</th>
                <th scope="col">Tax</th>
                <th scope="col">Life insurance </th>
                <th scope="col">Health insurance</th>
                <th scope="col">Deduction</th>
                <th scope="col">Net Salary</th>
              </tr>
            </thead>
                <tbody>
                  @foreach ($salaryData as $data)
                  <tr>
                      <td>{{ $data->employee->firstname }} {{ $data->employee->lastname }}</td>
                      <td>{{ $data->employee->designation->title ?? 'N/A' }}</td>
                      <td>{{ $data->basic }}</td>
                      <td>{{ $data->house_rent }}</td>
                      <td>{{ $data->medical }}</td>
                      <td>{{ $data->transport }}</td>
                      <td>{{ $data->phone_bill }}</td>
                      <td>{{ $data->internet_bill }}</td>
                      <td>{{ $data->special }}</td>
                      <td>{{ $data->days_present }}</td>
                      <td>{{ $data->days_absent }}</td>
                      <td>{{ $data->gross_salary }}</td>
                      <td>{{ $data->provident_fund }}</td>
                      <td>{{ $data->income_tax }}</td>
                      <td>{{ $data->life_insurance }}</td>
                      <td>{{ $data->health_insurance }}</td>
                      <td>{{ $data->deduction }}</td>
                      <td>{{ $data->net_salary }}</td>
                  </tr>
                  @endforeach
                </tbody>
          </table>
        @elseif(request()->isMethod('post'))
          <div class="p-3">
            <p class="mb-0">{{ __('No generated payroll was found for the selected month and year.') }}</p>
          </div>
        @endif
      </div>
      
    </div>
  </div>
    
</section>
@endsection
