<?php

namespace App\Http\Requests\Admin\MediaLibraryRequests;

use Illuminate\Foundation\Http\FormRequest;

class MediaLibraryStoreRequest extends FormRequest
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
            'link' => 'required|string|max:1200',
            'user_id' => 'required|exists:users,id',
            // 'file' => 'required|max:4500',
        ];
    }
}
