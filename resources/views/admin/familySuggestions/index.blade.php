@extends('layouts.admin.home')

@section('title')
    <title>Family Suggestions</title>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Family Suggestions</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Body</th>
                                        <th>User</th>
                                        <th>Phone</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($familySuggestions as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->title }}</td>
                                            <td style="text-align: start;">{{ $item->body }}</td>
                                            <td>{{ $item->user?->name }}</td>
                                            <td>{{ $item->user?->mobile_code }} {{ $item->user?->mobile_number }}</td>
                                            <td>{{ $item->created_at }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">No suggestions yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-center mt-3">
                            {{ $familySuggestions->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    (function () {
        $('.nav-link.menu-link').removeClass('active');
        $('.menu-dropdown').removeClass('show');
        $('.sidebarfamilySuggestions').addClass('active').css({
            'border-right': '6px solid white',
            'border-radius': '5px',
        });
    })();
</script>
@endsection
