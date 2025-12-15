<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Department;
use App\Models\Unit;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $userCount = User::count();
        $roleCount = Role::count();
        $departmentCount = Department::count();
        $unitCount = Unit::count();

        return view('admin.admin', compact('userCount', 'roleCount', 'departmentCount', 'unitCount'));
    }

    public function departments()
    {
        $departments = Department::all();
        return view('admin.department', compact('departments'));
    }

    public function units()
    {
        $units = Unit::with('department')->get();
        return view('admin.unit', compact('units'));
    }
}
