<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Repositories\Eloquent\Admin\TransactionTypeRepository;
use App\Http\Requests\Admin\TransactionTypeRequests\TransactionTypeStoreRequest;
use App\Http\Requests\Admin\TransactionTypeRequests\TransactionTypeUpdateRequest;

class TransactionTypeController extends Controller
{

    public $transactionTypes;

    public function __construct(TransactionTypeRepository $transactionTypes)
    {
        $this->transactionTypes = $transactionTypes;
    }

    public function index(Request $request, $offset, $limit)
    {
        try{
            return $this->transactionTypes->index($request, $offset, $limit);
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function create()
    {
        return $this->transactionTypes->create();
    }

    public function store(TransactionTypeStoreRequest $request)
    {
        try{
            $this->transactionTypes->store($request);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function edit($id)
    {
        return $this->transactionTypes->edit($id);
    }

    public function update(TransactionTypeUpdateRequest $request, $id)
    {
        try{
            $this->transactionTypes->update($request, $id);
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
            $this->transactionTypes->activate($request->record_id);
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
            $this->transactionTypes->delete($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

    public function search(Request $request)
    {
        return $this->transactionTypes->search($request);
    }

    public function searchByColumn(Request $request)
    {
        return $this->transactionTypes->searchByColumn($request);
    }

    public function pagination($offset, $limit)
    {
        return $this->transactionTypes->pagination($offset, $limit);
    }

    public function archives($offset, $limit)
    {
        return $this->transactionTypes->archivesPage($offset, $limit);
    }

    public function archivesPagination($offset, $limit)
    {
        return $this->transactionTypes->archives($offset, $limit);
    }

    public function archivesSearch(Request $request)
    {
        return $this->transactionTypes->archivesSearch($request);
    }

    public function archivesSearchByColumn(Request $request)
    {
        return $this->transactionTypes->archivesSearchByColumn($request);
    }


    public function back(Request $request)
    {
        try{
            $this->transactionTypes->back($request->record_id);
            flash()->success('Success');
            return back();
        }catch(\Exception $e){
            flash()->error('There is something wrong , please contact technical support');
            return back();
        }
    }

}