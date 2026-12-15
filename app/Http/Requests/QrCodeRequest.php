<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QrCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'url'    => 'required|string|url:http,https|max:2048',
            'trackable' => 'nullable|boolean',
            'preset' => 'nullable|in:sm,md,lg',
        ];
    }

    public function messages(): array
    {
        return [
            'url.required' => 'Please enter a URL to generate a QR code.',
            'url.url'      => 'Please enter a valid URL (e.g. https://tinyurls.in/abc).',
            'url.max'      => 'The URL must not exceed 2048 characters.',
            'preset.in'    => 'Invalid size selection. Please choose sm, md, or lg.',
        ];
    }
}
