@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>DashBoard</title>
@endsection

<!-- custom page -->
@section('css')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .chart-container {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        height: 400;
    }
</style>
@endsection

@section('content')

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col">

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

                    <div class="h-100">
                        <div class="row mb-3 pb-1">
                            <div class="col-12">
                                <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                    <div class="flex-grow-1">
                                        <h4 class="fs-16 mb-1">Good Morning, {{auth()->guard('admin')->user()->name}}!</h4>
                                        <p class="text-muted mb-0">Here's what's happening with your store today.</p>
                                    </div>
                                    <div class="mt-3 mt-lg-0">
                                        <form action="javascript:void(0);">
                                            <div class="row g-3 mb-0 align-items-center">
                                                <div class="col-sm-auto">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control border-0 minimal-border dash-filter-picker shadow" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="01 Jan 2022 to 31 Jan 2022">
                                                        <div class="input-group-text bg-primary text-white">
                                                            <i class="ri-calendar-2-line"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-soft-success material-shadow-none"><i class="ri-add-circle-line align-middle me-1"></i> Add Product</button>
                                                </div>
                                                <!--end col-->
                                                <div class="col-auto">
                                                    <button type="button" class="btn btn-soft-info btn-icon waves-effect">
                                                        <i class="ri-pulse-line"></i>
                                                    </button>
                                                </div>
                                                <!--end col-->
                                            </div>
                                            <!--end row-->
                                        </form>
                                    </div>
                                </div><!-- end card header -->
                            </div>
                            <!--end col-->
                        </div>

                        <div class="row">
                            <div class="col-xl-4 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body" style="padding-right: 0px;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> 
                                                    <div class="card-body" style="padding-bottom: 0px;">
                                                        <div class="row">
                                                            <div style="display: flex; align-items: center;">
                                                                <span style="font-size: 20px;">
                                                                    <i class="fa fa-users" style="background-color: #F2F9EC; border-radius: 20px; font-size: 18px; color: #84BD5E; padding: 8px;"></i>
                                                                </span>
                                                                <a href="{{route('admin/users/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link">
                                                                    <span class="text-muted mb-2" style="font-size: 27px; color: black; font-weight: bold; margin: 14px 5px 0px 0px;">الأعضاء</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-end justify-content-between" style="padding-right: 22px;">
                                            <div>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-2">
                                                    <span class="counter-value" data-target="{{ number_format($report['users_count'], 0, '.', ',') ?? 0 }}" style="font-size: 30px;">0</span> 
                                                </h4>
                                                <p class="mb-2">
                                                    <i class="fas fa-arrow-up-right-from-square" style="margin-left: 4px;"></i>
                                                    {{ number_format($report['users_last_month_count'], 0, '.', ',') ?? 0 }} أكثر من الشهر الماضي
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body" style="padding-right: 0px;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> 
                                                    <div class="card-body" style="padding-bottom: 0px;">
                                                        <div class="row">
                                                            <div style="display: flex; align-items: center;">
                                                                <span style="font-size: 20px;">
                                                                    <i class="fa fa-calendar-days" style="background-color: #F2F9EC; border-radius: 20px; font-size: 18px; color: #84BD5E; padding: 8px;"></i>
                                                                </span>
                                                                <a href="{{route('admin/occasions/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link">
                                                                    <span class="text-muted mb-2" style="font-size: 27px; color: black; font-weight: bold; margin: 14px 5px 0px 0px;">المناسبات</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-end justify-content-between" style="padding-right: 22px;">
                                            <div>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-2">
                                                    <span class="counter-value" data-target="{{ number_format($report['occasions_count'], 0, '.', ',') ?? 0 }}" style="font-size: 30px;">0</span>
                                                </h4>
                                                <p class="mb-2">
                                                    <i class="fas fa-arrow-up-right-from-square" style="margin-left: 4px;"></i>
                                                    {{ number_format($report['occasions_last_month_count'], 0, '.', ',') ?? 0 }} أكثر من الشهر الماضي
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card card-animate">
                                    <div class="card-body" style="padding-right: 0px;">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1 overflow-hidden">
                                                <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> 
                                                    <div class="card-body" style="padding-bottom: 0px;">
                                                        <div class="row">
                                                            <div style="display: flex; align-items: center;">
                                                                <span style="font-size: 20px;">
                                                                    <i class="fa fa-trophy" style="background-color: #F2F9EC; border-radius: 20px; font-size: 18px; color: #84BD5E; padding: 8px;"></i>
                                                                </span>
                                                                <a href="{{route('admin/contests/index')}}/0/{{PAGINATION_COUNT}}" class="nav-link">
                                                                    <span class="text-muted mb-2" style="font-size: 27px; color: black; font-weight: bold; margin: 14px 5px 0px 0px;">المسابقات</span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-end justify-content-between" style="padding-right: 22px;">
                                            <div>
                                                <h4 class="fs-22 fw-semibold ff-secondary mb-2">
                                                    <span class="counter-value" data-target="{{ number_format($report['contests_count'], 0, '.', ',') ?? 0 }}" style="font-size: 30px;">0</span>
                                                </h4>
                                                <p class="mb-2">
                                                    <i class="fas fa-arrow-up-right-from-square" style="margin-left: 4px;"></i>
                                                    {{ number_format($report['contests_last_month_count'], 0, '.', ',') ?? 0 }} أكثر من الشهر الماضي
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">

                                <div class="h-100">

                                    <div class="row">
                                        <div class="col-xl-8">
                                            <div class="card">
                                                <div class="card-header border-0 align-items-center d-flex">
                                                    <h4 class="card-title mb-0 flex-grow-1">الوقف - التبرعات</h4>
                                                </div>
                                                <div id="statistics" style="padding: 0px 12px;">
                                                    <canvas id="revenue-chart"></canvas>
                                                </div>                                 
                                            </div>
                                        </div>

                                        <div class="col-xl-4">
                                            <div class="card card-height-100">
                                                <div class="card-body">
                                                    <div class="px-2 py-2 mt-1">
                                                        <div class="chart-container" style="text-align: center; align-items: center; justify-content: center;">
                                                            <div class="col-12">
                                                                <h5 class="text-center" style="padding-top: 100px;">الأعضاء (بـ الآلاف)</h5>
                                                                <canvas id="barChart" height="200"></canvas>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">أحدث المسابقات</h5>
                                    </div>
                                    <div class="card-body">
                                        <div id="scroll-horizontal_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-6">
                                                    <div id="scroll-horizontal_filter" class="dataTables_filter">
                                                        <label>
                                                            <input type="search" class="form-control form-control-md data_search" placeholder="Search" aria-controls="scroll-horizontal"/>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="dataTables_scroll">
                                                        <div class="dataTables_scrollBody" style="position: relative; overflow: auto; width: 100%">
                                                            <table id="scroll-horizontal" class="table nowrap align-middle dataTable no-footer" style="width: 100%" aria-describedby="scroll-horizontal_info">
                                                                <thead>
                                                                    <tr>
                                                                        <th class="text-center">#</th>
                                                                        <th class="text-center">اسم المسابقه</th>
                                                                        <th class="text-center">ناشر المسابقه</th>
                                                                        <th class="text-center">عنوان المسابقه</th>
                                                                        <th class="text-center">التاريخ</th>
                                                                        <th class="text-center">الوقت</th>
                                                                        <th class="text-center">الشريحه</th>
                                                                        <th class="text-center">نوع الجائزه</th>
                                                                        <th class="text-center">الجائزه</th>
                                                                        <th class="text-center">المدينة</th>
                                                                        <th class="text-center">التفعيل</th>
                                                                        <th class="text-center">الاجراءات</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="tableShowData">
                                                                    @isset($report['contests'])
                                                                        @foreach($report['contests'] as $record)
                                                                            <!-- $contest -->
                                                                            <tr class="text-center">
                                                                                <td class="text-center">{{$record->id}}</td>
                                                                                <td class="text-center">{{$record->name}}</td>
                                                                                <td class="text-center">{{$record->user?->name}}</td>
                                                                                <td class="text-center">{{$record->location}}</td>
                                                                                <td class="text-center">{{$record->date}}</td>
                                                                                <td class="text-center">{{$record->time}}</td>
                                                                                <td class="text-center">{{$record->slide?->name}}</td>
                                                                                <td class="text-center">{{$record->prize_type}}</td>
                                                                                <td class="text-center">{{$record->prize}}</td>
                                                                                <td class="text-center">{{$record->city?->name}}</td>
                                                                                <?php
                                                                                    if($record->is_activate == 1){$activate = '<span class="badge bg-info-subtle text-info">active</span>';}
                                                                                    else{$activate = '<span class="badge bg-info-subtle text-danger">un active</span>';}
                                                                                ?>
                                                                                <td class="text-center">{!! $activate !!}</td>
                                                                                <td class="text-center">
                                                                                    <div class="dropdown d-inline-block">
                                                                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                            <i class="ri-more-fill align-middle"></i>
                                                                                        </button>
                                                                                        <ul class="dropdown-menu dropdown-menu-end" style="text-align: end;">
                                                                                            <li>
                                                                                                <a href="{{route('admin/contests/edit', $record->id)}}" class="dropdown-item edit-item-btn">
                                                                                                    <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> edit
                                                                                                </a>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    @endisset
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                    </div> <!-- end .h-100-->

                </div>

        </div>
    </div>
        
@endsection
<!-- custom js -->
@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function () {
        var ctx = $('#revenue-chart')[0].getContext('2d');
        var revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                // labels: @json($months),
                datasets: [{
                    label: 'الوارد',
                    data: @json($totalIn),
                    borderColor: '#4C606E',
                    backgroundColor: 'transparent',
                    fill: true,
                    pointRadius: 8,
                    borderWidth: 1,
                    pointBorderWidth: 2,
                    pointBackgroundColor: 'transparent',
                }, {
                    label: 'الصادر',
                    data: @json($totalOut),
                    borderColor: '#7AC14E',
                    backgroundColor: 'transparent',
                    fill: true,
                    pointRadius: 8,
                    borderWidth: 1,
                    pointBorderWidth: 2,
                    pointBackgroundColor: 'transparent',
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 12,
                            boxHeight: 10,
                            padding: 20,
                        }
                    }
                }
            }
        });

    });

</script>
<script>
    const barChart = new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'الأعضاء',
                data: @json($u_total_count),
                backgroundColor: '#81C784',
                borderRadius: [10, 10, 10, 10],
                borderSkipped: false,
            }]
        },
        options: {
            plugins: {
                legend: { 
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        display: true
                    }
                }
            }
        }
    });
</script>
<script>
    var q = '';
    var _token = `{{ csrf_token() }}`;
    let showItems = document.getElementById("showItems");
    var tableShowData = document.getElementById("tableShowData");
    $(document).on('keyup', '.data_search', function () {
        q = $(this).val();
        var urlPath = "{{ route('admin/contests/search') }}";
        event.preventDefault();
        search_in_data(q, urlPath, 2);
    });
    
    function search_in_data(q, urlPath, action_type, record = '') {
        let records = ``;
        $.ajax({
            url: urlPath,
            method: "POST",
            data: {
                q: q,
                record: record,
                _token: _token
            },
            success: function(data) {
                if (data.length > 0) {
                    records = table_records(data, action_type);
                } else if (data.length === 0) {
                    if (action_type == 2) {
                        tableShowData.style.display = 'none';
                    }
                }
            }
        })
    }

    // action type => 1 from pagination , 2 from search
    function table_records(data, action_type)
    {
        let records = ``;
        q == '' && action_type == 2 ? offset = `{{ PAGINATION_COUNT }}` : '';
        for (let i = 0; i < data.length; i++) {

            image_path =  "{{ asset('') }}" + data[i].img;
            edit_route =  "{{ route('admin/contests/edit') }}" + '/' + data[i].id;
            records += `
                <tr class="text-center">
                    <td class="text-center">${data[i].id ?? ''}</td>
                    <td class="text-center">${data[i].name ?? ''}</td>
                    <td class="text-center">${data[i].user?.name ?? ''}</td>
                    <td class="text-center">${data[i].location ?? ''}</td>
                    <td class="text-center">${data[i].date ?? ''}</td>
                    <td class="text-center">${data[i].time ?? ''}</td>
                    <td class="text-center">${data[i].slide?.name ?? ''}</td>
                    <td class="text-center">${data[i].prize_type ?? ''}</td>
                    <td class="text-center">${data[i].prize ?? ''}</td>
                    <td class="text-center">${data[i].city?.name ?? ''}</td>
                    <td class="text-center">${data[i].is_activate == 1 ? '<span class="badge bg-info-subtle text-info">active</span>' : '<span class="badge bg-info-subtle text-danger">un active</span>'}</td>
                    <td class="text-center">
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-fill align-middle"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="text-align: end;">
                                <li>
                                    <a href="${edit_route}" class="dropdown-item edit-item-btn">
                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> edit
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            `
        }
        tableShowData.style.display = null;
        tableShowData.innerHTML = records;
    }
</script>
@endsection
