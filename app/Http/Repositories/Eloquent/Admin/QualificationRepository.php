<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Qualification;
use DevxPackage\AbstractRepository;

class QualificationRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Qualification $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'qualifications';
    }

    public function index($request, $offset, $limit)
    {
        $qualifications = $this->sortPagination($request, $offset, $limit);
        return view('admin.qualifications.index', compact('qualifications'));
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
        return view('admin.qualifications.create');
    }

    public function edit($id)
    {
        $qualification = $this->findOne($id);
        return view('admin.qualifications.update', compact('qualification'));
    }

    public function getDataApi($request)
    {
        return $this->model->latest()->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->limit(500)->get(); 
    }

    public function archivesPage($offset, $limit)
    {
        $qualifications = $this->archives($offset, $limit);
        return view('admin.qualifications.archives', compact('qualifications'));
    }

}