<?php

namespace App\Http\Requests\Admin\UserRequests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
        $id = $this->route('id'); // get from route
        // $id = $this->request->get('user_id'); // get from in blade
        // 'name' => 'required|string|max:254|unique:users,name,' . $id
        return [
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'grandfather_name' => 'required|string|max:255',
            'father_grandfather_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'يرجى إدخال الاسم الأول',
            'father_name.required' => 'يرجى إدخال اسم الأب',
            'grandfather_name.required' => 'يرجى إدخال اسم الجد',
            'father_grandfather_name.required' => 'يرجى إدخال اسم والد الجد',
            'mother_name.required' => 'يرجى إدخال اسم الأم',
        ];
    }
}
