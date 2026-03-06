<?php

// File: app/Http/Requests/JobPostingRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobPostingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'         => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'position_id'   => 'required|exists:positions,id',
            'employment_type'=> 'required|in:full-time,part-time,contractual,project-based,internship',
            'level'         => 'required|in:entry,mid,senior,lead,manager,managerial,executive',
            'slots'         => 'required|integer|min:1',
            'description'   => 'required|string',
            'requirements'  => 'required|string',
            'salary_min'    => 'nullable|numeric|min:0',
            'salary_max'    => 'nullable|numeric|min:0|gte:salary_min',
            'deadline'      => 'required|date|after_or_equal:today',
            'status'        => 'required|in:draft,open,closed,on-hold',
        ];
    }

    public function messages(): array
    {
        return [
            'salary_max.gte' => 'Salary max must be greater than or equal to salary min.',
        ];
    }
}
