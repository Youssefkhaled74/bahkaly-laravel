
<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{route('admin/index')}}" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ asset('admin/assets/images/Tree.svg') }}" alt="" height="22">
            </span>
            {{-- <span class="logo-lg">
                <img src="{{ asset('admin/assets/images/Tree.svg') }}" alt="" height="55">
            </span> --}}
        </a>
        <a href="{{route('admin/index')}}" class="logo logo-light">
            <span class="logo-sm">
                <img src="{{ asset('admin/assets/images/Tree.svg') }}" alt="" height="22">
            </span>
            {{-- <span class="logo-lg">
                <img src="{{ asset('admin/assets/images/Tree.svg') }}" alt="" height="55">
            </span> --}}
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>
    <div class="dropdown sidebar-user rounded">
        <button type="button" class="btn material-shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="d-flex align-items-center gap-2">
                <img class="rounded header-profile-user" src="{{ asset(auth()->guard('admin')->user()->img) ?? asset('admin/assets/images/users/avatar-1.jpg') }}" alt="Header Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text">{{auth()->guard('admin')->user()->name}}</span>
                    <span class="d-block fs-14 sidebar-user-name-sub-text"><i class="ri ri-circle-fill fs-10 text-success align-baseline"></i> <span class="align-middle">Online</span></span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="{{url(route('admin/admins/info'))}}">
                <i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> 
                <span class="align-middle">Settings</span>
            </a>
            <a class="dropdown-item" href="{{url(route('admin/logout'))}}">
                <i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> 
                <span class="align-middle" data-key="t-logout">Logout</span>
            </a>
        </div>
    </div>
    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title">
                    <span data-key="t-menu" style="padding: 0px 20px 6px 20px;">
                        <span class="logo-lg">
                            <a href="{{route('admin/index')}}">
                                <img src="{{ asset('admin/assets/images/Logo Svg.svg') }}" alt="" height="55">
                            </a>
                        </span>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebaradmins" href="#sidebaradmins" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebaradmins" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-user-gear"></i> <span data-key="t-admins"> المشرفين </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebaradmins">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item admins-list">
                                <a href="{{route('admin/admins/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-admins-list"> المشرفين </a>
                            </li>
                            <li class="nav-item admins-add">
                                <a href="{{route('admin/admins/create')}}" class="nav-link" data-key="t-admins-add"> اضافه مشرف </a>
                            </li>
                            <!-- <li class="nav-item">
                                <a href="{{route('admin/admins/archives')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-admins-add"> archives </a>
                            </li> -->
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarusers" href="#sidebarusers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarusers" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-users"></i> <span data-key="t-users"> الاعضاء </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarusers">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item users-list">
                                <a href="{{route('admin/users/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-users-list"> الاعضاء </a>
                            </li>
                            <li class="nav-item users-add">
                                <a href="{{route('admin/users/create')}}" class="nav-link" data-key="t-users-add"> اضافه عضو </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarfamilySuggestions" href="{{route('admin/familySuggestions/index')}}/0/{{PAGINATION_COUNT}}" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-comments"></i> <span data-key="t-family-suggestions"> Family Suggestions </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebaroccasions" href="#sidebaroccasions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebaroccasions" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-calendar-days"></i> <span data-key="t-occasions"> المناسبات </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebaroccasions">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item occasions-list">
                                <a href="{{route('admin/occasions/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-occasions-list"> المناسبات </a>
                            </li>
                            <li class="nav-item occasions-add">
                                <a href="{{route('admin/occasions/create')}}" class="nav-link" data-key="t-occasions-add"> اضافه مناسبه </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarcontests" href="#sidebarcontests" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarcontests" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-trophy"></i> <span data-key="t-contests"> المسابقات </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarcontests">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item contests-list">
                                <a href="{{route('admin/contests/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-contests-list"> المسابقات </a>
                            </li>
                            <li class="nav-item contests-add">
                                <a href="{{route('admin/contests/create')}}" class="nav-link" data-key="t-contests-add"> اضافه مسابقه </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarcompositions" href="#sidebarcompositions" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarcompositions" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-book"></i> <span data-key="t-compositions"> المؤلفات </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarcompositions">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item compositions-list">
                                <a href="{{route('admin/compositions/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-compositions-list"> المؤلفات </a>
                            </li>
                            <li class="nav-item compositions-add">
                                <a href="{{route('admin/compositions/create')}}" class="nav-link" data-key="t-compositions-add"> اضافه مؤلفات </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarmediaLibrary" href="#sidebarmediaLibrary" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarmediaLibrary" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-photo-film"></i> <span data-key="t-mediaLibrary"> المكتبة الأعلامية </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarmediaLibrary">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item mediaLibrary-list">
                                <a href="{{route('admin/mediaLibrary/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-mediaLibrary-list"> المكتبة الأعلامية </a>
                            </li>
                            <li class="nav-item mediaLibrary-add">
                                <a href="{{route('admin/mediaLibrary/create')}}" class="nav-link" data-key="t-mediaLibrary-add"> اضافه مكتبة أعلامية </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarbusiness" href="#sidebarbusiness" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarbusiness" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-briefcase"></i> <span data-key="t-business"> أعمال و تجارة </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarbusiness">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item business-list">
                                <a href="{{route('admin/business/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-business-list"> أعمال و تجارة </a>
                            </li>
                            <li class="nav-item business-add">
                                <a href="{{route('admin/business/create')}}" class="nav-link" data-key="t-business-add"> اضافه أعمال و تجارة </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarcessation" href="#sidebarcessation" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarcessation" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-donate"></i> <span data-key="t-cessation"> الوقف </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarcessation">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item cessation-list">
                                <a href="{{route('admin/cessation/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-cessation-list"> الوقف </a>
                            </li>
                            {{-- <li class="nav-item cessation-add">
                                <a href="{{route('admin/cessation/create')}}" class="nav-link" data-key="t-cessation-add"> اضافه وقف </a>
                            </li> --}}
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link menu-link sidebarinfo" href="#sidebarinfo" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarinfo" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-database"></i> <span data-key="t-info"> بيانات التطبيق </span>
                    </a>
                    <div class="collapse menu-dropdown" style="background-color: #84BD5E;" id="sidebarinfo">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item info-list">
                                <a href="{{route('admin/info/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-info-list"> بيانات التطبيق </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#sidebarApps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarApps" style="background-color: #84BD5E;">
                        <i class="fa-solid fa-gear"></i> <span data-key="t-apps">الاعدادات</span>
                    </a>
                    <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarApps" style="">
                        <ul class="nav nav-sm flex-column">
                            
                            {{-- <li class="nav-item">
                                <a href="#sidebarcategories" class="nav-link collapsed" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarcategories" style="background-color: #84BD5E;" data-key="t-calender">
                                    الاقسام
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarcategories" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{route('admin/categories/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> الاقسام </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}
                            <li class="nav-item">
                                <a href="#sidebarcountries" class="nav-link collapsed sidebarcountries" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarcountries" style="background-color: #84BD5E;" data-key="t-calender">
                                    الدول
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarcountries" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item countries-list">
                                            <a href="{{route('admin/countries/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> الدول </a>
                                        </li>
                                        <li class="nav-item countries-add">
                                            <a href="{{route('admin/countries/create')}}" class="nav-link" data-key="t-month-grid"> اضافه االدوله </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarCities" class="nav-link collapsed sidebarCities" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCities" style="background-color: #84BD5E;" data-key="t-calender">
                                    المدن
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarCities" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item cities-list">
                                            <a href="{{route('admin/cities/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> المدن </a>
                                        </li>
                                        <li class="nav-item cities-add">
                                            <a href="{{route('admin/cities/create')}}" class="nav-link" data-key="t-month-grid"> اضافه مدينه </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarqualifications" class="nav-link collapsed sidebarqualifications" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarqualifications" style="background-color: #84BD5E;" data-key="t-calender">
                                    المؤهلات
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarqualifications" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item qualifications-list">
                                            <a href="{{route('admin/qualifications/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> المؤهلات </a>
                                        </li>
                                        <li class="nav-item qualifications-add">
                                            <a href="{{route('admin/qualifications/create')}}" class="nav-link" data-key="t-month-grid"> اضافه المؤهل </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="#sidebaroccasionsTypes" class="nav-link collapsed sidebaroccasionsTypes" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebaroccasionsTypes" style="background-color: #84BD5E;" data-key="t-calender">
                                    انواع المناسبات
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebaroccasionsTypes" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item occasionsTypes-list">
                                            <a href="{{route('admin/occasionsTypes/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> انواع المناسبات </a>
                                        </li>
                                        <li class="nav-item occasionsTypes-add">
                                            <a href="{{route('admin/occasionsTypes/create')}}" class="nav-link" data-key="t-month-grid"> اضافه نوع مناسبه </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a href="#sidebarcontestsTypes" class="nav-link collapsed sidebarcontestsTypes" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarcontestsTypes" style="background-color: #84BD5E;" data-key="t-calender">
                                    انواع المسابقات
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarcontestsTypes" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item contestsTypes-list">
                                            <a href="{{route('admin/contestsTypes/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> انواع المسابقات </a>
                                        </li>
                                        <li class="nav-item contestsTypes-add">
                                            <a href="{{route('admin/contestsTypes/create')}}" class="nav-link" data-key="t-month-grid"> اضافه نوع مسابقه </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a href="#sidebarprizesTypes" class="nav-link collapsed sidebarprizesTypes" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarprizesTypes" style="background-color: #84BD5E;" data-key="t-calender">
                                    انواع الجوائز
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarprizesTypes" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="{{route('admin/prizesTypes/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> انواع الجوائز </a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="{{route('admin/prizesTypes/create')}}" class="nav-link" data-key="t-month-grid"> اضافه نوع جائزه </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}
                            <li class="nav-item">
                                <a href="#sidebarslides" class="nav-link collapsed sidebarslides" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarslides" style="background-color: #84BD5E;" data-key="t-calender">
                                    الشرائح
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebarslides" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item slides-list">
                                            <a href="{{route('admin/slides/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> الشرائح </a>
                                        </li>
                                        <li class="nav-item slides-add">
                                            <a href="{{route('admin/slides/create')}}" class="nav-link" data-key="t-month-grid"> اضافه شريحه </a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            {{-- <li class="nav-item">
                                <a href="#sidebartransactionTypes" class="nav-link collapsed sidebartransactionTypes" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebartransactionTypes" style="background-color: #84BD5E;" data-key="t-calender">
                                    انواع حركات الوقف
                                </a>
                                <div class="menu-dropdown collapse" style="background-color: #84BD5E;" id="sidebartransactionTypes" style="">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item transactionTypes-list">
                                            <a href="{{route('admin/transactionTypes/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link" data-key="t-main-calender"> نوع الحركه </a>
                                        </li>
                                        <li class="nav-item transactionTypes-add">
                                            <a href="{{route('admin/transactionTypes/create')}}" class="nav-link" data-key="t-month-grid"> اضافه نوع حركه </a>
                                        </li>
                                    </ul>
                                </div>
                            </li> --}}

                        </ul>
                    </div>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
