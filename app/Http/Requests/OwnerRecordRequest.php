<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OwnerRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tower' => ['nullable', 'string', 'max:20'],
            'unit' => ['nullable', 'string', 'max:50'],
            'parking' => ['nullable', 'string', 'max:50'],
            'contractStart' => ['nullable', 'date'],
            'contractEnd' => ['nullable', 'date', 'after_or_equal:contractStart'],
            'isHistoricalOwner' => ['nullable', 'boolean'],
            'unitUse' => ['nullable', 'string', 'in:owner_occupied,for_rent'],

            'title' => ['nullable', 'string', 'max:30'],
            'first' => ['nullable', 'string', 'max:100'],
            'middle' => ['nullable', 'string', 'max:100'],
            'last' => ['nullable', 'string', 'max:100'],
            'birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:30'],
            'civil' => ['nullable', 'string', 'max:50'],
            'nationality' => ['nullable', 'string', 'max:80'],
            'acr' => ['nullable', 'regex:/^\d{3}(?:-\d{3}){2,}$/'],
            'company' => ['nullable', 'string', 'max:150'],
            'profession' => ['nullable', 'string', 'max:120'],
            'tin' => ['nullable', 'regex:/^\d{3}(?:-\d{3}){2,}$/'],

            'permanent' => ['nullable', 'string'],
            'mailing' => ['nullable', 'string'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'home' => ['nullable', 'string', 'max:30'],
            'work' => ['nullable', 'string', 'max:30'],
            'emailPersonal' => ['nullable', 'email', 'max:150'],
            'emailWork' => ['nullable', 'email', 'max:150'],
            'hobbies' => ['nullable', 'string'],
            'sports' => ['nullable', 'string'],

            'spouseTitle' => ['nullable', 'string', 'max:30'],
            'spouseLast' => ['nullable', 'string', 'max:100'],
            'spouseFirst' => ['nullable', 'string', 'max:100'],
            'spouseMiddle' => ['nullable', 'string', 'max:100'],
            'spouseBirth' => ['nullable', 'date'],
            'spouseGender' => ['nullable', 'string', 'max:30'],
            'spouseCivil' => ['nullable', 'string', 'max:50'],
            'spouseNationality' => ['nullable', 'string', 'max:80'],
            'spouseCompany' => ['nullable', 'string', 'max:150'],
            'spouseProfession' => ['nullable', 'string', 'max:120'],
            'spouseTIN' => ['nullable', 'regex:/^\d{3}(?:-\d{3}){2,}$/'],
            'spouseMobile' => ['nullable', 'string', 'max:30'],
            'spouseHome' => ['nullable', 'string', 'max:30'],
            'spouseWork' => ['nullable', 'string', 'max:30'],
            'spouseEmailPersonal' => ['nullable', 'email', 'max:150'],
            'spouseEmailWork' => ['nullable', 'email', 'max:150'],
            'spouseHobbies' => ['nullable', 'string'],
            'spouseSports' => ['nullable', 'string'],

            'kids' => ['nullable', 'string'],
            'relatives' => ['nullable', 'string'],
            'helpers' => ['nullable', 'string'],
            'needs' => ['nullable', 'string'],
            'vehicles' => ['nullable', 'string'],
            'emergencyList' => ['nullable', 'string'],
            'emergencyName' => ['nullable', 'string'],
            'emergencyRelation' => ['nullable', 'string'],
            'emergencyContact' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'contractEnd.after_or_equal' => 'Contract end must be on or after the contract start date.',
            'unitUse.in' => 'Unit use must be Owner Occupied or For Rent / Vacant.',
            'acr.regex' => 'ACR number must use 3-digit groups separated by dashes.',
            'tin.regex' => 'TIN must use 3-digit groups separated by dashes.',
            'emailPersonal.email' => 'Personal email must be a valid email address.',
            'emailWork.email' => 'Work email must be a valid email address.',
            'spouseTIN.regex' => 'Spouse TIN must use 3-digit groups separated by dashes.',
            'spouseEmailPersonal.email' => 'Spouse personal email must be a valid email address.',
            'spouseEmailWork.email' => 'Spouse work email must be a valid email address.',
        ];
    }
}
