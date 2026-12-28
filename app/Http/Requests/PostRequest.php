<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return ! $post || $this->user()->can('update', $post);
    }

    public function rules(): array
    {
        $required = $this->isMethod('patch') ? 'sometimes|required' : 'required';

        return [
            'title' => "$required|string|max:255",
            'category_id' => "$required|exists:categories,id",
            'body' => "$required|string",
            'status' => "$required|in:draft,published",
        ];
    }
}
