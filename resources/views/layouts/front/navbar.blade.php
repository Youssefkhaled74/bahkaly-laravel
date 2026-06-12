<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url(route('front/home')) }}">
            <img src="{{ asset('front/assets/images/logo.png') }}" alt="" height="55">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link front-home" href="{{ url(route('front/home')) }}">الصفحة الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link about-home" href="{{ url(route('front/home')) }}#about-us">نبذة عنا</a></li>
                <li class="nav-item"><a class="nav-link sections-home" href="{{ url(route('front/home')) }}#sections">التصنيفات</a></li>
                <li class="nav-item"><a class="nav-link posts-home" href="{{ url(route('front/home')) }}#posts">المنشورات</a></li>
                <li class="nav-item"><a class="nav-link support-home" href="{{ url(route('front/home')) }}#support">الدعم الفني</a></li>
                <li class="nav-item"><a class="nav-link asks-home" href="{{ url(route('front/home')) }}#asks">استفسارات</a></li>
                <li class="nav-item"><a class="nav-link front-privacy-policy" href="{{ url(route('front/privacy-policy')) }}">سياسةالخصوصية</a></li>
            </ul>
            <a class="btn btn-success ms-3" href="#">دخول / تسجيل</a>
        </div>
    </div>
</nav>