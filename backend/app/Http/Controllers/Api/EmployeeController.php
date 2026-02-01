<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index() {
        // Urutkan dari yang terbaru (descending)
        return response()->json(Employee::orderBy('id', 'desc')->get());
    }

    public function store(Request $request) {
        // Validasi sederhana
        $request->validate([
            'nip' => 'required|unique:employees',
            'name' => 'required',
            'position' => 'required'
        ]);

        $employee = Employee::create($request->all());
        return response()->json($employee, 201);
    }

    // Fungsi Update
    public function update(Request $request, $id) {
        $employee = Employee::find($id);
        
        if (!$employee) {
            return response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
        }

        // Update data
        $employee->update($request->all());

        return response()->json(['message' => 'Data berhasil diupdate', 'data' => $employee]);
    }

    // Fungsi Delete
    public function destroy($id) {
        $employee = Employee::find($id);
        
        if (!$employee) {
            return response()->json(['message' => 'Pegawai tidak ditemukan'], 404);
        }

        $employee->delete();
        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}