@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>Admins</title>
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
                            <li class="breadcrumb-item active"><a href="{{route('admin/admins/index')}}/0/{{PAGINATION_COUNT}}">Admins</a></li>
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
                        <h4 class="card-title mb-0 flex-grow-1">اضافه المشرفين</h4>
                    </div>
                    <div class="card-body">
                        <form role="form" action="{{url(route('admin/admins/create'))}}" method="post" enctype="multipart/form-data">
                            <div class="live-preview">
                                @csrf
                                <div class="row gy-4">

                                    <div class="col-xxl-6 col-md-6">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0px;" for="name">الاسم</label><br/>
                                            <input name="name" type="text" class="form-control" id="name" placeholder="Enter your name">
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0px;" for="email">الايميل</label><br/>
                                            <input name="email" type="email" class="form-control" id="email" placeholder="Enter your email">
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0px;" for="phone">الجوال</label><br/>
                                            <input name="phone" type="text" class="form-control" id="phone" placeholder="Enter your phone">
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0px;" for="file">الصوره</label><br/>
                                            <input name="file" type="file" id="file" class="form-control" placeholder="Upload Image">
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0px;" for="password">الرقم السري</label><br/>
                                            <input name="password" type="password" class="form-control" id="password" placeholder="Enter your password">
                                        </div>
                                    </div>
                                    <div class="col-xxl-6 col-md-6">
                                        <div class="form-group">
                                            <label style="margin-bottom: 0px;" for="password_confirmation">تاكيد الرقم السري</label><br/>
                                            <input name="password_confirmation" type="password" class="form-control" id="password_confirmation" placeholder="Enter your password confirmation">
                                        </div>
                                    </div>
                                    <!-- <div class="form-group input-group">
                                        <span class="input-group-addon" style="color: red;">*</span>
                                        @error('role_id')
                                            <span class="text-danger">{{$message}}</span>
                                        @enderror
                                    </div> -->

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
        $('.sidebaradmins').addClass('active').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
        var target = $('.sidebaradmins').attr('href');
        $(target).addClass('show');
        $('#sidebaradmins').children('.flex-column').css({
                'border-right': '2px solid white',
                'padding-right': '0px',
                'margin-right': '37px'
            }).children('.admins-add').css({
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
</script>
@endsection
