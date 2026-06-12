<?php

namespace App\Http\Requests\Admin\ContestRequests;

use Illuminate\Foundation\Http\FormRequest;

class ContestUpdateRequest extends FormRequest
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
            'desc' => 'required|string|max:1200',
            'location' => 'required|string|max:500',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'contest_type_id' => 'nullable|exists:contests_types,id',
            'slide_id' => 'required|exists:slides,id',
            'user_id' => 'required|exists:users,id',
            'prize_type' => 'required|in:نقدي,معنوي',
            'prize' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'contributors' => 'nullable|array',
            'contributors.*' => 'required|string',
            'participants' => 'nullable|array',
            'participants.*' => 'required|string',
            // 'prize_type_id' => 'required|exists:prizes_types,id',
        ];
    }
}
