<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreTermRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'admin']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'term_qq' => 'required|max:255|unique:terms',
            'term_ru' => 'required|max:255|unique:terms',
            'term_en' => 'required|max:255|unique:terms',
            'category_id' => 'required|exists:term_categories,id',
            'katex' => 'required'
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
            'term_qq.required' => 'Maǵlıwmat kiritiliwi shárt',
            'term_qq.max' => 'Simvollardıń maksimal sanı 255',
            'term_qq.unique' => 'Termin bazaǵa kiritilgen',
            'term_ru.required' => 'Maǵlıwmat kiritiliwi shárt',
            'term_ru.max' => 'Simvollardıń maksimal sanı 255',
            'term_ru.unique' => 'Termin bazaǵa kiritilgen',
            'term_en.required' => 'Maǵlıwmat kiritiliwi shárt',
            'term_en.max' => 'Simvollardıń maksimal sanı 255',
            'term_en.unique' => 'Termin bazaǵa kiritilgen',
            'category_id.required' => 'Maǵlıwmat kiritiliwi shárt',
            'katex.required' => 'Maǵlıwmat kiritiliwi shárt',
        ];
    }
}
