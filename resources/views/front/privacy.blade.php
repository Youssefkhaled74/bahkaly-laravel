@extends('layouts.front.home')

@section('css')
@endsection

@section('content')

    <section>
        <div class="container my-5">
            <div class="policy-box">

                <!-- English Section -->
                <h4 class="mb-3 text-center">Privacy Policy (English) <i class="bi bi-info-circle lang-icon"></i></h4>
                <p class="text-muted mb-2" style="direction: ltr;"><small><strong>Last updated:</strong> May 15, 2025</small></p>
                <p style="direction: ltr;">
                    This application is designed exclusively for private family use. It allows family members to join
                    groups and participate in internal events, competitions, and data tracking in a secure and private
                    environment.
                </p>
                <p style="direction: ltr;">
                    It also aims to enhance family connectivity, interaction, and engagement among relatives through
                    user-friendly communication features.
                </p>

                <ol class="mt-4" style="direction: ltr;">
                    <li><strong>Information We Collect</strong>
                        <ul>
                            <li>Basic profile data (name, age, or nickname).</li>
                            <li>Participation records in events or competitions.</li>
                            <li>No sensitive or financial information is collected.</li>
                        </ul>
                    </li>
                    <li><strong>Use of Information</strong>
                        <ul>
                            <li>Helping family members stay connected.</li>
                            <li>Statistics and feedback to enhance family interaction.</li>
                        </ul>
                    </li>
                    <li><strong>Data Sharing</strong>
                        <p>This is a private family-only application. No user data is shared with third parties. All
                            data is only used internally by authorized users.</p>
                    </li>
                    <li><strong>Children’s Privacy</strong>
                        <p>As the app may be used by children under parental supervision, we do not knowingly collect
                            any personal information from minors without explicit consent.</p>
                    </li>
                    <li><strong>Contact</strong>
                        <p>For any questions about this privacy policy, please contact us at: <a
                                href="mailto:info@albakhaly.com">info@albakhaly.com</a></p>
                    </li>
                </ol>

                <!-- Divider -->
                <div class="section-divider"></div>

                <!-- Arabic Section -->
                <h4 class="mb-3 text-center">سياسة الخصوصية (بالعربية) <i class="bi bi-info-circle lang-icon"></i></h4>
                <p class="text-muted mb-2"><small>آخر تحديث: 15 مايو 2025</small></p>
                <p>هذا التطبيق مخصص للاستخدام العائلي فقط، يتيح لأفراد العائلة التفاعل والمشاركة في الفعاليات
                    والمسابقات، ضمن بيئة آمنة وخاصة.</p>

                <p>يهدف أيضًا إلى تعزيز التواصل بين أفراد العائلة من خلال واجهة سهلة الاستخدام وميزات تفاعلية مميزة.</p>

                <ol class="mt-4">
                    <li><strong>المعلومات التي نقوم بجمعها</strong>
                        <ul>
                            <li>معلومات بسيطة مثل الاسم أو اللقب والعمر.</li>
                            <li>سجلات المشاركة في الفعاليات أو المسابقات.</li>
                            <li>لا يتم جمع أي بيانات مالية أو حساسة.</li>
                        </ul>
                    </li>
                    <li><strong>استخدام المعلومات</strong>
                        <ul>
                            <li>تعزيز الترابط بين أفراد العائلة.</li>
                            <li>تقديم إحصائيات تساعد في تحسين التفاعل العائلي.</li>
                        </ul>
                    </li>
                    <li><strong>مشاركة البيانات</strong>
                        <p>هذا التطبيق خاص بالعائلة فقط. لا يتم مشاركة أية معلومات مع أطراف خارجية. جميع البيانات تبقى
                            ضمن النظام الداخلي للمستخدمين المخوّلين.</p>
                    </li>
                    <li><strong>خصوصية الأطفال</strong>
                        <p>في حال استخدام الأطفال للتطبيق، يتم ذلك تحت إشراف الوالدين. ولا يتم جمع معلومات شخصية دون إذن
                            صريح.</p>
                    </li>
                    <li><strong>التواصل معنا</strong>
                        <p>لأي استفسار بخصوص سياسة الخصوصية، يرجى التواصل على: <a
                                href="mailto:info@albakhaly.com">info@albakhaly.com</a></p>
                    </li>
                </ol>

            </div>

            <p class="footer-note">جميع الحقوق محفوظة © 2025 لعائلة الهيكلي</p>
        </div>
    </section>

@endsection

@section('script')
    <script>
        $('.front-privacy-policy').addClass(['active', 'text-success']);
    </script>
@endsection