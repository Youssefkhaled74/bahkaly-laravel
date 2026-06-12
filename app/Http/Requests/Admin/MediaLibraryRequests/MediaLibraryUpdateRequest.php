<?php

namespace App\Http\Requests\Admin\MediaLibraryRequests;

use Illuminate\Foundation\Http\FormRequest;

class MediaLibraryUpdateRequest extends FormRequest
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
        // $id = $this->route('id'); // get from route
        // $id = $this->request->get('user_id'); // get from in blade
        return [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'link' => 'required|string|max:1200',
            'user_id' => 'required|exists:users,id',
            // 'file' => 'nullable|max:4500',
        ];
    }
}
