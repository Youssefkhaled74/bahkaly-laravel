<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>منصة عائلة البهكلي</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f9f9f9;
            overflow-x: hidden;
        }

        .hero {
            background-image: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
            background-size: cover;
            background-position: center;
            color: white;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 2.5rem;
        }

        .btn-main {
            background-color: #72b04c;
            color: white;
        }

        .section-padding {
            padding: 60px 0;
        }

        .about-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .mission-icon {
            font-size: 1.2rem;
        }

        .accordion-button {
            background-color: white;
            color: #000;
            transition: background-color 0.3s ease;
        }

        /* عند الفتح فقط: لون أخضر */
        .accordion-button:not(.collapsed) {
            background-color: #72b04c !important;
            color: white !important;
            box-shadow: none;
        }

        /* محتوى الإجابة */
        .accordion-body {
            background-color: #f9fff4;
        }

        .accordion-body ul {
            padding-right: 1.5rem;
            list-style-type: disc;
            color: #000;
        }

        .support-box {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-weight: 800;
            color: #333;
        }

        .section-title span {
            display: block;
            width: 40px;
            height: 3px;
            background-color: #72b04c;
            margin-top: 10px;
            border-radius: 4px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
        }

        .btn-send {
            background-color: #72b04c;
            color: white;
            padding: 10px;
            border-radius: 10px;
            width: 100%;
            font-weight: bold;
        }

        .btn-send:hover {
            background-color: #5fa03f;
        }

        .contact-info i {
            color: #72b04c;
            margin-left: 5px;
        }

        @media (max-width: 767px) {
            .support-box {
                padding: 20px;
            }
        }
    </style>
    @yield('css')
</head>

<body>

    @include('layouts.front.navbar')
    @yield('content')
    @include('layouts.front.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    @yield('script')
</body>

</html>
