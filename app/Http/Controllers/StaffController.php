<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $units = Unit::with('department', 'users')
            ->accessibleBy($request->user())
            ->get();

        return view('staff.units.index', compact('units'));
    }

    public function show(Unit $unit)
    {
        $this->authorize('view', $unit);
        $unit->load('department', 'users.role');
        return view('staff.units.show', compact('unit'));
    }
}
