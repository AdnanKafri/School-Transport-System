@extends('layouts.master')
@section('css')
<!-- Internal Data table css -->
<link href="{{URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css')}}" rel="stylesheet">
<link href="{{URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css')}}" rel="stylesheet" />
<link href="{{URL::asset('assets/plugins/select2/css/select2.min.css')}}" rel="stylesheet">
<style>
    .trip-select, .stations-select {
        width: 150px;
        margin: 2px;
    }
    .badge {
        font-size: 0.9rem;
        padding: 6px 10px;
    }
</style>
@endsection

@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ الحضور و النقل</span>
        </div>
    </div>
</div>
<!-- breadcrumb -->
@endsection

@section('content')

<!-- Alerts -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>{{ session('error') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span>&times;</span></button>
    </div>
@endif

@if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>{{ session()->get('success') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span>&times;</span></button>
    </div>
@endif

<!-- row -->
<div class="row">
    <div class="col-xl-12">
        <div class="card mg-b-20">
            <div class="card-header pb-2 d-flex justify-content-between align-items-center bg-light">
                <h4 class="card-title mb-0">👨‍🎓 جدول طلاب الرحلة</h4>
                <span class="text-muted small">عدد الطلاب: {{ $Trip->students->count() }}</span>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table key-buttons text-md-nowrap">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الطالب</th>
                                <th>الحالة</th>
                                <th>تحديث حالة الطالب</th>
                                <th>الرحلة الجديدة</th>
                                <th>النقل</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($Trip->students as $student)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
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
                                        <span class="badge rounded-pill 
                                            {{ $student->pivot->status == 'attendee' ? 'badge-success' : 'badge-danger' }}">
                                            {{ $translations[$student->pivot->status] ?? $student->pivot->status }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @can('update student status')
                                        <form action="{{ route('update_student_status', [$student->pivot->student_id, $student->pivot->trip_id]) }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-arrow-repeat"></i> تحديث
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                    <td>
                                        @can('update student status transport')
                                        <form action="{{ route('update_student_status_transport', $student->id) }}" method="POST" class="d-inline-block">
                                            @csrf
                                            <select class="trip-select form-control" name="trip_id">
                                                <option value="">اختر رحلة جديدة</option>
                                                @foreach ($trips as $trip)
                                                    <option value="{{ $trip->id }}">
                                                        {{ $trip->name }} ({{ $trip->type }}) - {{ $trip->path->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <select class="stations-select form-control" name="station_id">
                                                <option value="">اختر مكان الوقوف</option>
                                            </select>
                                    </td>
                                    <td class="text-center">
                                            <button type="submit" class="btn btn-outline-success btn-sm">
                                                <i class="bi bi-truck"></i> نقل
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> <!-- end table -->
            </div> <!-- end card-body -->
        </div>
    </div>
</div>
<!-- /row -->

@endsection

@section('js')
<!-- Internal Data tables -->
<script src="{{URL::asset('assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.bootstrap4.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/dataTables.responsive.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/responsive.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.bootstrap4.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/jszip.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/pdfmake.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/vfs_fonts.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.html5.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.print.min.js')}}"></script>
<script src="{{URL::asset('assets/plugins/datatable/js/buttons.colVis.min.js')}}"></script>
<script src="{{URL::asset('assets/js/table-data.js')}}"></script>
<script src="{{URL::asset('assets/js/modal.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $('.trip-select').change(function () {
        var tripId = $(this).val();
        var $row = $(this).closest('tr');
        var $stationsSelect = $row.find('.stations-select');

        // الحصول على نوع الرحلة من عنصر الـ select نفسه
        var tripType = $(this).find('option:selected').text().includes('go') ? 'go' :
                       $(this).find('option:selected').text().includes('back') ? 'back' : 'غير معروف';

        console.log("نوع الرحلة المسترجع:", tripType);

        if (!tripId) {
            $stationsSelect.empty().append('<option value="">اختر مكان الوقوف</option>');
            return;
        }

        $.ajax({
            url: '/get-trip-stations/' + tripId,
            type: 'GET',
            success: function (response) {
                console.log("استجابة API:", response);

                if (!response || !response.stations) {
                    console.warn("استجابة غير صحيحة أو فارغة!");
                    $stationsSelect.empty().append('<option value="">لا توجد بيانات متاحة</option>');
                    return;
                }

                $stationsSelect.empty().append('<option value="">اختر مكان الوقوف</option>');

                if (response.stations.length > 0) {
                    response.stations.forEach(function (station) {
                        let time = "غير متاح";

                        if (tripType === 'go') {
                            time = station.time_go || "غير محدد";
                        } else if (tripType === 'back') {
                            time = station.time_back || "غير محدد";
                        } else {
                            console.warn("نوع الرحلة غير متوقع:", tripType);
                        }

                        $stationsSelect.append(
                            '<option value="' + station.id + '">' + station.name + ' (' + time + ')</option>'
                        );
                    });
                } else {
                    $stationsSelect.append('<option value="">لا توجد نقاط وقوف متاحة</option>');
                }
            },
            error: function (xhr, status, error) {
                console.error("خطأ في API:", error);
                alert('حدث خطأ أثناء تحميل نقاط الوقوف.');
            }
        });
    });
});

</script>
@endsection
