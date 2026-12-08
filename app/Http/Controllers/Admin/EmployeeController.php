<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public const DEPARTMENTS = ['Engineering', 'Produk', 'Marketing', 'Keuangan', 'Operasional', 'People'];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $employees = User::where('role', 'user')
            ->when($q, fn ($w) => $w->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('employee_no', 'like', "%$q%")))
            ->orderBy('department')->orderBy('name')->get()->each(fn ($u) => $u->setAttribute('left', $u->annualLeaveLeft()));

        return view('admin.employees.index', compact('employees', 'q'));
    }

    public function edit(User $employee)
    {
        abort_unless($employee->role === 'user', 404);

        return view('admin.employees.edit', ['employee' => $employee, 'departments' => self::DEPARTMENTS]);
    }

    public function update(Request $request, User $employee)
    {
        abort_unless($employee->role === 'user', 404);
        $data = $request->validate([
            'employee_no' => ['required', 'string', 'max:20', Rule::unique('users')->ignore($employee->id)],
            'department' => ['required', Rule::in(self::DEPARTMENTS)],
            'position' => ['required', 'string', 'max:60'],
            'joined_at' => ['required', 'date', 'before_or_equal:today'],
            'leave_quota' => ['required', 'integer', 'between:0,30'],
        ]);
        $employee->update($data);

        return redirect()->route('admin.employees.index')->with('ok', 'Data '.$employee->name.' diperbarui.');
    }
}
