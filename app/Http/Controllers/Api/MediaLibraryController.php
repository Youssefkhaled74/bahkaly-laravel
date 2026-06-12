<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\MediaLibraryRepository;
use App\Models\MediaLibrary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MediaLibraryController extends Controller
{

    public $mediaLibrary;
    public $mediaLibraryRepository;

    public function __construct(MediaLibrary $mediaLibrary, MediaLibraryRepository $mediaLibraryRepository)
    {
        $this->mediaLibrary = $mediaLibrary;
        $this->mediaLibraryRepository = $mediaLibraryRepository;
        $this->middleware('auth:api', ['except' => ['mediaLibraries', 'details']]);
    }

    public function mediaLibraries($offset, $limit)
    {
        $mediaLibraries = $this->mediaLibraryRepository->mediaLibraries($offset, $limit);
        return responseJson(200, "success", $mediaLibraries);
    }

    public function userMediaLibraries($offset, $limit)
    {
        $occasions = $this->mediaLibraryRepository->userMediaLibraries($offset, $limit);
        return responseJson(200, "success", $occasions);
    }

    public function details($id = 0)
    {
        $mediaLibrary = $this->mediaLibraryRepository->findOne($id);
        return responseJson(200, "success", $mediaLibrary);
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'link' => 'nullable|url|max:1200',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        $this->mediaLibraryRepository->store($request, auth()->user()->id);
        return responseJson(200, "success");
    }

    public function update(Request $request, $id = 0)
    {
        try {
            if ($id > 0) {

                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:254',
                    'desc' => 'required|string|max:1200',
                    'link' => 'nullable|url|max:1200',
                ]);
                if ($validator->fails()) {
                    return responseJson(400, "Bad Request", $validator->errors()->first());
                }

                $occasion = $this->mediaLibraryRepository->findOne($id);
                if ($occasion->added_by == auth()->user()->id) {

                    $update = $this->mediaLibraryRepository->update($request, $id);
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

}
