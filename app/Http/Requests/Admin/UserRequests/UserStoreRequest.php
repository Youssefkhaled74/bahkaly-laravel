<?php

namespace App\Http\Requests\Admin\UserRequests;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'grandfather_name' => 'required|string|max:255',
            'father_grandfather_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'mobile_code' => 'required',
            'mobile_number' => 'required|unique:users,mobile_number|max:20|min:6',
            // 'identifier' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id|max:255',
            'gender' => 'nullable',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'other' => 'nullable|string|max:1200',
            'user_type' => 'required|in:1,2'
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
            'mobile_code.required' => 'يرجى إدخال كود رقم الجوال',
            'mobile_number.required' => 'يرجى إدخال رقم الجوال',
            'mobile_number.digits' => 'رقم الجوال يجب أن يكون مكون من 6 الي 20 رقم',
            'mobile_number.unique' => 'رقم الجوال موجود بالفعل',
            'identifier.required' => 'يرجى إدخال المعرف',
            'city.required' => 'يرجى إدخال المدينة',
            'gender.required' => 'يرجى اختيار نوع الجنس',
            'photo.image' => 'الصورة يجب أن تكون من نوع صورة (JPEG, PNG, JPG, GIF)',
            'photo.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت',
        ];
    }
}
