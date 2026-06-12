<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\PrizesType;
use DevxPackage\AbstractRepository;

class PrizesTypeRepository extends AbstractRepository
{

    protected $model;

    public function __construct(PrizesType $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'prizesTypes';
    }

    public function index($offset, $limit)
    {
        $prizesTypes = $this->pagination($offset, $limit);
        return view('admin.prizesTypes.index', compact('prizesTypes'));
    }

    public function create()
    {
        return view('admin.prizesTypes.create');
    }

    public function edit($id)
    {
        $prizesType = $this->findOne($id);
        return view('admin.prizesTypes.update', compact('prizesType'));
    }

    public function archivesPage($offset, $limit)
    {
        $prizesTypes = $this->archives($offset, $limit);
        return view('admin.prizesTypes.archives', compact('prizesTypes'));
    }

}