<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\CompositionRepository;
use App\Http\Requests\Admin\CompositionRequests\CompositionStoreRequest;
use App\Http\Requests\Admin\CompositionRequests\CompositionUpdateRequest;

class CompositionController extends Controller
{

    public $compositions;

    public function __construct(CompositionRepository $compositions)
    {
        $this->compositions = $compositions;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->compositions->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->compositions->create();
    }

    public function store(CompositionStoreRequest $request)
    {
        try{
            $this->compositions->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->compositions->edit($id);
    }

    public function update(CompositionUpdateRequest $request, $id)
    {
        try{
            $this->compositions->update($request, $id);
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
            $this->compositions->activate($request->record_id);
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
            $this->compositions->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->compositions->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->compositions->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->compositions->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->compositions->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->compositions->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->compositions->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->compositions->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->compositions->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}