@extends('layouts.master')

@section('title', '📅 التقرير السنوي للسائقين')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">📅 التقرير السنوي للسائقين لسنة {{ $year }}</h2>

        @foreach($report as $row)
            <h4 class="mt-4">{{ $row['driver'] }}</h4>

            <!-- ✅ زر يفتح المودال -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#summaryModal{{ $row['driver_id'] }}">
                الحساب الختامي للسائق
            </button>

            <table class="table table-bordered table-sm">
                <thead class="thead-light">
                    <tr>
                        <th>الشهر</th>
                        <th>الرحلات</th>
                        <th>المكافآت</th>
                        <th>العهد</th>
                        <th>الصافي</th>
                        <th>الرصيد التراكمي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($row['monthly'] as $month => $data)
                        <tr>
                            <td>{{ $month }}</td>
                            <td>{{ $data['trips'] }}</td>
                            <td>{{ number_format($data['bonus'], 2) }}</td>
                            <td>{{ number_format($data['allowance'], 2) }}</td>
                            <td>
                                <strong class="{{ $data['final'] < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($data['final'], 2) }}
                                </strong>
                            </td>
                            <td>
                                <strong class="{{ $data['cumulative'] < 0 ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($data['cumulative'], 2) }}
                                </strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- ✅ المودال الخاص بكل سائق -->
            <div class="modal fade" id="summaryModal{{ $row['driver_id'] }}" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header d-flex align-items-center">
  <h5 class="modal-title flex-grow-1 mb-0 text-truncate" style="min-width:0">
    الحساب الختامي - {{ $row['driver'] }}
  </h5>
  <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

                  <div class="modal-body">
                    @php
                        $totalTrips = collect($row['monthly'])->sum('trips');
                        $totalBonus = collect($row['monthly'])->sum('bonus');
                        $totalAllowance = collect($row['monthly'])->sum('allowance');
                        $totalFinal = collect($row['monthly'])->sum('final');
                        $lastCumulative = collect($row['monthly'])->last()['cumulative'];
                    @endphp

                    <ul class="list-group">
                      <li class="list-group-item">إجمالي الرحلات: {{ $totalTrips }}</li>
                      <li class="list-group-item">إجمالي المكافآت: {{ number_format($totalBonus, 2) }}</li>
                      <li class="list-group-item">إجمالي العهد: {{ number_format($totalAllowance, 2) }}</li>
                      <li class="list-group-item">الصافي الكلي: 
                        <strong class="{{ $totalFinal < 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($totalFinal, 2) }}
                        </strong>
                      </li>
                      <li class="list-group-item">الرصيد التراكمي النهائي: 
                        <strong class="{{ $lastCumulative < 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($lastCumulative, 2) }}
                        </strong>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
        @endforeach
    </div>
@endsection
