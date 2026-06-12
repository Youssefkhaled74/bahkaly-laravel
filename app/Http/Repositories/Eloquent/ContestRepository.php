<?php

namespace App\Http\Repositories\Eloquent;

use App\Http\ServicesLayer\FairbaseServices\FairbaseService;
use App\Models\Contest;
use App\Models\Participant;
use DevxPackage\AbstractRepository;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ContestRepository extends AbstractRepository
{

    protected $model;
    protected $participant;
    protected $fairbaseService;

    public function __construct(Contest $model, Participant $participant, FairbaseService $fairbaseService)
    {
        $this->model = $model;
        $this->participant = $participant;
        $this->fairbaseService = $fairbaseService;
    }

    public function crudName(): string
    {
        return 'contests';
    }
    
    public function findOne($id)
    {
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->where('id', $id)->first();
    }

    public function index($request, $offset, $limit)
    {
        $contests = $this->sortPagination($request, $offset, $limit);
        return view('admin.contests.index', compact('contests'));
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
        return view('admin.contests.create');
    }

    public function contests($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'location', 'date', 'time', 'slide_id', 'city_id', 'prize', 'prize_type', 'added_by'
        )->with(['user:id,name,img', 'slide:id,name', 'city:id,name', 'contributors:id,name,contest_id','participants' => function ($q) {
            $q->select('id', 'user_id', 'contest_id')->with('user:id,name');
        }])
        ->active()->unArchive()->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function userContests($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'location', 'date', 'time', 'slide_id', 'city_id', 'prize', 'prize_type', 'added_by'
        )->with(['user:id,name,img', 'slide:id,name', 'city:id,name', 'contributors:id,name,contest_id','participants' => function ($q) {
            $q->select('id', 'user_id', 'contest_id')->with('user:id,name');
        }])
        ->where('added_by', auth()->user()->id)->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function accepte($id)
    {
        $contest =  $this->model->find($id);
        if ($contest) {
            return $this->participant->updateOrCreate(
                ['contest_id' => $contest->id, 'user_id' => auth()->user()->id],
                ['contest_id' => $contest->id, 'user_id' => auth()->user()->id]
            );
        }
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
        $request['time'] = Carbon::createFromFormat('H:i', $request['time'])->format('H:i');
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

        try {
            $pushNotification = $this->fairbaseService->pushNotification(
                'all', 'مسابقه جديده لعائله البهكلي', $contest->name, 3, $contest->id
            );
        } catch (\Exception $ex) {}
        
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
        if (isset($request['user_id']) && !is_null($request['user_id'])) {
            $request['added_by'] = $request['user_id'];
            unset($request['user_id']);
        }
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
        $contest->update([
            'name' => $request['name'],
			'desc' => $request['desc'],
			'location' => $request['location'],
			'date' => $request['date'],
            'time' => Carbon::createFromFormat('H:i', $request['time'])->format('H:i'),
			'slide_id' => $request['slide_id'],
			'prize_type' => $request['prize_type'],
			'prize' => $request['prize'],
			'city_id' => $request['city_id'],
			'contest_type_id' => $request['contest_type_id'],
        ]);
        return $contest;
    }

    public function archivesPage($offset, $limit)
    {
        $contests = $this->archives($offset, $limit);
        return view('admin.contests.archives', compact('contests'));
    }

}