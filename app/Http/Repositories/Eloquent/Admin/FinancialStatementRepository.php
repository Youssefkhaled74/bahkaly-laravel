<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\FinancialStatement;
use DevxPackage\AbstractRepository;

class FinancialStatementRepository extends AbstractRepository
{

    protected $model;

    public function __construct(FinancialStatement $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'financial_statement';
    }

    public function sortPagination($request, $offset, $limit)
    {
        $sort = 'DESC';
        if (isset($request->sort) && $request->sort == 'oldest') {
            $sort = 'ASC';
        }
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', $sort)->paginate(PAGINATION_COUNT);
    }

    public function pagination($offset, $limit)
    {
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', 'DESC')->paginate(PAGINATION_COUNT);
    }

    public function index($offset, $limit)
    {
        $financialStatements = $this->pagination($offset, $limit);
        return view('admin.financialStatements.index', compact('financialStatements'));
    }

    public function create()
    {
        return view('admin.financialStatements.create');
    }

    public function edit($id)
    {
        $financialStatements = $this->findOne($id);
        return view('admin.financialStatements.update', compact('financialStatements'));
    }

    public function archivesPage($offset, $limit)
    {
        $financialStatements = $this->archives($offset, $limit);
        return view('admin.financialStatements.archives', compact('financialStatements'));
    }

}