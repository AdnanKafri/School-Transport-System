@extends('layouts.master')

@section('css')
<link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
<style>
    .custom-attendance-page {
        direction: rtl;
        text-align: right;
    }

    .attendance-card {
        border: 1px solid #e7edf4;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(41, 72, 105, .06);
        overflow: hidden;
    }

    .attendance-card__header {
        padding: 16px 20px;
        border-bottom: 1px solid #e7edf4;
        background: #fbfcfe;
    }

    .attendance-filter-grid,
    .attendance-history-filters {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 14px;
        align-items: end;
    }

    .attendance-filter-grid label,
    .attendance-history-filters label {
        display: block;
        margin-bottom: 6px;
        color: #4b5563;
        font-size: 13px;
        font-weight: 700;
    }

    .attendance-student-select {
        max-width: 620px;
    }

    .attendance-selection-tools,
    .attendance-history-actions {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 8px;
        flex-wrap: wrap;
    }

    .attendance-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-top: 20px;
    }

    .attendance-summary__item,
    .attendance-stat {
        padding: 13px 15px;
        border: 1px solid #e5ebf3;
        border-radius: 9px;
        background: #fff;
    }

    .attendance-summary__item small,
    .attendance-stat small {
        display: block;
        margin-bottom: 4px;
        color: #7a8797;
        font-size: 12px;
    }

    .attendance-summary__item strong,
    .attendance-stat strong {
        color: #26364a;
        font-size: 14px;
    }

    .attendance-trip-list {
        display: grid;
        gap: 8px;
        margin-top: 12px;
    }

    .attendance-trip-item {
        padding: 10px 12px;
        border-right: 3px solid #1a56a7;
        border-radius: 6px;
        background: #f6f9fd;
        color: #364152;
        font-size: 13px;
    }

    .attendance-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
        margin: 20px 0;
    }

    .attendance-history-table th,
    .attendance-history-table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .attendance-history-table td.note-cell {
        min-width: 170px;
        max-width: 260px;
        white-space: normal;
    }

    .attendance-loading {
        display: none;
        color: #64748b;
        font-size: 13px;
    }

    .attendance-empty {
        padding: 35px 15px;
        color: #718096;
        text-align: center;
    }

    .attendance-pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .attendance-pagination button {
        min-width: 34px;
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

    @media (max-width: 575.98px) {
        .attendance-card__header {
            padding: 14px;
        }

        .attendance-selection-tools,
        .attendance-history-actions {
            justify-content: stretch;
        }

        .attendance-selection-tools .btn,
        .attendance-history-actions .btn {
            flex: 1 1 auto;
        }
    }
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between custom-attendance-page">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">إدارة التفقد</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تفقد مخصص</span>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="custom-attendance-page" dir="rtl">
    <div id="custom-attendance-error" class="alert alert-danger" role="alert" hidden></div>

    <section class="card attendance-card mb-4">
        <div class="attendance-card__header">
            <h5 class="mb-1">اختيار الطالب</h5>
            <small class="text-muted">استخدم المرشحات أو اكتب اسم الطالب للعثور على سجله.</small>
        </div>
        <div class="card-body">
            <div class="attendance-filter-grid">
                <div>
                    <label for="custom-attendance-type">الاتجاه</label>
                    <select id="custom-attendance-type" class="form-control select2 selection-filter">
                        <option value="">كل الاتجاهات</option>
                        <option value="go">ذهاب</option>
                        <option value="back">إياب</option>
                    </select>
                </div>
                <div>
                    <label for="custom-attendance-trip">الرحلة</label>
                    <select id="custom-attendance-trip" class="form-control select2 selection-filter">
                        <option value="">كل الرحلات</option>
                        @foreach($trips as $trip)
                            <option value="{{ $trip->id }}">{{ $trip->name === 'delivery' ? 'توصيل' : 'مدرسية' }} - {{ $trip->type === 'go' ? 'ذهاب' : 'إياب' }}{{ $trip->path ? ' - ' . $trip->path->name : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="custom-attendance-bus">الباص</label>
                    <select id="custom-attendance-bus" class="form-control select2 selection-filter">
                        <option value="">كل الباصات</option>
                        @foreach($buses as $bus)
                            <option value="{{ $bus->id }}">{{ $bus->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="custom-attendance-supervisor">المشرف/المشرفة</label>
                    <select id="custom-attendance-supervisor" class="form-control select2 selection-filter">
                        <option value="">كل المشرفين</option>
                        @foreach($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="custom-attendance-path">المسار</label>
                    <select id="custom-attendance-path" class="form-control select2 selection-filter">
                        <option value="">كل المسارات</option>
                        @foreach($paths as $path)
                            <option value="{{ $path->id }}">{{ $path->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="custom-attendance-level">المرحلة</label>
                    <select id="custom-attendance-level" class="form-control select2 selection-filter">
                        <option value="">كل المراحل</option>
                        @foreach($levels as $level)
                            <option value="{{ $level }}">{{ $level === 'primary' ? 'المرحلة الابتدائية' : ($level === 'secoundary' ? 'المرحلة الثانوية' : ($level === 'mid' ? 'المرحلة المتوسطة' : $level)) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 attendance-student-select">
                <label for="custom-attendance-student">البحث باسم الطالب</label>
                <select id="custom-attendance-student" class="form-control" aria-describedby="custom-attendance-student-help">
                    <option></option>
                </select>
                <small id="custom-attendance-student-help" class="form-text text-muted">تظهر نتائج الطلاب الذين لديهم سجلات تفقد متاحة لك.</small>
            </div>

            <div class="attendance-selection-tools mt-3">
                <button id="reset-selection-filters" type="button" class="btn btn-outline-secondary btn-sm">مسح المرشحات</button>
                <span id="student-search-loading" class="attendance-loading" role="status">جارٍ البحث...</span>
            </div>
        </div>
    </section>

    <section id="custom-attendance-report" class="card attendance-card" hidden>
        <div class="attendance-card__header">
            <h5 class="mb-1">ملخص الطالب</h5>
            <small class="text-muted">المعلومات الحالية معروضة بجانب السجل التاريخي للتفقد.</small>
        </div>
        <div class="card-body">
            <div id="student-summary" class="attendance-summary"></div>
            <div id="student-current-trips" class="attendance-trip-list"></div>

            <div class="attendance-stats" id="attendance-stats"></div>

            <div class="border-top pt-4 mt-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                    <div>
                        <h5 class="mb-1">سجل التفقد</h5>
                        <small class="text-muted">تظهر هنا سجلات Checkout المحفوظة دون تعديلها.</small>
                    </div>
                    <span id="history-loading" class="attendance-loading" role="status">جارٍ تحميل السجل...</span>
                </div>

                <form id="history-filter-form" class="attendance-history-filters mb-4">
                    <div>
                        <label for="history-from-date">من تاريخ</label>
                        <input id="history-from-date" type="date" class="form-control">
                    </div>
                    <div>
                        <label for="history-to-date">إلى تاريخ</label>
                        <input id="history-to-date" type="date" class="form-control">
                    </div>
                    <div>
                        <label for="history-trip">الرحلة</label>
                        <select id="history-trip" class="form-control select2">
                            <option value="">كل الرحلات</option>
                            @foreach($trips as $trip)
                                <option value="{{ $trip->id }}">{{ $trip->name === 'delivery' ? 'توصيل' : 'مدرسية' }} - {{ $trip->type === 'go' ? 'ذهاب' : 'إياب' }}{{ $trip->path ? ' - ' . $trip->path->name : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="history-type">الاتجاه</label>
                        <select id="history-type" class="form-control">
                            <option value="">كل الاتجاهات</option>
                            <option value="go">ذهاب</option>
                            <option value="back">إياب</option>
                        </select>
                    </div>
                    <div>
                        <label for="history-status">الحالة</label>
                        <select id="history-status" class="form-control">
                            <option value="">كل الحالات</option>
                            <option value="1">حاضر</option>
                            <option value="0">غائب</option>
                        </select>
                    </div>
                    <div class="attendance-history-actions">
                        <button type="submit" class="btn btn-primary">تطبيق الفلاتر</button>
                        <button id="reset-history-filters" type="button" class="btn btn-outline-secondary">إعادة تعيين</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover text-md-nowrap attendance-history-table" dir="rtl">
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>الرحلة</th>
                                <th>الاتجاه</th>
                                <th>المسار</th>
                                <th>حالة التفقد</th>
                                <th>حالة الارتباط</th>
                                <th>وقت التسجيل</th>
                                <th>الملاحظة</th>
                            </tr>
                        </thead>
                        <tbody id="attendance-history-body"></tbody>
                    </table>
                </div>
                <div id="attendance-history-empty" class="attendance-empty" hidden>لا توجد سجلات تفقد مطابقة.</div>
                <div id="attendance-pagination" class="attendance-pagination"></div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('js')
<script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
$(function () {
    var state = { student: null, request: null };
    var $student = $('#custom-attendance-student');
    var $report = $('#custom-attendance-report');

    function escapeHtml(value) {
        return $('<div>').text(value === null || value === undefined ? '' : value).html();
    }

    function selectionFilters() {
        return {
            type: $('#custom-attendance-type').val() || '',
            trip_id: $('#custom-attendance-trip').val() || '',
            bus_id: $('#custom-attendance-bus').val() || '',
            supervisor_id: $('#custom-attendance-supervisor').val() || '',
            path_id: $('#custom-attendance-path').val() || '',
            level: $('#custom-attendance-level').val() || ''
        };
    }

    function historyFilters(page) {
        return {
            student_id: state.student ? state.student.id : '',
            from_date: $('#history-from-date').val() || '',
            to_date: $('#history-to-date').val() || '',
            trip_id: $('#history-trip').val() || '',
            type: $('#history-type').val() || '',
            status: $('#history-status').val() || '',
            page: page || 1
        };
    }

    function showError(message) {
        $('#custom-attendance-error').text(message).prop('hidden', false);
    }

    function clearError() {
        $('#custom-attendance-error').text('').prop('hidden', true);
    }

    function clearReport() {
        state.student = null;
        if (state.request) {
            state.request.abort();
            state.request = null;
        }
        $report.prop('hidden', true);
        $('#attendance-history-body, #attendance-pagination, #student-summary, #student-current-trips, #attendance-stats').empty();
        $('#attendance-history-empty').prop('hidden', true);
        $('#history-loading').hide();
    }

    function renderSummary(summary) {
        var levels = summary.levels && summary.levels.length ? summary.levels.join('، ') : 'غير محددة';
        $('#student-summary').html(
            '<div class="attendance-summary__item"><small>اسم الطالب</small><strong>' + escapeHtml(summary.name) + '</strong></div>' +
            '<div class="attendance-summary__item"><small>ولي الأمر</small><strong>' + escapeHtml(summary.guardian) + '</strong></div>' +
            '<div class="attendance-summary__item"><small>المرحلة</small><strong>' + escapeHtml(levels) + '</strong></div>'
        );

        var trips = summary.current_trips || [];
        $('#student-current-trips').html(
            '<h6 class="mb-2">الرحلات الحالية</h6>' +
            (trips.length ? trips.map(function (trip) {
                return '<div class="attendance-trip-item"><strong>' + escapeHtml(trip.name) + '</strong> — ' +
                    escapeHtml(trip.direction) + ' — ' + escapeHtml(trip.path) + ' — ' + escapeHtml(trip.bus) +
                    (trip.supervisors && trip.supervisors.length ? ' — المشرف: ' + escapeHtml(trip.supervisors.join('، ')) : '') + '</div>';
            }).join('') : '<div class="attendance-trip-item">لا توجد رحلة حالية.</div>')
        );
    }

    function renderStats(stats) {
        $('#attendance-stats').html(
            '<div class="attendance-stat"><small>إجمالي سجلات التفقد</small><strong>' + escapeHtml(stats.total) + '</strong></div>' +
            '<div class="attendance-stat"><small>عدد مرات الحضور</small><strong>' + escapeHtml(stats.present) + '</strong></div>' +
            '<div class="attendance-stat"><small>عدد مرات الغياب</small><strong>' + escapeHtml(stats.absent) + '</strong></div>' +
            '<div class="attendance-stat"><small>آخر حضور</small><strong>' + escapeHtml(stats.last_attendance) + '</strong></div>'
        );
    }

    function renderHistory(rows) {
        var $body = $('#attendance-history-body');
        $('#attendance-history-empty').prop('hidden', rows.length > 0);
        $body.empty();

        rows.forEach(function (row) {
            var statusClass = row.status === 'حاضر' ? 'badge-success' : 'badge-danger';
            $body.append(
                '<tr>' +
                '<td>' + escapeHtml(row.date) + '</td>' +
                '<td>' + escapeHtml(row.trip) + '</td>' +
                '<td>' + escapeHtml(row.direction) + '</td>' +
                '<td>' + escapeHtml(row.path) + '</td>' +
                '<td><span class="badge ' + statusClass + '">' + escapeHtml(row.status) + '</span></td>' +
                '<td>' + escapeHtml(row.assignment_status) + '</td>' +
                '<td>' + escapeHtml(row.arrival_time) + '</td>' +
                '<td class="note-cell">' + escapeHtml(row.note) + '</td>' +
                '</tr>'
            );
        });
    }

    function renderPagination(pagination) {
        var $pagination = $('#attendance-pagination').empty();
        if (!pagination || pagination.last_page <= 1) return;

        for (var page = 1; page <= pagination.last_page; page++) {
            var $button = $('<button type="button" class="btn btn-sm ' + (page === pagination.current_page ? 'btn-primary' : 'btn-outline-primary') + '">' + page + '</button>');
            (function (pageNumber) {
                $button.on('click', function () { loadHistory(pageNumber); });
            })(page);
            $pagination.append($button);
        }
    }

    function loadHistory(page) {
        if (!state.student) return;
        clearError();
        $('#history-loading').show();
        if (state.request) state.request.abort();

        state.request = $.getJSON('{{ route('custom-attendance.history') }}', historyFilters(page))
            .done(function (data) {
                renderSummary(data.student);
                renderStats(data.stats);
                renderHistory(data.history || []);
                renderPagination(data.pagination);
            })
            .fail(function (xhr, status) {
                if (status !== 'abort') {
                    showError(xhr.status === 403 ? 'لا تملك صلاحية عرض هذا السجل.' : 'تعذر تحميل سجل التفقد حالياً.');
                }
            })
            .always(function () {
                $('#history-loading').hide();
                state.request = null;
            });
    }

    $('.select2').select2({ width: '100%', dir: 'rtl', allowClear: true });
    $student.select2({
        width: '100%',
        dir: 'rtl',
        allowClear: true,
        minimumInputLength: 1,
        placeholder: 'اكتب اسم الطالب للبحث',
        language: {
            inputTooShort: function () { return 'اكتب حرفاً واحداً على الأقل.'; },
            searching: function () { return 'جارٍ البحث...'; },
            noResults: function () { return 'لا يوجد طالب مطابق.'; }
        },
        ajax: {
            url: '{{ route('custom-attendance.students') }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return $.extend({}, selectionFilters(), { q: $.trim(params.term || '') });
            },
            processResults: function (data) { return data; }
        }
    });

    $('.selection-filter').on('change', function () {
        $student.val(null).trigger('change');
        clearReport();
        clearError();
    });

    $('#reset-selection-filters').on('click', function () {
        $('.selection-filter').val('').trigger('change');
        $student.val(null).trigger('change');
        clearReport();
        clearError();
    });

    $student.on('select2:select', function (event) {
        state.student = event.params.data;
        $report.prop('hidden', false);
        loadHistory(1);
    });

    $student.on('select2:clear', clearReport);
    $('#history-filter-form').on('submit', function (event) {
        event.preventDefault();
        loadHistory(1);
    });

    $('#reset-history-filters').on('click', function () {
        $('#history-filter-form').find('input, select').val('').trigger('change');
        loadHistory(1);
    });
});
</script>
@endsection
