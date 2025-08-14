@extends('layouts.app')
@section('content')
    <div class="px-3">
        <div class="dashborad d-flex">
            <div class="  dashborad-title">
                <h1 class="dashboard-heading">Blocks List</h1>
                <p class="mb-0">User login as a Super Administrator</p>
            </div>
        </div>
    </div>

    <div class="container py-3 px-5" id="cont-table">
        <div class="d-flex justify-content-end gap-2 align-items-center mb-3">
            <!-- <button class="btn btn-success">
                                                                                                <i class="fas fa-plus"></i> Add
                                                                                            </button> -->
        </div>



        <div class="bg-white rounded shadow-sm p-3">
            <div class="table-responsive">
                <table id="example" class="display nowrap table table-bordered table-hover w-100">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>District Name</th>
                            <th>Block Code</th>
                            <th>Block Name</th>
                            @canany(['project_cdpo_update', 'project_cdpo_delete', 'project_cdpo_view'])
                                <th>Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>


                        @foreach ($blocks as $key => $blocks)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td> {{ $blocks->district ? $blocks->district->district_name : '' }}</td>
                                <td> {{ $blocks->block_code }}</td>
                                <td> {{ $blocks->block_name }}</td>
                                @canany(['project_cdpo_update', 'project_cdpo_delete', 'project_cdpo_view'])
                                    <td>
                                        @can('project_cdpo_view')
                                            <button class="btn btn-info btn-action"><i class="fas fa-eye"></i></button>
                                        @endcan
                                        @can('project_cdpo_update')
                                            <button class="btn btn-warning btn-action"><i class="fas fa-edit"></i></button>
                                        @endcan
                                        @can('project_cdpo_delete')
                                            <button class="btn btn-danger btn-action"><i class="fas fa-trash-alt"></i></button>
                                        @endcan
                                    </td>
                                @endcanany
                            </tr>
                        @endforeach
                        <!-- Add more rows here -->

                    </tbody>

                </table>

            </div>

        </div>

    </div>
@endsection
