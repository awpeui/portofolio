<?php
// Konfigurasi database
$host = "db-server";
$user = "portouser";      // user MariaDB untuk portofolio
$pass = getenv("DB_PASS") ?: ""; // set DB_PASS in environment
$db   = "portofolio";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data rekaman portofolio
$items = $conn->query("SELECT * FROM portofolio_item ORDER BY id ASC");
if (!$items) {
    die("Query gagal: " . $conn->error);
}

// Ambil 5 transmisi terbaru
$transmisi = $conn->query("SELECT * FROM kontak ORDER BY id DESC LIMIT 5");
if (!$transmisi) {
    die("Query gagal: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Evangelion Portfolio - Danadyaksa</title>
  
  <link rel="stylesheet" href="fonts.css">
  <script src="tailwind.js"></script>
  
  <style>

    body {
      font-family: 'JetBrains Mono', monospace;
      /* Kursor Custom bentuk Crosshair Hijau */
      cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%2339ff14" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><line x1="12" y1="2" x2="12" y2="7"></line><line x1="12" y1="17" x2="12" y2="22"></line><line x1="2" y1="12" x2="7" y2="12"></line><line x1="17" y1="12" x2="22" y2="12"></line></svg>') 12 12, crosshair;
    }

    button, a {
      cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%23b026ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="0" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="24"></line><line x1="0" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="24" y2="12"></line></svg>') 12 12, pointer !important;
    }

    .scanlines {
      background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06));
      background-size: 100% 4px, 3px 100%;
      pointer-events: none;
    }
    
    @keyframes slideUp {
      0% { transform: translateY(100%); opacity: 0; }
      100% { transform: translateY(0); opacity: 1; }
    }
    .animate-slide-up { animation: slideUp 2s ease-out forwards; }
    
    @keyframes fadeIn {
      from { opacity: 0; filter: blur(4px); }
      to { opacity: 1; filter: blur(0); }
    }
    .animate-fade-in { animation: fadeIn 0.4s ease-out forwards; }

    @keyframes neonFlicker {
      0%, 18%, 22%, 25%, 53%, 57%, 100% {
        opacity: 1;
        text-shadow: 0 0 5px rgba(57,255,20,0.8), 0 0 15px rgba(57,255,20,0.5);
      }
      20%, 24%, 55% { opacity: 0.4; text-shadow: none; }
    }
    .animate-neon-flicker { animation: neonFlicker 3s infinite alternate; }

    .eva-tab {
      clip-path: polygon(10px 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%, 0 10px);
    }

    /* 3 Mode Responsiveness (@media screen) */
    @media screen and (max-width: 767px) {
      /* Mode Mobile */
      #apt-terminal { font-size: 0.6rem; height: 100px; }
      .responsive-header { font-size: 1.875rem; line-height: 2.25rem; }
    }
    @media screen and (min-width: 768px) and (max-width: 1023px) {
      /* Mode Tablet */
      #apt-terminal { font-size: 0.65rem; height: 120px; }
      .responsive-header { font-size: 2.5rem; line-height: 2.5rem; }
    }
    @media screen and (min-width: 1024px) {
      /* Mode Desktop */
      #apt-terminal { font-size: 0.75rem; height: 140px; }
      .responsive-header { font-size: 3rem; line-height: 1.1; }
    }
  </style>
</head>
<body class="bg-black text-green-500 min-h-screen relative overflow-x-hidden selection:bg-purple-600 selection:text-black">

  <div id="boot-screen" class="fixed inset-0 bg-black flex flex-col items-center justify-center z-[100]">
    <div class="text-center space-y-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mx-auto animate-pulse text-green-500">
        <rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line>
      </svg>
      <h1 class="text-2xl font-bold tracking-widest text-green-500 uppercase">Sistem Magi Online</h1>
      <p class="text-sm animate-pulse text-green-500">Menghubungkan antarmuka syaraf...</p>
    </div>
  </div>

  <div id="main-app" class="hidden min-h-screen p-2 md:p-8 relative">
    <div class="fixed inset-0 pointer-events-none opacity-20 z-0" style="background-image: linear-gradient(#7A28CB 1px, transparent 1px), linear-gradient(90deg, #7A28CB 1px, transparent 1px); background-size: 50px 50px;"></div>
    <div class="fixed inset-0 scanlines z-50"></div>

    <div class="relative z-10 max-w-6xl mx-auto border-2 border-green-600 bg-black/90 backdrop-blur-sm shadow-[0_0_20px_rgba(57,255,20,0.2)] flex flex-col min-h-[85vh]">
      <div class="h-2 w-full bg-[repeating-linear-gradient(45deg,#000,#000_10px,#39ff14_10px,#39ff14_20px)] border-b border-green-600"></div>

      <header class="p-4 md:p-6 border-b-2 border-green-600 flex flex-col md:flex-row justify-between items-start md:items-end gap-6 bg-gradient-to-r from-green-950/30 to-black relative overflow-hidden">
        <div class="relative">
          <div id="bg-number" class="absolute -top-4 -left-4 text-purple-600 font-bold opacity-50 text-[100px] leading-none pointer-events-none select-none z-0 transition-all duration-300">01</div>
          <div class="relative z-10">
            <h1 class="text-3xl md:text-4xl font-black text-green-500 tracking-tighter uppercase animate-neon-flicker">PROYEK // <span id="header-title">PROFIL</span></h1>
            <div class="text-xs text-purple-400 font-bold tracking-widest mt-1 flex items-center gap-2">
              <span class="w-2 h-2 bg-purple-500 inline-block animate-pulse"></span> SISTEM UTAMA ONLINE
            </div>
          </div>
        </div>
        <nav class="flex gap-3 w-full md:w-auto relative z-10">
          <button id="btn-01" onclick="switchTab('01')" class="eva-tab flex-1 md:flex-none px-6 py-2 border border-green-600 font-bold transition-all duration-300 tracking-widest text-sm bg-green-600 text-black shadow-[0_0_15px_rgba(57,255,20,0.6)]">[01] PROFIL</button>
          <button id="btn-02" onclick="switchTab('02')" class="eva-tab flex-1 md:flex-none px-6 py-2 border border-purple-600 font-bold transition-all duration-300 tracking-widest text-sm bg-black text-purple-500 hover:bg-purple-900/50">[02] DATA</button>
          <button id="btn-03" onclick="switchTab('03')" class="eva-tab flex-1 md:flex-none px-6 py-2 border border-green-600 font-bold transition-all duration-300 tracking-widest text-sm bg-black text-green-500 hover:bg-green-900/50">[03] KOMUNIKASI</button>
        </nav>
      </header>

      <main class="flex-grow p-4 md:p-8 relative">
        <div id="sec-label" class="absolute top-2 right-4 text-[10px] text-green-700 font-bold tracking-widest">SEC: 01</div>
        
        <!-- ================= HALAMAN 1: PROFIL ================= -->
        <div id="page-01" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-in block">
          
          <div class="md:col-span-1 lg:col-span-2 space-y-6">
            <div class="relative border-l-8 border-green-500 pl-6 py-2">
              <div class="absolute top-0 right-0 flex flex-col items-end gap-1">
                <div class="bg-green-500 text-black text-[10px] px-2 py-1 font-bold tracking-widest uppercase">Pilot_Designation_Class</div>
                <div class="bg-black border border-green-500 text-green-500 text-[10px] px-2 py-0.5 font-bold tracking-widest uppercase">X TKJ 1</div>
              </div>
              <h2 class="responsive-header font-black text-white uppercase tracking-widest drop-shadow-[0_0_10px_rgba(57,255,20,0.5)] mt-10 md:mt-0">
                Danadyaksa<br />Kayana<br />Syahputra
              </h2>
              <div class="mt-3 flex items-center gap-4">
                <span class="text-purple-500 font-bold tracking-[0.3em] text-sm italic">UNIT_01 PILOT</span>
                <span class="h-[2px] bg-purple-500/50 flex-grow"></span>
              </div>
            </div>

            <!-- Data Akademik -->
            <div class="relative border border-purple-600 bg-purple-900/10 p-1">
              <div class="absolute -top-1 -left-1 w-2 h-2 bg-green-500"></div>
              <div class="absolute -bottom-1 -right-1 w-2 h-2 bg-green-500"></div>
              
              <div class="border border-purple-600/50 p-4">
                <h3 class="text-xl text-purple-400 mb-4 border-b-2 border-purple-600/30 pb-2 flex items-center gap-2 font-bold uppercase tracking-wider">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-500"><polyline points="4 17 10 11 4 5"></polyline><line x1="12" y1="19" x2="20" y2="19"></line></svg>
                  Data Akademik
                </h3>
                
                <div class="space-y-3 font-mono text-sm md:text-base">
                  <div class="flex justify-between items-end border-b border-white/10 pb-1">
                    <span class="text-green-600 uppercase">Institusi Pendidikan</span>
                    <span class="text-white font-bold tracking-widest text-right">SMK TELKOM MALANG</span>
                  </div>
                  <div class="flex justify-between items-end border-b border-white/10 pb-1">
                    <span class="text-green-600 uppercase">Status Operasional</span>
                    <span class="text-green-400 animate-pulse">AKTIF // ENROLLED</span>
                  </div>
                  <div class="flex justify-between items-end border-b border-white/10 pb-1">
                    <span class="text-green-600 uppercase">Klasifikasi</span>
                    <span class="text-gray-400">RAHASIA TINGKAT A</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Hobi Section -->
            <div class="relative border border-green-600 bg-green-950/10 p-4">
              <h3 class="text-xs text-green-500 mb-4 uppercase tracking-[0.3em] font-bold border-b border-green-900 pb-2">Pilot Interests Analysis</h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="border border-green-900 p-2 bg-black/40">
                  <div class="text-[10px] text-purple-500 mb-1">DATA_01</div>
                  <div class="text-sm font-bold text-white uppercase">Dokumentasi Sekolah</div>
                </div>
                <div class="border border-green-900 p-2 bg-black/40">
                  <div class="text-[10px] text-purple-500 mb-1">DATA_02</div>
                  <div class="text-sm font-bold text-white uppercase">Train Spotting</div>
                </div>
                <div class="border border-green-900 p-2 bg-black/40">
                  <div class="text-[10px] text-purple-500 mb-1">DATA_03</div>
                  <div class="text-sm font-bold text-white uppercase">Renang</div>
                </div>
              </div>
            </div>

            <!-- Kontak Section -->
            <div class="relative border border-purple-600 bg-purple-950/10 p-4">
              <h3 class="text-xs text-purple-500 mb-4 uppercase tracking-[0.3em] font-bold border-b border-purple-900 pb-2">Communication Channels</h3>
              <div class="flex flex-col md:flex-row flex-wrap gap-6">
                <a href="https://instagram.com/adygere" target="_blank" class="flex items-center gap-3 hover:text-white transition-colors">
                  <div class="w-8 h-8 border border-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                  </div>
                  <span class="text-sm font-bold">@adygere</span>
                </a>
                <a href="https://wa.me/6281230438917" target="_blank" class="flex items-center gap-3 hover:text-white transition-colors">
                  <div class="w-8 h-8 border border-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 1 1-7.6-10.6 8.38 8.38 0 0 1 3.8.9L21 3z"></path></svg>
                  </div>
                  <span class="text-sm font-bold">+62 812-3043-8917</span>
                </a>
                <a href="mailto:danadyaksakayana123@gmail.com" class="flex items-center gap-3 hover:text-white transition-colors">
                  <div class="w-8 h-8 border border-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                  </div>
                  <span class="text-[12px] sm:text-sm font-bold break-all">danadyaksakayana123@gmail.com</span>
                </a>
              </div>
            </div>
          </div>

          <!-- Mengubah space-y-6 menjadi flex flex-col gap-6 h-full agar kolom kanan menyesuaikan tinggi kolom kiri -->
          <div class="flex flex-col gap-6 h-full">
            <div class="aspect-square border-2 border-purple-600 relative overflow-hidden group bg-black p-2 shrink-0">
              <div class="absolute top-1/2 left-0 w-full h-[1px] bg-purple-600/30 z-20 pointer-events-none"></div>
              <div class="absolute left-1/2 top-0 w-[1px] h-full bg-purple-600/30 z-20 pointer-events-none"></div>
              <div class="absolute inset-0 border-4 border-transparent group-hover:border-green-500/30 transition-colors duration-500 z-20 pointer-events-none"></div>
              <div class="w-full h-full bg-purple-950/20 border border-purple-800/50 relative overflow-hidden">
                
                <!-- Loading Overlay (Delay System) -->
                <div id="img-loading-overlay" class="absolute inset-0 bg-black/90 z-30 flex flex-col justify-center items-center font-mono text-green-500 text-xs sm:text-sm p-4 backdrop-blur-[2px]">
                  <div class="border border-green-500/50 p-4 w-full h-full flex flex-col justify-center text-left">
                    <p class="animate-pulse mb-2 text-purple-400 font-bold">ANALYZING DATA...</p>
                    <p>COMPLEXITY: HIGH</p>
                  </div>
                </div>

                <!-- Ganti ady.jpg menjadi IMG_20260414_112447.jpg -->
                <img id="profile-img" src="ady.jpg" alt="Pilot Data" class="w-full h-full object-cover opacity-0 mix-blend-luminosity group-hover:mix-blend-normal transition-all duration-1000 z-10" onerror="this.style.display='none'">
                
                <!-- Hover Scan Mode HUD -->
                <div class="absolute inset-0 bg-black/80 z-20 flex flex-col justify-center items-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 font-mono text-green-500 text-xs sm:text-sm p-4 backdrop-blur-[2px] pointer-events-none">
                  <div class="border border-green-500/50 p-4 w-full h-full flex flex-col justify-center text-left">
                    <p class="animate-pulse mb-2 text-purple-400 font-bold">SCANNING...</p>
                    <p>FACE MATCH: 87%</p>
                    <p>THREAT LEVEL: LOW</p>
                  </div>
                </div>

                <div class="absolute top-2 left-2 text-[8px] text-green-500 z-30 bg-black/50 px-1 rounded uppercase">Target: 01</div>
                <div class="absolute bottom-2 right-2 text-[8px] text-green-500 z-30 bg-black/50 px-1 rounded uppercase">Lock_On</div>
              </div>
            </div>

            <div class="border border-green-800 bg-black p-4 shrink-0">
              <h3 class="text-xs text-green-500 mb-3 uppercase tracking-widest flex items-center justify-between font-bold"><span>Sistem Vital</span><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="animate-pulse"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg></h3>
              <div class="space-y-4 text-[10px]">
                <div>
                  <div class="flex justify-between text-gray-500 mb-1"><span>Kemampuan TKJ</span><span class="text-green-400">80%</span></div>
                  <div class="w-full h-1.5 bg-gray-900 border border-green-900 overflow-hidden"><div class="h-full bg-green-500 w-[80%]"></div></div>
                </div>
                <div>
                  <div class="flex justify-between text-gray-500 mb-1"><span>Stabilitas Mental</span><span class="text-purple-400">STABIL</span></div>
                  <div class="w-full h-1.5 bg-gray-900 border border-purple-900 overflow-hidden"><div class="h-full bg-purple-500 w-[92%]"></div></div>
                </div>
              </div>
            </div>

            <!-- Terminal AI USAGE (Tata Letak Sejajar Bawah & Chart Interaktif) -->
            <div class="border border-green-800 bg-black p-4 relative overflow-hidden mt-auto">
              <div class="absolute top-0 right-0 bg-green-900 text-black text-[8px] px-2 font-bold z-10 py-0.5">AI_MONITOR</div>
              <h3 class="text-xs text-purple-500 mb-4 uppercase tracking-widest font-bold border-b border-purple-900 pb-1">AI USAGE</h3>
              
              <div class="flex items-center justify-between gap-4 mt-2">
                <!-- Diagram Lingkaran (Donut Chart) SVG -->
                <div class="w-24 h-24 sm:w-28 sm:h-28 relative flex-shrink-0">
                  <svg viewBox="0 0 42 42" class="w-full h-full -rotate-90 overflow-visible drop-shadow-[0_0_8px_rgba(57,255,20,0.3)]">
                    <!-- ChatGPT 76% -->
                    <circle id="chart-chatgpt" cx="21" cy="21" r="15.9155" fill="transparent" stroke="#4ade80" stroke-width="5" stroke-dasharray="76 100" stroke-dashoffset="0" class="transition-all duration-300 cursor-crosshair" style="pointer-events: stroke;" onmouseenter="highlightAI('chatgpt', true)" onmouseleave="highlightAI('chatgpt', false)"></circle>
                    <!-- Gemini 23% -->
                    <circle id="chart-gemini" cx="21" cy="21" r="15.9155" fill="transparent" stroke="#b026ff" stroke-width="5" stroke-dasharray="23 100" stroke-dashoffset="-76" class="transition-all duration-300 cursor-crosshair" style="pointer-events: stroke;" onmouseenter="highlightAI('gemini', true)" onmouseleave="highlightAI('gemini', false)"></circle>
                    <!-- Claude 1% -->
                    <circle id="chart-claude" cx="21" cy="21" r="15.9155" fill="transparent" stroke="#eab308" stroke-width="5" stroke-dasharray="1 100" stroke-dashoffset="-99" class="transition-all duration-300 cursor-crosshair" style="pointer-events: stroke;" onmouseenter="highlightAI('claude', true)" onmouseleave="highlightAI('claude', false)"></circle>
                  </svg>
                  
                  <!-- Titik Sensor Tengah -->
                  <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-ping"></div>
                  </div>
                </div>

                <!-- Legend Data -->
                <div class="font-mono text-[10px] sm:text-xs space-y-2 w-full max-w-[140px]">
                  <div id="legend-chatgpt" class="flex justify-between items-center transition-all duration-300 cursor-crosshair p-1 -ml-1 rounded" onmouseenter="highlightAI('chatgpt', true)" onmouseleave="highlightAI('chatgpt', false)">
                    <span id="legend-text-chatgpt" class="flex items-center gap-2 text-gray-400 transition-colors duration-300">
                      <span class="w-2.5 h-2.5 bg-[#4ade80]"></span> ChatGPT:
                    </span>
                    <span class="text-[#4ade80] font-bold">76%</span>
                  </div>
                  <div id="legend-gemini" class="flex justify-between items-center transition-all duration-300 cursor-crosshair p-1 -ml-1 rounded" onmouseenter="highlightAI('gemini', true)" onmouseleave="highlightAI('gemini', false)">
                    <span id="legend-text-gemini" class="flex items-center gap-2 text-gray-400 transition-colors duration-300">
                      <span class="w-2.5 h-2.5 bg-[#b026ff] animate-pulse"></span> Gemini:
                    </span>
                    <span class="text-[#b026ff] font-bold animate-pulse">23%</span>
                  </div>
                  <div id="legend-claude" class="flex justify-between items-center transition-all duration-300 cursor-crosshair p-1 -ml-1 rounded" onmouseenter="highlightAI('claude', true)" onmouseleave="highlightAI('claude', false)">
                    <span id="legend-text-claude" class="flex items-center gap-2 text-gray-400 transition-colors duration-300">
                      <span class="w-2.5 h-2.5 bg-[#eab308]"></span> Claude:
                    </span>
                    <span class="text-[#eab308] font-bold">&gt;1%</span>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- ================= HALAMAN 2: PORTFOLIO ================= -->
        <div id="page-02" class="hidden flex-col gap-6 animate-fade-in relative">
          
          <div class="relative border-l-8 border-purple-600 pl-6 py-2">
            <h2 class="text-3xl font-black text-white uppercase tracking-widest drop-shadow-[0_0_10px_rgba(176,38,255,0.5)]">
              Rekaman Operasi
            </h2>
            <p class="text-purple-400 font-bold tracking-[0.2em] text-sm mt-1">LOG AKTIVITAS & PENCAPAIAN</p>
            <div class="mt-3">
              <a href="add.php" class="eva-tab inline-block px-4 py-1.5 border border-purple-600 bg-black text-purple-500 hover:bg-purple-900/50 hover:text-purple-400 font-bold tracking-widest text-xs transition-all duration-300">[+] TAMBAH REKAMAN BARU</a>
            </div>
          </div>

        <?php $no = 0; while ($row = $items->fetch_assoc()) { $no++;
            $standby = ($row['status'] === 'STANDBY');
            $objNo = str_pad($no, 2, '0', STR_PAD_LEFT);
        ?>
          <!-- Item Portfolio (dari database) -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg-purple-950/20 border border-purple-800/50 p-4 md:p-6 relative">
            <div class="absolute -top-1 -left-1 w-2 h-2 bg-green-500"></div>
            <div class="absolute -bottom-1 -right-1 w-2 h-2 bg-green-500"></div>
            <div class="absolute -top-1 -right-1 w-2 h-2 bg-purple-500"></div>
            <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-purple-500"></div>

            <div class="md:col-span-1 lg:col-span-2 space-y-4">
              <div class="flex flex-col md:flex-row md:items-center justify-between border-b border-purple-600/30 pb-3 gap-2">
                <h3 class="text-2xl font-bold text-green-400 uppercase drop-shadow-[0_0_5px_rgba(57,255,20,0.5)]">
                  <?= htmlspecialchars($row['judul']) ?>
                </h3>
                <span class="text-[10px] md:text-xs bg-purple-600 text-black px-2 py-1 font-bold uppercase tracking-widest w-fit">
                  <?= htmlspecialchars($row['kategori']) ?>
                </span>
              </div>

              <div class="font-mono text-sm md:text-base space-y-2 text-gray-300">
                <p class="flex justify-between border-b border-white/5 pb-1">
                  <span class="text-purple-400">Bidang Operasi:</span>
                  <span class="font-bold text-white text-right"><?= htmlspecialchars($row['bidang']) ?></span>
                </p>
                <p class="flex justify-between border-b border-white/5 pb-1">
                  <span class="text-purple-400">Penyelenggara:</span>
                  <span class="font-bold text-white text-right"><?= htmlspecialchars($row['penyelenggara']) ?></span>
                </p>
                <p class="flex justify-between border-b border-white/5 pb-1">
                  <span class="text-purple-400">Tanggal Log:</span>
                  <span class="font-bold text-white text-right"><?= htmlspecialchars($row['tanggal_log']) ?></span>
                </p>
                <p class="flex justify-between border-b border-white/5 pb-1">
                  <span class="text-purple-400">Status Misi:</span>
                  <span class="font-bold <?= $standby ? 'text-yellow-500' : 'text-green-500' ?>"><?= $standby ? 'MENUNGGU // STANDBY' : 'SELESAI // SUCCESS' ?></span>
                </p>

                <div class="bg-black/50 p-3 border border-green-900/50 mt-4 text-xs md:text-sm text-gray-400">
                  <p class="text-green-500 mb-1">&gt; Mengunduh log sistem... [OK]</p>
                  <p><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                  <p class="mt-1 <?= $standby ? 'text-yellow-500 animate-pulse' : 'text-purple-400' ?>">&gt; <?= $standby ? 'Menunggu instruksi deployment lebih lanjut.' : 'Evaluasi taktis memberikan hasil positif.' ?></p>
                </div>
              </div>
            </div>

            <!-- Tempat Foto -->
            <div class="flex flex-col h-full">
              <div class="aspect-video md:aspect-square border border-green-600/50 relative overflow-hidden group bg-black p-1 flex items-center justify-center flex-grow">
                <div class="absolute inset-0 pointer-events-none opacity-20" style="background-image: linear-gradient(#39ff14 1px, transparent 1px), linear-gradient(90deg, #39ff14 1px, transparent 1px); background-size: 20px 20px;"></div>

                <div class="absolute top-1/2 left-0 w-full h-[1px] bg-green-600/30 z-20 pointer-events-none"></div>
                <div class="absolute left-1/2 top-0 w-[1px] h-full bg-green-600/30 z-20 pointer-events-none"></div>
                <div class="absolute inset-0 border-2 border-transparent group-hover:border-purple-500/50 transition-colors duration-500 z-20 pointer-events-none"></div>

                <div class="z-10 w-full h-full bg-green-950/20 flex flex-col items-center justify-center relative overflow-hidden">
                  <?php if (!empty($row['foto'])) { ?>
                  <img src="<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>" class="w-full h-full object-cover opacity-80 mix-blend-luminosity group-hover:mix-blend-normal group-hover:opacity-100 transition-all duration-500 z-10 relative" onerror="this.style.display='none'">
                  <?php } else { ?>
                  <div class="text-green-700 font-mono text-xs uppercase tracking-widest animate-pulse">NO_IMAGE</div>
                  <?php } ?>
                </div>
              </div>
              <div class="flex justify-between items-center mt-2 text-[10px] text-purple-400 font-bold tracking-widest uppercase px-1">
                <span class="border border-purple-600/50 bg-black px-2 py-0.5">OBJ_<?= $objNo ?></span>
                <span class="flex items-center gap-2">
                  <a href="hapus.php?t=item&id=<?= $row['id'] ?>" onclick="return confirm('Hapus rekaman OBJ_<?= $objNo ?>?')" class="border border-red-900/60 text-red-500/70 hover:text-red-400 bg-black px-2 py-0.5 transition-colors">HAPUS</a>
                  <span class="border border-purple-600/50 bg-black px-2 py-0.5 <?= $standby ? 'text-yellow-500' : 'text-green-500' ?> animate-pulse"><?= $standby ? 'AWAITING...' : 'SCANNING...' ?></span>
                </span>
              </div>
            </div>
          </div>
        <?php } ?>

        </div>

        <!-- ================= HALAMAN 3: KOMUNIKASI ================= -->
        <div id="page-03" class="hidden flex-col gap-6 animate-fade-in relative">

          <div class="relative border-l-8 border-purple-600 pl-6 py-2">
            <h2 class="text-3xl font-black text-white uppercase tracking-widest drop-shadow-[0_0_10px_rgba(176,38,255,0.5)]">
              Saluran Komunikasi
            </h2>
            <p class="text-purple-400 font-bold tracking-[0.2em] text-sm mt-1">TRANSMISI MASUK & GUESTBOOK</p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Form Kirim Transmisi -->
            <div class="relative border border-green-600/50 bg-black/60 p-4 md:p-6">
              <div class="absolute -top-1 -left-1 w-2 h-2 bg-green-500"></div>
              <div class="absolute -bottom-1 -right-1 w-2 h-2 bg-green-500"></div>
              <h3 class="text-xs text-green-500 mb-4 uppercase tracking-[0.3em] font-bold border-b border-green-900 pb-2">Kirim Transmisi</h3>
              <form method="post" action="kontak.php" class="space-y-4 font-mono">
                <div>
                  <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Identitas Pilot</label>
                  <input type="text" name="nama" required placeholder="Nama kamu" class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 placeholder-green-800 px-3 py-2 text-sm focus:outline-none focus:border-green-500 transition-colors">
                </div>
                <div>
                  <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Frekuensi (Email)</label>
                  <input type="email" name="email" required placeholder="email@contoh.com" class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 placeholder-green-800 px-3 py-2 text-sm focus:outline-none focus:border-green-500 transition-colors">
                </div>
                <div>
                  <label class="block text-[10px] text-purple-400 uppercase tracking-widest mb-1">Isi Transmisi</label>
                  <textarea name="pesan" rows="4" required placeholder="Pesan untuk NERV HQ..." class="w-full bg-purple-950/30 border border-purple-600/50 text-green-400 placeholder-green-800 px-3 py-2 text-sm focus:outline-none focus:border-green-500 transition-colors resize-none"></textarea>
                </div>
                <button type="submit" class="eva-tab w-full bg-green-600 hover:bg-green-500 text-black py-2 font-bold uppercase tracking-[0.2em] text-sm transition-colors shadow-[0_0_15px_rgba(57,255,20,0.4)]">[ KIRIM TRANSMISI ]</button>
              </form>
            </div>

            <!-- Transmisi Terbaru -->
            <div class="relative border border-purple-600/50 bg-black/60 p-4 md:p-6">
              <div class="absolute -top-1 -right-1 w-2 h-2 bg-purple-500"></div>
              <div class="absolute -bottom-1 -left-1 w-2 h-2 bg-purple-500"></div>
              <h3 class="text-xs text-purple-500 mb-4 uppercase tracking-[0.3em] font-bold border-b border-purple-900 pb-2 flex items-center justify-between">
                <span>Transmisi Terbaru</span>
                <span class="text-green-600 text-[10px] animate-pulse">LIVE</span>
              </h3>
              <div class="space-y-3 max-h-[420px] overflow-y-auto font-mono">
                <?php if ($transmisi->num_rows === 0) { ?>
                  <div class="text-green-800 text-xs uppercase tracking-widest py-8 text-center border border-dashed border-green-900/50">
                    NO SIGNAL // Belum ada transmisi masuk
                  </div>
                <?php } while ($t = $transmisi->fetch_assoc()) { ?>
                  <div class="border border-green-900/50 bg-black/50 p-3 text-sm relative group">
                    <div class="flex justify-between items-center mb-1 text-[10px] uppercase tracking-widest">
                      <span class="text-green-500 font-bold"><?= htmlspecialchars($t['nama']) ?></span>
                      <span class="flex items-center gap-2">
                        <span class="text-gray-600"><?= date('d M Y H:i', strtotime($t['created_at'])) ?></span>
                        <a href="hapus.php?t=kontak&id=<?= $t['id'] ?>" onclick="return confirm('Hapus transmisi ini?')" class="text-red-500/50 hover:text-red-400 transition-colors">[X]</a>
                      </span>
                    </div>
                    <div class="text-gray-300 text-xs md:text-sm break-words"><?= nl2br(htmlspecialchars($t['pesan'])) ?></div>
                    <div class="text-purple-500/60 text-[10px] mt-1 uppercase tracking-widest">FREQ: <?= htmlspecialchars($t['email']) ?></div>
                  </div>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
            </main>

      <footer class="border-t-2 border-green-600 bg-black p-2 flex justify-between items-center text-[10px] text-green-700 font-bold uppercase tracking-widest relative z-10">
        <div>Hak Akses: Terbatas // Pilot: Adyaksa</div>
        <div class="flex items-center gap-4"><span>NERV_HQ_DB</span><span class="text-purple-600">VER 2.5.0</span></div>
      </footer>
    </div>
  </div>

  <script>
    window.onload = function() {
      setTimeout(function() {
        document.getElementById('boot-screen').classList.add('hidden');
        document.getElementById('main-app').classList.remove('hidden');
        
        // Simulasi Delay untuk Analisis Gambar
        setTimeout(function() {
          const overlay = document.getElementById('img-loading-overlay');
          const profileImg = document.getElementById('profile-img');
          if(overlay) overlay.classList.add('hidden');
          if(profileImg) {
            profileImg.classList.remove('opacity-0');
            profileImg.classList.add('opacity-80');
          }
        }, 2000); // Teks analisis hilang dan gambar muncul dalam 2 detik

      }, 1500);
    };

    const TABS = {
      '01': { page: 'page-01', btn: 'btn-01', title: 'PROFIL',     num: '01',
              active: 'bg-green-600 text-black border-green-600 shadow-[0_0_15px_rgba(57,255,20,0.6)]',
              inactive: 'bg-black text-green-500 border-green-600 hover:bg-green-900/50' },
      '02': { page: 'page-02', btn: 'btn-02', title: 'DATA',       num: '02',
              active: 'bg-purple-600 text-black border-purple-600 shadow-[0_0_15px_rgba(176,38,255,0.6)]',
              inactive: 'bg-black text-purple-500 border-purple-600 hover:bg-purple-900/50' },
      '03': { page: 'page-03', btn: 'btn-03', title: 'KOMUNIKASI', num: '03',
              active: 'bg-green-600 text-black border-green-600 shadow-[0_0_15px_rgba(57,255,20,0.6)]',
              inactive: 'bg-black text-green-500 border-green-600 hover:bg-green-900/50' }
    };

    function switchTab(tabId) {
      Object.keys(TABS).forEach(function(id) {
        var t = TABS[id];
        var page = document.getElementById(t.page);
        var btn = document.getElementById(t.btn);
        var isOn = (id === tabId);
        if (page) page.classList.toggle('hidden', !isOn);
        if (page && id !== '01') page.classList.toggle('flex', isOn);
        if (btn) btn.className = "eva-tab flex-1 md:flex-none px-6 py-2 border font-bold transition-all duration-300 tracking-widest text-sm " + (isOn ? t.active : t.inactive);
      });
      document.getElementById('header-title').innerText = TABS[tabId].title;
      document.getElementById('bg-number').innerText = TABS[tabId].num;
      document.getElementById('sec-label').innerText = "SEC: " + tabId;
    }

    // Fungsi Interaktif Untuk AI Usage HUD (Two-way highlight)
    function highlightAI(ai, isHovering) {
      const circle = document.getElementById('chart-' + ai);
      const legend = document.getElementById('legend-' + ai);
      const text = document.getElementById('legend-text-' + ai);

      if (isHovering) {
        if(circle) circle.setAttribute('stroke-width', '8');
        if(legend) legend.classList.add('bg-white/10', 'scale-105', 'translate-x-1');
        if(text) { text.classList.remove('text-gray-400'); text.classList.add('text-white'); }
      } else {
        if(circle) circle.setAttribute('stroke-width', '5');
        if(legend) legend.classList.remove('bg-white/10', 'scale-105', 'translate-x-1');
        if(text) { text.classList.add('text-gray-400'); text.classList.remove('text-white'); }
      }
    }
  </script>
</body>
</html>