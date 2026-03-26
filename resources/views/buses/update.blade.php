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
							<h4 class="content-title mb-0 my-auto">إدارة الباصات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/تعديل الباص  </span>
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
								    <form action="{{ route('bus.update', $bus->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="mb-3">
                                            <label for="name" class="form-label">اسم الباص</label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $bus->name) }}">
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="number_of_seats" class="form-label">عدد المقاعد</label>
                                            <input type="number" class="form-control @error('number_of_seats') is-invalid @enderror" id="number_of_seats" name="number_of_seats" value="{{ old('number_of_seats', $bus->number_of_seats) }}">
                                            @error('number_of_seats')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-primary">تعديل الباص</button>
                                            <a href="{{ route('bus.index') }}" class="btn btn-secondary" style="margin-right: 10px;">العودة</a>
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