<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Demand Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Segoe UI", sans-serif;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-container img {
            max-height: 80px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .card-header {
            font-weight: 600;
            text-align: center;
            font-size: 1.1rem;
        }

        .table th {
            width: 40%;
            color: #495057;
            font-weight: 500;
        }

        .table td {
            color: #212529;
        }

        @media (max-width: 767px) {
            .row .col-md-6 {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container py-4">

        <!-- Top Centered Logo -->
        <div class="logo-container">
            <img src="https://snp-thr.eighteenpixels.in/storage/logos/CfkBxp0Fiz1EVMgPveEYFtHF5dX0kwvKDZQKj5uS.png"
                alt="Logo">
        </div>

        <!-- First Row -->
        <div class="row g-4 mb-4">
            <!-- Card 1 -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        Demand Info
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th>Demand ID</th>
                                <td>{{ 1000 + $demand->id }}</td>
                            </tr>
                            <tr>
                                <th>FCI</th>
                                <td>{{ @$demand->fci->name ?? 'NA' }}</td>
                            </tr>
                            <tr>
                                <th>From</th>
                                <td>{{ date('Y-m-d', strtotime($demand->from_date)) }}</td>
                            </tr>
                            <tr>
                                <th>To</th>
                                <td>{{ date('Y-m-d', strtotime($demand->to_date)) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        Batch Details
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th>Batch no</th>
                                <td>{{ @$demand->generateBatch->batch_no ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>No. of packets</th>
                                <td>{{ @$demand->generateBatch->no_of_pkt ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Manufacturing Date</th>
                                <td>{{ @$demand->generateBatch->manufctr_date ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Expiry Date</th>
                                <td>{{ @$demand->generateBatch->expiry_date ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Remark</th>
                                <td>{{ @$demand->generateBatch->remark ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Second Row -->
        <div class="row g-4">
            <!-- Card 3 -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-warning text-dark">
                        Supplier Details
                    </div>

                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th>Name</th>
                                <td>{{ @$demand->supplier->name ?? 'NA' }}</td>
                            </tr>
                            <tr>
                                <th>District</th>
                                <td>{{ @$demand->supplier->userDetail && @$demand->supplier->userDetail->district ? @$demand->supplier->userDetail->district->district_name : 'NA' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Block</th>
                                <td>{{ @$demand->supplier->userDetail && @$demand->supplier->userDetail->block ? @$demand->supplier->userDetail->block->block_name : 'NA' }}
                                </td>
                            </tr>

                        </table>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        Lab Status
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th>Lab Report</th>
                                <td><a href="{{ asset('storage/' . @$demand->demandLabReport->report) }}"
                                        target="_blank">
                                        View Lab report
                                    </a></td>
                            </tr>
                            <tr>
                                @php
                                    if (@$demand->demandLabReport->status == 'pass') {
                                        $status = 'success';
                                    } elseif (@$demand->demandLabReport->status == 'failed') {
                                        $status = 'danger';
                                    } else {
                                        $status = 'warning';
                                    }
                                @endphp
                                <th>Status</th>
                                <td><label
                                        class="badge bg-{{ $status }} mx-1">{{ ucfirst(@$demand->demandLabReport->status) ?? 'Not Uploaded' }}</label>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
