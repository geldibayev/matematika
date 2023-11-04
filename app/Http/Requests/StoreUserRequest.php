<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'admin']);;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:150|unique:users,name',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:8|max:150|confirmed',
            'role_id' => 'required|exists:roles,id',
        ];
    }
    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required' => 'Maǵlıwmat kiritiliwi shárt',
            'name.max' => 'Simvollardıń maksimal sanı 150',
            'name.unique' => 'Bul at bazada aldin paydalanılǵan',

            'email.required' => 'Maǵlıwmat kiritiliwi shárt',
            'email.max' => 'Simvollardıń maksimal sanı 150',
            'email.unique' => 'Bul at bazada aldin paydalanılǵan',

            'password.required' => 'Maǵlıwmat kiritiliwi shárt',
            'password.min' => 'Simvollardıń minimal sanı 8',
            'password.max' => 'Simvollardıń maksimal sanı 150',
            'password.confirmed' => 'Paroller mas kelmedi',

            'role_id.required' => 'Maǵlıwmat kiritiliwi shárt',
        ];
    }
}
