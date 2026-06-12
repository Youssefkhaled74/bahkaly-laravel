<?php

namespace App\Http\Requests\Admin\PrizesTypeRequests;

use Illuminate\Foundation\Http\FormRequest;

class PrizesTypeStoreRequest extends FormRequest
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
            'name' => 'required|string|max:254|unique:prizes_types,name'
        ];
    }
}
