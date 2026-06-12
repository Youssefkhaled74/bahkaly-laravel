<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\OccasionRepository;
use App\Models\Occasion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OccasionController extends Controller
{

    public $occasion;
    public $occasionRepository;

    public function __construct(Occasion $occasion, OccasionRepository $occasionRepository)
    {
        $this->occasion = $occasion;
        $this->occasionRepository = $occasionRepository;
        $this->middleware('auth:api', ['except' => ['occasions', 'details']]);
    }

    public function occasions($offset, $limit)
    {
        $occasions = $this->occasionRepository->occasions($offset, $limit);
        return responseJson(200, "success", $occasions);
    }

    public function userOccasions($offset, $limit)
    {
        $occasions = $this->occasionRepository->userOccasions($offset, $limit);
        return responseJson(200, "success", $occasions);
    }

    public function details($id = 0)
    {
        $occasion = $this->occasionRepository->findOne($id);
        return responseJson(200, "success", $occasion);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'location' => 'required|string|max:500',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'city_id' => 'nullable|exists:cities,id',
            'occasion_type_id' => 'nullable|exists:occasions_types,id',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        $this->occasionRepository->store($request, auth()->user()->id);
        return responseJson(200, "success");
    }

    public function update(Request $request, $id = 0)
    {
        try {
            if ($id > 0) {
    
                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:254',
                    'desc' => 'required|string|max:1200',
                    'location' => 'required|string|max:500',
                    'date' => 'required|date',
                    'time' => 'required|date_format:H:i',
                    'city_id' => 'nullable|exists:cities,id',
                    'occasion_type_id' => 'nullable|exists:occasions_types,id',
                ]);
                if ($validator->fails()) {
                    return responseJson(400, "Bad Request", $validator->errors()->first());
                }
    
                $occasion = $this->occasionRepository->findOne($id);
                if ($occasion->added_by == auth()->user()->id) {
    
                    $update = $this->occasionRepository->update($request, $id);
                    if (!$update) {
                        return responseJson(400, "Bad Request");
                    }
                }else{
                    return responseJson(400, "There Is Something Wrong");
                }
            }
            return responseJson(200, "success");
        } catch (\Exception $e) {
            return responseJson(400, "There Is Something Wrong");
        }
    }

    public function accepte($id = 0)
    {
        if($this->occasionRepository->accepte($id)) {
            return responseJson(200, "success");
        }else{
            return responseJson(400, "there is something wring");
        }
    }
}
