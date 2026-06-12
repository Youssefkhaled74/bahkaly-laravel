<?php

namespace App\Http\Repositories\Eloquent;

use App\Models\Composition;
use DevxPackage\AbstractRepository;

class CompositionRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Composition $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'compositions';
    }

    public function index($request, $offset, $limit)
    {
        $compositions = $this->sortPagination($request, $offset, $limit);
        return view('admin.compositions.index', compact('compositions'));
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
        return view('admin.compositions.create');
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

    public function update($request, $id)
    {
        $request = $this->handle_request($request);
        if (isset($request['user_id']) && !is_null($request['user_id'])) {
            $request['added_by'] = $request['user_id'];
            unset($request['user_id']);
        }
        return $this->model->where("id", $id)->update($request);
    }

    public function compositions($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'file_cover', 'file_book', 'type', 'added_by',
        )->with(['user:id,name,img'])
        ->active()->unArchive()->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function userCompositions($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'file_cover', 'file_book', 'type', 'added_by',
        )->with(['user:id,name,img'])
        ->where('added_by', auth()->user()->id)->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function edit($id)
    {
        $composition = $this->findOne($id);
        return view('admin.compositions.update', compact('composition'));
    }

    public function archivesPage($offset, $limit)
    {
        $compositions = $this->archives($offset, $limit);
        return view('admin.compositions.archives', compact('compositions'));
    }

    public function handle_request($request)
    {
        if ($request->hasFile('book')) {
            $file = uploadIamge($request->file('book'), $this->crudName());
            $request->merge(['file_book' => $file]);
        }
        if ($request->hasFile('cover')) {
            $file = uploadIamge($request->file('cover'), $this->crudName());
            $request->merge(['file_cover' => $file]);
        }
        if ($request->hasFile('files')) {
            $files = uploadIamges($request->file('files'), $this->crudName());
            $request->merge(['imgs' => $files]);
        }
        $request = array_filter(array_intersect_key($request->all(), $this->model->fildes()));
        return $request;
    }

}