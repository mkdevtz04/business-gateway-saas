@extends('layouts.app')

@section('content')
<div class="max-w-2xl">
    <div class="page-header">
        <div>
            <h1 class="page-title">Shop Settings</h1>
            <p class="page-subtitle">Manage your business information and POS preferences</p>
        </div>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PATCH')

        {{-- Business Info --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-sm font-semibold text-gray-900 pb-3 border-b border-gray-100">Business Information</h2>

            <div class="form-group mb-0">
                <label class="form-label">Shop Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $tenant->name) }}"
                       class="form-input @error('name') border-red-400 @enderror" required>
                @error('name')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-group mb-0">
                <label class="form-label">Shop Logo</label>
                @if($tenant->logo_path)
                <div class="flex items-center gap-4 mb-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <img src="{{ asset('storage/' . $tenant->logo_path) }}" alt="Logo" class="w-14 h-14 object-contain rounded-lg">
                    <p class="text-sm text-gray-500">Upload a new file to replace the current logo.</p>
                </div>
                @endif
                <input type="file" name="logo" accept="image/*"
                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                @error('logo')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- POS Preferences --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-sm font-semibold text-gray-900 pb-3 border-b border-gray-100">POS Preferences</h2>

            <div class="form-group mb-0">
                <label class="form-label">Currency Symbol</label>
                <div class="relative max-w-xs">
                    <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $tenant->currency_symbol ?? 'Tsh') }}"
                           class="form-input @error('currency_symbol') border-red-400 @enderror"
                           placeholder="Tsh" maxlength="10" required>
                </div>
                <p class="text-xs text-gray-400 mt-1">e.g. Tsh, KSh, $, £, €</p>
                @error('currency_symbol')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Receipt --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
            <h2 class="text-sm font-semibold text-gray-900 pb-3 border-b border-gray-100">Receipt Customisation</h2>

            <div class="form-group mb-0">
                <label class="form-label">Receipt Header <span class="text-gray-400 font-normal">(optional)</span></label>
                <input type="text" name="receipt_header" value="{{ old('receipt_header', $tenant->receipt_header) }}"
                       class="form-input" placeholder="e.g. Welcome to {{ $tenant->name }}!">
                <p class="text-xs text-gray-400 mt-1">Printed at the top of every receipt.</p>
            </div>

            <div class="form-group mb-0">
                <label class="form-label">Receipt Footer <span class="text-gray-400 font-normal">(optional)</span></label>
                <input type="text" name="receipt_footer" value="{{ old('receipt_footer', $tenant->receipt_footer) }}"
                       class="form-input" placeholder="e.g. Thank you for shopping with us!">
                <p class="text-xs text-gray-400 mt-1">Printed at the bottom of every receipt.</p>
            </div>
        </div>

        {{-- Plan info (read-only) --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="text-sm font-semibold text-gray-900 pb-3 border-b border-gray-100 mb-4">Current Plan</h2>
            <div class="flex items-center justify-between">
                <div>
                    <span class="badge {{ $tenant->plan === 'pro' ? 'badge-blue' : 'badge-gray' }} text-sm px-3 py-1">
                        {{ strtoupper($tenant->plan ?? 'free') }}
                    </span>
                    @if($tenant->plan === 'free')
                    <p class="text-xs text-gray-400 mt-2">Free: 1 clerk · 50 products · 100 orders/month</p>
                    @else
                    <p class="text-xs text-gray-400 mt-2">Pro: Unlimited everything</p>
                    @endif
                </div>
                @if($tenant->plan === 'free')
                <span class="text-xs text-blue-600 font-medium">Contact support to upgrade →</span>
                @endif
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-dark flex-1 justify-center py-2.5">
                <i class="fas fa-save text-xs"></i> Save Settings
            </button>
        </div>
    </form>
</div>
@endsection
