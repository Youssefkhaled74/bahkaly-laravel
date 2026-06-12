@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>Occasions</title>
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
                                <li class="breadcrumb-item active"><a href="{{route('admin/occasions/index')}}/0/{{PAGINATION_COUNT}}">Occasions</a></li>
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
                            <h4 class="card-title mb-0 flex-grow-1">تعديل مناسبه</h4>
                        </div>
                        <div class="card-body">
                            @isset($occasion)
                                <form role="form" action="{{url(route('admin/occasions/update', $occasion->id))}}" method="post" enctype="multipart/form-data">
                                    <div class="live-preview">
                                        @csrf
                                        <div class="row gy-4">

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">اسم المناسبه <span class="text-danger">*</span></label><br/>
                                                    <input name="name"  value="{{$occasion->name}}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            {{-- <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label for="occasionsTypes">نوع المناسبه</label><br/>
                                                    <select name="occasion_type_id" id="occasionsTypes" class="form-control">
                                                        <option value="">---</option>
                                                    </select>
                                                </div>
                                            </div> --}}
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">اسم صاحب المناسبه <span class="text-danger">*</span></label><br/>
                                                    <select name="user_id" id="users" class="form-control">
                                                        <option value="{{$occasion->added_by}}">{{$occasion->user?->name}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">تفاصيل المناسبه <span class="text-danger">*</span></label><br/>
                                                    <input name="desc"  value="{{$occasion->desc}}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">العنوان <span class="text-danger">*</span></label><br/>
                                                    <input name="location"  value="{{$occasion->location}}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            {{-- <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label for="cities">المدينة</label><br/>
                                                    <select name="city_id" id="cities" class="form-control">
                                                        <option value="">---</option>
                                                    </select>
                                                </div>
                                            </div> --}}
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">التاريخ <span class="text-danger">*</span></label><br/>
                                                    <input name="date"  value="{{$occasion->date}}" type="date" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">الوقت <span class="text-danger">*</span></label><br/>
                                                    <input name="time"  value="{{$occasion->time}}" type="time" class="form-control" id="">
                                                </div>
                                            </div>

                                            <div class="col-12" style="direction: ltr;">
                                                <button class="btn btn-md" style="background-color: #84BD5E; color: white;" type="submit">اضافه</button>
                                                <button class="btn btn-light" type="reset">الغاء</button>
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
        $('.sidebaroccasions').addClass('active').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
        var target = $('.sidebaroccasions').attr('href');
        $(target).addClass('show');
        $('#sidebaroccasions').children('.flex-column').css({
            'border-right': '2px solid white',
            'padding-right': '0px',
            'margin-right': '37px'
        }).children('.occasions-list').css({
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
    $('#occasionsTypes').select2({
        ajax: {
            url: "{{ route('get/occasionsTypes') }}",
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
