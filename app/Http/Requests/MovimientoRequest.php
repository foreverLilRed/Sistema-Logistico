<?php

namespace App\Http\Requests;

use App;
use App\Repositories\UserRepositoryInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class MovimientoRequest extends FormRequest
{

    private UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
    }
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
            'solicitante_id' => ['required', function ($attribute, $value, $fail) {
                if (!$this->userRepository->existe($value)) {
                    $fail("El solicitante con ID {$value} no existe.");
                }
            }],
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
                foreach ($movibleClass::rules() as $key => $rule) {
                    $baseRules["movible.{$key}"] = is_array($rule) ? $rule : explode('|', $rule);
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
        ];

        if ($this->has('movible.movible_type')) {
            $movibleType = $this->input('movible.movible_type');
            $movibleClass = "App\\Models\\{$movibleType}";

            if (class_exists($movibleClass) && method_exists($movibleClass, 'messages')) {
                foreach ($movibleClass::messages() as $key => $message) {
                    $baseMessages["movible.{$key}"] = $message;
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
        ];

        if ($this->has('movible.movible_type')) {
            $movibleType = $this->input('movible.movible_type');
            $movibleClass = "App\\Models\\{$movibleType}";

            if (class_exists($movibleClass)) {
                if (method_exists($movibleClass, 'attributes')) {
                    foreach ($movibleClass::attributes() as $key => $attribute) {
                        $attributes["movible.{$key}"] = $attribute;
                    }
                } else if (method_exists($movibleClass, 'rules')) {
                    foreach (array_keys($movibleClass::rules()) as $key) {
                        $attributes["movible.{$key}"] = str_replace('_', ' ', $key);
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

        $organizedErrors = [];
        $movibleErrors = [];

        foreach ($errors as $field => $messages) {
            if (str_starts_with($field, 'movible.')) {
                $nestedField = str_replace('movible.', '', $field);
                if ($nestedField !== 'movible_type') {
                    $movibleErrors[$nestedField] = $messages;
                } else {
                    $organizedErrors[$field] = $messages;
                }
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