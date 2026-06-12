<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\Admin\CityRepository;
use App\Http\Repositories\Eloquent\Admin\CountryRepository;
use App\Http\Repositories\Eloquent\Admin\InfoRepository;
use App\Http\Repositories\Eloquent\Admin\PrizesTypeRepository;
use App\Http\Repositories\Eloquent\Admin\QualificationRepository;
use App\Http\Repositories\Eloquent\Admin\SlideRepository;
use App\Http\Repositories\Eloquent\Admin\UserRepository;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public $user;
    public $cityRepository;
    public $prizesTypeRepository;
    public $slideRepository;
    public $infoRepository;
    public $userRepository;
    public $countryRepository;
    public $qualificationRepository;

    public function __construct(
        User $user, CityRepository $cityRepository, PrizesTypeRepository $prizesTypeRepository, SlideRepository $slideRepository,
        InfoRepository $infoRepository, UserRepository $userRepository, CountryRepository $countryRepository, 
        QualificationRepository $qualificationRepository
    )
    {
        $this->user = $user;
        $this->cityRepository = $cityRepository;
        $this->prizesTypeRepository = $prizesTypeRepository;
        $this->slideRepository = $slideRepository;
        $this->infoRepository = $infoRepository;
        $this->userRepository = $userRepository;
        $this->countryRepository = $countryRepository;
        $this->qualificationRepository = $qualificationRepository;
        $this->middleware('auth:api', ['except' => ['test', 'info', 'cities', 'prize_type', 'slides', 'users', 'accredited_users']]);
    }

    public function test(Request $request)
    {
        return $request->all();
    }

    public function info()
    {
        $info = $this->infoRepository->getfirst();
        $info->goals = json_decode($info->goals, true);
        $info->terms = json_decode($info->terms, true);
        $info->privacy_policies = json_decode($info->privacy_policies, true);
        return responseJson(200, "success", $info);
    }

    public function cities(Request $request)
    {
        return $this->cityRepository->getDataApi($request);
    }

    public function prize_type(Request $request)
    {
        return $this->prizesTypeRepository->search($request);
    }

    public function slides(Request $request)
    {
        return $this->slideRepository->getDataApi($request);
    }

    public function countries(Request $request)
    {
        return $this->countryRepository->getDataApi($request);
    }

    public function qualifications(Request $request)
    {
        return $this->qualificationRepository->getDataApi($request);
    }

    public function users(Request $request)
    {
        return $this->userRepository->search($request);
    }

    public function accredited_users(Request $request)
    {
        return $this->userRepository->accreditedUsersApi($request);
    }
}
