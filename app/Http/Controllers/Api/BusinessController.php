<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\BusinessRepository;
use App\Models\Business;
use Illuminate\Http\Request;

class BusinessController extends Controller
{

    public $business;
    public $businessRepository;

    public function __construct(Business $business, BusinessRepository $businessRepository)
    {
        $this->business = $business;
        $this->businessRepository = $businessRepository;
        $this->middleware('auth:api', ['except' => ['business', 'details']]);
    }

    public function business($offset, $limit)
    {
        $business = $this->businessRepository->business($offset, $limit);
        return responseJson(200, "success", $business);
    }

    public function details($id = 0)
    {
        $business = $this->businessRepository->findOne($id);
        return responseJson(200, "success", $business);
    }

}
