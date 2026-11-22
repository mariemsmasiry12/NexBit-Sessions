@extends('layouts.app')

@section('title', 'NexBit Sessions | من أول خطوة لحد الاحتراف')

@section('content')
<header class="navbar">
    <div class="container">
        <a href="#home" class="logo">NE<span>X</span>BIT</a>

        <nav class="nav-links">
            <a href="#home" class="active">الرئيسية</a>
            <a href="#tracks">المستويات</a>
            <a href="#sessions">السيشنات</a>
            <a href="#about">عن NexBit</a>
        </nav>

        <div class="nav-actions">
            <a href="{{ route('login') }}" class="login-link">تسجيل الدخول</a>
            <a href="{{ route('register') }}" class="btn btn-small">ابدأ الآن <span>←</span></a>
        </div>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="eyebrow"><span class="eyebrow-dot"></span> رحلتك في هندسة البرمجيات تبدأ هنا</div>

                <h1>ابدأ من أول خطوة،<br><span class="gradient-text">وكمّل لحد الاحتراف.</span></h1>

                <p class="hero-description">
                    سيشنات تفاعلية بتتدرج في المستوى، بتتعلم فيها بالتطبيق مش بالحفظ،
                    وتقدّمك محفوظ، وقاموس مصطلحات جاهز في أي شاشة.
                </p>

                <div class="hero-buttons">
                    <a href="#sessions" class="btn">استكشف السيشنات <span>←</span></a>
                    <a href="#about" class="text-link">اعرف أكتر عن NexBit <span>←</span></a>
                </div>

                <div class="hero-stats">
                    <div><strong>4 مستويات</strong><small>من Foundations لـ Professional</small></div>
                    <div><strong>Core + Extended</strong><small>مسار أساسي وإضافي لكل سيشن</small></div>
                    <div><strong>قاموس مصطلحات</strong><small>جاهز في أي شاشة</small></div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-image">
                    <img src="{{ asset('images/n-mark.png') }}" alt="NexBit" class="hero-n">
                </div>

                <div class="floating-card learning-card">
                    <div class="card-icon">✦</div>
                    <div>
                        <strong>كمّل من حيث وقفت</strong>
                        <small>تقدّمك محفوظ دايماً</small>
                    </div>
                </div>

                <div class="floating-card progress-card">
                    <strong>تقدّمك في السيشن</strong>
                    <div class="nb-bar"><i style="width: 40%"></i></div>
                </div>
                <div class="hero-decoration"></div>
            </div>
        </div>
    </section>

    <section class="trust-section">
        <div class="container">
            <p>تعلّم بطريقة بتوصّلك لسوق الشغل</p>
            <div class="trust-items">
                <span>✦ تعلّم</span>
                <span>✦ طبّق</span>
                <span>✦ ابنِ</span>
                <span>✦ احترف</span>
            </div>
        </div>
    </section>

    <section class="section" id="tracks">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-label">اختار مستواك</span>
                    <h2>مسار واضح <span class="gradient-text">خطوة بخطوة.</span></h2>
                    <p>كل مستوى بيبني على اللي قبله لحد ما توصل للاحتراف.</p>
                </div>
            </div>

            <div class="category-grid">
                <a href="#sessions" class="category-card">
                    <div class="category-icon">01</div>
                    <h3>Foundations</h3>
                    <p>أساسيات الحاسب والتفكير البرمجي</p>
                </a>
                <a href="#sessions" class="category-card">
                    <div class="category-icon">02</div>
                    <h3>Builder</h3>
                    <p>بناء تطبيقات حقيقية من الصفر</p>
                </a>
                <a href="#sessions" class="category-card">
                    <div class="category-icon">03</div>
                    <h3>Engineer</h3>
                    <p>تصميم الأنظمة وجودة الكود</p>
                </a>
                <a href="#sessions" class="category-card">
                    <div class="category-icon">04</div>
                    <h3>Professional</h3>
                    <p>الإنتاج ومراجعة الكود والمشاريع</p>
                </a>
            </div>
        </div>
    </section>

    <section class="section section-alt" id="sessions">
        <div class="container">
            <div class="section-heading">
                <div>
                    <span class="section-label">السيشنات</span>
                    <h2>ابدأ بأول <span class="gradient-text">سيشن.</span></h2>
                    <p>كل سيشن فيها موديولات تفاعلية، واختبار، وشارات.</p>
                </div>
            </div>

            <div class="course-grid">
                <article class="course-card">
                    <div class="course-cover gradient-text">01</div>
                    <div class="course-body">
                        <span class="course-tag">FOUNDATIONS</span>
                        <h3>إيه اللي بيحصل لما تدوس؟</h3>
                        <p>رحلة ضغطة زرار جوه الجهاز: من الـ Input لحد الـ Output.</p>
                        <div class="course-footer">
                            <span>Core + Extended</span>
                            <span>تفاعلي</span>
                        </div>
                        <a href="#" class="course-link">ادخل السيشن ←</a>
                    </div>
                </article>

                <article class="course-card soon">
                    <div class="course-cover">02</div>
                    <div class="course-body">
                        <span class="course-tag">قريباً</span>
                        <h3>السيشن الثانية</h3>
                        <p>هتتضاف قريباً.</p>
                    </div>
                </article>

                <article class="course-card soon">
                    <div class="course-cover">03</div>
                    <div class="course-body">
                        <span class="course-tag">قريباً</span>
                        <h3>السيشن الثالثة</h3>
                        <p>هتتضاف قريباً.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="section about-section" id="about">
        <div class="container">
            <div class="about-content">
                <span class="section-label">ليه NexBit؟</span>
                <h2>تعليم بيفتح <span class="gradient-text">أبواب جديدة.</span></h2>
                <p>
                    بنبني تجربة تعلّم بتجمع المعرفة والتطبيق العملي وفرص النمو،
                    وبتتدرج معاك من مبتدئ لحد ما تبقى محترف.
                </p>
                <a href="{{ route('register') }}" class="btn">ابدأ رحلتك <span>←</span></a>
            </div>

            <div class="nb-card about-list">
                <div class="about-item"><i>1</i><div><b>تفاعل مش حفظ</b><span>نشاط عملي في كل موديول.</span></div></div>
                <div class="about-item"><i>2</i><div><b>تقدّم محفوظ</b><span>كمّل من نفس النقطة في أي وقت.</span></div></div>
                <div class="about-item"><i>3</i><div><b>مسارين لكل سيشن</b><span>Core للأساسيات، وExtended لو عندك وقت.</span></div></div>
                <div class="about-item"><i>4</i><div><b>شارات وشهادات</b><span>إثبات لتقدّمك في آخر كل سيشن.</span></div></div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <span class="section-label">جاهز تبدأ؟</span>
        <h2>ابدأ رحلتك <span class="gradient-text">النهارده.</span></h2>
        <p>سجّل دخولك وكمّل من حيث وقفت.</p>
        <a href="{{ route('login') }}" class="btn">تسجيل الدخول <span>←</span></a>
    </section>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div>
                <a href="#home" class="logo">NE<span>X</span>BIT</a>
                <p>من أول خطوة لحد الاحتراف.</p>
            </div>
            <div class="footer-social">
                <a href="https://www.facebook.com/nexbit.software">Facebook</a>
                <a href="https://www.instagram.com/nexbit.software">Instagram</a>
                <a href="https://www.linkedin.com/company/nexbit-software/">LinkedIn</a>
            </div>
        </div>
        <div class="footer-bottom">© 2026 NexBit. جميع الحقوق محفوظة.</div>
    </div>
</footer>
@endsection
