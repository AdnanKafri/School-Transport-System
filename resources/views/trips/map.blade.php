@extends('layouts.master')
@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<link rel="dns-prefetch" href="//fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
<style>
    .map-container {
        width: 100%;
        height: 85vh;
        margin-top: 20px;
        position: relative;
    }

    #map {
        width: 100%;
        height: 85%;
    }

    .controls {
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255, 255, 255, 0.9);
        padding: 10px 20px;
        border-radius: 10px;
        z-index: 999;
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .controls input[type="date"],
    .controls input[type="submit"] {
        padding: 6px 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .controls input[type="submit"] {
        background-color: #007bff;
        color: white;
        border: none;
    }
</style>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ عرض مسار الرحلة</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('map-head')

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

@endsection
@section('content')
<div class="map-container">
    <form class="controls" id="search-form" method="GET" action="{{ url('/trip-tracks/'.$trip) }}">
        <input type="date" id="trip-date" name="trip_date">
        <input type="submit" value="بحث">
    </form>
    <div id="map"></div>
</div>
@endsection

@section('js')
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script>
    const mapConfig = {
        elementId: 'map',
        center: [35.1318, 36.7578],
        zoom: 13,
        tileLayerUrl: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        tileLayerOptions: {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        },
        apiUrl: `/trip-tracks/{{$trip}}`
    };

    const map = L.map(mapConfig.elementId).setView(mapConfig.center, mapConfig.zoom);
    L.tileLayer(mapConfig.tileLayerUrl, mapConfig.tileLayerOptions).addTo(map);

    let polyline = null;
    let autoUpdateInterval = null;

    const fetchBusLocations = async (url) => {
        try {
            const response = await fetch(url);
            const data = await response.json();

            if (polyline) map.removeLayer(polyline);

            const coordinates = data.map(item => [parseFloat(item.latitude), parseFloat(item.longitude)]);

            if (coordinates.length > 1) {
                polyline = L.polyline(coordinates, { color: 'red', weight: 3 }).addTo(map);
                map.fitBounds(polyline.getBounds());
            }
        } catch (error) {
            console.error("Failed to fetch bus locations:", error);
        }
    };

    const startAutoUpdate = () => {
        if (!autoUpdateInterval) {
            autoUpdateInterval = setInterval(() => {
                fetchBusLocations(mapConfig.apiUrl);
            }, 30000);
        }
    };

    const stopAutoUpdate = () => {
        if (autoUpdateInterval) {
            clearInterval(autoUpdateInterval);
            autoUpdateInterval = null;
        }
    };

    document.getElementById('search-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const date = document.getElementById('trip-date').value;
        if (date) {
            stopAutoUpdate();
            fetchBusLocations(`${mapConfig.apiUrl}?trip_date=${date}`);
        } else {
            startAutoUpdate();
        }
    });

    startAutoUpdate();
    fetchBusLocations(mapConfig.apiUrl);
</script>
@endsection

@section('js')
<!-- Internal Data tables -->
<script src="{{URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/responsive.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/jquery.dataTables.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.buttons.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/vfs_fonts.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js')}}"></script>
<!--Internal  Datatable js -->
<script src="{{URL::asset('assets/js/table-data.js')}}"></script>
<script src="{{URL::asset('assets/js/modal.js')}}"></script>

@endsection