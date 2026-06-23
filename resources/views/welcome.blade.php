<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>رفاق | واجهة خدمات ودراسات حالة</title>
  <meta name="description" content="واجهة HTML عربية لعرض شركة رفاق، خدماتها التسويقية، ونتائجها مع العملاء السابقين على شكل كروت دراسات حالة." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&display=swap" rel="stylesheet">
  <style>
    :root{
      --g-950:#022c22;
      --g-900:#064e3b;
      --g-800:#065f46;
      --g-700:#047857;
      --g-600:#059669;
      --g-500:#10b981;
      --g-400:#34d399;
      --g-300:#6ee7b7;
      --g-200:#a7f3d0;
      --g-100:#d1fae5;
      --g-50:#ecfdf5;
      --ink:#10231d;
      --muted:#60736b;
      --line:#dbe9e2;
      --soft:#f7fbf8;
      --white:#ffffff;
      --shadow-sm:0 8px 24px rgba(2,44,34,.08);
      --shadow-md:0 18px 50px rgba(2,44,34,.12);
      --shadow-lg:0 28px 80px rgba(2,44,34,.18);
      --radius-xl:28px;
      --radius-lg:22px;
      --radius-md:16px;
    }

    *{box-sizing:border-box;margin:0;padding:0}

    html,body,button,input,textarea,select,a,p,span,div,h1,h2,h3,h4,h5,h6{
      font-family:'Alexandria',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif !important;
    }
    html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;text-size-adjust:100%;overflow-x:hidden}
    body{
      font-family:'Alexandria',system-ui,-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;
      background:
        radial-gradient(circle at top left,rgba(16,185,129,.10),transparent 34%),
        linear-gradient(180deg,#ffffff 0%,#f6fbf8 44%,#effaf4 100%);
      color:var(--ink);
      direction:rtl;
      overflow-x:hidden;
      min-height:100vh;
    }
    a{text-decoration:none;color:inherit}
    img,svg{max-width:100%;display:block}
    .container{width:min(1180px,calc(100% - 32px));margin-inline:auto}
    .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

    /* Header */
    .site-header{
      position:sticky;top:0;z-index:50;
      border-bottom:1px solid rgba(219,233,226,.78);
      background:rgba(255,255,255,.86);
      backdrop-filter:blur(18px);
      -webkit-backdrop-filter:blur(18px);
    }
    .nav{
      height:78px;
      display:flex;align-items:center;justify-content:space-between;gap:22px;
    }
    .brand{
      display:flex;align-items:center;gap:14px;min-width:0;
    }
    .brand-mark{
      width:238px;max-width:45vw;
      padding:12px 18px;
      border-radius:18px;
      background:linear-gradient(135deg,var(--g-950),var(--g-800));
      box-shadow:var(--shadow-sm);
    }
    .nav-links{display:flex;align-items:center;gap:8px;color:var(--muted);font-size:14px;font-weight:700;white-space:nowrap}
    .nav-links a{padding:10px 14px;border-radius:999px;transition:.2s ease}
    .nav-links a:hover{background:var(--g-50);color:var(--g-800)}
    .nav-cta{
      display:inline-flex;align-items:center;gap:9px;
      background:linear-gradient(135deg,var(--g-700),var(--g-500));
      color:#fff;border:0;border-radius:999px;padding:12px 18px;
      font-weight:800;font-size:13.5px;box-shadow:0 14px 28px rgba(5,150,105,.23);
    }
    .nav-cta svg{width:17px;height:17px}

    /* Common */
    .section{padding:92px 0;position:relative}
    .section-head{text-align:center;margin-bottom:42px}
    .eyebrow{
      display:inline-flex;align-items:center;gap:8px;
      color:var(--g-700);background:rgba(209,250,229,.64);
      border:1px solid var(--g-200);border-radius:999px;
      padding:7px 15px;font-size:12px;font-weight:900;letter-spacing:.04em;
      margin-bottom:15px;
    }
    .eyebrow::before{content:'';width:7px;height:7px;border-radius:999px;background:var(--g-500);box-shadow:0 0 0 6px rgba(16,185,129,.12)}
    .section-title{font-size:clamp(27px,4vw,44px);font-weight:900;line-height:1.22;color:var(--ink);letter-spacing:-.02em}
    .section-title span{color:var(--g-700)}
    .section-desc{max-width:680px;margin:12px auto 0;color:var(--muted);font-size:16px;line-height:1.9;font-weight:600}

    /* Hero */
    .hero{padding:64px 0 92px;overflow:hidden}
    .hero::before{
      content:'';position:absolute;inset:78px 0 auto 0;height:560px;
      background:
        linear-gradient(rgba(6,95,70,.045) 1px,transparent 1px),
        linear-gradient(90deg,rgba(6,95,70,.045) 1px,transparent 1px);
      background-size:44px 44px;
      mask-image:radial-gradient(ellipse at 50% 42%,#000 12%,transparent 72%);
      pointer-events:none;
    }
    .hero-grid{
      display:grid;grid-template-columns:minmax(0,1.05fr) minmax(360px,.95fr);gap:42px;align-items:center;position:relative;z-index:1;
    }
    .hero-copy{min-width:0}
    .hero-badge{margin-bottom:24px}
    .hero-logo-card{
      display:inline-flex;align-items:center;justify-content:center;
      width:min(340px,100%);
      padding:18px 22px;margin-bottom:30px;border-radius:24px;
      background:linear-gradient(135deg,var(--g-950),#073f31 45%,var(--g-800));
      box-shadow:var(--shadow-md);border:1px solid rgba(255,255,255,.12);
    }
    .hero-logo-card img{width:100%;height:auto;object-fit:contain}
    .hero h1{
      font-size:clamp(28px,4.4vw,52px);font-weight:900;line-height:1.42;
      letter-spacing:-.025em;color:var(--ink);max-width:680px;
    }
    .hero-title-line{display:block;margin-bottom:.08em}
    .hero-title-line:last-child{margin-bottom:0}
    .hero h1 .accent{color:var(--g-700);position:relative;display:inline-block}
    .hero h1 .accent::after{content:'';position:absolute;right:4px;left:4px;bottom:3px;height:14px;border-radius:999px;background:rgba(52,211,153,.22);z-index:-1}
    .hero-text{max-width:670px;margin-top:22px;font-size:17px;line-height:2;color:var(--muted);font-weight:600}
    .hero-actions{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:34px}
    .btn{
      display:inline-flex;align-items:center;justify-content:center;gap:10px;
      min-height:50px;border-radius:999px;padding:12px 22px;font-weight:900;font-size:14px;
      border:1px solid transparent;transition:.2s ease;cursor:pointer;font-family:inherit;
    }
    .btn-primary{background:linear-gradient(135deg,var(--g-800),var(--g-500));color:#fff;box-shadow:0 16px 32px rgba(5,150,105,.24)}
    .btn-primary:hover{transform:translateY(-2px);box-shadow:0 22px 44px rgba(5,150,105,.28)}
    .btn-soft{background:#fff;color:var(--g-800);border-color:var(--line);box-shadow:var(--shadow-sm)}
    .btn-soft:hover{border-color:var(--g-300);transform:translateY(-2px)}
    .btn svg{width:18px;height:18px}
    .hero-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:36px;max-width:640px}
    .mini-stat{background:#fff;border:1px solid var(--line);border-radius:18px;padding:17px 16px;box-shadow:var(--shadow-sm)}
    .mini-stat strong{display:block;color:var(--g-700);font-size:28px;line-height:1;font-weight:900}
    .mini-stat span{display:block;color:var(--muted);font-size:12px;margin-top:8px;font-weight:700}

    .hero-visual{min-width:0;position:relative}
    .dashboard{
      position:relative;min-height:520px;border-radius:34px;padding:26px;
      background:
        radial-gradient(circle at 78% 18%,rgba(110,231,183,.25),transparent 28%),
        linear-gradient(145deg,#ffffff 0%,#edf9f2 100%);
      border:1px solid rgba(167,243,208,.72);box-shadow:var(--shadow-lg);overflow:hidden;
    }
    .dashboard::before{content:'';position:absolute;inset:auto -80px -120px auto;width:340px;height:340px;background:radial-gradient(circle,rgba(5,150,105,.18),transparent 66%);border-radius:50%}
    .dash-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:22px;position:relative;z-index:1}
    .dash-title{font-weight:900;color:var(--g-950);font-size:15px}
    .dash-status{display:inline-flex;align-items:center;gap:7px;border:1px solid var(--g-200);background:#fff;color:var(--g-700);border-radius:999px;padding:7px 11px;font-size:11px;font-weight:900}
    .dash-status::before{content:'';width:7px;height:7px;border-radius:999px;background:var(--g-500)}
    .chart-card{position:relative;z-index:1;background:linear-gradient(145deg,var(--g-950),var(--g-800));border-radius:26px;padding:22px;color:#fff;box-shadow:0 24px 58px rgba(2,44,34,.27);overflow:hidden}
    .chart-card::after{content:'';position:absolute;left:-70px;top:-70px;width:170px;height:170px;background:rgba(52,211,153,.13);border-radius:50%}
    .chart-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;position:relative;z-index:1}
    .chart-head span:first-child{font-size:13px;color:rgba(255,255,255,.72);font-weight:700}
    .chart-head span:last-child{font-size:13px;color:var(--g-300);font-weight:900}
    .bars{height:176px;display:flex;align-items:flex-end;gap:12px;position:relative;z-index:1;border-bottom:1px solid rgba(255,255,255,.16);padding-bottom:12px}
    .bar{flex:1;border-radius:999px 999px 8px 8px;background:linear-gradient(180deg,var(--g-300),var(--g-600));min-width:18px;box-shadow:0 8px 18px rgba(16,185,129,.18)}
    .bar:nth-child(1){height:38%}.bar:nth-child(2){height:52%}.bar:nth-child(3){height:45%}.bar:nth-child(4){height:68%}.bar:nth-child(5){height:74%}.bar:nth-child(6){height:88%}.bar:nth-child(7){height:98%}
    .float-cards{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px;position:relative;z-index:1}
    .float-card{background:rgba(255,255,255,.9);border:1px solid var(--line);border-radius:20px;padding:17px;box-shadow:var(--shadow-sm);backdrop-filter:blur(10px)}
    .float-card .icon{width:42px;height:42px;border-radius:14px;background:var(--g-100);display:grid;place-items:center;color:var(--g-700);margin-bottom:10px}
    .float-card .icon svg{width:22px;height:22px}
    .float-card strong{display:block;font-size:19px;color:var(--g-800);font-weight:900}
    .float-card span{display:block;color:var(--muted);font-size:12px;font-weight:700;margin-top:3px}

    /* Services */
    .services{background:rgba(255,255,255,.52);border-block:1px solid rgba(219,233,226,.8)}
    .services-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .service-card{
      position:relative;isolation:isolate;min-height:250px;
      background:rgba(255,255,255,.92);border:1px solid var(--line);border-radius:var(--radius-lg);
      padding:28px 26px;box-shadow:var(--shadow-sm);overflow:hidden;transition:.24s cubic-bezier(.2,.8,.2,1);
    }
    .service-card::before{content:'';position:absolute;inset:auto auto -90px -90px;width:180px;height:180px;background:radial-gradient(circle,rgba(16,185,129,.13),transparent 65%);z-index:-1;transition:.24s ease}
    .service-card:hover{transform:translateY(-7px);box-shadow:var(--shadow-md);border-color:var(--g-300)}
    .service-card:hover::before{transform:scale(1.2)}
    .svc-icon{width:58px;height:58px;border-radius:18px;background:linear-gradient(135deg,var(--g-100),#fff);border:1px solid var(--g-200);display:grid;place-items:center;color:var(--g-700);margin-bottom:20px}
    .svc-icon svg{width:28px;height:28px}
    .service-card h3{font-size:19px;font-weight:900;line-height:1.45;margin-bottom:10px;color:var(--ink)}
    .service-card p{font-size:14px;line-height:1.85;color:var(--muted);font-weight:600}
    .svc-link{display:inline-flex;align-items:center;gap:7px;margin-top:18px;color:var(--g-700);font-weight:900;font-size:13px}

    /* Results */
    .results{padding-bottom:110px}
    .filter-bar{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin:-14px auto 34px;max-width:900px}
    .filter-btn{font-family:inherit;border:1px solid var(--line);background:#fff;color:var(--muted);border-radius:999px;padding:10px 14px;font-size:12.5px;font-weight:900;cursor:pointer;transition:.18s ease;box-shadow:0 6px 16px rgba(2,44,34,.04)}
    .filter-btn:hover,.filter-btn.active{background:var(--g-800);color:#fff;border-color:var(--g-800)}
    .cases-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .case-card{
      position:relative;display:flex;flex-direction:column;min-height:314px;
      background:#fff;border:1px solid var(--line);border-radius:var(--radius-lg);overflow:hidden;
      box-shadow:var(--shadow-sm);transition:.24s ease;color:inherit;
    }
    .case-card::before{content:'';height:5px;background:linear-gradient(90deg,var(--g-300),var(--g-700),var(--g-950));display:block}
    .case-card:hover{transform:translateY(-7px);box-shadow:var(--shadow-md);border-color:var(--g-300)}
    .case-card.hidden{display:none}
    .case-top{padding:20px 20px 0;display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
    .case-type{display:inline-flex;align-items:center;gap:7px;border-radius:999px;background:var(--g-50);border:1px solid var(--g-200);color:var(--g-800);font-size:11px;font-weight:900;padding:7px 11px;line-height:1.4}
    .case-type::before{content:'';width:7px;height:7px;border-radius:99px;background:var(--g-500)}
    .open-icon{width:36px;height:36px;display:grid;place-items:center;border-radius:12px;border:1px solid var(--line);background:var(--soft);color:var(--muted);flex-shrink:0;transition:.18s ease}
    .case-card:hover .open-icon{background:var(--g-700);border-color:var(--g-700);color:#fff}
    .open-icon svg{width:17px;height:17px}
    .case-body{padding:20px;display:flex;flex-direction:column;flex:1}
    .case-niche{font-size:21px;font-weight:900;color:var(--ink);line-height:1.35;margin-bottom:8px}
    .case-summary{font-size:13.5px;line-height:1.85;color:var(--muted);font-weight:600;margin-bottom:18px;flex:1}
    .case-metrics{display:grid;grid-template-columns:repeat(2,1fr);gap:9px;margin-bottom:16px}
    .metric{border:1px solid var(--line);background:linear-gradient(180deg,#fff,var(--soft));border-radius:14px;padding:12px}
    .metric strong{display:block;color:var(--g-800);font-size:18px;line-height:1;font-weight:900}
    .metric span{display:block;color:var(--muted);font-size:11px;font-weight:700;margin-top:6px;line-height:1.3}
    .case-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;border-top:1px solid var(--line);padding-top:14px;color:var(--g-700);font-size:13px;font-weight:900}
    .case-footer span:last-child{display:inline-flex;align-items:center;gap:6px}

    /* CTA */
    .bottom-cta{margin-top:44px;border-radius:var(--radius-xl);background:linear-gradient(135deg,var(--g-950),var(--g-800));padding:34px;display:flex;align-items:center;justify-content:space-between;gap:22px;color:#fff;box-shadow:var(--shadow-lg);overflow:hidden;position:relative}
    .bottom-cta::after{content:'';position:absolute;left:-70px;top:-90px;width:260px;height:260px;background:rgba(110,231,183,.14);border-radius:50%}
    .bottom-cta h3{font-size:26px;font-weight:900;margin-bottom:7px;position:relative;z-index:1}
    .bottom-cta p{color:rgba(255,255,255,.72);font-size:14px;font-weight:600;line-height:1.8;position:relative;z-index:1}
    .bottom-cta .btn{position:relative;z-index:1;background:#fff;color:var(--g-900);border-color:rgba(255,255,255,.2)}

    /* Reveal */
    .reveal{opacity:0;transform:translateY(22px);transition:opacity .65s ease,transform .65s ease}
    .reveal.visible{opacity:1;transform:translateY(0)}

    /* Responsive */
    @media(max-width:1100px){
      .nav-links{display:none}
      .hero-grid{grid-template-columns:1fr;gap:34px}
      .dashboard{min-height:auto}
      .services-grid,.cases-grid{grid-template-columns:repeat(2,1fr)}
    }
    @media(max-width:760px){
      .container{width:min(100% - 22px,1180px)}
      .nav{height:70px}
      .brand-mark{width:198px;max-width:58vw;padding:10px 14px;border-radius:15px}
      .nav-cta{padding:10px 13px;font-size:12px}
      .nav-cta span{display:none}
      .section{padding:62px 0}
      .hero{padding:42px 0 66px}
      .hero-logo-card{width:min(292px,100%);padding:15px 18px;border-radius:20px;margin-bottom:22px}
      .hero h1{font-size:clamp(26px,8vw,36px);line-height:1.45}
      .hero-text{font-size:15px;line-height:1.9;margin-top:18px}
      .hero-actions{margin-top:26px}
      .btn{width:100%;min-height:48px}
      .hero-stats{grid-template-columns:1fr;gap:10px}
      .mini-stat{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 16px}
      .mini-stat strong{font-size:24px}
      .mini-stat span{margin-top:0;text-align:left}
      .dashboard{padding:18px;border-radius:24px}
      .bars{height:138px;gap:8px}
      .float-cards{grid-template-columns:1fr}
      .section-head{margin-bottom:30px}
      .section-title{font-size:28px}
      .section-desc{font-size:14px;line-height:1.8}
      .services-grid,.cases-grid{grid-template-columns:1fr;gap:14px}
      .service-card{min-height:auto;padding:23px 21px;border-radius:20px}
      .case-card{min-height:auto;border-radius:20px}
      .filter-bar{justify-content:flex-start;overflow-x:auto;flex-wrap:nowrap;padding-bottom:8px;margin-bottom:26px;scrollbar-width:none}
      .filter-bar::-webkit-scrollbar{display:none}
      .filter-btn{white-space:nowrap;flex:0 0 auto}
      .case-metrics{grid-template-columns:1fr 1fr}
      .bottom-cta{flex-direction:column;align-items:stretch;text-align:center;padding:26px 20px;border-radius:22px}
      .bottom-cta h3{font-size:22px}
    }
    @media(max-width:380px){
      .nav-cta{display:none}
      .brand-mark{max-width:82vw;width:210px}
      .hero h1{font-size:25px;line-height:1.5}
      .case-metrics{grid-template-columns:1fr}
      .dash-top{align-items:flex-start;flex-direction:column}
    }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="container nav">
      <a href="#hero" class="brand" aria-label="رفاق الصفحة الرئيسية">
        <span class="brand-mark"><img src="data:image/png;base64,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" alt="شعار رفاق Digital Marketing Agency"></span>
      </a>
      <nav class="nav-links" aria-label="روابط الصفحة">
        <a href="#hero">عن رفاق</a>
        <a href="#services">خدماتنا</a>
        <a href="#results">نتائج العملاء</a>
      </nav>
      <a class="nav-cta" href="#results">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        <span>استعرض النتائج</span>
      </a>
    </div>
  </header>

  <main>
    <!-- الجزء الأول: Hero Section -->
    <section class="hero section" id="hero">
      <div class="container hero-grid">
        <div class="hero-copy">
          <span class="eyebrow hero-badge reveal">واجهة نتائج ودراسات حالة لعملاء رفاق</span>
          <div class="hero-logo-card reveal">
            <img src="data:image/png;base64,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" alt="شعار رفاق Digital Marketing Agency">
          </div>
          <h1 class="reveal hero-title">
            <span class="hero-title-line">نحو نمو رقمي <span class="accent">حقيقي</span></span>
            <span class="hero-title-line">مدعوم بالبيانات والنتائج</span>
          </h1>
          <p class="hero-text reveal">
            رفاق وكالة تسويق رقمي تساعد العلامات التجارية على بناء حضور قوي، جذب العملاء المناسبين، وتحويل الجهود التسويقية إلى نتائج قابلة للقياس من خلال خدمات SEO، الإعلانات المدفوعة، المحتوى، السوشيال ميديا، وتطوير المتاجر.
          </p>
          <div class="hero-actions reveal">
            <a class="btn btn-primary" href="#services">
              استكشف خدمات الشركة
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
            <a class="btn btn-soft" href="#results">مشاهدة دراسات الحالة</a>
          </div>
          <div class="hero-stats reveal" aria-label="إحصائيات الشركة">
            <div class="mini-stat"><strong>+120</strong><span>مشروع تسويقي</span></div>
            <div class="mini-stat"><strong>+35M</strong><span>وصول وإظهارات</span></div>
            <div class="mini-stat"><strong>8+</strong><span>سنوات خبرة</span></div>
          </div>
        </div>

        <div class="hero-visual reveal" aria-hidden="true">
          <div class="dashboard">
            <div class="dash-top">
              <div class="dash-title">لوحة أداء الحملات</div>
              <div class="dash-status">نمو مستمر</div>
            </div>
            <div class="chart-card">
              <div class="chart-head"><span>مؤشر النمو خلال 6 أشهر</span><span>+74%</span></div>
              <div class="bars">
                <div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div><div class="bar"></div>
              </div>
            </div>
            <div class="float-cards">
              <div class="float-card">
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></svg></div>
                <strong>SEO</strong><span>تحسين الظهور العضوي</span>
              </div>
              <div class="float-card">
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12h4l3 8 4-16 3 8h4"/></svg></div>
                <strong>ROAS</strong><span>تحسين عائد الإنفاق</span>
              </div>
              <div class="float-card">
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg></div>
                <strong>Content</strong><span>محتوى يبني الثقة</span>
              </div>
              <div class="float-card">
                <div class="icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></div>
                <strong>Reports</strong><span>تقارير أداء واضحة</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- الجزء الثاني: Services Section -->
    <section class="services section" id="services">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">الجزء الثاني</span>
          <h2 class="section-title">خدمات <span>الشركة</span></h2>
          <p class="section-desc">مجموعة خدمات رقمية مترابطة تساعد البراند على الظهور، جذب العملاء، وتحقيق مبيعات أو طلبات مؤهلة.</p>
        </div>

        <div class="services-grid">
          <article class="service-card reveal">
            <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/><path d="M11 8v3l2 2"/></svg></div>
            <h3>تحسين محركات البحث SEO</h3>
            <p>تهيئة تقنية ومحتوى واستراتيجية كلمات مفتاحية لزيادة الزيارات العضوية وتحسين ترتيب صفحات الموقع.</p>
            <span class="svc-link">دراسات حالة SEO ←</span>
          </article>

          <article class="service-card reveal">
            <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16v-5"/><path d="M12 16V8"/><path d="M16 16v-9"/></svg></div>
            <h3>إدارة الحملات الإعلانية</h3>
            <p>إدارة إعلانات Google وMeta وTikTok وSnapchat مع تحسين مستمر للتكلفة والعائد والتحويلات.</p>
            <span class="svc-link">دراسات حالة الإعلانات ←</span>
          </article>

          <article class="service-card reveal">
            <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"/></svg></div>
            <h3>إدارة السوشيال ميديا</h3>
            <p>خطة محتوى شهرية، كتابة إبداعية، تصميمات، وجدولة للنشر لبناء مجتمع متفاعل حول البراند.</p>
            <span class="svc-link">نتائج السوشيال ←</span>
          </article>

          <article class="service-card reveal">
            <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="M8 8h8"/><path d="M8 12h8"/><path d="M8 16h5"/></svg></div>
            <h3>صناعة المحتوى</h3>
            <p>كتابة محتوى تسويقي وSEO وصفحات هبوط ومقالات تساعد على رفع الثقة وتحسين التحويل.</p>
            <span class="svc-link">أعمال المحتوى ←</span>
          </article>

          <article class="service-card reveal">
            <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13 16.5 5.5 2 2l3.5 14.5L13 18"/><path d="M2 2l7.5 7.5"/></svg></div>
            <h3>الهوية البصرية والجرافيك</h3>
            <p>بناء هوية بصرية وتصميمات إعلانية وسوشيال ميديا تعكس شخصية العلامة وتزيد تذكرها.</p>
            <span class="svc-link">أعمال التصميم ←</span>
          </article>

          <article class="service-card reveal">
            <div class="svc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 22h8"/><path d="M12 18v4"/></svg></div>
            <h3>تطوير المتاجر والمواقع</h3>
            <p>تصميم وتطوير واجهات مواقع ومتاجر متجاوبة ومهيأة لرحلة مستخدم أفضل وتحويلات أعلى.</p>
            <span class="svc-link">أعمال التطوير ←</span>
          </article>
        </div>
      </div>
    </section>

    <!-- الجزء الثالث: Results / Case Studies -->
    <section class="results section" id="results">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">الجزء الثالث</span>
          <h2 class="section-title">نتائج الشركة مع <span>عملاء سابقين</span></h2>
          <p class="section-desc">كل كارت يمكن ربطه بملف HTML مستقل لدراسة الحالة الخاصة بالعميل. عدّل قيمة href داخل كل كارت لتشير إلى ملف العميل.</p>
        </div>

        <div class="filter-bar reveal" aria-label="فلترة دراسات الحالة">
          <button class="filter-btn active" data-filter="all">الكل</button>
          <button class="filter-btn" data-filter="full">دراسة حالة كاملة</button>
          <button class="filter-btn" data-filter="seo">تحسين محركات البحث</button>
          <button class="filter-btn" data-filter="ads">الحملات الإعلانية</button>
          <button class="filter-btn" data-filter="social">السوشيال ميديا</button>
          <button class="filter-btn" data-filter="dev">المواقع والمتاجر</button>
        </div>

        <div class="cases-grid">
          <!-- غيّر href إلى مسار ملف HTML الخاص بالعميل، مثال: ./clients/fashion-seo.html -->
          <a class="case-card reveal" href="./clients/fashion-seo.html" data-category="seo" target="_blank">
            <div class="case-top">
              <span class="case-type">دراسة حالة في تحسين محركات البحث</span>
              <span class="open-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </div>
            <div class="case-body">
              <h3 class="case-niche">متجر أزياء وفاشون</h3>
              <p class="case-summary">تحسين ظهور منتجات وتصنيفات متجر أزياء عبر استراتيجية كلمات شرائية ومحتوى تصنيفات وهيكلة داخلية.</p>
              <div class="case-metrics"><div class="metric"><strong>+70%</strong><span>نمو النقرات</span></div><div class="metric"><strong>3.4M</strong><span>ظهور عضوي</span></div></div>
              <div class="case-footer"><span>نيتش البراند: أزياء</span><span>فتح الملف ←</span></div>
            </div>
          </a>

          <a class="case-card reveal" href="./clients/ac-store-seo.html" data-category="seo" target="_blank">
            <div class="case-top">
              <span class="case-type">دراسة حالة في تحسين محركات البحث</span>
              <span class="open-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </div>
            <div class="case-body">
              <h3 class="case-niche">متجر مكيفات</h3>
              <p class="case-summary">رفع ترتيب صفحات المنتجات والتصنيفات وتحسين قابلية الزحف والفهرسة لمتجر متخصص في أجهزة التكييف.</p>
              <div class="case-metrics"><div class="metric"><strong>+189%</strong><span>نمو الظهور</span></div><div class="metric"><strong>5.4</strong><span>متوسط ترتيب</span></div></div>
              <div class="case-footer"><span>نيتش البراند: تكييف</span><span>فتح الملف ←</span></div>
            </div>
          </a>

          <a class="case-card reveal" href="./clients/dental-ads.html" data-category="ads" target="_blank">
            <div class="case-top">
              <span class="case-type">دراسة حالة في إدارة الحملات الإعلانية</span>
              <span class="open-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </div>
            <div class="case-body">
              <h3 class="case-niche">عيادة أسنان</h3>
              <p class="case-summary">إدارة حملات إعلانية لجذب حجوزات مؤهلة وتحسين تكلفة الاستحواذ عبر اختبار الرسائل والجمهور.</p>
              <div class="case-metrics"><div class="metric"><strong>-42%</strong><span>تكلفة العميل</span></div><div class="metric"><strong>+3.8x</strong><span>عائد الإنفاق</span></div></div>
              <div class="case-footer"><span>نيتش البراند: طبي</span><span>فتح الملف ←</span></div>
            </div>
          </a>

          <a class="case-card reveal" href="./clients/restaurant-full-case-study.html" data-category="full" target="_blank">
            <div class="case-top">
              <span class="case-type">دراسة حالة كاملة</span>
              <span class="open-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </div>
            <div class="case-body">
              <h3 class="case-niche">مطعم ومقهى</h3>
              <p class="case-summary">حملة متكاملة شملت إعلانات، محتوى، تحسين صفحات الهبوط، وتتبع التحويلات لزيادة الطلبات والحجوزات.</p>
              <div class="case-metrics"><div class="metric"><strong>+64%</strong><span>نمو الطلبات</span></div><div class="metric"><strong>+51%</strong><span>تفاعل محلي</span></div></div>
              <div class="case-footer"><span>نيتش البراند: مطاعم</span><span>فتح الملف ←</span></div>
            </div>
          </a>

          <a class="case-card reveal" href="./clients/social-media-clinic.html" data-category="social" target="_blank">
            <div class="case-top">
              <span class="case-type">دراسة حالة في إدارة السوشيال ميديا</span>
              <span class="open-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </div>
            <div class="case-body">
              <h3 class="case-niche">مركز تجميل</h3>
              <p class="case-summary">بناء خطة محتوى شهرية وتحسين شكل الحساب وزيادة التفاعل من خلال محتوى تعليمي وتحويلي.</p>
              <div class="case-metrics"><div class="metric"><strong>+220%</strong><span>نمو التفاعل</span></div><div class="metric"><strong>+78%</strong><span>رسائل العملاء</span></div></div>
              <div class="case-footer"><span>نيتش البراند: تجميل</span><span>فتح الملف ←</span></div>
            </div>
          </a>

          <a class="case-card reveal" href="./clients/ecommerce-development.html" data-category="dev" target="_blank">
            <div class="case-top">
              <span class="case-type">دراسة حالة في تطوير المتاجر</span>
              <span class="open-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg></span>
            </div>
            <div class="case-body">
              <h3 class="case-niche">متجر إلكتروني</h3>
              <p class="case-summary">تصميم واجهة متجر سريعة ومتجاوبة وتحسين تجربة المستخدم لتسهيل رحلة الشراء وتقليل الاحتكاك.</p>
              <div class="case-metrics"><div class="metric"><strong>+31%</strong><span>تحسن التحويل</span></div><div class="metric"><strong>-28%</strong><span>انخفاض الارتداد</span></div></div>
              <div class="case-footer"><span>نيتش البراند: تجارة إلكترونية</span><span>فتح الملف ←</span></div>
            </div>
          </a>
        </div>

        <div class="bottom-cta reveal">
          <div>
            <h3>جاهز لإضافة ملفات العملاء الحقيقية؟</h3>
            <p>ارفع ملفات HTML داخل مجلد clients ثم عدّل روابط href في كروت دراسات الحالة فقط.</p>
          </div>
          <a class="btn" href="#hero">العودة للأعلى</a>
        </div>
      </div>
    </section>
  </main>

  <script>
    // فلترة كروت دراسات الحالة حسب نوع الدراسة
    const filterButtons = document.querySelectorAll('.filter-btn');
    const caseCards = document.querySelectorAll('.case-card');

    filterButtons.forEach((button) => {
      button.addEventListener('click', () => {
        const filter = button.dataset.filter;
        filterButtons.forEach((btn) => btn.classList.remove('active'));
        button.classList.add('active');

        caseCards.forEach((card) => {
          const isVisible = filter === 'all' || card.dataset.category === filter;
          card.classList.toggle('hidden', !isVisible);
        });
      });
    });

    // ظهور ناعم للعناصر عند التمرير
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });

    document.querySelectorAll('.reveal').forEach((el) => revealObserver.observe(el));
  </script>
</body>
</html> 