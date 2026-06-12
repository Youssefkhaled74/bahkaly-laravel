<?php

namespace App\Http\Requests\Admin\OccasionRequests;

use Illuminate\Foundation\Http\FormRequest;

class OccasionUpdateRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:254',
            'occasion_type_id' => 'nullable|exists:occasions_types,id',
            'desc' => 'required|string|max:1200',
            'location' => 'required|string|max:500',
            'city_id' => 'nullable|exists:cities,id',
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
        ];
    }
}
