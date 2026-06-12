<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'father_name',
        'grandfather_name',
        'father_grandfather_name',
        'mother_name',
        'mobile_code',
        'mobile_number',
        'identifier',
        'city_id',
        'report_id',
        'other',
        'gender',
        'img',
        'img_type',
        'user_type',
        'mobile_verified_at', 
        'code',
        'fcm_token',
        'accredited_user_id',
        'is_activate',
        
        'birth_date',
        'blood_type',
        'birth_place_id',
        
        'wife_name',
        'wife_family',
        'sons_count',
        'daughters_count',
        
        'organization_name',
        'job_title',
        'years_of_experience',
        
        'country_id',
        'university',
        'specialization',
        'graduation_year',
        'qualification_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function scopeAccreditedUsers($query){
		return $query->where('user_type', '=', 2);
	}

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
            'email' => '',
            'password' => '',
            'father_name' => '',
            'grandfather_name' => '',
            'father_grandfather_name' => '',
            'mother_name' => '',
            'mobile_code' => '',
            'mobile_number' => '',
            'city_id' => '',
            'other' => '',
            'gender' => '',
            'img' => '',
            'img_type' => '',
            'user_type' => '',
            'accredited_user_id' => '',
            'is_activate' => '',
            'fcm_token' => '',
            
            'birth_date' => '',
            'blood_type' => '',
            'birth_place_id' => '',
            
            'wife_name' => '',
            'wife_family' => '',
            'sons_count' => '',
            'daughters_count' => '',
            
            'organization_name' => '',
            'job_title' => '',
            'years_of_experience' => '',
            
            'country_id' => '',
            'university' => '',
            'specialization' => '',
            'graduation_year' => '',
            'qualification_id' => '',
        ];
	}

	public function scopeModelSearch($model, $query)
	{
		return $model->latest()->where('id', 'LIKE', '%'. $query .'%')
					 ->orWhere('email', 'LIKE', '%'. $query .'%')
					 ->orWhere('name', 'LIKE', '%'. $query .'%')
					 ->orWhere('mobile_number', 'LIKE', '%'. $query .'%')
					 ->orWhere('father_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('grandfather_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('father_grandfather_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('mother_name', 'LIKE', '%'. $query .'%')
					 ->limit(PAGINATION_COUNT);
	}

	public function scopeModelSearchInArchives($model, $query)
	{
		return $model->latest()->where('id', 'LIKE', '%'. $query .'%')
					 ->orWhere('email', 'LIKE', '%'. $query .'%')
					 ->orWhere('name', 'LIKE', '%'. $query .'%')
					 ->orWhere('mobile_number', 'LIKE', '%'. $query .'%')
					 ->orWhere('father_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('grandfather_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('father_grandfather_name', 'LIKE', '%'. $query .'%')
					 ->orWhere('mother_name', 'LIKE', '%'. $query .'%')
					 ->limit(PAGINATION_COUNT);
	}

	public function model_relations()
	{
		return [
            'city', 'birth_place', 'country', 'qualification', 'accredited_user',
        ];
	}

	public function model_relations_counts()
	{
		return [];
	}

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');    
    }

    public function accredited_user()
    {
        return $this->belongsTo(User::class, 'accredited_user_id');    
    }

    public function occasions()
    {
        return $this->hasMany(Occasion::class, 'added_by');    
    }

    public function children()
    {
        return $this->hasMany(Child::class, 'user_id');    
    }

    public function birth_place()
    {
        return $this->belongsTo(Country::class, 'birth_place_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function qualification()
    {
        return $this->belongsTo(Qualification::class, 'qualification_id');
    }
}
