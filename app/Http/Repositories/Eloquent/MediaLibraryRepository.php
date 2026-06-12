<?php

namespace App\Http\Repositories\Eloquent;

use App\Models\MediaLibrary;
use DevxPackage\AbstractRepository;

class MediaLibraryRepository extends AbstractRepository
{

    protected $model;

    public function __construct(MediaLibrary $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'mediaLibrary';
    }

    public function index($request, $offset, $limit)
    {
        $mediaLibrary = $this->sortPagination($request, $offset, $limit);
        return view('admin.mediaLibrary.index', compact('mediaLibrary'));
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

    public function mediaLibraries($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'link', 'added_by'
        )->with(['user:id,name,img'])
        ->active()->unArchive()->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function userMediaLibraries($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'link', 'added_by'
        )->with(['user:id,name,img'])
        ->where('added_by', auth()->user()->id)->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function create()
    {
        return view('admin.mediaLibrary.create');
    }

    public function store($request, $added_by = null)
    {
        $request = $this->handle_request($request);
        // $request['added_by'] = $added_by;
        if (is_null($added_by)) {
            $request['added_by'] = $request['user_id'];
            $request['by_admin_id'] = auth()->guard('admin')->user()->id;
            unset($request['user_id']);
        } else {
            $request['added_by'] = $added_by ?? null;
        }
        return $this->model->create($request);
    }

    public function edit($id)
    {
        $mediaLibrary = $this->findOne($id);
        return view('admin.mediaLibrary.update', compact('mediaLibrary'));
    }

    public function update($request, $id)
    {
        $request = $this->handle_request($request);
        if (isset($request['user_id']) && !is_null($request['user_id'])) {
            $request['added_by'] = $request['user_id'];
            unset($request['user_id']);
        }
        return $this->model->where("id", $id)->update($request);
    }

    public function archivesPage($offset, $limit)
    {
        $mediaLibrary = $this->archives($offset, $limit);
        return view('admin.mediaLibrary.archives', compact('mediaLibrary'));
    }

}