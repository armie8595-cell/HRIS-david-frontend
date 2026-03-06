<?php

// File: app/Http/Requests/ApplicantRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_posting_id' => 'required|exists:job_postings,id',
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:500',
            'source'         => 'nullable|in:walk-in,referral,job-portal,social-media,agency',
            'resume_path'    => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'notes'          => 'nullable|string',
            'stage'          => 'nullable|in:applied,screening,exam,interview,job-offer,hired,rejected',
        ];
    }
}
