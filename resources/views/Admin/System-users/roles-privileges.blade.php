@section('meta_title') Role Previlage | ERP | {{ config('constant.project.name')  }}@endsection
@extends('Admin.Layouts.layout')

@section('content')


<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            <div class="d-flex justify-content-between mb-3">
                <h4>Roles & Permissions</h4>

                @if(auth()->guard('admin')->user()->hasPermission('role.create'))
                    <a href="{{ url('admin/roles-privileges/add') }}" class="btn btn-success">
                        <i class="fa fa-plus"></i> Add Role
                    </a>
                @endif
            </div>

            <div class="card">
                <div class="card-body table-responsive">
                    <table id="casino_data_table" class="table table-bordered w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Role</th>
                                <th>Permissions</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(function () {

    let table = $('#casino_data_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ url('admin/roles-privileges/data-table') }}",
        columns: [
            { data: 'DT_RowIndex', orderable:false },
            { data: 'name' },
            { data: 'permissions', orderable:false },
            { data: 'action', orderable:false }
        ]
    });

    // $(document).on('click', '.delete-role', function () {
    //     let id = $(this).data('id');

    //     if (!confirm('Are you sure you want to delete this role?')) {
    //         return;
    //     }

    //     $.ajax({
    //         url: "{{ url('admin/roles-privileges/delete') }}/" + id,
    //         type: "DELETE",
    //         data: {
    //             _token: "{{ csrf_token() }}"
    //         },
    //         success: function (res) {
    //             alert(res.message);
    //             table.ajax.reload();
    //         }
    //     });
    // });


});
</script>
@endsection

