<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\CessationRepository;
use App\Http\Repositories\Eloquent\Admin\FinancialStatementRepository;
use App\Http\Requests\Admin\CessationRequests\CessationStoreRequest;
use App\Http\Requests\Admin\CessationRequests\CessationUpdateRequest;

class CessationController extends Controller
{

    public $cessation;
    public $financialStatementRepository;

    public function __construct(CessationRepository $cessation, FinancialStatementRepository $financialStatementRepository)
    {
        $this->cessation = $cessation;
        $this->financialStatementRepository = $financialStatementRepository;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->cessation->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->cessation->create();
    }

    public function store(CessationStoreRequest $request)
    {
        try{
            $this->cessation->store($request);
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
        return $this->cessation->edit($id);
    }

    public function update(CessationUpdateRequest $request, $id)
    {
        try{
            $this->cessation->update($request, $id);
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
            $this->cessation->activate($request->record_id);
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
            $this->cessation->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->cessation->search($request);
    }

    public function financialStatementsSearch(Request $request)
    {
        return $this->financialStatementRepository->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->cessation->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->cessation->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->cessation->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->cessation->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->cessation->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->cessation->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->cessation->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}