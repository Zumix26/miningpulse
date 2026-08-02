<?php

declare(strict_types=1);

namespace Infrastructure\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class PlaceDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rack_layout_id' => ['nullable', 'uuid', 'exists:rack_layouts,id'],
            'x_coord' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'y_coord' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
