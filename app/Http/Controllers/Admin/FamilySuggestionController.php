<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FamilySuggestion;
use Illuminate\Http\Request;

class FamilySuggestionController extends Controller
{
    public function index(Request $request, $offset = 0, $limit = 10)
    {
        $sort = 'DESC';
        if ($request->get('sort') === 'oldest') {
            $sort = 'ASC';
        }

        $familySuggestions = FamilySuggestion::with(['user:id,name,mobile_code,mobile_number'])
            ->unArchive()
            ->orderBy('id', $sort)
            ->paginate(PAGINATION_COUNT);

        return view('admin.familySuggestions.index', compact('familySuggestions'));
    }
}
