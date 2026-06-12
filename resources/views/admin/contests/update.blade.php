@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>Contests</title>
@endsection

<!-- custom css -->
@section('css')
@endsection

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between bg-galaxy-transparent" style="direction: ltr;">
                        {{-- <h4 class="mb-sm-0">Team</h4> --}}

                        {{-- <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"></li>
                                <li class="breadcrumb-item"><a href="{{route('admin/index')}}">Home</a></li>
                                <li class="breadcrumb-item active"><a href="{{route('admin/contests/index')}}/0/{{PAGINATION_COUNT}}">Contests</a></li>
                                <li class="active" style="color: var(--vz-breadcrumb-item-active-color);">Update</li>
                            </ol>
                        </div> --}}

                    </div>
                </div>
            </div>

            @include('flash::message')
            @if ($errors->any())
                <div style="text-align: left; margin: 15px;">
                    <ul dir="ltr">
                        @foreach ($errors->all() as $error)
                            <li class="text-danger">{{$error}}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">تعديل مسابقه</h4>
                        </div>
                        <div class="card-body">
                            @isset($contest)
                                <form role="form" action="{{url(route('admin/contests/update', $contest->id))}}" method="post" enctype="multipart/form-data">
                                    <div class="live-preview">
                                        @csrf
                                        <div class="row gy-4">

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">اسم المسابقه <span class="text-danger">*</span></label><br/>
                                                    <input name="name" value="{{ $contest->name }}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">اسم صاحب المسابقه <span class="text-danger">*</span></label><br/>
                                                    <select name="user_id" id="users" class="form-control">
                                                        <option value="{{ $contest->added_by }}">{{ $contest->user?->name }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">تفاصيل المسابقه <span class="text-danger">*</span></label><br/>
                                                    <input name="desc" value="{{ $contest->desc }}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">عنوان المسابقه <span class="text-danger">*</span></label><br/>
                                                    <input name="location" value="{{ $contest->location }}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            {{-- <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label for="contestsTypes">نوع المسابقه</label><br/>
                                                    <select name="contest_type_id" id="contestsTypes" class="form-control">
                                                        <option value="{{ $contest->contest_type_id }}">{{ $contest->contest_type?->name }}</option>
                                                    </select>
                                                </div>
                                            </div> --}}
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">نوع الجائزه <span class="text-danger">*</span></label><br/>
                                                    <select name="prize_type" id="" class="form-control">
                                                        <option value="نقدي" {{ $contest->prize_type == 'نقدي' ? 'selected' : ''}}>نقدي</option>
                                                        <option value="معنوي" {{ $contest->prize_type == 'معنوي' ? 'selected' : ''}}>معنوي</option>
                                                        {{-- <option value="{{ $contest->prize_type_id }}">{{ $contest->prize_type?->name }}</option> --}}
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">قيمه الجائزه <span class="text-danger">*</span></label><br/>
                                                    <input name="prize" name="{{ $contest->prize }}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">المدينة <span class="text-danger">*</span></label><br/>
                                                    <select name="city_id" id="cities" class="form-control">
                                                        <option value="{{ $contest->city_id }}">{{ $contest->city?->name }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">الشريحه <span class="text-danger"></span></label><br/>
                                                    <select name="slide_id" id="slides" class="form-control">
                                                        <option value="{{ $contest->slide_id }}">{{ $contest->slide?->name }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">التاريخ <span class="text-danger">*</span></label><br/>
                                                    <input name="date" value="{{$contest->date}}" type="date" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">الوقت <span class="text-danger">*</span></label><br/>
                                                    <input name="time" value="{{date('H:i', strtotime($contest->time)) }}" type="time" class="form-control" id="">
                                                </div>
                                            </div>
                                            
                                            <div class="row"></div>
                                            <div class="col-xxl-6 col-md-6">
                                                <button class="btn btn-primary mb-3" id="add-input-contributors" type="button" style="background: #84BD5E;"><i class="bx bx-plus"></i> اضافه مساهم</button>
                                            </div>
                                            <div id="contributors-area">
                                                @isset($contest->contributors)
                                                    @foreach ($contest->contributors as $contributor)
                                                        <div class="input-container input-container-contributor-{{ $contributor->id }} mb-3">
                                                            <div class="row">
                                                                <div class="col-xxl-6 col-md-6">
                                                                    <div class="form-floating">
                                                                        <input name="contributors[]" value="{{ $contributor->name }}" type="text" class="form-control" id="namefloatingInput" placeholder="contributors">
                                                                        <label for="namefloatingInput">المساهم <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xxl-2 col-md-2">
                                                                    <label for="" class="mb-2"></label>
                                                                    <span class="remove-btn badge bg-danger rounded-pill mt-4" parent-class="input-container-contributor-{{ $contributor->id }}"><i class="bx bx-trash"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endisset
                                            </div>
                                            
                                            {{-- <div class="col-xxl-6 col-md-6">
                                                <button class="btn btn-primary mb-3" id="add-input-participants" type="button"><i class="bx bx-plus"></i> اضافه مشترك</button>
                                            </div>
                                            <div id="participants-area">
                                                @isset($contest->participants)
                                                    @foreach ($contest->participants as $participant)
                                                        <div class="input-container input-container-participant-{{ $participant->id }} mb-3">
                                                            <div class="row">
                                                                <div class="col-xxl-6 col-md-6">
                                                                    <div class="form-floating">
                                                                        <input name="participants[]" value="{{ $participant->name }}" type="text" class="form-control" id="namefloatingInput" placeholder="participants">
                                                                        <label for="namefloatingInput">المساهم <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xxl-2 col-md-2">
                                                                    <label for="" class="mb-2"></label>
                                                                    <span class="remove-btn badge bg-danger rounded-pill mt-4" parent-class="input-container-participants-{{ $participant->id }}"><i class="bx bx-trash"></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endisset
                                            </div> --}}

                                            <div class="col-12" style="direction: ltr;">
                                                <button class="btn btn-md" style="background-color: #84BD5E; color: white;" type="submit">تعديل</button>
                                            </div>

                                        </div>
                                    </div>
                                </form>
                            @endisset
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

<!-- custom js -->
@section('script')
<script>
    (function () {
        $('.nav-link.menu-link').removeClass('active');
        $('.menu-dropdown').removeClass('show');
        $('.sidebarcontests').addClass('active').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
        var target = $('.sidebarcontests').attr('href');
        $(target).addClass('show');
        $('#sidebarcontests').children('.flex-column').css({
            'border-right': '2px solid white',
            'padding-right': '0px',
            'margin-right': '37px'
        }).children('.contests-list').css({
            'background': 'linear-gradient(to right, white)',
            'padding': '4px 20px',
            'border-radius': '8px',
            'border': 'none',
            'font-size': '16px',
            'margin': '0px 12px',
        }).children('.nav-link').css({
            'color': '#84BD5E',
        });
    })();
    $('#cities').select2({
        ajax: {
            url: "{{ route('get/cities') }}",
            dataType: 'json',
            processResults: function (data) {
                return {
                    results:  $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        }
                    })
                };
            },
            cache: true,
            width: '100%'
        }
    });
    $('#contestsTypes').select2({
        ajax: {
            url: "{{ route('get/contestsTypes') }}",
            dataType: 'json',
            processResults: function (data) {
                return {
                    results:  $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        }
                    })
                };
            },
            cache: true,
            width: '100%'
        }
    });
    $('#slides').select2({
        ajax: {
            url: "{{ route('get/slides') }}",
            dataType: 'json',
            processResults: function (data) {
                return {
                    results:  $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        }
                    })
                };
            },
            cache: true,
            width: '100%'
        }
    });
    $('#prizeTypes').select2({
        ajax: {
            url: "{{ route('get/prizeTypes') }}",
            dataType: 'json',
            processResults: function (data) {
                return {
                    results:  $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        }
                    })
                };
            },
            cache: true,
            width: '100%'
        }
    });
    
    let inputCount = 100;
    $('#add-input-contributors').click(function () {

        inputCount++;
        $('#contributors-area').append(`
            <div class="input-container input-container-${inputCount} mb-3">
                <div class="row">
                    <div class="col-xxl-6 col-md-6">
                        <div class="form-floating">
                            <input name="contributors[]" type="text" class="form-control" id="namefloatingInput" placeholder="contributors">
                            <label for="namefloatingInput">المساهم <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-2">
                        <label for="" class="mb-2"></label>
                        <span class="remove-btn badge bg-danger rounded-pill mt-4" parent-class="input-container-${inputCount}"><i class="bx bx-trash"></i></span>
                    </div>
                </div>
            </div>
        `);
    });
    $('#add-input-participants').click(function () {

        inputCount++;
        $('#participants-area').append(`
            <div class="input-container input-container-${inputCount} mb-3">
                <div class="row">
                    <div class="col-xxl-6 col-md-6">
                        <div class="form-floating">
                            <input name="participants[]" type="text" class="form-control" id="namefloatingInput" placeholder="participants">
                            <label for="namefloatingInput">المشترك <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-2">
                        <label for="" class="mb-2"></label>
                        <span class="remove-btn badge bg-danger rounded-pill mt-4" parent-class="input-container-${inputCount}"><i class="bx bx-trash"></i></span>
                    </div>
                </div>
            </div>
        `);
    });

    $(document).on('click', '.remove-btn', function () {
        var parentClass = $(this).attr('parent-class');
        $('.'+parentClass).remove();
    });

    $('#users').select2({
        ajax: {
            url: "{{ route('get/users') }}",
            dataType: 'json',
            processResults: function (data) {
                return {
                    results:  $.map(data, function (item) {
                        return {
                            id: item.id,
                            text: item.name
                        }
                    })
                };
            },
            cache: true,
            width: '100%'
        }
    });
</script>
@endsection
