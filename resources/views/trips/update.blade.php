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
								    <form action="{{ route('trip.update', $trip->id) }}" method="POST" data-form-ux>
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label for="name">اسم الرحلة</label>
                                            <select id="name" name="name" class="form-control" required>
                                                <option value="" disabled>اختر اسم الرحلة</option>
                                                <option value="delivery" {{ old('name', $trip->name) === 'delivery' ? 'selected' : '' }}>توصيل</option>
                                                <option value="school" {{ old('name', $trip->name) === 'school' ? 'selected' : '' }}>مدرسية</option>
                                            </select>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="type">نوع الرحلة</label>
                                            <select id="type" name="type" class="form-control" required>
                                                <option value="" disabled>اختر نوع الرحلة</option>
                                                <option value="go" {{ old('type', $trip->type) === 'go' ? 'selected' : '' }}>ذهاب</option>
                                                <option value="back" {{ old('type', $trip->type) === 'back' ? 'selected' : '' }}>عودة</option>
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
                                                    <option value="{{ $path->id }}" {{ old('path_id', $trip->path_id) == $path->id ? 'selected' : '' }}>{{ $path->name }}</option>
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
                                                    <option value="{{ $bus->id }}" data-seats="{{ $bus->number_of_seats }}" {{ old('bus_id', $trip->bus_id) == $bus->id ? 'selected' : '' }}>{{ $bus->name }} ({{ $bus->number_of_seats }} seats)</option>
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
                                                <option value="primary" {{ old('level', $trip->level) === 'primary' ? 'selected' : '' }}>ابتدائي</option>
                                                <option value="mid" {{ old('level', $trip->level) === 'mid' ? 'selected' : '' }}>إعدادي</option>
                                                <option value="secoundary" {{ old('level', $trip->level) === 'secoundary' ? 'selected' : '' }}>ثانوي</option>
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
                                            <select id="students" name="students[]" class="form-control select2 @error('students') is-invalid @enderror" multiple="multiple" required>
                                                @foreach($students as $student)
                                                    <option value="{{ $student->id }}" {{ in_array((string) $student->id, array_map('strval', (array) old('students', $trip->currentStudents->pluck('id')->toArray())), true) ? 'selected' : '' }}>{{ $student->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('students')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            @if($errors->has('students.*'))
                                                <div class="invalid-feedback d-block">{{ $errors->first('students.*') }}</div>
                                            @endif
                                            <div id="trip-capacity-help" class="small text-muted mt-1" aria-live="polite"></div>
                                        </div>

                                        <!-- Supervisors Field -->
                                        <div class="mb-3">
                                            <label for="supervisors">مشرفيين الباص</label>
                                            <select id="supervisors" name="supervisors[]" class="form-control select2 @error('supervisors') is-invalid @enderror" multiple="multiple" required>
                                                @foreach($supervisors as $supervisor)
                                                    <option value="{{ $supervisor->id }}" {{ in_array((string) $supervisor->id, array_map('strval', (array) old('supervisors', $trip->users->pluck('id')->toArray())), true) ? 'selected' : '' }}>{{ $supervisor->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('supervisors')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            @if($errors->has('supervisors.*'))
                                                <div class="invalid-feedback d-block">{{ $errors->first('supervisors.*') }}</div>
                                            @endif
                                        </div>

                                        <!-- Drivers Field -->
                                        <div class="mb-3">
                                            <label for="drivers">السائقين</label>
                                            <select id="drivers" name="drivers[]" class="form-control select2 @error('drivers') is-invalid @enderror" multiple="multiple" required>
                                                @foreach($drivers as $driver)
                                                    <option value="{{ $driver->id }}" {{ in_array((string) $driver->id, array_map('strval', (array) old('drivers', $trip->drivers->pluck('id')->toArray())), true) ? 'selected' : '' }}>{{ $driver->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('drivers')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                            @if($errors->has('drivers.*'))
                                                <div class="invalid-feedback d-block">{{ $errors->first('drivers.*') }}</div>
                                            @endif
                                        </div>
                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-primary">تعديل الرحلة</button>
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
<script>
    $(function () {
        function updateTripCapacityHint() {
            const seats = Number($('#bus_id option:selected').data('seats'));
            const selected = ($('#students').val() || []).length;
            const help = $('#trip-capacity-help');

            if (!seats) {
                help.text('Select a bus to see its available capacity.').removeClass('text-danger');
                return;
            }

            help.text(`Selected students: ${selected} / ${seats}`)
                .toggleClass('text-danger', selected > seats);
        }

        $('#bus_id, #students').on('change', updateTripCapacityHint);
        updateTripCapacityHint();
    });
</script>
@endsection
