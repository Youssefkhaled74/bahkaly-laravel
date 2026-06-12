<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Slide;
use DevxPackage\AbstractRepository;

class SlideRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Slide $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'slides';
    }

    public function index($request, $offset, $limit)
    {
        $slides = $this->sortPagination($request, $offset, $limit);
        return view('admin.slides.index', compact('slides'));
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
        return view('admin.slides.create');
    }

    public function getDataApi($request)
    {
        return $this->model->latest()->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->limit(500)->get(); 
    }

    public function edit($id)
    {
        $slide = $this->findOne($id);
        return view('admin.slides.update', compact('slide'));
    }

    public function archivesPage($offset, $limit)
    {
        $slides = $this->archives($offset, $limit);
        return view('admin.slides.archives', compact('slides'));
    }

}