<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\ContestsTypeRepository;
use App\Http\Requests\Admin\ContestsTypeRequests\ContestsTypeStoreRequest;
use App\Http\Requests\Admin\ContestsTypeRequests\ContestsTypeUpdateRequest;

class ContestsTypeController extends Controller
{

    public $contestsTypes;

    public function __construct(ContestsTypeRepository $contestsTypes)
    {
        $this->contestsTypes = $contestsTypes;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->contestsTypes->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->contestsTypes->create();
    }

    public function store(ContestsTypeStoreRequest $request)
    {
        try{
            $this->contestsTypes->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->contestsTypes->edit($id);
    }

    public function update(ContestsTypeUpdateRequest $request, $id)
    {
        try{
            $this->contestsTypes->update($request, $id);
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
            $this->contestsTypes->activate($request->record_id);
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
            $this->contestsTypes->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->contestsTypes->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->contestsTypes->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->contestsTypes->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->contestsTypes->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->contestsTypes->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->contestsTypes->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->contestsTypes->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->contestsTypes->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}