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
    .station-map {
        min-height: 360px;
        height: clamp(360px, 52vw, 500px);
        width: 100%;
    }
    .station-map-toolbar .list-group-item {
        white-space: normal;
        text-align: left;
    }
</style>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة المحطات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل المحطة </span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
                @include('partials.validation-summary')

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
                                 <form action="{{ route('station.update', $station->id) }}" method="POST" data-form-ux>
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        @include('stations.partials.map')
                                        <label for="latitude" class="form-label">خط العرض</label>
                                        <input type="text" class="form-control @error('latitude') is-invalid @enderror"
                                            id="latitude" name="latitude" value="{{ old('latitude', $station->latitude) }}" readonly>
                                        @error('latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="longitude" class="form-label">خط الطول</label>
                                        <input type="text" class="form-control @error('longitude') is-invalid @enderror"
                                            id="longitude" name="longitude" value="{{ old('longitude', $station->longitude) }}" readonly>
                                        @error('longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="name" class="form-label">اسم المحطة</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $station->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="exampleInputEmail1">اسم المسار</label>
                                        <select id="path_id" name="path_id" class="form-control" required>
                                            <option value="" disabled {{ old('path_id', $station->path_id) ? '' : 'selected' }}>اختر المسار</option>
                                            @foreach($paths as $path)
                                                <option value="{{ $path->id }}" 
                                                    {{ old('path_id', $station->path_id) == $path->id ? 'selected' : '' }}>
                                                    {{ $path->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('path_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="time_go" class="form-label">موعد رحلة الذهاب</label>
                                        <input type="time" class="form-control @error('time_go') is-invalid @enderror" id="time_go" name="time_go" value="{{ old('time_go', $station->time_go) }}">
                                        @error('time_go')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="time_back" class="form-label">موعد رحلة الإياب</label>
                                        <input type="time" class="form-control @error('time_back') is-invalid @enderror" id="time_back" name="time_back" value="{{ old('time_back', $station->time_back) }}">
                                        @error('time_back')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="status" class="form-label">الحالة</label>
                                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="" disabled {{ old('status', $station->status) === null ? 'selected' : '' }}>اختر الحالة</option>
                                            <option value="0" {{ old('status', $station->status) == 0 ? 'selected' : '' }}>لم يتم الوصول لها بعد</option>
                                            <option value="1" {{ old('status', $station->status) == 1 ? 'selected' : '' }}>تم الوصول إليها</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">تعديل المحطة</button>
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
