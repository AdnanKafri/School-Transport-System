@extends('layouts.master')
@section('css')
<!-- Internal Select2 css -->
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل الرحلة </span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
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
								    <form action="{{ route('trip.update', $trip->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label for="name">اسم الرحلة</label>
                                            <select id="name" name="name" class="form-control" required>
                                                <option value="" disabled>اختر اسم الرحلة</option>
                                                <option value="delivery" {{ $trip->name === 'delivery' ? 'selected' : '' }}>توصيل</option>
                                                <option value="school" {{ $trip->name === 'school' ? 'selected' : '' }}>مدرسية</option>
                                            </select>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="type">نوع الرحلة</label>
                                            <select id="type" name="type" class="form-control" required>
                                                <option value="" disabled>اختر نوع الرحلة</option>
                                                <option value="go" {{ $trip->type === 'go' ? 'selected' : '' }}>ذهاب</option>
                                                <option value="back" {{ $trip->type === 'back' ? 'selected' : '' }}>عودة</option>
                                            </select>
                                            @error('type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Path Field -->
                                        <div class="mb-3">
                                            <label for="path_id">المسار</label>
                                            <select id="path_id" name="path_id" class="form-control" required>
                                                <option value="" disabled>اختر المسار</option>
                                                @foreach($paths as $path)
                                                    <option value="{{ $path->id }}" {{ $trip->path_id == $path->id ? 'selected' : '' }}>{{ $path->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('path_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Bus Field -->
                                        <div class="mb-3">
                                            <label for="bus_id">الباص</label>
                                            <select id="bus_id" name="bus_id" class="form-control" required>
                                                <option value="" disabled>اختر الباص</option>
                                                @foreach($buses as $bus)
                                                    <option value="{{ $bus->id }}" {{ $trip->bus_id == $bus->id ? 'selected' : '' }}>{{ $bus->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('bus_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="level">المرحلة المدرسية</label>
                                            <select id="level" name="level" class="form-control" required>
                                                <option value="" disabled >اختر المرحلة المدرسية</option>
                                                <option value="primary" {{ $trip->name === 'primary' ? 'selected' : '' }}>ابتدائي</option>
                                                <option value="mid" {{ $trip->name === 'mid' ? 'selected' : '' }}>إعدادي</option>
                                                <option value="secoundary" {{ $trip->name === 'secoundary' ? 'selected' : '' }}>ثانوي</option>
                                            </select>
                                            @error('level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">وقت بدأ الرحلة</label>
                                            <input type="time" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $trip->start_date) }}">
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">وقت انتهاء الرحلة</label>
                                            <input type="time" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', $trip->end_date) }}">
                                            @error('end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Students Field -->
                                        <div class="mb-3">
                                            <label for="students">الطلاب</label>
                                            <select id="students" name="students[]" class="form-control select2" multiple="multiple" required>
                                                @foreach($students as $student)
                                                    <option value="{{ $student->id }}" {{ in_array($student->id, $trip->students->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $student->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('students')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Supervisors Field -->
                                        <div class="mb-3">
                                            <label for="supervisors">مشرفيين الباص</label>
                                            <select id="supervisors" name="supervisors[]" class="form-control select2" multiple="multiple" required>
                                                @foreach($supervisors as $supervisor)
                                                    <option value="{{ $supervisor->id }}" {{ in_array($supervisor->id, $trip->users->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $supervisor->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('supervisors')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Drivers Field -->
                                        <div class="mb-3">
                                            <label for="drivers">السائقين</label>
                                            <select id="drivers" name="drivers[]" class="form-control select2" multiple="multiple" required>
                                                @foreach($drivers as $driver)
                                                    <option value="{{ $driver->id }}" {{ in_array($driver->id, $trip->drivers->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $driver->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('drivers')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-primary">تعديل الرحلة</button>
                                            <a href="{{ route('path.index') }}" class="btn btn-secondary" style="margin-right: 10px;">العودة</a>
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