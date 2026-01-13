<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class UpdateApplicationStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only admins can update application status
        return Auth::check() && Auth::user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $application = $this->route('application');
        
        return [
            'status' => [
                'required',
                'string',
                'in:' . implode(',', Application::getStatuses())
            ],
            'review_notes' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:status,rejected'
            ],
            'progress' => [
                'required',
                'integer',
                'min:0',
                'max:100'
            ]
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
            'status.required' => 'The status field is required.',
            'status.in' => 'The selected status is invalid.',
            'review_notes.required_if' => 'Review notes are required when rejecting an application.',
            'review_notes.max' => 'Review notes cannot exceed 1000 characters.',
            'progress.required' => 'The progress field is required.',
            'progress.integer' => 'Progress must be a whole number.',
            'progress.min' => 'Progress cannot be less than 0.',
            'progress.max' => 'Progress cannot exceed 100.',
        ];
    }
}
