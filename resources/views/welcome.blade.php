<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>تطبيق نقل حافلات المدرسة</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="{{URL::asset('assets/plugins/owl-carousel/owl.carousel.css')}}" rel="stylesheet" />
  <link href="{{URL::asset('assets/plugins/jqvmap/jqvmap.min.css')}}" rel="stylesheet">
  <link href="{{ asset('assets/css/styleHome.css') }}" rel="stylesheet">
</head>
<body>
  <!-- الهيدر - الهيرو -->
<header class="hero">
  <nav class="navbar navbar-expand-lg container py-2 px-2 fixed-top">
    <a class="navbar-brand me-3" href="https://aladhamedu.com/ar">
      <img src="{{ asset('assets/img/logo.png') }}" alt="شعار التطبيق" style="height: 30px; padding-right: 20px;" />
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
      <ul class="navbar-nav mb-0 d-flex align-items-center text-center">
        <li class="nav-item mx-2"><a class="nav-link" style="padding-right: 100px;" ></a></li>
        <li class="nav-item mx-2"><a class="nav-link" style="padding-right: 100px;" ></a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#features">المميزات</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#how-it-works">كيف يعمل التطبيق</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#video">الفيديو</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#contact">اتصل بنا</a></li>
        <li class="nav-item mx-2"><a class="nav-link" style="padding-right: 100px;" ></a></li>
        <li class="nav-item mx-2"><a class="nav-link" style="padding-right: 80px;" ></a></li>
        @if (Route::has('login'))
          @auth
            <li class="nav-item mx-2"><a href="{{ url('/home') }}" class="login-btn mt-3 mt-lg-0"><i class="fas fa-sign-in-alt" ></i> لوحة التحكم </a></li>
          @else
            <li class="nav-item mx-2"><a href="{{ route('login') }}" class="login-btn mt-3 mt-lg-0"><i class="fas fa-sign-in-alt" ></i> تسجيل الدخول </a></li>
          @endauth
        @endif
      </ul>
    </div>
  </nav>

  <div class="container d-flex align-items-center h-100">
    <div class="row align-items-center text-center text-md-end">
      <div class="col-md-7" data-aos="fade-right">
        <h1 class="hero-title">راحة وأمان في تنقل أطفالك</h1>
        <p class="lead mt-2">
          تطبيق ذكي يمكنك من تتبع حافلة طفلك لحظة بلحظة مع تنبيهات وصول فورية.
        </p>
        <div class="text-right">
          <a href="https://wa.me/+963940815015?text=مرحبًا%20أرغب%20في%20تسجيل%20طفلي%20في%20التطبيق" target="_blank" class="btn main-btn">
            سجل طفلك الآن
          </a>
        </div>
      </div>
      <div class="col-md-5" data-aos="fade-left">
        <img src="{{ asset('assets/img/login.jpg') }}" alt="حافلة المدرسة" class="hero-img img-fluid rounded shadow" />
      </div>
    </div>
  </div>
</header>


  <!-- المميزات -->
  <section class="features py-5" id="features" data-aos="fade-up" data-aos-duration="1000">
    <div class="container text-center">
      <h2 class="section-title">لماذا نحن؟</h2>
      <div class="row">
        <div class="col-md-4 mb-4">
          <div class="feature-card">
            <i class="fas fa-map-marker-alt fa-2x mb-3"></i>
            <h5>تتبع مباشر</h5>
            <p>تابع موقع الحافلة بدقة على الخريطة في أي وقت.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="feature-card">
            <i class="fas fa-bell fa-2x mb-3"></i>
            <h5>تنبيهات وصول</h5>
            <p>احصل على إشعار فور وصول طفلك للمنزل أو المدرسة.</p>
            <p>مع إشعارات التفقد و طلبات النقل</p>
          </div>
        </div>
        <div class="col-md-4 mb-4">
          <div class="feature-card">
            <i class="fas fa-shield-alt fa-2x mb-3"></i>
            <h5>سهولة تبديل الحافلة</h5>
            <p>نظام تبديل حافلة الطالب بضغطة واحدة في حال حدوث أمر طارئ.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- كيف يعمل التطبيق -->
  <section class="how-it-works py-5" id="how-it-works">
    <div class="container text-center">
      <h2 class="section-title mb-5" data-aos="fade-up">كيف يعمل التطبيق؟</h2>
      <div class="row">
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="150">
          <div class="step-card p-4 rounded shadow-sm position-relative">
            <div class="step-number">1</div>
            <h5>قم بتحميل التطبيق</h5>
            <p>متوفر على iOS وAndroid.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="350">
          <div class="step-card p-4 rounded shadow-sm position-relative">
            <div class="step-number">2</div>
            <h5>سجّل ولي الأمر</h5>
            <p>قم بإرسال بياناتك للدعم للتقني.</p>
          </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="550">
          <div class="step-card p-4 rounded shadow-sm position-relative">
            <div class="step-number">3</div>
            <h5>ابدأ التتبع</h5>
            <p>راقب تحركات الحافلة من التطبيق.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- قسم الفيديو -->
  <section class="video-section py-5 bg-light" id="video">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h2 class="section-title mb-5" data-aos="fade-up">شاهد التطبيق في العمل</h2>
          <div class="video-container rounded shadow-lg" data-aos="zoom-in">
            <div class="ratio ratio-16x9">
              <iframe src="{{ asset('assets/img/video_2025-06-19_10-58-16.mp4') }}" 
                      title="تطبيق نقل حافلات المدرسة" 
                      frameborder="0" 
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                      allowfullscreen></iframe>
            </div>
          </div>
          <p class="mt-4">شاهد كيف يمكن للتطبيق أن يجعل تنقل أطفالك أكثر أمانًا وسهولة</p>
        </div>
      </div>
    </div>
  </section>

  <!-- تواصل معنا -->
  <section class="contact py-5 bg-light" id="contact">
    <div class="container text-center" data-aos="fade-up">
      <h2 class="section-title mb-4">تواصل معنا</h2>
      <p class="mb-4">هل لديك استفسارات؟ نحن هنا لمساعدتك.</p>
      
      <div class="contact-method">
        <p class="contact-item">
          <span class="contact-label">قسم إدارة العلاقات العامة:</span>
          <a href="tel:+963940815015" class="contact-link">
            <i class="fas fa-phone contact-icon"></i> +963-940815015
          </a>
        </p>
        
        <p class="contact-item">
          <span class="contact-label">قسم الدعم التقني:</span>
          <a href="https://wa.me/+963940501503?text=مرحبًا%20أرغب%20في%20تسجيل%20طفلي%20في%20التطبيق" 
            class="contact-link whatsapp-link">
            <i class="fab fa-whatsapp contact-icon"></i> +963-940501503
          </a>
        </p>
      </div>
    </div>
  </section>

  <!-- الفوتر -->
  <footer class="text-center py-4" data-aos="fade-up">
    <div class="container">
      <div class="social-links mb-3">
        <a href="https://www.facebook.com/share/16TyeibeHY/" class="mx-2"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/aladhamsyschools?igsh=N2VxeGdobnlwZmE3" class="mx-2"><i class="fab fa-instagram"></i></a>
      </div>
      <p class="mb-0">&copy; 2025 تطبيق نقل حافلات مدرسة الأدهم الخاصة - جميع الحقوق محفوظة</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      once: true,
      duration: 800,
    });
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
          behavior: 'smooth'
        });
      });
    });

    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
  </script>
</body>
</html>