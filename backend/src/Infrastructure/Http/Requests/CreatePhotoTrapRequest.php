<?php

declare(strict_types=1);

namespace Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreatePhotoTrapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hardware_id' => ['required', 'string', 'max:20', 'unique:devices,hardware_id'],
            'connection_type' => ['required', 'string'],
            'gateway_id' => ['nullable', 'uuid', 'exists:devices,id'],
        ];
    }
}
