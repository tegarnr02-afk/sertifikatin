<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlogRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    return [
      'title' => ['required', 'string', 'max:255'],
      'slug' => ['required', 'string', 'max:255', Rule::unique('blogs', 'slug')->ignore($this->blog)],
      'excerpt' => ['required', 'string', 'max:500'],
      'content' => ['required', 'string'],
      'category_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
      'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
      'is_published' => ['nullable', 'boolean'],
    ];
  }
}