<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\Admin\CityRepository;
use App\Http\Repositories\Eloquent\Admin\ContestsTypeRepository;
use App\Http\Repositories\Eloquent\Admin\HomeRepository;
use App\Http\Repositories\Eloquent\Admin\OccasionsTypeRepository;
use App\Http\Repositories\Eloquent\Admin\PrizesTypeRepository;
use App\Http\Repositories\Eloquent\Admin\SlideRepository;
use App\Http\Repositories\Eloquent\Admin\UserRepository;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public $home;
    public $cityRepository;
    public $contestsTypeRepository;
    public $occasionsTypeRepository;
    public $slideRepository;
    public $prizesTypeRepository;
    public $userRepository;

    public function __construct(
        HomeRepository $home, CityRepository $cityRepository, ContestsTypeRepository $contestsTypeRepository, OccasionsTypeRepository $occasionsTypeRepository,
        SlideRepository $slideRepository, PrizesTypeRepository $prizesTypeRepository, UserRepository $userRepository
    )
    {
        $this->home = $home;
        $this->cityRepository = $cityRepository;
        $this->contestsTypeRepository = $contestsTypeRepository;
        $this->occasionsTypeRepository = $occasionsTypeRepository;
        $this->slideRepository = $slideRepository;
        $this->prizesTypeRepository = $prizesTypeRepository;
        $this->userRepository = $userRepository;
    }

    public function home()
    {
        return $this->home->home();
    }

    public function cities(Request $request)
    {
        return $this->cityRepository->search($request);
    }

    public function contestsTypes(Request $request)
    {
        return $this->occasionsTypeRepository->search($request);
    }

    public function occasionsTypes(Request $request)
    {
        return $this->contestsTypeRepository->search($request);
    }

    public function slides(Request $request)
    {
        return $this->slideRepository->search($request);
    }

    public function prizeTypes(Request $request)
    {
        return $this->slideRepository->search($request);
    }

    public function users(Request $request)
    {
        return $this->userRepository->search($request);
    }

}
