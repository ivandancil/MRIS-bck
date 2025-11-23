<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\EmployeeResource;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    // ---------------- Employee ID Generator ----------------
    private function generateEmployeeID()
    {
        $year = date('Y');

        // Get last employee created this year
        $lastEmployee = Employee::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastEmployee) {
            return 'RMP-' . $year . '-00001';
        }

        $lastNumber = (int) substr($lastEmployee->employeeID, -5);
        $nextNumber = $lastNumber + 1;

        return 'RMP-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

            // ---------------- Get Next Employee ID ----------------
        public function getNextEmployeeID()
        {
            $employeeID = $this->generateEmployeeID();

            return response()->json([
                'nextID' => $employeeID
            ]);
        }


    // ---------------- List All Employees ----------------
    public function index()
    {
        $employees = Employee::all();

        if ($employees->isEmpty()) {
            return response()->json([]);
        }

        return response()->json([
            'message' => 'Employees retrieved successfully',
            'data' => EmployeeResource::collection($employees),
        ], 200);
    }

    // ---------------- Store Employee ----------------
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lastname'     => 'required|string|max:255',
            'firstname'    => 'required|string|max:255',
            'middlename'   => 'nullable|string|max:255',
            'sex'          => 'required|in:Male,Female,Other',
            'dateOfBirth'  => 'required|date',
            'civilStatus'  => 'required|string|in:Single,Married,Divorced,Widowed',
            'phoneNumber'  => 'required|string|max:15|regex:/^[0-9+\-\s]+$/',
            'address'      => 'required|string',
            'jobPosition'  => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'All fields are mandatory',
                'errors'  => $validator->messages(),
            ], 422);
        }

        $employeeID = $this->generateEmployeeID();

        $employee = Employee::create([
            'employeeID'   => $employeeID,
            'lastname'     => $request->lastname,
            'firstname'    => $request->firstname,
            'middlename'   => $request->middlename ?? null,
            'sex'          => $request->sex,
            'dateOfBirth'  => $request->dateOfBirth,
            'civilStatus'  => $request->civilStatus,
            'phoneNumber'  => $request->phoneNumber,
            'address'      => $request->address,
            'jobPosition'  => $request->jobPosition,
        ]);

        return response()->json([
            'message' => 'Employee Added Successfully',
            'data' => new EmployeeResource($employee),
        ], 200);
    }

    // ---------------- Show Single Employee ----------------
    public function show(Employee $employee)
    {
        return new EmployeeResource($employee);
    }

    // ---------------- Update Employee ----------------
    public function update(Request $request, Employee $employee)
    {
        $validator = Validator::make($request->all(), [
            'lastname'     => 'required|string|max:255',
            'firstname'    => 'required|string|max:255',
            'middlename'   => 'nullable|string|max:255',
            'sex'          => 'required|in:Male,Female,Other',
            'dateOfBirth'  => 'required|date',
            'civilStatus'  => 'required|string|in:Single,Married,Divorced,Widowed',
            'phoneNumber'  => 'required|string|max:15|regex:/^[0-9+\-\s]+$/',
            'address'      => 'required|string',
            'jobPosition'  => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'All fields are mandatory',
                'errors'  => $validator->messages(),
            ], 422);
        }

        $employee->update([
            'lastname'     => $request->lastname,
            'firstname'    => $request->firstname,
            'middlename'   => $request->middlename ?? null,
            'sex'          => $request->sex,
            'dateOfBirth'  => $request->dateOfBirth,
            'civilStatus'  => $request->civilStatus,
            'phoneNumber'  => $request->phoneNumber,
            'address'      => $request->address,
            'jobPosition'  => $request->jobPosition,
        ]);

        return response()->json([
            'message' => 'Employee Updated Successfully',
            'data' => new EmployeeResource($employee),
        ], 200);
    }

    // ---------------- Delete Employee ----------------
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->json([
            'message' => 'Employee deleted successfully',
        ], 200);
    }

    // ---------------- Get Total Employees ----------------
    public function getTotalEmployees()
    {
        $count = Employee::count();
        return response()->json(['total' => $count]);
    }
}
