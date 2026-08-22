@extends('layouts.master')

@section('css')
<link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
<style>
    .student-transfer-page {
        direction: rtl;
        text-align: right;
    }
    .transfer-card {
        border: 1px solid #e7edf4;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(41, 72, 105, .06);
        overflow: hidden;
    }
    .transfer-card__header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid #e7edf4;
        background: #fbfcfe;
    }
    .transfer-card__number {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #1a56a7;
        color: #fff;
        font-weight: 700;
    }
    .transfer-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 14px;
    }
    .transfer-filter-grid label,
    .transfer-search-label {
        display: block;
        margin-bottom: 6px;
        color: #4b5563;
        font-size: 13px;
        font-weight: 700;
    }
    .transfer-summary {
        min-height: 132px;
        margin-top: 18px;
        padding: 16px;
        border: 1px dashed #cfd9e6;
        border-radius: 10px;
        background: #f8fafc;
    }
    .transfer-summary.is-ready {
        border-style: solid;
        border-color: #dce8f7;
        background: #fff;
    }
    .transfer-empty {
        display: flex;
        align-items: center;
        min-height: 96px;
        color: #718096;
        font-size: 14px;
    }
    .transfer-summary__title {
        margin: 0 0 12px;
        color: #1f2937;
        font-size: 16px;
        font-weight: 700;
    }
    .transfer-summary__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 18px;
    }
    .transfer-summary__item small {
        display: block;
        margin-bottom: 2px;
        color: #7a8797;
        font-size: 12px;
    }
    .transfer-summary__item strong {
        color: #26364a;
        font-size: 13px;
        font-weight: 700;
    }
    .transfer-capacity {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 14px;
    }
    .transfer-capacity__item {
        padding: 10px;
        border-radius: 8px;
        background: #f4f7fb;
        text-align: center;
    }
    .transfer-capacity__item small,
    .transfer-capacity__item strong {
        display: block;
    }
    .transfer-capacity__item small {
        color: #748094;
        font-size: 12px;
    }
    .transfer-capacity__item strong {
        margin-top: 3px;
        color: #1a56a7;
    }
    .transfer-destination.is-disabled {
        opacity: .58;
        pointer-events: none;
    }
    .transfer-action {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }
    .transfer-action .btn {
        min-width: 150px;
    }
    .transfer-inline-error {
        display: none;
        margin-top: 10px;
    }
    .transfer-filter-tools {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 12px;
    }
    .transfer-loading {
        display: none;
        margin-top: 8px;
        color: #64748b;
        font-size: 12px;
    }
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        min-height: 38px;
        border-color: #d8e0ea;
        border-radius: 6px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-right: 12px;
        padding-left: 28px;
        text-align: right;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        right: auto;
        left: 7px;
        height: 36px;
    }
    @media (max-width: 575.98px) {
        .transfer-summary__grid,
        .transfer-capacity {
            grid-template-columns: 1fr;
        }
        .transfer-card__header {
            padding: 14px;
        }
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between student-transfer-page">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">نقل الطلاب</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ نقل طالب إلى رحلة أخرى</span>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="student-transfer-page" dir="rtl">
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 pr-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق"><span>&times;</span></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="إغلاق"><span>&times;</span></button>
        </div>
    @endif

    <form id="student-transfer-form" action="{{ route('student-transfers.store') }}" method="POST">
        @csrf
        <input type="hidden" id="transfer-student-id" name="student_id" value="">
        <input type="hidden" id="transfer-source-trip-id" name="source_trip_id" value="">

        <div class="row row-sm">
            <div class="col-lg-6 mb-4">
                <section class="card transfer-card h-100">
                    <div class="transfer-card__header">
                        <span class="transfer-card__number">1</span>
                        <div>
                            <h5 class="mb-1">الطالب والرحلة الحالية</h5>
                            <small class="text-muted">ابحث باسم الطالب أو استخدم المرشحات لتحديد رحلته الحالية.</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="transfer-filter-tools">
                            <button id="reset-source-filters" type="button" class="btn btn-outline-secondary btn-sm">مسح المرشحات</button>
                        </div>
                        <div class="transfer-filter-grid mb-3">
                            <div>
                                <label for="source-trip-filter">الرحلة الحالية</label>
                                <select id="source-trip-filter" class="form-control select2 source-filter">
                                    <option value="">كل الرحلات</option>
                                    @foreach($trips as $trip)
                                        <option value="{{ $trip->id }}">{{ $trip->type === 'go' ? 'ذهاب' : 'إياب' }} — {{ optional($trip->path)->name ?: 'مسار غير محدد' }} — {{ optional($trip->bus)->name ?: 'باص غير محدد' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="source-bus-filter">الباص</label>
                                <select id="source-bus-filter" class="form-control select2 source-filter">
                                    <option value="">كل الباصات</option>
                                    @foreach($buses as $bus)
                                        <option value="{{ $bus->id }}">{{ $bus->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="source-supervisor-filter">المشرف</label>
                                <select id="source-supervisor-filter" class="form-control select2 source-filter">
                                    <option value="">كل المشرفين</option>
                                    @foreach($supervisors as $supervisor)
                                        <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="source-path-filter">المسار</label>
                                <select id="source-path-filter" class="form-control select2 source-filter">
                                    <option value="">كل المسارات</option>
                                    @foreach($paths as $path)
                                        <option value="{{ $path->id }}">{{ $path->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="source-level-filter">المرحلة</label>
                                <select id="source-level-filter" class="form-control select2 source-filter">
                                    <option value="">كل المراحل</option>
                                    @foreach($levels as $level)
                                        <option value="{{ $level }}">{{ $level }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label for="transfer-student" class="transfer-search-label">البحث باسم الطالب</label>
                        <select id="transfer-student" class="form-control" aria-describedby="student-search-help"><option></option></select>
                        <small id="student-search-help" class="form-text text-muted">اكتب حرفين على الأقل من اسم الطالب.</small>
                        <div id="source-loading" class="transfer-loading" role="status" aria-live="polite">جارٍ تحميل الطلاب...</div>
                        <div id="source-inline-error" class="alert alert-danger transfer-inline-error mb-0"></div>

                        <div id="source-summary" class="transfer-summary">
                            <div class="transfer-empty">اختر طالباً لإظهار رحلته الحالية ومعلوماتها.</div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-6 mb-4">
                <section id="destination-section" class="card transfer-card transfer-destination is-disabled h-100" aria-disabled="true">
                    <div class="transfer-card__header">
                        <span class="transfer-card__number">2</span>
                        <div>
                            <h5 class="mb-1">الرحلة الجديدة</h5>
                            <small class="text-muted">بعد اختيار الطالب، استخدم أي مرشح للوصول للرحلة المناسبة.</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="transfer-filter-tools">
                            <button id="reset-destination-filters" type="button" class="btn btn-outline-secondary btn-sm">مسح مرشحات الرحلة</button>
                        </div>
                        <div class="transfer-filter-grid mb-3">
                            <div>
                                <label for="destination-type-filter">الاتجاه</label>
                                <select id="destination-type-filter" class="form-control select2 destination-filter">
                                    <option value="">كل الاتجاهات</option>
                                    <option value="go">ذهاب</option>
                                    <option value="back">إياب</option>
                                </select>
                            </div>
                            <div>
                                <label for="destination-bus-filter">الباص</label>
                                <select id="destination-bus-filter" class="form-control select2 destination-filter">
                                    <option value="">كل الباصات</option>
                                    @foreach($buses as $bus)
                                        <option value="{{ $bus->id }}">{{ $bus->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="destination-supervisor-filter">المشرف</label>
                                <select id="destination-supervisor-filter" class="form-control select2 destination-filter">
                                    <option value="">كل المشرفين</option>
                                    @foreach($supervisors as $supervisor)
                                        <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="destination-driver-filter">السائق</label>
                                <select id="destination-driver-filter" class="form-control select2 destination-filter">
                                    <option value="">كل السائقين</option>
                                    @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="destination-path-filter">المسار</label>
                                <select id="destination-path-filter" class="form-control select2 destination-filter">
                                    <option value="">كل المسارات</option>
                                    @foreach($paths as $path)
                                        <option value="{{ $path->id }}">{{ $path->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="destination-level-filter">المرحلة</label>
                                <select id="destination-level-filter" class="form-control select2 destination-filter">
                                    <option value="">كل المراحل</option>
                                    @foreach($levels as $level)
                                        <option value="{{ $level }}">{{ $level }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="destination-time-filter">وقت الرحلة</label>
                                <select id="destination-time-filter" class="form-control select2 destination-filter">
                                    <option value="">كل الأوقات</option>
                                    @foreach($times as $time)
                                        <option value="{{ $time }}">{{ str_replace('|', ' - ', $time) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <label for="transfer-destination" class="transfer-search-label">اختيار الرحلة الجديدة</label>
                        <select id="transfer-destination" name="target_trip_id" class="form-control" disabled required><option></option></select>
                        <small class="form-text text-muted">اكتب للبحث أو استخدم المرشحات أعلاه.</small>
                        <div id="destination-loading" class="transfer-loading" role="status" aria-live="polite">جارٍ تحميل الرحلات المناسبة...</div>
                        <div id="destination-inline-error" class="alert alert-danger transfer-inline-error mb-0"></div>

                        <div id="destination-summary" class="transfer-summary">
                            <div class="transfer-empty">اختر الطالب أولاً، ثم اختر الرحلة الجديدة لعرض التفاصيل والسعة.</div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="transfer-action">
            <button id="open-transfer-confirmation" type="button" class="btn btn-primary" disabled>
                <i class="bx bx-transfer-alt ml-1"></i> نقل الطالب
            </button>
        </div>
    </form>

    <div class="modal fade" id="transfer-confirmation-modal" tabindex="-1" role="dialog" aria-labelledby="transfer-confirmation-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="transfer-confirmation-title">تأكيد نقل الطالب</h5>
                    <button type="button" class="close ml-0 mr-auto" data-dismiss="modal" aria-label="إغلاق"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p id="transfer-confirmation-text" class="mb-3"></p>
                    <div id="transfer-confirmation-details" class="p-3 rounded bg-light"></div>
                </div>
                <div class="modal-footer justify-content-start">
                    <button type="submit" form="student-transfer-form" class="btn btn-primary">تأكيد النقل</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">إلغاء</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
$(function () {
    var sourceSelection = null;
    var destinationSelection = null;
    var $student = $('#transfer-student');
    var $destination = $('#transfer-destination');
    var $sourceSummary = $('#source-summary');
    var $destinationSummary = $('#destination-summary');
    var $destinationSection = $('#destination-section');
    var $action = $('#open-transfer-confirmation');
    var requests = {
        source: { request: null, sequence: 0 },
        destination: { request: null, sequence: 0 }
    };

    function escapeHtml(value) {
        return $('<div>').text(value || '').html();
    }

    function listText(items) {
        return items && items.length ? items.join('، ') : 'غير محدد';
    }

    function summaryHtml(title, summary, includeCapacity) {
        var html = '<h6 class="transfer-summary__title">' + escapeHtml(title) + '</h6>';
        html += '<div class="transfer-summary__grid">';
        html += '<div class="transfer-summary__item"><small>الرحلة</small><strong>' + escapeHtml(summary.label) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>الاتجاه</small><strong>' + escapeHtml(summary.direction) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>المسار</small><strong>' + escapeHtml(summary.path) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>الباص</small><strong>' + escapeHtml(summary.bus) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>المشرف</small><strong>' + escapeHtml(listText(summary.supervisors)) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>السائق</small><strong>' + escapeHtml(listText(summary.drivers)) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>وقت الرحلة</small><strong>' + escapeHtml(summary.time) + '</strong></div>';
        html += '<div class="transfer-summary__item"><small>المرحلة</small><strong>' + escapeHtml(summary.level) + '</strong></div>';
        if (summary.assignment_status) {
            html += '<div class="transfer-summary__item"><small>حالة الطالب</small><strong>' + escapeHtml(summary.assignment_status) + '</strong></div>';
        }
        html += '</div>';

        if (includeCapacity) {
            html += '<div class="transfer-capacity">';
            html += '<div class="transfer-capacity__item"><small>عدد الطلاب الحالي</small><strong>' + escapeHtml(summary.occupied) + '</strong></div>';
            html += '<div class="transfer-capacity__item"><small>سعة الباص</small><strong>' + escapeHtml(summary.capacity) + '</strong></div>';
            html += '<div class="transfer-capacity__item"><small>المقاعد المتبقية</small><strong>' + escapeHtml(summary.available_seats) + '</strong></div>';
            html += '</div>';
        }

        return html;
    }

    function compactFilters(filters) {
        var values = {};

        $.each(filters, function (key, value) {
            if (value !== null && value !== undefined && value !== '') {
                values[key] = value;
            }
        });

        return values;
    }

    function sourceFilters() {
        return compactFilters({
            trip_id: $('#source-trip-filter').val(),
            bus_id: $('#source-bus-filter').val(),
            supervisor_id: $('#source-supervisor-filter').val(),
            path_id: $('#source-path-filter').val(),
            level: $('#source-level-filter').val()
        });
    }

    function destinationFilters() {
        return compactFilters({
            type: $('#destination-type-filter').val(),
            bus_id: $('#destination-bus-filter').val(),
            supervisor_id: $('#destination-supervisor-filter').val(),
            driver_id: $('#destination-driver-filter').val(),
            path_id: $('#destination-path-filter').val(),
            level: $('#destination-level-filter').val(),
            time: $('#destination-time-filter').val(),
            student_id: sourceSelection ? sourceSelection.student_id : '',
            source_trip_id: sourceSelection ? sourceSelection.source_trip_id : ''
        });
    }

    function requestData(filters, term) {
        var data = $.extend({}, filters);
        var search = $.trim(term || '');

        if (search) {
            data.q = search;
        }

        return data;
    }

    function setLoading(kind, loading) {
        $('#' + kind + '-loading').toggle(loading);
    }

    function clearAjaxOptions($select) {
        $select.find('option').not('[value=""]').remove();
        $select.val(null).trigger('change.select2');
    }

    function abortRequest(kind) {
        var state = requests[kind];
        state.sequence++;

        if (state.request) {
            state.request.abort();
            state.request = null;
        }

        setLoading(kind, false);
    }

    function requestTransport(kind) {
        return function (params, success, failure) {
            var state = requests[kind];
            abortRequest(kind);

            var sequence = ++state.sequence;
            var $error = $('#' + kind + '-inline-error');
            $error.hide().text('');
            setLoading(kind, true);

            var request = $.ajax(params)
                .done(function (data) {
                    if (sequence === state.sequence) {
                        success(data);
                    }
                })
                .fail(function (xhr, status) {
                    if (status !== 'abort' && sequence === state.sequence) {
                        $error.text(kind === 'source'
                            ? 'تعذر تحميل الطلاب حالياً. يرجى المحاولة مرة أخرى.'
                            : 'تعذر تحميل الرحلات المناسبة حالياً. يرجى المحاولة مرة أخرى.')
                            .show();
                        failure();
                    }
                })
                .always(function () {
                    if (sequence === state.sequence) {
                        state.request = null;
                        setLoading(kind, false);
                    }
                });

            state.request = request;
            return request;
        };
    }

    function updateActionState() {
        var ready = sourceSelection && destinationSelection && Number(destinationSelection.available_seats) > 0;
        $action.prop('disabled', !ready);
    }

    function resetDestination() {
        abortRequest('destination');
        destinationSelection = null;
        $('#destination-inline-error').hide().text('');
        clearAjaxOptions($destination);
        $destinationSummary
            .removeClass('is-ready')
            .html('<div class="transfer-empty">اختر الرحلة الجديدة لعرض التفاصيل والسعة المتاحة.</div>');
        updateActionState();
    }

    function resetSource() {
        abortRequest('source');
        sourceSelection = null;
        $('#source-inline-error').hide().text('');
        clearAjaxOptions($student);
        $('#transfer-student-id, #transfer-source-trip-id').val('');
        $sourceSummary
            .removeClass('is-ready')
            .html('<div class="transfer-empty">اختر طالباً لإظهار رحلته الحالية ومعلوماتها.</div>');
        $destination.prop('disabled', true).trigger('change.select2');
        $destinationSection.addClass('is-disabled').attr('aria-disabled', 'true');
        resetDestination();
    }

    $('.select2').select2({
        width: '100%',
        dir: 'rtl'
    });

    $student.select2({
        width: '100%',
        dir: 'rtl',
        placeholder: 'اكتب اسم الطالب للبحث',
        allowClear: true,
        minimumInputLength: 2,
        language: {
            inputTooShort: function () { return 'اكتب حرفين على الأقل.'; },
            searching: function () { return 'جارٍ البحث...'; },
            noResults: function () { return 'لا يوجد طالب مطابق ضمن المرشحات.'; }
        },
        ajax: {
            url: '{{ route('student-transfers.students') }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return requestData(sourceFilters(), params.term);
            },
            processResults: function (data) {
                return data;
            },
            transport: requestTransport('source')
        }
    });

    $destination.select2({
        width: '100%',
        dir: 'rtl',
        placeholder: 'ابحث عن الرحلة الجديدة',
        allowClear: true,
        minimumInputLength: 0,
        language: {
            searching: function () { return 'جارٍ تحميل الرحلات المناسبة...'; },
            noResults: function () { return 'لا توجد رحلة مناسبة وفق المرشحات الحالية.'; }
        },
        ajax: {
            url: '{{ route('student-transfers.trips') }}',
            dataType: 'json',
            delay: 200,
            data: function (params) {
                return requestData(destinationFilters(), params.term);
            },
            processResults: function (data) {
                return data;
            },
            transport: requestTransport('destination')
        }
    });

    $('.source-filter').on('change', function () {
        resetSource();
    });

    $('.destination-filter').on('change', function () {
        if (sourceSelection) {
            resetDestination();
        }
    });

    $('#reset-source-filters').on('click', function () {
        $('.source-filter').val('').trigger('change.select2');
        resetSource();
    });

    $('#reset-destination-filters').on('click', function () {
        $('.destination-filter').val('').trigger('change.select2');
        resetDestination();
    });

    $student.on('select2:select', function (event) {
        sourceSelection = event.params.data;
        $('#transfer-student-id').val(sourceSelection.student_id);
        $('#transfer-source-trip-id').val(sourceSelection.source_trip_id);
        $sourceSummary
            .addClass('is-ready')
            .html(summaryHtml('بيانات الطالب والرحلة الحالية', sourceSelection.source, false));
        $destination.prop('disabled', false).trigger('change.select2');
        $destinationSection.removeClass('is-disabled').attr('aria-disabled', 'false');
        resetDestination();
    });

    $student.on('select2:clear', resetSource);

    $destination.on('select2:select', function (event) {
        destinationSelection = event.params.data;
        $destinationSummary
            .addClass('is-ready')
            .html(summaryHtml('بيانات الرحلة الجديدة', destinationSelection.trip, true));
        updateActionState();
    });

    $destination.on('select2:clear', resetDestination);

    $action.on('click', function () {
        if (!sourceSelection || !destinationSelection) {
            return;
        }

        var sourceSupervisor = listText(sourceSelection.source.supervisors);
        var destinationSupervisor = listText(destinationSelection.trip.supervisors);
        $('#transfer-confirmation-text').text(
            'سيتم نقل الطالب "' + sourceSelection.student_name + '" من الرحلة "' +
            sourceSelection.source.label + '" بإشراف "' + sourceSupervisor +
            '" إلى الرحلة "' + destinationSelection.trip.label + '" بإشراف "' +
            destinationSupervisor + '".'
        );
        $('#transfer-confirmation-details').html(
            '<strong>الباص:</strong> ' + escapeHtml(destinationSelection.trip.bus) +
            '<br><strong>المسار:</strong> ' + escapeHtml(destinationSelection.trip.path) +
            '<br><strong>وقت الرحلة:</strong> ' + escapeHtml(destinationSelection.trip.time) +
            '<br><strong>المقاعد المتبقية:</strong> ' + escapeHtml(destinationSelection.trip.available_seats)
        );
        $('#transfer-confirmation-modal').modal('show');
    });
});
</script>
@endsection
