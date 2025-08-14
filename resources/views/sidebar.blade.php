     <!-- Sidebar -->
     <div class="sidebar collapsed" id="sidebar">
         <!-- Logo Section -->
         <!-- <img src="/storage/logos/geJv0768dFaVW6BwSMmNbqBfiuKPqMhhEjGmnXhl.png" width="120" alt="Hardcoded"> -->
         <div class="sidebar-img px-3 py-2 d-flex justify-content-between align-items-center">
             <a href="{{ route('dashboard') }}">

                 @if (!empty($site) && $site->sitelogo)
                     <img src="{{ asset('storage/' . $site->sitelogo) }}" alt="Site Logo" width="120" />
                 @else
                     <img class="snp-assam" src="{{ url('imgs/snp-assam.png') }}" alt="Default Logo">
                 @endif
             </a>
             <div class="d-md-none d-sm-block" onclick="closebar()">
                 <i class="fa fa-times"></i>
             </div>
         </div>

         <!-- Super Admin Info -->
         <div class="superadmin-div  d-flex justify-content-center align-items-center  text-center py-3">
             <img src="{{ url('imgs/avtar.png') }}" alt="Super Admin Avatar" class="mb-2">
             <div class="mb-2 ">
                 <h6 class="mb-0">{{ Auth::user()->getRoleNames()->first() ?? 'No Role Assigned' }}</h6>
                 <p class="mb-0">
                     @auth
                     <div class="user-email">
                         {{ Auth::user()->email }}
                     </div>
                 @endauth
                 </p>
             </div>


         </div>
         <div class="d-flex border-top gap-3 justify-content-center p-2  align-items-center ">
             <div class="d-flex gap-2 p-2 border-end align-items-center justify-content-center profile">
                 <i class="fa fa-user "></i>
                 <span class="">
                     <a href="{{ route('profile.edit') }}" style="text-decoration: none;color:white">
                         Profile
                     </a>
                 </span>
             </div>
             <div class="d-flex  p-2  border-end gap-2 align-items-center justify-content-center profile">
                 <i class="fa fa-bell" aria-hidden="true"></i>
                 <span>Notification</span>
             </div>
             <div class="d-flex  align-items-center justify-content-center ">
                 <a class="dropdown-item text-danger" href="{{ route('logout') }}"> <img class="profile"
                         src="{{ url('imgs/logout.svg') }}" alt="Logout Icon"></a>

             </div>
         </div>


         <!-- Sidebar Menu -->
         <div class="sidebar-menu d-flex flex-column gap-2">

             {{-- Dashboard --}}
             @can('dashboard_view')
                 <a href="{{ route('dashboard') }}" class="dropdown-toggle-custom d-flex align-items-center gap-2">
                     <i class="fas fa-tachometer-alt"></i>
                     <span class="menu-text" style="padding-left: 10px;">Dashboard</span>
                 </a>
             @endcan

             {{-- Official Location Master --}}
             @canany(['district_view', 'project_cdpo_view', 'supervisor_view', 'awc_workers_view', 'awc_view'])
                 <div class="dropdown-custom">
                     <div class="dropdown-toggle-custom d-flex align-items-center gap-2" onclick="toggleDropdown(this)">
                         <i class="fas fa-map-marker-alt"></i>
                         <span class="menu-text" id="grid-location">Official Location Master</span>
                         <i class="fas fa-chevron-down ms-auto"></i>
                     </div>
                     <div class="dropdown-content-custom">
                         @can('district_view')
                             <a href="{{ route('district.view') }}" class="dropdown-item-custom">District</a>
                         @endcan
                         @can('project_cdpo_view')
                             <a href="{{ route('block.index') }}" class="dropdown-item-custom">Project / CDPO</a>
                         @endcan
                         @can('supervisor_view')
                             <a href="{{ route('supervisor') }}" class="dropdown-item-custom">Supervisor</a>
                         @endcan
                         @can('awc_workers_view')
                             <a href="{{ route('aganwadi.view') }}" class="dropdown-item-custom">AWC Workers</a>
                         @endcan
                         @can('awc_view')
                             <a href="{{ route('awc.index') }}" class="dropdown-item-custom">AWC</a>
                         @endcan
                     </div>
                 </div>
             @endcanany

             {{-- <div class="dropdown-custom">
                 <div class="dropdown-toggle-custom d-flex align-items-center gap-2" onclick="toggleDropdown(this)">
                     <i class="fas fa-cubes"></i>
                     <span class="menu-text" id="grid-location">Other Master
                     </span>
                     <i class="fas fa-chevron-down ms-auto"></i>
                 </div>
                 <div class="dropdown-content-custom">
                     <a href="#" class="dropdown-item-custom">Designation Master</a>
                     <a href="#" class="dropdown-item-custom">Month Master</a>
                     <a href="#" class="dropdown-item-custom">Rejection Reason Master</a>
                 </div>
             </div> --}}

             {{-- Master and Setup --}}
             @canany(['beneficery_view', 'activity_view'])

                 <div class="dropdown-custom">
                     <div class="dropdown-toggle-custom d-flex align-items-center gap-2" onclick="toggleDropdown(this)">
                         <i class="fas fa-th"></i>
                         <span class="menu-text" id="grid-location">Master and Setup</span>
                         <i class="fas fa-chevron-down ms-auto"></i>
                     </div>
                     <div class="dropdown-content-custom">
                         @can('beneficery_view')
                             <a href="{{ route('beneficery.view') }}" class="dropdown-item-custom">Beneficery Master</a>
                         @endcan
                         @can('activity_view')
                             <a href="{{ route('activity.view') }}" class="dropdown-item-custom">Activity List</a>
                         @endcan
                     </div>
                 </div>
             @endcanany

             {{-- User Access Management --}}
             @canany(['roles_view', 'users_view'])
                 <div class="dropdown-custom">
                     <div class="dropdown-toggle-custom d-flex align-items-center gap-2" onclick="toggleDropdown(this)">
                         <i class="fas fa-users-cog"></i>
                         <span class="menu-text" id="grid-location">User Access Management</span>
                         <i class="fas fa-chevron-down ms-auto"></i>
                     </div>
                     <div class="dropdown-content-custom">
                         @can('roles_view')
                             <a href="{{ url('snp/roles') }}" class="dropdown-item-custom">Roles</a>
                         @endcan
                         @can('users_view')
                             <a href="{{ url('snp/users') }}" class="dropdown-item-custom">Users</a>
                         @endcan
                     </div>
                 </div>
             @endcanany

             {{-- Supplier Master --}}
             @can('supplier_view')
                 <a href="{{ route('supplier.index') }}" class="dropdown-toggle-custom d-flex align-items-center gap-2">
                     <i class="fas fa-user-shield"></i>
                     <span class="menu-text" style="padding-left: 10px;">Supplier Master</span>
                 </a>
             @endcan

             {{-- Request Demand --}}
             @can('demand_view')
                 <a href="{{ url('snp/demands') }}" class="dropdown-toggle-custom d-flex align-items-center gap-2">
                     <i class="fas fa-user-shield"></i>
                     <span class="menu-text" style="padding-left: 10px;">
                         @can('demand_create')
                             Request Demand
                         @else
                             Demand Details
                         @endcan
                     </span>
                 </a>
             @endcan

             {{-- Beneficiary Management --}}
             @canany(['beneficiary_count_view', 'beneficiary_category_view', 'demand_request_view'])
                 <div class="dropdown-custom">
                     <div class="dropdown-toggle-custom d-flex align-items-center gap-2" onclick="toggleDropdown(this)">
                         <i class="fas fa-users-cog"></i>
                         <span class="menu-text" id="grid-location">Beneficiary Management</span>
                         <i class="fas fa-chevron-down ms-auto"></i>
                     </div>
                     <div class="dropdown-content-custom">
                         @can('beneficiary_count_view')
                             <a href="#" class="dropdown-item-custom">Beneficiary Count Details (CDPO)</a>
                         @endcan
                         @can('beneficiary_category_view')
                             <a href="#" class="dropdown-item-custom">Beneficiary Category</a>
                         @endcan
                         @can('demand_request_view')
                             <a href="#" class="dropdown-item-custom">Demand Request (CDPO)</a>
                         @endcan
                     </div>
                 </div>
             @endcanany

             {{-- Settings --}}
             @can('settings_view')
                 <a href="{{ route('site.edit') }}" class="dropdown-toggle-custom d-flex align-items-center gap-2">
                     <i class="fas fa-cog"></i>
                     <span class="menu-text" style="padding-left: 10px;">Settings</span>
                 </a>
                 <!-- <div class="dropdown-custom">
                                             <div class="dropdown-toggle-custom d-flex align-items-center gap-2" onclick="toggleDropdown(this)">
                                                 <i class="fas fa-cog"></i>
                                                 <span class="menu-text" id="grid-location"><a href="{{ route('site.edit') }}" style="text-decoration: none;color:white">Settings</a></span>
                                                 <i class="fas fa-chevron-down ms-auto"></i>
                                             </div>

                                         </div> -->
             @endcan


             {{-- Reports --}}
             @can('reports_view')
                 <a href="#" class="menu-item d-flex align-items-center gap-2">
                     <i class="fas fa-file"></i>
                     <span class="menu-text">Reports</span>
                 </a>
             @endcan

         </div>

     </div>
