<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.employee.index', compact('employees'));
    }

    public function create()
    {
        return view('admin.employee.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->storePhoto($request);
        }

        Employee::create($data);

        return redirect()->route('admin.employee.index')->with('success', 'A munkatárs sikeresen hozzáadva.');
    }

    public function edit(Employee $employee)
    {
        return view('admin.employee.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $employee->deletePhoto();
            $data['photo'] = $this->storePhoto($request);
        } elseif ($request->boolean('remove_photo')) {
            $employee->deletePhoto();
            $data['photo'] = null;
        }

        $employee->update($data);

        return redirect()->route('admin.employee.index')->with('success', 'A munkatárs adatai sikeresen frissítve.');
    }

    public function destroy(Employee $employee)
    {
        $employee->deletePhoto();
        $employee->delete();

        return redirect()->route('admin.employee.index')->with('success', 'A munkatárs törölve.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'photo' => 'nullable|image|max:4096',
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ]);

        unset($data['photo']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function storePhoto(Request $request): string
    {
        $file = $request->file('photo');
        $filename = uniqid('employee_') . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('storage/employees'), $filename);

        return '/storage/employees/' . $filename;
    }
}
