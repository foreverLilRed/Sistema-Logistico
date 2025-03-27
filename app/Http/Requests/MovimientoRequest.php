<?php

namespace App\Http\Requests;

use App;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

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
     */
    public function rules(): array
    {
        $baseRules = [
            'stock_id' => ['required', 'exists:stocks,id'],
            'descripcion' => ['nullable', 'string'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'fecha' => ['required', 'date'],
            'observaciones' => ['nullable', 'string'],
            'movible' => ['required', 'array'],
            'movible.movible_type' => ['required', 'string'],
        ];

        if ($this->has('movible.movible_type')) {
            $movibleType = $this->input('movible.movible_type');
            $movibleClass = "App\\Models\\{$movibleType}";

            if (class_exists($movibleClass) && method_exists($movibleClass, 'rules')) {
                $baseRules['movible.data'] = ['required', 'array'];
                foreach ($movibleClass::rules() as $key => $rule) {
                    $baseRules["movible.data.{$key}"] = is_array($rule) ? $rule : explode('|', $rule);
                }
            }
        }

        return $baseRules;
    }

    /**
     * Custom validation messages in Spanish.
     */
    public function messages(): array
    {
        $baseMessages = [
            'stock_id.required' => 'El campo stock es obligatorio.',
            'stock_id.exists' => 'No se encontró un stock válido.',
            'descripcion.string' => 'La descripción debe ser un texto válido.',
            'monto.required' => 'El monto es obligatorio.',
            'monto.numeric' => 'El monto debe ser un número.',
            'monto.min' => 'El monto debe ser al menos :min.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha debe ser válida.',
            'observaciones.string' => 'Las observaciones deben ser un texto válido.',
            'movible.required' => 'El campo movible es obligatorio.',
            'movible.movible_type.required' => 'El tipo de movimiento es obligatorio.',
            'movible.data.required' => 'Los datos del movimiento son obligatorios.',
            'movible.data.array' => 'Los datos del movimiento deben ser un objeto.',
        ];

        if ($this->has('movible.movible_type')) {
            $movibleType = $this->input('movible.movible_type');
            $movibleClass = "App\\Models\\{$movibleType}";

            if (class_exists($movibleClass) && method_exists($movibleClass, 'messages')) {
                foreach ($movibleClass::messages() as $key => $message) {
                    $baseMessages["movible.data.{$key}"] = $message;
                }
            }
        }

        return $baseMessages;
    }

    /**
     * Custom attribute names for validation messages.
     */
    public function attributes(): array
    {
        $attributes = [
            'movible.movible_type' => 'tipo de movimiento',
            'movible.data' => 'datos del movimiento',
        ];

        if ($this->has('movible.movible_type')) {
            $movibleType = $this->input('movible.movible_type');
            $movibleClass = "App\\Models\\{$movibleType}";

            if (class_exists($movibleClass)) {
                if (method_exists($movibleClass, 'attributes')) {
                    foreach ($movibleClass::attributes() as $key => $attribute) {
                        $attributes["movible.data.{$key}"] = $attribute;
                    }
                } else if (method_exists($movibleClass, 'rules')) {
                    foreach (array_keys($movibleClass::rules()) as $key) {
                        $attributes["movible.data.{$key}"] = str_replace('_', ' ', $key);
                    }
                }
            }
        }

        return $attributes;
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->toArray();

        // Reorganizar los errores para agrupar los de movible.data bajo movible
        $organizedErrors = [];
        $movibleErrors = [];

        foreach ($errors as $field => $messages) {
            if (str_starts_with($field, 'movible.data.')) {
                $nestedField = str_replace('movible.data.', '', $field);
                $movibleErrors[$nestedField] = $messages;
            } elseif (str_starts_with($field, 'movible.')) {
                $movibleErrors[$field] = $messages;
            } else {
                $organizedErrors[$field] = $messages;
            }
        }

        if (!empty($movibleErrors)) {
            $organizedErrors['movible'] = $movibleErrors;
        }

        throw new HttpResponseException(
            response()->json([
                'message' => 'Error de validación',
                'errors' => $organizedErrors
            ], 422)
        );
    }
}