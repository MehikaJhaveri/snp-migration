<div class="header">

    <div class="d-flex justify-content-between align-items-center w-100">
        <!-- Left Side: Toggle + Title -->
        <div class="d-flex align-items-center">
            <button class="toggle-btn" id="toggleSidebar" onclick="togglesidebar()">
                <i class="fas fa-bars"></i>
            </button>
            @if (isset($site))
                <p class="food-supply mb-0">
                    {{ $site->header_name }}
                </p>
            @endif
        </div>


        <!-- Right Side: Language, Bell, Switch, Logout -->
        <div class="right-cont d-flex align-items-center gap-4">
            <!-- Notification Bell -->
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-bell fa-lg text-primary"></i>
            </div>

            <!-- Language Selector -->
            <div class="d-flex  align-items-center">
                <img src="https://flagcdn.com/24x18/in.png"
                    srcset="https://flagcdn.com/48x36/in.png 2x,
                                                                  https://flagcdn.com/72x54/in.png 3x"
                    width="24" height="18" alt="India" class="me-2"> <select>
                    <option>English</option>
                    <option>Hindi</option>
                    <option>Assamese</option>
                </select>
            </div>

            <!-- Switch To -->

            <!-- <div class="d-flex align-items-center">

                               <select>
                                    <option>Switch To</option>
                                    <option>Hindi</option>
                                    <option>French</option>
                                </select>
                            </div> -->
            <!-- Logout -->
            <!-- <a href="{{ route('logout') }}">
                                <div class="d-flex align-items-center gap-2">
                                    <span>Logout</span>
                                    <img src="{{ url('imgs/logout.svg') }}" alt="Logout Icon">
                                </div>
                             </a> -->
            <div class="logout-dropdown-wrapper position-relative" id="logout-wrapper" onclick="myfunc()">
                <!-- <a href="#" id="logout-link">
                                    <div class="d-flex align-items-center gap-2">

                                        <img class="img-user" src="{{ url('imgs/avtar.png') }}" alt="Logout Icon">
                                    </div>
                                </a> -->

                <!-- Dropdown menu -->
                <!-- <div id="logout-dropdown" class="dropdown-menu shadow-sm p-2 bg-white position-absolute"
                                    style="display: none; top: 100%; left: 0;">
                                    <a class="dropdown-item" href="#">Profile</a>
                                    <a class="dropdown-item" href="#">Settings</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}">Logout
                                    <img src="{{ url('imgs/logout.svg') }}" alt="Logout Icon">

                                    </a>
                                </div> -->
            </div>

        </div>
    </div>
</div>
<script>
    document.addEventListener('click', function(e) {
        // const wrapper = document.getElementById('logout-wrapper');
        // const dropdown = document.getElementById('logout-dropdown');

        // if (!wrapper.contains(e.target)) {
        //     dropdown.style.display = 'none';
        // } else {
        //     dropdown.style.display = 'block';
        // }
    });
</script>
