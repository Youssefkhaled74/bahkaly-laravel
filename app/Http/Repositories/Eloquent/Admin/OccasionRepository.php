<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Occasion;
use Carbon\Carbon;
use DevxPackage\AbstractRepository;

class OccasionRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Occasion $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'occasions';
    }

    public function index($offset, $limit)
    {
        $occasions = $this->pagination($offset, $limit);
        return view('admin.occasions.index', compact('occasions'));
    }

    public function pagination($offset, $limit)
    {
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', 'DESC')->paginate(PAGINATION_COUNT);
    }

    public function create()
    {
        return view('admin.occasions.create');
    }

    public function store($request)
    {
        $request = $this->handle_request($request);
        $request['added_by'] = auth()->user()->id;
        $request['time'] = Carbon::createFromFormat('H:i', $request['time'])->format('H:i');
        return $this->model->create($request);
    }

    public function edit($id)
    {
        $occasion = $this->findOne($id);
        return view('admin.occasions.update', compact('occasion'));
    }

    public function archivesPage($offset, $limit)
    {
        $occasions = $this->archives($offset, $limit);
        return view('admin.occasions.archives', compact('occasions'));
    }

}