<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by policies
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'institution' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'amount_requested' => 'required|numeric|min:500|max:1000000',
            'project_summary' => 'required|string|max:5000',
            'methodology' => 'required|string|max:5000',
            'timeline' => 'required|string|max:2000',
            'additional_info' => 'nullable|string|max:5000',
            'documents' => 'nullable|array|max:10',
            'documents.*' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'terms' => 'required|accepted',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Your full name is required.',
            'email.required' => 'Your email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'institution.required' => 'The institution name is required.',
            'title.required' => 'The project title is required.',
            'amount_requested.required' => 'The requested amount is required.',
            'amount_requested.min' => 'The requested amount must be at least $500.',
            'amount_requested.max' => 'The requested amount cannot exceed $1,000,000.',
            'project_summary.required' => 'The project summary is required.',
            'methodology.required' => 'The research methodology is required.',
            'timeline.required' => 'The project timeline is required.',
            'documents.*.mimes' => 'Only PDF, DOC, and DOCX files are allowed.',
            'documents.*.max' => 'Each document must not exceed 5MB.',
            'terms.required' => 'You must accept the terms and conditions.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }
}
