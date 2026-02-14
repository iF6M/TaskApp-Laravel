<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تطبيق المهام</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { font-family: 'Cairo', sans-serif; }</style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">مدير المهام</a>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container text-center text-md-start">
        <div class="row text-center text-md-start">

            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">مدير المهام</h5>
                <p>تطبيق بسيط وقوي لإدارة مهامك اليومية، مبني باستخدام Laravel و Bootstrap لضمان السرعة والكفاءة.</p>
            </div>

            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3 text-center">
                <h5 class="text-uppercase mb-4 font-weight-bold text-primary">المطور</h5>
                <p>تم التطوير بواسطة <strong>iF6M</strong></p>
                <a href="https://github.com/iF6M" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-4">
                    <i class="fab fa-github me-2"></i> تابعني على GitHub
                </a>
            </div>

        </div>

        <hr class="mb-4">

        <div class="row align-items-center">
            <div class="col-md-12 text-center">
                <p class="small mb-0">
                    © 2026 جميع الحقوق محفوظة | صُنع بشغف باستخدام
                    <span class="text-danger">❤</span> ولارفيل
                </p>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
