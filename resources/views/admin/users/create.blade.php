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
                                <li class="active" style="color: var(--vz-breadcrumb-item-active-color);">Create</li>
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
                            <h4 class="card-title mb-0 flex-grow-1">اضافه الاعضاء</h4>
                        </div>
                        <div class="card-body">
                            <form role="form" action="{{url(route('admin/users/create'))}}" method="post" enctype="multipart/form-data">
                                <div class="live-preview">
                                    @csrf
                                    <div class="row gy-4">

                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">نوع العضويه <span class="text-danger">*</span></label><br/>
                                                <select name="user_type" class="form-control">
                                                    <option value="1">عضو عادي</option>
                                                    <option value="2">عضو معرف</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6"></div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">الاسم الأول <span class="text-danger">*</span></label><br/>
                                                <input name="name" type="text" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">اسم الأب <span class="text-danger">*</span></label><br/>
                                                <input name="father_name" type="text" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">اسم الجد <span class="text-danger">*</span></label><br/>
                                                <input name="grandfather_name" type="text" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">اسم والد الجد <span class="text-danger">*</span></label><br/>
                                                <input name="father_grandfather_name" type="text" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">اسم الأم <span class="text-danger">*</span></label><br/>
                                                <input name="mother_name" type="text" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 7px;" for="">المدينة <span class="text-danger"></span></label><br/>
                                                <select name="city_id" id="cities" class="form-control">
                                                    <option value="">---</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">كود رقم الجوال <span class="text-danger">*</span></label><br/>
                                                <input name="mobile_code" type="text" class="form-control" id="">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">رقم الجوال <span class="text-danger">*</span></label><br/>
                                                <input name="mobile_number" type="text" class="form-control" id="mobileNumberfloatingInput">
                                            </div>
                                        </div>
                                        {{-- <div class="col-xxl-6 col-md-6">
                                            <div class="form-floating">
                                                <input name="identifier" type="text" class="form-control" id="identifierfloatingInput">
                                                <label for="identifierfloatingInput">المعرف <span class="text-danger"></span></label>
                                            </div>
                                        </div> --}}
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">رقم الجوال <span class="text-danger">*</span></label><br/>
                                                <select name="gender" id="gender" class="form-control" required>
                                                    <option value="">---</option>
                                                    <option value="ذكر">ذكر</option>
                                                    <option value="أنثى">أنثى</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">الصورة الشخصية <span class="text-danger"></span></label><br/>
                                                <input name="file" type="file" id="filefloatingInput" class="form-control" placeholder="Upload Image">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group">
                                                <label style="margin-bottom: 0px;" for="">أخرى <span class="text-danger"></span></label><br/>
                                                <input name="other" type="text" class="form-control" id="otherfloatingInput">
                                            </div>
                                        </div>
                                        <div class="col-xxl-6 col-md-6">
                                            <div class="form-group image-type" id="image-type" style="display: none;">
                                            </div>
                                        </div>
                                        

                                        <div class="col-12" style="direction: ltr;">
                                            <button class="btn btn-md" style="background-color: #84BD5E; color: white;" type="submit">اضافه</button>
                                            <button class="btn btn-light" type="reset">الغاء</button>
                                        </div>

                                    </div>
                                </div>
                            </form>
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
        }).children('.users-add').css({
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
            // $('#image-type').css('display', 'block');
            $('#image-type').css('display', 'block').append(`
                <label for="img_type" style="margin-bottom: 5px;">تنتمي الصوره الي</label>
                <select name="img_type" id="img_type" class="form-control" required>
                    <option value="">---</option>
                    <option value="الاب">الاب</option>
                    <option value="الاخ">الاخ</option>
                    <option value="الابن">الابن</option>
                </select>`
            );
        } else {
            $('#image-type').css('display', 'none');
        }
    });
</script>
@endsection
