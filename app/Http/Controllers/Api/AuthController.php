<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\ServicesLayer\FairbaseServices\FairbaseService;
use App\Models\User;
use App\Http\ServicesLayer\ForJawalyServices\ForJawalyService;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash as FacadesHash;

class AuthController extends Controller
{
    public $user;
    public $forJawalyService;
    public $notification;
    public $fairbaseService;
    
    public function __construct(User $user, ForJawalyService $forJawalyService, Notification $notification, FairbaseService $fairbaseService)
    {
        $this->user = $user;
        $this->forJawalyService = $forJawalyService;
        $this->notification = $notification;
        $this->fairbaseService = $fairbaseService;
        $this->middleware('auth:api', ['except' => ['checkToken', 'login', 'register', 'mobileCheck', 'regenerateCode', 'sendResetCodePassword', 'verifyResetCodePassword', 'resetPassword', 'changePassword']]);
    }

    public function checkToken()
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if (is_null($user)) {
                return responseJson(200, "success", false);
            }else {
                return responseJson(200, "success", true);
            }
        } catch (\Throwable $th) {
            return responseJson(200, "success", false);
        }
    }

    public function register(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow register: request received', [
            'trace_id' => $traceId,
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
        ]);
        $validator = Validator::make($request->all(), [
            
            'name' => 'required|string|max:255',
            'mobile_code' => 'required',
            'mobile_number' => 'required|unique:users,mobile_number|max:20|min:6',
            'password' => 'required|confirmed|max:30',
            
            'father_name' => 'required|string|max:255',
            'grandfather_name' => 'required|string|max:255',
            'father_grandfather_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'identifier' => 'nullable|string|max:255',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'gender' => 'nullable|in:male,female',
            'img_type' => 'nullable|in:الآب,الأم,الابن',
            'city_id' => 'required|exists:cities,id',
            'accredited_user_id' => 'nullable|exists:users,id',

            'fcm_token' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow register: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        try {
            
            if (isset($request->accredited_user_id) && !is_null($request->accredited_user_id)) {
                $accredited_user = $this->user->where('id', $request->accredited_user_id)->where('user_type', 2)->first();
                if (!$accredited_user) {
                    return responseJson(400, "Bad Request", "هناك مشكله في الشخص المعرف");
                }
            }

            if (!$request->hasFile('file') == null) {
                $file = uploadIamge($request->file('file'), 'users'); // function on helper file to upload file
            }
            DB::beginTransaction();

            $user = $this->user->create([
                'name' => $request->name ?? null,
                'mobile_code' => $request->mobile_code ?? null,
                // 'mobile_number' => $request->mobile_number ?? null,
                'mobile_number' => isset($request->mobile_number) ? ltrim($request->mobile_number, '0') : null,
                'password' => bcrypt($request->password) ?? null,
                'father_name' => $request->father_name ?? null,
                'grandfather_name' => $request->grandfather_name ?? null,
                'father_grandfather_name' => $request->father_grandfather_name ?? null,
                'mother_name' => $request->mother_name ?? null,
                'img' => $file ?? null,
                'img_type' => $request->img_type ?? null,
                'gender' => $request->gender ?? null,
                'city_id' => $request->city_id ?? null,
                'accredited_user_id' => $request->accredited_user_id ?? null,
                'is_activate' => 0,
                'code' => rand(1000, 9999),
                // 'code' => 1111,

                'fcm_token' => $request->fcm_token ?? null,
            ]);
            Log::info('OTP flow register: user created and code generated', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'mobile' => $user->mobile_code.$user->mobile_number,
                'otp_code' => $user->code,
            ]);
            $sendSMS = $this->forJawalyService->sendSMS($user->mobile_code.$user->mobile_number, $user->code);
            Log::info('OTP flow register: sms send result', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'sms_code' => $sendSMS['code'] ?? null,
                'sms_ok' => $sendSMS['ok'] ?? null,
                'sms_trace_id' => $sendSMS['trace_id'] ?? null,
            ]);
            if ($sendSMS['code'] === 200) {
            // if (true) {

                if (isset($request->accredited_user_id) && !is_null($request->accredited_user_id)) {
                    $notification = $this->notification->create([
                        'title' => 'تفعيل مستخدم',
                        'content' => "يوجد مستخدم جديد برجاء التوجهه لتفعيله",
                        'for_id' => $user->accredited_user_id,
                        'target_id' => $user->id,
                        'type' => 1,
                    ]);
                    DB::commit();
                    $fcm_token = $notification->for->fcm_token ?? '';
                    // $for = $this->user->where('id', $user->accredited_user_id)->first();
                    if (!is_null($fcm_token)) {
                        $pushNotification = $this->fairbaseService->pushNotification(
                            $fcm_token, $notification->title, $notification->content, 1, $user->id
                        );
                    }
                }else{
                    DB::commit();
                }
                
            } else {
                DB::rollback();
                Log::error('OTP flow register: sms send failed, rollback', [
                    'trace_id' => $traceId,
                    'user_id' => $user->id ?? null,
                    'sms_response' => $sendSMS,
                ]);
                return responseJson(500, 'there is some thing wrong , please contact technical support');
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('OTP flow register: exception', [
                'trace_id' => $traceId,
                'error' => $e->getMessage(),
            ]);
            return responseJson(500, 'there is some thing wrong , please contact technical support');
        }
        return responseJson(200, "success");
    }

    public function mobileCheck(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow mobile-check: request received', [
            'trace_id' => $traceId,
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
            'code' => $request->code,
        ]);

        $validator = Validator::make($request->all(), [
            'code' => 'required|exists:users,code|max:4',
            'mobile_code' => 'required',
            'mobile_number' => 'required|exists:users,mobile_number|max:20|min:6',
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow mobile-check: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
        try {
            $user = $this->user->where('mobile_number', $request->mobile_number)->where('mobile_code', $request->mobile_code)->where('code', $request->code)->first();
            if(!is_null($user->deleted_at)){
                return responseJson(401, "This Account Not Activate , Please Contact Technical Support");
            }
            DB::beginTransaction();
            $user->update([
                'code' => null,
                'mobile_verified_at' =>  now(),
            ]);
            Log::info('OTP flow mobile-check: code verified and mobile confirmed', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
            ]);
            $user->token = JWTAuth::customClaims(['exp' => Carbon::now()->addYears(20)->timestamp])->fromUser($user);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('OTP flow mobile-check: exception', [
                'trace_id' => $traceId,
                'error' => $e->getMessage(),
            ]);
            return responseJson(500, "Internal Server Error");
        }
        // except
        return responseJson(200, "success", $user->only([
            'id', 'name', 'father_name', 'grandfather_name', 'father_grandfather_name', 'mother_name','mobile_code', 'mobile_number', 
            'city_id', 'other', 'gender', 'img', 'img_type', 'user_type', 'token'
        ]));
    }

    public function regenerateCode(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow regenerate-code: request received', [
            'trace_id' => $traceId,
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
        ]);

        $validator = Validator::make($request->all(), [
            'mobile_code' => 'required',
            'mobile_number' => 'required|exists:users,mobile_number|max:20|min:6',
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow regenerate-code: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        $user = $this->user->where('mobile_number', $request->mobile_number)->where('mobile_code', $request->mobile_code)->first();
        if(!is_null($user->deleted_at)){
            return responseJson(401, "This Account Not Activate , Please Contact Technical Support");
        }
        try {

            DB::beginTransaction();
            $user->update([
                // 'code' => 1111,
                'code' => rand(1000, 9999),
            ]);
            Log::info('OTP flow regenerate-code: new code generated', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'otp_code' => $user->code,
            ]);
            // DB::commit();
            $sendSMS = $this->forJawalyService->sendSMS($user->mobile_code.$user->mobile_number, $user->code);
            Log::info('OTP flow regenerate-code: sms send result', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'sms_code' => $sendSMS['code'] ?? null,
                'sms_ok' => $sendSMS['ok'] ?? null,
                'sms_trace_id' => $sendSMS['trace_id'] ?? null,
            ]);
            if ($sendSMS['code'] === 200) {
                DB::commit();
            } else {
                DB::rollback();
                Log::error('OTP flow regenerate-code: sms send failed, rollback', [
                    'trace_id' => $traceId,
                    'user_id' => $user->id,
                    'sms_response' => $sendSMS,
                ]);
                return responseJson(500, 'there is some thing wrong , please contact technical support');
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('OTP flow regenerate-code: exception', [
                'trace_id' => $traceId,
                'error' => $e->getMessage(),
            ]);
            return responseJson(500, "Internal Server Error");
        }
        return responseJson(200, "success");
    }

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'mobile_code' => 'required',
                'mobile_number' => 'required|exists:users,mobile_number|max:20|min:6',
                'password' => 'required',

                'fcm_token' => 'nullable|string',
            ]);
            if ($validator->fails()) {
                return responseJson(400, "Bad Request", $validator->errors()->first());
            }

            $user = $this->user->where('mobile_number', $request->mobile_number)->where('mobile_code', $request->mobile_code)->first();
            if(!$user || !is_null($user->deleted_at) || (int)$user->is_activate == 0){
                return responseJson(401, "هذا الحساب غير مفعل برجاء الاتصال بالاداره");
            }
            if(is_null($user->mobile_verified_at)){
                return responseJson(401, "هذا الحساب غير مؤكد برجاء تاكيد رقم الجوال");
            }
            if(!FacadesHash::check($request->password, $user->password)){
                return response()->json(['error' => 'خطا في رقم الجوال او الرقم السري'], 401);
            }

            if (isset($request->fcm_token) && !is_null($request->fcm_token)) {
                $user->update([
                    'fcm_token' => $request->fcm_token ?? null,
                ]);
            }
            $user->token = JWTAuth::customClaims(['exp' => Carbon::now()->addYears(20)->timestamp])->fromUser($user);
            // return responseJson(200, "success", $user->only([
            //     'id', 'name', 'father_name', 'grandfather_name', 'father_grandfather_name', 'mother_name', 'mobile_code', 'mobile_number', 
            //     'city_id', 'other', 'gender', 'img', 'img_type', 'user_type', 'token'
            // ]));
            return responseJson(200, "success", $user->makeHidden([
                'password', 'identifier', 'code', 'report_id'
            ])->load(['city', 'birth_place', 'country', 'qualification']));
        } catch (\Exception $e) {
            return responseJson(500, "Internal Server Error");
        }
    }
    
    public function me()
    {
        // return responseJson(200, "success", auth()->user()->only([
        //     'id', 'name', 'father_name', 'grandfather_name', 'father_grandfather_name', 'mother_name', 'mobile_code', 'mobile_number', 
        //     'city_id', 'other', 'gender', 'img', 'img_type', 'user_type', 'token'
        // ]));
        return responseJson(200, "success", auth()->user()->makeHidden([
            'password', 'identifier', 'code', 'report_id'
        ])->load(['city', 'birth_place', 'country', 'qualification', 'children']));
    }

    public function userNotifications(Request $request, $offset, $limit)
    {
        $limit = $limit > 10 ? PAGINATION_COUNT : $limit;
        $notifications = $this->notification->select(
            'id', 'created_at', 'title', 'content', 'for_id', 'target_id', 'read', 'type', 'is_end', 'action_type', 'rejection_reasons'
        )->where('for_id', auth()->user()->id)
        ->when($request->get('type'), function($q) use($request) {
            $q->where('type', $request->get('type'));
        })->when($request->get('is_end'), function($q) use($request) {
            $q->where('is_end', $request->get('is_end'));
        })->with([
            'for:id,name,img', 
            'target:id,name,father_name,grandfather_name,father_grandfather_name,mother_name,mobile_code,mobile_number,identifier,user_type,other,gender,img'
        ])
        ->active()->unArchive()->orderBy('id', 'DESC')->offset($offset)->limit($limit)->get();
        return responseJson(200, "success", $notifications);
    }

    public function userActivation(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'action_type' => 'required|in:1,2',
            'rejection_reasons' => 'required_if:action_type,2|string|max:1200',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        if ((int)auth()->user()->user_type == 2) {
            $is_activate = 1;
            $notification_content = "تم قبول الطلب بنجاح";
            if ((int)$request->action_type == 2) {
                $is_activate = 0;
                $notification_content = "تعذر قبول الطلب برجاء التواصل مع المعرف , " . $request->rejection_reasons ?? null;
            }
            $user = $this->user->where('id', $id)->where('accredited_user_id', auth()->user()->id)->first();

            try {
                DB::beginTransaction();
                $user->update([
                    'is_activate' => $is_activate
                ]);
                $this->notification->where('target_id', $id)->where('for_id', auth()->user()->id)->update([
                    'is_end' => 1,
                    'action_type' => $request->action_type,
                    'rejection_reasons' => $request->rejection_reasons ?? null,
                ]);
                $notification = $this->notification->create([
                    'title' => 'عمليه التفعيل',
                    'content' => $notification_content,
                    'for_id' => $user->id,
                ]);
                $fcm_token = $notification->for->fcm_token ?? '';
                // $for = $this->user->where('id', $user->accredited_user_id)->first();
                if (!is_null($fcm_token)) {
                    $pushNotification = $this->fairbaseService->pushNotification(
                        $fcm_token, $notification->title, $notification->content, '', ''
                    );                   
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return responseJson(500, 'there is some thing wrong , please contact technical support');
            }
        
        }
        return responseJson(200, "success");
    }

    public function userUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'file' => 'nullable|image|max:5120',
            'city_id' => 'required|exists:cities,id',

            'blood_type' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'birth_place_id' => 'nullable|exists:countries,id',
            
            'wife_name' => 'nullable|string|max:255',
            'wife_family' => 'nullable|string|max:255',
            'sons_count' => 'nullable|string|max:255',
            'daughters_count' => 'nullable|string|max:255',
            
            'organization_name' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|numeric',
            
            'graduation_year' => 'nullable|date',
            'university' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'country_id' => 'nullable|exists:countries,id',
            'qualification_id' => 'nullable|exists:qualifications,id',
            
            'children' => 'nullable|array|min:1',
            'children.*' => 'required|string',
        ]);
        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        if (!$request->hasFile('file') == null) {
            $file = uploadIamge($request->file('file'), 'users'); // function on helper file to upload file
        }

        $user = auth()->user();
        $request->hasFile('file') ? $user->img = $file : '';
        $request->city_id ? $user->city_id = $request->city_id : '';
        
        $request->blood_type ? $user->blood_type = $request->blood_type : '';
        $request->birth_date ? $user->birth_date = date('Y-m-d', strtotime($request->birth_date)) : '';
        $request->birth_place_id ? $user->birth_place_id = $request->birth_place_id : '';
        
        $request->country_id ? $user->country_id = $request->country_id : '';
        $request->university ? $user->university = $request->university : '';
        $request->specialization ? $user->specialization = $request->specialization : '';
        $request->qualification_id ? $user->qualification_id = $request->qualification_id : '';
        $request->graduation_year ? $user->graduation_year = date('Y-m-d', strtotime($request->graduation_year)) : '';
        
        $request->wife_name ? $user->wife_name = $request->wife_name : '';
        $request->wife_family ? $user->wife_family = $request->wife_family : '';
        $request->sons_count ? $user->sons_count = $request->sons_count : '';
        $request->daughters_count ? $user->daughters_count = $request->daughters_count : '';
        
        $request->organization_name ? $user->organization_name = $request->organization_name : '';
        $request->job_title ? $user->job_title = $request->job_title : '';
        $request->years_of_experience ? $user->years_of_experience = $request->years_of_experience : '';
        
        $user->save();

        if (isset($request->children) && count($request->children) > 0) {
            foreach ($request->children as $child) {
                $children [] = [
                    'name' => $child,
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('children')->where('user_id', $user->id)->delete();
            DB::table('children')->insert($children);
        }
        return responseJson(200, "success", $user->makeHidden([
            'password', 'identifier', 'code', 'report_id'
        ])->load(['city', 'birth_place', 'country', 'qualification', 'children']));
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',  
            'new_password' => 'required|max:30|confirmed',  
        ]);

        if ($validator->fails()) {
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        $user = auth()->guard('api')->user();

        if (!$user) {
            return responseJson(401, "Unauthorized: User not logged in.");
        }

        if (!Hash::check($request->old_password, $user->password)) {
            return responseJson(400, "Old password is incorrect.");
        }

        try {
            $user->update([
                'password' => bcrypt($request->new_password),
            ]);
        } catch (\Exception $e) {
            return responseJson(500, "Internal Server Error", $e->getMessage());
        }

        return responseJson(200, "Password changed successfully.");
    }

    // this function => "mobileCheck" after this step 
    public function changeMobileNum(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow change-mobile-number: request received', [
            'trace_id' => $traceId,
            'user_id' => auth()->id(),
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
        ]);
        
        $validator = Validator::make($request->all(), [
            'mobile_code' => 'required',
            'mobile_number' => 'required|unique:users,mobile_number|max:20|min:6'
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow change-mobile-number: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }
  
        $user = auth()->user(); 
        try {

            DB::beginTransaction();
            $user->update([
                'mobile_code' => $request->mobile_code,
                'mobile_number' => $request->mobile_number,
                'mobile_verified_at' =>  null,
                // 'code' => 1111,
                'code' => rand(1000, 9999),
            ]);            
            Log::info('OTP flow change-mobile-number: new code generated', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'otp_code' => $user->code,
            ]);
            // DB::commit();
            $sendSMS = $this->forJawalyService->sendSMS($user->mobile_code.$user->mobile_number, $user->code);
            Log::info('OTP flow change-mobile-number: sms send result', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'sms_code' => $sendSMS['code'] ?? null,
                'sms_ok' => $sendSMS['ok'] ?? null,
                'sms_trace_id' => $sendSMS['trace_id'] ?? null,
            ]);
            if ($sendSMS['code'] === 200) {
                DB::commit();
            } else {
                DB::rollback();
                Log::error('OTP flow change-mobile-number: sms send failed, rollback', [
                    'trace_id' => $traceId,
                    'user_id' => $user->id,
                    'sms_response' => $sendSMS,
                ]);
                return responseJson(500, 'there is some thing wrong , please contact technical support');
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('OTP flow change-mobile-number: exception', [
                'trace_id' => $traceId,
                'error' => $e->getMessage(),
            ]);
            return responseJson(500, "Internal Server Error");
        }
        return responseJson(200, "success");
    }

    public function logout()
    {
        auth()->logout();
        $data['token'] = null;
        return responseJson(200, "successfully logged out", $data);
    }

    public function refresh()
    {
        return responseJson(200, "success", auth()->refresh());
    }
    
    public function sendResetCodePassword(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow send-reset-code: request received', [
            'trace_id' => $traceId,
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
        ]);
        $validator = Validator::make($request->all(), [
            'mobile_code' => 'required',
            'mobile_number' => 'required|max:20|min:6',
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow send-reset-code: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        $user = $this->user
            ->where('mobile_code', $request->mobile_code)
            ->where('mobile_number', $request->mobile_number)
            ->first();
        if (!$user) {
            Log::warning('OTP flow send-reset-code: user not found', [
                'trace_id' => $traceId,
            ]);
            return responseJson(404, "User not found");
        }
        if (!is_null($user->deleted_at)) {
            return responseJson(401, "This Account Not Activate , Please Contact Technical Support");
        }

        try {
            DB::beginTransaction();
            $user->update([
                'code' => rand(1000, 9999),
            ]);
            Log::info('OTP flow send-reset-code: code updated', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'otp_code' => $user->code,
            ]);

            $sendSMS = $this->forJawalyService->sendSMS($user->mobile_code.$user->mobile_number, $user->code);
            Log::info('OTP flow send-reset-code: sms send result', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
                'sms_code' => $sendSMS['code'] ?? null,
                'sms_ok' => $sendSMS['ok'] ?? null,
                'sms_trace_id' => $sendSMS['trace_id'] ?? null,
            ]);

            if (($sendSMS['code'] ?? 500) !== 200) {
                DB::rollback();
                Log::error('OTP flow send-reset-code: sms send failed, rollback', [
                    'trace_id' => $traceId,
                    'user_id' => $user->id,
                    'sms_response' => $sendSMS,
                ]);
                return responseJson(500, 'there is some thing wrong , please contact technical support');
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('OTP flow send-reset-code: exception', [
                'trace_id' => $traceId,
                'error' => $e->getMessage(),
            ]);
            return responseJson(500, "Internal Server Error");
        }

        return responseJson(200, "Reset code sent successfully.");
    }

    public function verifyResetCodePassword(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow verify-reset-code: request received', [
            'trace_id' => $traceId,
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
            'code' => $request->code,
        ]);
        $validator = Validator::make($request->all(), [
            'mobile_code' => 'required',
            'mobile_number' => 'required|exists:users,mobile_number|max:20|min:6',
            'code' => 'required|exists:users,code|max:4',
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow verify-reset-code: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        $user = $this->user->where('mobile_number', $request->mobile_number)->where('mobile_code', $request->mobile_code)->first();
        if (!$user || !is_null($user->deleted_at) || $user->code != $request->code) {
            Log::warning('OTP flow verify-reset-code: code mismatch or inactive user', [
                'trace_id' => $traceId,
                'user_found' => (bool) $user,
            ]);
            return responseJson(401, "There Is Something Wrong, Please Contact Technical Support");
        }

        Log::info('OTP flow verify-reset-code: success', [
            'trace_id' => $traceId,
            'user_id' => $user->id,
        ]);
        return responseJson(200, "Code verified successfully.");
    }

    public function resetPassword(Request $request)
    {
        $traceId = (string) Str::uuid();
        Log::info('OTP flow reset-password: request received', [
            'trace_id' => $traceId,
            'mobile_code' => $request->mobile_code,
            'mobile_number' => $request->mobile_number,
            'code' => $request->code,
        ]);
        $validator = Validator::make($request->all(), [
            'mobile_code' => 'required',
            'mobile_number' => 'required|exists:users,mobile_number|max:20|min:6',
            'code' => 'required|exists:users,code|max:4',
            'password' => 'required|confirmed|max:30',
        ]);
        if ($validator->fails()) {
            Log::warning('OTP flow reset-password: validation failed', [
                'trace_id' => $traceId,
                'error' => $validator->errors()->first(),
            ]);
            return responseJson(400, "Bad Request", $validator->errors()->first());
        }

        $user = $this->user->where('mobile_number', $request->mobile_number)->where('mobile_code', $request->mobile_code)->first();
        if (!$user || !is_null($user->deleted_at) || $user->code != $request->code) {
            Log::warning('OTP flow reset-password: code mismatch or inactive user', [
                'trace_id' => $traceId,
                'user_found' => (bool) $user,
            ]);
            return responseJson(401, "This Account Not Activated, Please Contact Technical Support");
        }

        try {
            $user->update([
                'password' => bcrypt($request->password),
                'code' => null, 
            ]);
            Log::info('OTP flow reset-password: success', [
                'trace_id' => $traceId,
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            Log::error('OTP flow reset-password: exception', [
                'trace_id' => $traceId,
                'error' => $e->getMessage(),
            ]);
            return responseJson(500, "Internal Server Error");
        }
        return responseJson(200, "Password reset successfully.");
    }

    public function deleteAccount()
    {
        $user = auth()->guard('api')->user();
        $user->deleted_at = date("Y-m-d h:m:s");
        $user->save();
        return responseJson(200, "success");
    }

}
