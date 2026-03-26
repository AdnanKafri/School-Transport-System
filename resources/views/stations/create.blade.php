@extends('layouts.master')
@section('map-head')

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

@endsection
@section('css')
<!-- Internal Select2 css -->
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<link rel="dns-prefetch" href="//fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
<style>
    #map {
        height: 500px;
        width: 100%;
    }
</style>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة المحطات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/إضافة محطة جديدة</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const map = L.map('map').setView([35.1318, 36.7578], 13);

                        // Add map tile layer
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap contributors'
                        }).addTo(map);

                        let marker; // For storing the current marker

                        // Handle map click event
                        map.on('click', (e) => {
                            const {lat, lng} = e.latlng;

                            // Remove existing marker
                            if (marker) marker.remove();

                            // Add new marker
                            marker = L.marker([lat, lng]).addTo(map);

                            // Update hidden inputs with latitude and longitude
                            document.getElementById('latitude').value = lat;
                            document.getElementById('longitude').value = lng;

                            // Optionally, show the coordinates in a readable format
                            document.getElementById('location').value = `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
                        });
                    });
                </script>


                <!-- validation  strat -->
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Display session errors -->
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>{{ session('error') }}</strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

				<!-- row -->
				<div class="row row-sm">
					<div class="col-lg-12">
						<div class="card">
							<div class="card-body">
								<div class="mb-4 main-content-label"></div>
                                    <form action="{{ route('station.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <div id="map" style="height: 400px;"></div>
                                            <label for="latitude" class="form-label">خط العرض</label>
                                            <input type="text" class="form-control @error('latitude') is-invalid @enderror"
                                                id="latitude" name="latitude" readonly>
                                            @error('latitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="longitude" class="form-label">خط الطول</label>
                                            <input type="text" class="form-control @error('longitude') is-invalid @enderror"
                                                id="longitude" name="longitude" readonly>
                                            @error('longitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="name" class="form-label">اسم المحطة</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                                name="name">
                                            @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1">اسم المسار</label>
                                            <select id="path_id" name="path_id" class="form-control" required>
                                                <option value="" disabled selected>اختر المسار</option>
                                                @foreach($paths as $path)
                                                    <option value="{{ $path->id }}">{{ $path->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('latitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-primary">إضافة المحطة</button>
                                            <a href="{{ route('station.index') }}" class="btn btn-secondary" style="margin-right: 10px;">العودة</a>
                                        </div>
                                    </form>
						        </div>
					        </div>
					    <!-- /Col -->
				        </div>
				    <!-- row closed -->
			        </div>
			    <!-- Container closed -->
		        </div>
		<!-- main-content closed -->
@endsection
@section('js')
<!--Internal  Chart.bundle js -->
<script src="{{URL::asset('assets/plugins/chart.js/Chart.bundle.min.js')}}"></script>
<!-- Internal Select2.min js -->
<script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
<script src="{{URL::asset('assets/js/select2.js')}}"></script>
@endsection