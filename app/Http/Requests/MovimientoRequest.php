<?php

namespace App\Http\Requests;

use App;
use Illuminate\Foundation\Http\FormRequest;

class MovimientoRequest extends FormRequest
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
    public function rules(): array{
        $baseRules = [
            'stock_id' => ['required', 'integer'],
            'descripcion' => ['nullable', 'string'],
            'monto' => ['required', 'numeric', 'min:1'],
            'fecha' => ['required', 'date'],
            'observaciones' => ['nullable', 'string'],
            'movible' => ['required', 'array'],  
            'movible.movible_type' => ['required', 'string'],
        ];

        $movibleType = $this->input('movible.movible_type');
        $movibleClass = "App\\Models\\$movibleType";

        if (class_exists($movibleClass)) {
            $movibleInstance = App::make($movibleClass);
            if (method_exists($movibleInstance, 'rules')) {
                foreach ($movibleInstance->rules() as $key => $rule) {
                    $baseRules["movible.$key"] = $rule;
                }
            }
        }

        return $baseRules;
    }

}
