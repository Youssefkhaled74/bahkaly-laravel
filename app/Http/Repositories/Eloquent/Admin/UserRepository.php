<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\User;
use DevxPackage\AbstractRepository;

class UserRepository extends AbstractRepository
{

    protected $model;

    public function __construct(User $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'users';
    }

    public function index($request, $offset, $limit)
    {
        $users = $this->sortPagination($request, $offset, $limit);
        return view('admin.users.index', compact('users'));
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
        return view('admin.users.create');
    }

    public function edit($id)
    {
        $user = $this->findOne($id);
        return view('admin.users.update', compact('user'));
    }

    public function updateUser($request, $id)
    {
        $request = $this->handle_request($request);
        return $this->model->where("id", $id)->update([
            'name' => $request['name'],
            'father_name' => $request['father_name'],
            'grandfather_name' => $request['grandfather_name'],
            'father_grandfather_name' => $request['father_grandfather_name'],
            'mother_name' => $request['mother_name'],
        ]);
    }

    public function archivesPage($offset, $limit)
    {
        $users = $this->archives($offset, $limit);
        return view('admin.users.archives', compact('users'));
    }

    public function accredited_users_search($request)
    {
        $query = $request->get('q');
        $records = [];
        
        if( !is_null($query) ){
            $searchButton = 0;
            $records = $this->model->with($this->model->model_relations())->withCount(
                $this->model->model_relations_counts()
            )->active()->unArchive()->accreditedUsers()
            ->whereAny([
                'id', 'email', 'name', 'mobile_number', 'father_name', 'grandfather_name', 'father_grandfather_name', 'mother_name'
            ], 'LIKE', '%'. $query .'%')
            ->limit(PAGINATION_COUNT)
            ->get();
        }else{
            $searchButton = 1;
            $records = $this->model->latest()->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->accreditedUsers()->unArchive()->limit(PAGINATION_COUNT)->get(); 
        }
        
        if($records && count($records) > 0){
            $records[0]->searchButton = $searchButton;
        }
        return $records;
    }

    public function accreditedUsersApi($request)
    {
        return $this->model->latest()->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->accreditedUsers()->unArchive()->limit(PAGINATION_COUNT)->get(); 
    }

}