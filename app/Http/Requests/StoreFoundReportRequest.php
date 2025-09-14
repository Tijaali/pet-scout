<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFoundReportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Change to true to allow all users to make this request
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'firebase_uid' => 'nullable|string|max:128',
            'species'      => 'required|string|in:cat,dog,other',
            'breed'        => 'nullable|string|max:120',
            'colors'       => 'nullable|array',
            'colors.*'     => 'string|max:40',
            'sex'          => 'nullable|string|in:male,female,unknown',
            'collar'       => 'nullable|boolean',
            'markings'     => 'nullable|string',
            'notes'        => 'nullable|string',
            'found_time'   => 'nullable|date',
            'lat'          => 'nullable|numeric|between:-90,90',
            'lng'          => 'nullable|numeric|between:-180,180',
            'image'        => 'required|image',  
        ];
    }
}
