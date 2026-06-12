@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>OccasionsTypes</title>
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
                                <li class="breadcrumb-item active"><a href="{{route('admin/occasionsTypes/index')}}/0/{{PAGINATION_COUNT}}">Occasions Types</a></li>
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
                            <h4 class="card-title mb-0 flex-grow-1">تعديل انواع المناسبات</h4>
                        </div>
                        <div class="card-body">
                            @isset($occasionsType)
                                <form role="form" action="{{url(route('admin/occasionsTypes/update', $occasionsType->id))}}" method="post" enctype="multipart/form-data">
                                    <div class="live-preview">
                                        @csrf
                                        <div class="row gy-4">

                                            <div class="col-xxl-6 col-md-6">
                                                <div class="form-floating">
                                                    <input name="name" type="text" class="form-control" id="namefloatingInput" placeholder="name" value="{{$occasionsType->name}}">
                                                    <label for="namefloatingInput">الاسم <span class="text-danger">*</span></label>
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
        $('#sidebarApps').addClass('show').siblings().removeClass('collapsed').attr('aria-expanded', 'true').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
        $('#sidebaroccasionsTypes').addClass('show').siblings().removeClass('collapsed').attr('aria-expanded', 'true');
        var target = $('.sidebaroccasionsTypes').attr('href');
        $(target).addClass('show');
        $('#sidebaroccasionsTypes').children('.flex-column').css({
            'border-right': '2px solid white',
            'padding-right': '8px',
            'margin-right': '25px'
        }).children('.occasionsTypes-list').css({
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
