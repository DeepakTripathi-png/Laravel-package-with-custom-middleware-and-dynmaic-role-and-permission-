@extends('Admin.Layouts.layout')

@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">

            <h4 class="mb-3">
                {{ isset($role) ? 'Edit Role' : 'Add Role' }}
            </h4>

            <form method="POST" action="{{ route('roles-previllages.store') }}">
                @csrf

                @if(isset($role))
                    <input type="hidden" name="id" value="{{ $role->id }}">
                @endif

                <div class="mb-3 col-md-4">
                    <label>Role Name</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ $role->name ?? old('name') }}"
                           required>
                </div>

                <div class="row">
                    
                    @foreach($permissions as $group => $groupPermissions)
                        <div class="col-md-4 mb-3">
                            <div class="card mb-3">
                                <div class="card-header fw-bold">
                                    {{ $group }}
                                </div>
                                <div class="card-body">
                                    @foreach($groupPermissions as $permission)
                                        <div class="form-check">
                                            <input type="checkbox"
                                                   class="form-check-input"
                                                   name="permissions[]"
                                                   value="{{ $permission->id }}"
                                                   {{ isset($assignedPermissions) && in_array($permission->id, $assignedPermissions) ? 'checked' : '' }}>
                                            <label class="form-check-label">
                                                {{ $permission->key_name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button class="btn btn-success">
                    {{ isset($role) ? 'Update' : 'Create' }}
                </button>

                <a href="{{ url('admin/roles-privileges') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
