<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApiUserRegisterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email|max:150',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Maǵlıwmat kiritiliwi shárt',
            'name.max' => 'Simvollardıń maksimal sanı 150',
            'name.string' => 'At maydanı qatar bolıwı kerek',

            'email.required' => 'Maǵlıwmat kiritiliwi shárt',
            'email.max' => 'Simvollardıń maksimal sanı 150',
            'email.email' => 'email qáte kiritilgen',
            'email.unique' => 'Bul email bazada aldin paydalanılǵan',

            'password.required' => 'Maǵlıwmat kiritiliwi shárt',
            'password.min' => 'Simvollardıń minimal sanı 8',
            'password.max' => 'Simvollardıń maksimal sanı 150',
            'password.confirmed' => 'Paroller mas kelmedi',
        ];
    }
}
