@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>Compositions</title>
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
                                <li class="breadcrumb-item active"><a href="{{route('admin/compositions/index')}}/0/{{PAGINATION_COUNT}}">Compositions</a></li>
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
                            <h4 class="card-title mb-0 flex-grow-1">تعديل المؤلفات</h4>
                        </div>
                        <div class="card-body">
                            @isset($composition)
                                <form role="form" action="{{url(route('admin/compositions/update', $composition->id))}}" method="post" enctype="multipart/form-data">
                                    <div class="live-preview">
                                        @csrf
                                        <div class="row gy-4">

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">اسم المؤلفه <span class="text-danger">*</span></label><br/>
                                                    <input name="name" value="{{ $composition->name }}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 7px;" for="">اسم المؤلف <span class="text-danger">*</span></label><br/>
                                                    <select name="user_id" id="users" class="form-control">
                                                        <option value="{{ $composition->added_by }}">{{ $composition->user?->name }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">التفاصيل <span class="text-danger">*</span></label><br/>
                                                    <input name="desc" value="{{$composition->desc}}" type="text" class="form-control" id="">
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-group">
                                                    <label style="margin-bottom: 0px;" for="">النوع <span class="text-danger">*</span></label><br/>
                                                    <select name="type" id="types" class="form-control">
                                                        <option value="1" {{ $composition->type == 1 ? 'selected' : '' }}>كتاب</option>
                                                        <option value="2" {{ $composition->type == 2 ? 'selected' : '' }}>مخطوطه</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <label for="filefloatingInput" style="font-size: 16px">الغلاف<span class="text-danger"></span></label>
                                                <div class="form-floating">
                                                    <input name="cover" type="file" id="filefloatingInput" class="form-control" placeholder="Upload File Cover">
                                                    {{-- <label for="filefloatingInput" style="font-size: 16px">الغلاف<span class="text-danger"></span></label> --}}
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <label for="filefloatingInput" style="font-size: 16px">المؤلفه<span class="text-danger"></span></label>
                                                <div class="form-floating">
                                                    <input name="book" type="file" id="filefloatingInput" class="form-control" placeholder="Upload Book">
                                                    {{-- <label for="filefloatingInput" style="font-size: 16px">المؤلفه<span class="text-danger"></span></label> --}}
                                                </div>
                                            </div>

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
        $('.sidebarcompositions').addClass('active').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
        var target = $('.sidebarcompositions').attr('href');
        $(target).addClass('show');
        $('#sidebarcompositions').children('.flex-column').css({
            'border-right': '2px solid white',
            'padding-right': '0px',
            'margin-right': '37px'
        }).children('.compositions-list').css({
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
