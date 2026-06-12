<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\ContestRepository;
use App\Http\Requests\Admin\ContestRequests\ContestStoreRequest;
use App\Http\Requests\Admin\ContestRequests\ContestUpdateRequest;

class ContestController extends Controller
{

    public $contests;

    public function __construct(ContestRepository $contests)
    {
        $this->contests = $contests;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->contests->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->contests->create();
    }

    public function store(ContestStoreRequest $request)
    {
        try{
            $this->contests->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            dd($e);
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->contests->edit($id);
    }

    public function update(ContestUpdateRequest $request, $id)
    {
        try{
            $this->contests->update($request, $id);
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
            $this->contests->activate($request->record_id);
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
            $this->contests->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->contests->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->contests->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->contests->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->contests->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->contests->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->contests->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->contests->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->contests->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}