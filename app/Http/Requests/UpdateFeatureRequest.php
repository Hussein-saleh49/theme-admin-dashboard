<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFeatureRequest extends FormRequest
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
              
            "title"       => "required|string|max:250",
            "description" => "nullable|string|min:10|max:1050",
            "icon"        => "required|string",

        
        ];
    }

     public function attributes()
    {   
        return [
            "title"       => __("keywords.title"),
            "description" => __("keywords.description"),
            "icon"        => __("keywords.icon"),
        ];
    }
}
