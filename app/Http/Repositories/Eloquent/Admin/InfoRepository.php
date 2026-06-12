<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Info;
use DevxPackage\AbstractRepository;

class InfoRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Info $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'info';
    }

    public function index($offset, $limit)
    {
        $info = $this->getfirst();
        return view('admin.info.index', compact('info'));
    }

    public function getfirst()
    {
        return $this->model->first();
    }

    public function create()
    {
        return view('admin.info.create');
    }

    public function edit($id)
    {
        $info = $this->findOne($id);
        return view('admin.info.update', compact('info'));
    }

    public function update($request, $id)
    {
        $request = $this->handle_request($request);
        $goals = isset($request['goals']) ? json_encode(array_values($request['goals'])) : null;
        $terms = isset($request['terms']) ? json_encode(array_values($request['terms'])) : null;
        $privacy_policies = isset($request['privacy_policies']) ? json_encode(array_values($request['privacy_policies'])) : null;
        return $this->model->updateOrCreate(
            ['id' => 1], [
                'desc' => $request['desc'], 
                'message' => $request['message'], 
                'vision' => $request['vision'], 
                'goals' => $goals, 
                'terms' => $terms, 
                'privacy_policies' => $privacy_policies, 
            ]
        );
    }

    public function archivesPage($offset, $limit)
    {
        $info = $this->archives($offset, $limit);
        return view('admin.info.archives', compact('info'));
    }

}