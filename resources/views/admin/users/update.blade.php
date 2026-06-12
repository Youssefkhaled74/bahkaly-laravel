@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>Users</title>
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
                                <li class="breadcrumb-item active"><a href="{{route('admin/users/index')}}/0/{{PAGINATION_COUNT}}">Users</a></li>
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
                            <h4 class="card-title mb-0 flex-grow-1">تعديل الاعضاء</h4>
                        </div>
                        <div class="card-body">
                            @isset($user)
                                <form role="form" action="{{url(route('admin/users/update', $user->id))}}" method="post" enctype="multipart/form-data">
                                    <div class="live-preview">
                                        @csrf
                                        <div class="row gy-4">

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-floating">
                                                    <input name="name" value="{{ $user->name }}" type="text" class="form-control" id="namefloatingInput" placeholder="name">
                                                    <label for="namefloatingInput">الاسم الأول <span class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-floating">
                                                    <input name="father_name" value="{{ $user->father_name }}" type="text" class="form-control" id="fatherNamefloatingInput" placeholder="name">
                                                    <label for="fatherNamefloatingInput">اسم الأب <span class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-floating">
                                                    <input name="grandfather_name" value="{{ $user->grandfather_name }}" type="text" class="form-control" id="grandfatherNamefloatingInput" placeholder="name">
                                                    <label for="grandfatherNamefloatingInput">اسم الجد <span class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-floating">
                                                    <input name="father_grandfather_name" value="{{ $user->father_grandfather_name }}" type="text" class="form-control" id="fatherGrandfatherNamefloatingInput" placeholder="name">
                                                    <label for="fatherGrandfatherNamefloatingInput">اسم والد الجد <span class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-floating">
                                                    <input name="mother_name" value="{{ $user->mother_name }}" type="text" class="form-control" id="motherNamefloatingInput" placeholder="name">
                                                    <label for="motherNamefloatingInput">اسم الأم <span class="text-danger">*</span></label>
                                                </div>
                                            </div>
                                            
                                            <div class="col-12" style="direction: ltr;">
                                                <button class="btn" style="background-color: #84BD5E; color: white;" type="submit">تعديل</button>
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
        $('.sidebarusers').addClass('active').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
        var target = $('.sidebarusers').attr('href');
        $(target).addClass('show');
        $('#sidebarusers').children('.flex-column').css({
            'border-right': '2px solid white',
            'padding-right': '8px',
            'margin-right': '25px'
        }).children('.users-list').css({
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
    $(document).on('change', '#gender', function (params) {
        var value = $(this).val();
        if (value == "أنثى") {
            $('#image-type').css('display', 'block');
        } else {
            $('#image-type').css('display', 'none');
        }
    });
</script>
@endsection
