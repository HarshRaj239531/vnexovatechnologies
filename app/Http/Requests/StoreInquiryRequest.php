<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var array<string, string> $topics */
        $topics = config('company.inquiry_topics', []);

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:160'],
            'organization' => ['nullable', 'string', 'max:160'],
            'topic' => ['required', 'string', Rule::in(array_keys($topics))],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'source_page' => ['nullable', 'string', Rule::in(['home', 'contact', 'ventures', 'services', 'about'])],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter a valid email address.',
            'email.email' => 'Please provide a properly formatted email address.',
            'topic.in' => 'Please select a valid inquiry topic.',
            'message.required' => 'Please include a brief note about your inquiry.',
            'message.min' => 'Your message should be at least 10 characters long.',
            'website.max' => 'Unable to process this submission.',
        ];
    }
}
