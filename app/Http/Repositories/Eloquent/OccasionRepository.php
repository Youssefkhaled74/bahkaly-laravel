<?php

namespace App\Http\Repositories\Eloquent;

use App\Http\ServicesLayer\FairbaseServices\FairbaseService;
use App\Models\Occasion;
use App\Models\OccasionMember;
use Carbon\Carbon;
use DevxPackage\AbstractRepository;

class OccasionRepository extends AbstractRepository
{

    protected $model;
    protected $occasionMember;
    protected $fairbaseService;

    public function __construct(Occasion $model, OccasionMember $occasionMember, FairbaseService $fairbaseService)
    {
        $this->model = $model;
        $this->occasionMember = $occasionMember;
        $this->fairbaseService = $fairbaseService;
    }

    public function crudName(): string
    {
        return 'occasions';
    }
    
    public function findOne($id)
    {
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->where('id', $id)->first();
    }

    public function index($request, $offset, $limit)
    {
        $occasions = $this->sortPagination($request, $offset, $limit);
        return view('admin.occasions.index', compact('occasions'));
    }

    public function sortPagination($request, $offset, $limit)
    {
        $sort = 'DESC';
        if (isset($request->sort) && $request->sort == 'oldest') {
            $sort = 'ASC';
        }
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', $sort)->paginate(PAGINATION_COUNT);
    }

    public function pagination($offset, $limit)
    {
        return $this->model->with($this->model->model_relations())->withCount($this->model->model_relations_counts())->unArchive()->orderBy('id', 'DESC')->paginate(PAGINATION_COUNT);
    }

    public function create()
    {
        return view('admin.occasions.create');
    }

    public function occasions($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'location', 'date', 'time', 'occasion_type_id', 'city_id', 'added_by' 
        )->with(['user:id,name,img', 'city:id,name', 'occasion_type:id,name', 'members:id,name,mobile_number,gender'])
        ->withCount(['male_members', 'female_members'])
        ->active()->unArchive()->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function userOccasions($offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        return $this->model->select(
            'id', 'name', 'desc', 'location', 'date', 'time', 'occasion_type_id', 'city_id', 'added_by'
        )->with('user:id,name,img', 'city:id,name', 'occasion_type:id,name', 'members:id,name,mobile_number,gender')
        ->withCount(['male_members', 'female_members'])
        ->where('added_by', auth()->user()->id)->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
    }

    public function store($request, $added_by = null)
    {
        $request = $this->handle_request($request);
        // $request['added_by'] = is_null($added_by) ? $request['user_id'] ?? null : $added_by;
        if (is_null($added_by)) {
            $request['added_by'] = $request['user_id'];
            $request['by_admin_id'] = auth()->guard('admin')->user()->id;
            unset($request['user_id']);
        } else {
            $request['added_by'] = $added_by ?? null;
        }
        $request['time'] = Carbon::createFromFormat('H:i', $request['time'])->format('H:i');
        $data = $this->model->create($request);

        try {
            $pushNotification = $this->fairbaseService->pushNotification(
                'all', 'مناسبه جديده لعائله البهكلي', $$data->name, 2, $data->id
            );
        } catch (\Exception $ex) {}

        return $data;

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

    public function accepte($id)
    {
        $occasion =  $this->model->find($id);
        if ($occasion) {
            return $this->occasionMember->updateOrCreate(
                ['occasion_id' => $occasion->id, 'user_id' => auth()->user()->id],
                ['occasion_id' => $occasion->id, 'user_id' => auth()->user()->id]
            );
        }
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