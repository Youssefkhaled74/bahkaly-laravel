<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\OccasionsTypeRepository;
use App\Http\Requests\Admin\OccasionsTypeRequests\OccasionsTypeStoreRequest;
use App\Http\Requests\Admin\OccasionsTypeRequests\OccasionsTypeUpdateRequest;

class OccasionsTypeController extends Controller
{

    public $occasionsTypes;

    public function __construct(OccasionsTypeRepository $occasionsTypes)
    {
        $this->occasionsTypes = $occasionsTypes;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->occasionsTypes->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->occasionsTypes->create();
    }

    public function store(OccasionsTypeStoreRequest $request)
    {
        try{
            $this->occasionsTypes->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->occasionsTypes->edit($id);
    }

    public function update(OccasionsTypeUpdateRequest $request, $id)
    {
        try{
            $this->occasionsTypes->update($request, $id);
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
            $this->occasionsTypes->activate($request->record_id);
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
            $this->occasionsTypes->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->occasionsTypes->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->occasionsTypes->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->occasionsTypes->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->occasionsTypes->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->occasionsTypes->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->occasionsTypes->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->occasionsTypes->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->occasionsTypes->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}