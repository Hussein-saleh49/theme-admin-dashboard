<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            "address" => "string|required",
            "email" => "required|email",
            "phone" => "required",
            "facebook" => 'nullable|url',
            "instgram" => 'nullable|url',
            "twitter" => 'nullable|url',
            "youtube" => 'nullable|url',
            "linkedin" => 'nullable|url',
         ];
    }
    public function attributes()
    {
        return [
             "address" => __("keywords.address"),
            "email" => __("keywords.email"),
            "phone" => __("keywords.phone"),
            "facbook" => __("keywords.facebook"),
            "instgram" => __("keywords.instgram"),
            "twitter" => __("keywords.twitter"),
            "youtube" => __("keywords.youtube"),
            "linkedin" => __("keywords.linkedin"),
        ];
    }
}
