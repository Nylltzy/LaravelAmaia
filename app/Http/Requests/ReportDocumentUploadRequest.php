<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportDocumentUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'residentId' => ['required', 'integer'],
            'residentType' => ['required', 'string', 'in:Owner,Tenant'],
            'tower' => ['required', 'string', 'max:50'],
            'unit' => ['required', 'string', 'max:50'],
            'residentName' => ['required', 'string', 'max:255'],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'residentId.required' => 'Please select a resident before uploading documents.',
            'residentType.in' => 'Resident type must be either Owner or Tenant.',
            'documents.required' => 'Please upload at least one document.',
            'documents.*.mimes' => 'Documents must be PDF or image files.',
            'documents.*.max' => 'Each file must be 10MB or smaller.',
        ];
    }
}
