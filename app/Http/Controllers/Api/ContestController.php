<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\ContestRepository;
use App\Models\Contest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContestController extends Controller
{

    public $contest;
    public $contestRepository;

    public function __construct(Contest $contest, ContestRepository $contestRepository)
    {
        $this->contest = $contest;
        $this->contestRepository = $contestRepository;
        $this->middleware('auth:api', ['except' => ['contests', 'details']]);
    }

    public function contests($offset, $limit)
    {
        $contest = $this->contestRepository->contests($offset, $limit);
        return responseJson(200, "success", $contest);
    }

    public function userContests($offset, $limit)
    {
        $contest = $this->contestRepository->userContests($offset, $limit);
        return responseJson(200, "success", $contest);
    }

    public function details($id = 0)
    {
        $contest = $this->contestRepository->findOne($id);
        return responseJson(200, "success", $contest);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'location' => 'required|string|max:1200',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',

            'contributors' => 'nullable|array',
            'contributors.*' => 'required|string',
            'slide_id' => 'required|exists:slides,id',
            'prize' => 'required|string|max:255',
            'prize_type' => 'required|in:نقدي,معنوي',
            
            'contest_type_id' => 'nullable|exists:contests_types,id',
            'city_id' => 'nullable|exists:cities,id',

            // 'prize_type_id' => 'required|exists:prizes_types,id',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        $this->contestRepository->store($request, auth()->user()->id);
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

                    'contributors' => 'nullable|array',
                    'contributors.*' => 'required|string',
                    'slide_id' => 'required|exists:slides,id',
                    'prize' => 'required|string|max:255',
                    'prize_type' => 'required|in:نقدي,معنوي',
                    
                    'city_id' => 'nullable|exists:cities,id',
                    'occasion_type_id' => 'nullable|exists:occasions_types,id',
                ]);
                if ($validator->fails()) {
                    return responseJson(400, "Bad Request", $validator->errors()->first());
                }
    
                $occasion = $this->contestRepository->findOne($id);
                if ($occasion->added_by == auth()->user()->id) {
    
                    $update = $this->contestRepository->update($request, $id);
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
        if($this->contestRepository->accepte($id)) {
            return responseJson(200, "success");
        }else{
            return responseJson(400, "there is something wring");
        }
    }
}
