<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNP ASSAM Dashboard</title>
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="{{ url('css/dashboard.css') }}">
    <script src="{{ url('js/index.js') }}"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.10.0/dist/css/bootstrap-datepicker.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- DataTables JS -->
    <script src="{{ url('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ url('js/toastr.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- DataTables Buttons -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <!-- JSZip (required for Excel export) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <link rel="stylesheet" href="{{ url('css/toastr.min.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-datepicker@1.10.0/dist/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




</head>

<body>
    <div class="container-fluid p-0">
        <div class="d-flex">
            <!-- Sidebar -->
            @include('sidebar')


            <!-- Main Content -->
            <div class="main-content">
                @include('header')

                @yield('content')
            </div>



        </div>
    </div>

    <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> -->

    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <!-- <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script> -->
    <script src="{{ url('js/toastr.min.js') }}"></script>
    <script src="{{ url('js/common.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>

    <script>
        $(document).ready(function() {
            $('#example').DataTable();
            $('#from_date, #to_date').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            });

            // Select2 init
            $('.select2').select2({
                // placeholder: "Select Districts",
                allowClear: true,
                width: '100%'
            });
        });
    </script>

    <script>
        function toggleDropdown(clicked) {
            const allDropdowns = document.querySelectorAll('.dropdown-custom');
            allDropdowns.forEach(drop => {
                if (drop.contains(clicked)) {
                    drop.classList.toggle('active');
                } else {
                    drop.classList.remove('active');
                }
            });
        }

        function locationmaster() {
            window.open("dashboard.html")
        }

        function locatigrok() {
            window.open("aganwadi-master.html")
        }

        function closebar() {

            document.getElementById("sidebar").style.display = "none";

        }

        function togglesidebar() {

            document.getElementById("sidebar").style.display = "block";

        }
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('toggleSidebar');

            // Check screen size and adjust sidebar accordingly
            function checkScreenSize() {
                if (window.innerWidth <= 768) {
                    sidebar.classList.add('collapsed');
                } else {
                    sidebar.classList.remove('collapsed');
                }
            }

            // Run on load
            checkScreenSize();

            // Run on resize
            window.addEventListener('resize', checkScreenSize);

            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');

                // Change icon between hamburger and close
                const icon = this.querySelector('i');
                if (sidebar.classList.contains('collapsed')) {
                    icon.classList.replace('fa-bars', 'fa-arrow-right');

                } else {
                    icon.classList.replace('fa-arrow-right', 'fa-bars');
                }
            });


            // Add active class to current menu item
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    menuItems.forEach(i => i.classList.remove('active'));
                    this.classList.add('active');

                    // On mobile, close sidebar after clicking a menu item
                    if (window.innerWidth <= 768) {
                        sidebar.classList.add('collapsed');
                        toggleBtn.querySelector('i').classList.replace('fa-bars', 'fa-arrow-right');
                    }
                });
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && !sidebar.contains(e.target) && e.target !== toggleBtn && !
                    toggleBtn.contains(e.target)) {
                    sidebar.classList.add('collapsed');
                    toggleBtn.querySelector('i').classList.replace('fa-arrow-right', 'fa-bars');
                }
            });
        });
    </script>
</body>

<script>
    $(document).ready(function() {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-center-center",
            "timeOut": "8000"
        };
    });
</script>
<script>
    $(document).ready(function() {
        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif


    });
</script>




</html>
