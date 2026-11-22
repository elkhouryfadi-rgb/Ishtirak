<?php

namespace App\Http\Requests\Reader;

use Illuminate\Foundation\Http\FormRequest;

class SyncReadingsRequest extends FormRequest
{
    /**
     * Authentication is required.
     *
     * Reader roles and route ownership will be enforced
     * when the team's security layer is integrated.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Validate offline reading batches.
     */
    public function rules(): array
    {
        return [
            'readings' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'readings.*' => [
                'required',
                'array:client_uuid,subscriber_id,current_value,note,recorded_at',
            ],

            'readings.*.client_uuid' => [
                'required',
                'uuid',
                'distinct',
            ],

            'readings.*.subscriber_id' => [
                'required',
                'integer',
                'min:1',
                'distinct',
            ],

            'readings.*.current_value' => [
                'required',
                'numeric',
                'between:0,9999999.9',
                'decimal:0,1',
            ],

            'readings.*.note' => [
                'nullable',
                'string',
                'max:255',
            ],

            'readings.*.recorded_at' => [
                'required',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'readings.required' =>
                'At least one reading is required.',

            'readings.max' =>
                'You can synchronize a maximum of 50 readings at once.',

            'readings.*.client_uuid.uuid' =>
                'Each reading must have a valid UUID.',

            'readings.*.client_uuid.distinct' =>
                'The same reading UUID cannot appear twice in one batch.',

            'readings.*.subscriber_id.distinct' =>
                'A subscriber cannot appear twice in one batch.',

            'readings.*.current_value.between' =>
                'Meter readings must be between 0 and 9999999.9.',

            'readings.*.current_value.decimal' =>
                'Meter readings can have at most one decimal place.',
        ];
    }
}