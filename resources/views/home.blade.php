<!doctype html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>الصفحة الرئيسية — Nature UI</title>
    <style>
        :root {
            --bg: #eef5f0;
            --card: #fffffffa;
            --accent: #36a26a;
            --accent-d: #2c7e54;
            --text: #1f2a24;
            --muted: #6b6f69;
            --stroke: #e4e7e3;
            --radius: 22px;
            --shadow: 0 10px 30px rgba(0, 0, 0, .10), 0 2px 10px rgba(0, 0, 0, .06);
        }

        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Arial, system-ui
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--bg);
            min-height: 100dvh;
            height: 100dvh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }

        .bg img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 1.2s ease, transform 10s ease;
            filter: none;
            opacity: 0;
        }

        .bg img.active {
            opacity: 1;
            transform: scale(1.04);
        }

        .bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255, 255, 255, .35);
            backdrop-filter: saturate(120%) blur(1px);
        }

        header {
            padding: 14px 24px;
            background: rgba(255, 255, 255, .7);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
            position: relative;
            z-index: 5;
            border-bottom: 1px solid var(--stroke);
            backdrop-filter: blur(8px);
        }

        header h2 {
            margin: 0;
            font-size: 22px;
            color: var(--accent-d);
            letter-spacing: .2px
        }

        .sub-btn {
            all: unset;
            cursor: pointer;
            padding: 10px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, var(--accent), #46bf7d);
            box-shadow: var(--shadow);
            transition: .25s;
        }

        .sub-btn:hover {
            transform: translateY(-2px)
        }

        main {
            flex: 1;
            position: relative;
            z-index: 4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px;
            height: calc(100dvh - 64px);
        }

        .circle {
            position: relative;
            width: min(94vw, 780px);
            height: min(94vw, 780px);
            display: grid;
            place-items: center;
        }

        .center-btn {
            position: absolute;
            width: 170px;
            height: 170px;
            border-radius: 28px;
            background: linear-gradient(135deg, var(--accent), #43c178);
            color: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 14px 36px rgba(0, 0, 0, .18);
            transition: .25s;
            cursor: pointer;
            z-index: 3;
            border: 2px solid #ffffff40;
        }

        .center-btn:hover {
            transform: scale(1.04) translateZ(0)
        }

        .center-btn svg {
            width: 46px;
            height: 46px;
            fill: #fff
        }

        .menu-item {
            --btn: 120px;
            --petal-r: calc(var(--btn) / 2 + 18px);
            position: absolute;
            width: 120px;
            height: 120px;
            background: var(--card);
            color: var(--accent-d);
            font-weight: 700;
            font-size: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: .25s;
            will-change: transform, box-shadow;
            border: 1px solid var(--stroke);
            isolation: isolate;
        }

        .menu-item svg {
            width: 34px;
            height: 34px;
            fill: var(--accent-d)
        }

        .menu-item:hover {
            transform: translateY(-3px) scale(1.04);
            box-shadow: 0 12px 35px rgba(0, 0, 0, .14);
            background: #fff;
        }


        .shape-circle {
            border-radius: 50%
        }

        .shape-hex {
            clip-path: polygon(25% 6%, 75% 6%, 100% 50%, 75% 94%, 25% 94%, 0 50%);
        }

        .shape-diamond {
            transform: rotate(45deg);
        }

        .shape-diamond .content {
            transform: rotate(-45deg);
        }

        .shape-diamond>* {
            transform: rotate(-45deg)
        }

        .shape-squircle {
            border-radius: 30%/40%
        }

        .shape-leaf {
            clip-path: polygon(50% 5%,
                    78% 12%,
                    94% 40%,
                    80% 78%,
                    50% 95%,
                    20% 78%,
                    6% 40%,
                    22% 12%);
            transform: scale(1.05);
        }


        .shape-pill {
            border-radius: 999px
        }

        .menu-item span {
            line-height: 1.1
        }

        @media (max-width: 820px) {
            .center-btn {
                width: 150px;
                height: 150px;
                font-size: 16px
            }

            .menu-item {
                width: 102px;
                height: 102px;
                font-size: 12px
            }

            .menu-item svg {
                width: 28px;
                height: 28px
            }
        }

        @media (max-width: 520px) {
            .center-btn {
                width: 120px;
                height: 120px;
                font-size: 13px
            }

            .menu-item {
                width: 84px;
                height: 84px;
                font-size: 10px
            }

            .menu-item svg {
                width: 22px;
                height: 22px
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .bg img {
                transition: none;
                transform: none
            }

            .menu-item,
            .center-btn {
                transition: none
            }

            .petals {
                transition: none
            }
        }
    </style>
</head>

<body>
    <div class="bg" aria-hidden="true">
        <img id="bgA" alt="">
        <img id="bgB" alt="">
    </div>

    <header>
        <h2><span id="username">{{ auth('user')->user()->name }}</span></h2>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sub-btn">🚪 تسجيل الخروج</button>
        </form>
    </header>

    <main>
        <div class="circle" id="circle">
            <button class="center-btn" id="diagnoseBtn" onclick="location.href='{{ route('ai.cnn.ui') }}'"
                title="تشخيص مرض">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M6 3a1 1 0 0 1 1 1v5a3 3 0 1 0 6 0V4a1 1 0 1 1 2 0v5a5 5 0 0 1-10 0V4a1 1 0 0 1 1-1zm12 9a3 3 0 0 1 3 3v2a4 4 0 0 1-4 4h-2a1 1 0 1 1 0-2h2a2 2 0 0 0 2-2v-2a1 1 0 1 0-2 0v1a3 3 0 0 1-3 3h-3a1 1 0 1 1 0-2h3a1 1 0 0 0 1-1v-1a3 3 0 0 1 3-3z" />
                </svg>
                تشخيص مرض
            </button>

            <button class="menu-item shape-circle" data-title="مزارع"
                onclick="location.href='{{ route('user.farm.ui') }}'" title="مزارع">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 11l9-7 9 7v8a2 2 0 0 1-2 2h-4v-6H9v6H5a2 2 0 0 1-2-2z" />
                </svg>
                <span>مزارع</span>
            </button>

            <button class="menu-item shape-hex" data-title="مهام" onclick="location.href='{{ route('user.task.ui') }}'" title="مهام">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M7 4h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm2 4h6v2H9V8zm0 4h6v2H9v-2zm0 4h4v2H9v-2z" />
                </svg>
                <span>مهام</span>
            </button>

            <button class="menu-item shape-circle" data-title="مخازن" onclick="location.href='{{ route('user.inventory.ui') }}'" title="مخازن">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 11l9-7 9 7v8a2 2 0 0 1-2 2h-4v-6H9v6H5a2 2 0 0 1-2-2z" />
                </svg>
                <span>مخازن</span>
            </button>

            <button class="menu-item shape-squircle" data-title="محاصيل تجارية" onclick="location.href='{{ route('user.crop-sale.ui') }}'"
                title="محاصيل تجارية">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 17h3v3H3v-3zm5-6h3v9H8v-9zm5 3h3v6h-3v-6zm5-8h3v14h-3V6z" />
                </svg>
                <span>محاصيل تجارية</span>
            </button>

            <button class="menu-item shape-leaf" data-title="أدوات"
                onclick="location.href='{{ route('user.equipment.ui') }}'" title="أدوات">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M22 7.46l-4.94 4.94-2.12-2.12L19.88 5.34A5 5 0 1 0 13 11.22L3.22 21H2v-1.22L11.78 10A5 5 0 1 0 22 7.46z" />
                </svg>
                <span>أدوات</span>
            </button>

            <button class="menu-item shape-pill" data-title="سجلات مالية" onclick="location.href='{{ route('user.financial-records.ui') }}'"
                title="سجلات مالية">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M6 2h11a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3zm1 4v2h8V6H7zm0 4v2h8v-2H7zm0 4v2h6v-2H7z" />
                </svg>
                <span>سجلات مالية</span>
            </button>

            <button class="menu-item shape-hex" data-title="تقرير مالي" onclick="location.href='{{ route('user.report.ui') }}'"
                title="تقرير مالي">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path
                        d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm1 14H7v-2h8v2zm0-4H7v-2h8v2zM13 9V3.5L18.5 9H13z" />
                </svg>
                <span>تقرير مالي</span>
            </button>

            <button class="menu-item shape-squircle" data-title="شاركنا رأيك" onclick="location.href='{{ route('user.complaints.ui') }}'"
                title="شاركنا رأيك">

                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20 2H4a2 2 0 0 0-2 2v14l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z" />
                </svg>
                <span>شاركنا رأيك</span>
            </button>
        </div>
    </main>

    <script>
        (function() {
            const bgImages = [
                "{{ asset('storage/background/ima1.jpg') }}",
                "{{ asset('storage/background/ima2.jpg') }}",
                "{{ asset('storage/background/ima3.jpg') }}",
                "{{ asset('storage/background/ima4.jpg') }}"
            ];

            const a = document.getElementById('bgA');
            const b = document.getElementById('bgB');
            let i = 0,
                active = a,
                idle = b;

            function setImg(imgEl, src) {
                imgEl.src = src;
                imgEl.onload = () => {
                    /* جاهزية الصورة */
                };
            }
            // بدء بأول صورتين
            setImg(a, bgImages[0]);
            a.classList.add('active');
            setImg(b, bgImages[1 % bgImages.length]);

            setInterval(() => {
                i = (i + 1) % bgImages.length;
                // بدّل الأدوار: الصورة الخاملة تصبح نشِطة بعد تحديث مصدرها
                const nextSrc = bgImages[i];
                idle.src = nextSrc;
                // امنح تحميل الصورة لحظات بسيطة (بدون انتظار حقيقي)
                requestAnimationFrame(() => {
                    active.classList.remove('active');
                    idle.classList.add('active');
                    // تبادل المؤشرات
                    const tmp = active;
                    active = idle;
                    idle = tmp;
                });
            }, 8000); // 8 ثوانٍ لكل صورة
        })();

        /* ===== توزيع دائري مثالي لعناصر .menu-item ===== */
        (function() {
            const circle = document.getElementById('circle');
            const items = Array.from(circle.querySelectorAll('.menu-item'));
            const n = items.length;

            function layout() {
                const pad = 120; // هامش داخلي لمنع خروج الأزرار
                const r = Math.min(circle.clientWidth, circle.clientHeight) / 2 - pad;
                const center = {
                    x: circle.clientWidth / 2,
                    y: circle.clientHeight / 2
                };
                items.forEach((el, i) => {
                    const angle = (360 / n) * i - 90; // يبدأ من الأعلى
                    const rad = angle * Math.PI / 180;
                    const x = center.x + r * Math.cos(rad);
                    const y = center.y + r * Math.sin(rad);
                    el.style.left = (x - el.offsetWidth / 2) + 'px';
                    el.style.top = (y - el.offsetHeight / 2) + 'px';
                    el.addEventListener('click', () => {
                        const url = el.getAttribute('data-url');
                        if (url) window.location.href = url;
                    }, {
                        once: true
                    });
                });
            }

            // بعد رسم المكونات
            window.addEventListener('resize', layout);
            // تأخير بسيط لضمان قياسات دقيقة
            setTimeout(layout, 0);
            window.addEventListener('load', layout);
        })();

        function goTo(url) {
            window.location.href = url;
        }
    </script>
</body>

</html>
