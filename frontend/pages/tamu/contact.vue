<template>
  <div class="min-h-screen font-sans" style="background:#faf6f1">

    <!-- ══ NAVBAR ══ -->
    <nav class="sticky top-0 z-50 border-b" style="background:rgba(250,246,241,0.97);backdrop-filter:blur(10px);border-color:#e8ddd0">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-base"
               style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
            71
          </div>
          <div>
            <span class="font-bold text-lg tracking-wide" style="color:#3b1a0e;font-family:'Playfair Display',serif">Hotel 71</span>
            <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#a07850;line-height:1">& Resort</p>
          </div>
        </div>
        <div class="hidden md:flex items-center gap-8">
          <a
            v-for="nav in navLinks"
            :key="nav.label"
            :href="nav.path"
            class="text-sm font-medium transition-colors duration-200"
            :style="nav.path === '/tamu/contact' ? 'color:#7f1d1d;font-weight:600' : 'color:#7a5c44'"
            @mouseover="$event.target.style.color='#7f1d1d'"
            @mouseleave="e => { if(nav.path !== '/tamu/contact') e.target.style.color='#7a5c44' }"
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

    <!-- ══ HERO ══ -->
    <section class="py-20 px-6 relative overflow-hidden" style="background:linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%)">
      <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 80%, #c9a84c 0%, transparent 50%), radial-gradient(circle at 80% 20%, #fbbf24 0%, transparent 50%)"></div>
      <div class="absolute inset-0 opacity-5" style="background-image:url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')"></div>
      <div class="relative max-w-3xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-3" style="color:#c9a84c">Get in Touch</p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 leading-tight" style="font-family:'Playfair Display',serif">
          Contact Us
        </h1>
        <p class="text-base md:text-lg" style="color:#e8c9a0">
          We're here to make your stay unforgettable. Reach out anytime.
        </p>
      </div>
    </section>

    <!-- ══ KONTEN UTAMA ══ -->
    <section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-2 gap-12">

      <!-- KIRI: Info Kontak -->
      <div class="flex flex-col gap-8">
        <div>
          <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#c9a84c">Our Location</p>
          <h2 class="text-2xl md:text-3xl font-bold mb-3" style="color:#3b1a0e;font-family:'Playfair Display',serif">Hotel 71 & Resort</h2>
          <p class="text-sm leading-relaxed" style="color:#7a5c44">
            Experience luxury and comfort in the heart of the city. Our dedicated team is always ready to assist you 24/7.
          </p>
        </div>

        <!-- Info Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <!-- Alamat -->
          <div class="rounded-2xl p-5 flex gap-4 items-start transition-all duration-200 hover:-translate-y-0.5"
               style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)"
               @mouseover="$event.currentTarget.style.boxShadow='0 8px 30px rgba(127,29,29,0.12)'"
               @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.06)'">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-white text-base"
                 style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              📍
            </div>
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color:#a07850">Address</p>
              <p class="text-sm font-semibold" style="color:#3b1a0e">Jl. Sudirman No. 71</p>
              <p class="text-xs" style="color:#7a5c44">Jakarta Pusat, 10220</p>
            </div>
          </div>

          <!-- Telepon -->
          <div class="rounded-2xl p-5 flex gap-4 items-start transition-all duration-200 hover:-translate-y-0.5"
               style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)"
               @mouseover="$event.currentTarget.style.boxShadow='0 8px 30px rgba(127,29,29,0.12)'"
               @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.06)'">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-base"
                 style="background:linear-gradient(135deg,#c9a84c,#f0d080)">
              📞
            </div>
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color:#a07850">Phone</p>
              <p class="text-sm font-semibold" style="color:#3b1a0e">+62 21 5000-7100</p>
              <p class="text-xs" style="color:#7a5c44">Mon – Sun, 24/7</p>
            </div>
          </div>

          <!-- Email -->
          <div class="rounded-2xl p-5 flex gap-4 items-start transition-all duration-200 hover:-translate-y-0.5"
               style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)"
               @mouseover="$event.currentTarget.style.boxShadow='0 8px 30px rgba(127,29,29,0.12)'"
               @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.06)'">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-base"
                 style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              ✉️
            </div>
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color:#a07850">Email</p>
              <p class="text-sm font-semibold" style="color:#3b1a0e">info@hotel71.com</p>
              <p class="text-xs" style="color:#7a5c44">Reply within 2 hours</p>
            </div>
          </div>

          <!-- WhatsApp -->
          <div class="rounded-2xl p-5 flex gap-4 items-start transition-all duration-200 hover:-translate-y-0.5"
               style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)"
               @mouseover="$event.currentTarget.style.boxShadow='0 8px 30px rgba(127,29,29,0.12)'"
               @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.06)'">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-base"
                 style="background:linear-gradient(135deg,#c9a84c,#f0d080)">
              💬
            </div>
            <div>
              <p class="text-[10px] font-bold tracking-widest uppercase mb-1" style="color:#a07850">WhatsApp</p>
              <p class="text-sm font-semibold" style="color:#3b1a0e">+62 812-7100-0071</p>
              <p class="text-xs" style="color:#7a5c44">Chat with us anytime</p>
            </div>
          </div>
        </div>

        <!-- Map Placeholder -->
        <div class="rounded-2xl overflow-hidden relative" style="height:220px;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)">
          <iframe
            class="w-full h-full border-0"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.4!2d106.8!3d-6.19!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTEnMjQuMCJTIDEwNsKwNDgnMDAuMCJF!5e0!3m2!1sen!2sid!4v1234567890"
            allowfullscreen
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
          <!-- Overlay label -->
          <div class="absolute top-3 left-3 rounded-xl px-3 py-1.5 flex items-center gap-2 shadow-md"
               style="background:#fff;border:1px solid #e8ddd0">
            <div class="w-5 h-5 rounded-md flex items-center justify-center text-white text-[10px] font-bold"
                 style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">71</div>
            <span class="text-xs font-semibold" style="color:#3b1a0e">Hotel 71 & Resort</span>
          </div>
        </div>
      </div>

      <!-- KANAN: Form Pesan -->
      <div>
        <div class="rounded-2xl overflow-hidden shadow-lg" style="background:#fff;border:1px solid #e8ddd0">
          <!-- Form Header -->
          <div class="relative px-6 py-5 flex items-center gap-3"
               style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
            <div class="absolute right-0 top-0 w-48 h-full opacity-10"
                 style="background:radial-gradient(circle at 80% 50%, #c9a84c 0%, transparent 60%)"></div>
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xl relative z-10">✉️</div>
            <div class="relative z-10">
              <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">Send a Message</h3>
              <p class="text-[11px]" style="color:#e8c9a0">We'll get back to you shortly</p>
            </div>
          </div>

          <!-- Form Body -->
          <div class="px-6 py-6 space-y-4">

            <!-- Alert sukses/error -->
            <transition name="dropdown-fade">
              <div v-if="formAlert.show"
                   class="rounded-xl px-4 py-3 text-sm font-medium flex items-center gap-2"
                   :style="formAlert.type === 'success'
                     ? 'background:#f0fdf4;color:#166534;border:1px solid #bbf7d0'
                     : 'background:#fef2f2;color:#991b1b;border:1px solid #fecaca'">
                <span>{{ formAlert.type === 'success' ? '✅' : '⚠️' }}</span>
                {{ formAlert.msg }}
              </div>
            </transition>

            <!-- Nama & Email -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[10px] font-bold tracking-widest uppercase mb-1.5" style="color:#7f1d1d">Nama Lengkap</label>
                <input
                  v-model="form.nama"
                  type="text"
                  placeholder="Nama Anda"
                  class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                  style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                  onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                  onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'"
                />
              </div>
              <div>
                <label class="block text-[10px] font-bold tracking-widest uppercase mb-1.5" style="color:#7f1d1d">Email</label>
                <input
                  v-model="form.email"
                  type="email"
                  placeholder="email@anda.com"
                  class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                  style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                  onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                  onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'"
                />
              </div>
            </div>

            <!-- No HP -->
            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-1.5" style="color:#7f1d1d">No. Telepon</label>
              <input
                v-model="form.telepon"
                type="tel"
                placeholder="+62 812-xxxx-xxxx"
                class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'"
              />
            </div>

            <!-- Topik -->
            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-1.5" style="color:#7f1d1d">Topik</label>
              <div class="relative">
                <select
                  v-model="form.topik"
                  class="w-full px-4 py-2.5 rounded-xl text-sm outline-none appearance-none transition-all"
                  style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                  onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                  onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'"
                >
                  <option value="" disabled>Pilih topik...</option>
                  <option value="reservation">Reservasi Kamar</option>
                  <option value="fasilitas">Fasilitas Hotel</option>
                  <option value="event">Event & Ballroom</option>
                  <option value="complaint">Keluhan / Feedback</option>
                  <option value="other">Lainnya</option>
                </select>
                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 pointer-events-none" style="color:#a07850" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>

            <!-- Pesan -->
            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-1.5" style="color:#7f1d1d">Pesan</label>
              <textarea
                v-model="form.pesan"
                rows="4"
                placeholder="Tulis pesan Anda di sini..."
                class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all resize-none"
                style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                onfocus="this.style.borderColor='#b91c1c';this.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                onblur="this.style.borderColor='#e8ddd0';this.style.boxShadow='none'"
              ></textarea>
            </div>

            <!-- Submit -->
            <button
              @click="submitForm"
              :disabled="formLoading"
              class="w-full py-3 rounded-xl text-sm font-semibold text-white transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5 flex items-center justify-center gap-2"
              style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)"
              :style="formLoading ? 'opacity:0.7;cursor:not-allowed' : ''"
            >
              <span v-if="formLoading" class="inline-block w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
              <span>{{ formLoading ? 'Mengirim...' : 'Kirim Pesan' }}</span>
              <svg v-if="!formLoading" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Jam Operasional -->
        <div class="mt-6 rounded-2xl p-5" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-7 h-7 rounded-lg flex items-center justify-center text-sm"
                 style="background:linear-gradient(135deg,#c9a84c,#f0d080)">🕐</div>
            <p class="text-sm font-bold" style="color:#3b1a0e">Jam Operasional</p>
          </div>
          <div class="space-y-2">
            <div v-for="jam in jamOperasional" :key="jam.hari"
                 class="flex items-center justify-between py-2 border-b last:border-0" style="border-color:#f0e8dc">
              <span class="text-xs font-medium" style="color:#7a5c44">{{ jam.hari }}</span>
              <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full"
                    :style="jam.open ? 'background:#fef2f2;color:#991b1b' : 'background:#faf6f1;color:#a07850'">
                {{ jam.waktu }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ══ FAQ SECTION ══ -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
      <div class="text-center mb-10">
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#c9a84c">Help Center</p>
        <h2 class="text-2xl md:text-3xl font-bold" style="color:#3b1a0e;font-family:'Playfair Display',serif">Frequently Asked Questions</h2>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-5xl mx-auto">
        <div
          v-for="(faq, i) in faqs"
          :key="i"
          class="rounded-2xl overflow-hidden cursor-pointer transition-all duration-200"
          style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)"
          @click="activeFaq = activeFaq === i ? null : i"
          @mouseover="$event.currentTarget.style.boxShadow='0 8px 30px rgba(127,29,29,0.12)'"
          @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.06)'"
        >
          <div class="flex items-center justify-between gap-3 px-5 py-4">
            <p class="text-sm font-semibold" style="color:#3b1a0e">{{ faq.q }}</p>
            <svg
              class="w-4 h-4 shrink-0 transition-transform duration-300"
              :style="activeFaq === i ? 'transform:rotate(180deg);color:#b91c1c' : 'color:#a07850'"
              fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
          <transition name="faq-expand">
            <div v-if="activeFaq === i" class="px-5 pb-4">
              <p class="text-xs leading-relaxed" style="color:#7a5c44">{{ faq.a }}</p>
            </div>
          </transition>
        </div>
      </div>
    </section>

    <!-- ══ MODAL PROFIL ══ -->
    <transition name="modal-fade">
      <div v-if="showProfilModal"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(59,26,14,0.6);backdrop-filter:blur(6px)"
           @click.self="showProfilModal = false">
        <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff">
          <div class="relative px-6 py-5 flex items-center justify-between"
               style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
            <div class="absolute right-0 top-0 w-40 h-full opacity-10"
                 style="background:radial-gradient(circle at 80% 50%, #c9a84c 0%, transparent 60%)"></div>
            <div class="flex items-center gap-4 relative z-10">
              <div class="w-14 h-14 rounded-2xl overflow-hidden flex items-center justify-center text-xl font-bold text-white flex-shrink-0 border-2"
                   style="background:linear-gradient(135deg,#b91c1c,#f87171);border-color:rgba(201,168,76,0.4)">
                <span>{{ currentUser.initial }}</span>
              </div>
              <div>
                <p class="text-white font-bold text-base leading-tight" style="font-family:'Playfair Display',serif">{{ currentUser.name }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full font-semibold" style="background:rgba(201,168,76,0.2);color:#c9a84c">Tamu</span>
              </div>
            </div>
            <button @click="showProfilModal = false"
                    class="relative z-10 w-7 h-7 rounded-lg flex items-center justify-center text-white/60 hover:text-white hover:bg-white/15 transition-all text-xl">×</button>
          </div>
          <div class="px-6 py-5">
            <p class="text-sm text-center" style="color:#a07850">Untuk mengubah profil, silakan kunjungi halaman akun Anda.</p>
          </div>
        </div>
      </div>
    </transition>

  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'

const BASE_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000'

const mobileMenu     = ref(false)
const isLoggedIn     = ref(false)
const showDropdown   = ref(false)
const showProfilModal = ref(false)
const dropdownRef    = ref(null)
const activeFaq      = ref(null)
const formLoading    = ref(false)

const navLinks = [
  { label: 'Home',    path: '/tamu/tamu' },
  { label: 'Rooms',   path: '/tamu/rooms' },
  { label: 'Contact', path: '/tamu/contact' },
]

const currentUser = ref({
  name: 'Tamu',
  initial: 'T',
  email: '',
  role: 'tamu',
  foto: null,
  id: null,
})

const form = ref({
  nama: '',
  email: '',
  telepon: '',
  topik: '',
  pesan: '',
})

const formAlert = ref({ show: false, type: 'success', msg: '' })

const jamOperasional = [
  { hari: 'Front Desk (24 jam)',   waktu: '00.00 – 24.00', open: true },
  { hari: 'Restoran',              waktu: '06.00 – 22.00', open: true },
  { hari: 'Spa & Wellness',        waktu: '08.00 – 21.00', open: true },
  { hari: 'Kolam Renang',          waktu: '06.00 – 22.00', open: true },
  { hari: 'Business Center',       waktu: '08.00 – 20.00', open: true },
]

const faqs = [
  {
    q: 'Bagaimana cara melakukan reservasi kamar?',
    a: 'Anda dapat melakukan reservasi melalui halaman Reservation di website kami, menghubungi kami via telepon, atau langsung datang ke front desk kami yang buka 24 jam.'
  },
  {
    q: 'Apakah ada fasilitas antar-jemput bandara?',
    a: 'Ya, kami menyediakan layanan airport transfer dengan charge tambahan. Silakan hubungi kami minimal 24 jam sebelum kedatangan untuk pemesanan.'
  },
  {
    q: 'Kapan batas waktu check-in dan check-out?',
    a: 'Check-in tersedia mulai pukul 14.00 WIB dan check-out paling lambat pukul 12.00 WIB. Late check-out dapat diatur sesuai ketersediaan kamar.'
  },
  {
    q: 'Apakah sarapan sudah termasuk dalam harga kamar?',
    a: 'Paket sarapan tersedia di beberapa tipe kamar. Informasi lebih lanjut dapat dilihat pada detail paket saat melakukan reservasi.'
  },
  {
    q: 'Bagaimana kebijakan pembatalan reservasi?',
    a: 'Pembatalan gratis hingga 48 jam sebelum tanggal check-in. Pembatalan setelah itu dikenakan biaya sebesar satu malam inap.'
  },
  {
    q: 'Apakah hotel menerima hewan peliharaan?',
    a: 'Maaf, Hotel 71 saat ini belum menerima hewan peliharaan demi kenyamanan seluruh tamu kami.'
  },
]

function goToLogin() {
  window.location.href = '/'
}

function handleLogout() {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('current_user')
  isLoggedIn.value = false
  showDropdown.value = false
  window.location.href = '/'
}

function submitForm() {
  const { nama, email, topik, pesan } = form.value
  if (!nama.trim() || !email.trim() || !topik || !pesan.trim()) {
    formAlert.value = { show: true, type: 'error', msg: 'Mohon lengkapi semua field yang wajib diisi.' }
    setTimeout(() => { formAlert.value.show = false }, 3500)
    return
  }

  formLoading.value = true
  // Simulasi kirim (ganti dengan API call jika ada endpoint)
  setTimeout(() => {
    formLoading.value = false
    formAlert.value = { show: true, type: 'success', msg: 'Pesan berhasil dikirim! Kami akan menghubungi Anda segera.' }
    form.value = { nama: '', email: '', telepon: '', topik: '', pesan: '' }
    setTimeout(() => { formAlert.value.show = false }, 4000)
  }, 1500)
}

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    showDropdown.value = false
  }
}

function _normalizeFoto(foto) {
  if (!foto) return null
  if (foto.startsWith('http://') || foto.startsWith('https://')) return foto
  return BASE_URL + foto
}

async function fetchCurrentUser() {
  isLoggedIn.value = !!localStorage.getItem('auth_token')
  if (!isLoggedIn.value) return
  try {
    const stored = localStorage.getItem('current_user')
    if (stored) {
      const u = JSON.parse(stored)
      currentUser.value = {
        name:    u.nama_user ?? u.name ?? 'Tamu',
        initial: (u.nama_user ?? u.name ?? 'T')[0].toUpperCase(),
        role:    u.role ?? 'tamu',
        foto:    _normalizeFoto(u.foto),
        id:      u.id_user ?? u.id ?? null,
        email:   u.email ?? '',
      }
    }
  } catch (err) {
    console.error('[fetchCurrentUser] Error:', err)
  }
}

onMounted(async () => {
  await fetchCurrentUser()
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
.faq-expand-enter-active, .faq-expand-leave-active {
  transition: all 0.25s ease;
  overflow: hidden;
}
.faq-expand-enter-from, .faq-expand-leave-to {
  max-height: 0;
  opacity: 0;
}
.faq-expand-enter-to, .faq-expand-leave-from {
  max-height: 200px;
  opacity: 1;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>