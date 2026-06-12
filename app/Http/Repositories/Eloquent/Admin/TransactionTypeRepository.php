<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\TransactionType;
use DevxPackage\AbstractRepository;

class TransactionTypeRepository extends AbstractRepository
{

    protected $model;

    public function __construct(TransactionType $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'transactionTypes';
    }

    public function index($request, $offset, $limit)
    {
        $transactionTypes = $this->sortPagination($request, $offset, $limit);
        return view('admin.transactionTypes.index', compact('transactionTypes'));
    }

    public function sortPagination($request, $offset, $limit)
    {
        $sort = 'DESC';
        if (isset($request->sort) && $request->sort == 'oldest') {
            $sort = 'ASC';
        }
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', $sort)->paginate(PAGINATION_COUNT);
    }

    public function create()
    {
        return view('admin.transactionTypes.create');
    }

    public function edit($id)
    {
        $transactionType = $this->findOne($id);
        return view('admin.transactionTypes.update', compact('transactionType'));
    }

    public function archivesPage($offset, $limit)
    {
        $transactionTypes = $this->archives($offset, $limit);
        return view('admin.transactionTypes.archives', compact('transactionTypes'));
    }

}