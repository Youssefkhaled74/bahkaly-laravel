<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\OccasionRepository;
use App\Http\Requests\Admin\OccasionRequests\OccasionStoreRequest;
use App\Http\Requests\Admin\OccasionRequests\OccasionUpdateRequest;

class OccasionController extends Controller
{

    public $occasions;

    public function __construct(OccasionRepository $occasions)
    {
        $this->occasions = $occasions;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->occasions->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->occasions->create();
    }

    public function store(OccasionStoreRequest $request)
    {
        try{
            $this->occasions->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->occasions->edit($id);
    }

    public function update(OccasionUpdateRequest $request, $id)
    {
        try{
            $this->occasions->update($request, $id);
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
            $this->occasions->activate($request->record_id);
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
            $this->occasions->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->occasions->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->occasions->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->occasions->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->occasions->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->occasions->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->occasions->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->occasions->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->occasions->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}