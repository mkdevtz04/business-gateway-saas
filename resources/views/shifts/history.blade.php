@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Shift History</h1>
        <p class="page-subtitle">{{ $isManager ? 'All clerks' : 'Your shifts' }}</p>
    </div>
    @if(auth()->user()->role === 'clerk')
    @php $openShift = \App\Models\Shift::where('user_id', auth()->id())->whereNull('closed_at')->first(); @endphp
    @if($openShift)
    <a href="{{ route('shifts.close') }}" class="btn btn-danger">
        <i class="fas fa-stop-circle text-xs"></i> Close Current Shift
    </a>
    @else
    <a href="{{ route('shifts.open') }}" class="btn btn-dark">
        <i class="fas fa-play-circle text-xs"></i> Open New Shift
    </a>
    @endif
    @endif
</div>

<div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    @if($isManager)<th>Clerk</th>@endif
                    <th>Opened</th>
                    <th>Closed</th>
                    <th>Opening Float</th>
                    <th>Cash Sales</th>
                    <th>Expected</th>
                    <th>Actual</th>
                    <th>Discrepancy</th>
                    <th>Orders</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shifts as $shift)
                @php
                    $disc = $shift->discrepancy();
                @endphp
                <tr>
                    @if($isManager)
                    <td class="font-medium text-gray-900">{{ $shift->user?->name ?? '—' }}</td>
                    @endif
                    <td class="text-gray-600">{{ $shift->opened_at->format('d M H:i') }}</td>
                    <td class="text-gray-400">{{ $shift->closed_at ? $shift->closed_at->format('d M H:i') : '—' }}</td>
                    <td>{{ $currency }}{{ number_format($shift->opening_float, 2) }}</td>
                    <td class="text-emerald-600 font-medium">{{ $currency }}{{ number_format($shift->cashSales(), 2) }}</td>
                    <td class="font-semibold">{{ $currency }}{{ number_format($shift->expectedCash(), 2) }}</td>
                    <td>{{ $shift->closing_cash !== null ? $currency.number_format($shift->closing_cash, 2) : '—' }}</td>
                    <td>
                        @if($disc !== null)
                        <span class="font-semibold {{ $disc >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $disc >= 0 ? '+' : '' }}{{ $currency }}{{ number_format(abs($disc), 2) }}
                        </span>
                        @else
                        <span class="text-gray-300">—</span>
                        @endif
                    </td>
                    <td class="text-gray-600">{{ $shift->orders_count }}</td>
                    <td>
                        @if($shift->isOpen())
                        <span class="badge badge-green">Open</span>
                        @else
                        <span class="badge badge-gray">Closed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isManager ? 10 : 9 }}" class="text-center py-14 text-gray-400">
                        <i class="fas fa-cash-register text-3xl text-gray-200 block mb-3"></i>
                        No shifts recorded yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shifts->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">{{ $shifts->links() }}</div>
    @endif
</div>
@endsection
