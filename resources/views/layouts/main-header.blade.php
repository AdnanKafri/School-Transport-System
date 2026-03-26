<!-- main-header opened -->
			<div class="main-header sticky side-header nav nav-item">
				<div class="container-fluid">
					<div class="main-header-left ">
						<div class="responsive-logo">
							<a href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/logo.png')}}" class="logo-1" alt="logo"></a>
							<a href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/logo-white.png')}}" class="dark-logo-1" alt="logo"></a>
							<a href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/favicon.png')}}" class="logo-2" alt="logo"></a>
							<a href="{{ url('/' . $page='index') }}"><img src="{{URL::asset('assets/img/brand/favicon.png')}}" class="dark-logo-2" alt="logo"></a>
						</div>
						<div class="app-sidebar__toggle" data-toggle="sidebar">
							<a class="open-toggle" href="#"><i class="header-icon fe fe-align-left" ></i></a>
							<a class="close-toggle" href="#"><i class="header-icons fe fe-x"></i></a>
						</div>
					</div>
					<div class="main-header-right">
						<ul class="nav">
							<li class="">
								<div class="dropdown  nav-itemd-none d-md-flex">
									<a href="#" class="d-flex  nav-item nav-link pl-0 country-flag1" data-toggle="dropdown" aria-expanded="false">
										<span class="avatar country-Flag mr-0 align-self-center bg-transparent"><img src="{{URL::asset('assets/img/flags/sy_flag.png')}}" alt="img"></span>
										<div class="my-auto">
											<strong class="mr-2 ml-2 my-auto">Arabic</strong>
										</div>
									</a>
									<div class="dropdown-menu dropdown-menu-left dropdown-menu-arrow" x-placement="bottom-end">
										<a href="#" class="dropdown-item d-flex">
											<span class="avatar  ml-3 align-self-center bg-transparent"><img src="{{URL::asset('assets/img/flags/us_flag.jpg')}}" alt="img"></span>
											<div class="d-flex">
												<span class="mt-2">English</span>
											</div>
										</a>
									</div>
								</div>
							</li>
						</ul>
						<div class="nav nav-item  navbar-nav-right ml-auto">
							<div class="nav-link" id="bs-example-navbar-collapse-1">
								<form class="navbar-form" role="search">
									<div class="input-group">
										<input type="text" class="form-control" placeholder="Search">
										<span class="input-group-btn">
											<button type="reset" class="btn btn-default">
												<i class="fas fa-times"></i>
											</button>
											<button type="submit" class="btn btn-default nav-link resp-btn">
												<svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
											</button>
										</span>
									</div>
								</form>
							</div>

							
							<div class="dropdown nav-item main-header-notification">
								<a class="new nav-link" href="#" id="notificationDropdown">
									<svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
										<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
										<path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
									</svg>
									<span class="pulse" id="notificationCount"></span>
								</a>
								<div class="dropdown-menu notifications-dropdown" aria-labelledby="notificationDropdown">
									<div class="menu-header-content bg-primary text-right">
										<div class="d-flex">
											<h6 class="dropdown-title mb-1 tx-15 text-white font-weight-semibold">الإشعارات</h6>
										</div>
									</div>
									<div class="main-notification-list Notification-scroll">
										<ul class="list-unstyled notifications-list" id="notificationsList">
											<!-- سيتم ملء الإشعارات هنا عبر الجافاسكريبت -->
										</ul>
									</div>
								</div>
							</div>


							<div class="nav-item full-screen fullscreen-button">
								<a class="new nav-link full-screen-link" href="#"><svg xmlns="http://www.w3.org/2000/svg" class="header-icon-svgs" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-maximize"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg></a>
							</div>
							<div class="dropdown main-profile-menu nav nav-item nav-link">
								<a class="profile-user d-flex" href=""><img alt="" src="{{URL::asset('assets/img/login.jpg')}}"></a>
								<div class="dropdown-menu">
									<div class="main-header-profile bg-primary p-3">
										<div class="d-flex wd-100p">
											<div class="main-img-user"><img alt="" src="{{URL::asset('assets/img/login.jpg')}}" class=""></div>
											<div class="mr-3 my-auto">
												<h6>{{ Auth::user()->name }}</h6><span>{{ Auth::user()->email }}</span>
											</div>
										</div>
									</div>
									<a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();"><i class="bx bx-log-out"></i>تسجيل خروج</a>
									<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
									@csrf
									</form>
								</div>
							</div>
							<div class="dropdown main-header-message right-toggle">
							</div>
						</div>
					</div>
				</div>
			</div>
<!-- /main-header -->




<style>
	.notifications-dropdown {
		width: 350px;
		max-height: 500px;
		overflow: hidden;
		border: 1px solid #eee;
		box-shadow: 0 5px 15px rgba(0,0,0,0.1);
	}

	.notifications-list {
		max-height: 400px;
		overflow-y: auto;
		padding: 0;
	}

	.notifications-list li {
		padding: 10px 15px;
		border-bottom: 1px solid #f5f5f5;
		transition: background-color 0.3s;
	}

	.notifications-list li:hover {
		background-color: #f9f9f9;
	}

	.notification-content {
		display: flex;
		flex-direction: column;
	}

	.notification-title {
		font-weight: bold;
		color: #333;
	}

	.notification-message {
		color: #666;
		font-size: 14px;
	}

	.notification-time {
		font-size: 12px;
		color: #999;
		margin-top: 5px;
		text-align: left;
	}

	#notificationCount {
		position: absolute;
		top: 5px;
		right: 5px;
		color: white;
		border-radius: 50%;
		width: 10px;
		height: 10px;
		font-size: 10px;
		display: flex;
		align-items: center;
		justify-content: center;
	}

	.dropdown-footer {
		padding: 10px;
		text-align: center;
		border-top: 1px solid #eee;
	}
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById("notificationDropdown").addEventListener("click", function () {
            fetch("{{ route('notifications.fetch') }}")
                .then(response => response.json())
                .then(data => {
                    let notificationList = document.querySelector(".notifications-list");
                    notificationList.innerHTML = "";
                    if (data.length > 0) {
                        data.forEach(notification => {
                            let timestamp = new Date(notification.created_at);
                            let formattedTime = timestamp.toLocaleDateString('ar-EG', {
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            });

                            let item = `
                                <li class="dropdown-item">
                                    <div class="notification-content">
                                        <strong>${notification.data.title}</strong>
                                        <span class="d-block">${notification.data.message}</span>
                                    </div>
                                    <span class="notification-time">${formattedTime}</span>
                                </li>`;
                            notificationList.innerHTML += item;
                        });
                    } else {
                        notificationList.innerHTML = `<li class="dropdown-item text-center">لا توجد إشعارات جديدة</li>`;
                    }
                })
                .catch(error => console.error("Error fetching notifications:", error));
        });
    });
</script>
