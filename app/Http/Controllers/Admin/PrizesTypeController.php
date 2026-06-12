<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\PrizesTypeRepository;
use App\Http\Requests\Admin\PrizesTypeRequests\PrizesTypeStoreRequest;
use App\Http\Requests\Admin\PrizesTypeRequests\PrizesTypeUpdateRequest;

class PrizesTypeController extends Controller
{

    public $prizesTypes;

    public function __construct(PrizesTypeRepository $prizesTypes)
    {
        $this->prizesTypes = $prizesTypes;
    }

    public function index($offset, $limit)
    {
        try{
            return $this->prizesTypes->index($offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->prizesTypes->create();
    }

    public function store(PrizesTypeStoreRequest $request)
    {
        try{
            $this->prizesTypes->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->prizesTypes->edit($id);
    }

    public function update(PrizesTypeUpdateRequest $request, $id)
    {
        try{
            $this->prizesTypes->update($request, $id);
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
            $this->prizesTypes->activate($request->record_id);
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
            $this->prizesTypes->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->prizesTypes->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->prizesTypes->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->prizesTypes->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->prizesTypes->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->prizesTypes->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->prizesTypes->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->prizesTypes->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->prizesTypes->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}