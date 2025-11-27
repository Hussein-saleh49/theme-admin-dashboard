<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTestmonialRequest extends FormRequest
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
             "name"       => "required|string|max:250",
             "position"       => "required|string|max:250",
            "description" => "nullable|string|min:10|max:1050",
            "image"        => "nullable|image|mimes:png,jpg,jpeg",

        ];
    }

     public function attributes()
    {
        return [
            "name"       => __("keywords.name"),
            "position"       => __("keywords.position"),
            "description" => __("keywords.description"),
            "image"        => __("keywords.image"),
        ];
    }
}
