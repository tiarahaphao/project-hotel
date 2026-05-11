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
                <button @click="showDropdown = false; showPesananku = true"
                       class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                       style="color:#3b1a0e">
                  <span class="text-base">📋</span> Pesananku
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
      <a v-for="nav in navLinks" :key="nav.label" :href="nav.path" class="text-sm font-medium"
        style="color:#7a5c44">{{ nav.label }}</a>
      <button v-if="!isLoggedIn" @click="goToLogin" class="px-5 py-2 rounded-xl text-sm font-semibold text-white w-fit" style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">Log in</button>
      <button v-else @click="handleLogout" class="px-5 py-2 rounded-xl text-sm font-semibold w-fit" style="border:1px solid #e8ddd0;color:#7f1d1c">Logout</button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="py-14 px-6 relative overflow-hidden" style="background:linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%)">
    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 80%, #c9a84c 0%, transparent 50%), radial-gradient(circle at 80% 20%, #fbbf24 0%, transparent 50%)"></div>
    <div class="relative max-w-3xl mx-auto text-center">
      <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-3" style="color:#c9a84c">Langkah Terakhir</p>
      <h1 class="text-3xl md:text-4xl font-bold text-white mb-3 leading-tight" style="font-family:'Playfair Display',serif">
        Konfirmasi Reservasi Grand Hotel
      </h1>
      <p class="text-sm md:text-base" style="color:#e8c9a0">Lengkapi data di bawah untuk menyelesaikan pemesanan Anda.</p>
    </div>
  </section>

  <!-- Step Indicator -->
  <div class="max-w-2xl mx-auto px-6 py-6">
    <div class="flex items-center justify-center gap-2">
      <div v-for="(step, i) in steps" :key="i" class="flex items-center gap-2">
        <div class="flex items-center gap-2">
          <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300"
              :style="currentStep > i
                ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff'
                : currentStep === i
                ? 'background:linear-gradient(135deg,#7f1d1d, #b91c1c);color:#fff;box-shadow:0 0 0 3px rgba(185,28,28,0.2)'
                : 'background:#e8ddd0;color:#a07850'">
            <svg v-if="currentStep > i" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span v-else>{{ i + 1 }}</span>
          </div>
          <span class="text-xs font-semibold hidden sm:block"
               :style="currentStep >= i ? 'color:#7f1d1d' : 'color:#a07850'">{{ step }}</span>
        </div>
        <div v-if="i < steps.length - 1" class="w-6 md:w-12 h-0.5 transition-all duration-300"
            :style="currentStep > i ? 'background:linear-gradient(90deg,#7f1d1d,#b91c1c)' : 'background:#e8ddd0'"></div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="max-w-7xl mx-auto px-6 pb-20">
    <div class="flex flex-col lg:flex-row gap-8 items-start">

      <!-- FORM AREA -->
      <div class="flex-1 min-w-0">

        <!-- STEP 0: Kamar & Tanggal -->
        <transition name="step-fade" mode="out-in">
        <div v-if="currentStep === 0" key="s0">
          <div class="mb-5">
            <h2 class="text-xl font-bold mb-1" style="color:#3b1a0e;font-family:'Playfair Display',serif">Pilih Kamar & Tanggal</h2>
            <p class="text-sm" style="color:#a07850">Tentukan tanggal menginap dan kamar pilihan Anda.</p>
          </div>

          <!-- Tanggal -->
          <div class="rounded-2xl p-5 mb-4" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
            <p class="text-xs font-bold uppercase tracking-widest mb-4" style="color:#7f1d1d">Tanggal Menginap</p>
            
            <div class="mb-4 px-4 py-3 rounded-xl flex items-start gap-3" style="background:#fef9c3;border:1px solid #fde68a">
              <span class="text-lg">⏰</span>
              <div class="text-xs">
                <p class="font-bold" style="color:#854d0e">Kebijakan Check-in / Check-out</p>
                <p style="color:#854d0e">✅ Check-in: mulai pukul <strong>13:00 WIB</strong></p>
                <p style="color:#854d0e">✅ Check-out: maksimal pukul <strong>12:00 WIB</strong></p>
                <p style="color:#b91c1c">⚠️ Denda keterlambatan check-out: <strong>Rp 50.000/jam</strong></p>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Check-in</label>
                <div class="flex items-center gap-2 rounded-xl px-3 py-2.5" style="border:1px solid #e8ddd0;background:#faf6f1">
                  <svg class="w-4 h-4 shrink-0" style="color:#b91c1c" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/> <line x1="16" y1="2" x2="16" y2="6"/> <line x1="8" y1="2" x2="8" y2="6"/> <line x1="3" y1="10" x2="21" y2="10"/>
                  </svg>
                  <input v-model="form.checkIn" type="date" :min="today"
                        class="flex-1 bg-transparent text-sm outline-none" style="color:#3b1a0e"
                        @change="onCheckInChange" />
                </div>
                <p v-if="errors.checkIn" class="text-xs mt-1" style="color:#b91c1c">{{ errors.checkIn }}</p>
                <p v-if="errors.checkInTime" class="text-xs mt-1" style="color:#b91c1c">{{ errors.checkInTime }}</p>
              </div>
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Check-out</label>
                <div class="flex items-center gap-2 rounded-xl px-3 py-2.5" style="border:1px solid #e8ddd0;background:#faf6f1">
                  <svg class="w-4 h-4 shrink-0" style="color:#b91c1c" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/> <line x1="16" y1="2" x2="16" y2="6"/> <line x1="8" y1="2" x2="8" y2="6"/> <line x1="3" y1="10" x2="21" y2="10"/>
                  </svg>
                  <input v-model="form.checkOut" type="date" :min="minCheckOut" @change="onCheckOutChange()"
                        class="flex-1 bg-transparent text-sm outline-none" style="color:#3b1a0e" />
                </div>
                <p v-if="errors.checkOut" class="text-xs mt-1" style="color:#b91c1c">{{ errors.checkOut }}</p>
              </div>
            </div>
            <div v-if="nights > 0" class="mt-3 flex items-center gap-2 px-3 py-2 rounded-xl" style="background:#faf6f1;border:1px solid #e8ddd0">
              <span style="color:#c9a84c">🌙</span>
              <span class="text-sm font-semibold" style="color:#7a5c44">{{ nights }} malam</span>
              <span class="text-xs" style="color:#a07850">({{ formatDate(form.checkIn) }} – {{ formatDate(form.checkOut) }})</span>
            </div>
            <div class="mt-2 text-xs" style="color:#c9a84c">
              ⏰ Check-in mulai pukul 13:00 WIB | Check-out maksimal pukul 12:00 WIB
            </div>
            <div class="mt-1 text-xs" style="color:#b91c1c">
              ⚠️ Denda keterlambatan check-out: Rp 50.000/jam
            </div>
          </div>

          <!-- Pilih Kamar -->
          <div class="rounded-2xl p-5" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
            <p class="text-xs font-bold uppercase tracking-widest mb-4" style="color:#7f1d1d">Pilih Kamar</p>
            <div v-if="loadingRooms" class="text-center py-8">
              <div class="inline-block w-8 h-8 border-4 border-red-200 border-t-red-600 rounded-full animate-spin"></div>
            </div>
            <div v-else class="flex flex-col gap-3">
              <div v-for="room in availableRooms" :key="room.id"
                  @click="onRoomSelect(room)"
                  class="flex items-center gap-4 p-3 rounded-xl cursor-pointer transition-all duration-200"
                  :style="form.selectedRoom?.id === room.id
                    ? 'border:2px solid #b91c1c;background:#fef2f2'
                    : 'border:1px solid #e8ddd0;background:#faf6f1'">
                <img :src="room.image" :alt="room.name" class="w-20 h-16 rounded-lg object-cover shrink-0" />
                <div class="flex-1 min-w-0">
                  <span class="text-xs px-2 py-0.5 rounded-full font-bold inline-block mb-1"
                       :style="room.type === 'Suite' ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff'
                              : room.type === 'Deluxe' ? 'background:linear-gradient(135deg, #c9a84c,#f0d080);color:#3b1a0e'
                              : 'background:#e8ddd0;color:#7a5c44'">{{ room.type }}</span>
                  <p class="font-bold text-sm" style="color:#3b1a0e;font-family:'Playfair Display',serif">{{ room.name }}</p>
                  <p class="text-xs" style="color:#a07850">{{ room.bed }} · {{ room.size }}</p>
                </div>
                <div class="text-right shrink-0">
                  <p class="font-bold text-base" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(room.price) }}</p>
                  <p class="text-[10px]" style="color:#a07850">/malam</p>
                </div>
                <div class="w-5 h-5 rounded-full border-2 shrink-0 flex items-center justify-center"
                    :style="form.selectedRoom?.id === room.id ? 'border-color:#b91c1c;background:#b91c1c' : 'border-color:#d0c4b8'">
                  <div v-if="form.selectedRoom?.id === room.id" class="w-2 h-2 rounded-full bg-white"></div>
                </div>
              </div>
            </div>
            <p v-if="errors.selectedRoom" class="text-xs mt-2" style="color:#b91c1c">{{ errors.selectedRoom }}</p>

            <!-- Jumlah Kamar -->
            <transition name="dropdown-fade">
              <div v-if="form.selectedRoom" class="mt-4 pt-4" style="border-top:1px solid #f0e8dc">
                <div class="flex items-center justify-between">
                  <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest mb-0.5" style="color:#a07850">Jumlah Kamar</label>
                    <p class="text-xs" style="color:#a07850">
                      <span v-if="availabilityLoading">Mengecek ketersediaan...</span>
                      <span v-else>Tersedia {{ maxKamar }} kamar untuk tanggal dipilih</span>
                    </p>
                  </div>
                  <div class="flex items-center gap-3 rounded-xl px-4 py-2.5" style="border:1px solid #e8ddd0;background:#faf6f1">
                    <button @click="form.jumlahKamar = Math.max(1, form.jumlahKamar - 1)"
                           class="w-7 h-7 rounded-full flex items-center justify-center text-lg leading-none transition-all"
                           style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff">−</button>
                    <span class="w-8 text-center text-sm font-bold" style="color:#3b1a0e">{{ form.jumlahKamar }}</span>
                    <button @click="form.jumlahKamar = Math.min(maxKamar, form.jumlahKamar + 1)"
                           :disabled="form.jumlahKamar >= maxKamar"
                           class="w-7 h-7 rounded-full text-white flex items-center justify-center text-lg leading-none shadow-md disabled:opacity-40 disabled:cursor-not-allowed"
                           style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">+</button>
                  </div>
                </div>
                <p v-if="errors.jumlahKamar" class="text-xs mt-1" style="color:#b91c1c">{{ errors.jumlahKamar }}</p>

                <div class="mt-4 pt-4" style="border-top:1px solid #f0e8dc">
                  <label class="block text-[10px] font-bold uppercase tracking-widest mb-2" style="color:#a07850">Nomor Kamar</label>
                  <div class="flex items-center gap-2 px-3 py-2.5 rounded-xl" style="background:#fef9c3;border:1px solid #fde68a">
                    <span class="text-base">🛎️</span>
                    <span class="text-xs font-semibold" style="color:#854d0e">Nomor kamar akan ditentukan oleh resepsionis saat check-in</span>
                  </div>
                </div>
              </div>
            </transition>
          </div>

          <div class="mt-5 flex justify-end">
            <button @click="goStep(1)"
                   class="px-8 py-3 rounded-xl font-semibold text-sm text-white shadow-lg transition-all hover:shadow-xl hover:-translate-y-0.5 flex items-center gap-2"
                   style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              Lanjutkan
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </button>
          </div>
        </div>
        </transition>

        <!-- STEP 1: Data Tamu -->
        <transition name="step-fade" mode="out-in">
        <div v-if="currentStep === 1" key="s1">
          <div class="mb-5">
            <h2 class="text-xl font-bold mb-1" style="color:#3b1a0e;font-family:'Playfair Display',serif">Data Tamu</h2>
            <p class="text-sm" style="color:#a07850">Isi data diri dan informasi menginap Anda.</p>
          </div>
          <div class="rounded-2xl p-5 space-y-4" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
            <p class="text-xs font-bold uppercase tracking-widest" style="color:#7f1d1d">Informasi Tamu</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Nama Lengkap *</label>
                <input v-model="form.namaLengkap" type="text" placeholder="Masukkan nama lengkap"
                      class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                      style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                      onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                      onblur="this.style.boxShadow='none';this.style.borderColor='#e8ddd0'" />
                <p v-if="errors.namaLengkap" class="text-xs mt-1" style="color:#b91c1c">{{ errors.namaLengkap }}</p>
              </div>
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Email *</label>
                <input v-model="form.email" type="email" placeholder="email@contoh.com"
                      class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                      style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                      onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                      onblur="this.style.boxShadow='none';this.style.borderColor='#e8ddd0'" />
                <p v-if="errors.email" class="text-xs mt-1" style="color:#b91c1c">{{ errors.email }}</p>
              </div>
              <div>
                <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Jumlah Kamar *</label>
                <div class="flex items-center gap-3 rounded-xl px-4 py-2.5" style="border:1px solid #e8ddd0;background:#faf6f1">
                  <button @click="form.jumlahKamar = Math.max(1, form.jumlahKamar - 1)"
                         class="w-7 h-7 rounded-full flex items-center justify-center text-lg leading-none transition-all"
                         style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff">−</button>
                  <span class="flex-1 text-center text-sm font-bold" style="color:#3b1a0e">{{ form.jumlahKamar }} kamar</span>
                  <button @click="form.jumlahKamar = Math.min(maxKamar, form.jumlahKamar + 1)"
                         :disabled="form.jumlahKamar >= maxKamar"
                         class="w-7 h-7 rounded-full text-white flex items-center justify-center text-lg leading-none shadow-md disabled:opacity-40 disabled:cursor-not-allowed"
                         style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">+</button>
                </div>
                <p v-if="errors.jumlahKamar" class="text-xs mt-1" style="color:#b91c1c">{{ errors.jumlahKamar }}</p>
              </div>
            </div>
            <div>
              <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">
                Catatan Khusus <span style="color:#c9a84c;font-weight:400">(opsional)</span>
              </label>
              <textarea v-model="form.catatan" rows="3"
                       placeholder="Contoh: minta kamar lantai atas, extra bed, dll."
                       class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all resize-none"
                       style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                       onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                       onblur="this.style.boxShadow='none';this.style.borderColor='#e8ddd0'"></textarea>
            </div>
          </div>
          <div class="mt-5 flex justify-between gap-3">
            <button @click="goStep(0)" class="px-6 py-3 rounded-xl font-semibold text-sm flex items-center gap-2 transition-all"
                   style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff"
                   @mouseover="$event.currentTarget.style.background='#faf6f1'"
                   @mouseleave="$event.currentTarget.style.background='#fff'">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
              Kembali
            </button>
            <button @click="goStep(2)" class="px-8 py-3 rounded-xl font-semibold text-sm text-white shadow-lg transition-all hover:shadow-xl hover:-translate-y-0.5 flex items-center gap-2"
                   style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              Lanjutkan
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </button>
          </div>
        </div>
        </transition>

        <!-- STEP 2: Pembayaran -->
        <transition name="step-fade" mode="out-in">
        <div v-if="currentStep === 2" key="s2">
          <div class="mb-5">
            <h2 class="text-xl font-bold mb-1" style="color:#3b1a0e;font-family:'Playfair Display',serif">Metode Pembayaran</h2>
            <p class="text-sm" style="color:#a07850">Pilih cara pembayaran yang paling nyaman untuk Anda.</p>
          </div>

          <div class="rounded-2xl p-5 mb-4" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
            <p class="text-xs font-bold uppercase tracking-widest mb-4" style="color:#7f1d1d">Metode Pembayaran</p>

            <!-- Peringatan untuk total > 500rb -->
            <div v-if="total > 500000" class="mb-4 px-4 py-3 rounded-xl flex items-start gap-3" style="background:#fef9c3;border:1px solid #fde68a">
              <span class="text-lg">⚠️</span>
              <div>
                <p class="text-sm font-bold" style="color:#854d0e">Total pemesanan di atas Rp 500.000</p>
                <p class="text-xs" style="color:#854d0e">Sesuai kebijakan hotel, Anda WAJIB melakukan pembayaran via Transfer Bank dan mengunggah bukti transfer.</p>
              </div>
            </div>

            <!-- Pilihan metode: Transfer Bank dan Tunai -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <!-- Transfer Bank -->
              <div 
                  @click="selectPaymentMethod('transfer')"
                  class="flex items-center gap-3 p-4 rounded-xl cursor-pointer transition-all duration-200"
                  :style="form.paymentMethod === 'transfer'
                    ? 'border:2px solid #b91c1c;background:#fef2f2'
                    : 'border:1px solid #e8ddd0;background:#faf6f1'">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl shrink-0"
                    :style="form.paymentMethod === 'transfer' ? 'background:#fee2e2' : 'background:#fff;border:1px solid #e8ddd0'">
                  🏦
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-bold" style="color:#3b1a0e">Transfer Bank</p>
                  <p class="text-xs" style="color:#a07850">Transfer via rekening bank hotel</p>
                </div>
                <div class="w-5 h-5 rounded-full border-2 shrink-0 flex items-center justify-center"
                    :style="form.paymentMethod === 'transfer' ? 'border-color:#b91c1c;background:#b91c1c' : 'border-color:#d0c4b8'">
                  <div v-if="form.paymentMethod === 'transfer'" class="w-2 h-2 rounded-full bg-white"></div>
                </div>
              </div>

              <!-- Tunai - hanya tersedia jika total <= 500.000 -->
              <div 
                  v-if="total <= 500000"
                  @click="selectPaymentMethod('tunai')"
                  class="flex items-center gap-3 p-4 rounded-xl cursor-pointer transition-all duration-200"
                  :style="form.paymentMethod === 'tunai'
                    ? 'border:2px solid #b91c1c;background:#fef2f2'
                    : 'border:1px solid #e8ddd0;background:#faf6f1'">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl shrink-0"
                    :style="form.paymentMethod === 'tunai' ? 'background:#fee2e2' : 'background:#fff;border:1px solid #e8ddd0'">
                  💵
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-bold" style="color:#3b1a0e">Tunai</p>
                  <p class="text-xs" style="color:#a07850">Bayar tunai saat check-in di hotel</p>
                </div>
                <div class="w-5 h-5 rounded-full border-2 shrink-0 flex items-center justify-center"
                    :style="form.paymentMethod === 'tunai' ? 'border-color:#b91c1c;background:#b91c1c' : 'border-color:#d0c4b8'">
                  <div v-if="form.paymentMethod === 'tunai'" class="w-2 h-2 rounded-full bg-white"></div>
                </div>
              </div>

              <!-- Pesan bahwa tunai tidak tersedia untuk total > 500rb -->
              <div v-if="total > 500000" class="flex items-center gap-3 p-4 rounded-xl opacity-60 cursor-not-allowed"
                   style="border:1px solid #e8ddd0;background:#faf6f1">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl shrink-0" style="background:#fff;border:1px solid #e8ddd0">
                  💵
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm font-bold" style="color:#3b1a0e">Tunai</p>
                  <p class="text-xs" style="color:#a07850">Tidak tersedia untuk total > Rp 500.000</p>
                </div>
              </div>
            </div>

            <p v-if="errors.paymentMethod" class="text-xs mt-2" style="color:#b91c1c">{{ errors.paymentMethod }}</p>

            <!-- Transfer Bank Detail -->
            <transition name="dropdown-fade">
              <div v-if="form.paymentMethod === 'transfer'" class="mt-4 rounded-xl p-4 space-y-3" style="background:#faf6f1;border:1px solid #e8ddd0">
                <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#7f1d1d">Instruksi Transfer Bank</p>
                
                <div class="rounded-xl overflow-hidden" style="border:1px solid #e8ddd0">
                  <div class="px-4 py-2.5 flex justify-between items-center" style="background:#fff;border-bottom:1px solid #f0e8dc">
                    <span class="text-xs" style="color:#7a5c44">Bank</span>
                    <span class="text-xs font-bold" style="color:#3b1a0e">BCA / Mandiri / BNI</span>
                  </div>
                  <div class="px-4 py-2.5 flex justify-between items-center" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
                    <span class="text-xs" style="color:#7a5c44">No. Rekening</span>
                    <span class="text-xs font-bold" style="color:#7f1d1d">1234-5678-9012</span>
                  </div>
                  <div class="px-4 py-2.5 flex justify-between items-center" style="background:#fff;border-bottom:1px solid #f0e8dc">
                    <span class="text-xs" style="color:#7a5c44">Atas Nama</span>
                    <span class="text-xs font-bold" style="color:#3b1a0e">Grand Hotel & Resort</span>
                  </div>
                  <div class="px-4 py-2.5 flex justify-between items-center" style="background:#faf6f1">
                    <span class="text-xs" style="color:#7a5c44">Jumlah Transfer</span>
                    <span class="text-sm font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(total) }}</span>
                  </div>
                </div>

                <div class="flex items-start gap-3 p-3 rounded-xl" style="background:#fef9c3;border:1px solid #fde68a">
                  <span class="text-base shrink-0">💡</span>
                  <p class="text-xs" style="color:#92400e">Upload bukti transfer dapat dilakukan di halaman <strong>Pesananku</strong> setelah reservasi berhasil dibuat.</p>
                </div>
              </div>
            </transition>

            <!-- Tunai Detail dengan Tombol Pesan Langsung -->
            <transition name="dropdown-fade">
              <div v-if="form.paymentMethod === 'tunai' && total <= 500000" class="mt-4 rounded-xl overflow-hidden" style="border:1px solid #e8ddd0">
                <div class="flex items-start gap-3 p-4" style="background:#faf6f1">
                  <span class="text-2xl">💵</span>
                  <div class="flex-1">
                    <p class="text-sm font-bold mb-1" style="color:#3b1a0e">Bayar di Tempat (Tunai)</p>
                    <p class="text-xs" style="color:#7a5c44">Pembayaran dilakukan saat check-in di front desk.</p>
                    <p class="text-xs mt-2 font-semibold" style="color:#b91c1c">⚠️ Pesanan akan menunggu konfirmasi dari resepsionis.</p>
                  </div>
                </div>
                <div class="px-4 pb-4 pt-1 space-y-1.5" style="background:#faf6f1;border-top:1px dashed #e8ddd0">
                  <p class="text-[10px] font-bold uppercase tracking-widest mb-2" style="color:#a07850">Ringkasan Pesanan</p>
                  <div class="flex justify-between text-xs"><span style="color:#7a5c44">Tipe Kamar</span><span class="font-semibold" style="color:#3b1a0e">{{ form.selectedRoom?.name ?? '-' }}</span></div>
                  <div class="flex justify-between text-xs"><span style="color:#7a5c44">Check-in</span><span class="font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkIn) }}</span></div>
                  <div class="flex justify-between text-xs"><span style="color:#7a5c44">Check-out</span><span class="font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkOut) }}</span></div>
                  <div class="flex justify-between text-xs"><span style="color:#7a5c44">Jumlah Kamar</span><span class="font-semibold" style="color:#3b1a0e">{{ form.jumlahKamar }} kamar</span></div>
                  <div class="flex justify-between text-xs"><span style="color:#7a5c44">Jumlah Malam</span><span class="font-semibold" style="color:#3b1a0e">{{ nights }} malam</span></div>
                  <div class="flex justify-between text-xs pt-2" style="border-top:1px solid #e8ddd0"><span class="font-bold" style="color:#3b1a0e">Total</span><span class="font-bold" style="color:#7f1d1d">{{ formatRupiah(total) }}</span></div>
                </div>
                <div class="px-4 pb-4" style="background:#faf6f1">
                  <div v-if="submitError" class="mb-3 px-4 py-3 rounded-xl flex items-start gap-2" style="background:#fef2f2;border:1px solid #fecaca">
                    <span class="shrink-0">⚠️</span>
                    <p class="text-sm font-medium" style="color:#b91c1c">{{ submitError }}</p>
                  </div>
                  <button @click="submitCashOrder" :disabled="submitting"
                         class="w-full py-3 rounded-xl text-sm font-bold text-white shadow-lg transition-all hover:shadow-xl hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                         style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
                    <span v-if="submitting">⏳ Memproses...</span>
                    <span v-else>🛎️ Pesan Sekarang (Tunai)</span>
                  </button>
                </div>
              </div>
            </transition>
          </div>

          <div class="flex justify-between gap-3">
            <button @click="goStep(1)" class="px-6 py-3 rounded-xl font-semibold text-sm flex items-center gap-2 transition-all"
                   style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff"
                   @mouseover="$event.currentTarget.style.background='#faf6f1'"
                   @mouseleave="$event.currentTarget.style.background='#fff'">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
              Kembali
            </button>
            <button v-if="form.paymentMethod !== 'tunai'" @click="goStep(3)" class="px-8 py-3 rounded-xl font-semibold text-sm text-white shadow-lg transition-all hover:shadow-xl hover:-translate-y-0.5 flex items-center gap-2"
                   style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              Review Pesanan
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </button>
          </div>
        </div>
        </transition>

        <!-- STEP 3: Review & Konfirmasi (Hanya untuk Transfer) -->
        <transition name="step-fade" mode="out-in">
        <div v-if="currentStep === 3" key="s3">
          <div class="mb-5">
            <h2 class="text-xl font-bold mb-1" style="color:#3b1a0e;font-family:'Playfair Display',serif">Review & Konfirmasi</h2>
            <p class="text-sm" style="color:#a07850">Periksa kembali semua detail sebelum mengirim reservasi.</p>
          </div>

          <div class="space-y-4">
            <!-- Kamar -->
            <div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
              <div class="px-5 py-3 flex items-center justify-between" style="border-bottom:1px solid #f0e8dc;background:#faf6f1">
                <p class="text-xs font-bold uppercase tracking-widest" style="color:#7f1d1d">🛏 Kamar & Tanggal</p>
                <button @click="goStep(0)" class="text-xs font-semibold" style="color:#b91c1c">Edit</button>
              </div>
              <div class="p-5 flex gap-4">
                <img :src="form.selectedRoom?.image" class="w-24 h-20 rounded-xl object-cover shrink-0" />
                <div class="flex-1">
                  <p class="font-bold" style="color:#3b1a0e;font-family:'Playfair Display',serif">{{ form.selectedRoom?.name }}</p>
                  <p class="text-xs mb-3" style="color:#a07850">{{ form.selectedRoom?.type }} · {{ form.selectedRoom?.bed }}</p>
                  <div class="flex flex-wrap gap-x-6 gap-y-1">
                    <div><p class="text-[9px] uppercase font-bold" style="color:#a07850">Check-in</p><p class="text-sm font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkIn) }}</p></div>
                    <div><p class="text-[9px] uppercase font-bold" style="color:#a07850">Check-out</p><p class="text-sm font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkOut) }}</p></div>
                    <div><p class="text-[9px] uppercase font-bold" style="color:#a07850">Durasi</p><p class="text-sm font-semibold" style="color:#3b1a0e">{{ nights }} malam</p></div>
                    <div><p class="text-[9px] uppercase font-bold" style="color:#a07850">Jumlah Kamar</p><p class="text-sm font-semibold" style="color:#3b1a0e">{{ form.jumlahKamar }} kamar</p></div>
                    <div><p class="text-[9px] uppercase font-bold" style="color:#a07850">No. Kamar</p><p class="text-sm font-semibold" style="color:#854d0e">Ditentukan resepsionis</p></div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Data Tamu -->
            <div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
              <div class="px-5 py-3 flex items-center justify-between" style="border-bottom:1px solid #f0e8dc;background:#faf6f1">
                <p class="text-xs font-bold uppercase tracking-widest" style="color:#7f1d1d">👤 Data Tamu</p>
                <button @click="goStep(1)" class="text-xs font-semibold" style="color:#b91c1c">Edit</button>
              </div>
              <div class="p-5 grid grid-cols-2 gap-3">
                <div><p class="text-[9px] uppercase font-bold mb-1" style="color:#a07850">Nama</p><p class="text-sm font-semibold" style="color:#3b1a0e">{{ form.namaLengkap }}</p></div>
                <div><p class="text-[9px] uppercase font-bold mb-1" style="color:#a07850">Email</p><p class="text-sm font-semibold truncate" style="color:#3b1a0e">{{ form.email }}</p></div>
                <div v-if="form.catatan" class="col-span-2"><p class="text-[9px] uppercase font-bold mb-1" style="color:#a07850">Catatan</p><p class="text-sm" style="color:#7a5c44">{{ form.catatan }}</p></div>
              </div>
            </div>

            <!-- Pembayaran -->
            <div class="rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.05)">
              <div class="px-5 py-3 flex items-center justify-between" style="border-bottom:1px solid #f0e8dc;background:#faf6f1">
                <p class="text-xs font-bold uppercase tracking-widest" style="color:#7f1d1d">💳 Pembayaran</p>
                <button @click="goStep(2)" class="text-xs font-semibold" style="color:#b91c1c">Edit</button>
              </div>
              <div class="p-5 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background:#faf6f1;border:1px solid #e8ddd0">
                  🏦
                </div>
                <div>
                  <p class="text-sm font-bold" style="color:#3b1a0e">Transfer Bank</p>
                  <p class="text-xs" style="color:#a07850">Transfer via rekening bank hotel</p>
                </div>
                <span class="ml-auto text-xs font-semibold px-3 py-1.5 rounded-lg" style="background:#fef9c3;color:#854d0e;border:1px solid #fde68a">📋 Upload di Pesananku</span>
              </div>
            </div>
          </div>

          <!-- Syarat -->
          <div class="mt-4 flex items-start gap-3 p-4 rounded-xl" style="background:#faf6f1;border:1px solid #e8ddd0">
            <div @click="form.agreeTerms = !form.agreeTerms"
                class="w-5 h-5 rounded flex items-center justify-center shrink-0 mt-0.5 cursor-pointer transition-all"
                :style="form.agreeTerms ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c)' : 'border:2px solid #d0c4b8;background:#fff'">
              <svg v-if="form.agreeTerms" class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
            </div>
            <p class="text-xs" style="color:#7a5c44">
              Saya menyetujui <span style="color:#b91c1d;font-weight:600;cursor:pointer">Syarat & Ketentuan</span> dan
              <span style="color:#b91c1d;font-weight:600;cursor:pointer">Kebijakan Pembatalan</span> Grand Hotel.
              Pembatalan gratis hingga 24 jam sebelum check-in.
            </p>
          </div>
          <p v-if="errors.agreeTerms" class="text-xs mt-1" style="color:#b91c1c">{{ errors.agreeTerms }}</p>

          <!-- Error submit -->
          <div v-if="submitError"
              class="mt-3 flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium"
              style="background:#fef2f2;color:#b91c1c;border:1px solid #fecaca">
            ⚠️ {{ submitError }}
          </div>

          <div class="mt-5 flex justify-between gap-3">
            <button @click="goStep(2)" class="px-6 py-3 rounded-xl font-semibold text-sm flex items-center gap-2 transition-all"
                   style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff"
                   @mouseover="$event.currentTarget.style.background='#faf6f1'"
                   @mouseleave="$event.currentTarget.style.background='#fff'">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
              Kembali
            </button>
            <button @click="submitReservation" :disabled="submitting"
                   class="px-8 py-3 rounded-xl font-semibold text-sm text-white shadow-lg transition-all hover:shadow-xl hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2"
                   style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              <span v-if="submitting">⏳ Memproses...</span>
              <span v-else>✅ Konfirmasi Reservasi</span>
            </button>
          </div>
        </div>
        </transition>

      </div>

      <!-- ORDER SUMMARY Sidebar -->
      <div class="w-full lg:w-80 shrink-0">
        <div class="sticky top-24 rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 4px 20px rgba(59,26,14,0.08)">
          <div class="relative px-5 py-4" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
            <div class="absolute right-0 top-0 w-32 h-full opacity-10" style="background:radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%)"></div>
            <p class="text-xs font-bold uppercase tracking-widest relative" style="color:#c9a84c">Ringkasan Pesanan</p>
            <p class="text-white font-bold text-base relative" style="font-family:'Playfair Display',serif">
              {{ form.selectedRoom?.name ?? 'Belum dipilih' }}
            </p>
          </div>

          <div v-if="form.selectedRoom" class="p-5">
            <img :src="form.selectedRoom.image" class="w-full h-32 object-cover rounded-xl mb-4" />
            <div class="flex flex-wrap gap-1.5 mb-2">
              <span v-for="fac in form.selectedRoom.facilities" :key="fac.label"
                   class="text-xs px-2 py-1 rounded-lg"
                   style="background:#faf6f1;color:#7a5c44;border:1px solid #e8ddd0">
                <span v-if="fac.icon">{{ fac.icon }} </span>{{ fac.label }}
              </span>
            </div>
          </div>
          <div v-else class="px-5 py-4">
            <div class="h-24 rounded-xl flex items-center justify-center text-3xl" style="background:#faf6f1;border:1px dashed #e8ddd0">🏨</div>
            <p class="text-xs text-center mt-2" style="color:#a07850">Pilih kamar terlebih dahulu</p>
          </div>

          <!-- Rincian Harga -->
          <div class="px-5 pb-5 space-y-2" style="border-top:1px solid #f0e8dc">
            <p class="text-[10px] font-bold uppercase tracking-widest pt-4 mb-3" style="color:#a07850">Rincian Harga</p>
            <div class="flex justify-between text-sm">
              <span style="color:#7a5c44">{{ formatRupiah(form.selectedRoom?.price ?? 0) }} × {{ nights || 0 }} malam × {{ form.jumlahKamar }} kamar</span>
              <span class="font-semibold" style="color:#3b1a0e">{{ formatRupiah(subtotal) }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span style="color:#7a5c44">Pajak (5%)</span>
              <span class="font-semibold" style="color:#3b1a0e">{{ formatRupiah(tax) }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span style="color:#7a5c44">Biaya layanan</span>
              <span class="font-semibold" style="color:#15803d">Gratis</span>
            </div>
            <div v-if="lateFine > 0" class="flex justify-between text-sm">
              <span style="color:#b91c1c">⚠️ Denda Keterlambatan Check-out</span>
              <span class="font-semibold" style="color:#b91c1c">{{ formatRupiah(lateFine) }}</span>
            </div>
            <div class="flex justify-between items-center pt-3 mt-1" style="border-top:2px solid #e8ddd0">
              <span class="font-bold text-sm" style="color:#3b1a0e">Total</span>
              <span class="text-xl font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(total) }}</span>
            </div>
            <div class="mt-2 px-3 py-2 rounded-xl text-xs" :style="total > 500000 ? 'background:#fef9c3;color:#854d0e;border:1px solid #fde68a' : 'background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0'">
              <span v-if="total > 500000">⚠️ Wajib Transfer Bank + upload bukti karena total > Rp 500.000</span>
              <span v-else>✅ Bisa pilih Transfer Bank atau Bayar Tunai saat check-in</span>
            </div>
          </div>

          <!-- Kebijakan -->
          <div class="px-5 pb-5">
            <div class="rounded-xl p-3 space-y-1.5" style="background:#faf6f1;border:1px solid #e8ddd0">
              <p class="text-[10px] font-bold uppercase tracking-widest mb-2" style="color:#a07850">Kebijakan Hotel</p>
              <div class="flex items-center gap-2 text-xs" style="color:#7a5c44"><span>✅</span> Pembatalan gratis 24 jam sebelum check-in</div>
              <div class="flex items-center gap-2 text-xs" style="color:#7a5c44"><span>⏰</span> Check-in: mulai 13:00 WIB</div>
              <div class="flex items-center gap-2 text-xs" style="color:#7a5c44"><span>⏰</span> Check-out: maksimal 12:00 WIB</div>
              <div class="flex items-center gap-2 text-xs" style="color:#b91c1c"><span>⚠️</span> Denda keterlambatan check-out: Rp 50.000/jam</div>
              <div class="flex items-center gap-2 text-xs" style="color:#7a5c44"><span>🚭</span> Kamar bebas rokok</div>
              <div class="flex items-center gap-2 text-xs" style="color:#7a5c44"><span>🐾</span> Hewan peliharaan tidak diizinkan</div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- MODAL SUKSES / DETAIL PEMESANAN (TRANSFER) -->
  <transition name="modal-fade">
    <div v-if="showSuccessModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background:rgba(59,26,14,0.75);backdrop-filter:blur(8px)">
      <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff;max-height:92vh;overflow-y:auto">
        <div class="relative px-6 py-5 text-center" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
          <div class="absolute inset-0 opacity-10" style="background:radial-gradient(circle at 80% 20%,#c9a84c 0%,transparent 60%)"></div>
          <div class="relative">
            <div class="w-16 h-16 rounded-full flex items-center justify-center text-3xl mx-auto mb-3"
                style="background:rgba(201,168,76,0.2);border:2px solid rgba(201,168,76,0.4)">🎉</div>
            <h2 class="text-xl font-bold text-white mb-1" style="font-family:'Playfair Display',serif">Reservasi Berhasil!</h2>
            <p class="text-xs" style="color:#c9a84c">Detail pemesanan Anda</p>
          </div>
        </div>

        <div class="flex items-center justify-between px-5 py-3" style="background:#fef9c3;border-bottom:1px solid #fde68a">
          <div class="flex items-center gap-2">
            <div class="w-2.5 h-2.5 rounded-full animate-pulse" style="background:#d97706"></div>
            <span class="text-xs font-bold" style="color:#854d0e">Menunggu Konfirmasi dari Resepsionis</span>
          </div>
          <span class="text-[10px] font-bold px-2 py-1 rounded-full" style="background:#854d0e;color:#fff">PENDING</span>
        </div>

        <div class="px-5 py-4 flex items-center justify-between" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-widest mb-0.5" style="color:#a07850">No. Pemesanan</p>
            <p class="text-2xl font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">#{{ reservationCode }}</p>
          </div>
          <div class="text-right">
            <p class="text-[10px] font-bold uppercase tracking-widest mb-0.5" style="color:#a07850">Metode Bayar</p>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full" style="background:#e8ddd0;color:#7a5c44">
              🏦 Transfer Bank
            </span>
          </div>
        </div>

        <div class="px-5 py-4 space-y-0" style="border-bottom:1px solid #f0e8dc">
          <p class="text-[10px] font-bold uppercase tracking-widest mb-3" style="color:#7f1d1d">Informasi Pemesanan</p>
          <div class="rounded-xl overflow-hidden" style="border:1px solid #e8ddd0">
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">👤 Nama Pemesan</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ form.namaLengkap }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📧 Email</span>
              <span class="text-xs font-semibold truncate max-w-[180px]" style="color:#3b1a0e">{{ form.email }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🛏 Tipe Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ form.selectedRoom?.name }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📅 Tanggal Check-in</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkIn) }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📅 Tanggal Check-out</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkOut) }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🚪 Jumlah Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ form.jumlahKamar }} kamar</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🌙 Jumlah Malam</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ nights }} malam</span>
            </div>
            <div class="flex justify-between items-center px-4 py-3">
              <span class="text-sm font-bold" style="color:#3b1a0e">💰 Total Harga</span>
              <span class="text-lg font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(total) }}</span>
            </div>
          </div>
        </div>

        <div class="px-5 py-3" style="background:#fef9c3;border-bottom:1px solid #fde68a">
          <div class="flex items-start gap-2">
            <span class="text-sm shrink-0">💡</span>
            <p class="text-xs" style="color:#92400e">Segera lakukan transfer dan upload bukti di halaman <strong>Pesananku</strong> agar reservasi dapat dikonfirmasi.</p>
          </div>
        </div>

        <div class="px-5 py-4 flex flex-col gap-2.5">
          <button @click="printBukti"
                 class="w-full py-3 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2"
                 style="background:linear-gradient(135deg,#15803d,#16a34a)">
            🖨️ Cetak Bukti Pemesanan
          </button>
          <a href="/tamu/pesanan"
            class="w-full py-3 rounded-xl text-sm font-semibold text-white text-center shadow-md transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2"
            style="background:linear-gradient(135deg,#1d4ed8,#2563eb)">
            📋 Pesananku
          </a>
          <button @click="showSuccessModal = false; resetForm()"
                 class="w-full py-3 rounded-xl text-sm font-semibold transition-all"
                 style="border:1px solid #e8ddd0;color:#7a5c44"
                 @mouseover="$event.currentTarget.style.background='#faf6f1'"
                 @mouseleave="$event.currentTarget.style.background='transparent'">
            Buat Reservasi Baru
          </button>
        </div>
      </div>
    </div>
  </transition>

  <!-- MODAL DETAIL PEMESANAN (TUNAI) -->
  <transition name="modal-fade">
    <div v-if="showDetailPemesananModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background:rgba(59,26,14,0.75);backdrop-filter:blur(8px)">
      <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff;max-height:92vh;overflow-y:auto">
        <div class="relative px-6 py-5" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
          <div class="absolute right-0 top-0 w-40 h-full opacity-10" style="background:radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%)"></div>
          <div class="relative flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="w-11 h-11 rounded-xl flex items-center justify-center text-2xl" style="background:rgba(201,168,76,0.2)">🛎️</div>
              <div>
                <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#c9a84c">Grand Hotel</p>
                <h3 class="text-lg font-bold text-white" style="font-family:'Playfair Display',serif">Detail Pemesanan</h3>
              </div>
            </div>
            <button @click="showDetailPemesananModal = false"
                   class="w-8 h-8 rounded-lg flex items-center justify-center text-white/60 hover:text-white text-2xl leading-none">×</button>
          </div>
        </div>

        <div class="flex items-center justify-between px-6 py-3" style="background:#fef9c3;border-bottom:1px solid #fde68a">
          <div class="flex items-center gap-2">
            <div class="w-2.5 h-2.5 rounded-full animate-pulse" style="background:#d97706"></div>
            <span class="text-xs font-bold" style="color:#854d0e">⏳ Menunggu Konfirmasi dari Resepsionis</span>
          </div>
          <span class="text-[10px] font-bold px-2.5 py-1 rounded-full" style="background:#854d0e;color:#fff">PENDING</span>
        </div>

        <div class="px-6 py-4 flex items-center gap-4" style="border-bottom:1px solid #f0e8dc;background:#faf6f1">
          <div class="flex-1">
            <p class="text-[10px] font-bold uppercase tracking-widest mb-0.5" style="color:#a07850">Nomor Reservasi</p>
            <p class="text-xl font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">#{{ cashReservationCode }}</p>
            <p class="text-[10px] mt-1" style="color:#a07850">Simpan nomor ini untuk cek status pesanan</p>
          </div>
          <div class="p-2 rounded-xl shrink-0" style="background:#fff;border:1px solid #e8ddd0">
            <img :src="cashQrCodeUrl" alt="QR Code" class="w-24 h-24" v-if="cashQrCodeUrl" />
            <div v-else class="w-24 h-24 flex items-center justify-center text-3xl" style="background:#faf6f1">📱</div>
            <p class="text-[9px] text-center mt-1" style="color:#a07850">Scan saat check-in</p>
          </div>
        </div>

        <div class="px-6 py-4 space-y-3" style="border-bottom:1px solid #f0e8dc">
          <p class="text-[10px] font-bold uppercase tracking-widest" style="color:#7f1d1d">Informasi Pemesanan</p>
          <div class="rounded-xl overflow-hidden" style="border:1px solid #e8ddd0">
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📧 Email Pemesan</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ form.email }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🛏 Tipe Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ form.selectedRoom?.name }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📅 Check-in</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkIn) }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">📅 Check-out</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ formatDate(form.checkOut) }}</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🚪 Jumlah Kamar</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ form.jumlahKamar }} kamar</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">🌙 Jumlah Malam</span>
              <span class="text-xs font-semibold" style="color:#3b1a0e">{{ nights }} malam</span>
            </div>
            <div class="flex justify-between items-center px-4 py-2.5" style="background:#faf6f1;border-bottom:1px solid #f0e8dc">
              <span class="text-xs" style="color:#7a5c44">💳 Metode Bayar</span>
              <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background:#fef9c3;color:#854d0e">💵 Tunai saat Check-in</span>
            </div>
            <div class="flex justify-between items-center px-4 py-3">
              <span class="text-sm font-bold" style="color:#3b1a0e">💰 Total Harga</span>
              <span class="text-base font-bold" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(total) }}</span>
            </div>
          </div>
        </div>

        <div class="px-6 py-4 space-y-2.5" style="border-bottom:1px solid #f0e8dc">
          <div class="flex items-start gap-3 p-3 rounded-xl" style="background:#fef9c3;border:1px solid #fde68a">
            <span class="text-lg shrink-0">⏳</span>
            <div>
              <p class="text-xs font-bold" style="color:#854d0e">Status: Menunggu Konfirmasi</p>
              <p class="text-[11px] mt-0.5" style="color:#92400e">Resepsionis akan memverifikasi pesanan Anda. Silakan datang ke hotel dan lakukan pembayaran tunai saat check-in.</p>
            </div>
          </div>
          <div class="flex items-start gap-3 p-3 rounded-xl" style="background:#fef9c3;border:1px solid #fde68a">
            <span class="text-base shrink-0">⚠️</span>
            <p class="text-[11px]" style="color:#92400e">Check-out maksimal pukul <strong>12:00 WIB</strong>. Denda keterlambatan Rp 50.000/jam.</p>
          </div>
        </div>

        <div class="px-6 py-4 flex flex-col gap-2.5">
          <button @click="printCashBukti"
                 class="w-full py-3 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2"
                 style="background:linear-gradient(135deg,#15803d,#16a34a)">
            🖨️ Cetak Bukti Pemesanan
          </button>
          <button @click="showDetailPemesananModal = false; showPesananku = true"
                 class="w-full py-3 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2"
                 style="background:linear-gradient(135deg,#1d4ed8,#2563eb)">
            📋 Pesananku
          </button>
          <a href="/tamu/tamu"
            class="w-full py-3 rounded-xl text-sm font-semibold text-white text-center shadow-md transition-all hover:-translate-y-0.5"
            style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
            Kembali ke Beranda
          </a>
          <button @click="showDetailPemesananModal = false; resetForm()"
                 class="w-full py-3 rounded-xl text-sm font-semibold transition-all"
                 style="border:1px solid #e8ddd0;color:#7a5c44"
                 @mouseover="$event.currentTarget.style.background='#faf6f1'"
                 @mouseleave="$event.currentTarget.style.background='transparent'">
            Buat Reservasi Baru
          </button>
        </div>
      </div>
    </div>
  </transition>

  <!-- MODAL PESANANKU -->
  <transition name="modal-fade">
    <div v-if="showPesananku"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background:rgba(59,26,14,0.75);backdrop-filter:blur(8px)"
        @click.self="showPesananku = false">
      <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff;max-height:92vh;overflow-y:auto">
        <div class="relative px-6 py-5 flex items-center justify-between" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
          <div class="absolute right-0 top-0 w-40 h-full opacity-10" style="background:radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%)"></div>
          <div class="relative flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-2xl" style="background:rgba(201,168,76,0.2)">📋</div>
            <div>
              <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#c9a84c">Grand Hotel</p>
              <h3 class="text-lg font-bold text-white" style="font-family:'Playfair Display',serif">Pesananku</h3>
            </div>
          </div>
          <button @click="showPesananku = false"
                 class="relative z-10 w-8 h-8 rounded-lg flex items-center justify-center text-white/60 hover:text-white text-2xl leading-none">×</button>
        </div>

        <div v-if="myOrders.length === 0" class="px-6 py-12 text-center">
          <div class="text-5xl mb-3">📭</div>
          <p class="text-sm font-semibold" style="color:#3b1a0e">Belum ada pesanan</p>
          <p class="text-xs mt-1" style="color:#a07850">Pesanan yang Anda buat akan muncul di sini.</p>
        </div>

        <div v-else class="px-4 py-4 space-y-3">
          <div v-for="(order, idx) in myOrders" :key="idx"
               class="rounded-2xl overflow-hidden" style="border:1px solid #e8ddd0;box-shadow:0 2px 8px rgba(59,26,14,0.06)">
            <div class="px-4 py-3 flex items-center justify-between" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
              <span class="text-xs font-bold" style="color:#c9a84c">#{{ order.reservationCode }}</span>
              <span class="text-[10px] font-bold px-2.5 py-1 rounded-full" style="background:#fef9c3;color:#854d0e">Menunggu Konfirmasi</span>
            </div>
            <div class="px-4 py-3 space-y-2" style="background:#faf6f1">
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">📧 Email</span><span class="font-semibold" style="color:#3b1a0e">{{ order.email }}</span></div>
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">🛏 Tipe Kamar</span><span class="font-semibold" style="color:#3b1a0e">{{ order.roomName }}</span></div>
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">📅 Check-in</span><span class="font-semibold" style="color:#3b1a0e">{{ formatDate(order.checkIn) }}</span></div>
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">📅 Check-out</span><span class="font-semibold" style="color:#3b1a0e">{{ formatDate(order.checkOut) }}</span></div>
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">🚪 Jumlah Kamar</span><span class="font-semibold" style="color:#3b1a0e">{{ order.jumlahKamar }} kamar</span></div>
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">🌙 Jumlah Malam</span><span class="font-semibold" style="color:#3b1a0e">{{ order.nights }} malam</span></div>
              <div class="flex justify-between text-xs"><span style="color:#7a5c44">💳 Metode</span><span class="font-semibold" style="color:#3b1a0e">{{ order.paymentMethod === 'tunai' ? '💵 Tunai' : '🏦 Transfer Bank' }}</span></div>
              <div class="flex justify-between text-xs pt-2" style="border-top:1px solid #e8ddd0">
                <span class="font-bold" style="color:#3b1a0e">💰 Total</span>
                <span class="font-bold" style="color:#7f1d1d">{{ formatRupiah(order.total) }}</span>
              </div>
            </div>
            <div class="px-4 py-3 flex gap-2" style="background:#fff;border-top:1px solid #f0e8dc">
              <div class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl text-[10px] font-bold" style="background:#fef9c3;color:#854d0e">
                <div class="w-1.5 h-1.5 rounded-full animate-pulse" style="background:#d97706"></div>
                Menunggu Konfirmasi
              </div>
              <button @click="printOrderBukti(order)"
                     class="flex-1 py-2 rounded-xl text-xs font-semibold text-white"
                     style="background:linear-gradient(135deg,#15803d,#16a34a)">
                🖨️ Cetak Bukti
              </button>
            </div>
          </div>
        </div>

        <div class="px-6 py-4 border-t" style="border-color:#f0e8dc;background:#faf6f1">
          <button @click="showPesananku = false"
                 class="w-full py-2.5 rounded-xl text-sm font-semibold"
                 style="border:1px solid #e8ddd0;color:#7f1d1d">Tutup</button>
        </div>
      </div>
    </div>
  </transition>

  <!-- MODAL PROFIL -->
  <transition name="modal-fade">
    <div v-if="showProfilModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
        style="background:rgba(59,26,14,0.6);backdrop-filter:blur(6px)"
        @click.self="showProfilModal = false">
      <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff">
        <div class="relative px-6 py-5 flex items-center justify-between"
            style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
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
              <div class="w-14 h-14 rounded-xl overflow-hidden flex items-center justify-center text-lg font-bold text-white flex-shrink-0"
                  style="background:linear-gradient(135deg,#b91c1c,#f87171)">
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
            <input v-model="profilForm.nama_user" type="text"
                  class="w-full px-4 py-2.5 rounded-xl text-sm outline-none"
                  style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                  onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
          </div>
          <div>
            <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Email</label>
            <input v-model="profilForm.email" type="email"
                  class="w-full px-4 py-2.5 rounded-xl text-sm outline-none"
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
          <button @click="showProfilModal = false"
                 class="px-5 py-2.5 rounded-xl text-sm font-semibold"
                 style="border:1px solid #e8ddd0;color:#7f1d1d">Tutup</button>
          <button @click="saveProfil" :disabled="profilLoading"
                 class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md disabled:opacity-50"
                 style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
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

const navLinks = [
  { label: 'Home',    path: '/tamu/tamu' },
  { label: 'Rooms',   path: '/tamu/rooms' },
  { label: 'Pesanan', path: '/tamu/pesanan' },
  { label: 'Contact', path: '/tamu/contact' },
]

// ── STEPS ─────────────────────────────────────
const steps       = ['Kamar & Tanggal', 'Data Tamu', 'Pembayaran', 'Konfirmasi']
const currentStep = ref(0)

// ── ROOMS ─────────────────────────────────────
const loadingRooms   = ref(false)
const availableRooms = ref([])

async function fetchRooms() {
  loadingRooms.value = true
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/tipe-kamar`, {
      headers: { 'Accept': 'application/json', ...(token ? { Authorization: `Bearer ${token}` } : {}) }
    })
    if (!res.ok) throw new Error()
    const data = await res.json()
    const list = Array.isArray(data) ? data : (data.data ?? [])
    availableRooms.value = list.map((t, i) => ({
      id        : t.id_tipe_kamar,
      name      : t.nama_tipe_kamar ?? `Tipe ${t.id_tipe_kamar}`,
      type      : getRoomTypeCategory(t.nama_tipe_kamar),
      bed       : getBedTypeFromNama(t.nama_tipe_kamar),
      size      : getRoomSizeFromNama(t.nama_tipe_kamar),
      price     : t.harga ?? 0,
      image     : getRoomImage(t.foto, i),
      stok      : t.stok ?? 0,
      facilities: getFacilitiesFromString(t.fasilitas_tipe),
    }))
  } catch { setDummyRooms() }
  finally { loadingRooms.value = false }
}

function getRoomTypeCategory(nama) {
  if (!nama) return 'Standard'
  const n = nama.toLowerCase()
  if (n.includes('suite'))    return 'Suite'
  if (n.includes('deluxe'))   return 'Deluxe'
  if (n.includes('superior')) return 'Superior'
  if (n.includes('standard')) return 'Standard'
  return nama
}

function getBedTypeFromNama(nama) {
  if (!nama) return 'Queen Bed'
  const n = nama.toLowerCase()
  if (n.includes('suite') || n.includes('deluxe')) return 'King Bed'
  if (n.includes('superior')) return 'Queen Bed'
  return 'Double Bed'
}

function getRoomSizeFromNama(nama) {
  if (!nama) return '30 m²'
  const n = nama.toLowerCase()
  if (n.includes('suite'))    return '65 m²'
  if (n.includes('deluxe'))   return '40 m²'
  if (n.includes('superior')) return '32 m²'
  return '25 m²'
}

function getRoomImage(foto, index) {
  const fallback = [
    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&auto=format&fit=crop',
    'https://images.unsplash.com/photo-1631049552240-59c37f38802b?w=600&auto=format&fit=crop',
  ]
  if (foto && foto !== 'NULL' && foto !== 'null') {
    if (foto.startsWith('http')) return foto
    return `${BASE_URL}/storage/${foto}`
  }
  return fallback[index % fallback.length]
}

function getFacilitiesFromString(fasilitasStr) {
  if (!fasilitasStr) return [{ label: 'WiFi', icon: '📶' }, { label: 'AC', icon: '❄️' }]
  const iconMap = {
    'ac': '❄️', 'wifi': '📶', 'tv': '📺', 'bathtub': '🛁', 'pool': '🏊',
    'minibar': '🍾', 'breakfast': '🍳', 'parking': '🅿️', 'gym': '🏋️'
  }
  return fasilitasStr.split(',').map(f => {
    const label = f.trim()
    const icon  = iconMap[label.toLowerCase()] ?? ''
    return { label, icon }
  })
}

function setDummyRooms() {
  availableRooms.value = [
    { id:1, name:'Superior Room', type:'Superior', bed:'Queen Bed', size:'32 m²', price:1900000, stok:5,
      image:'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&auto=format&fit=crop',
      facilities:[{label:'WiFi',icon:'📶'},{label:'AC',icon:'❄️'},{label:'Pool',icon:'🏊'}] },
    { id:2, name:'Deluxe Room', type:'Deluxe', bed:'King Bed', size:'40 m²', price:2500000, stok:3,
      image:'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&auto=format&fit=crop',
      facilities:[{label:'WiFi',icon:'📶'},{label:'AC',icon:'❄️'},{label:'Pool',icon:'🏊'},{label:'TV',icon:'📺'}] },
    { id:3, name:'Executive Suite', type:'Suite', bed:'King Bed', size:'65 m²', price:4500000, stok:2,
      image:'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&auto=format&fit=crop',
      facilities:[{label:'WiFi',icon:'📶'},{label:'AC',icon:'❄️'},{label:'Pool',icon:'🏊'},{label:'Bathtub',icon:'🛁'},{label:'Minibar',icon:'🍾'}] },
  ]
}

function formatRupiah(amount) {
  if (!amount && amount !== 0) return 'Rp -'
  return 'Rp ' + Number(amount).toLocaleString('id-ID')
}

// ── FORM ──────────────────────────────────────
const today = new Date().toISOString().split('T')[0]

const form = ref({
  checkIn:'', checkOut:'', selectedRoom:null, jumlahKamar:1,
  selectedNomorKamar:null,
  namaLengkap:'', email:'', telepon:'', jumlahTamu:1, catatan:'',
  paymentMethod:'transfer',
  buktiTransfer:null, buktiTransferName:'', agreeTerms:false,
})
const errors = ref({})

function validateCheckInTime() {
  if (!form.value.checkIn) return true
  
  const checkInDate = new Date(form.value.checkIn)
  const now = new Date()
  
  if (checkInDate.toDateString() === now.toDateString()) {
    const currentHour = now.getHours()
    const currentMinute = now.getMinutes()
    
    if (currentHour < 13) {
      errors.value.checkInTime = `⚠️ Check-in hari ini hanya bisa mulai pukul 13:00 WIB. Saat ini pukul ${currentHour}:${currentMinute.toString().padStart(2,'0')}`
      return false
    } else {
      delete errors.value.checkInTime
    }
  } else {
    delete errors.value.checkInTime
  }
  return true
}

function calculateLateCheckoutFine() {
  if (!form.value.checkOut) return 0
  
  const checkOutDate = new Date(form.value.checkOut)
  const now = new Date()
  
  if (checkOutDate.toDateString() === now.toDateString()) {
    const currentHour = now.getHours()
    if (currentHour > 12) {
      const lateHours = currentHour - 12
      return lateHours * 50000
    }
  }
  return 0
}

const minCheckOut = computed(() => {
  if (!form.value.checkIn) return today
  const d = new Date(form.value.checkIn); d.setDate(d.getDate() + 1)
  return d.toISOString().split('T')[0]
})

const nights = computed(() => {
  if (!form.value.checkIn || !form.value.checkOut) return 0
  return Math.max(0, Math.floor((new Date(form.value.checkOut) - new Date(form.value.checkIn)) / 86400000))
})

const subtotal = computed(() => (form.value.selectedRoom?.price ?? 0) * nights.value * form.value.jumlahKamar)
const tax      = computed(() => Math.round(subtotal.value * 0.05))
const lateFine = computed(() => calculateLateCheckoutFine())
const total    = computed(() => subtotal.value + tax.value + lateFine.value)

// ── PAYMENT METHODS ───────────────────────────
function selectPaymentMethod(method) {
  if (total.value > 500000 && method === 'tunai') {
    alert('Total pemesanan di atas Rp 500.000, Anda WAJIB memilih Transfer Bank.')
    return
  }
  form.value.paymentMethod = method
  if (method === 'tunai') {
    form.value.buktiTransfer = null
    form.value.buktiTransferName = ''
  }
}

// ── AVAILABILITY ──────────────────────────────
const roomAvailability    = ref({})
const availabilityLoading = ref(false)

const maxKamar = computed(() => {
  const roomId = form.value.selectedRoom?.id
  if (roomId && roomAvailability.value[roomId] !== undefined) {
    return roomAvailability.value[roomId]
  }
  return form.value.selectedRoom?.stok ?? 1
})

async function fetchAvailability() {
  if (!form.value.checkIn || !form.value.checkOut || !form.value.selectedRoom) return
  availabilityLoading.value = true
  const token = localStorage.getItem('auth_token') ?? ''
  const headers = { Accept: 'application/json', ...(token ? { Authorization: `Bearer ${token}` } : {}) }
  try {
    const res = await fetch(
      `${BASE_URL}/api/kamar/cek-ketersediaan?id_tipe_kamar=${form.value.selectedRoom.id}&tgl_check_in=${form.value.checkIn}&tgl_check_out=${form.value.checkOut}`,
      { headers }
    )
    if (res.ok) {
      const data = await res.json()
      const jumlahTersedia = data.data?.kamar_tersedia ?? data.kamar_tersedia ?? null
      if (jumlahTersedia !== null) {
        roomAvailability.value[form.value.selectedRoom.id] = jumlahTersedia
        if (form.value.jumlahKamar > maxKamar.value) {
          form.value.jumlahKamar = Math.max(1, maxKamar.value)
        }
        return
      }
    }
    const res2 = await fetch(
      `${BASE_URL}/api/kamar?id_tipe_kamar=${form.value.selectedRoom.id}&tgl_check_in=${form.value.checkIn}&tgl_check_out=${form.value.checkOut}`,
      { headers }
    )
    if (!res2.ok) return
    const data2 = await res2.json()
    const list = Array.isArray(data2) ? data2 : (data2.data ?? [])
    const jumlahTersedia = list.filter(k => {
      if (String(k.id_tipe_kamar) !== String(form.value.selectedRoom.id)) return false
      const st = (k.status_kamar ?? '').toLowerCase().trim()
      return st === 'tersedia' || st === 'available'
    }).length
    roomAvailability.value[form.value.selectedRoom.id] = jumlahTersedia
    if (form.value.jumlahKamar > maxKamar.value) {
      form.value.jumlahKamar = Math.max(1, maxKamar.value)
    }
  } catch {}
  finally { availabilityLoading.value = false }
}

function onCheckInChange() {
  if (form.value.checkOut && form.value.checkOut <= form.value.checkIn) form.value.checkOut = ''
  validateCheckInTime()
  fetchAvailability()
}

function onCheckOutChange() {
  fetchAvailability()
}

function onRoomSelect(room) {
  form.value.selectedRoom = room
  form.value.jumlahKamar  = 1
  form.value.selectedNomorKamar = null
  roomAvailability.value  = {}
  fetchAvailability()
}

function formatDate(d) {
  if (!d) return '-'
  return new Date(d).toLocaleDateString('id-ID', { day:'numeric', month:'long', year:'numeric' })
}

// ── VALIDATION ────────────────────────────────
function validateStep(step) {
  errors.value = {}
  if (step === 0) {
    if (!form.value.checkIn)      errors.value.checkIn = 'Pilih tanggal check-in'
    if (!form.value.checkOut)     errors.value.checkOut = 'Pilih tanggal check-out'
    if (!form.value.selectedRoom) errors.value.selectedRoom = 'Pilih kamar terlebih dahulu'
    if (form.value.selectedRoom && form.value.jumlahKamar < 1)
      errors.value.jumlahKamar = 'Jumlah kamar minimal 1'
    if (form.value.selectedRoom && form.value.jumlahKamar > maxKamar.value)
      errors.value.jumlahKamar = `Hanya tersedia ${maxKamar.value} kamar untuk tanggal yang dipilih`
    validateCheckInTime()
  }
  if (step === 1) {
    if (!form.value.namaLengkap.trim()) errors.value.namaLengkap = 'Nama wajib diisi'
    if (!form.value.email.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email))
      errors.value.email = 'Email tidak valid'
    if (form.value.jumlahKamar < 1)
      errors.value.jumlahKamar = 'Jumlah kamar minimal 1'
    if (form.value.selectedRoom && form.value.jumlahKamar > maxKamar.value)
      errors.value.jumlahKamar = `Hanya tersedia ${maxKamar.value} kamar untuk tanggal yang dipilih`
  }
  if (step === 2) {
    if (!form.value.paymentMethod) {
      errors.value.paymentMethod = 'Pilih metode pembayaran'
    }
    if (total.value > 500000 && form.value.paymentMethod !== 'transfer') {
      errors.value.paymentMethod = 'Total pemesanan di atas Rp 500.000, Anda WAJIB memilih Transfer Bank'
    }
  }
  if (step === 3) {
    if (!form.value.agreeTerms) errors.value.agreeTerms = 'Anda harus menyetujui syarat & ketentuan'
  }
  return Object.keys(errors.value).length === 0
}

function goStep(next) {
  if (next > currentStep.value && !validateStep(currentStep.value)) return
  currentStep.value = next
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

// ── SUBMIT TRANSFER ────────────────────────────────────
const submitting        = ref(false)
const showSuccessModal  = ref(false)
const reservationCode   = ref('')
const submitError       = ref('')
const qrCodeUrl         = ref('')

function generateQRCode(bookingData) {
  const qrString = `GRANDHOTEL|${bookingData.nomor_pemesanan || reservationCode.value}|${bookingData.tgl_check_in || form.value.checkIn}|${bookingData.tgl_check_out || form.value.checkOut}`
  const encodedData = encodeURIComponent(qrString)
  qrCodeUrl.value = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodedData}`
  return qrCodeUrl.value
}

async function submitReservation() {
  // Validasi hanya untuk Transfer
  if (!validateStep(3)) return
  submitting.value = true
  submitError.value = ''

  try {
    const token = localStorage.getItem('auth_token') ?? ''
    
    const payload = {
      id_tipe_kamar: form.value.selectedRoom.id,
      nama_pemesan: form.value.namaLengkap,
      email_pemesan: form.value.email,
      tgl_check_in: form.value.checkIn,
      tgl_check_out: form.value.checkOut,
      jumlah_kamar: form.value.jumlahKamar,
      metode_pembayaran: 'transfer', // ← PASTIKAN TRANSFER
      total_harga: total.value,
      catatan: form.value.catatan || null,
      jumlah_tamu: form.value.jumlahTamu || 1,
    }

    const resPemesanan = await fetch(`${BASE_URL}/api/pemesanan`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {})
      },
      body: JSON.stringify(payload)
    })
    
    const dataPemesanan = await resPemesanan.json()

    if (!resPemesanan.ok) {
      let msg = 'Gagal membuat pemesanan'
      if (dataPemesanan.errors) {
        msg = Object.values(dataPemesanan.errors).flat().join(', ')
      } else if (dataPemesanan.message) {
        msg = dataPemesanan.message
      }
      throw new Error(msg)
    }

    reservationCode.value = dataPemesanan?.data?.nomor_pemesanan ?? `BOOK-${Date.now().toString().slice(-6)}`
    
    generateQRCode({
      nomor_pemesanan: reservationCode.value,
      tgl_check_in: form.value.checkIn,
      tgl_check_out: form.value.checkOut,
    })

    showSuccessModal.value = true

  } catch (err) {
    submitError.value = err.message ?? 'Terjadi kesalahan jaringan.'
  } finally {
    submitting.value = false
  }
}

// ── SUBMIT CASH ORDER (TUNAI) ────────────────────────────
const showDetailPemesananModal = ref(false)
const cashReservationCode      = ref('')
const cashQrCodeUrl            = ref('')
const myOrders                 = ref([])

async function submitCashOrder() {
  // Validasi lengkap
  if (!form.value.namaLengkap || !form.value.email) {
    submitError.value = 'Lengkapi data tamu (nama & email) terlebih dahulu'
    return
  }
  
  if (!form.value.selectedRoom || !form.value.checkIn || !form.value.checkOut) {
    submitError.value = 'Lengkapi data kamar dan tanggal'
    return
  }
  
  if (total.value > 500000) {
    submitError.value = 'Total pemesanan di atas Rp 500.000, tidak bisa menggunakan Tunai. Silakan pilih Transfer Bank.'
    return
  }
  
  submitting.value = true
  submitError.value = ''
  
  try {
    const token = localStorage.getItem('auth_token') ?? ''

    // PASTIKAN metode_pembayaran = 'tunai'
    const payload = {
      id_tipe_kamar: form.value.selectedRoom.id,
      nama_pemesan: form.value.namaLengkap,
      email_pemesan: form.value.email,
      tgl_check_in: form.value.checkIn,
      tgl_check_out: form.value.checkOut,
      jumlah_kamar: form.value.jumlahKamar,
      metode_pembayaran: 'tunai',  // ← INI YANG PENTING! 'TUNAI'
      total_harga: total.value,
      catatan: form.value.catatan || null,
      jumlah_tamu: form.value.jumlahTamu || 1,
    }
    
    console.log('📝 [TUNAI] Payload yang dikirim:', payload)

    const resPemesanan = await fetch(`${BASE_URL}/api/pemesanan`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {})
      },
      body: JSON.stringify(payload)
    })
    
    const dataPemesanan = await resPemesanan.json()
    console.log('📝 [TUNAI] Response:', dataPemesanan)

    if (!resPemesanan.ok) {
      let msg = `Pemesanan gagal (${resPemesanan.status})`
      if (dataPemesanan?.errors) {
        msg = Object.values(dataPemesanan.errors).flat().join(', ')
      } else if (dataPemesanan?.message) {
        msg = dataPemesanan.message
      }
      if (resPemesanan.status === 400 && dataPemesanan?.available_rooms !== undefined) {
        msg = `Kamar tidak tersedia. Sisa kamar: ${dataPemesanan.available_rooms}`
      }
      submitError.value = msg
      return
    }

    // Sukses
    const code = dataPemesanan?.data?.nomor_pemesanan ?? `BOOK-${Date.now().toString().slice(-6)}`
    cashReservationCode.value = code

    const qrStr = `GRANDHOTEL|${code}|${form.value.checkIn}|${form.value.checkOut}`
    cashQrCodeUrl.value = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${encodeURIComponent(qrStr)}`

    myOrders.value.unshift({
      reservationCode: code,
      email: form.value.email,
      roomName: form.value.selectedRoom?.name,
      checkIn: form.value.checkIn,
      checkOut: form.value.checkOut,
      jumlahKamar: form.value.jumlahKamar,
      nights: nights.value,
      total: total.value,
      paymentMethod: 'tunai',
      qrUrl: cashQrCodeUrl.value,
    })

    showDetailPemesananModal.value = true
    resetForm()

  } catch (err) {
    console.error('[TUNAI] Error:', err)
    submitError.value = 'Terjadi kesalahan jaringan. Periksa koneksi dan coba lagi.'
  } finally {
    submitting.value = false
  }
}

function resetForm() {
  form.value = {
    checkIn:'', checkOut:'', selectedRoom:null, jumlahKamar:1,
    selectedNomorKamar:null,
    namaLengkap: currentUser.value.name !== '?' ? currentUser.value.name : '',
    email: currentUser.value.email ?? '',
    telepon:'', jumlahTamu:1, catatan:'',
    paymentMethod:'transfer',
    buktiTransfer:null, buktiTransferName:'', agreeTerms:false,
  }
  errors.value          = {}
  currentStep.value     = 0
  qrCodeUrl.value = ''
  submitError.value = ''
}

// ── CETAK BUKTI ───────────────────────────────
function printOrderBukti(order) {
  const qrUrl = order.qrUrl || `https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=GRANDHOTEL|${order.reservationCode}|${order.checkIn}|${order.checkOut}`
  const w = window.open('', '_blank', 'width=520,height=780')
  w.document.write(`<!DOCTYPE html><html><head><meta charset="utf-8"><title>Bukti Pemesanan</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>*{margin:0;padding:0;box-sizing:border-box;font-family:'DM Sans',sans-serif}body{background:#f5f0eb;display:flex;justify-content:center;padding:24px}
  .card{background:#fff;border-radius:20px;overflow:hidden;width:100%;max-width:440px;box-shadow:0 8px 32px rgba(59,26,14,0.12)}
  .header{background:linear-gradient(135deg,#3b1a0e,#7f1d1d);padding:24px;text-align:center;color:#fff}
  .logo{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;margin-bottom:2px}
  .subtitle{font-size:10px;letter-spacing:0.2em;color:#c9a84c;text-transform:uppercase}
  .status-bar{background:#fef9c3;padding:10px 20px;display:flex;align-items:center;justify-content:center;gap:8px}
  .status-dot{width:8px;height:8px;border-radius:50%;background:#d97706}
  .status-text{font-size:12px;font-weight:700;color:#854d0e}
  .body{padding:20px}
  .code-section{background:#faf6f1;border-radius:12px;padding:16px;display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;border:1px solid #e8ddd0}
  .code-label{font-size:9px;color:#a07850;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:4px}
  .code-value{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#7f1d1d}
  .qr-box{background:#fff;padding:8px;border-radius:10px;border:1px solid #e8ddd0;text-align:center}
  .qr-box img{width:90px;height:90px;display:block}
  .qr-hint{font-size:8px;color:#a07850;margin-top:4px}
  .divider{border:none;border-top:1px dashed #e8ddd0;margin:12px 0}
  .row{display:flex;justify-content:space-between;align-items:center;padding:6px 0}
  .row-label{font-size:11px;color:#7a5c44}
  .row-value{font-size:11px;font-weight:600;color:#3b1a0e}
  .total-row{border-top:2px solid #e8ddd0;margin-top:8px;padding-top:10px;display:flex;justify-content:space-between}
  .total-label{font-size:13px;font-weight:700;color:#3b1a0e}
  .total-value{font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:#7f1d1d}
  .footer{background:#faf6f1;padding:12px 20px;border-top:1px solid #f0e8dc;text-align:center;font-size:10px;color:#a07850}
  @media print{body{background:#fff;padding:0}.card{box-shadow:none;border-radius:0}}</style></head><body>
  <div class="card">
    <div class="header"><div class="logo">Grand Hotel</div><div class="subtitle">& Resort — Bukti Pemesanan</div></div>
    <div class="status-bar"><div class="status-dot"></div><span class="status-text">Menunggu Konfirmasi dari Resepsionis</span></div>
    <div class="body">
      <div class="code-section">
        <div><div class="code-label">Nomor Reservasi</div><div class="code-value">#${order.reservationCode}</div><div style="font-size:10px;color:#a07850;margin-top:2px">Tunjukkan ke resepsionis</div></div>
        <div class="qr-box"><img src="${qrUrl}" alt="QR"><div class="qr-hint">Scan saat check-in</div></div>
      </div>
      <hr class="divider">
      <div class="row"><span class="row-label">📧 Email</span><span class="row-value">${order.email}</span></div>
      <div class="row"><span class="row-label">🛏 Tipe Kamar</span><span class="row-value">${order.roomName}</span></div>
      <div class="row"><span class="row-label">📅 Check-in</span><span class="row-value">${new Date(order.checkIn).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</span></div>
      <div class="row"><span class="row-label">📅 Check-out</span><span class="row-value">${new Date(order.checkOut).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'})}</span></div>
      <div class="row"><span class="row-label">🚪 Jumlah Kamar</span><span class="row-value">${order.jumlahKamar} kamar</span></div>
      <div class="row"><span class="row-label">🌙 Jumlah Malam</span><span class="row-value">${order.nights} malam</span></div>
      <div class="row"><span class="row-label">💳 Metode Bayar</span><span class="row-value">${order.paymentMethod === 'tunai' ? '💵 Tunai saat Check-in' : '🏦 Transfer Bank'}</span></div>
      <div class="total-row"><span class="total-label">Total Pembayaran</span><span class="total-value">${new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',minimumFractionDigits:0}).format(order.total)}</span></div>
    </div>
    <div class="footer">⚠️ Check-out maks. 12:00 WIB &nbsp;|&nbsp; Denda Rp 50.000/jam &nbsp;|&nbsp; Dicetak: ${new Date().toLocaleString('id-ID')}</div>
  </div>
  <script>window.onload=()=>window.print()<\/script></body></html>`)
  w.document.close()
}

function printBukti() {
  const order = {
    reservationCode: reservationCode.value,
    email: form.value.email,
    roomName: form.value.selectedRoom?.name,
    checkIn: form.value.checkIn,
    checkOut: form.value.checkOut,
    jumlahKamar: form.value.jumlahKamar,
    nights: nights.value,
    total: total.value,
    paymentMethod: 'transfer',
    qrUrl: qrCodeUrl.value,
  }
  printOrderBukti(order)
}

function printCashBukti() {
  const order = myOrders.value[0]
  if (!order) return
  printOrderBukti(order)
}

// ── AUTH & USER ────────────────────────────────
function goToLogin()    { window.location.href = '/' }
function handleLogout() {
  ['auth_token', 'token', 'current_user'].forEach(k => localStorage.removeItem(k))
  isLoggedIn.value = false
  window.location.href = '/'
}

const currentUser = ref({ name:'', initial:'?', role:'tamu', foto:null, id:null, email:'' })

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
      form.value.namaLengkap = currentUser.value.name !== '?' ? currentUser.value.name : ''
      form.value.email       = currentUser.value.email
    } catch {}
  }
}

// ── PROFIL MODAL ──────────────────────────────
const showProfilModal = ref(false)
const profilLoading   = ref(false)
const profilAlert     = ref({ show:false, type:'success', msg:'' })
const profilForm      = ref({ nama_user:'', email:'', foto_preview:null, foto_file:null })

function resetProfilForm() {
  profilForm.value = {
    nama_user   : currentUser.value.name,
    email       : currentUser.value.email ?? '',
    foto_preview: currentUser.value.foto ?? null,
    foto_file   : null
  }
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
      method:'POST', headers:{ Accept:'application/json', Authorization:`Bearer ${token}` }, body:fd
    })
    if (!res.ok) throw new Error()
    currentUser.value.name    = profilForm.value.nama_user
    currentUser.value.initial = profilForm.value.nama_user[0].toUpperCase()
    currentUser.value.email   = profilForm.value.email
    profilAlert.value = { show:true, type:'success', msg:'Profil berhasil diperbarui!' }
    setTimeout(() => { profilAlert.value.show = false }, 3000)
  } catch {
    profilAlert.value = { show:true, type:'error', msg:'Gagal menyimpan profil.' }
  } finally { profilLoading.value = false }
}

// ── PESANANKU ─────────────────────────────────
const showPesananku = ref(false)

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) showDropdown.value = false
}

onMounted(async () => {
  await fetchCurrentUser()
  await fetchRooms()
  resetProfilForm()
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
.step-fade-enter-active, .step-fade-leave-active { transition: opacity 0.2s ease, transform 0.2s ease; }
.step-fade-enter-from { opacity: 0; transform: translateX(20px); }
.step-fade-leave-to   { opacity: 0; transform: translateX(-20px); }
@keyframes spin { to { transform: rotate(360deg); } }
.animate-spin { animation: spin 1s linear infinite; }
</style>