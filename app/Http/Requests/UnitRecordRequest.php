<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnitRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tower' => ['required', 'string', 'in:Tower 1,Tower 2'],
            'unit_no' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string', 'in:Occupied,Vacant,Under Maintenance,Maintenance'],
        ];
    }

    public function messages(): array
    {
        return [
            'tower.required' => 'Please select a tower.',
            'tower.in' => 'Tower must be Tower 1 or Tower 2 only.',
            'unit_no.required' => 'Please select a unit number.',
            'status.required' => 'Please select a status.',
            'status.in' => 'Status must be Occupied, Vacant, or Under Maintenance.',
        ];
    }
}
