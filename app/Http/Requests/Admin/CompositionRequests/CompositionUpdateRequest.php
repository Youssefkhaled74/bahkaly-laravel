<?php

namespace App\Http\Requests\Admin\CompositionRequests;

use Illuminate\Foundation\Http\FormRequest;

class CompositionUpdateRequest extends FormRequest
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
            'cover' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'book' => 'nullable|file|mimes:pdf,doc,docx|max:51200',
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:1,2',
        ];
    }
}
