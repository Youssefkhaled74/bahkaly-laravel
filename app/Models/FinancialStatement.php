<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialStatement extends Model
{
    protected $table = 'financial_statements';
	protected $fillable = [
		'user_name',
		'amount',
		'transaction_type_id',
		'notes',
		'operation_type',
		'added_by',
		'cessation_id',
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
			'user_name' => '',
			'amount' => '',
			'transaction_type_id' => '',
			'notes' => '',
			'operation_type' => '',
			'added_by' => '',
		];
	}

	public function scopeModelSearch($model, $query)
	{
		return $model->latest()->where('id', 'LIKE', '%'. $query .'%')
					 ->orWhere('user_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('amount', 'LIKE', '%'. $query .'%')
					 ->orWhere('notes', 'LIKE', '%'. $query .'%')
					 ->limit(PAGINATION_COUNT);
	}

	public function scopeModelSearchInArchives($model, $query)
	{
		return $model->latest()->where('id', 'LIKE', '%'. $query .'%')
					 ->orWhere('user_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('amount', 'LIKE', '%'. $query .'%')
					 ->orWhere('notes', 'LIKE', '%'. $query .'%')
					 ->limit(PAGINATION_COUNT);
	}

	public function model_relations()
	{
		return ['transaction_type'];
	}

	public function model_relations_counts()
	{
		return [];
	}

	public function transaction_type()
	{
		return $this->belongsTo(TransactionType::class, 'transaction_type_id');	
	}
}