<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\ContestsType;
use DevxPackage\AbstractRepository;

class ContestsTypeRepository extends AbstractRepository
{

    protected $model;

    public function __construct(ContestsType $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'contestsTypes';
    }

    public function index($request, $offset, $limit)
    {
        $contestsTypes = $this->sortPagination($request, $offset, $limit);
        return view('admin.contestsTypes.index', compact('contestsTypes'));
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
        return view('admin.contestsTypes.create');
    }

    public function edit($id)
    {
        $contestsType = $this->findOne($id);
        return view('admin.contestsTypes.update', compact('contestsType'));
    }

    public function archivesPage($offset, $limit)
    {
        $contestsTypes = $this->archives($offset, $limit);
        return view('admin.contestsTypes.archives', compact('contestsTypes'));
    }

}