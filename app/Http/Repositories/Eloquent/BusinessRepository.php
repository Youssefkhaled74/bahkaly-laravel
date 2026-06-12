<?php

namespace App\Http\Repositories\Eloquent;

use App\Models\Business;
use DevxPackage\AbstractRepository;

class BusinessRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Business $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'business';
    }

    public function index($request, $offset, $limit)
    {
        $business = $this->sortPagination($request, $offset, $limit);
        return view('admin.business.index', compact('business'));
    }

    public function sortPagination($request, $offset, $limit)
    {
        $sort = 'DESC';
        if (isset($request->sort) && $request->sort == 'oldest') {
            $sort = 'ASC';
        }
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', $sort)->paginate(PAGINATION_COUNT);
    }
    
    public function findOne($id)
    {
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->where('id', $id)->first();
    }

    public function create()
    {
        return view('admin.business.create');
    }

    public function store($request, $added_by = null)
    {
        $request = $this->handle_request($request);
        $request['added_by'] = $added_by;
        return $this->model->create($request);
    }

    public function business($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'link', 'img', 'added_by',
        )->with(['user:id,name,img'])
        ->active()->unArchive()->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function edit($id)
    {
        $business = $this->findOne($id);
        return view('admin.business.update', compact('business'));
    }

    public function archivesPage($offset, $limit)
    {
        $business = $this->archives($offset, $limit);
        return view('admin.business.archives', compact('business'));
    }

}