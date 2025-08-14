<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SNP ASSAM Dashboard</title>
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <link rel="stylesheet" href="{{ url('css/dashboard.css') }}">
    <script src='https://api.mapbox.com/mapbox-gl-js/v2.9.1/mapbox-gl.js'></script>
    <link href='https://api.mapbox.com/mapbox-gl-js/v2.9.1/mapbox-gl.css' rel='stylesheet' />
    <script src='https://npmcdn.com/@turf/turf/turf.min.js'></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">



</head>

<body>
    <div class="container-fluid p-0">
        <div class="d-flex">
            <!-- Sidebar -->
            @include('sidebar')

            <!-- Main Content -->
            <div class="main-content">
                @include('header')


                <div class="dashboard-content">
                    <div class="dashborad justify-content-between px-3 py-3 d-flex ">
                        <h1 class="dashboard-title text-white">Dashboard</h1>
                        <p class="subtitle text-white">User login as a {{ Auth::user()->getRoleNames()->first() }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-3 col-12">
                            <div class="stat-item stat-item-1">

                                <h3 class="total-dpo">Total DPO</h3>
                                <p class="no-stat mt-5">{{ $district_count }}</p>
                                <img class="stat-icon" src="{{ url('imgs/Icon (1).png') }}" alt="Icon">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="stat-item stat-item-2">

                                <h3 class="total-dpo">Total Projects</h3>
                                <p class="no-stat mt-5">{{ $block_count }}</p>
                                <img class="stat-icon" src="{{ url('imgs/Icon (2).png') }}" alt="Icon">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="stat-item stat-item-3">

                                <h3 class="total-dpo">Total Supervisor</h3>
                                <p class="no-stat mt-5">
                                <p>{{ $supervisor_count }}</p>
                                </p>
                                <img class="stat-icon" src="{{ url('imgs/Icon (3).png') }}" alt="Icon">
                            </div>
                        </div>
                        <div class="col-md-3 col-12">
                            <div class="stat-item stat-item-4">

                                <h3 class="total-dpo">Total Angianwadis</h3>
                                <p class="no-stat mt-5">{{ $awc_count }}</p>
                                <img class="stat-icon" src="{{ url('imgs/Icon (4).png') }}" alt="Icon">
                            </div>
                        </div>
                    </div>

                    <div class="stat-section" style="display: none">

                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="d-flex justify-content-between">
                                    <div class="para">
                                        <h3 class="total-dpo">Total Pregnant + Lactating Women</h3>
                                        <p class="no-stat mt-4">836,922</p>
                                    </div>

                                    <img class="img-stats" src={{ url('imgs/pragnent-women.png') }} />
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="d-flex justify-content-between">
                                    <div class="para">
                                        <h3 class="total-dpo">Total Children (6M-3 Yrs)</h3>
                                        <p class="no-stat mt-4">2507134</p>
                                    </div>

                                    <img class="img-stats" src={{ url('imgs/total-children.png') }} />
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="d-flex justify-content-between">
                                    <div class="para">
                                        <h3 class="total-dpo">Total SUW Children (6M-3 Yrs)</h3>
                                        <p class="no-stat mt-4">33597</p>
                                    </div>

                                    <img class="img-stats" src={{ url('imgs/total-suw.png') }} />
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="d-flex justify-content-between">
                                    <div class="para">
                                        <h3 class="total-dpo">Total SUW Children (3-6 Yrs)</h3>
                                        <p class="no-stat mt-4">26620 </p>
                                    </div>

                                    <img class="img-stats" src={{ url('imgs/total-suw(3-6yr).png') }} />
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="d-flex justify-content-between">
                                    <div class="para">
                                        <h3 class="total-dpo">Total Adolescent Girls (11-14 Yrs)</h3>
                                        <p class="no-stat mt-4">115106</p>
                                    </div>

                                    <img class="img-stats" src={{ url('imgs/total-adolescent.png') }} />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="map" class="mt-4" style="width: 100%; height: 500px;"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>

    <script>
        mapboxgl.accessToken =
            'pk.eyJ1IjoiYW51anBpeGVscyIsImEiOiJjbWN5cXhlaHgwOTFvMmtxbnM1bW5zYjBhIn0.uNWPKaxtWFqBtnX_woeBTQ'; // IMPORTANT: Replace with your Mapbox access token

        const map = new mapboxgl.Map({
            container: 'map',
            style: 'mapbox://styles/mapbox/light-v10', // Using a light base map style
            center: [92.9376, 26.2006],
            zoom: 6.8,
            minZoom: 6
        });

        // Sample data for Assam districts (based on 2011 Census)
        const districtData = {
            "BAKSA": {
                "population": 950075,
                "literacy": 69.25
            },
            "BARPETA": {
                "population": 1693622,
                "literacy": 63.81
            },
            "BONGAIGAON": {
                "population": 738804,
                "literacy": 69.74
            },
            "CACHAR": {
                "population": 1736617,
                "literacy": 79.34
            },
            "CHIRANG": {
                "population": 482162,
                "literacy": 63.55
            },
            "DARRANG": {
                "population": 928500,
                "literacy": 63.08
            },
            "DHEMAJI": {
                "population": 686133,
                "literacy": 67.81
            },
            "DHUBRI": {
                "population": 1949258,
                "literacy": 58.34
            },
            "DIBRUGARH": {
                "population": 1326335,
                "literacy": 76.05
            },
            "DIMA HASAO": {
                "population": 214102,
                "literacy": 77.54
            },
            "GOALPARA": {
                "population": 1008183,
                "literacy": 67.37
            },
            "GOLAGHAT": {
                "population": 1066888,
                "literacy": 77.43
            },
            "HAILAKANDI": {
                "population": 659296,
                "literacy": 74.33
            },
            "JORHAT": {
                "population": 1092256,
                "literacy": 82.15
            },
            "KAMRUP": {
                "population": 1517542,
                "literacy": 75.55
            },
            "KAMRUP METROPOLITAN": {
                "population": 1253938,
                "literacy": 88.71
            },
            "KARBI ANGLONG": {
                "population": 956313,
                "literacy": 69.25
            },
            "KARIMGANJ": {
                "population": 1228686,
                "literacy": 78.22
            },
            "KOKRAJHAR": {
                "population": 887142,
                "literacy": 65.22
            },
            "LAKHIMPUR": {
                "population": 1042137,
                "literacy": 77.20
            },
            "MORIGAON": {
                "population": 957423,
                "literacy": 68.03
            },
            "NAGAON": {
                "population": 2823768,
                "literacy": 72.37
            },
            "NALBARI": {
                "population": 771639,
                "literacy": 78.57
            },
            "SIVASAGAR": {
                "population": 1151050,
                "literacy": 80.41
            },
            "SONITPUR": {
                "population": 1924110,
                "literacy": 67.34
            },
            "TINSUKIA": {
                "population": 1327929,
                "literacy": 69.66
            },
            "UDALGURI": {
                "population": 831668,
                "literacy": 65.41
            }
        };

        map.on('load', async () => {
            const assamGeoJSONUrl =
                'https://raw.githubusercontent.com/udit-001/india-maps-data/main/geojson/states/assam.geojson';
            const response = await fetch(assamGeoJSONUrl);
            const assamDistricts = await response.json();

            // Hide all non-Assam labels
            const layers = map.getStyle().layers;
            for (const layer of layers) {
                if (layer.type === 'symbol' && layer.id !== 'assam-district-labels') {
                    map.setLayoutProperty(layer.id, 'visibility', 'none');
                }
            }

            map.addSource('assam-districts', {
                'type': 'geojson',
                'data': assamDistricts
            });

            map.addLayer({
                'id': 'assam-districts-fill',
                'type': 'fill',
                'source': 'assam-districts',
                'paint': {
                    'fill-color': [
                        'match',
                        ['get', 'district'],
                        'Baksa', '#8B0000', // Dark Red
                        'Barpeta', '#006400', // Dark Green
                        'Bongaigaon', '#483D8B', // Dark Slate Blue
                        'Cachar', '#008B8B', // Dark Cyan
                        'Chirang', '#8B4513', // Saddle Brown
                        'Darrang', '#2F4F4F', // Dark Slate Gray
                        'Dhemaji', '#556B2F', // Dark Olive Green
                        'Dhubri', '#4B0082', // Indigo
                        'Dibrugarh', '#800000', // Maroon
                        'Dima Hasao', '#000080', // Navy
                        'Goalpara', '#2E8B57', // Sea Green
                        'Golaghat', '#808000', // Olive
                        'Hailakandi', '#4682B4', // Steel Blue
                        'Jorhat', '#6A5ACD', // Slate Blue
                        'Kamrup', '#A0522D', // Sienna
                        'Kamrup Metropolitan', '#C71585', // Medium Violet Red
                        'Karbi Anglong', '#B22222', // Firebrick
                        'Karimganj', '#CD5C5C', // Indian Red
                        'Kokrajhar', '#3CB371', // Medium Sea Green
                        'Lakhimpur', '#BA55D3', // Medium Orchid
                        'Morigaon', '#663399', // Rebecca Purple
                        'Nagaon', '#7B68EE', // Medium Slate Blue
                        'Nalbari', '#191970', // Midnight Blue
                        'Sivasagar', '#CD853F', // Peru
                        'Sonitpur', '#DC143C', // Crimson
                        'Tinsukia', '#708090', // Slate Gray
                        'Udalguri', '#D2691E', // Chocolate
                        '#36454F' // Default color for any unmatched district (Charcoal)
                    ],
                    'fill-opacity': 0.9
                }
            });

            map.addLayer({
                'id': 'assam-districts-outline',
                'type': 'line',
                'source': 'assam-districts',
                'paint': {
                    'line-color': '#FFFFFF', // White outline for better contrast
                    'line-width': 1
                }
            });

            // Enhanced district labels
            map.addLayer({
                'id': 'assam-district-labels',
                'type': 'symbol',
                'source': 'assam-districts',
                'layout': {
                    'text-field': ['get', 'district'],
                    'text-variable-anchor': ['top', 'bottom', 'left', 'right'],
                    'text-radial-offset': 0.5,
                    'text-justify': 'auto',
                    'text-size': 12,
                },
                'paint': {
                    'text-color': '#FFFFFF', // White text color
                    'text-halo-color': '#fff', // Black halo for contrast
                    'text-halo-width': .4,
                    'text-halo-blur': 0
                }
            });

            const popup = new mapboxgl.Popup({
                closeButton: false,
                closeOnClick: false
            });

            map.on('mousemove', 'assam-districts-fill', (e) => {
                map.getCanvas().style.cursor = 'pointer';
                const feature = e.features[0];
                const districtName = feature.properties.district;
                const data = districtData[districtName.toUpperCase()];
                let popupContent = `<strong>${districtName}</strong>`;
                if (data) {
                    popupContent +=
                        `<br>Population: ${data.population.toLocaleString()}<br>Literacy: ${data.literacy}%`;
                } else {
                    popupContent += `<br>Data not available`;
                }
                popup.setLngLat(e.lngLat).setHTML(popupContent).addTo(map);
            });

            map.on('mouseleave', 'assam-districts-fill', () => {
                map.getCanvas().style.cursor = '';
                popup.remove();
            });

            const world = {
                "type": "FeatureCollection",
                "features": [{
                    "type": "Feature",
                    "properties": {},
                    "geometry": {
                        "type": "Polygon",
                        "coordinates": [
                            [
                                [-180, -90],
                                [-180, 90],
                                [180, 90],
                                [180, -90],
                                [-180, -90]
                            ]
                        ]
                    }
                }]
            };

            const assamInverted = turf.difference(world.features[0], assamDistricts.features.reduce((acc,
                feature) => turf.union(acc, feature), assamDistricts.features[0]));

            map.addSource('inverted-assam', {
                'type': 'geojson',
                'data': assamInverted
            });

            map.addLayer({
                'id': 'inverted-assam-layer',
                'type': 'fill',
                'source': 'inverted-assam',
                'layout': {},
                'paint': {
                    'fill-color': 'rgba(255, 255, 255, 0.95)',
                    'fill-opacity': .98
                }
            }, 'assam-district-labels');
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

</html>
