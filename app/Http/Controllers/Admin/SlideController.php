<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\SlideRepository;
use App\Http\Requests\Admin\SlideRequests\SlideStoreRequest;
use App\Http\Requests\Admin\SlideRequests\SlideUpdateRequest;

class SlideController extends Controller
{

    public $slides;

    public function __construct(SlideRepository $slides)
    {
        $this->slides = $slides;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->slides->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->slides->create();
    }

    public function store(SlideStoreRequest $request)
    {
        try{
            $this->slides->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->slides->edit($id);
    }

    public function update(SlideUpdateRequest $request, $id)
    {
        try{
            $this->slides->update($request, $id);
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
            $this->slides->activate($request->record_id);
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
            $this->slides->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->slides->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->slides->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->slides->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->slides->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->slides->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->slides->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->slides->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->slides->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}