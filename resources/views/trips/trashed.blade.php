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
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ أرشيف الرحلات</span>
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

<!-- Display Restore,ForceDelet  -->
@if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session()->get('success') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
<!-- validation  end -->


<!-- row -->
<div class="row">
		<!--div-->
		<div class="col-xl-12">
		<div class="card mg-b-20">
			<div class="card-header pb-0">
				<div class="d-flex justify-content-between">
					<h4 class="card-title mg-b-0">جدول اللرحلات</h4>
					<i class="mdi mdi-dots-horizontal text-gray"></i>
				</div>
			</div>
			<div class="col-sm-4 col-md-4">
		
			<div class="card-body">
				</div>
			</div>
		
			<div class="card-body">
				<div class="table-responsive">
					<table id="example1" class="table key-buttons text-md-nowrap">
						<thead>
							<tr>
                                <th class="border-bottom-0">#</th>
		                        <th class="border-bottom-0">اسم الرحلة</th>
								<th class="border-bottom-0">نوع الرحلة</th>
								<th class="border-bottom-0">المسار</th>
								<th class="border-bottom-0">الباص</th>
								<th class="border-bottom-0">الحالة</th>	
								<th class="border-bottom-0">الأدوات</th>									
							</tr>
						</thead>
						<tbody>
                            @forelse($trips as $trip)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $trip->name }}</td>
                                        <td>{{ $trip->type }}</td>
                                        <td>{{ $trip->path->name }}</td>
                                        <td>{{ $trip->bus->name }}</td>
                                        @php
                                            $translations = [
                                                0 => 'منتهية',
                                                1 => 'جارية',
                                            ];
                                        @endphp
    
                                        <td>
                                            <span class="badge 
                                                {{ $trip->status == 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $translations[$trip->status] ?? $trip->status }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @can('restore trip')
                                            <form action="{{ route('restore_trip', $trip->id) }}" method="GET" class="d-inline-block" onsubmit="return confirm('هل أنت متأكد من أنك تريد استعادة الرحلة؟؟');">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm text-white">
                                                    <i class="bi bi-arrow-clockwise"></i> استعادة الرحلة
                                                </button>
                                            </form>
                                            @endcan
                                            @can('forceDelete trip')
                                            <form action="{{ route('forceDelete_trip', $trip->id) }}" method="POST" class="d-inline-block ms-2" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف الرحلة نهائيا؟؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="bi bi-trash"></i> حذف الرحلة نهائيا
                                                </button>
                                            </form>
                                            @endcan
                                        </td>
                                    </tr> 
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No trinps available.</td>
                                    </tr>
                            @endforelse
						</tbody>
					</table>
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