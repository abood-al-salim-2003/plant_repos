{{-- resources/views/auth/login.blade.php --}}
<!doctype html>
<html lang="ar" dir="rtl">
<head>
 <meta name="csrf-token" content="{{ csrf_token() }}">

  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>تسجيل الدخول — Nature UI</title>
  <link rel="stylesheet" href="{{ asset('css/nature.css') }}">
    <style>
        :root {
            /* لوحة ألوان من وحي الطبيعة — بدرجات أفتح */
            --bg: #123329;
            /* أخضر فاتح نسبياً */
            --bg2: #123d60;
            /* أزرق محيطي فاتح */
            --earth: #6b4c36;
            /* ترابي أفتح */
            --leaf: #4ade80;
            /* أخضر فاتح */
            --leaf-d: #22c55e;
            --sky: #60d4fb;
            /* أزرق سماوي فاتح */
            --sand: #e4c7a8;
            /* رملي أفتح */

            --surface: #163529;
            /* طبقة بطاقات */
            --surface-2: #183a4d;
            /* طبقة ثانوية */
            --stroke: #255a46;
            /* حدود */
            --text: #f0fdf4;
            /* نص فاتح */
            --muted: #bbf7d0;
            /* نص ثانوي */

            --radius: 18px;
            --shadow: 0 20px 60px rgba(0, 0, 0, .25);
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
            background:
                radial-gradient(1000px 700px at 10% -10%, #1a5c44 0%, var(--bg) 60%),
                radial-gradient(1200px 900px at 120% 10%, #165c88 0%, var(--bg2) 55%),
                linear-gradient(180deg, rgba(228, 199, 168, .08), transparent 30%);
            overflow: hidden;
        }

        .floaters {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden
        }

        .leaf,
        .bubble {
            position: absolute;
            opacity: .12;
            filter: blur(0.2px);
            animation: drift var(--dur, 16s) linear infinite;
        }

        .leaf {
            width: 120px;
            height: 120px;
            border-radius: 40% 60% 60% 40%/60% 40% 60% 40%;
            background: radial-gradient(circle at 30% 30%, #6ee7b7 0%, var(--leaf-d) 50%, transparent 70%);
        }

        .bubble {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, #dbf4ff 0%, rgba(96, 212, 251, .5) 60%, transparent 70%);
        }

        @keyframes drift {
            to {
                transform: translate3d(var(--tx, 0px), -120vh, 0) rotate(360deg);
            }
        }

        .wrap {
            position: relative;
            display: grid;
            grid-template-columns: 1fr;
            min-height: 100vh
        }

        @media(min-width:980px) {
            .wrap {
                grid-template-columns: 1.1fr .9fr
            }
        }

        .hero {
            position: relative;
            padding: 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: linear-gradient(180deg, rgba(74, 222, 128, .07), transparent 50%),
                linear-gradient(0deg, rgba(96, 212, 251, .06), transparent 40%);
            border-inline-start: 1px solid var(--stroke);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px
        }

        .leaf-logo {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(255, 255, 255, .06), rgba(255, 255, 255, .02));
            box-shadow: 0 0 0 6px rgba(74, 222, 128, .12), 0 0 0 12px rgba(96, 212, 251, .06)
        }

        .leaf-logo svg {
            width: 28px;
            height: 28px;
            display: block
        }

        .brand h1 {
            margin: 0;
            font-size: 20px
        }

        .hero-copy {
            max-width: 560px;
            margin-top: 18vh
        }

        .hero-copy h2 {
            margin: 0 0 10px;
            font-size: 40px;
            line-height: 1.1
        }

        .hero-copy p {
            margin: 0;
            color: var(--muted)
        }

        .card {
            position: relative;
            align-self: center;
            justify-self: center;
            width: min(94vw, 520px);
            background: linear-gradient(180deg, rgba(255, 255, 255, .02), rgba(255, 255, 255, .00));
            border: 1px solid var(--stroke);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 24px;
            backdrop-filter: blur(10px);
            animation: pop .6s cubic-bezier(.2, .8, .2, 1);
        }

        @keyframes pop {
            from {
                transform: translateY(10px) scale(.98);
                opacity: 0
            }

            to {
                transform: none;
                opacity: 1
            }
        }

        .card header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px
        }

        .card header h3 {
            margin: 0;
            font-size: 22px
        }

        .muted {
            color: var(--muted);
            font-size: 13px
        }

        form {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 10px
        }

        .row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px
        }

        @media(min-width:520px) {
            .row {
                grid-template-columns: 1fr 1fr
            }
        }

        label {
            font-size: 13px;
            color: var(--muted)
        }

        .field {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #154236;
            border: 1px solid var(--stroke);
            border-radius: 14px;
            padding: 10px 12px;
            transition: box-shadow .3s
        }

        .field:focus-within {
            box-shadow: 0 0 0 3px rgba(74, 222, 128, .25)
        }

        .field input {
            all: unset;
            direction: rtl;
            color: var(--text);
            width: 100%;
            font-size: 14px
        }

        .btn {
            all: unset;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--leaf), var(--leaf-d));
            color: #052e16;
            border-radius: 14px;
            padding: 12px 14px;
            cursor: pointer;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(34, 197, 94, .25);
        }

        .btn:hover {
            transform: translateY(-1px)
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, .08), transparent);
            margin: 10px 0
        }

        .toast {
            position: fixed;
            bottom: 16px;
            left: 50%;
            transform: translateX(-50%);
            background: #154236;
            border: 1px solid var(--stroke);
            padding: 12px 16px;
            border-radius: 12px;
            display: none;
            min-width: 280px;
            text-align: center
        }

        .toast.show {
            display: block
        }

        .loading {
            position: fixed;
            inset: 0;
            display: none;
            place-items: center;
            background: rgba(2, 6, 23, .35)
        }

        .loading.show {
            display: grid
        }

        .spinner {
            width: 56px;
            height: 56px;
            border: 6px solid #154236;
            border-top-color: var(--leaf);
            border-radius: 50%;
            animation: spin 1s linear infinite
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        .xsmall {
            font-size: 12px;
            color: var(--muted)
        }

        a {
            color: var(--sky);
            text-decoration: none
        }

 .modal-backdrop{
      position: fixed; inset:0; background: rgba(0,0,0,.45);
      display:none; place-items:center; z-index: 50;
    }
    .modal-backdrop.show{ display:grid; }
    .modal{
      width:min(92vw, 480px);
      background:#154236; border:1px solid var(--stroke);
      border-radius:14px; box-shadow: var(--shadow);
      padding:18px; color:var(--text);
      animation: pop .25s ease;
    }
    .modal header{ display:flex; align-items:center; justify-content:space-between; margin-bottom:10px }
    .modal h4{ margin:0; font-size:18px }
    .modal .field{
      background:#133a2f; border-color:#2a6b57;
    }
    .modal .actions{ display:flex; gap:10px; justify-content:flex-end; margin-top:12px }
    .btn-ghost{
      all:unset; cursor:pointer; padding:10px 14px; border-radius:10px;
      border:1px solid #2a6b57; color:#bbf7d0;
    }

    </style>
</head>
<body>
  <div class="floaters" aria-hidden="true">
    <div class="leaf" style="right:5vw; top:85vh; --tx:-15vw; --dur:18s"></div>
    <div class="leaf" style="left:10vw; top:90vh; --tx:20vw; --dur:22s"></div>
    <div class="bubble" style="left:40vw; top:95vh; --tx:-5vw; --dur:24s"></div>
  </div>

  <div class="wrap">
    <section class="hero">
      <div class="brand">
        <div class="leaf-logo" aria-hidden="true">
          <!-- SVG شعار الورقة كما هو -->
          <svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <defs><linearGradient id="leafGrad" x1="0" y1="0" x2="1" y2="1">
              <stop offset="0%" stop-color="#22c55e" />
              <stop offset="100%" stop-color="#38bdf8" />
            </linearGradient></defs>
            <path d="M54 10C30 10 12 22 10 46c-.3 3.7 2.6 6.6 6.3 6.3C40.7 50 52 32 54 10Z" fill="url(#leafGrad)"/>
            <path d="M20 44c10-4 18-12 28-26" fill="none" stroke="#eafff4" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </div>
        <h1>منصّة المزارع الذكي — Nature UI</h1>
      </div>
      <div class="hero-copy">
        <h2>مرحباً بعودتك 🌱</h2>
        <p>قم بتسجيل الدخول للمتابعة إلى حسابك.</p>
      </div>
    </section>

    <section class="card">
      <header>
        <h3>تسجيل الدخول</h3>
        <span class="xsmall">ليس لديك حساب؟ <a href="{{ url('/register') }}">إنشاء حساب</a></span>
      </header>
      <div class="divider"></div>

      {{-- رسائل حالة عامة --}}
      @if (session('status'))
        <div class="toast show" style="display:block">{{ session('status') }}</div>
      @endif

      {{-- عرض أخطاء التحقق/الدخول --}}
      @if ($errors->any())
        <div class="toast show" style="display:block">
          @foreach ($errors->all() as $error)
            <div>⚠️ {{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form id="loginForm" method="POST" action="{{ route('login') }}" autocomplete="off">
        @csrf
        <div class="row">
          <div>
            <label>البريد الإلكتروني</label>
            <div class="field">
              <input type="email" name="email" value="{{ old('email') }}" required
                     autocomplete="username" spellcheck="false"
                     autocapitalize="off" autocorrect="off" inputmode="email"
                     readonly onfocus="this.removeAttribute('readonly');">
            </div>
          </div>
        </div>

        <div class="row">
          <div>
            <label>كلمة المرور</label>
            <div class="field">
              <input type="password" name="password" minlength="6" required
                     autocomplete="current-password" spellcheck="false"
                     autocapitalize="off" autocorrect="off" readonly
                     onfocus="this.removeAttribute('readonly');">
            </div>
          </div>
        </div>

        <div class="row">
          <label style="display:flex;align-items:center;gap:6px;font-size:13px;color:var(--muted)">
            <input type="checkbox" name="remember" value="1" style="width:16px;height:16px"
                   {{ old('remember') ? 'checked' : '' }}> تذكرني
          </label>
        </div>

        <button class="btn" type="submit" style="margin-top:6px">تسجيل الدخول</button>
        <button type="button" class="btn" style="margin-top:10px;background:transparent;border:1px solid var(--stroke);color:var(--muted);box-shadow:none"
        onclick="openOtpModal()">
    نسيت كلمة المرور؟
    </button>
      </form>
    </section>
  </div>

<!-- نافذة إرسال OTP -->
<div id="otpModalBackdrop" class="modal-backdrop" aria-hidden="true">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="otpModalTitle">
    <header>
      <h4 id="otpModalTitle">إرسال رمز إعادة التعيين</h4>
      <button class="btn-ghost" type="button" onclick="closeOtpModal()">إغلاق</button>
    </header>

    <form id="otpSendForm" onsubmit="return sendOtp(event)">
      @csrf
      <label class="muted">البريد الإلكتروني</label>
      <div class="field">
        <input type="email" id="otpEmail" name="email"
               value="{{ old('email') }}"
               required autocomplete="email" inputmode="email"
               spellcheck="false" autocapitalize="off" autocorrect="off">
      </div>

      <div class="actions">
        <button class="btn-ghost" type="button" onclick="closeOtpModal()">إلغاء</button>
        <button class="btn" type="submit">إرسال الرمز</button>
      </div>
      <p id="otpHint" class="xsmall" style="margin-top:8px;display:none"></p>
    </form>
  </div>
</div>

<!-- مؤشّر تحميل بسيط -->
<div id="loadingBackdrop" class="loading"><div class="spinner"></div></div>

<!-- Toast بسيط (يُستخدم أصلاً في الصفحة) -->
<div id="toast" class="toast"></div>

<script>
  const otpModalBackdrop = document.getElementById('otpModalBackdrop');
  const loadingBackdrop = document.getElementById('loadingBackdrop');
  const toastEl = document.getElementById('toast');
  const otpEmailInput = document.getElementById('otpEmail');
  const otpHint = document.getElementById('otpHint');

  function openOtpModal(){
    // جرّب تعبئة الإيميل من حقل اللوغ إن وُجد
    const loginEmail = document.querySelector('input[name="email"]');
    if (loginEmail && loginEmail.value) otpEmailInput.value = loginEmail.value;

    otpHint.style.display = 'none';
    otpHint.textContent = '';
    otpModalBackdrop.classList.add('show');
    setTimeout(()=> otpEmailInput.focus(), 50);
  }
  function closeOtpModal(){
    otpModalBackdrop.classList.remove('show');
  }

  // مساعدة: توست
  function showToast(msg){
    if(!toastEl) return;
    toastEl.innerHTML = msg;
    toastEl.classList.add('show');
    setTimeout(()=> toastEl.classList.remove('show'), 3500);
  }

  async function sendOtp(e){
    e.preventDefault();
    const email = otpEmailInput.value.trim();
    if(!email){ otpEmailInput.focus(); return false; }

    const url = "{{ url('/user/auth/password/otp/send') }}"; // نفس الراوت الموجود عندك
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    loadingBackdrop.classList.add('show');
    otpHint.style.display = 'none';
    otpHint.textContent = '';

    try{
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token,
          // ملاحظة: لو هذا الراوت في api.php بدون CSRF، يبقى آمن تجاهلها
        },
        body: (()=>{
          const fd = new FormData();
          fd.append('email', email);
          return fd;
        })()
      });

      const data = await res.json().catch(()=> ({}));

      if(res.ok){
        // نجاح: نفس رسالتك "تم إرسال الرمز..."
        showToast(data?.message || 'تم إرسال الرمز إن كان البريد موجودًا لدينا.');
        // اغلق الـ Modal ثم انقل المستخدم مباشرةً إلى فورم إدخال الرمز وكلمة المرور
        closeOtpModal();
        setTimeout(()=>{
          window.location.href = "{{ route('password.otp.form') }}" + "?email=" + encodeURIComponent(email);
        }, 600);
      }else{
        // أخطاء تحقق/RateLimit … إلخ
        const msg = (data?.message)
          || (data?.errors?.email?.[0])
          || 'تعذر إرسال الرمز، حاول لاحقًا.';
        otpHint.textContent = msg;
        otpHint.style.display = 'block';
        showToast('⚠️ ' + msg);
      }
    }catch(err){
      otpHint.textContent = 'حدث خطأ غير متوقع. تحقق من اتصالك.';
      otpHint.style.display = 'block';
      showToast('⚠️ حدث خطأ غير متوقع.');
    }finally{
      loadingBackdrop.classList.remove('show');
    }

    return false;
  }

  // إغلاق بالضغط خارج المودال أو زر Esc
  otpModalBackdrop?.addEventListener('click', (e)=>{
    if(e.target === otpModalBackdrop) closeOtpModal();
  });
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape' && otpModalBackdrop?.classList.contains('show')) closeOtpModal();
  });
</script>

</body>
</html>
