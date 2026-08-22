@extends('layouts.master')
@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<style>
    .checkout-filter-form .select2-container {
        width: 100% !important;
    }

    .checkout-filter-card {
        border: 1px solid #e7edf4;
        border-radius: 10px;
    }

    .checkout-filter-form {
        align-items: flex-end;
    }

    .checkout-filter-form label {
        display: block;
        margin-bottom: .45rem;
        color: #4b5563;
        font-weight: 700;
        text-align: right;
    }

    .checkout-filter-actions {
        display: flex;
        align-items: flex-end;
        gap: .5rem;
    }

    .checkout-filter-actions .btn {
        flex: 1 1 0;
        min-height: 38px;
    }

    @media (max-width: 575.98px) {
        .checkout-filter-actions {
            align-items: stretch;
        }
    }

    .checkout-table {
        width: 100% !important;
    }

    .checkout-table th,
    .checkout-table td {
        vertical-align: middle;
    }

    .checkout-table th:last-child,
    .checkout-table td:last-child {
        white-space: nowrap;
    }
</style>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/  التفقد</span>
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


<div class="card checkout-filter-card mg-b-20" dir="rtl">
    <div class="card-body">
        <form method="GET" action="{{ route('checkout.index') }}" class="row checkout-filter-form" data-form-ux>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <label for="filter_date">التاريخ</label>
                <input type="date" id="filter_date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <label for="filter_trip_id">الرحلة</label>
                <select id="filter_trip_id" name="trip_id" class="form-control select2">
                    <option value="">كل الرحلات</option>
                    @foreach($trips as $tripOption)
                        <option value="{{ $tripOption->id }}" {{ (string) request('trip_id') === (string) $tripOption->id ? 'selected' : '' }}>{{ $tripOption->name === 'delivery' ? 'توصيل' : 'مدرسية' }} - {{ $tripOption->type === 'go' ? 'ذهاب' : 'إياب' }}{{ $tripOption->path ? ' - ' . $tripOption->path->name : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <label for="filter_student_id">الطالب</label>
                <select id="filter_student_id" name="student_id" class="form-control select2">
                    <option value="">كل الطلاب</option>
                    @foreach($students as $studentOption)
                        <option value="{{ $studentOption->id }}" {{ (string) request('student_id') === (string) $studentOption->id ? 'selected' : '' }}>{{ $studentOption->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <label for="filter_path_id">المسار</label>
                <select id="filter_path_id" name="path_id" class="form-control select2">
                    <option value="">كل المسارات</option>
                    @foreach($paths as $pathOption)
                        <option value="{{ $pathOption->id }}" {{ (string) request('path_id') === (string) $pathOption->id ? 'selected' : '' }}>{{ $pathOption->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3">
                <label for="filter_status">الحالة</label>
                <select id="filter_status" name="status" class="form-control">
                    <option value="">كل الحالات</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>حاضر</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>غائب</option>
            </select>
            </div>
            <div class="col-xl-2 col-lg-4 col-md-6 mb-3 checkout-filter-actions">
                <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
                <a href="{{ route('checkout.index') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
            </div>
        </form>
    </div>
</div>

<!-- row -->
<div class="row">
		<!--div-->
		<div class="col-xl-12">
		<div class="card mg-b-20">
			<div class="card-header pb-0">
				<div class="d-flex justify-content-between">
					<h4 class="card-title mg-b-0">جدول الطلاب</h4>
					<i class="mdi mdi-dots-horizontal text-gray"></i>
				</div>
			</div>
			<div class="col-sm-4 col-md-4">
		
			<div class="card-body">
				</div>
			</div>
		
			<div class="card-body">
				<div class="table-responsive">
					<table id="example1" class="table key-buttons text-md-nowrap checkout-table" dir="rtl">
						<thead>
							<tr>
								<th class="border-bottom-0" data-priority="1" style="width: 6%;">الرقم</th>
								<th class="border-bottom-0" data-priority="1" style="width: 16%;">الطالب</th>
								<th class="border-bottom-0" data-priority="2" style="width: 14%;">الرحلة</th>
								<th class="border-bottom-0" data-priority="3" style="width: 10%;">الاتجاه</th>
								<th class="border-bottom-0" data-priority="3" style="width: 14%;">المسار</th>
								<th class="border-bottom-0" data-priority="2" style="width: 10%;">الحالة</th>
								<th class="border-bottom-0" data-priority="4" style="width: 15%;">الملاحظات</th>
								<th class="border-bottom-0" data-priority="1" style="width: 15%;">التاريخ</th>
							</tr>
						</thead>
						<tbody>
							@foreach($checkouts as $checkout)
								<tr>
									<td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ optional($checkout->student)->name ?? 'غير متوفر' }}</td>
                                    <td>{{ $checkout->trip ? ($checkout->trip->name === 'delivery' ? 'توصيل' : 'مدرسية') : 'غير متوفر' }}</td>
                                    <td>{{ $checkout->trip ? ($checkout->trip->type === 'go' ? 'ذهاب' : 'إياب') : 'غير متوفر' }}</td>
                                    <td>{{ optional(optional($checkout->trip)->path)->name ?? 'غير متوفر' }}</td>
                                    <td>{{ $checkout->checkout == 0 ? 'غائب': 'حاضر'}}</td>
                                    <td>{{ $checkout->note}}</td>
                                    <td class="text-nowrap" data-order="{{ optional($checkout->created_at)->timestamp ?? 0 }}">{{ optional($checkout->created_at)->format('Y-m-d H:i') }}</td>
                                </tr> 
				            @endforeach
						</tbody>
					</table>
				</div>
                <div class="d-flex justify-content-center mt-3">
                    {{ $checkouts->links('pagination::bootstrap-4') }}
                </div>
			</div>
		</div>

		</div>
		<!--/div-->
</div>
<!-- /row -->

@endsection

@section('js')
<!-- Internal Select2 js -->
<script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
<script src="{{URL::asset('assets/js/select2.js')}}"></script>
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
<script>
    $(function () {
        $('#example1').DataTable({
            destroy: true,
            paging: false,
            responsive: true,
            autoWidth: false,
            columnDefs: [
                { responsivePriority: 1, targets: [0, 1, 7] },
                { responsivePriority: 2, targets: [2, 5] },
                { responsivePriority: 3, targets: [3, 4] },
                { responsivePriority: 4, targets: [6] }
            ],
            order: [[7, 'desc']],
            language: {
                searchPlaceholder: 'ابحث في السجلات',
                sSearch: '',
                lengthMenu: 'عرض _MENU_ سجلات',
                zeroRecords: 'لا توجد سجلات مطابقة',
                emptyTable: 'لا توجد سجلات حضور',
                paginate: {
                    first: 'الأول',
                    last: 'الأخير',
                    next: 'التالي',
                    previous: 'السابق'
                }
            }
        });
    });
</script>

@endsection
