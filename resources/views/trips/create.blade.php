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
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/إضافة رحلة جديدة</span>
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
								    <form action="{{ route('trip.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="name">اسم الرحلة</label>
                                            <select id="name" name="name" class="form-control" required>
                                                <option value="" disabled selected>اختر الاسم</option>
                                                <option value="delivery">توصيل</option>
                                                <option value="school">مدرسية</option>
                                            </select>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="type">نوع الرحلة</label>
                                            <select id="type" name="type" class="form-control" required>
                                                <option value="" disabled selected>اختر النوع</option>
                                                <option value="go">ذهاب</option>
                                                <option value="back">عودة</option>
                                            </select>
                                            @error('type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Path Field -->
                                        <div class="mb-3">
                                            <label for="path_id">المسار</label>
                                            <select id="path_id" name="path_id" class="form-control" required>
                                                <option value="" disabled selected>اختر المسار</option>
                                                @foreach($paths as $path)
                                                    <option value="{{ $path->id }}">{{ $path->name }}</option>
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
                                                <option value="" disabled selected>اختر الباص</option>
                                                @foreach($buses as $bus)
                                                    <option value="{{ $bus->id }}">{{ $bus->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('bus_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">وقت بدأ الرحلة</label>
                                            <input type="time" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="">
                                            @error('start_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">وقت انتهاء الرحلة</label>
                                            <input type="time" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="">
                                            @error('end_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="level">المرحلة المدرسية</label>
                                            <select id="level" name="level" class="form-control" required>
                                                <option value="" disabled selected>اختر المرحلة المدرسية</option>
                                                <option value="primary">ابتدائي</option>
                                                <option value="mid">إعدادي</option>
                                                <option value="secoundary">ثانوي</option>
                                            </select>
                                            @error('level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Students Field -->
                                        <div class="mb-3">
                                            <label for="students">الطلاب</label>
                                            <select id="students" name="students[]" class="form-control select2" multiple="multiple" required>
                                                @foreach($students as $student)
                                                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('students')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Supervisors Field -->
                                        <div class="mb-3">
                                            <label for="supervisors">مشرفين الباص</label>
                                            <select id="supervisors" name="supervisors[]" class="form-control select2" multiple="multiple" required>
                                                @foreach($supervisors as $supervisor)
                                                    <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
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
                                                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('drivers')
                                                <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-primary">إضافة الرحلة</button>
                                            <a href="{{ route('trip.index') }}" class="btn btn-secondary" style="margin-right: 10px;">العودة</a>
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