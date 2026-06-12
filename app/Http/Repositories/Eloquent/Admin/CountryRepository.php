<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Country;
use DevxPackage\AbstractRepository;

class CountryRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Country $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'countries';
    }

    public function index($request, $offset, $limit)
    {
        $countries = $this->sortPagination($request, $offset, $limit);
        return view('admin.countries.index', compact('countries'));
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
        return view('admin.countries.create');
    }

    public function edit($id)
    {
        $country = $this->findOne($id);
        return view('admin.countries.update', compact('country'));
    }

    public function getDataApi($request)
    {
        return $this->model->latest()->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->limit(500)->get(); 
    }

    public function archivesPage($offset, $limit)
    {
        $countries = $this->archives($offset, $limit);
        return view('admin.countries.archives', compact('countries'));
    }

}