<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Repositories\Eloquent\CompositionRepository;
use App\Models\Composition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CompositionController extends Controller
{

    public $composition;
    public $compositionRepository;

    public function __construct(Composition $composition, CompositionRepository $compositionRepository)
    {
        $this->composition = $composition;
        $this->compositionRepository = $compositionRepository;
        $this->middleware('auth:api', ['except' => ['compositions', 'details']]);
    }

    public function compositions($offset, $limit)
    {
        $compositions = $this->compositionRepository->compositions($offset, $limit);
        return responseJson(200, "success", $compositions);
    }

    public function userCompositions($offset, $limit)
    {
        $occasions = $this->compositionRepository->userCompositions($offset, $limit);
        return responseJson(200, "success", $occasions);
    }

    public function details($id = 0)
    {
        $composition = $this->compositionRepository->findOne($id);
        return responseJson(200, "success", $composition);
    }

    public function store(Request $request)
    {
        $fileErrors = [];
        if ($request->hasFile('book') && !$request->file('book')->isValid()) {
            $code = $request->file('book')->getError();
            $fileErrors[] = 'book: ' . $this->uploadErrorMsg($code);
        }
        if ($request->hasFile('cover') && !$request->file('cover')->isValid()) {
            $code = $request->file('cover')->getError();
            $fileErrors[] = 'cover: ' . $this->uploadErrorMsg($code);
        }
        if ($fileErrors) {
            return responseJson(400, "Upload Error", implode(' | ', $fileErrors));
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'cover' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
            'book' => 'required|file|mimes:pdf,doc,docx|max:51200',
            'type' => 'required|in:1,2',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        $this->compositionRepository->store($request, auth()->user()->id);
        return responseJson(200, "success");
    }

    private function uploadErrorMsg($code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE   => 'File size exceeds server limit (upload_max_filesize).',
            UPLOAD_ERR_FORM_SIZE   => 'File size exceeds the form MAX_FILE_SIZE directive.',
            UPLOAD_ERR_PARTIAL     => 'The file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE     => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR  => 'Server missing temporary folder.',
            UPLOAD_ERR_CANT_WRITE  => 'Failed to write file to disk on server.',
            UPLOAD_ERR_EXTENSION   => 'A server extension blocked the upload.',
            default                => 'Unknown upload error (code ' . $code . ').',
        };
    }

    public function update(Request $request, $id = 0)
    {
        try {
            if ($id > 0) {

                $fileErrors = [];
                if ($request->hasFile('book') && !$request->file('book')->isValid()) {
                    $code = $request->file('book')->getError();
                    $fileErrors[] = 'book: ' . $this->uploadErrorMsg($code);
                }
                if ($request->hasFile('cover') && !$request->file('cover')->isValid()) {
                    $code = $request->file('cover')->getError();
                    $fileErrors[] = 'cover: ' . $this->uploadErrorMsg($code);
                }
                if ($fileErrors) {
                    return responseJson(400, "Upload Error", implode(' | ', $fileErrors));
                }

                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:254',
                    'desc' => 'required|string|max:1200',
                    'cover' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
                    'book' => 'nullable|file|mimes:pdf,doc,docx|max:51200',
                    'type' => 'required|in:1,2',
                ]);
                if ($validator->fails()) {
                    return responseJson(400, "Bad Request", $validator->errors()->first());
                }

                $occasion = $this->compositionRepository->findOne($id);
                if ($occasion->added_by == auth()->user()->id) {

                    $update = $this->compositionRepository->update($request, $id);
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
