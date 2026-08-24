<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'name' => ['required', 'string', 'max:255'],
      'slug' => ['required', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($this->service)],
      'category_id' => ['required', 'integer', 'exists:categories,id'],
      'short_description' => ['required', 'string', 'max:500'],
      'description' => ['required', 'string'],
      'icon' => ['nullable', 'string', 'max:100'],
      'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
      'benefits' => ['nullable', 'string'],
      'steps' => ['nullable', 'string'],
      'requirements' => ['nullable', 'string'],
      'status' => ['required', Rule::in(['active', 'inactive'])],
      'sort_order' => ['nullable', 'integer', 'min:0'],
      'prices' => ['nullable', 'array'],
      'prices.*.label' => ['required_with:prices', 'string', 'max:255'],
      'prices.*.desc' => ['nullable', 'string', 'max:255'],
      'prices.*.price' => ['required_with:prices', 'string', 'max:100'],
      'prices.*.note' => ['nullable', 'boolean'],
    ];
  }
}