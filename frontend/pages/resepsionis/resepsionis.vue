<template>
  <div class="flex min-h-screen bg-gray-50 font-sans">

    <!-- ══════════════════════════════════════════
         SIDEBAR — Resepsionis Theme (Teal/Emerald)
    ══════════════════════════════════════════ -->
    <aside
      class="fixed top-0 left-0 h-full w-64 flex flex-col z-50 shadow-2xl"
      style="background: linear-gradient(170deg, #064e3b 0%, #022c22 60%, #011a15 100%)"
    >
      <!-- Brand -->
      <div class="px-6 py-6 border-b border-emerald-900/40">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl"
               style="background: linear-gradient(135deg,#c9a84c,#f0d080)">🏨</div>
          <div>
            <p class="text-white font-bold text-base leading-tight tracking-wide"
               style="font-family:'Playfair Display',serif">Grand Hotel</p>
            <p class="text-xs tracking-widest uppercase" style="color:#c9a84c">Hotel & Resort</p>
          </div>
        </div>
      </div>

      <!-- Resepsionis Info -->
      <div class="px-5 py-4 border-b border-white/5 flex items-center gap-3">
        <div class="w-9 h-9 rounded-full overflow-hidden relative border-2 border-emerald-400/40 flex-shrink-0"
             style="background:linear-gradient(135deg,#059669,#34d399)">
          <img v-if="currentUser.foto" :src="currentUser.foto" class="absolute inset-0 w-full h-full object-cover object-center" />
          <span v-else class="flex items-center justify-center w-full h-full text-sm font-bold text-white">{{ currentUser.initial }}</span>
        </div>
        <div>
          <p class="text-white text-sm font-semibold leading-tight">{{ currentUser.name }}</p>
          <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-emerald-500/30 text-emerald-200">
            {{ currentUser.role }}
          </span>
        </div>
      </div>

      <!-- Navigation — Resepsionis limited menu -->
      <nav class="flex-1 px-3 py-4 overflow-y-auto">
        <p class="px-3 mb-2 text-[10px] font-bold tracking-widest uppercase text-white/25">Menu Resepsionis</p>
        <button
          v-for="item in resepsionisNavItems"
          :key="item.key"
          @click="activePage = item.key"
          class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium mb-1 transition-all duration-200 text-left"
          :class="activePage === item.key
            ? 'text-white shadow-lg'
            : 'text-white/50 hover:text-white hover:bg-white/5'"
          :style="activePage === item.key
            ? 'background:linear-gradient(90deg,rgba(5,150,105,0.7),rgba(4,120,87,0.35));box-shadow:0 4px 15px rgba(5,150,105,0.25)'
            : ''"
        >
          <span class="text-base">{{ item.icon }}</span>
          <span>{{ item.label }}</span>
          <span v-if="item.key === 'laporan' && laporanDataFiltered.length > 0"
                class="ml-auto text-[10px] font-bold px-1.5 py-0.5 rounded-full"
                style="background:rgba(201,168,76,0.3);color:#c9a84c">
            {{ laporanDataFiltered.length }}
          </span>
          <span v-else-if="activePage === item.key" class="ml-auto w-1.5 h-1.5 rounded-full" style="background:#c9a84c"></span>
        </button>

        <!-- Locked admin-only badge -->
        <div class="mt-5 mx-3 px-3 py-3 rounded-xl border border-emerald-900/40" style="background:rgba(5,150,105,0.08)">
          <div class="flex items-center gap-2 mb-1">
            <span class="text-xs">🔒</span>
            <p class="text-[10px] font-bold text-emerald-300 uppercase tracking-widest">Akses Terbatas</p>
          </div>
          <p class="text-[10px] text-white/30 leading-relaxed">Beberapa fitur hanya tersedia untuk Administrator.</p>
        </div>
      </nav>

    </aside>

    <!-- ══════════════════════════════════════════
         MAIN AREA
    ══════════════════════════════════════════ -->
    <div class="ml-64 flex-1 flex flex-col min-h-screen">

      <!-- TOPBAR -->
      <header class="sticky top-0 z-40 bg-white border-b border-emerald-100 px-8 h-16 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
          <div class="w-1.5 h-5 rounded-full bg-emerald-600"></div>
          <h1 class="text-lg font-bold text-emerald-900" style="font-family:'Playfair Display',serif">
            {{ pageTitle }}
          </h1>
        </div>
        <div class="flex items-center gap-3">
          <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2 w-56 focus-within:ring-2 focus-within:ring-emerald-300 transition-all">
            <span class="text-emerald-300 text-sm">🔍</span>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Cari..."
              class="bg-transparent outline-none text-sm text-gray-700 w-full placeholder-gray-300"
            />
          </div>
          <div class="relative pl-3 border-l border-emerald-100" ref="resepsionisDropdownRef">
            <button
              @click="showResepsionisDropdown = !showResepsionisDropdown"
              class="flex items-center gap-2 px-3 py-1.5 rounded-xl transition-all duration-200 hover:shadow-md"
              style="background:#fff;border:1px solid #a7f3d0"
            >
              <div class="w-8 h-8 rounded-full overflow-hidden relative shrink-0"
                   style="background:linear-gradient(135deg,#059669,#34d399)">
                <img v-if="currentUser.foto" :src="currentUser.foto" class="absolute inset-0 w-full h-full object-cover object-center" />
                <span v-else class="flex items-center justify-center w-full h-full text-xs font-bold text-white">{{ currentUser.initial }}</span>
              </div>
              <svg class="w-3.5 h-3.5 transition-transform duration-200" :style="showResepsionisDropdown ? 'transform:rotate(180deg)' : ''" style="color:#059669" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <transition name="dropdown-fade">
              <div v-if="showResepsionisDropdown"
                   class="absolute right-0 mt-2 w-52 rounded-2xl shadow-xl overflow-hidden z-50"
                   style="background:#fff;border:1px solid #a7f3d0">
                <div class="px-4 py-3 border-b" style="border-color:#d1fae5;background:#f0fdf4">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden relative shrink-0"
                         style="background:linear-gradient(135deg,#059669,#34d399)">
                      <img v-if="currentUser.foto" :src="currentUser.foto" class="absolute inset-0 w-full h-full object-cover object-center" />
                      <span v-else class="flex items-center justify-center w-full h-full text-sm font-bold text-white">{{ currentUser.initial }}</span>
                    </div>
                    <div class="min-w-0">
                      <p class="text-sm font-bold truncate" style="color:#022c22">{{ currentUser.name }}</p>
                      <p class="text-[10px] truncate" style="color:#059669">{{ currentUser.email ?? currentUser.role }}</p>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <button
                    @click="showResepsionisDropdown = false; activePage = 'profil'"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-emerald-50"
                    style="color:#022c22"
                  >
                    <span class="text-base">👤</span>
                    Profil Saya
                  </button>
                  <div class="my-1 border-t" style="border-color:#d1fae5"></div>
                  <button
                    @click="handleLogout"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-emerald-50"
                    style="color:#059669"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                    </svg>
                    Logout
                  </button>
                </div>
              </div>
            </transition>
          </div>
        </div>
      </header>

      <!-- PAGE CONTENT -->
      <main class="flex-1 p-8">

        <!-- ══════════════ DASHBOARD ══════════════ -->
        <div v-if="activePage === 'dashboard'">

          <!-- Header Salam -->
          <div class="mb-6 flex items-center justify-between">
            <div>
              <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-1">
                {{ new Date().toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'}) }}
              </p>
              <h2 class="text-2xl font-bold text-emerald-900" style="font-family:'Playfair Display',serif">
                Halo, {{ currentUser.name }} 👋
              </h2>
            </div>
            <div class="flex items-center gap-2 px-4 py-2 rounded-xl border border-emerald-100 bg-white shadow-sm">
              <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
              <span id="jam-sekarang" class="text-sm font-bold text-emerald-800 tabular-nums">--:--</span>
            </div>
          </div>

          <!-- 4 Stat Cards -->
          <div class="grid grid-cols-4 gap-4 mb-4">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
              <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Total Kamar</p>
              <p class="text-4xl font-bold text-gray-800">{{ rooms.length }}</p>
              <div class="mt-3 h-0.5 w-full rounded-full bg-gray-100"></div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
              <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Tersedia</p>
              <p class="text-4xl font-bold" style="color:#059669">{{ rooms.filter(r=>r.status==='tersedia').length }}</p>
              <div class="mt-3 h-0.5 w-full rounded-full bg-gray-100">
                <div class="h-0.5 rounded-full transition-all duration-700" style="background:#059669"
                     :style="`width:${rooms.length ? Math.round(rooms.filter(r=>r.status==='tersedia').length/rooms.length*100) : 0}%`"></div>
              </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
              <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Terisi</p>
              <p class="text-4xl font-bold text-gray-800">{{ rooms.filter(r=>r.status==='terisi').length }}</p>
              <div class="mt-3 h-0.5 w-full rounded-full bg-gray-100">
                <div class="h-0.5 rounded-full transition-all duration-700" style="background:#f43f5e"
                     :style="`width:${rooms.length ? Math.round(rooms.filter(r=>r.status==='terisi').length/rooms.length*100) : 0}%`"></div>
              </div>
            </div>

            <!-- Kamar Kotor / Sedang Dibersihkan -->
            <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
              <p class="text-[11px] font-bold text-amber-400 uppercase tracking-widest mb-3">🧹 Sedang Dibersihkan</p>
              <p class="text-4xl font-bold" style="color:#d97706">{{ rooms.filter(r=>r.status==='kotor').length }}</p>
              <div class="mt-2">
                <p v-if="rooms.filter(r=>r.status==='kotor').length > 0"
                   class="text-[10px] text-amber-400 leading-relaxed">
                  Tersedia kembali ±1 jam setelah check-out
                </p>
                <p v-else class="text-[10px] text-gray-300">Tidak ada kamar yang sedang dibersihkan</p>
              </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer"
                 @click="activePage='reservations'">
              <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">Check-in Hari Ini</p>
              <p class="text-4xl font-bold text-gray-800">
                {{ reservations.filter(r=>r.checkin===todayDate && r.backendStatus !== 'dibatalkan' && r.backendStatus !== 'check_out').length }}
              </p>
              <div class="mt-3 h-0.5 w-full rounded-full bg-gray-100"></div>
            </div>

          </div>

          <!-- Baris 2: Check-out -->
          <div class="grid grid-cols-2 gap-4 mb-4">

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer"
                 @click="activePage='laporan'">
              <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Check-out Hari Ini</p>
                <p class="text-3xl font-bold" style="color:#7c3aed">{{ checkoutReservations.filter(r=>r.checkout===todayDate).length }}</p>
              </div>
              <span class="text-2xl opacity-30">🚪</span>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 flex items-center justify-between hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer"
                 @click="activePage='laporan'">
              <div>
                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Total Check-out</p>
                <p class="text-3xl font-bold text-gray-800">{{ checkoutReservations.length }}</p>
              </div>
              <span class="text-2xl opacity-30">📊</span>
            </div>

          </div>

          <!-- Panel Kamar Sedang Dibersihkan -->
          <div v-if="rooms.filter(r=>r.status==='kotor').length > 0"
               class="bg-white rounded-2xl border border-amber-100 shadow-sm overflow-hidden mb-4">
            <div class="px-6 py-4 flex items-center justify-between border-b border-amber-50"
                 style="background:linear-gradient(90deg,#fffbeb,#fff)">
              <div class="flex items-center gap-2">
                <span class="text-base">🧹</span>
                <p class="text-sm font-bold text-amber-700">Kamar Sedang Dibersihkan</p>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-600">
                  {{ rooms.filter(r=>r.status==='kotor').length }} kamar
                </span>
              </div>
              <p class="text-[10px] text-amber-400">Tersedia kembali setelah 1 jam pembersihan</p>
            </div>
            <div class="divide-y divide-amber-50/60">
              <div v-for="r in rooms.filter(r=>r.status==='kotor')"
                   :key="r.id"
                   class="flex items-center justify-between px-6 py-3 hover:bg-amber-50/30 transition-colors">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-xl flex items-center justify-center text-sm font-bold flex-shrink-0"
                       style="background:#fef3c7;color:#92400e">
                    {{ r.nomor }}
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-gray-800 leading-tight">Kamar {{ r.nomor }}</p>
                    <p class="text-[11px] text-gray-400">{{ r.nama_tipe || '–' }}</p>
                  </div>
                </div>
                <div class="flex items-center gap-3">
                  <!-- Countdown timer -->
                  <div v-if="r.tersedia_pada" class="text-right">
                    <p class="text-[10px] text-amber-500 font-semibold">Tersedia pukul</p>
                    <p class="text-xs font-bold text-amber-700 tabular-nums">
                      {{ new Date(r.tersedia_pada).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'}) }} WIB
                    </p>
                    <p class="text-[10px] text-gray-400 tabular-nums">
                      {{ kotorCountdown(r.tersedia_pada) }}
                    </p>
                  </div>
                  <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-amber-100 text-amber-700">
                    🧹 Kotor
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Tabel Reservasi Aktif -->
          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between border-b border-gray-50">
              <p class="text-sm font-bold text-gray-700">Reservasi Aktif</p>
              <button @click="activePage='reservations'"
                      class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-800 transition-colors">
                Lihat semua →
              </button>
            </div>
            <div v-if="reservations.filter(r=>r.backendStatus!=='check_out'&&r.backendStatus!=='dibatalkan').length === 0"
                 class="px-6 py-10 text-center text-gray-300 text-sm">
              Belum ada reservasi aktif
            </div>
            <div v-else class="divide-y divide-gray-50">
              <div v-for="r in reservations.filter(r=>r.backendStatus!=='check_out'&&r.backendStatus!=='dibatalkan').slice(0,5)"
                   :key="r.id"
                   class="flex items-center justify-between px-6 py-3 hover:bg-gray-50/60 transition-colors">
                <div class="flex items-center gap-3">
                  <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-bold flex-shrink-0"
                       style="background:#d1fae5;color:#065f46">
                    {{ (r.tamu || '?').charAt(0).toUpperCase() }}
                  </div>
                  <div>
                    <p class="text-sm font-semibold text-gray-800 leading-tight">{{ r.tamu }}</p>
                    <p class="text-[11px] text-gray-400">{{ r.noPemesanan }}</p>
                  </div>
                </div>
                <div class="flex items-center gap-6">
                  <div class="text-right">
                    <p class="text-[11px] text-gray-400">Check-in</p>
                    <p class="text-xs font-semibold text-gray-600">{{ r.checkin }}</p>
                  </div>
                  <span class="text-[11px] font-bold px-2.5 py-1 rounded-full" :class="statusResBadgeClass(r.status)">{{ r.status }}</span>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- ══════════════ RESERVASI ══════════════ -->
        <div v-if="activePage === 'reservations'">
          <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-emerald-900 text-lg" style="font-family:'Playfair Display',serif">Daftar Reservasi</h2>
            <div class="flex gap-2">
              <button
                @click="focusPhysicalScanner"
                class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5 shadow-md"
                style="background:linear-gradient(135deg,#7c3aed,#8b5cf6)"
              >
                🔌 Scanner USB
              </button>
              <button
                @click="openCameraScanner"
                class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5 shadow-md"
                style="background:linear-gradient(135deg,#059669,#10b981)"
              >
                📷 Scan QR (Kamera)
              </button>
              <button
                @click="downloadLaporan"
                class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border border-emerald-200 text-emerald-700 bg-white hover:bg-emerald-50 transition-all"
              >
                📥 Download Laporan Harian
              </button>
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-emerald-50 shadow-sm p-4 mb-4 flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[180px]">
              <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Nama Tamu</label>
              <div class="flex items-center gap-2 bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2 focus-within:ring-2 focus-within:ring-emerald-300 transition-all">
                <span class="text-emerald-400 text-sm">🔍</span>
                <input
                  v-model="filterNamaTamu"
                  type="text"
                  placeholder="Cari nama tamu..."
                  class="bg-transparent outline-none text-sm text-gray-700 w-full placeholder-gray-300"
                />
              </div>
            </div>
            <div class="min-w-[170px]">
              <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Tanggal Check-in</label>
              <input
                v-model="filterCheckin"
                type="date"
                class="text-sm bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2 text-gray-600 outline-none focus:ring-2 focus:ring-emerald-300 transition-all w-full"
              />
            </div>
            <div class="min-w-[140px]">
              <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Status</label>
              <select v-model="filterReservationStatus"
                      class="text-sm bg-emerald-50 border border-emerald-100 rounded-xl px-3 py-2 text-gray-600 outline-none focus:ring-2 focus:ring-emerald-300 transition-all w-full">
                <option value="">Semua Status</option>
                <option value="Baru">Baru</option>
                <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
                <option value="Dikonfirmasi">Dikonfirmasi</option>
                <option value="Dibayar">Dibayar</option>
                <option value="Check-in">Check-in</option>
              </select>
            </div>
            <button
              @click="filterNamaTamu=''; filterCheckin=''; filterReservationStatus=''"
              class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-400 border border-gray-200 hover:bg-gray-50 transition-all"
            >
              ✕ Reset
            </button>
          </div>

          <div class="mb-4 flex items-center gap-3 px-4 py-3 rounded-xl border border-purple-100 bg-purple-50 text-purple-700 text-sm">
            <span class="text-lg">💡</span>
            <span>Pemesanan dengan status <strong>Check-out</strong> atau <strong>Dibatalkan</strong> tidak ditampilkan di sini. Lihat di menu
              <button @click="activePage='laporan'" class="font-bold underline underline-offset-2 hover:text-purple-900 transition-colors">Laporan</button>.
            </span>
          </div>

          <div class="bg-white rounded-2xl border border-emerald-50 shadow-sm overflow-hidden">
            <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
            <div class="px-6 py-3 border-b border-emerald-50 bg-gray-50/50">
              <p class="text-xs text-gray-400">{{ filteredReservations.length }} pemesanan ditemukan</p>
            </div>
            <div v-if="loadingReservasi" class="flex items-center justify-center py-16 gap-3 text-emerald-600">
              <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
              </svg>
              <span class="text-sm font-medium">Memuat data pemesanan…</span>
            </div>
            <div v-else-if="errorReservasi" class="flex flex-col items-center justify-center py-14 gap-3">
              <span class="text-3xl">⚠️</span>
              <p class="text-sm text-red-500 font-semibold">{{ errorReservasi }}</p>
              <button @click="fetchPemesanan"
                      class="mt-1 px-4 py-2 rounded-xl text-xs font-semibold text-white"
                      style="background:linear-gradient(135deg,#059669,#10b981)">
                🔄 Coba Lagi
              </button>
            </div>
            <table v-else class="w-full">
              <thead>
                <tr class="bg-gray-50/80 border-b border-emerald-50">
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">No. Pemesanan</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Nama Tamu</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Email Tamu</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Tipe Kamar</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">No. Kamar</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Check-in</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Check-out</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Status</th>
                  <th class="px-6 py-3 text-right text-[10px] font-bold tracking-widest uppercase text-gray-400">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="r in filteredReservations" :key="r.id"
                    class="border-b border-emerald-50/60 hover:bg-emerald-50/20 transition-colors">
                  <td class="px-6 py-4 font-mono text-sm text-gray-700 font-semibold">{{ r.noPemesanan }}</td>
                  <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ r.tamu }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ r.email }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold" :class="getTipeKamarClass(r.nama_tipe_kamar)">
                      {{ r.nama_tipe_kamar || '-' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-sm font-mono font-semibold text-gray-700">
                    {{ r.nomor_kamar || '-' }}
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ r.checkin }}</td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ r.checkout }}</td>
                  <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                          :class="statusResBadgeClass(r.status)">{{ r.status }}</span>
                  </td>
                  <td class="px-6 py-4 text-right">
                    <div class="flex gap-2 justify-end">
                      <button
                        v-if="r.backendStatus === 'Menunggu Konfirmasi'"
                        @click="openDetailModal(r)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12px] font-semibold bg-blue-500 text-white hover:bg-blue-600 transition-colors"
                      >Verifikasi & Detail</button>
                      <button
                        v-if="r.backendStatus === 'check_in'"
                        @click="openCheckoutFromReservation(r)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12px] font-semibold bg-purple-500 text-white hover:bg-purple-600 transition-colors"
                      >
                        🚪 Check-out
                      </button>
                    </div>
                  </td>
                </tr>
                <tr v-if="filteredReservations.length === 0">
                  <td colspan="9" class="text-center py-12 text-gray-300 text-sm">Tidak ada pemesanan ditemukan</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ══════════════ LAPORAN ══════════════ -->
<div v-if="activePage === 'laporan'">
  <div class="flex items-center justify-between mb-5">
    <div>
      <h2 class="font-bold text-emerald-900 text-lg" style="font-family:'Playfair Display',serif">📋 Laporan Resepsionis</h2>
      <p class="text-xs text-gray-400 mt-0.5">Data tamu yang sudah check-out lengkap dengan denda keterlambatan</p>
    </div>
    <div class="flex gap-2">
      <button
        @click="downloadLaporanCheckoutExcel"
        class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border border-purple-200 text-purple-700 bg-white hover:bg-purple-50 transition-all"
      >
        📥 Download Laporan Excel
      </button>
      <button
        @click="downloadLaporan"
        class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border border-emerald-200 text-emerald-700 bg-white hover:bg-emerald-50 transition-all"
      >
        📋 Laporan Harian
      </button>
    </div>
  </div>

  <!-- Info Aturan Check-in / Check-out -->
  <div class="mb-5 p-4 rounded-2xl border border-amber-100 bg-amber-50 flex flex-wrap gap-6 text-sm text-amber-800">
    <div class="flex items-center gap-2">
      <span class="text-xl">🏨</span>
      <span><strong>Check-in</strong> paling cepat jam <strong>13:00 WIB</strong></span>
    </div>
    <div class="flex items-center gap-2">
      <span class="text-xl">🚪</span>
      <span><strong>Check-out</strong> standar jam <strong>12:00 WIB</strong></span>
    </div>
    <div class="flex items-center gap-2">
      <span class="text-xl">⚠️</span>
      <span>Lewat jam 12:00 dikenakan denda <strong>Rp 50.000/jam</strong> (dibulatkan ke atas)</span>
    </div>
  </div>

  <!-- Filter Tanggal -->
  <div class="bg-white rounded-2xl border border-purple-50 shadow-sm p-5 mb-6">
    <div class="flex flex-wrap items-end gap-4">
      <div class="flex-1 min-w-[180px]">
        <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">📅 Tanggal Mulai</label>
        <input
          v-model="filterLaporanStartDate"
          type="date"
          class="text-sm bg-purple-50 border border-purple-100 rounded-xl px-3 py-2.5 text-gray-600 outline-none focus:ring-2 focus:ring-purple-300 transition-all w-full"
          @change="applyLaporanFilter"
        />
      </div>
      <div class="flex-1 min-w-[180px]">
        <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">📅 Tanggal Selesai</label>
        <input
          v-model="filterLaporanEndDate"
          type="date"
          class="text-sm bg-purple-50 border border-purple-100 rounded-xl px-3 py-2.5 text-gray-600 outline-none focus:ring-2 focus:ring-purple-300 transition-all w-full"
          @change="applyLaporanFilter"
        />
      </div>
      <div class="min-w-[100px]">
        <button
          @click="resetLaporanFilter"
          class="px-5 py-2.5 rounded-xl text-sm font-semibold text-gray-500 border border-gray-200 hover:bg-gray-50 transition-all w-full"
        >
          🔄 Reset
        </button>
      </div>
    </div>
  </div>

  <!-- Tabel Laporan Check-out -->
  <div class="bg-white rounded-2xl border border-purple-50 shadow-sm overflow-hidden">
    <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#7c3aed,transparent)"></div>
    <div class="px-6 py-3 border-b border-purple-50 bg-gray-50/50 flex justify-between items-center">
      <p class="text-xs text-gray-400">{{ laporanDataFiltered.length }} data check-out ditemukan</p>
      <div class="flex gap-2">
        <button
          @click="prevLaporanPage"
          :disabled="laporanCurrentPage === 1"
          class="px-3 py-1 rounded-lg text-xs font-semibold border border-purple-200 text-purple-600 hover:bg-purple-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
        >
          ◀ Previous
        </button>
        <span class="px-3 py-1 text-xs text-gray-500">Halaman {{ laporanCurrentPage }} dari {{ laporanTotalPages }}</span>
        <button
          @click="nextLaporanPage"
          :disabled="laporanCurrentPage === laporanTotalPages"
          class="px-3 py-1 rounded-lg text-xs font-semibold border border-purple-200 text-purple-600 hover:bg-purple-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
        >
          Next ▶
        </button>
      </div>
    </div>
    <div v-if="loadingReservasi" class="flex items-center justify-center py-16 gap-3 text-purple-600">
      <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
      </svg>
      <span class="text-sm font-medium">Memuat data…</span>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gray-50/80 border-b border-purple-50">
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">No. Pemesanan</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Nama Tamu</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Kamar</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Check-in</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Check-out (Jadwal)</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Jam Aktual</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Total Harga</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Jam Terlambat</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Denda</th>
            <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Grand Total</th>
           </tr>
        </thead>
        <tbody>
          <tr v-for="item in laporanDataPaginated" :key="item.id"
              class="border-b border-purple-50/60 hover:bg-purple-50/20 transition-colors">
            <td class="px-4 py-4 font-mono text-xs text-gray-700 font-semibold">{{ item.noPemesanan }}</td>
            <td class="px-4 py-4 text-sm font-medium text-gray-800">{{ item.namaTamu }}</td>
            <td class="px-4 py-4 text-sm text-gray-600">{{ item.tipeKamar }}</td>
            <td class="px-4 py-4 text-sm text-gray-500">{{ formatTanggal(item.tglCheckIn) }}</td>
            <td class="px-4 py-4 text-sm">
              <span class="font-semibold text-purple-700">{{ formatTanggal(item.tglCheckOut) }}</span>
              <span class="block text-[10px] text-gray-400">Batas: 12:00 WIB</span>
            </td>
            <td class="px-4 py-4 text-sm">
              <span v-if="item.jamCheckout"
                    :class="item.jamTerlambat > 0 ? 'font-bold text-red-600' : 'font-semibold text-emerald-600'">
                {{ item.jamCheckout }} WIB
              </span>
              <span v-else class="text-gray-300 text-xs italic">—</span>
            </td>
            <td class="px-4 py-4 text-sm font-bold text-emerald-700">{{ formatRupiahCek(item.totalHarga) }}</td>
            <td class="px-4 py-4 text-sm">
              <span v-if="item.jamTerlambat > 0"
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                ⏰ {{ item.jamTerlambat }} jam
              </span>
              <span v-else-if="item.jamCheckout"
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                ✅ Tepat waktu
              </span>
              <span v-else class="text-gray-300 text-xs">—</span>
            </td>
            <td class="px-4 py-4 text-sm font-semibold" :class="item.denda > 0 ? 'text-orange-600' : 'text-gray-400'">
              {{ item.denda > 0 ? formatRupiahCek(item.denda) : '-' }}
            </td>
            <td class="px-4 py-4 text-sm font-bold"
                :class="item.denda > 0 ? 'text-orange-700' : 'text-purple-700'">
              {{ formatRupiahCek((Number(item.totalHarga) || 0) + (Number(item.denda) || 0)) }}
              <span v-if="item.denda > 0" class="block text-[10px] font-normal text-orange-400">termasuk denda</span>
            </td>
          </tr>
          <tr v-if="laporanDataPaginated.length === 0">
            <td colspan="10" class="text-center py-12 text-gray-300 text-sm">Belum ada data check-out</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div class="px-6 py-3 border-t border-purple-50 bg-gray-50/50 flex justify-between items-center">
      <p class="text-xs text-gray-400">Menampilkan {{ ((laporanCurrentPage-1)*laporanItemsPerPage)+1 }} - {{ Math.min(laporanCurrentPage*laporanItemsPerPage, laporanDataFiltered.length) }} dari {{ laporanDataFiltered.length }} data</p>
      <div class="flex gap-2">
        <button
          @click="prevLaporanPage"
          :disabled="laporanCurrentPage === 1"
          class="px-3 py-1 rounded-lg text-xs font-semibold border border-purple-200 text-purple-600 hover:bg-purple-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
        >
          ◀ Previous
        </button>
        <button
          @click="nextLaporanPage"
          :disabled="laporanCurrentPage === laporanTotalPages"
          class="px-3 py-1 rounded-lg text-xs font-semibold border border-purple-200 text-purple-600 hover:bg-purple-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all"
        >
          Next ▶
        </button>
      </div>
    </div>
  </div>
</div>

        <!-- ══════════════ PROFIL SAYA ══════════════ -->
        <div v-if="activePage === 'profil'">
          <div class="max-w-2xl mx-auto">
            <div class="rounded-2xl p-6 mb-6 flex items-center gap-5 relative overflow-hidden"
                 style="background:linear-gradient(120deg,#064e3b,#022c22)">
              <div class="absolute right-0 top-0 w-48 h-full opacity-10"
                   style="background:radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%)"></div>
              <div class="relative flex-shrink-0 group">
                <div class="w-20 h-20 rounded-2xl overflow-hidden relative border-2 border-emerald-400/30"
                     style="background:linear-gradient(135deg,#059669,#34d399)">
                  <img v-if="currentUser.foto" :src="currentUser.foto" class="absolute inset-0 w-full h-full object-cover object-center" />
                  <span v-else class="flex items-center justify-center w-full h-full text-2xl font-bold text-white">{{ currentUser.initial }}</span>
                </div>
                <label class="absolute inset-0 rounded-2xl flex items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity duration-200"
                       style="background:rgba(0,0,0,0.45)">
                  <span class="text-white text-xs font-semibold text-center leading-tight px-1">📷<br>Ganti<br>Foto</span>
                  <input type="file" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden" @change="onFotoChange" />
                </label>
              </div>
              <div>
                <h2 class="text-white text-xl font-bold" style="font-family:'Playfair Display',serif">{{ currentUser.name }}</h2>
                <span class="text-xs px-2.5 py-1 rounded-full font-bold bg-emerald-500/30 text-emerald-200">{{ currentUser.role }}</span>
                <p class="text-emerald-400 text-xs mt-1">Grand Hotel & Resort</p>
                <p v-if="uploadingFoto" class="text-emerald-300 text-xs mt-1 animate-pulse">⏳ Mengupload foto...</p>
              </div>
            </div>

            <div class="bg-white rounded-2xl border border-emerald-50 shadow-sm overflow-hidden mb-5">
              <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
              <div class="px-6 py-4 border-b border-emerald-50" style="background:linear-gradient(90deg,#f0fdf4,#fff)">
                <h3 class="font-bold text-emerald-900 text-base" style="font-family:'Playfair Display',serif">Data Diri</h3>
                <p class="text-xs text-gray-400">Perbarui informasi profil Anda</p>
              </div>
              <div class="px-6 py-5 space-y-4">
                <div class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-emerald-200 bg-emerald-50/50">
                  <div class="w-14 h-14 rounded-xl overflow-hidden relative flex-shrink-0"
                       style="background:linear-gradient(135deg,#059669,#34d399)">
                    <img v-if="fotoPreview || currentUser.foto" :src="fotoPreview || currentUser.foto" class="absolute inset-0 w-full h-full object-cover object-center" />
                    <span v-else class="flex items-center justify-center w-full h-full text-xl font-bold text-white">{{ currentUser.initial }}</span>
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-emerald-900 mb-1">Foto Profil</p>
                    <p class="text-[10px] text-gray-400 mb-2">JPG, PNG, WEBP maks. 2MB</p>
                    <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer transition-colors"
                           style="background:#d1fae5;color:#065f46">
                      📷 Pilih Foto
                      <input type="file" accept="image/jpg,image/jpeg,image/png,image/webp" class="hidden" @change="onFotoChange" />
                    </label>
                    <span v-if="fotoFile" class="ml-2 text-[10px] text-emerald-600 font-medium truncate">{{ fotoFile.name }}</span>
                  </div>
                  <button v-if="fotoFile"
                          @click="uploadFoto"
                          :disabled="uploadingFoto"
                          class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-white transition-all"
                          :class="uploadingFoto ? 'opacity-50 cursor-not-allowed' : 'hover:-translate-y-0.5'"
                          style="background:linear-gradient(135deg,#059669,#10b981)">
                    <span v-if="uploadingFoto">⏳</span>
                    <span v-else>⬆️</span>
                    {{ uploadingFoto ? 'Mengupload...' : 'Upload' }}
                  </button>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Nama Lengkap</label>
                    <input v-model="profilForm.nama"
                           type="text"
                           class="w-full text-sm border border-emerald-100 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-emerald-300 transition-all text-gray-800"
                           placeholder="Nama lengkap" />
                  </div>
                  <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Email</label>
                    <input v-model="profilForm.email"
                           type="email"
                           class="w-full text-sm border border-emerald-100 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-emerald-300 transition-all text-gray-800"
                           placeholder="email@example.com" />
                  </div>
                </div>
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Role</label>
                  <input :value="currentUser.role"
                         type="text" readonly
                         class="w-full text-sm border border-gray-100 rounded-xl px-3 py-2.5 outline-none bg-gray-50 text-gray-400 cursor-not-allowed" />
                </div>
                <div class="pt-2">
                  <button
                    @click="simpanProfil"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:-translate-y-0.5 transition-all"
                    style="background:linear-gradient(135deg,#059669,#10b981)"
                  >
                    💾 Simpan Perubahan
                  </button>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl border border-emerald-50 shadow-sm overflow-hidden">
              <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
              <div class="px-6 py-4 border-b border-emerald-50" style="background:linear-gradient(90deg,#f0fdf4,#fff)">
                <h3 class="font-bold text-emerald-900 text-base" style="font-family:'Playfair Display',serif">Ganti Password</h3>
                <p class="text-xs text-gray-400">Pastikan password baru minimal 8 karakter</p>
              </div>
              <div class="px-6 py-5 space-y-4">
                <div>
                  <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Password Lama</label>
                  <input v-model="passwordForm.lama"
                         type="password"
                         class="w-full text-sm border border-emerald-100 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-emerald-300 transition-all"
                         placeholder="••••••••" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Password Baru</label>
                    <input v-model="passwordForm.baru"
                           type="password"
                           class="w-full text-sm border border-emerald-100 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-emerald-300 transition-all"
                           placeholder="••••••••" />
                  </div>
                  <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">Konfirmasi Password</label>
                    <input v-model="passwordForm.konfirmasi"
                           type="password"
                           class="w-full text-sm border border-emerald-100 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-emerald-300 transition-all"
                           placeholder="••••••••" />
                  </div>
                </div>
                <p v-if="passwordForm.baru && passwordForm.konfirmasi && passwordForm.baru !== passwordForm.konfirmasi"
                   class="text-xs text-red-500 font-semibold">⚠️ Password baru dan konfirmasi tidak cocok.</p>
                <div class="pt-2">
                  <button
                    @click="gantiPassword"
                    :disabled="!passwordForm.lama || !passwordForm.baru || passwordForm.baru !== passwordForm.konfirmasi"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all"
                    :class="(!passwordForm.lama || !passwordForm.baru || passwordForm.baru !== passwordForm.konfirmasi) ? 'opacity-40 cursor-not-allowed' : 'hover:-translate-y-0.5'"
                    style="background:linear-gradient(135deg,#059669,#10b981)"
                  >
                    🔒 Ganti Password
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

      </main>
    </div>

    <!-- Hidden input untuk scanner fisik -->
    <input
      ref="physicalScannerInput"
      v-model="physicalScanValue"
      type="text"
      class="fixed opacity-0 pointer-events-none"
      style="position: fixed; top: -100px; left: -100px; width: 1px; height: 1px;"
      @keyup.enter="processPhysicalScan"
    />

    <!-- MODAL SCAN QR CODE (KAMERA) -->
    <transition name="modal">
      <div v-if="showCameraModal"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(1,26,21,0.85);backdrop-filter:blur(8px)"
           @click.self="closeCameraScanner">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
          <div class="px-6 py-5 flex items-center justify-between" style="background:linear-gradient(90deg,#064e3b,#022c22)">
            <div>
              <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">📷 Scan QR Code</h3>
              <p class="text-emerald-300 text-xs mt-0.5">Arahkan kamera ke QR Code bukti pemesanan</p>
            </div>
            <button @click="closeCameraScanner" class="text-white/60 hover:text-white text-2xl">&times;</button>
          </div>
          
          <div class="p-5">
            <div id="qr-reader" class="w-full rounded-xl overflow-hidden" style="min-height: 350px;"></div>
            
            <div v-if="scanLoading" class="flex items-center justify-center gap-2 mt-4 text-emerald-600">
              <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
              </svg>
              <span class="text-sm">Memproses hasil scan...</span>
            </div>
            
            <div v-if="scanError" class="mt-4 p-3 rounded-xl bg-red-50 text-red-600 text-sm flex items-center gap-2">
              <span>⚠️</span> {{ scanError }}
            </div>
            
            <div v-if="scanResult && !scanLoading" class="mt-4 p-4 rounded-xl border border-emerald-200" style="background:#f0fdf4">
              <p class="text-xs font-bold text-emerald-700 uppercase tracking-widest mb-2">✅ Hasil Scan</p>
              <div class="space-y-1 text-sm">
                <p><span class="text-gray-500">No. Pemesanan:</span> <strong class="text-emerald-800">{{ scanResult.nomor_pemesanan }}</strong></p>
                <p><span class="text-gray-500">Nama Tamu:</span> <strong>{{ scanResult.nama_pemesan }}</strong></p>
                <p><span class="text-gray-500">Check-in:</span> {{ scanResult.tgl_check_in }}</p>
                <p><span class="text-gray-500">Check-out:</span> {{ scanResult.tgl_check_out }}</p>
                <p><span class="text-gray-500">Status:</span> 
                  <span class="px-2 py-0.5 rounded-full text-xs font-bold" :class="statusCekBadgeClass(scanResult.status_pemesanan)">
                    {{ getDisplayStatus(scanResult.status_pemesanan) }}
                  </span>
                </p>
                <p><span class="text-gray-500">Metode Pembayaran:</span> 
                  <strong>
                    {{ scanResult.metode_pembayaran === 'transfer' ? '🏦 Transfer Bank' : '💵 Tunai' }}
                  </strong>
                </p>
                <p><span class="text-gray-500">Total:</span> <strong>{{ formatRupiahCek(scanResult.total_harga) }}</strong></p>
              </div>
              
              <div class="mt-4 flex gap-2">
                <button
                  v-if="scanResult.status_pemesanan === 'Dibayar' || scanResult.status_pemesanan === 'Dikonfirmasi'"
                  @click="openCheckinFromScan"
                  class="flex-1 py-2 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5"
                  style="background:linear-gradient(135deg,#059669,#10b981)"
                >
                  🛏 Proses Check-in
                </button>
                <button
                  v-else-if="scanResult.status_pemesanan === 'Menunggu Konfirmasi'"
                  @click="() => { const r = reservations.value.find(x => x.noPemesanan === scanResult.nomor_pemesanan); if(r){ closeCameraScanner(); openDetailModal(r) } }"
                  class="flex-1 py-2 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5"
                  style="background:linear-gradient(135deg,#d97706,#f59e0b)"
                >
                  📋 Lihat Detail & Verifikasi
                </button>
                <button
                  @click="closeCameraScanner"
                  class="flex-1 py-2 rounded-xl text-sm font-semibold border border-emerald-200 text-emerald-700 hover:bg-emerald-50 transition-all"
                >
                  Tutup
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- MODAL DETAIL PEMESANAN -->
    <transition name="modal">
      <div v-if="showDetailModal && selectedReservation"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(1,26,21,0.85);backdrop-filter:blur(8px)"
           @click.self="closeDetailModal">
        <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden max-h-[90vh] overflow-y-auto">
          <div class="px-6 py-5 flex items-center justify-between" style="background:linear-gradient(90deg,#064e3b,#022c22)">
            <div>
              <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">📋 Detail Pemesanan</h3>
              <p class="text-emerald-300 text-xs mt-0.5">Verifikasi data pemesanan sebelum konfirmasi</p>
            </div>
            <button @click="closeDetailModal" class="text-white/60 hover:text-white text-2xl">&times;</button>
          </div>
          
          <div class="p-6 space-y-4">
            <div class="flex justify-between items-center pb-3 border-b border-emerald-100">
              <span class="text-sm font-semibold text-gray-500">Status Saat Ini</span>
              <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                ⏳ {{ selectedReservation?.status }}
              </span>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div class="col-span-2">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Nomor Pemesanan</p>
                <p class="text-base font-mono font-bold text-emerald-700">{{ selectedReservation?.noPemesanan }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Nama Tamu</p>
                <p class="text-sm font-semibold text-gray-800">{{ selectedReservation?.tamu }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Email</p>
                <p class="text-sm text-gray-600">{{ selectedReservation?.email }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Check-in</p>
                <p class="text-sm font-semibold text-emerald-600">{{ selectedReservation?.checkin }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Check-out</p>
                <p class="text-sm font-semibold text-red-600">{{ selectedReservation?.checkout }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Total Pembayaran</p>
                <p class="text-base font-bold text-emerald-700">{{ formatRupiahCek(selectedReservation?.total_harga) }}</p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Metode Pembayaran</p>
                <p class="text-sm font-semibold">
                  {{ selectedReservation?.metode_pembayaran === 'transfer' ? '🏦 Transfer Bank' : '💵 Tunai' }}
                </p>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-emerald-100">
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Tipe Kamar</p>
                <p class="text-sm font-semibold text-gray-800">
                  <span class="px-2 py-1 rounded-full text-xs font-semibold" :class="getTipeKamarClass(selectedReservation?.nama_tipe_kamar)">
                    {{ selectedReservation?.nama_tipe_kamar || '-' }}
                  </span>
                </p>
              </div>
              <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Nomor Kamar</p>
                <p class="text-sm font-mono font-bold text-emerald-700">{{ selectedReservation?.nomor_kamar || '-' }}</p>
              </div>
            </div>

            <div v-if="selectedReservation?.metode_pembayaran === 'transfer' && selectedReservation?.bukti_transfer" class="pt-2 border-t border-emerald-100">
              <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">🏦 Bukti Transfer</p>
              <a :href="fotoUrl(selectedReservation.bukti_transfer)" target="_blank" rel="noopener">
                <img :src="fotoUrl(selectedReservation.bukti_transfer)" alt="Bukti Transfer" 
                     class="w-full rounded-xl border border-emerald-100 object-contain max-h-48 cursor-pointer hover:opacity-90 transition-opacity" />
              </a>
              <p class="text-[9px] text-emerald-500 mt-1 text-center">Klik untuk melihat ukuran penuh</p>
            </div>
            <div v-if="selectedReservation?.metode_pembayaran === 'transfer' && !selectedReservation?.bukti_transfer" 
                 class="pt-2 p-3 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-700 text-xs">
              ⚠️ Bukti transfer belum diupload oleh tamu.
            </div>

            <div class="pt-4 border-t border-emerald-100 flex gap-3">
              <button
                v-if="selectedReservation?.status === 'Menunggu Konfirmasi'"
                @click="confirmAndChangeToPaid"
                :disabled="verifikasiLoading"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 disabled:opacity-50"
                style="background:linear-gradient(135deg,#22c55e,#16a34a)"
              >
                {{ verifikasiLoading ? '⏳ Memproses...' : '✅ Verifikasi & Ubah ke Dibayar' }}
              </button>
            </div>

            <div v-if="selectedReservation?.status === 'Dibayar'" class="flex gap-3">
              <button
                @click="prosesCheckinDariDetail"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5"
                style="background:linear-gradient(135deg,#059669,#10b981)"
              >
                🛏 Proses Check-in Tamu
              </button>
              <button
                @click="hapusPemesanan(selectedReservation)"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold border border-red-200 text-red-600 hover:bg-red-50 transition-all"
              >
                ❌ Hapus Pesanan
              </button>
            </div>

            <div v-if="selectedReservation?.status === 'Menunggu Konfirmasi'" class="flex gap-3">
              <button
                @click="hapusPemesanan(selectedReservation)"
                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-semibold border border-red-200 text-red-600 hover:bg-red-50 transition-all"
              >
                ❌ Hapus Pesanan
              </button>
            </div>

            <div v-if="detailError" class="p-3 rounded-xl bg-red-50 text-red-600 text-sm flex items-center gap-2">
              <span>⚠️</span> {{ detailError }}
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- MODAL CHECK-IN -->
    <transition name="modal">
      <div v-if="showCheckinFromDetailModal && selectedReservation"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(1,26,21,0.85);backdrop-filter:blur(8px)"
           @click.self="showCheckinFromDetailModal = false">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
          <div class="px-6 py-5" style="background:linear-gradient(90deg,#064e3b,#022c22)">
            <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">✅ Konfirmasi Check-in</h3>
            <p class="text-emerald-300 text-xs mt-0.5">{{ selectedReservation?.noPemesanan }} · {{ selectedReservation?.tamu }}</p>
          </div>
          
          <div class="p-5 space-y-4">
            <div class="flex justify-between text-sm border-b pb-2">
              <span class="text-gray-500">Total Pembayaran</span>
              <span class="font-bold text-emerald-700">{{ formatRupiahCek(selectedReservation?.total_harga) }}</span>
            </div>
            
            <div class="flex justify-between text-sm border-b pb-2">
              <span class="text-gray-500">Metode Pembayaran</span>
              <span class="font-semibold">
                {{ selectedReservation?.metode_pembayaran === 'transfer' ? '🏦 Transfer Bank' : '💵 Tunai' }}
              </span>
            </div>

            <div class="p-3 rounded-xl flex items-start gap-2" :class="canCheckinNow ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-yellow-50 text-yellow-700 border border-yellow-200'">
              <span class="text-base">⏰</span>
              <div class="text-xs">
                <p class="font-semibold">Kebijakan Check-in</p>
                <p>Check-in hanya dapat dilakukan mulai pukul <strong>13:00 WIB</strong>.</p>
                <p v-if="!canCheckinNow" class="font-bold mt-1">⚠️ Saat ini belum bisa check-in. Tunggu hingga pukul 13:00.</p>
                <p v-else class="font-bold mt-1">✅ Sudah bisa melakukan check-in.</p>
              </div>
            </div>
            
            <div class="pt-2">
              <label class="block text-xs font-semibold text-gray-600 mb-1.5">🛏 Pilih Nomor Kamar <span class="text-red-500">*</span></label>
              <div v-if="loadingKamarCheckin" class="flex items-center gap-2 py-2 text-emerald-600 text-xs">
                <svg class="animate-spin w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/></svg>
                Memuat daftar kamar...
              </div>
              <div v-if="!loadingKamarCheckin && selectedReservation?.id_tipe_kamar" class="mb-1 text-[11px] text-emerald-700 font-semibold">
                🏷 Menampilkan kamar sesuai tipe yang dipesan tamu
              </div>
              <select v-if="!loadingKamarCheckin"
                v-model="selectedKamarId"
                class="w-full px-3 py-2.5 rounded-xl border border-emerald-200 focus:ring-2 focus:ring-emerald-300 outline-none text-sm bg-white"
              >
                <option :value="null" disabled>-- Pilih nomor kamar --</option>
                <option v-for="k in kamarTersedia" :key="k.id_kamar" :value="k.id_kamar">
                  Kamar {{ k.nomor_kamar }} · Lantai {{ k.lantai ?? '-' }}{{ k.nama_tipe ? ' · ' + k.nama_tipe : '' }}
                </option>
              </select>
              <p v-if="!loadingKamarCheckin && kamarTersedia.length === 0" class="mt-1 text-xs text-red-500 font-semibold">
                ⚠️ Tidak ada kamar tersedia{{ selectedReservation?.id_tipe_kamar ? ' untuk tipe yang dipesan' : '' }}.
              </p>
            </div>

            <div v-if="checkinError" class="p-3 rounded-xl bg-red-50 text-red-600 text-sm flex items-center gap-2">
              <span>⚠️</span> {{ checkinError }}
            </div>
            
            <div v-if="checkinSuccess" class="p-3 rounded-xl bg-green-50 text-green-600 text-sm flex items-center gap-2">
              <span>✅</span> {{ checkinSuccess }}
            </div>
          </div>
          
          <div class="px-6 py-4 bg-gray-50 border-t border-emerald-50 flex justify-end gap-3">
            <button @click="showCheckinFromDetailModal = false"
                    class="px-5 py-2 rounded-xl text-sm font-semibold text-emerald-700 border border-emerald-200 hover:bg-emerald-50 transition-colors">
              Batal
            </button>
            <button 
              @click="prosesCheckinFromDetail"
              :disabled="checkinLoading || !selectedKamarId || !canCheckinNow"
              class="px-5 py-2 rounded-xl text-sm font-semibold text-white shadow-md transition-all"
              :class="(checkinLoading || !selectedKamarId || !canCheckinNow) ? 'opacity-50 cursor-not-allowed' : 'hover:-translate-y-0.5'"
              style="background:linear-gradient(135deg,#059669,#10b981)">
              {{ checkinLoading ? '⏳ Memproses...' : '✅ Konfirmasi Check-in' }}
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- MODAL VERIFIKASI PEMBAYARAN -->
    <transition name="modal">
      <div v-if="showVerifikasiModal"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(0,0,0,0.5);backdrop-filter:blur(5px)">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden">
          <div class="px-6 pt-6 pb-4 flex flex-col items-center text-center">
            <div class="w-14 h-14 rounded-full bg-blue-100 flex items-center justify-center mb-3">
              <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <h3 class="text-gray-800 font-bold text-lg mb-1">Verifikasi Pembayaran</h3>
            <p class="text-gray-500 text-sm">
              Konfirmasi pembayaran untuk pemesanan
              <span class="text-blue-500 font-semibold">{{ selectedReservation?.noPemesanan }}</span>?
            </p>
          </div>
          <div class="px-6 pb-6 flex gap-3 justify-center">
            <button
              @click="terimaVerifikasi"
              :disabled="verifikasiLoading"
              class="flex-1 flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5"
              style="background:#22c55e"
            >
              <span>✔</span> Terima
            </button>
            <button
              @click="tolakVerifikasi"
              :disabled="verifikasiLoading"
              class="flex-1 flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5"
              style="background:#ef4444"
            >
              <span>✕</span> Tolak
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- MODAL CHECKOUT -->
    <transition name="modal">
      <div v-if="showCheckoutModal && checkoutData"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(1,26,21,0.85);backdrop-filter:blur(8px)"
           @click.self="showCheckoutModal = false">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
          <div class="px-6 py-5" style="background:linear-gradient(90deg,#064e3b,#022c22)">
            <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">🚪 Konfirmasi Check-out</h3>
            <p class="text-emerald-300 text-xs mt-0.5">{{ checkoutData?.nomor_pemesanan }} · {{ checkoutData?.nama_pemesan }}</p>
          </div>
          
          <div class="p-5 space-y-4">
            <div class="flex justify-between text-sm border-b pb-2">
              <span class="text-gray-500">Nama Tamu</span>
              <span class="font-semibold text-gray-800">{{ checkoutData?.nama_pemesan }}</span>
            </div>
            <div class="flex justify-between text-sm border-b pb-2">
              <span class="text-gray-500">Check-in</span>
              <span class="font-semibold text-emerald-600">{{ checkoutData?.tgl_check_in }}</span>
            </div>
            <div class="flex justify-between text-sm border-b pb-2">
              <span class="text-gray-500">Check-out Dijadwalkan</span>
              <span class="font-semibold text-red-600">{{ checkoutData?.tgl_check_out }} (12:00 WIB)</span>
            </div>
            <div class="flex justify-between text-sm border-b pb-2">
              <span class="text-gray-400 line-through">Harga Kamar (sudah dibayar)</span>
              <span class="text-gray-400 line-through">{{ formatRupiahCek(checkoutData?.total_harga) }}</span>
            </div>
            
            <div>
              <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-semibold text-gray-600">⏰ Jam Check-out Aktual</label>
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-semibold">🕐 Otomatis jam sekarang</span>
              </div>
              <input
                v-model="actualCheckoutTime"
                type="time"
                class="w-full px-3 py-2.5 rounded-xl border border-emerald-200 focus:ring-2 focus:ring-emerald-300 outline-none text-sm"
                @change="hitungDenda"
              />
              <p class="text-[10px] text-gray-400 mt-1">
                Jam terisi otomatis. Bisa diubah jika perlu. · Check-out standar <strong>12:00 WIB</strong> · Denda <strong>Rp 50.000/jam</strong> (dibulatkan ke atas)
              </p>
            </div>

            <div v-if="jamTerlambat > 0" class="p-3 rounded-xl bg-yellow-50 border border-yellow-200">
              <div class="flex items-center gap-2 mb-2">
                <span class="text-yellow-600 text-lg">⚠️</span>
                <p class="text-sm font-semibold text-yellow-800">Tamu check-out terlambat — ada denda</p>
              </div>
              <div class="space-y-1 text-sm text-yellow-700">
                <p>• Batas checkout: <strong>{{ checkoutData?.tgl_check_out }} 12:00 WIB</strong></p>
                <p>• Jam checkout aktual: <strong>{{ actualCheckoutTime }} WIB</strong></p>
                <p>• Terlambat: <strong>{{ jamTerlambat }} jam</strong> (dibulatkan ke atas)</p>
                <p class="font-bold mt-2 pt-1 border-t border-yellow-200">💰 Denda yang harus dibayar: {{ formatRupiahCek(denda) }}</p>
              </div>
            </div>

            <div v-else-if="actualCheckoutTime" class="p-3 rounded-xl bg-green-50 border border-green-200">
              <div class="flex items-center gap-2">
                <span class="text-green-600 text-lg">✅</span>
                <p class="text-sm font-semibold text-green-800">Checkout tepat waktu — tidak ada denda</p>
              </div>
            </div>

            <div v-if="checkoutError" class="p-3 rounded-xl bg-red-50 text-red-600 text-sm">
              {{ checkoutError }}
            </div>
            
            <div v-if="checkoutSuccess" class="p-3 rounded-xl bg-green-50 text-green-600 text-sm">
              {{ checkoutSuccess }}
            </div>
          </div>
          
          <div class="px-6 py-4 bg-gray-50 border-t border-emerald-50 flex justify-end gap-3">
            <button @click="showCheckoutModal = false"
                    class="px-5 py-2 rounded-xl text-sm font-semibold text-emerald-700 border border-emerald-200 hover:bg-emerald-50 transition-colors">
              Batal
            </button>
            <button 
              @click="handleCheckoutLanjut"
              :disabled="checkoutLoading || !actualCheckoutTime"
              class="px-5 py-2 rounded-xl text-sm font-semibold text-white shadow-md transition-all"
              :class="(checkoutLoading || !actualCheckoutTime) ? 'opacity-50 cursor-not-allowed' : 'hover:-translate-y-0.5'"
              :style="jamTerlambat > 0 ? 'background:linear-gradient(135deg,#d97706,#f59e0b)' : 'background:linear-gradient(135deg,#7c3aed,#8b5cf6)'">
              {{ checkoutLoading ? '⏳ Memproses...' : (jamTerlambat > 0 ? '💰 Lanjut ke Pembayaran Denda' : '✅ Ya, Check-out') }}
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- MODAL PEMBAYARAN DENDA -->
    <transition name="modal">
      <div v-if="showPembayaranDendaModal && checkoutData"
           class="fixed inset-0 z-[60] flex items-center justify-center p-4"
           style="background:rgba(1,26,21,0.9);backdrop-filter:blur(10px)">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
          <!-- Header -->
          <div class="px-6 py-5 relative overflow-hidden" style="background:linear-gradient(135deg,#92400e,#b45309)">
            <div class="absolute -top-6 -right-6 w-28 h-28 rounded-full border border-white/10"></div>
            <div class="relative z-10">
              <div class="flex items-center gap-2 mb-1">
                <span class="text-2xl">💰</span>
                <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">Pembayaran Denda Check-out</h3>
              </div>
              <p class="text-amber-200 text-xs">{{ checkoutData?.nomor_pemesanan }} · {{ checkoutData?.nama_pemesan }}</p>
            </div>
          </div>

          <!-- Ringkasan Tagihan -->
          <div class="px-6 pt-5 pb-3">
            <div class="rounded-xl border border-amber-100 bg-amber-50 p-4 mb-4">
              <p class="text-[10px] font-bold uppercase tracking-widest text-amber-600 mb-3">📋 Rincian Denda</p>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-400 line-through">
                  <span>Harga Kamar (sudah dibayar)</span>
                  <span>{{ formatRupiahCek(checkoutData?.total_harga) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-orange-600">⏰ Terlambat <strong>{{ jamTerlambat }} jam</strong> × Rp 50.000</span>
                  <span class="font-bold text-orange-600">{{ formatRupiahCek(denda) }}</span>
                </div>
                <div class="flex justify-between pt-2 border-t border-amber-200">
                  <span class="font-bold text-gray-800">Total Denda yang Harus Dibayar</span>
                  <span class="font-bold text-lg text-amber-700">{{ formatRupiahCek(denda) }}</span>
                </div>
              </div>
            </div>

            <!-- Input Uang Diterima -->
            <div class="mb-4">
              <label class="block text-xs font-bold uppercase tracking-widest text-gray-500 mb-2">💵 Uang Diterima dari Tamu</label>
              <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-bold text-gray-400">Rp</span>
                <input
                  v-model="uangDiterima"
                  type="number"
                  min="0"
                  step="1000"
                  placeholder="0"
                  @input="hitungKembalian"
                  class="w-full pl-10 pr-4 py-3 rounded-xl border-2 text-sm font-semibold outline-none transition-all"
                  :class="uangDiterima && Number(uangDiterima) >= denda
                    ? 'border-emerald-300 bg-emerald-50 focus:ring-2 focus:ring-emerald-200'
                    : 'border-orange-200 bg-orange-50 focus:ring-2 focus:ring-orange-200'"
                />
              </div>
              <!-- Tombol Nominal Cepat -->
              <div class="flex flex-wrap gap-1.5 mt-2">
                <button
                  v-for="nominal in nominalCepat"
                  :key="nominal"
                  @click="uangDiterima = nominal; hitungKembalian()"
                  class="px-3 py-1 rounded-lg text-[11px] font-semibold border transition-all hover:-translate-y-0.5"
                  :class="Number(uangDiterima) === nominal
                    ? 'bg-amber-500 text-white border-amber-500'
                    : 'bg-white text-amber-700 border-amber-200 hover:bg-amber-50'"
                >
                  {{ formatRupiahCek(nominal) }}
                </button>
                <button
                  @click="uangDiterima = denda; hitungKembalian()"
                  class="px-3 py-1 rounded-lg text-[11px] font-semibold border transition-all hover:-translate-y-0.5"
                  :class="Number(uangDiterima) === denda
                    ? 'bg-amber-500 text-white border-amber-500'
                    : 'bg-white text-amber-700 border-amber-200 hover:bg-amber-50'"
                >
                  Pas ({{ formatRupiahCek(denda) }})
                </button>
              </div>
            </div>

            <!-- Kembalian -->
            <div v-if="uangDiterima !== '' && uangDiterima !== null"
                 class="rounded-xl p-4 mb-2 transition-all"
                 :class="kembalian >= 0 ? 'bg-emerald-50 border border-emerald-200' : 'bg-red-50 border border-red-200'">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                  <span class="text-lg">{{ kembalian >= 0 ? '💸' : '⚠️' }}</span>
                  <span class="text-sm font-bold" :class="kembalian >= 0 ? 'text-emerald-700' : 'text-red-600'">
                    {{ kembalian >= 0 ? 'Kembalian' : 'Kurang Bayar' }}
                  </span>
                </div>
                <span class="text-lg font-bold" :class="kembalian >= 0 ? 'text-emerald-700' : 'text-red-600'">
                  {{ kembalian >= 0 ? formatRupiahCek(kembalian) : '- ' + formatRupiahCek(Math.abs(kembalian)) }}
                </span>
              </div>
              <p v-if="kembalian < 0" class="text-xs text-red-500 mt-1">Uang yang diterima kurang dari total tagihan.</p>
            </div>

            <div v-if="dendaPembayaranError" class="p-3 rounded-xl bg-red-50 text-red-600 text-sm flex items-center gap-2">
              <span>⚠️</span> {{ dendaPembayaranError }}
            </div>
          </div>

          <!-- Footer Tombol -->
          <div class="px-6 py-4 bg-gray-50 border-t border-amber-100 flex justify-end gap-3">
            <button
              @click="batalPembayaranDenda"
              class="px-5 py-2 rounded-xl text-sm font-semibold text-gray-600 border border-gray-200 hover:bg-gray-100 transition-colors">
              ◀ Kembali
            </button>
            <button
              @click="konfirmasiPembayaranDenda"
              :disabled="checkoutLoading || !uangDiterima || kembalian < 0"
              class="px-5 py-2 rounded-xl text-sm font-semibold text-white shadow-md transition-all"
              :class="(checkoutLoading || !uangDiterima || kembalian < 0) ? 'opacity-50 cursor-not-allowed' : 'hover:-translate-y-0.5'"
              style="background:linear-gradient(135deg,#d97706,#f59e0b)">
              {{ checkoutLoading ? '⏳ Memproses...' : '✅ Konfirmasi Pembayaran & Check-out' }}
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- TOAST NOTIFICATION -->
    <transition name="modal">
      <div v-if="toastMsg"
           class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3 rounded-2xl shadow-xl text-white text-sm font-semibold"
           style="background:linear-gradient(135deg,#059669,#10b981)">
        <span>✅</span> {{ toastMsg }}
      </div>
    </transition>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Html5Qrcode } from 'html5-qrcode'

// ── USER (Resepsionis fixed) ──────────────────
const currentUser = ref({ id: null, name: '', initial: '', role: '', email: '', foto: null })
const profilForm  = ref({ nama: '', email: '', telepon: '' })

const BASE_URL = 'http://127.0.0.1:8000'

// ==================== HELPER ====================
const todayDate = computed(() => new Date().toISOString().split('T')[0])

// Check-in minimal jam 13:00 WIB
const canCheckinNow = computed(() => {
  const now = new Date()
  const currentHour = now.getHours()
  const currentMinute = now.getMinutes()
  return currentHour > 13 || (currentHour === 13 && currentMinute >= 0)
})

const STANDARD_CHECKIN_HOUR = 13
const STANDARD_CHECKOUT_HOUR = 12
const DENDA_PER_JAM = 50000

function formatTanggal(tanggal) {
  if (!tanggal) return '-'
  const date = new Date(tanggal)
  return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

// ── LAPORAN STATE ──────────────────────────────
const filterLaporanStartDate = ref('')
const filterLaporanEndDate = ref('')
const laporanCurrentPage = ref(1)
const laporanItemsPerPage = ref(10)
const laporanData = ref([])
const checkoutAktualMap = ref({})

function hitungJamTerlambatDariAktual(jamCheckoutAktual, tglCheckOut) {
  if (!jamCheckoutAktual || !tglCheckOut) return { jamTerlambat: 0, denda: 0 }
  
  const batas = new Date(`${tglCheckOut}T12:00:00`)
  const [jamStr, menitStr] = jamCheckoutAktual.split(':')
  const jam = parseInt(jamStr)
  const menit = parseInt(menitStr) || 0
  
  const totalMenitLewat = (jam - 12) * 60 + menit
  if (totalMenitLewat <= 0) return { jamTerlambat: 0, denda: 0 }
  
  const jamTerlambat = Math.ceil(totalMenitLewat / 60)
  return { jamTerlambat, denda: jamTerlambat * DENDA_PER_JAM }
}

function loadLaporanData() {
  const checkoutDataList = reservations.value.filter(r => r.backendStatus === 'check_out')
  
  laporanData.value = checkoutDataList.map(r => {
    // Ambil data dari database (field sudah ada di response API)
    const jamCheckout = r.jam_checkout_aktual || null
    const jamTerlambatValue = r.jam_terlambat || 0
    const dendaValue = r.denda || 0
    
    return {
      id          : r.id,
      noPemesanan : r.noPemesanan,
      namaTamu    : r.tamu,
      tipeKamar   : r.nama_tipe_kamar || '-',
      tglCheckIn  : r.checkin,
      tglCheckOut : r.checkout,
      totalHarga  : r.total_harga || 0,
      jamCheckout : jamCheckout,
      jamTerlambat: jamTerlambatValue,
      denda       : dendaValue,
      grandTotal  : (r.total_harga || 0) + dendaValue
    }
  })
  
  applyLaporanFilter()
}

const laporanDataFiltered = ref([])

function applyLaporanFilter() {
  let filtered = [...laporanData.value]
  
  if (filterLaporanStartDate.value) {
    filtered = filtered.filter(item => item.tglCheckIn >= filterLaporanStartDate.value)
  }
  if (filterLaporanEndDate.value) {
    filtered = filtered.filter(item => item.tglCheckIn <= filterLaporanEndDate.value)
  }
  
  filtered.sort((a, b) => new Date(b.tglCheckIn) - new Date(a.tglCheckIn))
  
  laporanDataFiltered.value = filtered
  laporanCurrentPage.value = 1
}

function resetLaporanFilter() {
  filterLaporanStartDate.value = ''
  filterLaporanEndDate.value = ''
  applyLaporanFilter()
}

const laporanTotalPages = computed(() => Math.ceil(laporanDataFiltered.value.length / laporanItemsPerPage.value))

const laporanDataPaginated = computed(() => {
  const start = (laporanCurrentPage.value - 1) * laporanItemsPerPage.value
  const end = start + laporanItemsPerPage.value
  return laporanDataFiltered.value.slice(start, end)
})

function prevLaporanPage() {
  if (laporanCurrentPage.value > 1) laporanCurrentPage.value--
}

function nextLaporanPage() {
  if (laporanCurrentPage.value < laporanTotalPages.value) laporanCurrentPage.value++
}

const laporanStatistik = computed(() => {
  const data = laporanDataFiltered.value
  const totalTransaksi = data.length
  const totalPendapatan = data.reduce((sum, item) => sum + (item.totalHarga || 0), 0)
  const totalDenda = data.reduce((sum, item) => sum + (item.denda || 0), 0)
  const grandTotal = totalPendapatan + totalDenda
  
  return { totalTransaksi, totalPendapatan, totalDenda, grandTotal }
})

// ==================== STATUS MAPPING ====================
function statusResBadgeClass(status) {
  const statusMap = {
    'Baru': 'bg-yellow-100 text-yellow-700',
    'Check-in': 'bg-blue-100 text-blue-700',
    'Check-out': 'bg-purple-100 text-purple-700',
    'Menunggu Konfirmasi': 'bg-orange-100 text-orange-700',
    'Dikonfirmasi': 'bg-emerald-100 text-emerald-700',
    'Dibayar': 'bg-green-100 text-green-700',
    'Dibatalkan': 'bg-red-100 text-red-700'
  }
  return statusMap[status] || 'bg-gray-100 text-gray-600'
}

function statusCekBadgeClass(status) {
  const statusMap = {
    'baru': 'bg-yellow-100 text-yellow-700',
    'Menunggu Konfirmasi': 'bg-orange-100 text-orange-700',
    'Dikonfirmasi': 'bg-emerald-100 text-emerald-700',
    'Dibayar': 'bg-green-100 text-green-700',
    'check_in': 'bg-blue-100 text-blue-700',
    'check_out': 'bg-purple-100 text-purple-700',
    'dibatalkan': 'bg-red-100 text-red-700'
  }
  return statusMap[status] || 'bg-gray-100 text-gray-600'
}

function getDisplayStatus(backendStatus) {
  const map = {
    'baru': 'Baru',
    'Menunggu Konfirmasi': 'Menunggu Konfirmasi',
    'Dikonfirmasi': 'Dikonfirmasi',
    'Dibayar': 'Dibayar',
    'check_in': 'Check-in',
    'check_out': 'Check-out',
    'dibatalkan': 'Dibatalkan'
  }
  return map[backendStatus] || backendStatus
}

// ==================== API FUNCTIONS ====================

async function apiHapusPemesanan(id) {
  const token = localStorage.getItem('auth_token')
  if (!token) throw new Error('Token tidak ditemukan')
  
  const res = await fetch(`${BASE_URL}/api/pemesanan/${id}`, {
    method: 'DELETE',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    }
  })
  
  const json = await res.json()
  
  if (!res.ok) {
    if (res.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('current_user')
      window.location.href = '/'
      throw new Error('Sesi habis, silakan login kembali')
    }
    throw new Error(json.message ?? `Gagal menghapus pemesanan (HTTP ${res.status})`)
  }
  return json
}

async function apiUpdateStatus(id, status_pemesanan) {
  const validStatuses = ['baru', 'Menunggu Konfirmasi', 'Dikonfirmasi', 'Dibayar', 'check_in', 'check_out', 'dibatalkan']
  if (!validStatuses.includes(status_pemesanan)) {
    throw new Error(`Status "${status_pemesanan}" tidak valid. Gunakan: ${validStatuses.join(', ')}`)
  }

  const token = localStorage.getItem('auth_token')
  if (!token) throw new Error('Token tidak ditemukan')
  
  const res = await fetch(`${BASE_URL}/api/pemesanan/${id}/status`, {
    method: 'PUT',
    headers: {
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ status_pemesanan }),
  })
  
  const json = await res.json()
  
  if (!res.ok) {
    if (res.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('current_user')
      window.location.href = '/'
      throw new Error('Sesi habis, silakan login kembali')
    }
    if (res.status === 422 && json.errors) {
      const errorMessages = Object.values(json.errors).flat().join(', ')
      throw new Error(`Validasi gagal: ${errorMessages}`)
    }
    throw new Error(json.message ?? `Gagal update status (HTTP ${res.status})`)
  }
  return json
}

async function apiUpdateKamarStatus(id_kamar, status_kamar) {
  if (!id_kamar) return
  const token = localStorage.getItem('auth_token')
  if (!token) return
  try {
    await fetch(`${BASE_URL}/api/kamar/${id_kamar}/status`, {
      method: 'PUT',
      headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json', 'Content-Type': 'application/json' },
      body: JSON.stringify({ status_kamar }),
    })
  } catch (e) { console.warn('Gagal update status kamar:', e) }
}

function fotoUrl(path) {
  if (!path) return null
  if (path.startsWith('http')) return path
  if (path.startsWith('/storage')) return `${BASE_URL}${path}`
  return `${BASE_URL}/storage/${path}`
}

function getLocalUser() {
  try { return JSON.parse(localStorage.getItem('current_user') ?? '{}') } catch { return {} }
}

function fetchCurrentUser() {
  const u = getLocalUser()
  if (!u.id_user) return
  currentUser.value = {
    id      : u.id_user,
    name    : u.nama_user ?? '',
    initial : (u.nama_user ?? '?').charAt(0).toUpperCase(),
    role    : u.role      ?? 'resepsionis',
    email   : u.email     ?? '',
    foto    : fotoUrl(u.foto ?? null),
  }
  profilForm.value.nama    = u.nama_user ?? ''
  profilForm.value.email   = u.email     ?? ''
  profilForm.value.telepon = u.telepon   ?? ''
}

// ── NAVIGATION ───
const resepsionisNavItems = [
  { key: 'dashboard',    label: 'Dashboard',       icon: '📊' },
  { key: 'reservations', label: 'Data Pemesanan',  icon: '📅' },
  { key: 'laporan',      label: 'Laporan',         icon: '📋' },
  { key: 'profil',       label: 'Profil Saya',     icon: '👤' },
]

const activePage = ref('dashboard')

const pageTitle = computed(() => {
  const found = resepsionisNavItems.find(n => n.key === activePage.value)
  return found ? found.label : 'Dashboard'
})

// ── DROPDOWN TOPBAR ───────────────────────────
const showResepsionisDropdown = ref(false)

function handleLogout() {
  showResepsionisDropdown.value = false
  localStorage.removeItem('auth_token')
  localStorage.removeItem('current_user')
  window.location.href = '/'
}

// ── SEARCH ────────────────────────────────────
const searchQuery  = ref('')

// ── ROOMS DATA ────────────────────────────────
const rooms = ref([])

async function fetchKamar() {
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const headers = { 'Accept': 'application/json', ...(token ? { Authorization: `Bearer ${token}` } : {}) }

    // Panggil refresh-clean ke server — log hasilnya agar bisa debug via DevTools
    try {
      const cleanRes = await fetch(`${BASE_URL}/api/kamar/refresh-clean`, { method: 'POST', headers })
      const cleanJson = await cleanRes.json()
      console.log('[refresh-clean]', cleanJson)
    } catch (cleanErr) {
      console.warn('[refresh-clean] gagal — cek route api.php:', cleanErr.message)
    }

    const res = await fetch(`${BASE_URL}/api/kamar`, { headers })
    if (!res.ok) return
    const data = await res.json()
    const list = Array.isArray(data) ? data : (data.data ?? [])
    const sekarang = new Date()

    rooms.value = list.map(k => {
      let status = (k.status_kamar ?? 'tersedia').toLowerCase()
      const tersediaPada = k.tersedia_pada ?? null

      // FALLBACK CLIENT-SIDE: jika server belum mengupdate status kamar kotor,
      // frontend tetap anggap 'tersedia' jika tersedia_pada sudah terlewati
      if (status === 'kotor' && tersediaPada && new Date(tersediaPada) <= sekarang) {
        status = 'tersedia'
        // Kirim update ke server secara background agar DB sinkron
        apiUpdateKamarStatus(k.id_kamar, 'tersedia').catch(() => {})
      }

      return {
        id           : k.id_kamar,
        nomor        : k.nomor_kamar ?? `K-${k.id_kamar}`,
        status,
        id_tipe_kamar: k.id_tipe_kamar,
        nama_tipe    : k.tipe_kamar?.nama_tipe ?? '',
        tersedia_pada,
      }
    })
  } catch (e) { console.warn('fetchKamar error:', e) }
}

// ==================== FETCH TIPE KAMAR ====================
const tipeKamarList = ref([])

async function fetchTipeKamar() {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) return
    
    const res = await fetch(`${BASE_URL}/api/tipe-kamar`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    })
    
    if (!res.ok) return
    
    const json = await res.json()
    const list = json.data ?? []
    tipeKamarList.value = list.map(tk => ({
      id: tk.id_tipe_kamar,
      nama: tk.nama_tipe_kamar,
      harga: tk.harga
    }))
  } catch (e) {
    console.warn('fetchTipeKamar error:', e)
  }
}

function getTipeKamarClass(namaTipe) {
  if (!namaTipe) return 'bg-gray-100 text-gray-600'
  
  const tipeMap = {
    'Standar': 'bg-blue-100 text-blue-700',
    'Deluxe': 'bg-purple-100 text-purple-700',
    'Suite': 'bg-amber-100 text-amber-700',
    'superior': 'bg-emerald-100 text-emerald-700'
  }
  
  for (const [key, className] of Object.entries(tipeMap)) {
    if (namaTipe.toLowerCase().includes(key.toLowerCase())) {
      return className
    }
  }
  
  return 'bg-indigo-100 text-indigo-700'
}

// ── JAM REAL-TIME ─────────────────────────────
function updateJam() {
  const el = document.getElementById('jam-sekarang')
  if (el) el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })
}

// Hitung sisa waktu pembersihan kamar kotor (countdown)
function kotorCountdown(tersediaPada) {
  if (!tersediaPada) return ''
  const selisihMs = new Date(tersediaPada) - new Date()
  if (selisihMs <= 0) return 'Segera tersedia'
  const menitSisa = Math.ceil(selisihMs / 60000)
  if (menitSisa >= 60) {
    const jam  = Math.floor(menitSisa / 60)
    const mnt  = menitSisa % 60
    return `${jam}j ${mnt}m lagi`
  }
  return `${menitSisa} menit lagi`
}
let jamInterval = null

// ── RESERVATIONS ──────────────────────────────
const reservations    = ref([])
const loadingReservasi = ref(false)
const errorReservasi   = ref('')

async function fetchPemesanan() {
  loadingReservasi.value = true
  errorReservasi.value   = ''
  try {
    const token = localStorage.getItem('auth_token')
    
    if (!token) {
      throw new Error('Token tidak ditemukan. Silakan login kembali.')
    }
    
    const res = await fetch(`${BASE_URL}/api/pemesanan`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })
    
    if (res.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('current_user')
      window.location.href = '/'
      throw new Error('Sesi Anda telah berakhir. Silakan login kembali.')
    }
    
    if (!res.ok) throw new Error(`HTTP ${res.status}: ${res.statusText}`)
    
    const json = await res.json()
    
    if (!json.success) {
      throw new Error(json.message || 'Gagal memuat data')
    }
    
    const data = json.data ?? []
    
    await fetchTipeKamar()
    
    const tipeKamarMap = {}
    tipeKamarList.value.forEach(tk => {
      tipeKamarMap[tk.id] = tk.nama
    })
    
    reservations.value = data.map(item => {
      let displayStatus = ''
      switch(item.status_pemesanan) {
        case 'baru': displayStatus = 'Baru'; break
        case 'Menunggu Konfirmasi': displayStatus = 'Menunggu Konfirmasi'; break
        case 'Dikonfirmasi': displayStatus = 'Dikonfirmasi'; break
        case 'Dibayar': displayStatus = 'Dibayar'; break
        case 'check_in': displayStatus = 'Check-in'; break
        case 'check_out': displayStatus = 'Check-out'; break
        case 'dibatalkan': displayStatus = 'Dibatalkan'; break
        default: displayStatus = item.status_pemesanan || 'Baru'
      }
      
      let namaTipeKamar = '-'
      if (item.id_tipe_kamar && tipeKamarMap[item.id_tipe_kamar]) {
        namaTipeKamar = tipeKamarMap[item.id_tipe_kamar]
      }
      
      return {
        id          : item.id_pemesanan,
        noPemesanan : item.nomor_pemesanan ?? `RSV-${item.id_pemesanan}`,
        tamu        : item.nama_pemesan ?? '-',
        email       : item.email_pemesan ?? '-',
        checkin     : item.tgl_check_in ?? '-',
        checkout    : item.tgl_check_out ?? '-',
        status      : displayStatus,
        backendStatus: item.status_pemesanan ?? 'baru',
        total_harga : item.total_harga ?? 0,
        metode_pembayaran: item.metode_pembayaran ?? 'transfer',
        bukti_transfer: item.bukti_transfer ?? null,
        id_kamar      : item.id_kamar ?? null,
        id_tipe_kamar : item.id_tipe_kamar ?? null,
        nomor_kamar   : item.nomor_kamar ?? null,
        nama_tipe_kamar: namaTipeKamar,
        jam_checkout_aktual: item.jam_checkout_aktual ?? null,
        jam_terlambat: item.jam_terlambat ?? 0,
        denda: item.denda ?? 0
      }
    })
    
    loadLaporanData()
    
  } catch (err) {
    errorReservasi.value = err.message || 'Gagal memuat data pemesanan.'
    console.error('Fetch pemesanan error:', err)
  } finally {
    loadingReservasi.value = false
  }
}

// ── COMPUTED: Pisahkan reservasi aktif & check-out ────
const activeReservations = computed(() =>
  reservations.value.filter(r => 
    r.backendStatus !== 'check_out' && 
    r.backendStatus !== 'dibatalkan'
  )
)

const checkoutReservations = computed(() =>
  reservations.value.filter(r => r.backendStatus === 'check_out')
)

// ── RESERVATION FILTERS ───────────────────────
const filterNamaTamu         = ref('')
const filterCheckin          = ref('')
const filterReservationStatus = ref('')

const filteredReservations = computed(() =>
  activeReservations.value.filter(r => {
    const matchNama   = !filterNamaTamu.value || r.tamu.toLowerCase().includes(filterNamaTamu.value.toLowerCase())
    const matchDate   = !filterCheckin.value || r.checkin === filterCheckin.value
    const matchStatus = !filterReservationStatus.value || r.status === filterReservationStatus.value
    return matchNama && matchDate && matchStatus
  })
)

// ── DETAIL MODAL UNTUK VERIFIKASI ─────────────
const showDetailModal = ref(false)
const selectedReservation = ref(null)
const verifikasiLoading = ref(false)
const detailError = ref('')
const showVerifikasiModal = ref(false)

// ── CHECK-IN DARI DETAIL MODAL ────────────────
const showCheckinFromDetailModal = ref(false)
const selectedKamarId = ref(null)
const kamarTersedia = ref([])
const loadingKamarCheckin = ref(false)
const checkinLoading = ref(false)
const checkinError = ref('')
const checkinSuccess = ref('')

// ── CHECKOUT MODAL ────────────────────────────
const showCheckoutModal = ref(false)
const checkoutData = ref(null)
const checkoutLoading = ref(false)
const checkoutError = ref('')
const checkoutSuccess = ref('')
const actualCheckoutTime = ref('')
const jamTerlambat = ref(0)
const denda = ref(0)

// ── MODAL PEMBAYARAN DENDA ────────────────────
const showPembayaranDendaModal = ref(false)
const uangDiterima = ref('')
const kembalian = ref(0)
const dendaPembayaranError = ref('')

const nominalCepat = computed(() => {
  const total = denda.value
  const candidates = [50000, 100000, 200000, 500000, 1000000, 2000000]
  const above = candidates.filter(n => n >= total)
  const rounded = Math.ceil(total / 100000) * 100000
  const set = new Set([rounded, ...above])
  return [...set].sort((a, b) => a - b).slice(0, 4)
})

function hitungKembalian() {
  kembalian.value = Number(uangDiterima.value || 0) - denda.value
}

function batalPembayaranDenda() {
  showPembayaranDendaModal.value = false
  showCheckoutModal.value = true
}

async function konfirmasiPembayaranDenda() {
  dendaPembayaranError.value = ''
  if (Number(uangDiterima.value) < denda.value) {
    dendaPembayaranError.value = 'Uang yang diterima tidak mencukupi jumlah denda.'
    return
  }
  await eksekusiCheckout()
}

function hitungDenda() {
  if (!actualCheckoutTime.value || !checkoutData.value) {
    jamTerlambat.value = 0
    denda.value = 0
    return
  }

  const [jamStr, menitStr] = actualCheckoutTime.value.split(':')
  const jam = parseInt(jamStr)
  const menit = parseInt(menitStr) || 0

  const tglCheckoutDijadwalkan = checkoutData.value.tgl_check_out
  const batasCheckout = new Date(`${tglCheckoutDijadwalkan}T12:00:00`)
  const hariIni = new Date().toISOString().split('T')[0]
  const waktuAktualCheckout = new Date(`${hariIni}T${actualCheckoutTime.value}:00`)

  const selisihMs = waktuAktualCheckout - batasCheckout

  if (selisihMs <= 0) {
    jamTerlambat.value = 0
    denda.value = 0
    return
  }

  const totalMenitTerlambat = Math.floor(selisihMs / (1000 * 60))
  const totalJamTerlambat = Math.ceil(totalMenitTerlambat / 60)

  jamTerlambat.value = totalJamTerlambat
  denda.value = totalJamTerlambat * DENDA_PER_JAM
}

function openDetailModal(reservation) {
  selectedReservation.value = { ...reservation }
  showDetailModal.value = true
  detailError.value = ''
}

function openCheckoutFromReservation(reservation) {
  checkoutData.value = {
    id_pemesanan: reservation.id,
    nomor_pemesanan: reservation.noPemesanan,
    nama_pemesan: reservation.tamu,
    tgl_check_in: reservation.checkin,
    tgl_check_out: reservation.checkout,
    total_harga: reservation.total_harga || 0,
    status_pemesanan: reservation.backendStatus,
    id_kamar: reservation.id_kamar ?? null
  }
  const now = new Date()
  const hh = now.getHours().toString().padStart(2, '0')
  const mm = now.getMinutes().toString().padStart(2, '0')
  actualCheckoutTime.value = hh + ':' + mm
  checkoutError.value = ''
  checkoutSuccess.value = ''
  showCheckoutModal.value = true
  hitungDenda()
}

function closeDetailModal() {
  showDetailModal.value = false
  selectedReservation.value = null
  selectedKamarId.value = null
  kamarTersedia.value = []
  checkinError.value = ''
  checkinSuccess.value = ''
}

async function hapusPemesanan(r) {
  if (!confirm(`Hapus pemesanan ${r.noPemesanan} atas nama ${r.tamu}? Data akan dihapus permanen dan tidak dapat dikembalikan!`)) return
  
  try {
    await apiHapusPemesanan(r.id)
    
    if (r.backendStatus === 'check_in' && r.id_kamar) {
      await apiUpdateKamarStatus(r.id_kamar, 'tersedia')
      await fetchKamar()
    }
    
    showToast(`✅ Pemesanan ${r.noPemesanan} telah dihapus permanen`)
    
    closeDetailModal()
    await fetchPemesanan()
    
  } catch (err) {
    showToast('❌ Gagal menghapus: ' + err.message)
  }
}

async function confirmAndChangeToPaid() {
  if (!selectedReservation.value) return
  
  verifikasiLoading.value = true
  detailError.value = ''
  
  try {
    await apiUpdateStatus(selectedReservation.value.id, 'Dibayar')
    
    selectedReservation.value.status = 'Dibayar'
    selectedReservation.value.backendStatus = 'Dibayar'
    
    await fetchPemesanan()
    
    showToast(`✅ Pemesanan ${selectedReservation.value.noPemesanan} berhasil diverifikasi - status: Dibayar`)
    
  } catch (err) {
    detailError.value = err.message
    showToast('❌ Gagal verifikasi: ' + err.message)
  } finally {
    verifikasiLoading.value = false
  }
}

async function prosesCheckinDariDetail() {
  if (!selectedReservation.value) return
  
  await loadAvailableRooms()
  
  if (kamarTersedia.value.length === 0) {
    checkinError.value = 'Tidak ada kamar tersedia untuk tipe yang dipesan.'
    return
  }
  
  showCheckinFromDetailModal.value = true
}

async function loadAvailableRooms() {
  kamarTersedia.value = []
  loadingKamarCheckin.value = true
  
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/kamar`, {
      headers: { 'Accept': 'application/json', 'Authorization': `Bearer ${token}` }
    })
    if (!res.ok) return
    
    const data = await res.json()
    const list = Array.isArray(data) ? data : (data.data ?? [])
    
    const idTipeKamar = selectedReservation.value?.id_tipe_kamar
    
    kamarTersedia.value = list
      .filter(k => {
        const statusOk = (k.status_kamar ?? '').toLowerCase().trim() === 'tersedia'
        if (!statusOk) return false
        if (idTipeKamar) return String(k.id_tipe_kamar) === String(idTipeKamar)
        return true
      })
      .map(k => ({
        id_kamar: k.id_kamar,
        nomor_kamar: k.nomor_kamar,
        lantai: k.lantai,
        nama_tipe: k.tipe_kamar?.nama_tipe ?? ''
      }))
      
  } catch (e) {
    console.warn('loadAvailableRooms error:', e)
  } finally {
    loadingKamarCheckin.value = false
  }
}

async function prosesCheckinFromDetail() {
  if (!selectedReservation.value) return
  if (!selectedKamarId.value) {
    checkinError.value = 'Pilih nomor kamar terlebih dahulu'
    return
  }
  if (!canCheckinNow.value) {
    checkinError.value = '⏰ Check-in belum bisa diproses. Check-in paling cepat jam 13:00 WIB.'
    return
  }
  
  checkinLoading.value = true
  checkinError.value = ''
  checkinSuccess.value = ''
  
  try {
    await apiUpdateStatus(selectedReservation.value.id, 'check_in')
    await apiUpdateKamarStatus(selectedKamarId.value, 'terisi')
    
    checkinSuccess.value = '✅ Check-in berhasil! Tamu dapat masuk ke kamar.'
    
    await fetchPemesanan()
    await fetchKamar()
    
    setTimeout(() => {
      showCheckinFromDetailModal.value = false
      closeDetailModal()
      showToast(`✅ Check-in #${selectedReservation.value.noPemesanan} berhasil`)
    }, 1500)
    
  } catch (err) {
    checkinError.value = err.message
  } finally {
    checkinLoading.value = false
  }
}

async function terimaVerifikasi() {
  if (!selectedReservation.value) return
  verifikasiLoading.value = true
  try {
    await apiUpdateStatus(selectedReservation.value.id, 'Dibayar')
    showToast(`✅ Pemesanan ${selectedReservation.value.noPemesanan} berhasil diverifikasi — status: Dibayar`)
    await fetchPemesanan()
    closeDetailModal()
  } catch (err) {
    showToast('❌ Gagal verifikasi: ' + err.message)
  } finally {
    verifikasiLoading.value = false
    showVerifikasiModal.value = false
  }
}

async function tolakVerifikasi() {
  if (!selectedReservation.value) return
  verifikasiLoading.value = true
  try {
    await apiUpdateStatus(selectedReservation.value.id, 'dibatalkan')
    
    if (selectedReservation.value.backendStatus === 'check_in' && selectedReservation.value.id_kamar) {
      await apiUpdateKamarStatus(selectedReservation.value.id_kamar, 'tersedia')
      await fetchKamar()
    }
    
    showToast(`❌ Pemesanan ${selectedReservation.value.noPemesanan} dibatalkan`)
    closeDetailModal()
    await fetchPemesanan()
    
  } catch (err) {
    showToast('❌ Gagal membatalkan: ' + err.message)
  } finally {
    verifikasiLoading.value = false
    showVerifikasiModal.value = false
  }
}

async function prosesCheckout() {
  if (!checkoutData.value) return
  if (!actualCheckoutTime.value) { 
    checkoutError.value = 'Masukkan jam check-out aktual'
    return 
  }
  // Jika ada denda, arahkan ke modal pembayaran dulu
  if (denda.value > 0) {
    handleCheckoutLanjut()
    return
  }
  await eksekusiCheckout()
}

function handleCheckoutLanjut() {
  if (!actualCheckoutTime.value) {
    checkoutError.value = 'Masukkan jam check-out aktual'
    return
  }
  if (denda.value > 0) {
    // Buka modal pembayaran denda
    uangDiterima.value = ''
    kembalian.value = 0
    dendaPembayaranError.value = ''
    showCheckoutModal.value = false
    showPembayaranDendaModal.value = true
  } else {
    eksekusiCheckout()
  }
}

async function eksekusiCheckout() {
  if (!checkoutData.value) return
  if (!actualCheckoutTime.value) { 
    checkoutError.value = 'Masukkan jam check-out aktual'
    return 
  }
  
  checkoutLoading.value = true
  checkoutError.value = ''
  dendaPembayaranError.value = ''
  
  try {
    const totalBayar = checkoutData.value.total_harga + denda.value
    
    await apiUpdateStatus(checkoutData.value.id_pemesanan, 'check_out')
    
    // FITUR: Setelah check-out, kamar masuk status 'kotor' (bukan langsung 'tersedia')
    // Kamar baru bisa dipesan kembali setelah 1 jam (waktu pembersihan)
    if (checkoutData.value.id_kamar) {
      await apiUpdateKamarStatus(checkoutData.value.id_kamar, 'kotor')
    }

    // SIMPAN DATA CHECKOUT KE DATABASE
    const token = localStorage.getItem('auth_token')
    const updateCheckoutRes = await fetch(`${BASE_URL}/api/pemesanan/${checkoutData.value.id_pemesanan}/checkout`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        jam_checkout_aktual: actualCheckoutTime.value,
        jam_terlambat: jamTerlambat.value,
        denda: denda.value
      })
    })
    
    if (!updateCheckoutRes.ok) {
      const errorJson = await updateCheckoutRes.json()
      throw new Error(errorJson.message || 'Gagal menyimpan data checkout')
    }

    checkoutAktualMap.value[checkoutData.value.id_pemesanan] = {
      jamCheckoutAktual: actualCheckoutTime.value,
      jamTerlambat: jamTerlambat.value,
      denda: denda.value
    }
    
    if (denda.value > 0) {
      checkoutSuccess.value = `✅ Check-out berhasil! Denda keterlambatan: ${formatRupiahCek(denda.value)}. Total dibayar: ${formatRupiahCek(totalBayar)}`
    } else {
      checkoutSuccess.value = `✅ Check-out berhasil! Tepat waktu.`
    }
    
    await fetchPemesanan()
    await fetchKamar()
    
    const nomorPemesanan = checkoutData.value.nomor_pemesanan
    setTimeout(() => {
      showCheckoutModal.value = false
      showPembayaranDendaModal.value = false
      showToast(`🚪 Check-out #${nomorPemesanan} berhasil — Kamar sedang dibersihkan (1 jam)`)
      setTimeout(() => { activePage.value = 'laporan' }, 1000)
    }, 1500)
    
  } catch (err) {
    checkoutError.value = err.message
    dendaPembayaranError.value = err.message
    console.error('Checkout error:', err)
  } finally {
    checkoutLoading.value = false
  }
}

// ==================== SCANNER FISIK (USB/Barcode) ====================
const physicalScannerInput = ref(null)
const physicalScanValue = ref('')
const isPhysicalScannerActive = ref(false)

function focusPhysicalScanner() {
  if (physicalScannerInput.value) {
    physicalScannerInput.value.focus()
    isPhysicalScannerActive.value = true
    showToast('🔌 Scanner USB aktif, silakan scan barcode/QR')
    
    setTimeout(() => {
      if (isPhysicalScannerActive.value) {
        isPhysicalScannerActive.value = false
        showToast('⏰ Scanner USB non-aktif, klik tombol lagi untuk mengaktifkan')
      }
    }, 10000)
  }
}

async function processPhysicalScan() {
  const scannedCode = physicalScanValue.value.trim()
  if (!scannedCode) return
  
  physicalScanValue.value = ''
  isPhysicalScannerActive.value = false
  
  await processScannedCode(scannedCode)
}

// ==================== SCANNER KAMERA (Webcam) ====================
const showCameraModal = ref(false)
let html5QrCode = null
let isScannerActive = ref(false)
const scanLoading = ref(false)
const scanError = ref('')
const scanResult = ref(null)
const confirmPaymentLoading = ref(false)

function openCameraScanner() {
  showCameraModal.value = true
  scanError.value = ''
  scanResult.value = null
  scanLoading.value = false
  isScannerActive.value = false
  
  setTimeout(() => {
    startCameraScanner()
  }, 500)
}

async function startCameraScanner() {
  const scannerContainer = document.getElementById('qr-reader')
  
  if (!scannerContainer) {
    scanError.value = 'Terjadi kesalahan, coba lagi'
    return
  }
  
  if (html5QrCode && isScannerActive.value) {
    try {
      await html5QrCode.stop()
      await html5QrCode.clear()
    } catch (e) {}
    html5QrCode = null
    isScannerActive.value = false
  }
  
  html5QrCode = new Html5Qrcode('qr-reader')
  
  try {
    await html5QrCode.start(
      { facingMode: 'environment' },
      { fps: 10, qrbox: { width: 250, height: 250 } },
      (decodedText) => {
        if (!scanLoading.value && isScannerActive.value) {
          stopCameraScanner()
          console.log("[SCAN DEBUG] Raw decoded text:", decodedText)
          processScannedCode(decodedText)
        }
      },
      (errorMessage) => {}
    )
    isScannerActive.value = true
  } catch (err) {
    scanError.value = 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.'
    isScannerActive.value = false
  }
}

async function stopCameraScanner() {
  if (html5QrCode && isScannerActive.value) {
    try {
      await html5QrCode.stop()
      await html5QrCode.clear()
    } catch (e) {}
    html5QrCode = null
    isScannerActive.value = false
  }
}

function closeCameraScanner() {
  stopCameraScanner()
  showCameraModal.value = false
  scanResult.value = null
  scanError.value = ''
  scanLoading.value = false
  isScannerActive.value = false
}

async function processScannedCode(scannedCode) {
  scanLoading.value = true
  scanError.value = ''
  
  try {
    let nomorPemesanan = ''
    
    const raw = (scannedCode ?? '').trim()

    // 1. Format pipe dari detail.vue: GRANDHOTEL|INV20260424XXXXX|tgl_in|tgl_out
    if (!nomorPemesanan && raw.startsWith('GRANDHOTEL|')) {
      const parts = raw.split('|')
      if (parts[1]) nomorPemesanan = parts[1].trim().toUpperCase()
    }

    // 2. Parse JSON (jika QR berisi JSON object)
    if (!nomorPemesanan) {
      try {
        const parsed = JSON.parse(raw)
        if (parsed?.nomor_pemesanan) nomorPemesanan = parsed.nomor_pemesanan
        else if (parsed?.data?.nomor_pemesanan) nomorPemesanan = parsed.data.nomor_pemesanan
      } catch (_) {}
    }

    // 3. Parse URL query string
    if (!nomorPemesanan && raw.includes('://')) {
      try {
        const url = new URL(raw)
        nomorPemesanan = url.searchParams.get('nomor_pemesanan') || url.searchParams.get('nomor') || url.searchParams.get('invoice') || ''
      } catch (_) {}
    }

    // 4. Regex INV langsung (INV20260424XXXXX) atau INV- (INV-xxx)
    if (!nomorPemesanan) {
      const invMatch = raw.match(/\bINV[-]?[A-Z0-9]{6,}\b/i)
      if (invMatch) nomorPemesanan = invMatch[0].toUpperCase()
    }

    // 5. Format lain: BOOK-, RSV-, HOTEL-, dll
    if (!nomorPemesanan) {
      const bookingMatch = raw.match(/\b(BOOK-|RSV-|HOTEL-|GRANDHOTEL)[A-Z0-9\\-]+/i)
      if (bookingMatch) nomorPemesanan = bookingMatch[0].toUpperCase()
    }

    if (!nomorPemesanan) throw new Error('QR/Barcode tidak valid. Tidak ditemukan nomor pemesanan.')
    
    const token = localStorage.getItem('auth_token')
    const res = await fetch(`${BASE_URL}/api/pemesanan/cek`, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ nomor_pemesanan: nomorPemesanan, email_pemesan: '' }),
    })
    
    const json = await res.json()
    if (!res.ok) throw new Error(json.message ?? 'Pemesanan tidak ditemukan')
    
    const result = json.data ?? json
    scanResult.value = result
    
    const status = result.status_pemesanan
    const foundRes = reservations.value.find(r => r.noPemesanan === result.nomor_pemesanan)

    if (status === 'dibatalkan') {
      // Pemesanan dibatalkan — tidak bisa diproses
      scanError.value = `❌ Pemesanan ${result.nomor_pemesanan} telah dibatalkan dan tidak dapat diproses.`

    } else if (status === 'check_in') {
      // Sudah check-in — buka modal detail untuk checkout
      if (foundRes) {
        closeCameraScanner()
        openDetailModal(foundRes)
      } else {
        scanError.value = `ℹ️ Tamu ${result.nama_pemesan} sudah check-in. Data tidak ditemukan di daftar aktif.`
      }

    } else if (status === 'check_out') {
      // Sudah check-out
      scanError.value = `ℹ️ Pemesanan ${result.nomor_pemesanan} sudah selesai (check-out).`

    } else if (status === 'Menunggu Konfirmasi') {
      // Belum dikonfirmasi — buka detail untuk verifikasi
      if (foundRes) {
        closeCameraScanner()
        openDetailModal(foundRes)
      } else {
        scanError.value = `⏳ Pemesanan ${result.nomor_pemesanan} menunggu konfirmasi pembayaran.`
      }

    } else if (status === 'Dibayar' || status === 'Dikonfirmasi') {
      // Siap check-in — buka modal detail dengan opsi check-in
      if (foundRes) {
        closeCameraScanner()
        selectedReservation.value = { ...foundRes }
        openDetailModal(foundRes)
      } else {
        scanError.value = `⚠️ Pemesanan ditemukan (${status}) tapi tidak ada di daftar aktif. Coba refresh halaman.`
      }

    } else {
      // Status lain (baru, Menunggu Pembayaran, dll)
      scanError.value = `⚠️ Pemesanan ${result.nomor_pemesanan} belum siap check-in. Status: ${status}`
    }
    
    
  } catch (err) {
    scanError.value = err.message
    scanResult.value = null
  } finally {
    scanLoading.value = false
  }
}

async function confirmPaymentById(id_pemesanan, nomor_pemesanan) {
  confirmPaymentLoading.value = true
  
  try {
    const token = localStorage.getItem('auth_token')
    
    const res = await fetch(`${BASE_URL}/api/pemesanan/${id_pemesanan}/status`, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ status_pemesanan: 'Dibayar' })
    })
    
    const json = await res.json()
    if (!res.ok) throw new Error(json.message || 'Gagal mengkonfirmasi pembayaran')
    
    showToast(`✅ Pembayaran untuk ${nomor_pemesanan} berhasil dikonfirmasi!`)
    
    if (scanResult.value && scanResult.value.id_pemesanan === id_pemesanan) {
      scanResult.value.status_pemesanan = 'Dibayar'
    }
    
    await fetchPemesanan()
    
    if (showCameraModal.value) {
      setTimeout(() => { closeCameraScanner() }, 2000)
    }
    
  } catch (err) {
    showToast('❌ Gagal: ' + err.message)
    if (scanError.value) scanError.value = err.message
  } finally {
    confirmPaymentLoading.value = false
  }
}

async function confirmPaymentDirect(id_pemesanan, nomor_pemesanan) {
  await confirmPaymentById(id_pemesanan, nomor_pemesanan)
}

async function confirmPaymentFromScan() {
  if (!scanResult.value) return
  await confirmPaymentById(scanResult.value.id_pemesanan, scanResult.value.nomor_pemesanan)
}

function openCheckinFromScan() {
  if (!scanResult.value) return
  selectedReservation.value = {
    id: scanResult.value.id_pemesanan,
    noPemesanan: scanResult.value.nomor_pemesanan,
    tamu: scanResult.value.nama_pemesan,
    email: scanResult.value.email_pemesan,
    checkin: scanResult.value.tgl_check_in,
    checkout: scanResult.value.tgl_check_out,
    status: getDisplayStatus(scanResult.value.status_pemesanan),
    backendStatus: scanResult.value.status_pemesanan,
    total_harga: scanResult.value.total_harga,
    metode_pembayaran: scanResult.value.metode_pembayaran || 'transfer',
    bukti_transfer: scanResult.value.bukti_transfer,
    id_kamar: null,
    id_tipe_kamar: scanResult.value.id_tipe_kamar ?? null
  }
  prosesCheckinDariDetail()
  closeCameraScanner()
}

function formatRupiahCek(val) {
  if (!val && val !== 0) return 'Rp -'
  return 'Rp ' + Number(val).toLocaleString('id-ID')
}

// ── TOAST ─────────────────────────────────────
const toastMsg = ref('')
let toastTimer = null
function showToast(msg, duration = 3000) {
  toastMsg.value = msg
  clearTimeout(toastTimer)
  toastTimer = setTimeout(() => { toastMsg.value = '' }, duration)
  return toastTimer
}

// ── PROFIL ────────────────────────────────────
const fotoFile      = ref(null)
const fotoPreview   = ref(null)
const uploadingFoto = ref(false)

function onFotoChange(event) {
  const file = event.target.files[0]
  if (!file) return
  fotoFile.value    = file
  fotoPreview.value = URL.createObjectURL(file)
}

async function uploadFoto() {
  if (!fotoFile.value) return
  uploadingFoto.value = true
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) throw new Error('Token tidak ditemukan')
    
    const formData = new FormData()
    formData.append('foto_file', fotoFile.value)

    const res = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
      body: formData
    })
    const json = await res.json()
    if (!json.success) throw new Error(json.message ?? 'Gagal upload foto')

    currentUser.value.foto = fotoUrl(json.data.foto)
    const stored = JSON.parse(localStorage.getItem('current_user') ?? '{}')
    stored.foto = json.data.foto
    localStorage.setItem('current_user', JSON.stringify(stored))

    fotoFile.value    = null
    fotoPreview.value = null
    showToast('Foto profil berhasil diperbarui!')
  } catch (err) {
    showToast('Gagal upload foto: ' + err.message)
  } finally {
    uploadingFoto.value = false
  }
}

const passwordForm = ref({ lama: '', baru: '', konfirmasi: '' })

async function simpanProfil() {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) throw new Error('Token tidak ditemukan')
    
    const formData = new FormData()
    formData.append('nama_user', profilForm.value.nama)
    formData.append('email',     profilForm.value.email)

    const res = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
      body: formData
    })
    const json = await res.json()
    if (!json.success) throw new Error(json.message ?? 'Gagal simpan')

    currentUser.value.name    = profilForm.value.nama
    currentUser.value.initial = profilForm.value.nama.charAt(0).toUpperCase()
    currentUser.value.email   = profilForm.value.email

    const stored = JSON.parse(localStorage.getItem('current_user') ?? '{}')
    stored.nama_user = profilForm.value.nama
    stored.email     = profilForm.value.email
    localStorage.setItem('current_user', JSON.stringify(stored))

    showToast('Profil berhasil disimpan!')
  } catch (err) {
    showToast('Gagal simpan: ' + err.message)
  }
}

async function gantiPassword() {
  if (passwordForm.value.baru !== passwordForm.value.konfirmasi) {
    showToast('Password baru dan konfirmasi tidak cocok')
    return
  }
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) throw new Error('Token tidak ditemukan')
    
    const formData = new FormData()
    formData.append('password_lama', passwordForm.value.lama)
    formData.append('password',      passwordForm.value.baru)

    const res = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
      body: formData
    })
    const json = await res.json()
    if (!json.success) throw new Error(json.message ?? 'Gagal ganti password')

    passwordForm.value = { lama: '', baru: '', konfirmasi: '' }
    showToast('Password berhasil diperbarui!')
  } catch (err) {
    showToast('Gagal: ' + err.message)
  }
}

function downloadLaporan() {
  const today = todayDate.value
  const checkinHariIni  = reservations.value.filter(r => r.checkin === today && r.backendStatus !== 'dibatalkan' && r.backendStatus !== 'check_out')
  const checkoutHariIni = checkoutReservations.value.filter(r => r.checkout === today)

  const lines = [
    `LAPORAN HARIAN CHECK-IN / CHECK-OUT`,
    `Grand Hotel & Resort`,
    `Tanggal: ${today}`,
    `Dibuat oleh: ${currentUser.value.name} (${currentUser.value.role})`,
    ``,
    `═══════════════════════════════════════════`,
    `TAMU CHECK-IN (${checkinHariIni.length} tamu)`,
    `═══════════════════════════════════════════`,
    `No.Pemesanan  | Nama Tamu            | Check-out  | Status`,
    `─────────────────────────────────────────────────────────────`,
    ...checkinHariIni.map(r =>
      `${r.noPemesanan.padEnd(13)} | ${r.tamu.padEnd(20)} | ${r.checkout}   | ${r.status}`
    ),
    ``,
    `═══════════════════════════════════════════`,
    `TAMU CHECK-OUT (${checkoutHariIni.length} tamu)`,
    `═══════════════════════════════════════════`,
    `No.Pemesanan  | Nama Tamu            | Check-in   | Status`,
    `─────────────────────────────────────────────────────────────`,
    ...checkoutHariIni.map(r =>
      `${r.noPemesanan.padEnd(13)} | ${r.tamu.padEnd(20)} | ${r.checkin}   | ${r.status}`
    ),
    ``,
    `─────────────────────────────────────────────────────────────`,
    `Total Check-in hari ini : ${checkinHariIni.length} tamu`,
    `Total Check-out hari ini: ${checkoutHariIni.length} tamu`,
  ]

  const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' })
  const url  = URL.createObjectURL(blob)
  const a    = document.createElement('a')
  a.href     = url
  a.download = `laporan-harian-${today}.txt`
  a.click()
  URL.revokeObjectURL(url)
  showToast('Laporan berhasil diunduh!')
}

function downloadLaporanCheckoutExcel() {
  const data = laporanDataFiltered.value
  const today = todayDate.value

  const lines = [
    `LAPORAN CHECK-OUT — GRAND HOTEL & RESORT`,
    `Dicetak: ${today}`,
    `Dibuat oleh: ${currentUser.value.name} (${currentUser.value.role})`,
    `Aturan: Check-in mulai 13:00 WIB | Check-out standar 12:00 WIB | Denda Rp 50.000/jam (dibulatkan ke atas)`,
    filterLaporanStartDate.value ? `Filter tanggal mulai: ${filterLaporanStartDate.value}` : `Semua tanggal`,
    filterLaporanEndDate.value ? `Filter tanggal selesai: ${filterLaporanEndDate.value}` : ``,
    ``,
    `══════════════════════════════════════════════════════════════════════════════════════════════════════════════════════`,
    `No.Pemesanan  | Nama Tamu            | Tipe Kamar    | Check-in    | Check-out   | Jam Aktual | Total Harga  | Jam Terlambat | Denda        | Grand Total`,
    `══════════════════════════════════════════════════════════════════════════════════════════════════════════════════════`,
    ...data.map(item => {
      const noPemesanan = (item.noPemesanan || '').padEnd(13)
      const namaTamu = (item.namaTamu || '').padEnd(20)
      const tipeKamar = (item.tipeKamar || '-').padEnd(13)
      const tglCheckIn = (item.tglCheckIn || '-').padEnd(11)
      const tglCheckOut = (item.tglCheckOut || '-').padEnd(11)
      const jamAktual = (item.jamCheckout && item.jamCheckout !== '12:00' ? item.jamCheckout + ' WIB' : '-').padEnd(10)
      const totalHarga = formatRupiahCek(item.totalHarga).padEnd(13)
      const jamTerlambatStr = (item.jamTerlambat > 0 ? item.jamTerlambat + ' jam' : '-').padEnd(13)
      const dendaStr = (item.denda > 0 ? formatRupiahCek(item.denda) : '-').padEnd(12)
      const grandTotal = formatRupiahCek(item.grandTotal)
      
      return `${noPemesanan} | ${namaTamu} | ${tipeKamar} | ${tglCheckIn} | ${tglCheckOut} | ${jamAktual} | ${totalHarga} | ${jamTerlambatStr} | ${dendaStr} | ${grandTotal}`
    }),
    ``,
    `──────────────────────────────────────────────────────────────────────────────────────────────────────────────────────`,
    `Total Transaksi  : ${laporanStatistik.value.totalTransaksi}`,
    `Total Pendapatan : ${formatRupiahCek(laporanStatistik.value.totalPendapatan)}`,
    `Total Denda      : ${formatRupiahCek(laporanStatistik.value.totalDenda)}`,
    `Grand Total      : ${formatRupiahCek(laporanStatistik.value.grandTotal)}`,
  ]

  const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' })
  const url  = URL.createObjectURL(blob)
  const a    = document.createElement('a')
  a.href     = url
  a.download = `laporan-checkout-${today}.txt`
  a.click()
  URL.revokeObjectURL(url)
  showToast('Laporan check-out berhasil diunduh!')
}

// ── LIFECYCLE ─────────────────────────────────
onMounted(() => {
  const token = localStorage.getItem('auth_token')
  if (!token) { window.location.href = '/'; return }
  try {
    const u = JSON.parse(localStorage.getItem('current_user') ?? '{}')
    if ((u.role ?? '') !== 'resepsionis') { window.location.href = '/'; return }
  } catch { window.location.href = '/'; return }
  fetchCurrentUser()
  fetchPemesanan()
  fetchKamar()
  updateJam()
  jamInterval = setInterval(updateJam, 1000)
})

onUnmounted(() => {
  if (jamInterval) clearInterval(jamInterval)
  stopCameraScanner()
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap');
* { font-family: 'DM Sans', sans-serif; }
.modal-enter-active, .modal-leave-active { transition: opacity 0.25s ease; }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.dropdown-fade-enter-active, .dropdown-fade-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.dropdown-fade-enter-from, .dropdown-fade-leave-to { opacity: 0; transform: translateY(-6px); }
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: #6ee7b7; border-radius: 10px; }
</style>