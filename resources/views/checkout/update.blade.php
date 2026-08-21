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
							<h4 class="content-title mb-0 my-auto">إدارة الرحلات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل التفقد </span>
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
                                <form action="{{ route('checkout.update', $checkout->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <!-- اسم الطالب -->
                                    <div class="mb-3">
                                        <label for="student_name" class="form-label">اسم الطالب {{$checkout->student->name}}</label>
                                        <input type="hidden" name="student_id" value="{{ old('student_id', $checkout->student_id) }}">
                                        <input type="hidden" name="trip_id" value="{{ old('trip_id', $checkout->trip_id) }}">
                                    </div>

                                    <!-- الحالة -->
                                    <div class="mb-3">
                                        <label for="checkout" class="form-label">الحالة</label>
                                        <select class="select form-control @error('checkout') is-invalid @enderror" 
                                                id="checkout" 
                                                name="checkout" 
                                                required>
                                            <option value="" disabled {{ old('checkout', $checkout->checkout) === null ? 'selected' : '' }}>اختر الحالة</option>
                                            <option value="1" {{ old('checkout', $checkout->checkout) == 1 ? 'selected' : '' }}>موجود</option>
                                            <option value="0" {{ old('checkout', $checkout->checkout) == 0 ? 'selected' : '' }}>غير موجود</option>
                                        </select>
                                        @error('checkout')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- الملاحظات -->
                                    <div class="mb-3">
                                        <label for="note" class="form-label">الملاحظات</label>
                                        <input type="text" class="form-control @error('note') is-invalid @enderror" 
                                            id="note" 
                                            name="note" 
                                            value="{{ old('note', $checkout->note) }}">
                                        @error('note')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- زر التحديث -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">تعديل التفقد</button>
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
