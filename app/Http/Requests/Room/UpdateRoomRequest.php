<?php

namespace App\Http\Requests\Room;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        // every field is optional on update, but if sent it must still be valid
        return [
            'hotel_id' => ['sometimes', 'required', 'integer', 'exists:hotels,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'price_per_night' => ['sometimes', 'required', 'numeric', 'min:0'],
            'max_occupancy' => ['sometimes', 'required', 'integer', 'min:1', 'max:20'],
            'available_rooms' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000'],
        ];
    }
}
