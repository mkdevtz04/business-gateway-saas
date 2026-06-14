@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-6">
    <div class="page-header">
        <div>
            <h1 class="page-title">Close Shift</h1>
            <p class="page-subtitle">Opened {{ $shift->opened_at->format('d M Y H:i') }}</p>
        </div>
    </div>

    {{-- Shift summary --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-5 shadow-sm space-y-3">
        <h2 class="text-sm font-semibold text-gray-700 mb-3">Shift Summary</h2>

        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Opening Float</span>
            <span class="font-semibold">{{ $currency }}{{ number_format($shift->opening_float, 2) }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Cash Sales</span>
            <span class="font-semibold text-emerald-600">+ {{ $currency }}{{ number_format($shift->cashSales(), 2) }}</span>
        </div>
        <div class="border-t border-gray-100 pt-3 flex justify-between text-sm font-bold">
            <span class="text-gray-800">Expected Cash in Drawer</span>
            <span>{{ $currency }}{{ number_format($shift->expectedCash(), 2) }}</span>
        </div>
        <div class="flex justify-between text-sm text-gray-400">
            <span>Total Orders This Shift</span>
            <span>{{ $shift->orders_count }}</span>
        </div>
    </div>

    {{-- Close form --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('shifts.finish') }}" class="space-y-5">
            @csrf

            <div class="form-group mb-0">
                <label class="form-label">Actual Cash Counted <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-medium text-sm">
                        {{ $currency }}
                    </span>
                    <input type="number" name="closing_cash" step="0.01" min="0"
                           class="form-input pl-7 @error('closing_cash') border-red-400 @enderror"
                           placeholder="0.00" autofocus required>
                </div>
                @error('closing_cash')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group mb-0">
                <label class="form-label">Notes <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="notes" rows="2" class="form-input resize-none"
                          placeholder="Any discrepancy notes…">{{ old('notes') }}</textarea>
            </div>

            <button type="submit"
                    class="w-full btn justify-center py-3 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-xl text-sm">
                <i class="fas fa-stop-circle"></i> Close Shift
            </button>
        </form>
    </div>
</div>
@endsection
