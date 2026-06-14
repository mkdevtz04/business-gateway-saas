@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-8">
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-100 mb-4">
            <i class="fas fa-cash-register text-blue-600 text-2xl"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Open Shift</h1>
        <p class="text-gray-500 mt-1">Count your starting cash and open your shift to begin selling.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
        <form method="POST" action="{{ route('shifts.start') }}" class="space-y-5">
            @csrf

            <div class="form-group mb-0">
                <label class="form-label">Opening Float (Cash in Drawer)</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 font-medium text-sm">
                        {{ $currency }}
                    </span>
                    <input type="number" name="opening_float" step="0.01" min="0" value="{{ old('opening_float', '0.00') }}"
                           class="form-input pl-7 @error('opening_float') border-red-400 @enderror"
                           placeholder="0.00" autofocus>
                </div>
                @error('opening_float')<p class="form-error">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-400 mt-1">Enter 0 if starting with no cash.</p>
            </div>

            <button type="submit" class="w-full btn btn-dark justify-center py-3 text-base">
                <i class="fas fa-play-circle"></i> Open Shift & Go to POS
            </button>
        </form>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">
        {{ now()->format('l, d M Y · H:i') }}
    </p>
</div>
@endsection
