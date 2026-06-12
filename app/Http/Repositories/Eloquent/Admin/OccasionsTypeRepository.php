<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\OccasionsType;
use DevxPackage\AbstractRepository;

class OccasionsTypeRepository extends AbstractRepository
{

    protected $model;

    public function __construct(OccasionsType $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'occasionsTypes';
    }

    public function index($request, $offset, $limit)
    {
        $occasionsTypes = $this->sortPagination($request, $offset, $limit);
        return view('admin.occasionsTypes.index', compact('occasionsTypes'));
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
        return view('admin.occasionsTypes.create');
    }

    public function edit($id)
    {
        $occasionsType = $this->findOne($id);
        return view('admin.occasionsTypes.update', compact('occasionsType'));
    }

    public function archivesPage($offset, $limit)
    {
        $occasionsTypes = $this->archives($offset, $limit);
        return view('admin.occasionsTypes.archives', compact('occasionsTypes'));
    }

}