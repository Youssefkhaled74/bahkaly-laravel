<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FamilySuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FamilySuggestionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:5000',
        ]);

        if ($validator->fails()) {
            return responseJson(400, 'Bad Request', $validator->errors()->first());
        }

        FamilySuggestion::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => auth()->id(),
        ]);

        return responseJson(200, 'success');
    }
}
