<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Occasion extends Model
{
    protected $table = 'occasions';
	protected $fillable = [
		'name',
		'desc',
		'location',
		'date',
		'time',
		'added_by',
		'city_id',
		'by_admin_id',
		'occasion_type_id',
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
			'location' => '',
			'date' => '',
			'time' => '',
			'city_id' => '',
			'user_id' => '',
			'occasion_type_id' => '',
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
			'city:id,name', 
			'occasion_type:id,name', 
			'members:id,name,mobile_number,gender'
		];
	}

	public function model_relations_counts()
	{
		return ['male_members', 'female_members'];
	}

	public function city()
	{
		return $this->belongsTo(City::class, 'city_id');
	}

	public function occasion_type()
	{
		return $this->belongsTo(OccasionsType::class, 'occasion_type_id');
	}

	public function members()
	{
		return $this->belongsToMany(User::class, 'occasion_members');	
	}

	public function male_members()
	{
		return $this->belongsToMany(User::class, 'occasion_members')->where('gender', 'ذكر');
	}
	
	public function female_members()
	{
		return $this->belongsToMany(User::class, 'occasion_members')->where('gender', 'أنثى');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'added_by');
	}
}