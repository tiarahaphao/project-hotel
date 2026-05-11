<template>
  <!-- Navbar -->
  <nav class="sticky top-0 z-50 border-b" style="background:rgba(250,246,241,0.97);backdrop-filter:blur(10px);border-color:#e8ddd0">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-base"
            style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">GH</div>
        <div>
          <span class="font-bold text-lg tracking-wide" style="color:#3b1a0e;font-family:'Playfair Display',serif">Grand Hotel</span>
          <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#a07850;line-height:1">& Resort</p>
        </div>
      </div>
      <div class="hidden md:flex items-center gap-8">
        <a v-for="nav in navLinks" :key="nav.label" :href="nav.path"
          class="text-sm font-medium transition-colors duration-200"
          style="color:#7a5c44"
          @mouseover="$event.target.style.color='#7f1d1d'"
          @mouseleave="$event.target.style.color='#7a5c44'">
          {{ nav.label }}
        </a>
        <a href="/tamu/cek-pesanan"
           class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
           style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff"
           @mouseover="$event.currentTarget.style.background='#faf6f1'"
           @mouseleave="$event.currentTarget.style.background='#fff'">
          🔍 Cek Pesanan
        </a>
        <button v-if="!isLoggedIn" @click="goToLogin"
               class="px-5 py-2 rounded-xl text-sm font-semibold text-white transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5"
               style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">Log in</button>
        <div v-else class="relative" ref="dropdownRef">
          <button @click="showDropdown = !showDropdown"
                 class="flex items-center gap-2 px-3 py-1.5 rounded-xl transition-all duration-200 hover:shadow-md"
                 style="background:#fff;border:1px solid #e8ddd0">
            <div class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center text-sm font-bold text-white shrink-0"
                style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              <img v-if="currentUser.foto" :src="currentUser.foto" class="w-full h-full object-cover" />
              <span v-else>{{ currentUser.initial }}</span>
            </div>
            <svg class="w-3.5 h-3.5 transition-transform duration-200" :style="showDropdown ? 'transform:rotate(180deg)' : ''" style="color:#7a5c44" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <transition name="dropdown-fade">
            <div v-if="showDropdown" class="absolute right-0 mt-2 w-52 rounded-2xl shadow-xl overflow-hidden z-50"
                style="background:#fff;border:1px solid #e8ddd0">
              <div class="px-4 py-3 border-b" style="border-color:#f0e8dc;background:#faf6f1">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full overflow-hidden flex items-center justify-center text-sm font-bold text-white shrink-0"
                      style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
                    <img v-if="currentUser.foto" :src="currentUser.foto" class="w-full h-full object-cover" />
                    <span v-else>{{ currentUser.initial }}</span>
                  </div>
                  <div class="min-w-0">
                    <p class="text-sm font-bold truncate" style="color:#3b1a0e">{{ currentUser.name }}</p>
                    <p class="text-[10px] truncate" style="color:#a07850">{{ currentUser.email }}</p>
                  </div>
                </div>
              </div>
              <div class="py-1">
                <button @click="showDropdown = false; showProfilModal = true"
                       class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                       style="color:#3b1a0e">
                  <span class="text-base">👤</span> Profil Saya
                </button>
                <div class="my-1 border-t" style="border-color:#f0e8dc"></div>
                <button @click="handleLogout"
                       class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                       style="color:#7f1d1d">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                  </svg>
                  Logout
                </button>
              </div>
            </div>
          </transition>
        </div>
      </div>
      <button class="md:hidden" style="color:#7f1d1d" @click="mobileMenu = !mobileMenu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
    <div v-if="mobileMenu" class="md:hidden border-t px-6 py-4 flex flex-col gap-4" style="border-color:#e8ddd0;background:#faf6f1">
      <a v-for="nav in navLinks" :key="nav.label" :href="nav.path" class="text-sm font-medium" style="color:#7a5c44">{{ nav.label }}</a>
      <a href="/tamu/cek-pesanan" class="px-5 py-2 rounded-xl text-sm font-semibold w-fit"
         style="border:1px solid #e8ddd0;color:#7a5c44">🔍 Cek Pesanan</a>
      <button v-if="!isLoggedIn" @click="goToLogin" class="px-5 py-2 rounded-xl text-sm font-semibold text-white w-fit" style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">Log in</button>
      <button v-else @click="handleLogout" class="px-5 py-2 rounded-xl text-sm font-semibold w-fit" style="border:1px solid #e8ddd0;color:#7f1d1d">Logout</button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="py-12 px-6 relative overflow-hidden" style="background:linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%)">
    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 80%,#c9a84c 0%,transparent 50%),radial-gradient(circle at 80% 20%,#fbbf24 0%,transparent 50%)"></div>
    <div class="relative max-w-7xl mx-auto flex items-center justify-between gap-4">
      <div>
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#c9a84c">Grand Hotel & Resort</p>
        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 leading-tight" style="font-family:'Playfair Display',serif">Pesanan Saya</h1>
        <p class="text-sm" style="color:#e8c9a0">Kelola dan pantau semua reservasi Anda di sini.</p>
      </div>
      <a href="/tamu/reservation"
         class="shrink-0 hidden md:flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-lg transition-all hover:-translate-y-0.5"
         style="background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.3);backdrop-filter:blur(4px)">
        + Buat Reservasi
      </a>
    </div>
  </section>

  <!-- Debug Panel (hanya muncul di development) -->
  <div v-if="showDebug" class="fixed bottom-4 right-4 z-50 bg-black text-white p-4 rounded-xl text-xs max-w-md shadow-xl" style="max-height: 300px; overflow: auto;">
    <div class="flex justify-between items-center mb-2">
      <strong class="text-red-400">🔍 DEBUG INFO</strong>
      <button @click="showDebug = false" class="text-white hover:text-red-400">✕</button>
    </div>
    <div><strong>User:</strong> {{ currentUser.name }} ({{ currentUser.role }})</div>
    <div><strong>Email:</strong> {{ currentUser.email }}</div>
    <div><strong>ID User:</strong> {{ currentUser.id }}</div>
    <div><strong>Total Pesanan:</strong> {{ pesananList.length }}</div>
    <div><strong>API Response:</strong></div>
    <pre class="text-xs text-green-300 mt-1">{{ debugResponse }}</pre>
  </div>

  <!-- Main Content -->
  <div class="max-w-7xl mx-auto px-6 py-8 pb-20">

    <!-- Filter & Search Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 mb-6">
      <div class="flex-1 flex items-center gap-2 px-4 py-2.5 rounded-xl" style="background:#fff;border:1px solid #e8ddd0">
        <svg class="w-4 h-4 shrink-0" style="color:#a07850" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/>
        </svg>
        <input v-model="search" type="text" placeholder="Cari no. pemesanan atau tipe kamar..."
               class="flex-1 bg-transparent text-sm outline-none" style="color:#3b1a0e" />
        <button v-if="search" @click="search = ''" class="text-xs" style="color:#a07850">✕</button>
      </div>
      <div class="flex items-center gap-2">
        <select v-model="filterStatus"
                class="px-4 py-2.5 rounded-xl text-sm outline-none cursor-pointer"
                style="background:#fff;border:1px solid #e8ddd0;color:#3b1a0e">
          <option value="">Semua Status</option>
          <option value="Menunggu Konfirmasi">Menunggu Konfirmasi</option>
          <option value="Dikonfirmasi">Dikonfirmasi</option>
          <option value="Dibayar">Dibayar</option>
          <option value="Check-in">Check-in</option>
          <option value="Check-out">Check-out</option>
          <option value="Dibatalkan">Dibatalkan</option>
        </select>
        <button @click="fetchPesanan"
                class="px-4 py-2.5 rounded-xl text-sm font-semibold transition-all hover:shadow-md flex items-center gap-2"
                style="background:#fff;border:1px solid #e8ddd0;color:#7a5c44">
          <svg class="w-4 h-4" :class="loading ? 'animate-spin' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          Refresh
        </button>
        <button @click="showDebug = true" class="px-3 py-2.5 rounded-xl text-xs" style="background:#333;color:#fff">Debug</button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
      <div v-for="stat in stats" :key="stat.label"
           class="rounded-2xl px-4 py-3.5 flex items-center gap-3"
           style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 8px rgba(59,26,14,0.05)">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg shrink-0" :style="stat.iconBg">{{ stat.icon }}</div>
        <div>
          <p class="text-xl font-bold" :style="`color:${stat.color};font-family:'Playfair Display',serif`">{{ stat.value }}</p>
          <p class="text-[10px] font-semibold uppercase tracking-wide" style="color:#a07850">{{ stat.label }}</p>
        </div>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex flex-col items-center justify-center py-20">
      <div class="w-12 h-12 border-4 border-red-100 border-t-red-600 rounded-full animate-spin mb-4"></div>
      <p class="text-sm" style="color:#a07850">Memuat data pesanan...</p>
    </div>

    <!-- Empty -->
    <div v-else-if="filteredPesanan.length === 0" class="flex flex-col items-center justify-center py-20 rounded-2xl" style="background:#fff;border:1px solid #e8ddd0">
      <div class="text-6xl mb-4">📭</div>
      <p class="text-base font-bold mb-1" style="color:#3b1a0e">Belum ada pesanan</p>
      <p class="text-sm mb-6" style="color:#a07850">{{ search || filterStatus ? 'Tidak ada hasil yang cocok.' : 'Anda belum memiliki reservasi.' }}</p>
      <a href="/tamu/reservation"
         class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5"
         style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
        + Buat Reservasi Sekarang
      </a>
    </div>

    <!-- Table Desktop -->
    <div v-else class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 4px 20px rgba(59,26,14,0.06)">
      <!-- Table Header -->
      <div class="hidden md:grid px-6 py-3.5" style="grid-template-columns:1.8fr 1.2fr 1fr 1fr 1.2fr 1.1fr 0.7fr;background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">No. Pemesanan</p>
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">Tipe Kamar</p>
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">Check-in</p>
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">Check-out</p>
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">Total</p>
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">Status</p>
        <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#c9a84c">Aksi</p>
      </div>

      <!-- Table Rows -->
      <div v-for="(item, idx) in filteredPesanan" :key="item.id_pemesanan ?? idx">
        <!-- Desktop Row -->
        <div class="hidden md:grid px-6 py-4 items-center transition-colors duration-150 hover:bg-red-50/30"
             :style="`grid-template-columns:1.8fr 1.2fr 1fr 1fr 1.2fr 1.1fr 0.7fr;${idx < filteredPesanan.length - 1 ? 'border-bottom:1px solid #f0e8dc' : ''}`">
          <!-- No Pemesanan -->
          <div>
            <p class="text-sm font-bold" style="color:#3b1a0e">{{ item.nomor_pemesanan }}</p>
            <p class="text-[10px] mt-0.5" style="color:#a07850">{{ item.nama_pemesan }}</p>
          </div>
          <!-- Tipe Kamar -->
          <div>
            <span class="text-xs px-2.5 py-1 rounded-full font-semibold"
                 :style="getTipeStyle(item.nama_tipe_kamar)">
              {{ item.nama_tipe_kamar ?? '-' }}
            </span>
            <p class="text-[10px] mt-1" style="color:#a07850">{{ item.jumlah_kamar }} kamar · {{ getNights(item) }} malam</p>
          </div>
          <!-- Check-in -->
          <p class="text-sm font-medium" style="color:#3b1a0e">{{ formatDate(item.tgl_check_in) }}</p>
          <!-- Check-out -->
          <p class="text-sm font-medium" style="color:#3b1a0e">{{ formatDate(item.tgl_check_out) }}</p>
          <!-- Total -->
          <p class="text-sm font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(item.total_harga) }}</p>
          <!-- Status -->
          <div>
            <span class="text-xs px-2.5 py-1.5 rounded-full font-bold inline-flex items-center gap-1.5"
                 :style="getStatusStyle(item.status)">
              <span class="w-1.5 h-1.5 rounded-full inline-block" :style="`background:${getStatusDot(item.status)}`"></span>
              {{ item.status ?? 'Menunggu Konfirmasi' }}
            </span>
          </div>
          <!-- Aksi -->
          <button @click="openDetail(item)"
                 class="text-sm font-semibold transition-all hover:underline flex items-center gap-1"
                 style="color:#b91c1c">
            Detail
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
            </svg>
          </button>
        </div>

        <!-- Mobile Card -->
        <div class="md:hidden m-4 rounded-2xl overflow-hidden" style="border:1px solid #e8ddd0">
          <div class="px-4 py-3 flex items-center justify-between" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
            <div>
              <p class="text-xs font-bold" style="color:#c9a84c">{{ item.nomor_pemesanan }}</p>
              <p class="text-[10px] mt-0.5" style="color:rgba(255,255,255,0.6)">{{ item.nama_pemesan }}</p>
            </div>
            <span class="text-[10px] px-2 py-1 rounded-full font-bold" :style="getStatusStyle(item.status)">
              {{ item.status ?? 'Menunggu Konfirmasi' }}
            </span>
          </div>
          <div class="px-4 py-3 space-y-2" style="background:#faf6f1">
            <div class="flex justify-between text-xs"><span style="color:#7a5c44">Tipe Kamar</span><span class="font-semibold" style="color:#3b1a0e">{{ item.nama_tipe_kamar ?? '-' }}</span></div>
            <div class="flex justify-between text-xs"><span style="color:#7a5c44">Check-in</span><span class="font-semibold" style="color:#3b1a0e">{{ formatDate(item.tgl_check_in) }}</span></div>
            <div class="flex justify-between text-xs"><span style="color:#7a5c44">Check-out</span><span class="font-semibold" style="color:#3b1a0e">{{ formatDate(item.tgl_check_out) }}</span></div>
            <div class="flex justify-between text-xs"><span style="color:#7a5c44">Jumlah</span><span class="font-semibold" style="color:#3b1a0e">{{ item.jumlah_kamar }} kamar · {{ getNights(item) }} malam</span></div>
            <div class="flex justify-between text-xs pt-2" style="border-top:1px solid #e8ddd0">
              <span class="font-bold" style="color:#3b1a0e">Total</span>
              <span class="font-bold" style="color:#7f1d1d">{{ formatRupiah(item.total_harga) }}</span>
            </div>
          </div>
          <div class="px-4 py-3 flex justify-end" style="background:#fff;border-top:1px solid #f0e8dc">
            <button @click="openDetail(item)" class="text-sm font-semibold flex items-center gap-1" style="color:#b91c1c">
              Lihat Detail
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div v-if="totalPages > 1" class="flex items-center justify-center gap-2 mt-6">
      <button @click="page = Math.max(1, page - 1)" :disabled="page === 1"
             class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-semibold transition-all disabled:opacity-40"
             style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff">
        ‹
      </button>
      <button v-for="p in totalPages" :key="p" @click="page = p"
             class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-semibold transition-all"
             :style="page === p
               ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff;box-shadow:0 2px 8px rgba(185,28,28,0.3)'
               : 'border:1px solid #e8ddd0;color:#7a5c44;background:#fff'">
        {{ p }}
      </button>
      <button @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
             class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-semibold transition-all disabled:opacity-40"
             style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff">
        ›
      </button>
    </div>
  </div>

  <!-- ─── MODAL DETAIL PESANAN ─── -->
  <transition name="modal-fade">
    <div v-if="showDetailModal && selectedPesanan"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background:rgba(59,26,14,0.75);backdrop-filter:blur(8px)"
        @click.self="showDetailModal = false">
      <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff;max-height:92vh;overflow-y:auto">

        <!-- Header -->
        <div class="relative px-6 py-5 flex items-center justify-between" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
          <div class="absolute right-0 top-0 w-40 h-full opacity-10" style="background:radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%)"></div>
          <div class="relative flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-2xl" style="background:rgba(201,168,76,0.2)">🛎️</div>
            <div>
              <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#c9a84c">Detail Reservasi</p>
              <h3 class="text-base font-bold text-white" style="font-family:'Playfair Display',serif">{{ selectedPesanan.nomor_pemesanan }}</h3>
            </div>
          </div>
          <button @click="showDetailModal = false"
                 class="relative z-10 w-8 h-8 rounded-lg flex items-center justify-center text-white/60 hover:text-white text-2xl leading-none">×</button>
        </div>

        <!-- Status -->
        <div class="flex items-center justify-between px-5 py-3"
             :style="`border-bottom:1px solid ${getStatusBorder(selectedPesanan.status)};${getStatusBarBg(selectedPesanan.status)}`">
          <div class="flex items-center gap-2">
            <div class="w-2.5 h-2.5 rounded-full" :class="isStatusPending(selectedPesanan.status) ? 'animate-pulse' : ''" :style="`background:${getStatusDot(selectedPesanan.status)}`"></div>
            <span class="text-xs font-bold" :style="`color:${getStatusTextColor(selectedPesanan.status)}`">
              {{ selectedPesanan.status ?? 'Menunggu Konfirmasi' }}
            </span>
          </div>
          <span class="text-[10px] font-bold px-2.5 py-1 rounded-full" :style="getStatusBadge(selectedPesanan.status)">
            {{ getStatusLabel(selectedPesanan.status) }}
          </span>
        </div>

        <!-- Info -->
        <div class="px-5 py-4" style="border-bottom:1px solid #f0e8dc">
          <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:#7f1d1d">Informasi Pemesanan</p>
          <div class="rounded-xl overflow-hidden" style="border:1px solid #e8ddd0">
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">👤 Nama Pemesan</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ selectedPesanan.nama_pemesan }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📧 Email</span>
              <span class="text-xs font-semibold truncate max-w-[200px]" style="color:#3b1a0e">{{ selectedPesanan.email_pemesan }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🛏 Tipe Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ selectedPesanan.nama_tipe_kamar ?? '-' }}</span>
            </div>
            <div v-if="selectedPesanan.nomor_kamar" class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🔑 Nomor Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ selectedPesanan.nomor_kamar }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" :style="selectedPesanan.nomor_kamar ? 'background:#faf6f1;border-bottom:1px solid #f0e8dc' : 'border-bottom:1px solid #f0e8dc'">
              <span class="text-xs" style="color:#7a5c44">📅 Check-in</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ formatDate(selectedPesanan.tgl_check_in) }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📅 Check-out</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ formatDate(selectedPesanan.tgl_check_out) }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🚪 Jumlah Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ selectedPesanan.jumlah_kamar }} kamar</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🌙 Jumlah Malam</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ getNights(selectedPesanan) }} malam</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">💳 Metode Bayar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">
                {{ selectedPesanan.metode_pembayaran === 'transfer' ? '🏦 Transfer Bank' : '💵 Tunai' }}
              </span>
            </div>
            <div class="flex justify-between items-center px-4 py-3">
              <span class="text-sm font-bold" style="color:#3b1a0e">💰 Total Harga</span>
              <span class="text-lg font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(selectedPesanan.total_harga) }}</span>
            </div>
          </div>
        </div>

        <!-- Upload Bukti Transfer (hanya untuk transfer yang belum upload) -->
        <div v-if="selectedPesanan.metode_pembayaran === 'transfer' && !selectedPesanan.bukti_transfer && selectedPesanan.status === 'Menunggu Konfirmasi'"
             class="px-5 py-4" style="border-bottom:1px solid #f0e8dc">
          <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:#7f1d1d">Upload Bukti Transfer</p>
          <label class="flex flex-col items-center gap-3 p-4 rounded-xl cursor-pointer transition-all border-2 border-dashed"
                :style="uploadFile ? 'border-color:#b91c1c;background:#fef2f2' : 'border-color:#e8ddd0;background:#faf6f1'">
            <input type="file" accept="image/*,.pdf" class="hidden" @change="handleUploadChange" />
            <div v-if="!uploadFile" class="text-center">
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl mx-auto mb-1" style="background:#fee2e2">📎</div>
              <p class="text-sm font-semibold" style="color:#7a5c44">Klik untuk upload bukti transfer</p>
              <p class="text-xs" style="color:#a07850">JPG, PNG, atau PDF · Maks. 2MB</p>
            </div>
            <div v-else class="flex items-center gap-3 w-full">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center text-base shrink-0" style="background:#fee2e2">📄</div>
              <div class="flex-1 text-left">
                <p class="text-sm font-semibold" style="color:#3b1a0e">{{ uploadFileName }}</p>
                <p class="text-[10px]" style="color:#a07850">Klik untuk ganti file</p>
              </div>
            </div>
          </label>
          <button v-if="uploadFile" @click="submitBuktiTransfer" :disabled="uploading"
                 class="mt-3 w-full py-2.5 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 disabled:opacity-50 flex items-center justify-center gap-2"
                 style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
            <span v-if="uploading">⏳ Mengupload...</span>
            <span v-else>📤 Upload Bukti Transfer</span>
          </button>
          <div v-if="uploadAlert.show" class="mt-2 px-3 py-2.5 rounded-xl text-xs font-medium flex items-center gap-2"
               :style="uploadAlert.type === 'success' ? 'background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0' : 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca'">
            {{ uploadAlert.type === 'success' ? '✅' : '⚠️' }} {{ uploadAlert.msg }}
          </div>
        </div>

        <!-- Info Bukti Sudah Diupload -->
        <div v-if="selectedPesanan.bukti_transfer" class="px-5 py-4" style="border-bottom:1px solid #f0e8dc">
          <div class="flex items-center justify-between p-3 rounded-xl" style="background:#f0fdf4;border:1px solid #bbf7d0">
            <div class="flex items-center gap-2">
              <span class="text-base">✅</span>
              <p class="text-xs font-semibold" style="color:#15803d">Bukti transfer sudah diupload. Menunggu konfirmasi resepsionis.</p>
            </div>
            <a :href="selectedPesanan.bukti_transfer" target="_blank" class="text-xs font-semibold underline" style="color:#15803d">Lihat</a>
          </div>
        </div>

        <!-- Catatan -->
        <div v-if="selectedPesanan.catatan" class="px-5 py-4" style="border-bottom:1px solid #f0e8dc">
          <p class="text-[10px] font-bold uppercase tracking-widest mb-2" style="color:#a07850">Catatan</p>
          <p class="text-sm" style="color:#7a5c44">{{ selectedPesanan.catatan }}</p>
        </div>

        <!-- Actions -->
        <div class="px-5 py-4 flex flex-col gap-2.5">
          <button @click="printDetailBukti"
                 class="w-full py-3 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2"
                 style="background:linear-gradient(135deg,#15803d,#16a34a)">
            🖨️ Cetak Bukti Pemesanan
          </button>
          <button @click="showDetailModal = false"
                 class="w-full py-3 rounded-xl text-sm font-semibold transition-all"
                 style="border:1px solid #e8ddd0;color:#7a5c44"
                 @mouseover="$event.currentTarget.style.background='#faf6f1'"
                 @mouseleave="$event.currentTarget.style.background='transparent'">
            Tutup
          </button>
        </div>

      </div>
    </div>
  </transition>

  <!-- ─── MODAL PROFIL ─── -->
  <transition name="modal-fade">
    <div v-if="showProfilModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background:rgba(59,26,14,0.6);backdrop-filter:blur(6px)"
        @click.self="showProfilModal = false">
      <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff">
        <div class="relative px-6 py-5 flex items-center justify-between" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
          <div class="absolute right-0 top-0 w-40 h-full opacity-10" style="background:radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%)"></div>
          <div class="flex items-center gap-4 relative z-10">
            <div class="w-14 h-14 rounded-2xl overflow-hidden flex items-center justify-center text-xl font-bold text-white flex-shrink-0 border-2"
                style="background:linear-gradient(135deg,#b91c1c,#f87171);border-color:rgba(201,168,76,0.4)">
              <img v-if="profilForm.foto_preview" :src="profilForm.foto_preview" class="w-full h-full object-cover" />
              <span v-else>{{ currentUser.initial }}</span>
            </div>
            <div>
              <p class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">{{ currentUser.name }}</p>
              <span class="text-xs px-2 py-0.5 rounded-full font-semibold" style="background:rgba(201,168,76,0.2);color:#c9a84c">Tamu</span>
            </div>
          </div>
          <button @click="showProfilModal = false"
                 class="relative z-10 w-7 h-7 rounded-lg flex items-center justify-center text-white/60 hover:text-white text-xl">×</button>
        </div>
        <div class="px-6 py-5 space-y-4 max-h-[65vh] overflow-y-auto">
          <div>
            <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Foto Profil</label>
            <div class="flex items-center gap-4">
              <div class="w-14 h-14 rounded-xl overflow-hidden flex items-center justify-center text-lg font-bold text-white flex-shrink-0" style="background:linear-gradient(135deg,#b91c1c,#f87171)">
                <img v-if="profilForm.foto_preview" :src="profilForm.foto_preview" class="w-full h-full object-cover" />
                <span v-else>{{ currentUser.initial }}</span>
              </div>
              <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold"
                    style="border:1px solid #e8ddd0;color:#7f1d1d;background:#faf6f1"
                    onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#faf6f1'">
                📷 Pilih Foto
                <input type="file" accept="image/*" class="hidden" @change="handleProfilFotoChange" />
              </label>
            </div>
          </div>
          <div>
            <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Nama Lengkap</label>
            <input v-model="profilForm.nama_user" type="text" class="w-full px-4 py-2.5 rounded-xl text-sm outline-none"
                  style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                  onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
          </div>
          <div>
            <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Email</label>
            <input v-model="profilForm.email" type="email" class="w-full px-4 py-2.5 rounded-xl text-sm outline-none"
                  style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                  onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
          </div>
          <div v-if="profilAlert.show"
              class="flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium"
              :style="profilAlert.type === 'success' ? 'background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0' : 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca'">
            {{ profilAlert.type === 'success' ? '✅' : '⚠️' }} {{ profilAlert.msg }}
          </div>
        </div>
        <div class="px-6 py-4 flex justify-end gap-3 border-t" style="background:#faf6f1;border-color:#f0e8dc">
          <button @click="showProfilModal = false" class="px-5 py-2.5 rounded-xl text-sm font-semibold" style="border:1px solid #e8ddd0;color:#7f1d1d">Tutup</button>
          <button @click="saveProfil" :disabled="profilLoading" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md disabled:opacity-50" style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
            {{ profilLoading ? '⏳ Menyimpan...' : '💾 Simpan' }}
          </button>
        </div>
      </div>
    </div>
  </transition>

</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

const BASE_URL = import.meta.env.VITE_API_URL ?? 'http://127.0.0.1:8000'

// ── NAV ───────────────────────────────────────
const mobileMenu   = ref(false)
const isLoggedIn   = ref(false)
const showDropdown = ref(false)
const dropdownRef  = ref(null)
const showDebug    = ref(false)
const debugResponse = ref('')

const navLinks = [
  { label: 'Home',    path: '/tamu/tamu' },
  { label: 'Rooms',   path: '/tamu/rooms' },
  { label: 'Contact', path: '/tamu/contact' },
]

// ── DATA ──────────────────────────────────────
const pesananList  = ref([])
const tipeKamarMap = ref({})
const loading      = ref(false)
const search       = ref('')
const filterStatus = ref('')
const page         = ref(1)
const perPage      = 10

// ── DETAIL MODAL ──────────────────────────────
const showDetailModal  = ref(false)
const selectedPesanan  = ref(null)
const uploadFile       = ref(null)
const uploadFileName   = ref('')
const uploading        = ref(false)
const uploadAlert      = ref({ show: false, type: 'success', msg: '' })

// ── PROFIL ────────────────────────────────────
const showProfilModal = ref(false)
const profilLoading   = ref(false)
const profilAlert     = ref({ show: false, type: 'success', msg: '' })
const profilForm      = ref({ nama_user: '', email: '', foto_preview: null, foto_file: null })

// ── CURRENT USER ──────────────────────────────
const currentUser = ref({ name: '', initial: '?', role: 'tamu', foto: null, id: null, email: '' })

// ── COMPUTED ──────────────────────────────────
const filteredPesanan = computed(() => {
  let list = pesananList.value
  if (search.value) {
    const q = search.value.toLowerCase()
    list = list.filter(p =>
      (p.nomor_pemesanan ?? '').toLowerCase().includes(q) ||
      (p.nama_tipe_kamar ?? '').toLowerCase().includes(q) ||
      (p.nama_pemesan ?? '').toLowerCase().includes(q)
    )
  }
  if (filterStatus.value) {
    list = list.filter(p => (p.status ?? 'Menunggu Konfirmasi') === filterStatus.value)
  }
  const start = (page.value - 1) * perPage
  return list.slice(start, start + perPage)
})

const totalPages = computed(() => {
  let list = pesananList.value
  if (search.value) {
    const q = search.value.toLowerCase()
    list = list.filter(p =>
      (p.nomor_pemesanan ?? '').toLowerCase().includes(q) ||
      (p.nama_tipe_kamar ?? '').toLowerCase().includes(q) ||
      (p.nama_pemesan ?? '').toLowerCase().includes(q)
    )
  }
  if (filterStatus.value) list = list.filter(p => (p.status ?? '') === filterStatus.value)
  return Math.ceil(list.length / perPage) || 1
})

const stats = computed(() => {
  const all   = pesananList.value
  const total = all.length
  const pending   = all.filter(p => ['Menunggu Konfirmasi'].includes(p.status ?? '')).length
  const confirmed = all.filter(p => p.status === 'Dikonfirmasi').length
  const paid      = all.filter(p => p.status === 'Dibayar').length
  const aktif     = all.filter(p => ['Check-in', 'check_in'].includes(p.status ?? '')).length
  const selesai   = all.filter(p => ['Check-out', 'check_out'].includes(p.status ?? '')).length
  return [
    { label: 'Total Pesanan',  value: total,   icon: '📋', color: '#3b1a0e', iconBg: 'background:#faf6f1;border:1px solid #e8ddd0' },
    { label: 'Menunggu Konfirmasi', value: pending,  icon: '⏳', color: '#854d0e', iconBg: 'background:#fef9c3;border:1px solid #fde68a' },
    { label: 'Dikonfirmasi',   value: confirmed, icon: '✅', color: '#15803d', iconBg: 'background:#dcfce7;border:1px solid #bbf7d0' },
    { label: 'Check-in',       value: aktif,     icon: '🏨', color: '#1d4ed8', iconBg: 'background:#eff6ff;border:1px solid #bfdbfe' },
  ]
})

// ── FETCH ─────────────────────────────────────
async function fetchTipeKamar() {
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/tipe-kamar`, {
      headers: { Accept: 'application/json', ...(token ? { Authorization: `Bearer ${token}` } : {}) }
    })
    if (!res.ok) return
    const data = await res.json()
    const list = Array.isArray(data) ? data : (data.data ?? [])
    list.forEach(t => {
      tipeKamarMap.value[t.id_tipe_kamar] = t.nama_tipe_kamar ?? t.nama ?? '-'
    })
  } catch (err) {
    console.error('[fetchTipeKamar] error:', err)
  }
}

async function fetchPesanan() {
  loading.value = true
  debugResponse.value = 'Loading...'
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const url = `${BASE_URL}/api/pemesanan`
    const res = await fetch(url, {
      headers: { 
        Accept: 'application/json', 
        ...(token ? { Authorization: `Bearer ${token}` } : {}) 
      }
    })
    
    if (!res.ok) {
      debugResponse.value = `Error: ${res.status}`
      throw new Error(`HTTP ${res.status}`)
    }
    
    const data = await res.json()
    debugResponse.value = JSON.stringify(data, null, 2)
    const raw = Array.isArray(data) ? data : (data.data ?? [])
    
    raw.forEach(p => { 
      if (!p.status && p.status_pemesanan) p.status = p.status_pemesanan 
      if (!p.nama_tipe_kamar && p.id_tipe_kamar) {
        p.nama_tipe_kamar = tipeKamarMap.value[p.id_tipe_kamar] ?? '-'
      }
      // Pastikan metode_pembayaran ada
      if (!p.metode_pembayaran) p.metode_pembayaran = 'transfer'
    })
    pesananList.value = raw
  } catch (err) {
    console.error('[fetchPesanan] error:', err)
    debugResponse.value = `Error: ${err.message}`
    pesananList.value = []
  } finally {
    loading.value = false
  }
}

// ── HELPERS ───────────────────────────────────
function formatDate(d) {
  if (!d) return '-'
  try {
    return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
  } catch {
    return d
  }
}

function formatRupiah(n) {
  if (!n && n !== 0) return '-'
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n)
}

function getNights(item) {
  if (!item.tgl_check_in || !item.tgl_check_out) return item.jumlah_malam ?? '-'
  try {
    return Math.max(0, Math.floor((new Date(item.tgl_check_out) - new Date(item.tgl_check_in)) / 86400000))
  } catch {
    return item.jumlah_malam ?? '-'
  }
}

function getStatusStyle(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return 'background:#dcfce7;color:#166534;border:1px solid #bbf7d0'
  if (s === 'Dibayar')                         return 'background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0'
  if (s === 'Check-in'  || s === 'check_in')   return 'background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe'
  if (s === 'Check-out' || s === 'check_out')  return 'background:#f3f4f6;color:#374151;border:1px solid #d1d5db'
  if (s === 'Dibatalkan')                      return 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca'
  if (s === 'Menunggu Konfirmasi')             return 'background:#fef9c3;color:#854d0e;border:1px solid #fde68a'
  return 'background:#fef9c3;color:#854d0e;border:1px solid #fde68a'
}

function getStatusDot(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return '#166534'
  if (s === 'Dibayar')                         return '#15803d'
  if (s === 'Check-in'  || s === 'check_in')   return '#1d4ed8'
  if (s === 'Check-out' || s === 'check_out')  return '#374151'
  if (s === 'Dibatalkan')                      return '#b91c1c'
  if (s === 'Menunggu Konfirmasi')             return '#d97706'
  return '#d97706'
}

function getStatusTextColor(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return '#166534'
  if (s === 'Dibayar')                         return '#15803d'
  if (s === 'Check-in'  || s === 'check_in')   return '#1d4ed8'
  if (s === 'Check-out' || s === 'check_out')  return '#374151'
  if (s === 'Dibatalkan')                      return '#b91c1c'
  if (s === 'Menunggu Konfirmasi')             return '#854d0e'
  return '#854d0e'
}

function getStatusBarBg(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return 'background:#dcfce7'
  if (s === 'Dibayar')                         return 'background:#f0fdf4'
  if (s === 'Check-in'  || s === 'check_in')   return 'background:#eff6ff'
  if (s === 'Check-out' || s === 'check_out')  return 'background:#f3f4f6'
  if (s === 'Dibatalkan')                      return 'background:#fef2f2'
  if (s === 'Menunggu Konfirmasi')             return 'background:#fef9c3'
  return 'background:#fef9c3'
}

function getStatusBorder(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return '#bbf7d0'
  if (s === 'Dibayar')                         return '#bbf7d0'
  if (s === 'Check-in'  || s === 'check_in')   return '#bfdbfe'
  if (s === 'Check-out' || s === 'check_out')  return '#d1d5db'
  if (s === 'Dibatalkan')                      return '#fecaca'
  if (s === 'Menunggu Konfirmasi')             return '#fde68a'
  return '#fde68a'
}

function getStatusBadge(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return 'background:#166534;color:#fff'
  if (s === 'Dibayar')                         return 'background:#15803d;color:#fff'
  if (s === 'Check-in'  || s === 'check_in')   return 'background:#1d4ed8;color:#fff'
  if (s === 'Check-out' || s === 'check_out')  return 'background:#374151;color:#fff'
  if (s === 'Dibatalkan')                      return 'background:#b91c1c;color:#fff'
  if (s === 'Menunggu Konfirmasi')             return 'background:#854d0e;color:#fff'
  return 'background:#854d0e;color:#fff'
}

function getStatusLabel(status) {
  const s = status ?? 'Menunggu Konfirmasi'
  if (s === 'Dikonfirmasi')                    return 'DIKONFIRMASI'
  if (s === 'Dibayar')                         return 'LUNAS'
  if (s === 'Check-in'  || s === 'check_in')   return 'CHECK-IN'
  if (s === 'Check-out' || s === 'check_out')  return 'SELESAI'
  if (s === 'Dibatalkan')                      return 'BATAL'
  if (s === 'Menunggu Konfirmasi')             return 'MENUNGGU KONFIRMASI'
  return 'MENUNGGU KONFIRMASI'
}

function isStatusPending(status) {
  return ['Menunggu Konfirmasi'].includes(status ?? 'Menunggu Konfirmasi')
}

function getTipeStyle(tipe) {
  const t = (tipe ?? '').toLowerCase()
  if (t.includes('suite'))  return 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff'
  if (t.includes('deluxe')) return 'background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e'
  return 'background:#e8ddd0;color:#7a5c44'
}

// ── OPEN DETAIL ───────────────────────────────
function openDetail(item) {
  window.location.href = `/tamu/detail?id=${item.id_pemesanan}`
}

// ── UPLOAD BUKTI ──────────────────────────────
function handleUploadChange(e) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) { 
    uploadAlert.value = { show: true, type: 'error', msg: 'Ukuran file maks. 2MB' }
    setTimeout(() => { uploadAlert.value.show = false }, 3000)
    return 
  }
  uploadFile.value     = file
  uploadFileName.value = file.name
  uploadAlert.value.show = false
}

async function submitBuktiTransfer() {
  if (!uploadFile.value || !selectedPesanan.value) return
  
  uploading.value = true
  uploadAlert.value.show = false
  
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const fd = new FormData()
    fd.append('bukti_transfer', uploadFile.value)
    
    const pemesananId = selectedPesanan.value.id_pemesanan ?? selectedPesanan.value.id
    const url = `${BASE_URL}/api/pemesanan/${pemesananId}/upload-bukti`
    
    const res = await fetch(url, {
      method: 'POST',
      headers: { 
        Accept: 'application/json', 
        ...(token ? { Authorization: `Bearer ${token}` } : {})
      },
      body: fd
    })
    
    const responseText = await res.text()
    let data
    try {
      data = JSON.parse(responseText)
    } catch (e) {
      throw new Error('Server returned invalid response')
    }
    
    if (!res.ok) {
      throw new Error(data.message || data.error || 'Gagal mengupload bukti')
    }
    
    uploadAlert.value = { 
      show: true, 
      type: 'success', 
      msg: '✅ Bukti transfer berhasil diupload! Menunggu konfirmasi resepsionis.' 
    }
    
    uploadFile.value = null
    uploadFileName.value = ''
    await fetchPesanan()
    
    const updated = pesananList.value.find(p => (p.id_pemesanan ?? p.id) === pemesananId)
    if (updated) {
      selectedPesanan.value = updated
    }
    
    setTimeout(() => { 
      if (uploadAlert.value.show) uploadAlert.value.show = false 
    }, 5000)
    
  } catch (err) {
    console.error('[submitBuktiTransfer] Error:', err)
    uploadAlert.value = { 
      show: true, 
      type: 'error', 
      msg: err.message || 'Gagal mengupload bukti. Silakan coba lagi.' 
    }
  } finally {
    uploading.value = false
  }
}

// ── CETAK BUKTI ───────────────────────────────
function printDetailBukti() {
  const p = selectedPesanan.value
  if (!p) return
  const nomor    = p.nomor_pemesanan ?? '-'
  const nama     = p.nama_pemesan ?? '-'
  const email    = p.email_pemesan ?? '-'
  const kamar    = p.nama_tipe_kamar ?? '-'
  const noKamar  = p.nomor_kamar ?? null
  const checkIn  = formatDate(p.tgl_check_in)
  const checkOut = formatDate(p.tgl_check_out)
  const malam    = getNights(p)
  const jmlKamar = p.jumlah_kamar ?? 1
  const total    = formatRupiah(p.total_harga)
  const status   = p.status ?? 'Menunggu Konfirmasi'
  const metode   = p.metode_pembayaran === 'transfer' ? 'Transfer Bank' : 'Tunai'
  const qrUrl    = `https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=${encodeURIComponent(`GRANDHOTEL|${nomor}|${p.tgl_check_in}|${p.tgl_check_out}`)}`

  const statusColor = status === 'Dikonfirmasi' ? '#166534' :
                      status === 'Dibayar' || status === 'Check-in' ? '#15803d' : 
                      status === 'Dibatalkan' ? '#b91c1c' : '#854d0e'
  const statusBg    = status === 'Dikonfirmasi' ? '#dcfce7' :
                      status === 'Dibayar' || status === 'Check-in' ? '#f0fdf4' : 
                      status === 'Dibatalkan' ? '#fef2f2' : '#fef9c3'

  const w = window.open('', '_blank', 'width=680,height=800')
  if (!w) { alert('Izinkan pop-up untuk mencetak.'); return }
  w.document.write(`<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
  <title>Bukti Pemesanan #${nomor}</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'DM Sans',sans-serif;background:#f5f0eb;display:flex;justify-content:center;padding:32px 16px}
    .card{background:#fff;border-radius:20px;overflow:hidden;width:100%;max-width:520px;box-shadow:0 8px 32px rgba(59,26,14,0.12)}
    .header{background:linear-gradient(135deg,#3b1a0e,#7f1d1d);padding:24px 28px;display:flex;justify-content:space-between;align-items:center}
    .hotel-name{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff}
    .hotel-sub{font-size:10px;letter-spacing:0.2em;color:#c9a84c;text-transform:uppercase;margin-top:2px}
    .badge{padding:6px 14px;border-radius:99px;font-size:11px;font-weight:700;background:${statusBg};color:${statusColor}}
    .code-section{background:#faf6f1;padding:20px 28px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e8ddd0}
    .code-label{font-size:9px;color:#a07850;text-transform:uppercase;letter-spacing:0.2em;margin-bottom:4px}
    .code-value{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#7f1d1d}
    .qr-box{background:#fff;padding:8px;border-radius:10px;border:1px solid #e8ddd0;text-align:center}
    .qr-box img{width:90px;height:90px;display:block}
    .qr-hint{font-size:8px;color:#a07850;margin-top:3px}
    .body{padding:20px 28px}
    .section-title{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.18em;color:#7f1d1d;margin-bottom:12px}
    .table{width:100%;border-collapse:collapse}
    .table tr{border-bottom:1px solid #f0e8dc}
    .table td{padding:9px 4px;font-size:13px}
    .table td:first-child{color:#7a5c44;width:45%}
    .table td:last-child{font-weight:600;color:#1a1a1a;text-align:right}
    .total-row td{border-top:2px solid #e8ddd0;border-bottom:none;padding-top:12px;font-size:15px;color:#7f1d1d;font-weight:700}
    .footer{background:#faf6f1;padding:14px 28px;border-top:1px solid #e8ddd0;font-size:10px;color:#a07850;display:flex;justify-content:space-between}
    @media print{body{background:#fff;padding:0}.card{box-shadow:none;border-radius:0}}
  </style></head><body>
  <div class="card">
    <div class="header">
      <div><div class="hotel-name">Grand Hotel</div><div class="hotel-sub">& Resort — Bukti Pemesanan</div></div>
      <div class="badge">${status}</div>
    </div>
    <div class="code-section">
      <div>
        <div class="code-label">No. Pemesanan</div>
        <div class="code-value">#${nomor}</div>
        <div style="font-size:11px;color:#a07850;margin-top:4px">${checkIn} → ${checkOut}</div>
      </div>
      <div class="qr-box"><img src="${qrUrl}" alt="QR"><div class="qr-hint">Scan saat check-in</div></div>
    </div>
    <div class="body">
      <div class="section-title">Informasi Pemesanan</div>
      <table class="table">
        <tr><td>👤 Nama Pemesan</td><td>${nama}</td>
        </tr>
        <tr><td>📧 Email</td><td>${email}</td>
        </tr>
        <tr><td>🛏 Tipe Kamar</td><td>${kamar}</td>
        </tr>
        ${noKamar ? `<tr><td>🔑 Nomor Kamar</td><td>${noKamar}</td></tr>` : ''}
        <tr><td>📅 Check-in</td><td>${checkIn}</td>
        </tr>
        <tr><td>📅 Check-out</td><td>${checkOut}</td>
        </tr>
        <tr><td>🚪 Jumlah Kamar</td><td>${jmlKamar} kamar</td>
        </tr>
        <tr><td>🌙 Jumlah Malam</td><td>${malam} malam</td>
        </tr>
        <tr><td>💳 Metode Bayar</td><td>${metode}</td>
        </tr>
        <tr class="total-row"><td>💰 Total Pembayaran</td><td>${total}</td></tr>
      追赶
    </div>
    <div class="footer">
      <span>⚠️ Check-out maks. 12:00 WIB · Denda Rp 50.000/jam</span>
      <span>Dicetak: ${new Date().toLocaleString('id-ID')}</span>
    </div>
  </div>
  <script>window.onload=()=>window.print()<\/script></body></html>`)
  w.document.close()
}

// ── AUTH ──────────────────────────────────────
function goToLogin()    { window.location.href = '/' }
function handleLogout() {
  ['auth_token', 'token', 'current_user'].forEach(k => localStorage.removeItem(k))
  isLoggedIn.value = false
  window.location.href = '/'
}

// ── FETCH USER ────────────────────────────────
async function fetchCurrentUser() {
  isLoggedIn.value = !!localStorage.getItem('auth_token')
  const stored = localStorage.getItem('current_user')
  if (stored) {
    try {
      const u = JSON.parse(stored)
      currentUser.value = {
        name   : u.nama_user ?? u.name ?? 'Tamu',
        initial: (u.nama_user ?? u.name ?? 'T')[0].toUpperCase(),
        role   : u.role ?? 'tamu',
        foto   : u.foto ?? null,
        id     : u.id_user ?? u.id ?? null,
        email  : u.email ?? ''
      }
    } catch (err) {
      console.error('[fetchCurrentUser] Error parsing:', err)
    }
  }
}

// ── PROFIL ────────────────────────────────────
function resetProfilForm() {
  profilForm.value = { nama_user: currentUser.value.name, email: currentUser.value.email ?? '', foto_preview: currentUser.value.foto ?? null, foto_file: null }
  profilAlert.value.show = false
}

function handleProfilFotoChange(e) {
  const file = e.target.files[0]; if (!file) return
  profilForm.value.foto_file = file
  const reader = new FileReader()
  reader.onload = ev => { profilForm.value.foto_preview = ev.target.result }
  reader.readAsDataURL(file)
}

async function saveProfil() {
  if (!currentUser.value.id) return
  profilLoading.value = true
  profilAlert.value.show = false
  const token = localStorage.getItem('auth_token') ?? ''
  const fd = new FormData()
  fd.append('nama_user', profilForm.value.nama_user)
  fd.append('email', profilForm.value.email)
  if (profilForm.value.foto_file) fd.append('foto_file', profilForm.value.foto_file)
  fd.append('_method', 'PUT')
  try {
    const res = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST', headers: { Accept: 'application/json', Authorization: `Bearer ${token}` }, body: fd
    })
    if (!res.ok) throw new Error()
    currentUser.value.name    = profilForm.value.nama_user
    currentUser.value.initial = profilForm.value.nama_user[0].toUpperCase()
    currentUser.value.email   = profilForm.value.email
    profilAlert.value = { show: true, type: 'success', msg: 'Profil berhasil diperbarui!' }
    setTimeout(() => { profilAlert.value.show = false }, 3000)
  } catch {
    profilAlert.value = { show: true, type: 'error', msg: 'Gagal menyimpan profil.' }
  } finally { profilLoading.value = false }
}

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) showDropdown.value = false
}

onMounted(async () => {
  await fetchCurrentUser()
  resetProfilForm()
  await fetchTipeKamar()
  await fetchPesanan()
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => document.removeEventListener('click', handleClickOutside))
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');
* { font-family: 'DM Sans', sans-serif; }
.dropdown-fade-enter-active, .dropdown-fade-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.dropdown-fade-enter-from, .dropdown-fade-leave-to { opacity: 0; transform: translateY(-6px); }
.modal-fade-enter-active, .modal-fade-leave-active { transition: opacity 0.25s ease; }
.modal-fade-enter-from, .modal-fade-leave-to { opacity: 0; }
@keyframes spin { to { transform: rotate(360deg); } }
.animate-spin { animation: spin 1s linear infinite; }
</style>