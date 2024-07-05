@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-center mb-4">
            <a href="#roles-section" class="btn btn-primary mx-1">Roles</a>
            <a href="#permissions-section" class="btn btn-info mx-1">Permissions</a>
            <a href="#users-section" class="btn btn-warning mx-1">Users</a>
        </div>
    </div>

    <!-- Roles Section -->
    <div id="roles-section" class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Roles</h4>
                @can('create role')
                <a href="{{ url('roles/create') }}" class="btn btn-primary">Add Role</a>
                @endcan
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td class="d-flex">
                                <a href="{{ url('roles/'.$role->id.'/give-permissions') }}" class="btn btn-warning btn-sm mx-1">Add/Edit Permissions</a>
                                @can('update role')
                                <a href="{{ url('roles/'.$role->id.'/edit') }}" class="btn btn-success btn-sm mx-1">Edit</a>
                                @endcan
                                @can('delete role')
                                <a href="{{ url('roles/'.$role->id.'/delete') }}" class="btn btn-danger btn-sm mx-1">Delete</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Permissions Section -->
    <div id="permissions-section" class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Permissions</h4>
                @can('create permission')
                <a href="{{ url('permissions/create') }}" class="btn btn-primary">Add Permission</a>
                @endcan
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permissions as $permission)
                        <tr>
                            <td>{{ $permission->id }}</td>
                            <td>{{ $permission->name }}</td>
                            <td class="d-flex">
                                @can('update permission')
                                <a href="{{ url('permissions/'.$permission->id.'/edit') }}" class="btn btn-success btn-sm mx-1">Edit</a>
                                @endcan
                                @can('delete permission')
                                <a href="{{ url('permissions/'.$permission->id.'/delete') }}" class="btn btn-danger btn-sm mx-1">Delete</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Users Section -->
    <div id="users-section" class="container mt-4 mb-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Users</h4>
                @can('create user')
                <a href="{{ url('users/create') }}" class="btn btn-primary">Add User</a>
                @endcan
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if (!empty($user->getRoleNames()))
                                    @foreach ($user->getRoleNames() as $rolename)
                                        <span class="badge bg-primary">{{ $rolename }}</span>
                                    @endforeach
                                @endif
                            </td>
                            <td class="d-flex">
                                @can('update user')
                                <a href="{{ url('users/'.$user->id.'/edit') }}" class="btn btn-success btn-sm mx-1">Edit</a>
                                @endcan
                                @can('delete user')
                                <a href="{{ url('users/'.$user->id.'/delete') }}" class="btn btn-danger btn-sm mx-1">Delete</a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
