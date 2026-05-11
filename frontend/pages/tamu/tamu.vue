<template>
  <div class="min-h-screen font-sans" style="background:#faf6f1">
    <!-- Navbar -->
    <nav class="sticky top-0 z-50 border-b" style="background:rgba(250,246,241,0.97);backdrop-filter:blur(10px);border-color:#e8ddd0">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-base"
               style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
            GH
          </div>
          <div>
            <span class="font-bold text-lg tracking-wide" style="color:#3b1a0e;font-family:'Playfair Display',serif">Grand Hotel</span>
            <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#a07850;line-height:1">& Resort</p>
          </div>
        </div>
        <div class="hidden md:flex items-center gap-8">
          <a
            v-for="nav in navLinks"
            :key="nav.label"
            :href="nav.path"
            class="text-sm font-medium transition-colors duration-200"
            style="color:#7a5c44"
            @mouseover="$event.target.style.color='#7f1d1d'"
            @mouseleave="$event.target.style.color='#7a5c44'"
          >
            {{ nav.label }}
          </a>
          <button
            v-if="!isLoggedIn"
            @click="goToLogin"
            class="px-5 py-2 rounded-xl text-sm font-semibold text-white transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5"
            style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)"
          >
            Log in
          </button>
          <!-- Avatar + dropdown saat sudah login -->
          <div v-else class="relative" ref="dropdownRef">
            <button
              @click="showDropdown = !showDropdown"
              class="flex items-center gap-2 px-3 py-1.5 rounded-xl transition-all duration-200 hover:shadow-md"
              style="background:#fff;border:1px solid #e8ddd0"
            >
              <div class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center text-sm font-bold text-white shrink-0"
                   style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
                <img v-if="currentUser.foto" :src="currentUser.foto" class="w-full h-full object-cover" />
                <span v-else>{{ currentUser.initial }}</span>
              </div>
              <svg class="w-3.5 h-3.5 transition-transform duration-200" :style="showDropdown ? 'transform:rotate(180deg)' : ''" style="color:#7a5c44" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <!-- Dropdown -->
            <transition name="dropdown-fade">
              <div v-if="showDropdown"
                   class="absolute right-0 mt-2 w-52 rounded-2xl shadow-xl overflow-hidden z-50"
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
                  <button
                    @click="showDropdown = false; showProfilModal = true"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                    style="color:#3b1a0e"
                  >
                    <span class="text-base">👤</span>
                    Profil Saya
                  </button>
                  <div class="my-1 border-t" style="border-color:#f0e8dc"></div>
                  <button
                    @click="handleLogout"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                    style="color:#7f1d1d"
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
        <!-- Mobile menu toggle -->
        <button class="md:hidden" style="color:#7f1d1d" @click="mobileMenu = !mobileMenu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
      <!-- Mobile menu -->
      <div v-if="mobileMenu" class="md:hidden border-t px-6 py-4 flex flex-col gap-4" style="border-color:#e8ddd0;background:#faf6f1">
        <a v-for="nav in navLinks" :key="nav.label" :href="nav.path" class="text-sm font-medium" style="color:#7a5c44">{{ nav.label }}</a>
        <button v-if="!isLoggedIn" @click="goToLogin" class="px-5 py-2 rounded-xl text-sm font-semibold text-white w-fit" style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">Log in</button>
        <button v-else @click="handleLogout" class="px-5 py-2 rounded-xl text-sm font-semibold w-fit flex items-center gap-2" style="background:#faf6f1;color:#7f1d1d;border:1px solid #e8ddd0">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
          </svg>
          Logout
        </button>
      </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative overflow-hidden" style="background:linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%);min-height:88vh;display:flex;align-items:center">
      <!-- Decorative overlay -->
      <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 80%, #c9a84c 0%, transparent 50%), radial-gradient(circle at 80% 20%, #fbbf24 0%, transparent 50%)"></div>
      <div class="absolute inset-0 opacity-5" style="background-image:url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>

      <div class="relative max-w-5xl mx-auto px-6 py-24 text-center w-full">
        <p class="text-xs tracking-[0.4em] uppercase font-semibold mb-4" style="color:#c9a84c">Welcome to Grand Hotel</p>
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight" style="font-family:'Playfair Display',serif">
          Experience Luxury<br />Like Never Before
        </h1>
        <p class="text-base md:text-xl max-w-2xl mx-auto mb-10" style="color:#e8c9a0">
          Nikmati keanggunan, kenyamanan, dan pelayanan terbaik di setiap sudut Grand Hotel — tempat di mana kenangan indah tercipta.
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
          <a
            href="/tamu/rooms"
            class="px-8 py-3.5 rounded-xl text-sm font-bold text-white shadow-xl transition-all duration-200 hover:shadow-2xl hover:-translate-y-0.5 inline-block"
            style="background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e"
          >
            Lihat Kamar Kami
          </a>
          <a
            href="/tamu/contact"
            class="px-8 py-3.5 rounded-xl text-sm font-bold border inline-block transition-all duration-200 hover:-translate-y-0.5"
            style="border-color:rgba(201,168,76,0.5);color:#e8c9a0"
          >
            Hubungi Kami
          </a>
        </div>

        <!-- Stats -->
        <div class="mt-16 grid grid-cols-3 gap-6 max-w-xl mx-auto">
          <div class="text-center">
            <p class="text-3xl font-bold text-white" style="font-family:'Playfair Display',serif">15+</p>
            <p class="text-xs mt-1" style="color:#c9a84c;letter-spacing:0.1em;text-transform:uppercase">Tahun Pengalaman</p>
          </div>
          <div class="text-center" style="border-left:1px solid rgba(201,168,76,0.3);border-right:1px solid rgba(201,168,76,0.3)">
            <p class="text-3xl font-bold text-white" style="font-family:'Playfair Display',serif">50+</p>
            <p class="text-xs mt-1" style="color:#c9a84c;letter-spacing:0.1em;text-transform:uppercase">Tipe Kamar</p>
          </div>
          <div class="text-center">
            <p class="text-3xl font-bold text-white" style="font-family:'Playfair Display',serif">4.9</p>
            <p class="text-xs mt-1" style="color:#c9a84c;letter-spacing:0.1em;text-transform:uppercase">Rating Tamu</p>
          </div>
        </div>
      </div>

      <!-- Scroll indicator -->
      <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 opacity-60">
        <p class="text-xs tracking-widest uppercase" style="color:#c9a84c">Scroll</p>
        <svg class="w-4 h-4 animate-bounce" style="color:#c9a84c" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
        </svg>
      </div>
    </section>

    <!-- Keunggulan / Features -->
    <section class="max-w-7xl mx-auto px-6 py-20">
      <div class="text-center mb-14">
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#a07850">Kenapa Memilih Kami</p>
        <h2 class="text-3xl md:text-4xl font-bold" style="color:#3b1a0e;font-family:'Playfair Display',serif">Layanan Kelas Dunia</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div
          v-for="feature in features"
          :key="feature.title"
          class="rounded-2xl p-8 text-center transition-all duration-300 hover:-translate-y-1"
          style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)"
          @mouseover="$event.currentTarget.style.boxShadow='0 12px 40px rgba(127,29,29,0.12)'"
          @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.05)'"
        >
          <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-5"
               style="background:linear-gradient(135deg,#fdf3e7,#fce8d5)">
            {{ feature.icon }}
          </div>
          <h3 class="text-lg font-bold mb-2" style="color:#3b1a0e;font-family:'Playfair Display',serif">{{ feature.title }}</h3>
          <p class="text-sm leading-relaxed" style="color:#a07850">{{ feature.desc }}</p>
        </div>
      </div>
    </section>

    <!-- Highlight Kamar -->
    <section class="py-20 px-6" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-14">
          <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#c9a84c">Koleksi Kami</p>
          <h2 class="text-3xl md:text-4xl font-bold text-white" style="font-family:'Playfair Display',serif">Kamar Pilihan Terbaik</h2>
        </div>
        <!-- Loading -->
        <div v-if="loadingRooms" class="flex justify-center items-center py-16 gap-3">
          <div class="w-8 h-8 border-4 rounded-full border-t-yellow-400" style="border-color:rgba(201,168,76,0.3);border-top-color:#c9a84c;animation:spin 1s linear infinite"></div>
          <p class="text-sm" style="color:#c9a84c">Memuat kamar...</p>
        </div>
        <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div
            v-for="room in highlightRooms"
            :key="room.name"
            class="rounded-2xl overflow-hidden group transition-all duration-300 hover:-translate-y-1"
            style="background:rgba(255,255,255,0.05);border:1px solid rgba(201,168,76,0.2)"
          >
            <div class="relative h-48 overflow-hidden">
              <img :src="room.image" :alt="room.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
              <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(59,26,14,0.5) 0%,transparent 60%)"></div>
              <span class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold"
                    :style="room.badge?.toLowerCase().includes('suite') ? 'background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e' : 'background:rgba(255,255,255,0.9);color:#7a5c44'">
                {{ room.badge }}
              </span>
            </div>
            <div class="p-5">
              <h3 class="font-bold text-lg mb-1 text-white" style="font-family:'Playfair Display',serif">{{ room.name }}</h3>
              <p class="text-sm mb-3" style="color:#c9a84c">{{ room.bed }} · {{ room.size }}</p>
              <div class="flex items-center justify-between pt-3" style="border-top:1px solid rgba(201,168,76,0.2)">
                <p class="font-bold text-white" style="font-family:'Playfair Display',serif">
                  {{ room.price }}<span class="text-xs font-normal" style="color:#c9a84c">/malam</span>
                </p>
                <a href="/tamu/rooms" class="text-xs font-semibold px-4 py-1.5 rounded-lg transition-colors"
                   style="background:rgba(201,168,76,0.15);color:#c9a84c;border:1px solid rgba(201,168,76,0.3)">
                  Lihat Detail
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="text-center mt-10">
          <a href="/tamu/rooms"
             class="inline-block px-8 py-3 rounded-xl text-sm font-bold transition-all duration-200 hover:-translate-y-0.5"
             style="background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e">
            Lihat Semua Kamar
          </a>
        </div>
      </div>
    </section>

    <!-- Fasilitas Hotel -->
    <section class="max-w-7xl mx-auto px-6 py-20">
      <div class="text-center mb-14">
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#a07850">Fasilitas Kami</p>
        <h2 class="text-3xl md:text-4xl font-bold" style="color:#3b1a0e;font-family:'Playfair Display',serif">Lengkap & Mewah</h2>
      </div>
      <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <div
          v-for="fac in hotelFacilities"
          :key="fac.label"
          class="rounded-2xl p-6 flex flex-col items-center text-center gap-3 transition-all duration-300 hover:-translate-y-1 cursor-default"
          style="background:#fff;border:1px solid #e8ddd0"
        >
          <span class="text-3xl">{{ fac.icon }}</span>
          <p class="text-sm font-semibold" style="color:#3b1a0e">{{ fac.label }}</p>
          <p class="text-xs" style="color:#a07850">{{ fac.desc }}</p>
        </div>
      </div>
    </section>



    <!-- CTA -->
    <section class="py-20 px-6 text-center" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
      <div class="max-w-2xl mx-auto">
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-3" style="color:#c9a84c">Siap Menginap?</p>
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4" style="font-family:'Playfair Display',serif">
          Rasakan Kemewahan Grand Hotel
        </h2>
        <p class="text-base mb-8" style="color:#e8c9a0">
          Pesan kamar sekarang dan nikmati pengalaman menginap tak tertandingi bersama kami.
        </p>
        <a href="/tamu/rooms"
           class="inline-block px-10 py-4 rounded-xl text-sm font-bold shadow-xl transition-all duration-200 hover:shadow-2xl hover:-translate-y-0.5"
           style="background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e">
          Pesan Sekarang
        </a>
      </div>
    </section>

    <!-- Footer -->
    <footer class="px-6 py-10 text-center" style="background:#3b1a0e">
      <div class="flex items-center justify-center gap-3 mb-3">
        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs"
             style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">GH</div>
        <span class="font-bold text-base" style="color:#fff;font-family:'Playfair Display',serif">Grand Hotel</span>
      </div>
      <p class="text-xs" style="color:#a07850">© {{ new Date().getFullYear() }} Grand Hotel & Resort. All rights reserved.</p>
    </footer>

    <!-- ══ MODAL PROFIL TAMU ══ -->
    <transition name="modal-fade">
      <div v-if="showProfilModal"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(59,26,14,0.6);backdrop-filter:blur(6px)"
           @click.self="showProfilModal = false">
        <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff">
          <!-- Header -->
          <div class="relative px-6 py-5 flex items-center justify-between"
               style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
            <div class="absolute right-0 top-0 w-40 h-full opacity-10"
                 style="background:radial-gradient(circle at 80% 50%, #c9a84c 0%, transparent 60%)"></div>
            <div class="flex items-center gap-4 relative z-10">
              <div class="w-14 h-14 rounded-2xl overflow-hidden flex items-center justify-center text-xl font-bold text-white flex-shrink-0 border-2"
                   style="background:linear-gradient(135deg,#b91c1c,#f87171);border-color:rgba(201,168,76,0.4)">
                <img v-if="profilForm.foto_preview" :src="profilForm.foto_preview" class="w-full h-full object-cover" />
                <span v-else>{{ currentUser.initial }}</span>
              </div>
              <div>
                <p class="text-white font-bold text-base leading-tight" style="font-family:'Playfair Display',serif">{{ currentUser.name }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full font-semibold" style="background:rgba(201,168,76,0.2);color:#c9a84c">Tamu</span>
              </div>
            </div>
            <button @click="showProfilModal = false"
                    class="relative z-10 w-7 h-7 rounded-lg flex items-center justify-center text-white/60 hover:text-white hover:bg-white/15 transition-all text-xl">×</button>
          </div>
          <!-- Form -->
          <div class="px-6 py-5 space-y-4 max-h-[65vh] overflow-y-auto">
            <!-- Foto -->
            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Foto Profil</label>
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl overflow-hidden flex items-center justify-center text-lg font-bold text-white flex-shrink-0"
                     style="background:linear-gradient(135deg,#b91c1c,#f87171)">
                  <img v-if="profilForm.foto_preview" :src="profilForm.foto_preview" class="w-full h-full object-cover" />
                  <span v-else>{{ currentUser.initial }}</span>
                </div>
                <div>
                  <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition-colors"
                         style="border:1px solid #e8ddd0;color:#7f1d1d;background:#faf6f1"
                         onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#faf6f1'">
                    📷 Pilih Foto
                    <input type="file" accept="image/*" class="hidden" @change="handleProfilFotoChange" />
                  </label>
                  <p class="text-[10px] mt-1" style="color:#a07850">JPG, PNG maks. 2MB</p>
                </div>
              </div>
            </div>
            <!-- Nama -->
            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Nama Lengkap</label>
              <input v-model="profilForm.nama_user" type="text"
                     class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                     style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                     onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                     onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'" />
            </div>
            <!-- Email -->
            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Email</label>
              <input v-model="profilForm.email" type="email"
                     class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                     style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                     onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                     onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'" />
            </div>
            <!-- Ubah Password -->
            <div class="pt-2 border-t" style="border-color:#f0e8dc">
              <p class="text-[10px] font-bold tracking-widest uppercase mb-3" style="color:#7f1d1d">Ubah Password</p>
              <div class="space-y-3">
                <div>
                  <label class="block text-[10px] font-semibold mb-1.5" style="color:#a07850">Password Lama</label>
                  <div class="relative">
                    <input v-model="profilForm.password_lama" :type="profilShowPass.lama ? 'text' : 'password'"
                           placeholder="Masukkan password lama"
                           class="w-full px-4 py-2.5 pr-10 rounded-xl text-sm outline-none transition-all"
                           style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                           onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
                    <button type="button" @click="profilShowPass.lama = !profilShowPass.lama"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-sm" style="color:#a07850">
                      {{ profilShowPass.lama ? '🙈' : '👁️' }}
                    </button>
                  </div>
                </div>
                <div>
                  <label class="block text-[10px] font-semibold mb-1.5" style="color:#a07850">Password Baru</label>
                  <div class="relative">
                    <input v-model="profilForm.password_baru" :type="profilShowPass.baru ? 'text' : 'password'"
                           placeholder="Min. 6 karakter (kosongkan jika tidak diubah)"
                           class="w-full px-4 py-2.5 pr-10 rounded-xl text-sm outline-none transition-all"
                           style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                           onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
                    <button type="button" @click="profilShowPass.baru = !profilShowPass.baru"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-sm" style="color:#a07850">
                      {{ profilShowPass.baru ? '🙈' : '👁️' }}
                    </button>
                  </div>
                </div>
                <div>
                  <label class="block text-[10px] font-semibold mb-1.5" style="color:#a07850">Konfirmasi Password Baru</label>
                  <div class="relative">
                    <input v-model="profilForm.password_konfirm" :type="profilShowPass.konfirm ? 'text' : 'password'"
                           placeholder="Ulangi password baru"
                           class="w-full px-4 py-2.5 pr-10 rounded-xl text-sm outline-none transition-all"
                           style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                           onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
                    <button type="button" @click="profilShowPass.konfirm = !profilShowPass.konfirm"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-sm" style="color:#a07850">
                      {{ profilShowPass.konfirm ? '🙈' : '👁️' }}
                    </button>
                  </div>
                  <p v-if="profilForm.password_baru && profilForm.password_konfirm && profilForm.password_baru !== profilForm.password_konfirm"
                     class="text-xs mt-1" style="color:#b91c1c">Password tidak cocok</p>
                </div>
              </div>
            </div>
            <!-- Alert -->
            <div v-if="profilAlert.show"
                 class="flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium"
                 :style="profilAlert.type === 'success'
                   ? 'background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0'
                   : 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca'">
              {{ profilAlert.type === 'success' ? '✅' : '⚠️' }} {{ profilAlert.msg }}
            </div>
          </div>
          <!-- Footer Modal -->
          <div class="px-6 py-4 flex justify-end gap-3 border-t" style="background:#faf6f1;border-color:#f0e8dc">
            <button @click="resetProfilForm"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors"
                    style="border:1px solid #e8ddd0;color:#7f1d1d"
                    onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='transparent'">
              Reset
            </button>
            <button @click="saveProfil" :disabled="profilLoading"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                    style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              {{ profilLoading ? '⏳ Menyimpan...' : '💾 Simpan Profil' }}
            </button>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'

const BASE_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000'

const mobileMenu    = ref(false)
const isLoggedIn    = ref(false)
const showDropdown  = ref(false)
const dropdownRef   = ref(null)
const showProfilModal = ref(false)
const profilLoading = ref(false)
const profilAlert   = ref({ show: false, type: 'success', msg: '' })
const profilShowPass = ref({ lama: false, baru: false, konfirm: false })

const currentUser = ref({
  name: 'Tamu',
  initial: 'T',
  role: 'tamu',
  foto: null,
  id: null,
  email: ''
})

const profilForm = ref({
  nama_user: '',
  email: '',
  password_lama: '',
  password_baru: '',
  password_konfirm: '',
  foto_file: null,
  foto_preview: null
})

const navLinks = [
  { label: 'Home',    path: '/tamu/tamu' },
  { label: 'Rooms',   path: '/tamu/rooms' },
  { label: 'Pesanan', path: '/tamu/pesanan' },
  { label: 'Contact', path: '/tamu/contact' },
]

const features = [
  {
    icon: '🌟',
    title: 'Pelayanan Premium',
    desc: 'Tim profesional kami siap melayani Anda 24 jam sehari, 7 hari seminggu dengan standar kelas dunia.'
  },
  {
    icon: '🏊',
    title: 'Fasilitas Lengkap',
    desc: 'Nikmati kolam renang infinity, spa mewah, gym modern, dan restoran fine dining kami.'
  },
  {
    icon: '📍',
    title: 'Lokasi Strategis',
    desc: 'Berada di jantung kota, mudah dijangkau dan dekat dengan berbagai pusat perbelanjaan & wisata.'
  },
]

const highlightRooms = ref([])
const loadingRooms = ref(true)

const fallbackImages = [
  'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1631049552240-59c37f38802b?w=600&auto=format&fit=crop',
]

function getRoomImage(foto, index) {
  if (foto && foto !== 'NULL' && foto !== 'null') {
    if (foto.startsWith('http')) return foto
    return `${BASE_URL}/storage/${foto}`
  }
  return fallbackImages[index % fallbackImages.length]
}

function formatRupiah(amount) {
  if (!amount && amount !== 0) return 'Rp -'
  return 'Rp ' + Number(amount).toLocaleString('id-ID')
}

async function fetchHighlightRooms() {
  loadingRooms.value = true
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const headers = {
      'Accept': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {})
    }
    const res = await fetch(`${BASE_URL}/api/tipe-kamar`, { headers })
    if (!res.ok) throw new Error(`HTTP ${res.status}`)
    const data = await res.json()
    const list = Array.isArray(data) ? data : (data.data ?? [])
    // Ambil maksimal 3 tipe kamar saja untuk highlight
    highlightRooms.value = list.slice(0, 3).map((t, i) => ({
      name : t.nama_tipe_kamar ?? `Tipe ${t.id_tipe_kamar}`,
      badge: t.nama_tipe_kamar ?? '-',
      bed  : getBedType(t.nama_tipe_kamar),
      size : getRoomSize(t.nama_tipe_kamar),
      price: formatRupiah(t.harga),
      image: getRoomImage(t.foto, i),
    }))
  } catch (err) {
    console.error('Gagal fetch tipe kamar:', err)
    // Fallback data jika API gagal
    highlightRooms.value = [
      { name: 'Superior Room', badge: 'Superior', bed: 'Queen Bed', size: '32 m²', price: 'Rp 1.900.000', image: fallbackImages[0] },
      { name: 'Deluxe Room',   badge: 'Deluxe',   bed: 'King Bed',  size: '40 m²', price: 'Rp 2.500.000', image: fallbackImages[1] },
      { name: 'Executive Suite', badge: 'Suite',  bed: 'King Bed',  size: '65 m²', price: 'Rp 4.500.000', image: fallbackImages[2] },
    ]
  } finally {
    loadingRooms.value = false
  }
}

function getBedType(nama) {
  if (!nama) return 'Queen Bed'
  const n = nama.toLowerCase()
  if (n.includes('suite') || n.includes('deluxe')) return 'King Bed'
  if (n.includes('superior')) return 'Queen Bed'
  return 'Double Bed'
}

function getRoomSize(nama) {
  if (!nama) return '30 m²'
  const n = nama.toLowerCase()
  if (n.includes('suite')) return '65 m²'
  if (n.includes('deluxe')) return '40 m²'
  if (n.includes('superior')) return '32 m²'
  return '25 m²'
}

const hotelFacilities = [
  { icon: '🏊', label: 'Kolam Renang', desc: 'Infinity pool dengan pemandangan kota' },
  { icon: '💆', label: 'Spa & Wellness', desc: 'Relaksasi tubuh dan pikiran' },
  { icon: '🍽️', label: 'Fine Dining', desc: 'Restoran mewah berkelas internasional' },
  { icon: '🏋️', label: 'Gym Modern', desc: 'Peralatan fitness lengkap & terkini' },
  { icon: '📶', label: 'WiFi Cepat', desc: 'Koneksi internet high-speed di seluruh area' },
  { icon: '🅿️', label: 'Parkir Luas', desc: 'Area parkir aman dan luas' },
  { icon: '🚗', label: 'Airport Transfer', desc: 'Antar jemput bandara tersedia' },
  { icon: '🎭', label: 'Meeting Room', desc: 'Ruang meeting profesional siap pakai' },
]



function goToLogin() {
  window.location.href = '/'
}

function handleLogout() {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('current_user')
  isLoggedIn.value = false
  window.location.href = '/'
}

function resetProfilForm() {
  profilForm.value = {
    nama_user: currentUser.value.name,
    email: currentUser.value.email,
    password_lama: '',
    password_baru: '',
    password_konfirm: '',
    foto_file: null,
    foto_preview: currentUser.value.foto
  }
  showProfilModal.value = false
}

function handleProfilFotoChange(e) {
  const file = e.target.files[0]
  if (!file) return
  profilForm.value.foto_file = file
  const reader = new FileReader()
  reader.onload = (ev) => { profilForm.value.foto_preview = ev.target.result }
  reader.readAsDataURL(file)
}

async function saveProfil() {
  if (profilForm.value.password_baru && profilForm.value.password_baru !== profilForm.value.password_konfirm) {
    profilAlert.value = { show: true, type: 'error', msg: 'Password baru tidak cocok.' }
    return
  }
  profilLoading.value = true
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const fd = new FormData()
    fd.append('nama_user', profilForm.value.nama_user)
    fd.append('email', profilForm.value.email)
    if (profilForm.value.password_lama) fd.append('password_lama', profilForm.value.password_lama)
    if (profilForm.value.password_baru) fd.append('password_baru', profilForm.value.password_baru)
    if (profilForm.value.foto_file) fd.append('foto', profilForm.value.foto_file)
    fd.append('_method', 'PUT')

    const userId = currentUser.value.id
    const res = await fetch(`${BASE_URL}/api/users/${userId}`, {
      method: 'POST',
      headers: { 'Accept': 'application/json', Authorization: `Bearer ${token}` },
      body: fd
    })
    if (!res.ok) {
      const err = await res.json().catch(() => ({}))
      throw new Error(err.message ?? `HTTP ${res.status}`)
    }
    const result = await res.json()
    const updated = result.data ?? {}
    const fotoUrl = _normalizeFoto(updated.foto) ?? currentUser.value.foto

    currentUser.value.name    = profilForm.value.nama_user
    currentUser.value.initial = profilForm.value.nama_user[0].toUpperCase()
    currentUser.value.email   = profilForm.value.email
    currentUser.value.foto    = fotoUrl

    try {
      localStorage.setItem('current_user', JSON.stringify({
        id_user  : currentUser.value.id,
        nama_user: profilForm.value.nama_user,
        email    : profilForm.value.email,
        role     : currentUser.value.role,
        foto     : fotoUrl,
      }))
    } catch {}

    profilForm.value.password_lama = ''
    profilForm.value.password_baru = ''
    profilForm.value.password_konfirm = ''
    profilForm.value.foto_file = null

    profilAlert.value = { show: true, type: 'success', msg: 'Profil berhasil diperbarui!' }
    setTimeout(() => { profilAlert.value.show = false }, 3000)
  } catch (err) {
    profilAlert.value = { show: true, type: 'error', msg: err.message ?? 'Gagal menyimpan profil.' }
  } finally {
    profilLoading.value = false
  }
}

function _normalizeFoto(foto) {
  if (!foto) return null
  if (foto.startsWith('http://') || foto.startsWith('https://')) return foto
  return BASE_URL + foto
}

function _applyProfile(profile) {
  if (!profile || !profile.nama_user) return
  const fotoNormalized = _normalizeFoto(profile.foto)
  const idUser = profile.id_user ?? profile.id ?? currentUser.value.id
  currentUser.value = {
    name   : profile.nama_user,
    initial: profile.nama_user[0].toUpperCase(),
    role   : profile.role  ?? currentUser.value.role,
    foto   : fotoNormalized ?? currentUser.value.foto,
    id     : idUser,
    email  : profile.email ?? currentUser.value.email
  }
  try {
    localStorage.setItem('current_user', JSON.stringify({
      id_user  : idUser,
      nama_user: profile.nama_user,
      email    : profile.email  ?? currentUser.value.email,
      role     : profile.role   ?? currentUser.value.role,
      foto     : fotoNormalized ?? null,
    }))
  } catch {}
  profilForm.value.nama_user = profile.nama_user
  profilForm.value.email = profile.email ?? ''
  profilForm.value.foto_preview = fotoNormalized ?? null
}

async function fetchCurrentUser() {
  isLoggedIn.value = !!localStorage.getItem('auth_token')
  if (!isLoggedIn.value) return

  const token = localStorage.getItem('auth_token') ?? ''
  try {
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
        profilForm.value.nama_user = currentUser.value.name
        profilForm.value.email = currentUser.value.email
        profilForm.value.foto_preview = currentUser.value.foto
      } catch {}
    }

    const userId = currentUser.value.id
    if (!userId) return

    const res = await fetch(`${BASE_URL}/api/users/${userId}`, {
      headers: { 'Accept': 'application/json', Authorization: `Bearer ${token}` }
    })
    if (!res.ok) return

    const data = await res.json()
    let profile = data.data ?? data
    if (Array.isArray(profile)) {
      profile = profile.find(u => String(u.id_user ?? u.id) === String(userId)) ?? profile[0] ?? {}
    }
    _applyProfile(profile)
  } catch (err) {
    console.error('[fetchCurrentUser] Gagal fetch user:', err)
  }
}

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    showDropdown.value = false
  }
}

onMounted(async () => {
  const token = localStorage.getItem('auth_token')
  if (!token) { window.location.href = '/'; return }
  try {
    const u = JSON.parse(localStorage.getItem('current_user') ?? '{}')
    if ((u.role ?? '') !== 'tamu') { window.location.href = '/'; return }
  } catch { window.location.href = '/'; return }
  await fetchCurrentUser()
  await fetchHighlightRooms()
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');
* { font-family: 'DM Sans', sans-serif; }
.dropdown-fade-enter-active, .dropdown-fade-leave-active {
  transition: opacity 0.15s ease, transform 0.15s ease;
}
.dropdown-fade-enter-from, .dropdown-fade-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}
.modal-fade-enter-active, .modal-fade-leave-active {
  transition: opacity 0.25s ease;
}
.modal-fade-enter-from, .modal-fade-leave-to {
  opacity: 0;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
@keyframes bounce {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(6px); }
}
.animate-bounce {
  animation: bounce 1.2s infinite;
}
</style>