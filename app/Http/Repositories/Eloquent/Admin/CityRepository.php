<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\City;
use DevxPackage\AbstractRepository;

class CityRepository extends AbstractRepository
{

    protected $model;

    public function __construct(City $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'cities';
    }

    public function index($request, $offset, $limit)
    {
        $cities = $this->sortPagination($request, $offset, $limit);
        return view('admin.cities.index', compact('cities'));
    }

    public function sortPagination($request, $offset, $limit)
    {
        $sort = 'DESC';
        if (isset($request->sort) && $request->sort == 'oldest') {
            $sort = 'ASC';
        }
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', $sort)->paginate(PAGINATION_COUNT);
    }

    public function getDataApi($request)
    {
        return $this->model->latest()->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->limit(500)->get(); 
    }

    public function create()
    {
        return view('admin.cities.create');
    }

    public function edit($id)
    {
        $city = $this->findOne($id);
        return view('admin.cities.update', compact('city'));
    }

    public function archivesPage($offset, $limit)
    {
        $cities = $this->archives($offset, $limit);
        return view('admin.cities.archives', compact('cities'));
    }

}