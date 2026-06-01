<?php

namespace App\Http\Controllers;

use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Services\AuditService;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('crud.index', [
            'title' => __('messages.departments'),
            'route' => 'departments',
            'columns' => ['department_name', 'printer_model'],
            'rows' => Department::latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('crud.form', ['title' => __('messages.new_department'), 'route' => 'departments', 'fields' => $this->fields()]);
    }

    public function store(DepartmentRequest $request, AuditService $audit)
    {
        $row = Department::create($this->data($request->validated()));
        $audit->log('create', $row, null, $row->toArray());

        return redirect()->route('departments.index')->with('success', __('messages.saved'));
    }

    public function edit(Department $department)
    {
        return view('crud.form', ['title' => __('messages.edit_department'), 'route' => 'departments', 'row' => $department, 'fields' => $this->fields()]);
    }

    public function update(DepartmentRequest $request, Department $department, AuditService $audit)
    {
        $old = $department->toArray();
        $department->update($this->data($request->validated()));
        $audit->log('update', $department, $old, $department->toArray());

        return redirect()->route('departments.index')->with('success', __('messages.saved'));
    }

    public function destroy(Department $department, AuditService $audit)
    {
        $old = $department->toArray();
        $department->delete();
        $audit->log('delete', $department, $old, null);

        return back()->with('success', __('messages.deleted'));
    }

    private function fields(): array
    {
        return ['department_name' => 'text', 'printer_model' => 'text', 'notes' => 'textarea'];
    }

    private function data(array $validated): array
    {
        $name = $validated['department_name'];

        return [
            'name_ar' => $name,
            'name_en' => $name,
            'printer_model' => $validated['printer_model'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];
    }
}
