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
        $err = $this->checkUploadedFile('book', 'required|file|mimes:pdf,doc,docx|max:51200');
        if ($err) return $err;
        $err = $this->checkUploadedFile('cover', 'required|file|mimes:jpg,jpeg,png,webp|max:5120');
        if ($err) return $err;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:254',
            'desc' => 'required|string|max:1200',
            'cover' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
            'book' => 'required|file|mimes:pdf,doc,docx|max:51200',
            'type' => 'required|in:1,2',
        ], [
            'book.uploaded' => 'The book file upload failed. Check server upload_max_filesize / post_max_size, or the file may be corrupted.',
            'cover.uploaded' => 'The cover image upload failed. Check server upload_max_filesize / post_max_size, or the file may be corrupted.',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        $this->compositionRepository->store($request, auth()->user()->id);
        return responseJson(200, "success");
    }

    private function checkUploadedFile($field, $rules)
    {
        $val = Validator::make(request()->all(), [$field => $rules], [
            $field . '.uploaded' => 'The ' . $field . ' upload failed. Server limit (upload_max_filesize=' . ini_get('upload_max_filesize') . ', post_max_size=' . ini_get('post_max_size') . ') may be too small, or the file is corrupted.',
        ]);
        if ($val->fails()) {
            $msg = $val->errors()->first();
            if (request()->hasFile($field) && !request()->file($field)->isValid()) {
                $code = request()->file($field)->getError();
                $msg .= ' [PHP error code: ' . $code . ' - ';
                $msg .= match ($code) {
                    UPLOAD_ERR_INI_SIZE   => 'file exceeds upload_max_filesize',
                    UPLOAD_ERR_FORM_SIZE   => 'file exceeds MAX_FILE_SIZE',
                    UPLOAD_ERR_PARTIAL     => 'partial upload',
                    UPLOAD_ERR_NO_FILE     => 'no file uploaded',
                    UPLOAD_ERR_NO_TMP_DIR  => 'server missing tmp dir',
                    UPLOAD_ERR_CANT_WRITE  => 'server disk write failed',
                    UPLOAD_ERR_EXTENSION   => 'blocked by extension',
                    default                => 'unknown error',
                } . ']';
            }
            return responseJson(400, "Upload Error", $msg);
        }
        return null;
    }

    public function update(Request $request, $id = 0)
    {
        try {
            if ($id > 0) {

                $err = $this->checkUploadedFile('book', 'nullable|file|mimes:pdf,doc,docx|max:51200');
                if ($err) return $err;
                $err = $this->checkUploadedFile('cover', 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120');
                if ($err) return $err;

                $validator = Validator::make($request->all(), [
                    'name' => 'required|string|max:254',
                    'desc' => 'required|string|max:1200',
                    'cover' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
                    'book' => 'nullable|file|mimes:pdf,doc,docx|max:51200',
                    'type' => 'required|in:1,2',
                ], [
                    'book.uploaded' => 'The book file upload failed. Check server upload_max_filesize / post_max_size, or the file may be corrupted.',
                    'cover.uploaded' => 'The cover image upload failed. Check server upload_max_filesize / post_max_size, or the file may be corrupted.',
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
