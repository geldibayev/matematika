<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'files' => 'required',
            'files.*' => 'mimes:png,jpg|max:10240',
        ];
    }

    public function messages()
    {
        return [
            'files.required' => 'Maǵlıwmat kiritiliwi shárt',
            'files.*.mimes' => 'Fayl formatı png yamasa jpg bolıwı kerek',
            'files.*.max' => 'Fayldıń maksimal ólshemi 10 megabayt',
        ];
    }
}
