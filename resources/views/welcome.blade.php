<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Khoirin Nasriyati — Premium Developer Portfolio</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<style>
  :root {
    --bg-dark: #020617;
    --bg-light: #f8fafc;
    --primary: #7c3aed;
    --secondary: #db2777;
    --highlight: linear-gradient(135deg, #7c3aed, #db2777);
    --text-main: #f8fafc;
    --text-muted: #94a3b8;
    --card-bg: rgba(15, 23, 42, 0.4);
    --border-color: rgba(255, 255, 255, 0.08);
    --section-bg: rgba(255, 255, 255, 0.02);
  }

  body.light-mode {
    --bg-dark: var(--bg-light);
    --text-main: #0f172a;
    --text-muted: #64748b;
    --card-bg: rgba(255, 255, 255, 0.6);
    --border-color: rgba(15, 23, 42, 0.08);
    --section-bg: rgba(15, 23, 42, 0.02);
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }

  body {
    background: var(--bg-dark);
    color: var(--text-main);
    font-family: 'Inter', sans-serif;
    transition: background-color 0.5s ease, color 0.5s ease;
    overflow-x: hidden;
  }

  .font-head { font-family: 'Poppins', sans-serif; }
  .font-mono { font-family: 'JetBrains Mono', monospace; }

  /* Background Effects */
  .blob { position: absolute; border-radius: 50%; filter: blur(100px); z-index: -1; animation: move 20s infinite alternate; }
  @keyframes move { from { transform: translate(0, 0); } to { transform: translate(100px, 100px) scale(1.2); } }
  .noise { position: fixed; inset: 0; z-index: 9999; pointer-events: none; opacity: 0.03; background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E"); }
  #cursor-glow { position: fixed; width: 600px; height: 600px; background: radial-gradient(circle, rgba(124, 58, 237, 0.15) 0%, transparent 70%); border-radius: 50%; pointer-events: none; z-index: 9998; transform: translate(-50%, -50%); }

  /* Glassmorphism */
  .glass { background: var(--card-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid var(--border-color); }
  .glass:hover { border-color: rgba(124, 58, 237, 0.3); box-shadow: 0 0 40px rgba(124, 58, 237, 0.1); }

  /* Animations */
  .floating { animation: float 6s ease-in-out infinite; }
  @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
  .floating-delayed { animation: float 6s ease-in-out infinite 3s; }

  /* Theme Toggle */
  .theme-toggle { width: 60px; height: 30px; background: rgba(124, 58, 237, 0.1); border-radius: 30px; position: relative; cursor: pointer; border: 1px solid var(--border-color); display: flex; align-items: center; padding: 0 5px; transition: 0.3s; }
  .theme-toggle .dot { width: 22px; height: 22px; background: #fff; border-radius: 50%; transition: 0.3s; }
  body.light-mode .theme-toggle .dot { transform: translateX(28px); background: var(--primary); }

  .text-h { background: var(--highlight); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

  /* Background Code Animation */
  .code-snippet { position: absolute; color: var(--primary); font-family: 'JetBrains Mono', monospace; font-size: 14px; opacity: 0; pointer-events: none; z-index: -1; white-space: nowrap; animation: codeFall var(--duration) linear infinite; }
  @keyframes codeFall {
    0% { transform: translateY(-100px); opacity: 0; }
    10% { opacity: var(--max-opacity); }
    90% { opacity: var(--max-opacity); }
    100% { transform: translateY(100vh); opacity: 0; }
  }
</style>
</head>
<body class="dark-mode">

<div class="noise"></div>
<div id="cursor-glow"></div>
<div id="code-bg-container" class="fixed inset-0 pointer-events-none z-[-2] overflow-hidden"></div>

<!-- Background Blobs -->
<div class="blob w-[500px] h-[500px] bg-purple-600/20 top-[-10%] left-[-10%]"></div>
<div class="blob w-[400px] h-[400px] bg-pink-600/10 bottom-[10%] right-[10%]"></div>

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-[1000] px-[6%] py-9 flex justify-between items-center transition-all duration-300 backdrop-blur-md" id="navbar">
  <div class="logo font-head font-extrabold text-2xl tracking-tighter text-h">
    &lt;KHOIRIN/&gt;
  </div>
  
  <ul class="hidden md:flex gap-8 font-medium text-sm transition-colors items-center" style="color: var(--text-main)">
    <li><a href="#hero" class="hover:text-purple-500">Home</a></li>
    <li><a href="#exp" class="hover:text-purple-500">Experiences</a></li>
    <li><a href="#skills" class="hover:text-purple-500">Skills</a></li>
    <li><a href="#works" class="hover:text-purple-500">Projects</a></li>
    <li><a href="#certs" class="hover:text-purple-500">Certifications</a></li>
    <li><a href="#contact" class="hover:text-purple-500">Contact</a></li>
  </ul>

  <div class="flex items-center gap-6">
    <div class="theme-toggle" onclick="toggleTheme()">
      <div class="dot"></div>
    </div>
    <a href="#contact" class="hidden lg:block px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full font-bold text-xs uppercase tracking-widest hover:scale-105 transition-all text-white">Hubungi Saya</a>
  </div>
</nav>

<!-- HERO -->
<section id="hero" class="relative min-h-screen flex items-center pt-0 overflow-hidden">
  <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
    <div class="hero-text" data-aos="fade-right">
      <div class="inline-block px-4 py-1 rounded-full bg-purple-600/10 border border-purple-500/20 text-purple-400 text-[10px] font-bold tracking-widest uppercase mb-6">
        <span class="inline-block w-2 h-2 rounded-full bg-purple-500 animate-pulse mr-2"></span>
        open to work 2026
      </div>
      <h1 class="font-head text-6xl lg:text-8xl font-extrabold leading-[0.9] mb-4">
        Khoirin<br><span class="text-h">Nasriyati</span>
      </h1>
      <div class="text-xl lg:text-2xl font-medium mb-10 min-h-[1.5em] font-mono" style="color: var(--text-muted)">
        &gt; <span id="typewriter" class="text-h border-r-2 border-purple-500 pr-1"></span>
      </div>
      <p class="text-xl md:text-2xl mb-12 max-w-2xl mx-auto md:mx-0 leading-relaxed font-head" style="color: var(--text-muted)">
        Crafting <span class="text-white bg-purple-600 px-2 py-1 rounded-lg">High-End</span> Experiences at the intersection of <span class="italic">Design & Code</span>.
      </p>
      <p class="text-lg max-w-lg mb-12 leading-relaxed" style="color: var(--text-muted)">
        Saya membangun pengalaman digital yang bukan hanya berjalan, tapi juga berkesan.
Menggabungkan estetika desain, logika yang kuat, dan sentuhan inovasi di setiap baris kode.
      </p>
      <div class="flex flex-wrap gap-4">
        <a href="#works" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl font-bold text-white shadow-lg shadow-purple-500/20 hover:scale-105 hover:shadow-purple-500/40 transition-all">View Projects</a>
        <a href="#contact" class="px-8 py-4 bg-white/5 border border-white/10 rounded-2xl font-bold hover:bg-white/10 transition-all">Contact Me</a>
      </div>
    </div>

    <div class="relative hero-visual flex justify-center items-center" data-aos="zoom-in">
      <!-- Glow Background -->
      <div class="absolute w-[600px] h-[600px] bg-purple-600/15 rounded-full blur-[120px] animate-pulse"></div>
      
      <!-- Transparent Oval Backdrop (Adjusted Proportions) -->
      <div class="absolute w-[70%] lg:w-[75%] aspect-[4/5] glass rounded-full border border-white/10 opacity-20 shadow-2xl"></div>

      <!-- Profile Image with Oval Mask (Adjusted Proportions) -->
      <div class="relative z-10 w-[85%] lg:w-[95%] aspect-[4/5] rounded-full overflow-hidden flex items-end justify-center">
        <img src="{{ asset('images/profile.png') }}" alt="Khoirin Nasriyati" 
             onerror="this.src='https://api.dicebear.com/7.x/avataaars/svg?seed=Khoirin'; this.onerror=null;"
             class="w-full h-full object-contain mb-[-2%] drop-shadow-[0_0_100px_rgba(124,58,237,0.5)] transform hover:scale-105 transition-transform duration-700">
      </div>

      <!-- Floating Card 1: Identity (Enlarged & Re-positioned) -->
      <div class="absolute z-20 top-[180px] left-[-40px] floating-delayed">
        <div class="glass p-7 rounded-3xl font-mono text-sm border border-white/10 shadow-[0_0_50px_rgba(0,0,0,0.3)]">
          <div class="flex gap-2 mb-4"><div class="w-3 h-3 rounded-full bg-red-400"></div><div class="w-3 h-3 rounded-full bg-yellow-400"></div><div class="w-3 h-3 rounded-full bg-green-400"></div></div>
          <div class="text-purple-400 text-base">const <span class="text-white">identity</span> = {</div>
          <div class="pl-5 text-base leading-relaxed">name: <span class="text-pink-400" id="card-name"></span>,</div>
          <div class="pl-5 text-base leading-relaxed">role: <span class="text-pink-400" id="card-role"></span></div>
          <div class="text-base">};</div>
        </div>
      </div>
      <!-- Floating Card 2: Stack -->
      <div class="absolute z-20 bottom-10 right-[-20px] floating">
        <div class="glass px-6 py-4 rounded-2xl flex items-center gap-4 border border-white/10 shadow-2xl">
          <div class="flex -space-x-3"><div class="w-10 h-10 rounded-full bg-blue-500/20 border border-blue-400 flex items-center justify-center text-sm">⚛️</div><div class="w-10 h-10 rounded-full bg-yellow-500/20 border border-yellow-400 flex items-center justify-center text-sm">JS</div></div>
          <span class="text-xs font-bold tracking-tighter" style="color: var(--text-muted)">STACK PREF</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="py-32">
  <div class="container mx-auto px-6 max-w-4xl text-center" data-aos="fade-up">
    <!-- Profile Photo -->
    <div class="relative w-48 h-48 mx-auto mb-10 group">
      <div class="absolute inset-0 bg-purple-600 blur-2xl opacity-20 group-hover:opacity-40 transition-opacity rounded-full"></div>
      <div class="relative w-full h-full rounded-full border-2 border-white/10 p-2 glass overflow-hidden group-hover:scale-105 transition-transform duration-500">
        <img src="{{asset('images/profile.png')}}" class="w-full h-full object-cover rounded-full" alt="Khoirin Nasriyati Profile">
      </div>
    </div>
    <div class="text-purple-500 font-bold mb-4 tracking-[0.3em] text-xs uppercase">Tentang Saya</div>
    <h3 class="font-head text-4xl lg:text-6xl font-extrabold mb-8 leading-tight">About <span class="text-h">Me</span></h3>
    <p class="mb-6 text-xl leading-relaxed font-medium" style="color: var(--text-main)">
      Mahasiswa Teknik Informatika yang berfokus pada pengembangan web dan pemanfaatan teknologi secara kreatif. Terbiasa terlibat dalam proyek dan organisasi, dengan kemampuan problem-solving, komunikasi yang baik, serta komitmen terhadap hasil yang berkualitas.
    </p>
    <p class="mb-10 text-lg leading-relaxed italic font-semibold" style="color: var(--primary)">
      "Bagi saya, teknologi bukan sekadar kode, tetapi tentang menciptakan solusi yang bermakna"
    </p>
    
    <!-- CV & Socials Row -->
    <div class="space-y-10 mt-12">
      <div class="max-w-lg mx-auto">
        <a href="#" class="w-full flex items-center justify-center gap-3 py-4 bg-transparent border border-white/20 rounded-xl font-bold hover:bg-white/5 transition-all text-sm group">
          <span class="text-xl group-hover:scale-110 transition-transform">📄</span> Download CV
        </a>
      </div>
      
      <div class="flex flex-wrap justify-center gap-4">
        <a href="https://www.instagram.com/khrn.nsyt?igsh=MTdldmQ4MjZncnU2eg==" target="_blank" class="px-5 py-3 glass rounded-full flex items-center gap-2 text-sm font-medium hover:bg-white/10 transition-all border border-white/5">
          <span class="text-lg">📸</span> Instagram
        </a>
        <a href="https://www.linkedin.com/in/airin-ririn-950ba1389" target="_blank" class="px-5 py-3 glass rounded-full flex items-center gap-2 text-sm font-medium hover:bg-white/10 transition-all border border-white/5">
          <span class="text-lg">🔗</span> LinkedIn
        </a>
        <a href="https://github.com/airinmy13" target="_blank" class="px-5 py-3 glass rounded-full flex items-center gap-2 text-sm font-medium hover:bg-white/10 transition-all border border-white/5">
          <span class="text-lg">🐙</span> GitHub
        </a>
        <a href="mailto:airinr879@gmail.com" class="px-5 py-3 glass rounded-full flex items-center gap-2 text-sm font-medium hover:bg-white/10 transition-all border border-white/5">
          <span class="text-lg">✉️</span> Email
        </a>
        <a href="https://wa.me/6285219473217" target="_blank" class="px-5 py-3 glass rounded-full flex items-center gap-2 text-sm font-medium hover:bg-white/10 transition-all border border-white/5">
          <span class="text-lg">💬</span> WhatsApp
        </a>
      </div>
    </div>
  </div>
</section>

<!-- EXPERIENCES -->
<section id="exp" class="py-32 relative overflow-hidden">
  <div class="container mx-auto px-6">
    <div class="mb-20 flex flex-col items-center text-center" data-aos="fade-up">
      <h2 class="font-head text-5xl font-extrabold mb-4">My <span class="text-h">Experiences</span></h2>
      <div class="w-20 h-1 bg-purple-600 rounded-full"></div>
    </div>

    <div class="max-w-5xl mx-auto space-y-12">
      <!-- Experience Item 1: Sekretaris Divisi -->
      <div class="relative group" data-aos="fade-up">
        <div class="glass p-8 rounded-[2.5rem] border border-white/5 transition-all hover:border-purple-500/30 overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
            <!-- Left: Image -->
            <div class="md:col-span-5">
              <div class="aspect-video md:aspect-square rounded-3xl overflow-hidden border border-white/10 group-hover:border-purple-500/20 transition-all shadow-2xl">
                <img src="{{asset('images/Genbi.jpeg')}}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="GenBI Activity">
              </div>
            </div>
            <!-- Right: Content -->
            <div class="md:col-span-7 text-left">
              <div class="flex flex-col gap-2 mb-6">
                <div class="text-xs font-bold uppercase tracking-widest px-4 py-2 bg-purple-600/10 rounded-full w-fit" style="color: var(--primary)">Jan 2025 - Present</div>
                <h4 class="text-3xl font-bold text-white group-hover:text-purple-400 transition-colors">Generasi Baru Indonesia (GenBI)</h4>
                <p class="text-purple-500 font-medium text-lg">Sekretaris Divisi — East Java Chapter</p>
              </div>
              <p class="text-lg leading-relaxed" style="color: var(--text-muted)">Mengoordinasikan administrasi divisi dan mahir dalam manajemen administrasi, serta aktif dalam program pengabdian masyarakat regional.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Experience Item 2: Capacity Building -->
      <div class="relative group" data-aos="fade-up" data-aos-delay="100">
        <div class="glass p-8 rounded-[2.5rem] border border-white/5 transition-all hover:border-purple-500/30 overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
            <!-- Left: Image -->
            <div class="md:col-span-5">
              <div class="aspect-video md:aspect-square rounded-3xl overflow-hidden border border-white/10 group-hover:border-purple-500/20 transition-all shadow-2xl">
                <img src="{{asset('images/Genbi2.JPG')}}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="Leadership Capacity Building">
              </div>
            </div>
            <!-- Right: Content -->
            <div class="md:col-span-7 text-left">
              <div class="flex flex-col gap-2 mb-6">
                <div class="text-xs font-bold uppercase tracking-widest px-4 py-2 bg-white/5 rounded-full w-fit" style="color: var(--text-muted)">Surabaya, 31 Oktober 2025</div>
                <h4 class="text-3xl font-bold text-white group-hover:text-purple-400 transition-colors">Leadership Capacity Building</h4>
                <p class="text-purple-500 font-medium text-lg">Awardee Bank Indonesia</p>
              </div>
              <p class="text-lg leading-relaxed mb-4" style="color: var(--text-muted)">
                Sebagai awardee Bank Indonesia, saya mengikuti kegiatan Capacity Building Kepemimpinan GENBI 2025 yang mengusung tema <span class="text-purple-400">“Leading Change, Inspiring the Future.”</span>
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Experience Item 3: Project Delivery -->
      <div class="relative group" data-aos="fade-up" data-aos-delay="200">
        <div class="glass p-8 rounded-[2.5rem] border border-white/5 transition-all hover:border-purple-500/30 overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
            <!-- Left: Image -->
            <div class="md:col-span-5">
              <div class="aspect-video md:aspect-square rounded-3xl overflow-hidden border border-white/10 group-hover:border-purple-500/20 transition-all shadow-2xl">
                <img src="{{asset('images/Poject.jpeg')}}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="Website Project Delivery">
              </div>
            </div>
            <!-- Right: Content -->
            <div class="md:col-span-7 text-left">
              <div class="flex flex-col gap-2 mb-6">
                <div class="text-xs font-bold uppercase tracking-widest px-4 py-2 bg-white/5 rounded-full w-fit" style="color: var(--text-muted)">Project Milestone</div>
                <h4 class="text-3xl font-bold text-white group-hover:text-purple-400 transition-colors">From Idea to Execution – Website Project Delivery</h4>
                <p class="text-purple-500 font-medium text-lg">Lead Developer & Client Coordinator</p>
              </div>
              <p class="text-lg leading-relaxed mb-4" style="color: var(--text-muted)">
                Proyek ini menjadi salah satu pengalaman berharga dalam perjalanan saya di dunia teknologi. Bersama tim, saya belajar bagaimana membangun website bukan hanya dari sisi teknis, tetapi juga dari sisi komunikasi dan kepercayaan dengan klien.
              </p>
              <p class="text-lg leading-relaxed" style="color: var(--text-muted)">
                Penyerahan project ini bukan hanya tentang selesai membuat website, tetapi tentang menghadirkan solusi yang bermanfaat dan berdampak.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Experience Item 4: GENBI Mengajar -->
      <div class="relative group" data-aos="fade-up" data-aos-delay="300">
        <div class="glass p-8 rounded-[2.5rem] border border-white/5 transition-all hover:border-purple-500/30 overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
            <!-- Left: Image -->
            <div class="md:col-span-5">
              <div class="aspect-video md:aspect-square rounded-3xl overflow-hidden border border-white/10 group-hover:border-purple-500/20 transition-all shadow-2xl">
                <img src="{{asset('images/Genbi3.JPG')}}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="GENBI Mengajar Activity">
              </div>
            </div>
            <!-- Right: Content -->
            <div class="md:col-span-7 text-left">
              <div class="flex flex-col gap-2 mb-6">
                <div class="text-xs font-bold uppercase tracking-widest px-4 py-2 bg-purple-600/10 rounded-full w-fit" style="color: var(--primary)">13 Januari 2026</div>
                <h4 class="text-3xl font-bold text-white group-hover:text-purple-400 transition-colors">GENBI Mengajar</h4>
                <p class="text-purple-500 font-medium text-lg">Awardee Bank Indonesia</p>
              </div>
              <p class="text-lg leading-relaxed mb-4" style="color: var(--text-muted)">
                Pada 13 Januari 2026, saya berkesempatan menjadi bagian dari program <span class="text-purple-400 font-bold">GENBI Mengajar</span>. Kegiatan ini menjadi ruang bagi saya untuk berbagi ilmu dan motivasi.
              </p>
              <p class="text-lg leading-relaxed italic" style="color: var(--text-muted)">
                "Bagi saya, mengajar adalah tentang menumbuhkan harapan dan membangun kepercayaan diri mereka untuk bermimpi lebih besar."
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Experience Item 5: BNSP Certification -->
      <div class="relative group" data-aos="fade-up" data-aos-delay="400">
        <div class="glass p-8 rounded-[2.5rem] border border-white/5 transition-all hover:border-purple-500/30 overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-10 items-center">
            <!-- Left: Image -->
            <div class="md:col-span-5">
              <div class="aspect-video md:aspect-square rounded-3xl overflow-hidden border border-white/10 group-hover:border-purple-500/20 transition-all shadow-2xl">
                <img src="{{asset('images/management.jpeg')}}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700" alt="BNSP Certification Activity">
              </div>
            </div>
            <!-- Right: Content -->
            <div class="md:col-span-7 text-left">
              <div class="flex flex-col gap-2 mb-6">
                <div class="text-xs font-bold uppercase tracking-widest px-4 py-2 bg-white/5 rounded-full w-fit" style="color: var(--text-muted)">Professional Certification</div>
                <h4 class="text-3xl font-bold text-white group-hover:text-purple-400 transition-colors">BNSP Risk Management Certification</h4>
                <p class="text-purple-500 font-medium text-lg">Bank Indonesia – Surabaya</p>
              </div>
              <p class="text-lg leading-relaxed mb-4" style="color: var(--text-muted)">
                Berpartisipasi dalam Sertifikasi Manajemen Risiko sebagai bagian dari pengembangan kompetensi profesional.
              </p>
              <p class="text-lg leading-relaxed" style="color: var(--text-muted)">
                Melalui program ini, saya mempelajari framework manajemen risiko, proses identifikasi dan evaluasi risiko, serta strategi mitigasi yang efektif. Pengalaman ini meningkatkan kemampuan saya dalam pengambilan keputusan berbasis data dan analisis risiko yang terstruktur.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills" class="py-32" style="background: var(--section-bg)">
  <div class="container mx-auto px-6 text-center">
    <div class="mb-16" data-aos="fade-up">
      <h2 class="font-head text-5xl font-extrabold mb-4">My <span class="text-h">Skills</span></h2>
      <p class="italic text-sm" style="color: var(--text-muted)">Technical and Soft Skills</p>
    </div>

    <!-- Soft Skills Badges -->
    <div class="flex flex-wrap justify-center gap-4 mb-20" data-aos="fade-up">
      <span class="px-8 py-3 rounded-2xl glass font-bold transition-all border-l-4 border-purple-500 shadow-lg shadow-purple-500/10" style="color: var(--text-main)">Leadership</span>
      <span class="px-8 py-3 rounded-2xl glass font-bold transition-all border-l-4 border-blue-500 shadow-lg shadow-blue-500/10" style="color: var(--text-main)">Project Management</span>
      <span class="px-8 py-3 rounded-2xl glass font-bold transition-all border-l-4 border-emerald-500 shadow-lg shadow-emerald-500/10" style="color: var(--text-main)">Critical Thinking</span>
      <span class="px-8 py-3 rounded-2xl glass font-bold transition-all border-l-4 border-orange-500 shadow-lg shadow-orange-500/10" style="color: var(--text-main)">Communication</span>
      <span class="px-8 py-3 rounded-2xl glass font-bold transition-all border-l-4 border-pink-500 shadow-lg shadow-pink-500/10" style="color: var(--text-main)">Time Management</span>
      <span class="px-8 py-3 rounded-2xl glass font-bold transition-all border-l-4 border-cyan-500 shadow-lg shadow-cyan-500/10" style="color: var(--text-main)">Team Work</span>
    </div>

    <!-- Tech Icons Grid -->
    <div class="glass p-12 rounded-[50px] inline-block mx-auto relative overflow-hidden group" data-aos="zoom-in">
      <div class="absolute inset-0 bg-gradient-to-tr from-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
      <div class="flex flex-wrap justify-center gap-10 items-center relative z-10">
        <!-- Gemini AI -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="Gemini AI">
          <img src="{{asset('images/Gemini-Symbol.png')}}" class="w-full h-full object-contain" alt="Gemini">
        </div>
        <!-- GitHub -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500 glass rounded-xl p-2" title="GitHub">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg" class="w-full h-full filter invert dark:invert-0" alt="GitHub">
        </div>
        <!-- C++ -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="C++">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/cplusplus/cplusplus-original.svg" class="w-full h-full" alt="C++">
        </div>
        <!-- MySQL -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="MySQL">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/mysql/mysql-original-wordmark.svg" class="w-full h-full" alt="MySQL">
        </div>
        <!-- JS -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="JavaScript">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg" class="w-full h-full rounded-lg" alt="JS">
        </div>
        <!-- Java -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="Java">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/java/java-original.svg" class="w-full h-full" alt="Java">
        </div>
        <!-- ChatGPT -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="ChatGPT">
          <img src="{{asset('images/gptpng.png')}}" class="w-full h-full object-contain" alt="ChatGPT">
        </div>
        <!-- VS Code -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="VS Code">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/vscode/vscode-original.svg" class="w-full h-full" alt="VSCode">
        </div>
        <!-- HTML5 -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="HTML5">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/html5/html5-original.svg" class="w-full h-full" alt="HTML5">
        </div>
        <!-- PHP -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="PHP">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg" class="w-full h-full" alt="PHP">
        </div>
        <!-- Laravel -->
        <div class="w-14 h-14 flex items-center justify-center hover:scale-125 transition-transform duration-500" title="Laravel">
          <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/laravel/laravel-original.svg" class="w-full h-full" alt="Laravel">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WORKS -->
<section id="works" class="py-32">
  <div class="container mx-auto px-6">
    <div class="flex flex-col items-center text-center mb-16" data-aos="fade-up">
      <div>
        <h2 class="font-head text-5xl font-extrabold mb-2" style="color: var(--text-main)">Selected <span class="text-h">Works</span></h2>
        <p class="font-bold uppercase tracking-widest text-xs mb-6" style="color: var(--text-muted)">A glimpse of my digital creations</p>
      </div>
      <a href="#" class="pb-2 border-b-2 border-purple-600 font-bold text-sm hover:text-purple-500 transition-colors w-fit" style="color: var(--primary)">See all projects</a>
    </div>
    <div class="max-w-2xl mx-auto">
      <a href="https://game.tamanbelajarsedjati.com/" target="_blank" class="group relative block" data-aos="fade-up">
        <div class="aspect-video bg-slate-900 rounded-3xl overflow-hidden relative border border-white/5 shadow-2xl">
          <!-- Mockup Background -->
          <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/60 via-purple-900/40 to-slate-900/80"></div>
          <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-10"></div>
          
          <!-- Mockup UI Elements -->
          <div class="absolute inset-0 p-6 flex flex-col gap-4">
            <!-- Top Bar -->
            <div class="flex justify-between items-center bg-white/5 rounded-xl p-3 border border-white/10 backdrop-blur-md">
              <div class="flex gap-2">
                <div class="w-2 h-2 rounded-full bg-red-500"></div>
                <div class="w-2 h-2 rounded-full bg-yellow-500"></div>
                <div class="w-2 h-2 rounded-full bg-green-500"></div>
              </div>
              <div class="w-32 h-2 bg-white/10 rounded-full"></div>
              <div class="w-8 h-8 rounded-full bg-purple-500/40 border border-purple-500/30"></div>
            </div>
            
            <!-- Main Dashboard Area -->
            <div class="flex-1 grid grid-cols-12 gap-4">
              <!-- Sidebar -->
              <div class="col-span-3 flex flex-col gap-3">
                <div class="w-full h-8 bg-white/5 rounded-lg border border-white/5"></div>
                <div class="w-full h-8 bg-purple-500/20 rounded-lg border border-purple-500/20"></div>
                <div class="w-full h-8 bg-white/5 rounded-lg border border-white/5"></div>
                <div class="w-3/4 h-8 bg-white/5 rounded-lg border border-white/5"></div>
              </div>
              
              <!-- Content Grid -->
              <div class="col-span-9 flex flex-col gap-4">
                <div class="h-24 bg-gradient-to-r from-purple-600/20 to-pink-600/20 rounded-2xl border border-white/5 flex items-center justify-center relative overflow-hidden group-hover:from-purple-600/40 group-hover:to-pink-600/40 transition-all duration-700">
                  <div class="absolute inset-0 flex items-center justify-center">
                    <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-2xl group-hover:scale-125 transition-transform duration-500">🎮</div>
                  </div>
                </div>
                <div class="flex-1 grid grid-cols-3 gap-4">
                  <div class="bg-white/5 rounded-xl border border-white/5 p-3 flex flex-col gap-2">
                     <div class="w-full h-12 bg-white/10 rounded-lg"></div>
                     <div class="w-3/4 h-2 bg-white/10 rounded-full"></div>
                  </div>
                  <div class="bg-white/5 rounded-xl border border-white/5 p-3 flex flex-col gap-2">
                     <div class="w-full h-12 bg-white/10 rounded-lg"></div>
                     <div class="w-3/4 h-2 bg-white/10 rounded-full"></div>
                  </div>
                  <div class="bg-white/5 rounded-xl border border-white/5 p-3 flex flex-col gap-2 relative">
                     <div class="w-full h-12 bg-purple-600/40 rounded-lg flex items-center justify-center text-xs font-bold text-white shadow-lg shadow-purple-500/20">PLAY</div>
                     <div class="w-3/4 h-2 bg-white/10 rounded-full"></div>
                     <!-- Floating Badge -->
                     <div class="absolute -top-2 -right-2 w-5 h-5 bg-pink-500 rounded-full flex items-center justify-center text-[8px] font-bold text-white animate-pulse">!</div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Progress Tracker -->
            <div class="h-4 bg-black/40 rounded-full border border-white/10 relative overflow-hidden">
               <div class="absolute top-0 left-0 h-full w-[70%] bg-gradient-to-r from-purple-500 to-pink-600 rounded-full group-hover:w-[90%] transition-all duration-1000 ease-out shadow-lg shadow-purple-500/50"></div>
            </div>
          </div>
          
          <!-- Hover Effects Overlay -->
          <div class="absolute inset-0 bg-gradient-to-t from-slate-900 to-transparent opacity-40"></div>
          <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="px-8 py-3 bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl font-bold text-white text-sm tracking-widest uppercase scale-90 group-hover:scale-100 transition-transform duration-500">View Live Demo ✨</div>
          </div>
        </div>
        <div class="mt-6 flex justify-between items-start">
          <div>
            <h4 class="font-head text-2xl font-bold mb-2" style="color: var(--text-main)">EduGame Platform</h4>
            <p class="text-sm" style="color: var(--text-muted)">Membangun masa depan pendidikan melalui gamifikasi interaktif.</p>
          </div>
          <div class="text-xs font-bold text-purple-400 bg-purple-600/10 px-3 py-1 rounded-full uppercase">LIVE PROJECT</div>
        </div>
      </a>
    </div>
  </div>
</section>

<!-- CERTIFICATIONS -->
<section id="certs" class="py-32" style="background: var(--section-bg)">
  <div class="container mx-auto px-6">
    <div class="mb-20 text-center" data-aos="fade-up">
      <h2 class="font-head text-5xl font-extrabold mb-4" style="color: var(--text-main)">My <span class="text-h">Certifications</span></h2>
      <p class="uppercase tracking-widest text-xs font-bold" style="color: var(--text-muted)">Validated Expertise</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- Certification Placeholder -->
      <div class="glass p-8 rounded-3xl border border-white/5 hover:border-purple-500/30 transition-all group" data-aos="zoom-in">
        <div class="w-full aspect-[4/3] rounded-2xl mb-6 flex items-center justify-center text-4xl group-hover:scale-105 transition-transform" style="background: var(--section-bg)">📜</div>
        <h4 class="text-xl font-bold mb-2" style="color: var(--text-main)">BNSP Manajemen Risiko</h4>
        <p class="text-sm" style="color: var(--text-muted)">Badan Nasional Sertifikasi Profesi</p>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<section id="contact" class="py-32">
  <div class="container mx-auto px-6">
    <div class="glass p-12 lg:p-20 rounded-[3rem] relative overflow-hidden">
      <div class="absolute top-0 right-0 w-80 h-80 bg-purple-600/10 rounded-full blur-[100px]"></div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 relative z-10">
        <div data-aos="fade-right">
          <h2 class="font-head text-5xl font-extrabold mb-6 leading-tight">Mari Memulai <br><span class="text-h">Sesuatu</span></h2>
          <p class="text-lg mb-10 max-w-sm" style="color: var(--text-muted)">Punya proyek impian? Atau hanya ingin bertegur sapa di Bojonegoro? Email saya terbuka untuk diskusi.</p>
          <div class="flex flex-col gap-6">
            <div class="flex items-center gap-6 group">
              <div class="w-14 h-14 rounded-2xl bg-purple-600/10 flex items-center justify-center text-2xl group-hover:bg-purple-600 group-hover:text-white transition-all transition-duration-500">📧</div>
              <div><div class="text-xs font-bold uppercase tracking-widest" style="color: var(--text-muted)">Email Signal</div><div class="font-bold transition-all cursor-pointer" onclick="copyEmail()" id="emailText" style="color: var(--text-main)">airinr879@gmail.com</div></div>
            </div>
            <div class="flex items-center gap-6 group">
              <div class="w-14 h-14 rounded-2xl bg-purple-600/10 flex items-center justify-center text-2xl group-hover:bg-purple-600 group-hover:text-white transition-all transition-duration-500">📱</div>
              <div><div class="text-xs font-bold uppercase tracking-widest" style="color: var(--text-muted)">WhatsApp Signal</div><div class="font-bold cursor-pointer" onclick="window.open('https://wa.me/6285219473217', '_blank')" style="color: var(--text-main)">0852 1947 3217</div></div>
            </div>
            <div class="flex items-center gap-6 group">
              <div class="w-14 h-14 rounded-2xl bg-purple-600/10 flex items-center justify-center text-2xl group-hover:bg-purple-600 group-hover:text-white transition-all transition-duration-500">📍</div>
              <div><div class="text-xs font-bold uppercase tracking-widest" style="color: var(--text-muted)">Base Station</div><div class="font-bold" style="color: var(--text-main)">Bojonegoro, Indonesia</div></div>
            </div>
          </div>
        </div>
        <div class="glass p-10 rounded-3xl overflow-hidden" data-aos="fade-left">
          <!-- Google Maps Embed -->
          <div class="w-full h-48 rounded-2xl overflow-hidden mb-6 grayscale opacity-80 border border-white/10">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.00667622876!2d112.15623897356883!3d-7.125221869875712!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e778c11da4604ef%3A0xf7fdf9205db9393f!2sMasjid%20Al-Abror!5e0!3m2!1sid!2sid!4v1771944448194!5m2!1sid!2sid" 
              class="w-full h-full border-0" 
              allowfullscreen="" 
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          </div>
          <form class="space-y-6" onsubmit="handleSubmit(event)">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest" style="color: var(--text-muted)">Nama Lengkap</label>
                <input type="text" placeholder="Nama Anda" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 focus:border-purple-600 outline-none transition-all" style="color: var(--text-main); background: var(--card-bg); border-color: var(--border-color)">
              </div>
              <div class="space-y-2">
                <label class="text-xs font-bold uppercase tracking-widest" style="color: var(--text-muted)">Email Address</label>
                <input type="email" placeholder="email@example.com" class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 focus:border-purple-600 outline-none transition-all" style="color: var(--text-main); background: var(--card-bg); border-color: var(--border-color)">
              </div>
            </div>
            <div class="space-y-2">
              <label class="text-xs font-bold uppercase tracking-widest" style="color: var(--text-muted)">Pesan Signal</label>
              <textarea placeholder="Ceritakan proyek Anda..." class="w-full bg-white/5 border border-white/5 rounded-2xl p-4 h-32 focus:border-purple-600 outline-none transition-all" style="color: var(--text-main); background: var(--card-bg); border-color: var(--border-color)"></textarea>
            </div>
            <button class="w-full py-5 bg-gradient-to-r from-purple-600 to-pink-600 rounded-2xl font-bold text-white shadow-xl shadow-purple-500/20 hover:scale-[1.02] transition-all">Kirim Signal ✨</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="py-12 border-t" style="background: var(--section-bg); border-color: var(--border-color)">
  <div class="container mx-auto px-6">
    <div class="flex flex-col md:flex-row justify-between items-center gap-8">
      <!-- Logo & Socials -->
      <div class="flex flex-col md:flex-row items-center gap-8">
        <div class="logo font-head font-extrabold text-2xl tracking-tighter text-h">&lt;KHOIRIN/&gt;</div>
        <div class="flex gap-4">
          <a href="https://www.instagram.com/khrn.nsyt?igsh=MTdldmQ4MjZncnU2eg==" target="_blank" class="w-10 h-10 rounded-full flex items-center justify-center text-xs hover:bg-purple-600 hover:text-white transition-all border" style="background: var(--card-bg); border-color: var(--border-color); color: var(--text-main)">IG</a>
          <a href="https://www.linkedin.com/in/airin-ririn-950ba1389" target="_blank" class="w-10 h-10 rounded-full flex items-center justify-center text-xs hover:bg-purple-600 hover:text-white transition-all border" style="background: var(--card-bg); border-color: var(--border-color); color: var(--text-main)">LI</a>
          <a href="https://github.com/airinmy13" target="_blank" class="w-10 h-10 rounded-full flex items-center justify-center text-xs hover:bg-purple-600 hover:text-white transition-all border" style="background: var(--card-bg); border-color: var(--border-color); color: var(--text-main)">GH</a>
        </div>
      </div>

      <!-- Compact Nav -->
      <ul class="flex flex-wrap justify-center gap-6 text-xs font-bold uppercase tracking-widest" style="color: var(--text-main)">
        <li><a href="#hero" class="hover:text-purple-500 transition-colors">Home</a></li>
        <li><a href="#exp" class="hover:text-purple-500 transition-colors">Experiences</a></li>
        <li><a href="#skills" class="hover:text-purple-500 transition-colors">Skills</a></li>
        <li><a href="#works" class="hover:text-purple-500 transition-colors">Projects</a></li>
        <li><a href="#certs" class="hover:text-purple-500 transition-colors">Certifications</a></li>
        <li><a href="#contact" class="hover:text-purple-500 transition-colors">Contact</a></li>
      </ul>

      <!-- Copyright -->
      <div class="text-xs text-center md:text-right" style="color: var(--text-muted)">
        <div class="mb-1">© 2026 Khoirin Nasriyati.</div>
        <div class="italic opacity-70">Built with Semangat 💜</div>
      </div>
    </div>
  </div>
</footer>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });

  // Cursor Glow Interaction
  const glow = document.getElementById('cursor-glow');
  window.addEventListener('mousemove', (e) => {
    gsap.to(glow, { x: e.clientX, y: e.clientY, duration: 0.8, ease: 'power3.out' });
  });

  // Typewriter Main
  const words = ['Informatics Student', 'Web Developer', 'UI/UX Enthusiast', 'Problem Solver'];
  let wi = 0, ci = 0, del = false;
  const tel = document.getElementById('typewriter');
  function type() {
    const w = words[wi];
    tel.textContent = del ? w.substring(0, ci--) : w.substring(0, ci++);
    if (!del && ci === w.length + 1) { del = true; setTimeout(type, 2000); return; }
    if (del && ci < 0) { del = false; wi = (wi + 1) % words.length; ci = 0; }
    setTimeout(type, del ? 50 : 100);
  }
  type();

  // Typewriter Card
  const cName = '"Ririn"';
  const cRole = '"Frontend Dev"';
  let cni = 0, cri = 0, cDel = false;
  function typeCard() {
    const nameEl = document.getElementById('card-name');
    const roleEl = document.getElementById('card-role');
    if (!nameEl || !roleEl) return;
    
    if (!cDel) {
      if (cni <= cName.length) {
        nameEl.textContent = cName.substring(0, cni++);
        setTimeout(typeCard, 100);
      } else if (cri <= cRole.length) {
        roleEl.textContent = cRole.substring(0, cri++);
        setTimeout(typeCard, 100);
      } else {
        cDel = true;
        setTimeout(typeCard, 3000);
      }
    } else {
      if (cri > 0) {
        roleEl.textContent = cRole.substring(0, --cri);
        setTimeout(typeCard, 50);
      } else if (cni > 0) {
        nameEl.textContent = cName.substring(0, --cni);
        setTimeout(typeCard, 50);
      } else {
        cDel = false;
        setTimeout(typeCard, 500);
      }
    }
  }
  setTimeout(typeCard, 1500);

  // Mode Toggle
  function toggleTheme() {
    document.body.classList.toggle('light-mode');
    localStorage.setItem('theme', document.body.classList.contains('light-mode') ? 'light' : 'dark');
  }
  if (localStorage.getItem('theme') === 'light') document.body.classList.add('light-mode');

  // Parallax Visual
  window.addEventListener('mousemove', (e) => {
    const xr = (e.clientX / window.innerWidth - 0.5) * 2;
    const yr = (e.clientY / window.innerHeight - 0.5) * 2;
    gsap.to('.hero-visual', { x: xr * 30, y: yr * 30, rotateY: xr * 10, rotateX: -yr * 10, duration: 1.2, ease: 'sine.out' });
  });

  // Navbar Scroll effect
  window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    const isLight = document.body.classList.contains('light-mode');
    if (window.scrollY > 50) {
      nav.classList.add('backdrop-blur-xl', 'py-6', 'border-b');
      nav.style.background = isLight ? 'rgba(255, 255, 255, 0.8)' : 'rgba(2, 6, 23, 0.8)';
      nav.classList.remove('py-9');
    } else {
      nav.classList.remove('backdrop-blur-xl', 'py-6', 'border-b');
      nav.style.background = 'transparent';
      nav.classList.add('py-9');
    }
  });

  function copyEmail() {
    const t = document.getElementById('emailText').innerText;
    navigator.clipboard.writeText(t);
    alert('Signal tersalin ke clipboard! 📋');
  }

  function handleSubmit(e) {
    e.preventDefault();
    alert('Signal terkirim! Saya akan merespon secepat kilat. 🚀💜');
  }

  // Background Code Animation Generator
  function createCodeRain() {
    const container = document.getElementById('code-bg-container');
    const codes = [
      'const auth = true;', 'function init()', '<div>Hello</div>', 'array.map(x => x)', 
      'git commit -m', 'npm install', 'laravel.blade', 'php artisan', 'Route::get()',
      'flex justify-center', 'animate-pulse', 'z-index: 999', 'grid-cols-2',
      'gsap.to()', 'new Promise()', 'async/await', 'import React', '<section>', 
      'overflow-hidden', 'transform: rotate'
    ];
    const count = 40;
    for (let i = 0; i < count; i++) {
      const el = document.createElement('div');
      el.className = 'code-snippet';
      el.textContent = codes[Math.floor(Math.random() * codes.length)];
      
      const x = Math.random() * 100;
      const duration = Math.random() * 15 + 10;
      const delay = Math.random() * 20;
      const opacity = Math.random() * 0.15 + 0.05;

      el.style.left = `${x}%`;
      el.style.setProperty('--duration', `${duration}s`);
      el.style.setProperty('--max-opacity', opacity);
      el.style.animationDelay = `-${delay}s`;

      container.appendChild(el);
    }
  }
  createCodeRain();
</script>
</body>
</html>
