<?php

namespace App\Http\Requests\Admin\CompositionRequests;

use Illuminate\Foundation\Http\FormRequest;

class CompositionStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'cover' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
            'book' => 'required|file|mimes:pdf,doc,docx|max:51200',
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:1,2',
        ];
    }
}
