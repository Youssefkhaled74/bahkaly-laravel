<?php

namespace App\Http\Requests\Admin\CessationRequests;

use Illuminate\Foundation\Http\FormRequest;

class CessationStoreRequest extends FormRequest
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
            'desc' => 'required|string|max:1200',
            'about' => 'required|string|max:1200',
            'about_system' => 'required|string|max:1200',
            'message' => 'required|string|max:1200',
            'vision' => 'required|string|max:1200',
            'cessation_goals' => 'required|array',
            'cessation_goals.*' => 'required|string',
        ];
    }
}
