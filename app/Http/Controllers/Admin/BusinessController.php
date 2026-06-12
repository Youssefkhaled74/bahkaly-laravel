<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\BusinessRepository;
use App\Http\Requests\Admin\BusinessRequests\BusinessStoreRequest;
use App\Http\Requests\Admin\BusinessRequests\BusinessUpdateRequest;

class BusinessController extends Controller
{

    public $business;

    public function __construct(BusinessRepository $business)
    {
        $this->business = $business;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->business->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->business->create();
    }

    public function store(BusinessStoreRequest $request)
    {
        try{
            $this->business->store($request, auth()->guard('admin')->user()->id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->business->edit($id);
    }

    public function update(BusinessUpdateRequest $request, $id)
    {
        try{
            $this->business->update($request, $id);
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
            $this->business->activate($request->record_id);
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
            $this->business->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->business->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->business->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->business->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->business->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->business->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->business->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->business->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->business->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}