<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public $user;
    public $userRepository;

    public function __construct(User $user)
    {
        $this->user = $user;
        $this->middleware('auth:api', ['except' => []]);
    }

    public function details($id)
    {
        $user = $this->user->where('id', $id)->first();
        return responseJson(200, "success", $user);
    }

}
