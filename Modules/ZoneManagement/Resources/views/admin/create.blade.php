@extends('adminmodule::layouts.master')

@section('title',translate('zone_setup'))

@push('css_or_js')
    <link rel="stylesheet" href="{{asset('public/assets/admin-module/plugins/dataTables/jquery.dataTables.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('public/assets/admin-module/plugins/dataTables/select.dataTables.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('public/assets/admin-module/css/zone-module.css')}}"/>
@endpush

@section('content')
    <div class="main-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-wrap mb-3">
                        <h2 class="page-title">{{translate('zone_setup')}}</h2>
                    </div>

                    @can('zone_add')
                        <div class="card zone-setup-instructions mb-30">
                            <div class="card-body p-30">
                                <form id="zone-form" action="{{route('admin.zone.store')}}"
                                      enctype="multipart/form-data"
                                      method="POST">
                                    @csrf
                                    <div class="row justify-content-between">
                                        <div class="col-lg-5 col-xl-4 mb-5 mb-lg-0">
                                            <h4 class="mb-3 c1">{{translate('instructions')}}</h4>
                                            <div class="d-flex flex-column">
                                                <p>{{translate('create_zone_by_click_on_map_and_connect_the_dots_together')}}</p>

                                                <div class="media mb-2 gap-3 align-items-center">
                                                    <img
                                                        src="{{asset('public/assets/admin-module/img/icons/map-drag.png')}}"
                                                        alt="{{ translate('image') }}">
                                                    <div class="media-body ">
                                                        <p>{{translate('use_this_to_drag_map_to_find_proper_area')}}</p>
                                                    </div>
                                                </div>

                                                <div class="media gap-3 align-items-center">
                                                    <img
                                                        src="{{asset('public/assets/admin-module/img/icons/map-draw.png')}}"
                                                        alt="{{ translate('image') }}">
                                                    <div class="media-body ">
                                                        <p>{{translate('click_this_icon_to_start_pin_points_in_the_map_and_connect_them_to_draw_a_
                                                        zone_._Minimum_3_points_required')}}
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="map-img mt-4">
                                                    <img class="dark-support"
                                                         src="{{asset('public/assets/admin-module/img/instructions.gif')}}"
                                                         alt="{{ translate('image') }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-7">
                                            @php($language= Modules\BusinessSettingsModule\Entities\BusinessSettings::where('key_name','system_language')->first())
                                            @php($default_lang = str_replace('_', '-', app()->getLocale()))
                                            @if($language)
                                                <ul class="nav nav--tabs border-color-primary mb-4">
                                                    <li class="nav-item">
                                                        <a class="nav-link lang_link active"
                                                           href="#"
                                                           id="default-link">{{translate('default')}}</a>
                                                    </li>
                                                    @foreach ($language?->live_values as $lang)
                                                        <li class="nav-item">
                                                            <a class="nav-link lang_link"
                                                               href="#"
                                                               id="{{ $lang['code'] }}-link">{{ get_language_name($lang['code']) }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            @if($language)
                                                <div class="form-floating form-floating__icon mb-30 lang-form"
                                                     id="default-form">
                                                    <input type="text" name="name[]" class="form-control"
                                                           placeholder="{{translate('zone_name')}}" required>
                                                    <label>{{translate('zone_name')}} ({{ translate('default') }}
                                                        )</label>
                                                    <span class="material-icons">note_alt</span>
                                                </div>
                                                <input type="hidden" name="lang[]" value="default">
                                                @foreach ($language?->live_values as $lang)
                                                    <div
                                                        class="form-floating form-floating__icon mb-30 d-none lang-form"
                                                        id="{{$lang['code']}}-form">
                                                        <input type="text" name="name[]" class="form-control"
                                                               placeholder="{{translate('zone_name')}}">
                                                        <label>{{translate('zone_name')}}
                                                            ({{strtoupper($lang['code'])}})</label>
                                                        <span class="material-icons">note_alt</span>
                                                    </div>
                                                    <input type="hidden" name="lang[]" value="{{$lang['code']}}">
                                                @endforeach
                                            @else
                                                <div class="lang-form">
                                                    <div class="mb-30">
                                                        <div class="form-floating form-floating__icon">
                                                            <input type="text" class="form-control" name="name[]"
                                                                   placeholder="{{translate('zone_name')}} *"
                                                                   required value="{{old('name')}}">
                                                            <label>{{translate('zone_name')}} *</label>
                                                            <span class="material-icons">note_alt</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="lang[]" value="default">
                                            @endif

                                            <div class="form-group mb-3 coordinates">
                                                <label class="input-label"
                                                       for="exampleFormControlInput1">{{translate('coordinates')}}
                                                    <span
                                                        class="input-label-secondary">{{translate('draw_your_zone_on_the_map')}}</span>
                                                </label>
                                                <textarea type="text" rows="8" name="coordinates" id="coordinates"
                                                          class="form-control" readonly></textarea>
                                            </div>

                                            <div class="map-warper dark-support rounded overflow-hidden">
                                                <input id="pac-input" class="controls rounded search_area"
                                                       title="{{translate('search_your_location_here')}}" type="text"
                                                       placeholder="{{translate('search_here')}}"/>
                                                <button type="button" id="clear-map-search" class="controls" 
                                                        style="background: #fff; border: none; border-radius: 3px; box-shadow: 0 2px 6px rgba(0,0,0,.3); cursor: pointer; display: none; padding: 8px; margin-left: 10px; margin-top: 10px;">
                                                    <span class="material-icons" style="font-size: 18px; color: #666; vertical-align: middle;">close</span>
                                                </button>
                                                <button type="button" id="toggle-zones-btn" class="controls rounded" 
                                                        style="background-color: #fff; border: 2px solid #fff; border-radius: 3px; box-shadow: 0 2px 6px rgba(0,0,0,.3); cursor: pointer; margin-top: 8px; margin-left: 10px; padding: 8px 12px; font-size: 13px; font-weight: 500;"
                                                        title="{{translate('toggle_existing_zones_visibility')}}">
                                                    <span class="material-icons" style="vertical-align: middle; font-size: 16px;">visibility</span>
                                                    <span id="toggle-zones-text"> Hide Zones</span>
                                                </button>
                                                <div class="map_canvas" id="map-canvas"></div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex justify-content-end gap-20 mt-30">
                                                <button class="btn btn--secondary" type="reset"
                                                        id="reset_btn">{{translate('reset')}}</button>
                                                <button class="btn btn--primary"
                                                        type="submit">{{translate('submit')}}</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endcan

                    <div class="d-flex justify-content-end border-bottom mx-lg-4 mb-10">
                        <div class="d-flex gap-2 fw-medium">
                            <span class="opacity-75">{{translate('Total_Zones')}}:</span>
                            <span class="title-color">{{ $zones->total() }}</span>
                        </div>
                    </div>

                    <div class="card mb-30">
                        <div class="card-body">
                            <div class="data-table-top d-flex flex-wrap gap-10 justify-content-between">
                                <form action="{{url()->current()}}" class="search-form search-form_style-two"
                                      method="POST">
                                    @csrf
                                    <div class="input-group search-form__input_group">
                                            <span class="search-form__icon">
                                                <span class="material-icons">search</span>
                                            </span>
                                        <input type="search" class="theme-input-style search-form__input"
                                               value="{{$search}}" name="search" id="search-input"
                                               placeholder="{{translate('search_here')}}">
                                    </div>
                                    <button type="submit" class="btn btn--primary">{{translate('search')}}</button>
                                    @if($search)
                                        <a href="{{url()->current()}}" class="btn btn--secondary">{{translate('clear')}}</a>
                                    @endif
                                </form>

                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    @can('zone_export')
                                        <div class="dropdown">
                                            <button type="button"
                                                    class="btn btn--secondary text-capitalize dropdown-toggle"
                                                    data-bs-toggle="dropdown">
                                                <span
                                                    class="material-icons">file_download</span> {{translate('download')}}
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                                <li><a class="dropdown-item"
                                                       href="{{route('admin.zone.download')}}?search={{$search}}">{{translate('excel')}}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    @endcan
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="example" class="table align-middle">
                                    <thead>
                                    <tr>
                                        <th>{{translate('SL')}}</th>
                                        <th>{{translate('zone_name')}}</th>
                                        <th>{{translate('providers')}}</th>
                                        <th>{{translate('Category')}}</th>
                                        @can('zone_manage_status')
                                            <th>{{translate('status')}}</th>
                                        @endcan
                                        @canany(['zone_delete', 'zone_update'])
                                            <th>{{translate('action')}}</th>
                                        @endcan
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($zones as $key=>$zone)
                                        <tr>
                                            <td>{{$key+$zones->firstItem()}}</td>
                                            <td>{{$zone->name}}</td>
                                            <td>{{$zone->providers_count}}</td>
                                            <td>{{$zone->categories_count}}</td>
                                            @can('zone_manage_status')
                                                <td>
                                                    <label class="switcher" data-bs-toggle="modal"
                                                           data-bs-target="#deactivateAlertModal">
                                                        <input class="switcher_input route-alert"
                                                               data-route="{{route('admin.zone.status-update',[$zone->id])}}"
                                                               data-message="{{translate('want_to_update_status')}}"
                                                               type="checkbox" {{$zone->is_active?'checked':''}}>
                                                        <span class="switcher_control"></span>
                                                    </label>
                                                </td>
                                            @endcan
                                            @canany(['zone_delete', 'zone_update'])
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        @can('zone_update')
                                                            <a href="{{route('admin.zone.edit',[$zone->id])}}"
                                                               class="action-btn btn--light-primary demo_check">
                                                                <span class="material-icons">edit</span>
                                                            </a>
                                                        @endcan
                                                        @can('zone_delete')
                                                            <button type="button"
                                                                    data-id="delete-{{$zone->id}}"
                                                                    data-message="{{translate('want_to_delete_this_zone')}}?"
                                                                    class="action-btn btn--danger {{ env('APP_ENV') != 'demo' ? 'form-alert' : 'demo_check' }}"
                                                                    style="--size: 30px">
                                                                <span class="material-symbols-outlined">delete</span>
                                                            </button>
                                                            <form
                                                                action="{{route('admin.zone.delete',[$zone->id])}}"
                                                                method="post" id="delete-{{$zone->id}}"
                                                                class="hidden">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        @endcan
                                                    </div>
                                                </td>
                                            @endcan
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end">
                                {!! $zones->links() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{asset('public/assets/admin-module/plugins/dataTables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('public/assets/admin-module/plugins/dataTables/dataTables.select.min.js')}}"></script>

    @php($api_key=(business_config('google_map', 'third_party'))->live_values)
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{$api_key['map_api_key_client']}}&libraries=drawing,places,geometry&v=3.45.8"></script>

    <script>
        "use strict";

        var map;
        var drawingManager;
        var lastpolygon = null;
        var polygons = [];
        var existingZonePolygons = []; // Store existing zone polygons
        var existingZonesVisible = true; // Track visibility state

        // Custom Overlay class for zone labels with background
        class ZoneLabel extends google.maps.OverlayView {
            constructor(position, text, isActive) {
                super();
                this.position = position;
                this.text = text;
                this.isActive = isActive;
                this.div = null;
            }

            onAdd() {
                const div = document.createElement('div');
                div.style.position = 'absolute';
                div.style.backgroundColor = 'white';
                div.style.border = '1px solid ' + (this.isActive ? '#EF4444' : '#FCA5A5');
                div.style.borderRadius = '4px';
                div.style.padding = '4px 8px';
                div.style.fontSize = '12px';
                div.style.fontWeight = '600';
                div.style.color = this.isActive ? '#EF4444' : '#FCA5A5';
                div.style.whiteSpace = 'nowrap';
                div.style.boxShadow = '0 2px 4px rgba(0,0,0,0.2)';
                div.style.cursor = 'default';
                div.style.userSelect = 'none';
                div.textContent = this.text;
                this.div = div;
                const panes = this.getPanes();
                panes.overlayLayer.appendChild(div);
            }

            draw() {
                const overlayProjection = this.getProjection();
                const position = overlayProjection.fromLatLngToDivPixel(this.position);
                const div = this.div;
                div.style.left = (position.x - div.offsetWidth / 2) + 'px';
                div.style.top = (position.y - div.offsetHeight / 2) + 'px';
            }

            onRemove() {
                if (this.div) {
                    this.div.parentNode.removeChild(this.div);
                    this.div = null;
                }
            }

            setMap(map) {
                super.setMap(map);
            }
        }

        function auto_grow() {
            let element = document.getElementById("coordinates");
            if (element) {
                element.style.height = "5px";
                element.style.height = (element.scrollHeight) + "px";
            }
        }

        // Ensure toastr appears above map overlays (especially fullscreen)
        (function ensureToastrZIndex(){
            var style = document.createElement('style');
            style.innerHTML = '.toast, .toast-top-right, .toast-top-left, .toast-bottom-right, .toast-bottom-left { z-index: 200000 !important; }';
            document.head.appendChild(style);
        })();

        function resetMap(controlDiv) {
            const controlUI = document.createElement("div");
            controlUI.style.backgroundColor = "#fff";
            controlUI.style.border = "2px solid #fff";
            controlUI.style.borderRadius = "3px";
            controlUI.style.boxShadow = "0 2px 6px rgba(0,0,0,.3)";
            controlUI.style.cursor = "pointer";
            controlUI.style.marginTop = "8px";
            controlUI.style.marginBottom = "22px";
            controlUI.style.textAlign = "center";
            controlUI.title = "Reset map";
            controlDiv.appendChild(controlUI);
            const controlText = document.createElement("div");
            controlText.style.color = "rgb(25,25,25)";
            controlText.style.fontFamily = "Roboto,Arial,sans-serif";
            controlText.style.fontSize = "10px";
            controlText.style.lineHeight = "16px";
            controlText.style.paddingLeft = "2px";
            controlText.style.paddingRight = "2px";
            controlText.innerHTML = "X";
            controlUI.appendChild(controlText);
            // Setup the click event listeners: simply set the map to Chicago.
            controlUI.addEventListener("click", () => {
                lastpolygon.setMap(null);
                $('#coordinates').val('');
            });
        }

        @php($location = session('location'))

        function initialize() {
            var myLatlng = {
                lat: parseFloat('{{$location['lat']}}'),
                lng: parseFloat('{{$location['lng']}}')
            };

            var myOptions = {
                zoom: 13,
                center: myLatlng,
                mapTypeId: google.maps.MapTypeId.ROADMAP,
            }
            map = new google.maps.Map(document.getElementById("map-canvas"), myOptions);
            drawingManager = new google.maps.drawing.DrawingManager({
                drawingMode: google.maps.drawing.OverlayType.POLYGON,
                drawingControl: true,
                drawingControlOptions: {
                    position: google.maps.ControlPosition.TOP_CENTER,
                    drawingModes: [google.maps.drawing.OverlayType.POLYGON]
                },
                polygonOptions: {
                    editable: true
                }
            });
            drawingManager.setMap(map);
            fetchActiveZones();
            setupToggleButton();

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const pos = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        };
                        map.setCenter(pos);
                    });
            }

            google.maps.event.addListener(drawingManager, "overlaycomplete", function (event) {
                if (lastpolygon) {
                    lastpolygon.setMap(null);
                }
                
                // ⭐ Check for overlap with existing zones
                var newPolygon = event.overlay;
                var hasOverlap = checkZoneOverlap(newPolygon);
                
                // Set global flag so form submit can be blocked
                window.zoneHasOverlap = !!hasOverlap;
                if (hasOverlap) {
                    toastr.warning('{{translate("Warning: The new zone overlaps with one or more existing zones. Please adjust the boundaries.")}}', '', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 5000,
                        positionClass: 'toast-top-right',
                        preventDuplicates: true,
                        tapToDismiss: true
                    });
                }
                
                $('#coordinates').val(event.overlay.getPath().getArray());
                lastpolygon = event.overlay;
                auto_grow();
            });

            const resetDiv = document.createElement("div");
            resetMap(resetDiv, lastpolygon);
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(resetDiv);

            const input = document.getElementById("pac-input");
            const searchBox = new google.maps.places.SearchBox(input);
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(input);
            
            const clearMapSearchBtn = document.getElementById("clear-map-search");
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(clearMapSearchBtn);
            
            const toggleZonesBtn = document.getElementById("toggle-zones-btn");
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(toggleZonesBtn);
            
            map.addListener("bounds_changed", () => {
                searchBox.setBounds(map.getBounds());
            });
            let markers = [];

            searchBox.addListener("places_changed", () => {
                const places = searchBox.getPlaces();

                if (places.length === 0) {
                    return;
                }
                markers.forEach((marker) => {
                    marker.setMap(null);
                });
                markers = [];
                const bounds = new google.maps.LatLngBounds();
                places.forEach((place) => {
                    if (!place.geometry || !place.geometry.location) {
                        console.log("Returned place contains no geometry");
                        return;
                    }
                    const icon = {
                        url: place.icon,
                        size: new google.maps.Size(71, 71),
                        origin: new google.maps.Point(0, 0),
                        anchor: new google.maps.Point(17, 34),
                        scaledSize: new google.maps.Size(25, 25),
                    };
                    // Create a marker for each place.
                    markers.push(
                        new google.maps.Marker({
                            map,
                            icon,
                            title: place.name,
                            position: place.geometry.location,
                        })
                    );

                    if (place.geometry.viewport) {
                        bounds.union(place.geometry.viewport);
                    } else {
                        bounds.extend(place.geometry.location);
                    }
                });
                map.fitBounds(bounds);
            });
        }

        function fetchActiveZones() {
            const url = "{{ route('admin.zone.get-active-zones', ['id' => 0]) }}";
            const token = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';
            fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({}),
            }).then(res => {
                if (!res.ok) throw new Error('Failed to fetch zones');
                return res.json();
            }).then(data => {
                if (!Array.isArray(data)) return;
                
                existingZonePolygons.forEach(item => {
                    if (item.polygon) item.polygon.setMap(null);
                    if (item.label) item.label.setMap(null);
                });
                existingZonePolygons = [];
                
                data.forEach((zone) => {
                    try {
                        const coords = zone.coordinates || [];
                        if (!coords.length) return;
                        const path = coords.map(p => ({ lat: parseFloat(p.lat), lng: parseFloat(p.lng) }));

                        const isActive = zone.is_active !== false;
                        const strokeColor = isActive ? '#EF4444' : '#FCA5A5';
                        const fillColor = isActive ? '#EF4444' : '#FCA5A5';

                        const poly = new google.maps.Polygon({
                            paths: path,
                            strokeColor: strokeColor,
                            strokeOpacity: 0.8,
                            strokeWeight: 2,
                            fillColor: fillColor,
                            fillOpacity: 0.15,
                            clickable: false,
                            editable: false,
                            zIndex: 1
                        });
                        poly.setMap(map);

                        const bounds = new google.maps.LatLngBounds();
                        path.forEach(p => bounds.extend(p));
                        const center = bounds.getCenter();
                        
                        const statusText = isActive ? ' ✓' : ' ✗';
                        const labelText = (zone.name || '') + statusText;
                        
                        // Create custom overlay label with white background
                        const label = new ZoneLabel(center, labelText, isActive);
                        label.setMap(map);
                        
                        existingZonePolygons.push({
                            polygon: poly,
                            label: label,
                            coordinates: path,
                            name: zone.name,
                            id: zone.id
                        });
                    } catch (e) {
                        console.error('Error rendering zone:', e);
                    }
                });
            }).catch((error) => {
                console.error('Failed to fetch zones:', error);
            });
        }

        function toggleExistingZones() {
            existingZonesVisible = !existingZonesVisible;
            const btn = document.getElementById('toggle-zones-btn');
            
            existingZonePolygons.forEach(item => {
                const mapToSet = existingZonesVisible ? map : null;
                if (item.polygon) item.polygon.setMap(mapToSet);
                if (item.label) item.label.setMap(mapToSet);
            });
            
            if (btn) {
                const icon = btn.querySelector('.material-icons');
                const textSpan = document.getElementById('toggle-zones-text');
                
                if (existingZonesVisible) {
                    if (icon) icon.textContent = 'visibility';
                    if (textSpan) textSpan.textContent = ' Hide Zones';
                } else {
                    if (icon) icon.textContent = 'visibility_off';
                    if (textSpan) textSpan.textContent = ' Show Zones';
                }
            }
        }

        function setupToggleButton() {
            const btn = document.getElementById('toggle-zones-btn');
            if (btn) {
                btn.addEventListener('click', toggleExistingZones);
            }
        }

        function checkZoneOverlap(newPolygon) {
            if (!google.maps.geometry || !google.maps.geometry.poly) return false;

            var newPath = newPolygon.getPath();
            var hasOverlap = false;

            existingZonePolygons.forEach(function(existingZone) {
                if (hasOverlap || !existingZone.polygon || !existingZone.coordinates) return;

                // Allow zones to touch/share boundaries, but prevent actual overlap
                // Check if any interior point (not vertices) of new polygon is inside existing zone
                // Use points slightly inside the polygon edges
                for (var i = 0; i < newPath.getLength(); i++) {
                    var p1 = newPath.getAt(i);
                    var p2 = newPath.getAt((i + 1) % newPath.getLength());
                    
                    // Get midpoint of the edge
                    var midLat = (p1.lat() + p2.lat()) / 2;
                    var midLng = (p1.lng() + p2.lng()) / 2;
                    var midPoint = new google.maps.LatLng(midLat, midLng);
                    
                    if (google.maps.geometry.poly.containsLocation(midPoint, existingZone.polygon)) {
                        hasOverlap = true;
                        return;
                    }
                }
                
                // Check if any interior point of existing zone is inside new polygon
                for (var j = 0; j < existingZone.coordinates.length; j++) {
                    var c1 = existingZone.coordinates[j];
                    var c2 = existingZone.coordinates[(j + 1) % existingZone.coordinates.length];
                    
                    // Get midpoint of the edge
                    var midLat = (c1.lat + c2.lat) / 2;
                    var midLng = (c1.lng + c2.lng) / 2;
                    var midPoint = new google.maps.LatLng(midLat, midLng);
                    
                    if (google.maps.geometry.poly.containsLocation(midPoint, newPolygon)) {
                        hasOverlap = true;
                        return;
                    }
                }
            });

            return hasOverlap;
        }

        google.maps.event.addDomListener(window, 'load', initialize);

        $('#reset_btn').click(function () {
            $('#name').val(null);

            if (lastpolygon) {
                lastpolygon.setMap(null);
            }
            $('#coordinates').val(null);
        });

        function performValidation(event) {
            if (!lastpolygon) {
                event.preventDefault();
                toastr.error('{{ translate("Please draw a zone before submitting") }}', '', { positionClass: 'toast-top-right' });
                return false;
            }

            if (window.zoneHasOverlap) {
                event.preventDefault();
                toastr.error('{{ translate("Cannot save: Zone overlaps with existing zone. Adjust boundaries.") }}', '', { positionClass: 'toast-top-right' });
                return false;
            }
            return true;
        }

        $('#zone-form').submit(function (event) {
            performValidation(event);
        });

        $('#pac-input').keydown(function (event) {
            if (event.keyCode === 13) {
                performValidation(event);
            }
        });

        // Show/hide clear button based on input value (guard for null elements)
        const mapSearchInput = document.getElementById('pac-input');
        const clearMapSearchBtn = document.getElementById('clear-map-search');

        if (mapSearchInput && clearMapSearchBtn) {
            mapSearchInput.addEventListener('input', function() {
                clearMapSearchBtn.style.display = this.value ? 'block' : 'none';
            });

            clearMapSearchBtn.addEventListener('click', function() {
                mapSearchInput.value = '';
                clearMapSearchBtn.style.display = 'none';
                mapSearchInput.focus();
            });
        }

        $(".lang_link").on('click', function (e) {
            e.preventDefault();
            $(".lang_link").removeClass('active');
            $(".lang-form").addClass('d-none');
            $(this).addClass('active');

            let form_id = this.id;
            let lang = form_id.substring(0, form_id.length - 5);
            $("#" + lang + "-form").removeClass('d-none');
        });
    </script>
@endpush
