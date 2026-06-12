@extends('layouts.front.home')

@section('css')
<style>
    @media (max-width: 767px) {
        .mobiles-img-area {
            margin: 30px 0px 90px 0px !important;
        }
        .mobiles-img {
            display: contents;
        }
    }
</style>
@endsection

@section('content')

    <section class="hero">
        <div class="hero-content">
            <h1>مرحباً بكم في منصة عائلة البهكلي</h1>
            <p class="lead">توثيق للفخر، وتواصل للأجيال، ومنصة تجمع أفراد العائلة في مكانٍ واحد</p>
            <div class="mt-4">
                <a href="#" class="btn btn-main px-4">المشجرة</a>
                <a href="#" class="btn btn-light px-4">انضم لنا</a>
            </div>
        </div>
    </section>

    <section id="about-us" class="section-padding bg-white">

        <div class="d-flex align-items-center justify-content-start mb-5">
            <div class="flex-grow-1 border-top" style="max-width: 20%; border: 3px solid #AEB0B2;"></div>
            <span class="ms-2 me-2 d-inline-block rounded-circle"
                style="width: 10px; height: 10px; background-color: #72b04c; margin-right: 0px !important; height: 15px; width: 15px;"></span>
            <h4 class="fw-bold mb-0">عن العائلة</h4>
        </div>

        <div class="container">
            <div class="row g-4" style="direction: ltr;">
                <div class="col-md-6">
                    <div class="row g-2">
                        <div class="col-7"><img src="{{ asset('front/assets/images/image 24.png') }}" class="about-img" alt=""></div>
                        <div class="col-5"><img src="{{ asset('front/assets/images/image.png') }}" class="about-img" alt=""></div>
                        <div class="col-5"><img src="{{ asset('front/assets/images/image 25.png') }}" class="about-img" alt=""></div>
                        <div class="col-7"><img src="{{ asset('front/assets/images/image 26.png') }}" class="about-img" alt=""></div>
                    </div>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <p style="line-height: 2;">منصة عائلة البهكلي الرقمية وُجدت لتقوية روابط المحبة والتواصل بين أفراد
                        العائلة. نسعى إلى توثيق إنجازاتنا وتنظيم مناسباتنا وإطلاق مبادرات تعزز من وحدتنا. نؤمن بأن
                        الأسرة القوية هي أساس المجتمع، ومن هنا جاءت فكرتنا.</p>
                    <ul class="list-unstyled mt-3" style="line-height: 45px;">
                        <li>نعزز الروابط بين أفراد العائلة ونبني جسورًا من المحبة. <span class="me-2">💛</span></li>
                        <li>نعتز بتاريخنا ونشارك المعرفة بين الأجيال. <span class="me-2">🤝</span></li>
                        <li>نقف بجانب بعضنا في كل الأوقات وندعم المحتاجين عبر صندوق الوقف. <span
                                class="me-2">📦</span></li>
                    </ul>
                    <a href="#" class="btn btn-outline-success mt-3">اقرأ المزيد</a>
                </div>
            </div>
        </div>

    </section>

    <section id="sections" class="section-padding bg-light">

        <div class="d-flex align-items-center justify-content-start mb-5">
            <div class="flex-grow-1 border-top" style="max-width: 20%; border: 3px solid #AEB0B2;"></div>
            <span class="ms-2 me-2 d-inline-block rounded-circle"
                style="width: 10px; height: 10px; background-color: #72b04c; margin-right: 0px !important; height: 15px; width: 15px;"></span>
            <h4 class="fw-bold mb-0">أقسام مختصرة</h4>
        </div>

        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-6">
                    <div class="bg-white rounded-3 shadow-sm p-4 h-100">
                        <h6 class="text-success fw-bold">الوقف</h6>
                        <p class="mt-2">مبادرة تكافلية لبناء الأجيال، تهدف لجمع التبرعات ودعم المحتاجين، وإدارة صندوق
                            الوقف لاستدامة الخير بين أفراد العائلة.</p>
                        <a href="#" class="btn btn-sm mt-3"
                            style="background-color: #84BD5E; color: #fff; border-radius: 10px; padding: 10px 20px;">استكشف
                            المزيد</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="bg-white rounded-3 shadow-sm p-4 h-100">
                        <h6 class="text-success fw-bold">المكتبة الإعلامية</h6>
                        <p class="mt-2">تضم مواد مرئية ومسموعة مثل الصور، الفيديوهات، اللقاءات والتقارير الخاصة
                            بالعائلة. نوثق لحظاتنا ومناسباتنا عبر الزمن.</p>
                        <a href="#" class="btn btn-sm mt-3"
                            style="background-color: #84BD5E; color: #fff; border-radius: 10px; padding: 10px 20px;">استكشف
                            المزيد</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="bg-white rounded-3 shadow-sm p-4 h-100">
                        <h6 class="text-success fw-bold">مؤلفات</h6>
                        <p class="mt-2">قسم خاص بمؤلفات أفراد العائلة من كتب، أبحاث، ومقالات. توثق مساهماتهم الفكرية
                            والعلمية وتعرض للجميع للاطلاع والفخر بما قدم.</p>
                        <a href="#" class="btn btn-sm mt-3"
                            style="background-color: #84BD5E; color: #fff; border-radius: 10px; padding: 10px 20px;">استكشف
                            المزيد</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="bg-white rounded-3 shadow-sm p-4 h-100">
                        <h6 class="text-success fw-bold">مؤسسات</h6>
                        <p class="mt-2">نافذة لاستعراض المؤسسات التجارية والخيرية لأفراد العائلة بهدف دعم بعضنا البعض
                            وتشجيع روح ريادة الأعمال والتعاون الاقتصادي.</p>
                        <a href="#" class="btn btn-sm mt-3"
                            style="background-color: #84BD5E; color: #fff; border-radius: 10px; padding: 10px 20px;">استكشف
                            المزيد</a>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <section id="posts" class="section-padding bg-white">

        <div class="d-flex align-items-center justify-content-start mb-5">
            <div class="flex-grow-1 border-top" style="max-width: 20%; border: 3px solid #AEB0B2;"></div>
            <span class="ms-2 me-2 d-inline-block rounded-circle"
                style="width: 10px; height: 10px; background-color: #72b04c; margin-right: 0px !important; height: 15px; width: 15px;"></span>
            <h4 class="fw-bold mb-0">إحصائيات العائلة</h4>
        </div>
        <div class="container">

            <div class="p-5 rounded-3 border bg-success bg-opacity-10 text-center">
                <div class="row text-center g-4">

                    <div class="col-6 col-md-3">
                        <div class="mb-2"><i class="bi bi-people" style="font-size: 2rem;"></i></div>
                        <h5 class="fw-bold">1000K</h5>
                        <p class="mb-0">عدد أفراد العائلة</p>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="mb-2"><i class="bi bi-calendar-event" style="font-size: 2rem;"></i></div>
                        <h5 class="fw-bold">50</h5>
                        <p class="mb-0">عدد المناسبات</p>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="mb-2"><i class="bi bi-trophy" style="font-size: 2rem;"></i></div>
                        <h5 class="fw-bold">20</h5>
                        <p class="mb-0">عدد المسابقات</p>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="mb-2"><i class="bi bi-journal-bookmark" style="font-size: 2rem;"></i></div>
                        <h5 class="fw-bold">35</h5>
                        <p class="mb-0">عدد المؤلفات</p>
                    </div>

                </div>
            </div>

        </div>

    </section>

    <section class="py-5 position-relative mobiles-img-area" style="background-color: #1e1e1e; margin: 120px 0px 160px 0px;">
        <div class="container">
          <div class="row align-items-center">
      
      
            <div class="col-md-6 text-center position-relative">
              <img src="{{ asset('front/assets/images/Group 1171275716.png') }}" class="img-fluid position-absolute top-50 start-50 translate-middle mobiles-img" style="height: 475px; z-index: 1;" alt="Mockup">
            </div>
            
            <div class="col-md-6 text-white text-center">
                <h3 class="fw-bold">تطبيق عائلة البهكلي</h3>
                <p class="text-success">منصة ذكية تجمعنا وتقربنا</p>
                <p>
                  تابع أخبار العائلة، أضف مناسبات ومسابقات، واطّلع على شجرة العائلة<br>
                  في مكان واحد. كل ما يخص عائلتنا بين يديك.
                </p>
                <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
                  <a href="#"><img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" style="height: 45px;"></a>
                  <a href="#"><img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" style="height: 45px;"></a>
                </div>
              </div>
      
          </div>
        </div>
    </section> 

    <section id="support">
        <div class="container my-5">
            <div class="support-box">

                <div class="row align-items-center g-4">

                    <div class="col-md-5 text-start">
                        <h2 class="section-title">للدعم الفني<span></span></h2>
                        <p class="text-muted mt-3">
                            انضم اليوم إلى "البهكلي"، واستمتع بتجربة عائلية فريدة لأحبائكم<br>من خلال نقرة واحدة!
                        </p>

                        <div class="contact-info mt-4 text-muted">
                            <p><i class="bi bi-phone"></i>+966548303000</p>
                            <p><i class="bi bi-envelope"></i><a href="mailto:walid@albhakly.com">walid@albhakly.com</a></p>
                            <p><i class="bi bi-geo-alt"></i>Riyadh</p>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <form>
                            <input type="text" class="form-control mb-3" placeholder="الاسم الكامل" required/>
                            <input type="text" class="form-control mb-3" placeholder="البريد الإلكتروني"required/>
                            <input type="text" class="form-control mb-3" placeholder="رقم الهاتف" />
                            <textarea class="form-control mb-3" rows="4" placeholder="اكتب رسالتك هنا" required></textarea>
                            <button type="submit" class="btn btn-send">إرسال</button>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <section id="asks" class="py-5 bg-white">
        <div class="d-flex align-items-center justify-content-start mb-5">
            <div class="flex-grow-1 border-top" style="max-width: 20%; border: 3px solid #AEB0B2;"></div>
            <span class="ms-2 me-2 d-inline-block rounded-circle"
                style="width: 10px; height: 10px; background-color: #72b04c; margin-right: 0px !important; height: 15px; width: 15px;"></span>
            <h4 class="fw-bold mb-0">الأسئلة الشائعة</h4>
        </div>
        <div class="container">

            <p class="text-start text-muted mb-4" style="font-size: 0.95rem; line-height: 1.8;">
                قسم يوفر إجابات سريعة وواضحة لأكثر الاستفسارات المتكررة حول التطبيق، ليسهّل على أفراد العائلة فهم طريقة
                استخدامه والخدمات التي يقدمها.
                قسم يوفر إجابات سريعة وواضحة لأكثر الاستفسارات المتكررة حول التطبيق، ليسهّل على أفراد العائلة فهم طريقة
                استخدامه والخدمات التي يقدمها.
                قسم يوفر إجابات سريعة وواضحة لأكثر الاستفسارات المتكررة حول التطبيق، ليسهّل على أفراد العائلة فهم طريقة
                استخدامه والخدمات التي يقدمها.
            </p>
            <div class="accordion" id="faqAccordion">

                <div class="accordion-item mb-3 border rounded shadow-sm">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                            ما هو تطبيق عائلة البهكلي؟
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body bg-success bg-opacity-10">
                            <ul class="mb-0">
                                <li>تطبيق مخصص لأفراد عائلة البهكلي، بهدف تعزيز التواصل، حفظ الإرث العائلي، وتنظيم
                                    الفعاليات والمبادرات التربوية والتعليمية.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 border rounded shadow-sm">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            هل يمكن لأي فرد من العائلة التسجيل؟
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">  
                        <div class="accordion-body bg-success bg-opacity-10">
                            <ul class="mb-0">
                                <li>نعم، يمكن لأي فرد من العائلة التسجيل باستخدام بياناته الصحيحة والموافقة على الشروط.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 border rounded shadow-sm">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq3">
                            ما هي المشتركة العائلية؟
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body bg-success bg-opacity-10">
                            <ul class="mb-0">
                                <li>نظام يتيح التواصل والتعاون بين أفراد العائلة في المناسبات، المبادرات، والمشاريع الجماعية.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 border rounded shadow-sm">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq4">
                            كيف يمكنني المشاركة في الوقف العائلي؟
                        </button>
                    </h2>
                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body bg-success bg-opacity-10">
                            <ul class="mb-0">
                                <li>عبر صفحة الوقف داخل التطبيق، يمكنك الاطلاع على المشاريع القائمة والمساهمة بها إلكترونيًا.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 border rounded shadow-sm">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq5">
                            هل يمكنني متابعة الفعاليات والمسابقات من التطبيق؟
                        </button>
                    </h2>
                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body bg-success bg-opacity-10">
                            <ul class="mb-0">
                                <li>نعم، كل الفعاليات والمناسبات والمسابقات محدثة باستمرار ويمكنك متابعتها من خلال التطبيق.</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

@endsection

@section('script')
    <script>
        $('.front-home').addClass(['active', 'text-success']);
    </script>
@endsection
