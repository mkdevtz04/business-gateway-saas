<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function open()
    {
        $activeShift = Shift::where('user_id', auth()->id())->whereNull('closed_at')->latest()->first();

        if ($activeShift) {
            return redirect()->route('pos.index')->with('warning', 'You already have an open shift.');
        }

        return view('shifts.open');
    }

    public function start(Request $request)
    {
        $request->validate([
            'opening_float' => 'required|numeric|min:0',
        ]);

        Shift::create([
            'user_id'       => auth()->id(),
            'opening_float' => $request->opening_float,
            'opened_at'     => now(),
        ]);

        return redirect()->route('pos.index')->with('success', 'Shift opened. Ready to sell!');
    }

    public function close()
    {
        $shift = Shift::where('user_id', auth()->id())->whereNull('closed_at')->latest()->first();

        if (!$shift) {
            return redirect()->route('shifts.open')->with('warning', 'No open shift found.');
        }

        $shift->loadCount('orders');

        return view('shifts.close', compact('shift'));
    }

    public function finish(Request $request)
    {
        $shift = Shift::where('user_id', auth()->id())->whereNull('closed_at')->latest()->first();

        if (!$shift) {
            return redirect()->route('shifts.open');
        }

        $request->validate([
            'closing_cash' => 'required|numeric|min:0',
            'notes'        => 'nullable|string|max:500',
        ]);

        $shift->update([
            'closing_cash' => $request->closing_cash,
            'notes'        => $request->notes,
            'closed_at'    => now(),
        ]);

        return redirect()->route('shifts.history')->with('success', 'Shift closed successfully.');
    }

    public function history()
    {
        $isManager = in_array(auth()->user()->role, ['admin', 'owner']);

        $query = Shift::with('user')->withCount('orders')->latest('opened_at');

        if (!$isManager) {
            $query->where('user_id', auth()->id());
        }

        $shifts = $query->paginate(20);

        return view('shifts.history', compact('shifts', 'isManager'));
    }
}
