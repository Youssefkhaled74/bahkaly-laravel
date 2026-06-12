<?php

namespace App\Http\Repositories\Eloquent\Admin;

use App\Models\Contest;
use DevxPackage\AbstractRepository;
use Illuminate\Support\Facades\DB;

class ContestRepository extends AbstractRepository
{

    protected $model;

    public function __construct(Contest $model)
    {
        $this->model = $model;
    }

    public function crudName(): string
    {
        return 'contests';
    }

    public function index($offset, $limit)
    {
        $contests = $this->pagination($offset, $limit);
        return view('admin.contests.index', compact('contests'));
    }

    public function create()
    {
        return view('admin.contests.create');
    }

    public function store($request)
    {
        $request = $this->handle_request($request);
        $contest = $this->model->create($request);
        if ($request['contributors']) {
            $contributors = [];
            foreach ($request['contributors'] as $contributor) {
                $contributors [] = [
                    'name' => $contributor,
                    'contest_id' => $contest->id,
                ];
            }
            DB::table('contributors')->insert($contributors);
        }
        if ($request['participants']) {
            $participants = [];
            foreach ($request['participants'] as $participant) {
                $participants [] = [
                    'name' => $participant,
                    'contest_id' => $contest->id,
                ];
            }
            DB::table('participants')->insert($participants);
        }
        return $contest;
    }

    public function edit($id)
    {
        $contest = $this->findOne($id);
        return view('admin.contests.update', compact('contest'));
    }

    public function update($request, $id)
    {
        $request = $this->handle_request($request);
        $contest = $this->model->where("id", $id)->first();
        if ($request['contributors']) {
            $contributors = [];
            foreach ($request['contributors'] as $contributor) {
                $contributors [] = [
                    'name' => $contributor,
                    'contest_id' => $contest->id,
                ];
            }
            $contest->contributors()->delete();
            DB::table('contributors')->insert($contributors);
        }
        if ($request['participants']) {
            $participants = [];
            foreach ($request['participants'] as $participant) {
                $participants [] = [
                    'name' => $participant,
                    'contest_id' => $contest->id,
                ];
            }
            $contest->participants()->delete();
            DB::table('participants')->insert($participants);
        }
        $contest->update([
            'name' => $request['name'],
			'desc' => $request['desc'],
			'contest_type_id' => $request['contest_type_id'],
			'slide_id' => $request['slide_id'],
			'city_id' => $request['city_id'],
			'prize' => $request['prize'],
			'prize_type' => $request['prize_type'],
        ]);
        return $contest;
    }

    public function archivesPage($offset, $limit)
    {
        $contests = $this->archives($offset, $limit);
        return view('admin.contests.archives', compact('contests'));
    }

}