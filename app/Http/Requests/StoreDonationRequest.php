<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Access is already limited by the auth + role:donor middleware on the route.
        return true;
    }

    public function rules(): array
    {
        $conditions = array_keys(config('ecocycle.conditions'));

        return [
            // Clothing information (stored in items)
            'photo'         => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'category'      => ['required', Rule::in(array_keys(config('ecocycle.categories')))],
            'material'      => ['required', Rule::in(array_keys(config('ecocycle.materials')))],
            'weight_kg'     => ['required', 'numeric', 'min:0.05', 'max:50'],

            // AI result (sent by the browser; empty if the model is unavailable)
            'ai_prediction' => ['nullable', Rule::in($conditions)],
            'ai_confidence' => ['nullable', 'required_with:ai_prediction', 'numeric', 'min:0', 'max:100'],

            // Final condition: the user accepts or corrects the AI prediction
            'condition'     => ['required', Rule::in($conditions)],

            // Handover details, required only for wearable clothing
            'phone'         => ['nullable', 'string', 'max:30'],
            'city'          => ['required_if:condition,wearable', 'nullable', 'string', 'max:100'],
            'method'        => ['required_if:condition,wearable', 'nullable', Rule::in(array_keys(config('ecocycle.donation_methods')))],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'weight_kg' => 'weight',
            'city'      => 'city / location',
            'method'    => 'preferred method',
        ];
    }

    public function messages(): array
    {
        return [
            'city.required_if'   => 'Please enter your city or location for wearable donations.',
            'method.required_if' => 'Please choose how you want to hand over your donation.',
        ];
    }
}