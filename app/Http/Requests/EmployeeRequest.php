<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employee = $this->route('employee');

        $rules = [
            'matricule' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'matricule')->ignore($employee),
            ],

            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];

        foreach (array_keys(Employee::INDICATORS) as $key) {
            $rules[$key] = [
                'bail',
                'required',
                'regex:/^\d+$/',
                'integer',
                'min:0',
                'max:100',
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [
            'matricule.required' => 'Please enter the matricule.',
            'matricule.string' => 'The matricule must be valid text.',
            'matricule.max' => 'The matricule cannot exceed 50 characters.',
            'matricule.unique' => 'This matricule is already used by another employee.',

            'full_name.required' => 'Please enter the employee full name.',
            'full_name.string' => 'The full name must contain valid text.',
            'full_name.max' => 'The full name cannot exceed 255 characters.',

            'photo.image' => 'Please upload a valid image.',
            'photo.mimes' => 'Only JPG, PNG and WEBP images are allowed.',
            'photo.max' => 'The photo must not exceed 2 MB.',
            'photo.uploaded' => 'The uploaded photo is too large. Maximum allowed size is 2 MB.',
        ];

        foreach (Employee::INDICATORS as $key => $label) {
            $messages["$key.required"] = "Please enter the $label percentage.";
            $messages["$key.regex"] = "The $label must contain numbers only (no letters or symbols).";
            $messages["$key.integer"] = "The $label must be a whole number.";
            $messages["$key.min"] = "The $label cannot be less than 0%.";
            $messages["$key.max"] = "The $label cannot exceed 100%.";
        }

        return $messages;
    }
}
