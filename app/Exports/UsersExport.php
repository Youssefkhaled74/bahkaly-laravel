<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class UsersExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading
{

    use Exportable;
    public $request;
    
    public function __construct($request)
    {
        $this->request = $request;
    }
    
    public function query()
    {
        return User::select(
            'name', 'father_name', 'grandfather_name', 'father_grandfather_name', 
            'mother_name', 'mobile_code', 'mobile_number', 'city_id', 'gender', 
            'user_type', 'birth_date', 'blood_type', 'birth_place_id', 'wife_name', 
            'wife_family', 'sons_count', 'daughters_count', 'organization_name', 'job_title', 
            'years_of_experience', 'country_id', 'university', 'specialization', 'graduation_year', 
            'qualification_id', 'created_at', 'accredited_user_id'
        )
        ->with(['birth_place', 'city', 'country', 'qualification', 'accredited_user'])
        ->when($this->request->from, fn($q, $from) => $q->where('created_at', '>=', Carbon::parse($from)->startOfDay()))
        ->when($this->request->to, fn($q, $to) => $q->where('created_at', '<=', Carbon::parse($to)->endOfDay()));
    }

    public function headings(): array
    {
        return [
            'الاسم', 'اسم الأب', 'اسم الجد', 'اسم والد الجد', 
            'اسم الام', 'رقم الجوال', 'مدينة السكن', 'نوع الجنس', 
            'نوع العضويه', 'تاريخ الميلاد', 'فصيلة الدم', 'مكان الميلاد', 'اسم الزوجة', 
            'عائلة الزوجة', 'عدد الأولاد', 'عدد البنات', 'اسم الجهة', 'المنصب', 
            'سنوات العمل', 'الدولة', 'الجامعة', 'التخصص', 'سنة التخرج', 
            'المؤهل', 'المعرف', 'تاريخ التسجيل'
        ];
    }

    public function map($user): array
    {
        return [
            $user->name, $user->father_name, $user->grandfather_name, $user->father_grandfather_name, 
            $user->mother_name, $user->mobile_code . $user->mobile_number, $user->city->name ?? '---', 
            $user->gender, $user->user_type == 2 ? 'معرف' : 'عضو عادي', $user->birth_date, $user->blood_type, 
            $user->birth_place->name ?? '---', $user->wife_name, $user->wife_family, $user->sons_count, 
            $user->daughters_count, $user->organization_name, $user->job_title, $user->years_of_experience, 
            $user->country->name ?? '---', $user->university, $user->specialization, $user->graduation_year, 
            $user->qualification->name ?? '---', $user->accredited_user->name ?? '---', $user->created_at
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    // public function collection()
    // {
    //     return User::select('id', 'name', 'email', 'created_at')
    //         ->active()->unArchive()
    //         ->when($this->request->from, function ($query, $from) {
    //             $query->where('created_at', '>=', Carbon::parse($from)->startOfDay());
    //         })
    //         ->when($this->request->to, function ($query, $to) {
    //             $query->where('created_at', '<=', Carbon::parse($to)->endOfDay());
    //         })
    //     ->get();
    //     // return User::all();
    // }

    // public function headings(): array
    // {
    //     return [
    //         'User ID',
    //         'Name',
    //         'Email Address',
    //         'Created At',
    //     ];
    // }
}
