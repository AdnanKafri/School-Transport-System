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
    .badge-admin {
    background-color: #ffcccc;
    color: #660000;
}

.badge-parent {
    background-color: #cce5ff;
    color: #004085;
}

.badge-supervisor {
    background-color: #fff3cd;
    color: #856404;
}

.badge {
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}

.users-actions-column,
.user-actions-cell {
    width: 190px;
    min-width: 190px;
    white-space: nowrap;
}

.user-actions {
    display: inline-flex;
    flex-wrap: nowrap;
    align-items: center;
    justify-content: center;
    gap: .375rem;
    min-width: max-content;
    white-space: nowrap;
}

.user-actions .user-action-form {
    display: flex;
    margin: 0;
}

.user-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    padding: 0;
    flex: 0 0 36px;
}

</style>
@endsection
@section('page-header')
				<!-- breadcrumb -->
				<div class="breadcrumb-header justify-content-between">
					<div class="my-auto">
						<div class="d-flex">
							<h4 class="content-title mb-0 my-auto">إدارة المستخدمين</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ المستخدمين</span>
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

@if (session('temporary_credentials'))
    <div class="alert alert-warning" role="alert">
        <strong>Temporary login credentials (shown once):</strong>
        <span class="ml-2">{{ session('temporary_credentials.email') }}</span>
        <code class="ml-2" id="temporary-password">{{ session('temporary_credentials.password') }}</code>
        <button type="button" class="btn btn-sm btn-outline-dark ml-2" data-copy-credentials="{{ session('temporary_credentials.email') }} / {{ session('temporary_credentials.password') }}">Copy credentials</button>
        <div class="small mt-1">Give these credentials to the user securely. The password is stored as a hash and cannot be retrieved later.</div>
    </div>
@endif
<!-- validation  end -->

@if($deletionReviewUser)
<div class="card border-warning mb-4" id="guardian-deletion-review">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0">معالجة الطلاب قبل تعطيل حساب ولي الأمر</h5>
    </div>
    <div class="card-body" dir="rtl">
        <p class="mb-3">
            لا يمكن تعطيل حساب <strong>{{ $deletionReviewUser->name }}</strong> قبل معالجة الطلاب المرتبطين به.
            يمكنك إعادة إسناد جميع الطلاب إلى ولي أمر نشط مع الحفاظ على أرقامهم وسجل النقل والحضور.
        </p>
        <form action="{{ route('users.reassign-students-and-delete', $deletionReviewUser->id) }}" method="POST">
            @csrf
            <div class="row align-items-end">
                <div class="col-lg-5 mb-3">
                    <label for="replacement-guardian" class="font-weight-bold">ولي الأمر البديل</label>
                    <select id="replacement-guardian" name="guardian_id" class="form-control select2 @error('guardian_id') is-invalid @enderror" data-placeholder="اختر ولي الأمر البديل" required>
                        <option value=""></option>
                        @foreach($guardians as $guardian)
                            @if($guardian->id !== $deletionReviewUser->id)
                                <option value="{{ $guardian->id }}" {{ (string) old('guardian_id') === (string) $guardian->id ? 'selected' : '' }}>
                                    {{ $guardian->name }}{{ $guardian->email ? ' - ' . $guardian->email : '' }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('guardian_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-lg-7 mb-3">
                    <div class="border rounded p-3 bg-light">
                        <div class="font-weight-bold mb-2">الطلاب المرتبطون بالحساب</div>
                        @foreach($deletionReviewUser->students as $student)
                            <label class="d-flex align-items-center mb-2">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}" class="ml-2" {{ in_array((string) $student->id, array_map('strval', (array) old('student_ids', $deletionReviewUser->students->pluck('id')->all())), true) ? 'checked' : '' }}>
                                <span>{{ $student->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('student_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="las la-user-check"></i> إعادة إسناد الطلاب وتعطيل الحساب
            </button>
        </form>

        <hr class="my-4">

        <div class="border border-danger rounded p-3">
            <h6 class="text-danger font-weight-bold">حذف الطلاب وتعطيل الحساب</h6>
            <p class="small mb-3">
                استخدم هذا الخيار فقط إذا كان الطلاب سيخرجون من الاستخدام نهائياً.
                سيتم تعطيل الطلاب والحساب فقط، وستبقى سجلات الرحلات والحضور والنقل محفوظة.
                لا يمكن تنفيذ العملية إذا كان أي طالب مرتبطاً برحلة حالية.
            </p>
            <form id="delete-students-and-deactivate-form" action="{{ route('users.delete-students-and-deactivate', $deletionReviewUser->id) }}" method="POST">
                @csrf
                @foreach($deletionReviewUser->students as $student)
                    <input type="hidden" name="student_ids[]" value="{{ $student->id }}">
                @endforeach
                <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#confirm-delete-students-modal">
                    <i class="las la-user-times"></i> حذف الطلاب المرتبطين ثم تعطيل حساب ولي الأمر
                </button>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="confirm-delete-students-modal" tabindex="-1" role="dialog" aria-labelledby="confirm-delete-students-title" aria-hidden="true" dir="rtl">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="confirm-delete-students-title">تأكيد حذف الطلاب وتعطيل الحساب</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="إغلاق"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">هل أنت متأكد من متابعة هذه العملية؟</p>
                <ul class="mb-0">
                    <li>سيتم إخراج الطلاب المحددين من الاستخدام عبر حذفهم حذفاً منطقياً فقط.</li>
                    <li>سيتم تعطيل حساب ولي الأمر.</li>
                    <li>ستبقى الرحلات وسجلات Checkout والحضور والنقل والتاريخ محفوظة.</li>
                    <li>ستتوقف العملية بالكامل إذا كان أحد الطلاب مرتبطاً برحلة حالية.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">إلغاء</button>
                <button type="submit" form="delete-students-and-deactivate-form" class="btn btn-danger">
                    تأكيد الحذف والتعطيل
                </button>
            </div>
        </div>
    </div>
</div>
@endif


<!-- row -->
<div class="row">
		<!--div-->
		<div class="col-xl-12">
		<div class="card mg-b-20">
			<div class="card-header pb-0">
				<div class="d-flex justify-content-between">
					<h4 class="card-title mg-b-0">جدول المستخدمين</h4>
					<i class="mdi mdi-dots-horizontal text-gray"></i>
				</div>
			</div>
			<div class="col-sm-4 col-md-4">
		
			<div class="card-body">
				    <a class="btn ripple btn-warning" href="{{ route('users.create') }}">إضافة مستخدم جديد</a>
				</div>
			</div>
		
			<div class="card-body">
				<div class="table-responsive">
					<table id="example1" class="table key-buttons text-md-nowrap">
						<thead>
							<tr>
								<th class="border-bottom-0">#</th>
								<th class="border-bottom-0">الاسم</th>
								<th class="border-bottom-0">الإيميل</th>
								<th class="border-bottom-0">الدور</th>
								<th class="border-bottom-0">رقم الهاتف الأول</th>
								<th class="border-bottom-0">رقم الهاتف الثاني</th>
								<th class="border-bottom-0">العنوان</th>
														<th class="border-bottom-0 users-actions-column">الأدوات</th>
							</tr>
						</thead>
						<tbody>
							@foreach($users as $user)
								<tr>
									<td class="text-center">{{ $loop->iteration }}</td>
									<td>{{ $user->name }}</td>
									<td>{{ $user->email }}</td>
									<td>
										@if (!empty($user->getRoleNames()))
											@foreach ($user->getRoleNames() as $role)
												@if ($role == 'Admin')
													<label class="badge badge-admin">{{ $role }}</label>
												@elseif ($role == 'parent')
													<label class="badge badge-parent">{{ $role }}</label>
												@elseif ($role == 'supervisor')
													<label class="badge badge-supervisor">{{ $role }}</label>
												@endif
											@endforeach
										@endif
									</td>
									<td>{{$user->first_phone}}</td>
									<td>{{$user->secound_phone}}</td>
									<td>{{$user->location}}</td>
									<td class="text-center align-middle user-actions-cell">
										<div class="user-actions">
										<a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-info" title="Edit user" aria-label="Edit user">
											<i class="las la-pen"></i>
										</a>
										<form action="{{ route('users.reset-password', $user->id) }}" method="POST" class="user-action-form" onsubmit="return confirm('Generate a new temporary password for this user?');">
											@csrf
											<button type="submit" class="btn btn-sm btn-warning" title="Generate temporary password" aria-label="Generate temporary password">
												<i class="las la-key"></i>
											</button>
										</form>

										<form action="{{ route('users.destroy', $user->id) }}" method="POST" class="user-action-form" onsubmit="return confirm('هل أنت متأكد من أنك تريد حذف المستخدم؟؟');">
											@csrf
											@method('DELETE')
											<button type="submit" class="btn btn-sm btn-danger" title="Delete user" aria-label="Delete user">
												<i class="las la-trash"></i> 
											</button>
										</form>
										@if($user->role == 'parent')
										<a href="{{ route('users.show', $user->id) }}" class="btn btn-warning btn-sm text-white shadow-sm" title="View parent details" aria-label="View parent details">
											<i class='bx bx-show' style="color: white; font-size: 15px;"></i>
										</a>
										@endif
										</div>
									</td>
								</tr> 
				            @endforeach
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
<script src="{{URL::asset('assets/plugins/select2/js/select2.min.js')}}"></script>
<script>
    $(function () {
        $('#replacement-guardian').select2({
            width: '100%',
            dir: 'rtl',
            allowClear: true,
            placeholder: $('#replacement-guardian').data('placeholder')
        });

        @if($deletionReviewUser)
            document.getElementById('guardian-deletion-review')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        @endif
    });
</script>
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
    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-copy-credentials]');
        if (!button) return;

        const text = button.dataset.copyCredentials || button.dataset.copyEmail;
        if (!text) return;

        const copy = navigator.clipboard && navigator.clipboard.writeText
            ? navigator.clipboard.writeText(text)
            : Promise.reject(new Error('Clipboard API unavailable'));

        copy.then(function () {
            const originalTitle = button.getAttribute('title');
            const originalLabel = button.getAttribute('aria-label');
            button.setAttribute('title', 'Copied');
            button.setAttribute('aria-label', 'Copied');
            button.classList.add('copy-complete');
            setTimeout(() => {
                if (originalTitle) button.setAttribute('title', originalTitle);
                else button.removeAttribute('title');
                if (originalLabel) button.setAttribute('aria-label', originalLabel);
                else button.removeAttribute('aria-label');
                button.classList.remove('copy-complete');
            }, 1500);
        }).catch(function () {
            window.prompt('Copy this value:', text);
        });
    });
</script>

@endsection
