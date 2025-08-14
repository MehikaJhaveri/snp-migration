@extends('layouts.app')
@section('content')
<div class="px-3">
    <div class="dashborad d-flex">
        <div class="  dashborad-title">
            <h1 class="dashboard-heading">Villages List</h1>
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
                        <th>Block Name</th>
                        <th>Village Name</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>


                @foreach($villeges as $key => $villeges)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td> {{ $villeges->block->district ? $villeges->block->district->district_name : '' }}</td>
                        <td> {{ $villeges->block ? $villeges->block->block_name : '' }}</td>
                        <td> {{ $villeges->villege_name }}</td>
                        <td>
                            <!-- <button class="btn btn-info btn-action"><i class="fas fa-eye"></i></button> -->
                            <a href="#" class="btn btn-warning btn-action"><i
                                    class="fas fa-edit"></i></a>
                            <a href="#" class="btn btn-danger btn-action"><i
                                    class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                @endforeach    
                    <!-- Add more rows here -->

                </tbody>

            </table>

        </div>

    </div>

</div>


@endsection