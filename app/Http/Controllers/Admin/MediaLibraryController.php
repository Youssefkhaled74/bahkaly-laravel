<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\MediaLibraryRepository;
use App\Http\Requests\Admin\MediaLibraryRequests\MediaLibraryStoreRequest;
use App\Http\Requests\Admin\MediaLibraryRequests\MediaLibraryUpdateRequest;

class MediaLibraryController extends Controller
{

    public $mediaLibrary;

    public function __construct(MediaLibraryRepository $mediaLibrary)
    {
        $this->mediaLibrary = $mediaLibrary;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->mediaLibrary->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->mediaLibrary->create();
    }

    public function store(MediaLibraryStoreRequest $request)
    {
        try{
            $this->mediaLibrary->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->mediaLibrary->edit($id);
    }

    public function update(MediaLibraryUpdateRequest $request, $id)
    {
        try{
            $this->mediaLibrary->update($request, $id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function activate(Request $request)
    {
        try{
            $this->mediaLibrary->activate($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function delete(Request $request)
    {
        try{
            $this->mediaLibrary->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->mediaLibrary->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->mediaLibrary->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->mediaLibrary->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->mediaLibrary->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->mediaLibrary->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->mediaLibrary->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->mediaLibrary->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->mediaLibrary->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}