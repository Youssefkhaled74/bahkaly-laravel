<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\QualificationRepository;
use App\Http\Requests\Admin\QualificationRequests\QualificationStoreRequest;
use App\Http\Requests\Admin\QualificationRequests\QualificationUpdateRequest;

class QualificationController extends Controller
{

    public $qualifications;

    public function __construct(QualificationRepository $qualifications)
    {
        $this->qualifications = $qualifications;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->qualifications->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->qualifications->create();
    }

    public function store(QualificationStoreRequest $request)
    {
        try{
            $this->qualifications->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->qualifications->edit($id);
    }

    public function update(QualificationUpdateRequest $request, $id)
    {
        try{
            $this->qualifications->update($request, $id);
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
            $this->qualifications->activate($request->record_id);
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
            $this->qualifications->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->qualifications->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->qualifications->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->qualifications->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->qualifications->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->qualifications->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->qualifications->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->qualifications->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->qualifications->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}