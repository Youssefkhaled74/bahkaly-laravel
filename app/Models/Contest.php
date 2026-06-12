<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contest extends Model
{
    protected $table = 'contests';
	protected $fillable = [
		'name',
		'desc',
		'contest_type_id',
		'slide_id',
		'city_id',
		'prize',
		'prize_type',
		'location',
		'date',
		'time',
		'added_by',
		'by_admin_id',
		'report_id',
	];
    public $timestamps = true;

	public function scopeActive($query){
		return $query->where('is_activate', 1);
	}
	
	public function scopeUnActive($query){
		return $query->where('is_activate', 0);
	}

	public function scopeArchive($query){
		return $query->whereNotNull('deleted_at');
	}
	
	public function scopeUnArchive($query){
		return $query->whereNull('deleted_at');
	}
	
	public function fildes(){
		return [
			'name' => '',
			'desc' => '',
			'contest_type_id' => '',
			'slide_id' => '',
			'city_id' => '',
			'prize' => '',
			'prize_type' => '',
			'contributors' => '',
			'participants' => '',
			'location' => '',
			'date' => '',
			'time' => '',
			'user_id' => '',
		];
	}

	public function scopeModelSearch($model, $query)
	{
		return $model->latest()->where('id', 'LIKE', '%'. $query .'%')
					 ->orWhere('name', 'LIKE', '%'. $query .'%')
					 ->limit(PAGINATION_COUNT);
	}

	public function scopeModelSearchInArchives($model, $query)
	{
		return $model->latest()->where('id', 'LIKE', '%'. $query .'%')
					 ->orWhere('name', 'LIKE', '%'. $query .'%')
					 ->limit(PAGINATION_COUNT);
	}

	public function model_relations()
	{
		return [
			'user:id,name,img',
			'slide:id,name',
			'contributors:id,name,contest_id',
			'participants' => function ($q) {
				$q->select('id', 'user_id', 'contest_id')->with('user:id,name');
			},
			'city:id,name',
			// 'contest_type:id,name',
		];
	}

	public function model_relations_counts()
	{
		return [];
	}

	public function contributors()
	{
		return $this->hasMany(Contributor::class, 'contest_id');	
	}

	public function participants()
	{
		return $this->hasMany(Participant::class, 'contest_id');	
	}

	public function contest_type()
	{
		return $this->belongsTo(ContestsType::class, 'contest_type_id');
	}
	
	public function slide()
	{
		return $this->belongsTo(Slide::class, 'slide_id');
	}
	
	public function city()
	{
		return $this->belongsTo(City::class, 'city_id');
	}
	
	// public function prize_type()
	// {
	// 	return $this->belongsTo(PrizesType::class, 'prize_type_id');
	// }

	public function user()
	{
		return $this->belongsTo(User::class, 'added_by');
	}
}