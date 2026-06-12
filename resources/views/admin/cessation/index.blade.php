@extends('layouts.admin.home')

<!-- title page -->
@section('title')
    <title>Cessation</title>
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
                                <li class="breadcrumb-item active"><a href="{{route('admin/cessation/index')}}/0/{{PAGINATION_COUNT}}">Cessation</a></li>
                                <li class="active" style="color: var(--vz-breadcrumb-item-active-color);">Index</li>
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
                        <div class="card-header">
                            <div class="row">
                                <div class="col-6">
                                    <h5 class="card-title mb-0">عرض الوقف</h5>
                                </div>
                                <div class="col-6" style="text-align: left;">
                                    <button class="btn" style="background-color: #84BD5E; color: white;" data-bs-toggle="modal" data-bs-target="#myModalCessation" data-id="1">
                                        بيانات الوقف
                                    </button>
                                    <div class="modal fade" id="myModalCessation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabell" aria-hidden="true">
                                        <div class="modal-dialog" role="document" style="max-width: 90%;">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h3 class="modal-title f-w-600" id="exampleModalLabell"></h3>
                                                </div>
                                                <div style="text-align: center;">
                                                    <h3 class="modal-title f-w-600" id="exampleModalLabell">بيانات الوقف</h3>
                                                </div>
                                                <div class="modal-body text-center p-5">
                                                    <form role="form" action="{{url(route('admin/cessation/create'))}}" method="post" enctype="multipart/form-data">
                                                        <div class="live-preview">
                                                            @csrf
                                                            <div class="row gy-4">
                                                                <div class="col-xxl-12 col-md-12">
                                                                    <div class="form-floating">
                                                                        <input name="desc" value="{{ $cessation?->desc }}" type="text" class="form-control" id="descfloatingInput" placeholder="Desc">
                                                                        <label for="descfloatingInput">تفاصيل الوقف <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xxl-12 col-md-12">
                                                                    <div class="form-floating">
                                                                        <input name="about" value="{{ $cessation?->desc }}" type="text" class="form-control" id="aboutfloatingInput" placeholder="About">
                                                                        <label for="aboutfloatingInput">نبذة عن الوقف <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xxl-12 col-md-12">
                                                                    <div class="form-floating">
                                                                        <input name="about_system" value="{{ $cessation?->desc }}" type="text" class="form-control" id="about_systemfloatingInput" placeholder="About System">
                                                                        <label for="about_systemfloatingInput">نظام الوقف <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xxl-12 col-md-12">
                                                                    <div class="form-floating">
                                                                        <input name="message" value="{{ $cessation?->desc }}" type="text" class="form-control" id="messagefloatingInput" placeholder="Message">
                                                                        <label for="messagefloatingInput">الرسالة <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-xxl-12 col-md-12">
                                                                    <div class="form-floating">
                                                                        <input name="vision" value="{{ $cessation?->desc }}" type="text" class="form-control" id="visionfloatingInput" placeholder="Vision">
                                                                        <label for="visionfloatingInput">الرؤية <span class="text-danger">*</span></label>
                                                                    </div>
                                                                </div>                                                                
                                                                <div class="col-xxl-6 col-md-6">
                                                                    <button class="btn mb-3" style="background-color: #84BD5E; color: white;" id="add-input-cessation-goals" type="button"><i class="bx bx-plus"></i> أهداف الوقف</button>
                                                                </div>
                                                                <div id="cessation-goals-area">
                                                                    @isset($cessation->cessation_goals)
                                                                        @foreach ($cessation->cessation_goals as $cessation_goal)
                                                                            <div class="input-container input-container-{{ $cessation_goal->id }} mb-3">
                                                                                <div class="row">
                                                                                    <div class="col-xxl-6 col-md-6">
                                                                                        <div class="form-floating">
                                                                                            <input name="cessation_goals[{{ $cessation_goal->id }}]" value="{{ $cessation_goal->name }}" type="text" class="form-control" id="namefloatingInput" placeholder="cessation goals">
                                                                                            <label for="namefloatingInput">أهداف الوقف <span class="text-danger">*</span></label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-xxl-2 col-md-2">
                                                                                        <label for="" class="mb-2"></label>
                                                                                        <span class="remove-btn badge bg-danger rounded-pill mt-4" parent-class="input-container-{{ $cessation_goal->id }}"><i class="bx bx-trash"></i></span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @endisset
                                                                </div>
                                                                
                        
                                                                <div class="col-12">
                                                                    <button class="btn" style="background-color: #84BD5E; color: white;" type="submit">Submit form</button>
                                                                    {{-- <button class="btn btn-success" type="reset">Reset Button</button> --}}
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
                        </div>
                        <div class="card-body">
                            <div id="scroll-horizontal_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <div id="scroll-horizontal_filter" class="dataTables_filter">
                                            <label>
                                                <input type="search" class="form-control form-control-md data_search" placeholder="Search" aria-controls="scroll-horizontal" />
                                            </label>
                                            <label>
                                                <div class="custom-select-sort">
                                                    <select id="sortSelect" onchange="sortData()">
                                                        <option value="newest" {{ isset($_GET['sort']) && $_GET['sort'] == 'newest' ? 'selected' : '' }}>الترتيب : الأحدث</option>
                                                        <option value="oldest" {{ isset($_GET['sort']) && $_GET['sort'] == 'oldest' ? 'selected' : '' }}>الترتيب : الأقدم</option>
                                                    </select>
                                                </div>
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
                                                            <th class="text-center">الاسم</th>
                                                            <th class="text-center">المبلغ</th>
                                                            <th class="text-center">نوع العمليه</th>
                                                            <th class="text-center">ملاحظات</th>
                                                            <th class="text-center">تاريخ</th>
                                                            <th class="text-center">التفعيل</th>
                                                            <th class="text-center">الاجراءات</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="tableShowData">
                                                        @isset($financial_statements)
                                                            @foreach($financial_statements as $record)
                                                                <!-- $cessation -->
                                                                <tr class="text-center">
                                                                    <td class="text-center">{{$record->id}}</td>
                                                                    <td class="text-center">{{$record->user_name}}</td>
                                                                    <td class="text-center">{{$record->amount}}</td>
                                                                    <td class="text-center">{{$record->operation_type == 1 ? 'وارد' : 'صادر'}}</td>
                                                                    <td class="text-center">{{$record->notes}}</td>
                                                                    <td class="text-center">{{$record->created_at}}</td>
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
                                                                                    <a href="{{route('admin/cessation/edit', $record->id)}}" class="dropdown-item edit-item-btn">
                                                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> edit
                                                                                    </a>
                                                                                </li>
                                                                                <li>
                                                                                    <button class="dropdown-item edit-item-btn openActivationFrom" data-bs-toggle="modal" data-bs-target="#myModalActivation" data-id="{{$record->id}}">
                                                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> activation
                                                                                    </button>
                                                                                </li>
                                                                                <li>
                                                                                    <button class="dropdown-item remove-item-btn openDeleteFrom" data-bs-toggle="modal" data-bs-target="#myModalDelete" data-id="{{$record->id}}">
                                                                                        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                                                    </button>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endisset
                                                    </tbody>
                                                </table>

                                                {{-- <div style="margin-top: 20px; font-weight: 600; font-size: 16px;">
                                                    Showing 1 to <span id="showItems"></span> of <span>{{App\Models\FinancialStatement::unArchive()->count()}}</span> entries
                                                </div> --}}
                                                <div class="ltn__pagination-area text-center mt-5">
                                                
                                                    {{-- <div class="ltn__pagination text-center">
                                                        <div id="load_more">
                                                            <button type="button" name="load_more_button" style="width: 350px;" class="btn btn-info form-control px-5" data-id="'.$last_id.'" id="load_more_button">عرض المزيد</button>
                                                        </div>
                                                    </div> --}}
                                
                                                    {{-- pagination are --}}
                                                    <div class="d-flex justify-content-center mt-2">
                                                        <div class="d-flex justify-content-center mt-2">
                                                            <nav aria-label="Page navigation">
                                                                <ul class="pagination flex-wrap justify-content-center" style="align-items: center;">
                                                                    <!-- Previous Button -->
                                                                    @if (!$financial_statements->onFirstPage())
                                                                        <li class="page-item mt-1">
                                                                            <a class="page-link" href="{{ $financial_statements->previousPageUrl() }}&sort={{ request()->get('sort') }}" aria-label="Previous">
                                                                                <span aria-hidden="true">&laquo;</span>
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                    
                                                                    <!-- Pagination Numbers -->
                                                                    @for ($i = 1; $i <= $financial_statements->lastPage(); $i++)
                                                                        <li class="page-item mt-1 {{ $i == $financial_statements->currentPage() ? 'active' : '' }}">
                                                                            <a class="page-link" href="{{ $financial_statements->url($i) }}&sort={{ request()->get('sort') }}"
                                                                            @if ($i == $financial_statements->currentPage()) style="font-weight:bold;" @endif>
                                                                                {{ $i }}
                                                                            </a>
                                                                        </li>
                                                                    @endfor
                                                    
                                                                    <!-- Next Button -->
                                                                    @if ($financial_statements->hasMorePages())
                                                                        <li class="page-item mt-1">
                                                                            <a class="page-link" href="{{ $financial_statements->nextPageUrl() }}&sort={{ request()->get('sort') }}" aria-label="Next">
                                                                                <span aria-hidden="true">&raquo;</span>
                                                                            </a>
                                                                        </li>
                                                                    @endif
                                                                </ul>
                                                            </nav>
                                                        </div>
                                                    </div>

                                                </div>
                                                
                                                <div class="modal fade" id="myModalDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabell" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title f-w-600" id="exampleModalLabell"></h5>
                                                            </div>
                                                            <div class="modal-body text-center p-5">
                                                                <form role="form" action="{{url(route('admin/cessation/delete'))}}" method="get">
                                                                                                
                                                                    {{ csrf_field() }}
                                                                    <lord-icon src="https://cdn.lordicon.com/tdrtiskw.json"  trigger="loop" colors="primary:#f7b84b,secondary:#405189" style="width:130px;height:130px"></lord-icon>
                                                                    <div class="mt-4 pt-4">
                                                                        <h4>! Delete Confirmation</h4>
                                                                        <p class="text-muted">Are You Sure To Update This Record.</p>
                                                                        <input id="delete_record_id" name="record_id" type="hidden">
                                                                        <button type="submit" class="btn btn-warning">
                                                                            Continue
                                                                        </button>
                                                                    </div>
                                                                                                
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal fade" id="myModalActivation" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title f-w-600" id="exampleModalLabel"></h5>
                                                            </div>
                                                            <div class="modal-body text-center p-5">
                                                                <form role="form" action="{{url(route('admin/cessation/activate'))}}" method="get">
                                                                                                
                                                                    {{ csrf_field() }}
                                                                    <lord-icon src="https://cdn.lordicon.com/tdrtiskw.json"  trigger="loop" colors="primary:#f7b84b,secondary:#405189" style="width:130px;height:130px"></lord-icon>
                                                                    <div class="mt-4 pt-4">
                                                                        <h4>! Activation Confirmation</h4>
                                                                        <p class="text-muted">Are You Sure To Update This Record.</p>
                                                                        <input id="activation_record_id" name="record_id" type="hidden">
                                                                        <button type="submit" class="btn btn-warning">
                                                                            Continue
                                                                        </button>
                                                                    </div>
                                                                                                
                                                                </form>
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
            $('.sidebarcessation').addClass('active').css({
                'border-right': '6px solid white',
                'border-radius': '5px',
            });
            var target = $('.sidebarcessation').attr('href');
            $(target).addClass('show');
            $('#sidebarcessation').children('.flex-column').css({
                'border-right': '2px solid white',
                'padding-right': '8px',
                'margin-right': '25px'
            }).children('.cessation-list').css({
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
        $(document).on('click', '.openDeleteFrom', function() {
            var id = $(this).attr('data-id');
            $('#delete_record_id').val(id);
        });
        $(document).on('click', '.openActivationFrom', function() {
            var id = $(this).attr('data-id');
            $('#activation_record_id').val(id);
        });
    
        let inputCountCessationGoals = 1000000;
        $('#add-input-cessation-goals').click(function () {

            inputCountCessationGoals++;
            $('#cessation-goals-area').append(`
                <div class="input-container input-container-${inputCount} mb-3">
                    <div class="row">
                        <div class="col-xxl-6 col-md-6">
                            <div class="form-floating">
                                <input name="cessation_goals[]" type="text" class="form-control" id="namefloatingInput" placeholder="cessation goals">
                                <label for="namefloatingInput">أهداف الوقف <span class="text-danger">*</span></label>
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
        
        function sortData() {
            var selectedOption = document.getElementById('sortSelect').value;
            var currentUrl = window.location.href;
            if (currentUrl.includes('sort=')) {
                currentUrl = currentUrl.replace(/sort=[^&]+/, 'sort=' + selectedOption);
            } else {
                if (currentUrl.includes('?')) { currentUrl += '&sort=' + selectedOption; } 
                else { currentUrl += '?sort=' + selectedOption; }
            }
            window.location.href = currentUrl;
        }
    </script>
    <script>
        var q = '';
        var offset = length = limit = `{{ PAGINATION_COUNT }}`;
        var _token = $('input[name="_token"]').val();
        let showItems = document.getElementById("showItems");
        var tableShowData = document.getElementById("tableShowData");
        // showItems.innerHTML = limit;

        $(document).on('click', '#load_more_button', function() {
            var urlPath = `{{ route("admin/cessation/pagination")}}/${offset}/${limit}`;
            event.preventDefault();
            $('#load_more_button').html('<b>Loading... </b>');
            search_in_data(q, urlPath, 1);
        });

        $(document).on('keyup', '.data_search', function() {
            q = $(this).val();
            if (q.trim() === "") {
                window.location.href = `{{route('admin/cessation/index')}}/0/{{PAGINATION_COUNT}}`;
            }
            var urlPath = "{{ route('admin/financialStatements/search') }}";
            event.preventDefault();
            search_in_data(q, urlPath, 2);
        });

        // $(document).on('change', '.data_search', function() {
        //     q = $(this).val();
        //     var record = $(this).attr('name');
        //     var urlPath = "{{ route('admin/cessation/search/byColumn') }}";
        //     event.preventDefault();
        //     search_in_data(q, urlPath, 2, record);
        // });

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
                            length = data.length;
                            showItems.innerHTML = Number(length);
                            tableShowData.style.display = 'none';
                        }
                        $('#load_more_button').remove();
                        let btnNoData = `<button type="button" name="load_more_button" style="width: 350px;" class="btn btn-primary form-control px-5" id="load_more_button_remove">No Data</button>`;
                        document.getElementById("load_more").innerHTML = btnNoData;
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
                edit_route =  "{{ route('admin/cessation/edit') }}" + '/' + data[i].id;
                records += `
                    <tr class="text-center">
                        <td class="text-center">${data[i].id}</td>
                        <td class="text-center">${data[i].user_name}</td>
                        <td class="text-center">${data[i].amount}</td>
                        <td class="text-center">${data[i].transaction_type?.name}</td>
                        <td class="text-center">${data[i].notes}</td>
                        <td class="text-center">${data[i].created_at}</td>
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
                                    <li>
                                        <button class="dropdown-item edit-item-btn openActivationFrom" data-bs-toggle="modal" data-bs-target="#myModalActivation" data-id="${data[i].id}">
                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> activation
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item remove-item-btn openDeleteFrom" data-bs-toggle="modal" data-bs-target="#myModalDelete" data-id="${data[i].id}">
                                            <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                `
            }
            $('#load_more_button').remove();
            $('#load_more_button_remove').remove();
            if (action_type == 1) {
                tableShowData.innerHTML += records;
                offset += data.length;
                length += data.length;
                showItems.innerHTML = Number(length);
                let btnData = `<button type="button" name="load_more_button" style="width: 350px;" class="btn btn-info form-control px-5"id="load_more_button">Load More</button>`;
                document.getElementById("load_more").innerHTML = btnData;
            }else if (action_type == 2) {
                tableShowData.style.display = null;
                tableShowData.innerHTML = records;
                length = data.length;
                showItems.innerHTML = Number(length);
                if (data[0].searchButton == 1) {
                    let btnData = `<button type="button" name="load_more_button" style="width: 350px;" class="btn btn-info form-control px-5"id="load_more_button">Load More</button>`;
                    document.getElementById("load_more").innerHTML = btnData;
                }
            }
        }
    </script>
@endsection
