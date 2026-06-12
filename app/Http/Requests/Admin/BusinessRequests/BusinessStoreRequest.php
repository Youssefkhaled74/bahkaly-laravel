<?php

namespace App\Http\Requests\Admin\BusinessRequests;

use Illuminate\Foundation\Http\FormRequest;

class BusinessStoreRequest extends FormRequest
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
            // 'desc' => 'required|string|max:1200',
            'link' => 'required|url|max:1200',
            'file' => 'required|max:4500',
        ];
    }
}
