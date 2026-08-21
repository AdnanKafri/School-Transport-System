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
							<h4 class="content-title mb-0 my-auto">إدارة الطلاب</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/إضافة طالب جديد</span>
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
								    <form action="{{ route('student.store') }}" method="POST" data-form-ux>
                                        @csrf

                                        <div class="mb-3">
                                            <label for="name" class="form-label">اسم الطالب</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" autofocus>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="exampleInputEmail1">اسم الأب</label>
                                                    <select id="user_id" name="user_id" class="form-control select2 @error('user_id') is-invalid @enderror" data-placeholder="Choose a parent" required>
                                                        <option value="">اختر الأب</option>
                                                        @foreach($users as $user)
                                                            <option value="{{ $user->id }}" {{ (string) old('user_id') === (string) $user->id ? 'selected' : '' }}>{{ $user->name }}{{ $user->email ? ' - ' . $user->email : '' }}</option>
                                                        @endforeach
                                                    </select>
                                            @error('user_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="gender">الجنس</label>
                                            <select id="gender" name="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>اختر الجنس</option>
                                                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>ذكر</option>
                                                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>أنثى</option>
                                            </select>
                                            @error('gender')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                     <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">إضافة الطالب</button>
                                        <a href="{{ route('student.index') }}" class="btn btn-secondary" style="margin-right: 10px;">العودة</a>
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
