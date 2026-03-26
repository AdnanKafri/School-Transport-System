@extends('layouts.master')
@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ عرض تفاصيل الرحلة</span>
						</div>
					</div>
				</div>
				<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">
		<!--div-->
		<div class="col-xl-12">
		<div class="card mg-b-20">
			<div class="card-header pb-0">
				<div class="d-flex justify-content-between">
					<h4 class="card-title mg-b-0">جدول تفاصيل الرحلة</h4>
					<i class="mdi mdi-dots-horizontal text-gray"></i>
				</div>
			</div>
			<div class="col-sm-4 col-md-4">
		
			<div class="card-body">

				</div>
			</div>
		
			<style>
				.section-card {
					margin-bottom: 20px;
					border: 1px solid #ddd;
					border-radius: 8px;
					box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
				}

				.section-header {
					color: #333;
					padding: 10px 15px;
					border-bottom: 1px solid #ddd;
					font-weight: bold;
					font-size: 1.2rem;
				}

				.table {
					margin-bottom: 0;
				}

				.table th {
					background-color: #f8f9fa;
					color: #333;
				}

				.section-content {
					padding: 15px;
				}

				.back-btn {
					margin-top: 20px;
					text-align: center;
				}
			</style>

			<div class="container mt-4">
				<div class="row justify-content-center">
					<div class="col-md-10">
						<div class="card shadow-sm">
							<div class="card-header">{{ __("Trip's Details") }}</div>
							<div class="card-body">
								<table class="table table-bordered">
									<tbody>
										<tr>
											<th>Trip Name</th>
											<td>{{ $trip->name }}</td>
										</tr>
										<tr>
											<th>Type</th>
											<td>{{ $trip->type }}</td>
										</tr>
										<tr>
											<th>Path</th>
											<td><a href="{{ route('path.show', $trip->path->id) }}">{{ $trip->path->name }}</a></td>
										</tr>
										<tr>
											<th>Bus</th>
											<td>{{ $trip->bus->name }}</td>
										</tr>
										<tr>
											<th>Status</th>
											<td>{{ $trip->status == 0 ? 'منتهية' : 'جارية' }}</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>

						<!-- Drivers Section -->
						<div class="section-card">
							<div class="section-header">Drivers</div>
							<div class="section-content">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>#</th>
											<th>Driver Name</th>
										</tr>
									</thead>
									<tbody>
										@foreach($trip->drivers as $index => $driver)
											<tr>
												<td>{{ $index + 1 }}</td>
												<td>{{ $driver->name }}</td>
											</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>

						<!-- Supervisors Section -->
						<div class="section-card">
							<div class="section-header">Supervisors</div>
							<div class="section-content">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>#</th>
											<th>Supervisor Name</th>
										</tr>
									</thead>
									<tbody>
										@foreach($trip->users as $index => $user)
											<tr>
												<td>{{ $index + 1 }}</td>
												<td>{{ $user->name }}</td>
											</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>

						<!-- Students Section -->
						<div class="section-card">
							<div class="section-header">Students</div>
							<div class="section-content">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>#</th>
											<th>Student Name</th>
											<th>Status</th>
											<th>Time Arrived</th>
											<th>Tool</th>
										</tr>
									</thead>
									<tbody>
										@foreach($trip->students as $index => $student)
											<tr>
												<td>{{ $index + 1 }}</td>
												<td>{{ $student->name }}</td>
												@php
													$translations = [
														'attendee' => 'موجود',
														'absent' => 'غائب',
														'Moved_to' => 'مَنقول',
														'Transferred_from' => 'نُقل',
													];  
												@endphp
												<td>
													<span class="badge 
														{{ $student->pivot->status == 'attendee' ? 'bg-success' : 'bg-warning text-dark' }}">
														{{ $translations[$student->pivot->status] ?? $student->pivot->status }}
													</span>
												</td>
												<td>
												@if ($student->pivot->status == 'Transferred_from')
													@php
														$latestTransport = $student->transports->last();
													@endphp
														@if ($latestTransport)
														<span>{{ $latestTransport->station->name }}</span>
													@else
														<span>لا يوجد نقل</span>
													@endif
												@else
													<form action="{{ route('update_student_time_arrive', [$student->id, $trip->id]) }}" method="POST">
														@csrf
														@method('PUT')
														<input type="time" name="time_arrive" value="{{ $student->pivot->time_arrive }}" class="form-control" required>
												@endif
											</td>
											<td class="text-center">
												@if ($student->pivot->status != 'Transferred_from')
													<button type="submit" class="btn btn-warning btn-sm text-white">
														<i class="bi bi-pencil-square"></i> Edit
													</button>
													</form>
												@endif
											</td>
											</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>

						<!-- Back Button -->
						<div class="back-btn">
							<a href="{{ route('trip.index') }}" class="btn btn-secondary">Back</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		</div>
		<!--/div-->
</div>
<!-- /row -->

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