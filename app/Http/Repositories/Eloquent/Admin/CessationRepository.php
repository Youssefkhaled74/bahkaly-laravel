<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Cessation;
use DevxPackage\AbstractRepository;

class CessationRepository extends AbstractRepository
{

    protected $model;
    protected $financialStatementRepository;

    public function __construct(Cessation $model, FinancialStatementRepository $financialStatementRepository)
    {
        $this->model = $model;
        $this->financialStatementRepository = $financialStatementRepository;
    }

    public function crudName(): string
    {
        return 'cessation';
    }

    public function index($request, $offset, $limit)
    {
        // $cessation = $this->pagination($offset, $limit);
        $cessation = $this->model->first();
        $financial_statements = $this->financialStatementRepository->sortPagination($request, $offset, $limit);
        return view('admin.cessation.index', compact(['cessation', 'financial_statements']));
    }

    public function create()
    {
        return view('admin.cessation.create');
    }

    public function store($request)
    {
        $request = $this->handle_request($request);
        $cessation = $this->model->first();
        if ($cessation) {
            $cessation->update($request);
        } else {
            $cessation = $this->model->create($request);
        }
        if ($request['cessation_goals']) {
            $cessation_goals = [];
            foreach ($request['cessation_goals'] as $value) {
                $cessation_goals [] = [
                    'name' => $value,
                    'cessation_id' => $cessation->id,
                ];
            }
            $cessation->cessation_goals()->delete();
            $cessation->cessation_goals()->createMany($cessation_goals);
        }
        return $cessation;
    }

    public function edit($id)
    {
        $cessation = $this->findOne($id);
        return view('admin.cessation.update', compact('cessation'));
    }

    public function archivesPage($offset, $limit)
    {
        $cessation = $this->archives($offset, $limit);
        return view('admin.cessation.archives', compact('cessation'));
    }
}