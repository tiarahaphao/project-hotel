<template>
  <div class="min-h-screen flex font-body bg-stone-50">

    <!-- ═══════════════ LEFT PANEL ═══════════════ -->
    <div class="hidden lg:flex lg:w-[55%] relative flex-col justify-between p-14 overflow-hidden"
      style="background: linear-gradient(160deg, #1a0a0a 0%, #2d0f0f 45%, #3d1515 100%);">

      <!-- Warm ambient glow -->
      <div class="absolute top-0 right-0 w-[600px] h-[600px] rounded-full opacity-20"
        style="background: radial-gradient(circle, #b91c1c 0%, transparent 70%); transform: translate(30%, -30%);"></div>
      <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full opacity-10"
        style="background: radial-gradient(circle, #c2410c 0%, transparent 70%); transform: translate(-30%, 30%);"></div>

      <!-- Thin gold vertical rule -->
      <div class="absolute right-0 top-0 h-full w-px"
        style="background: linear-gradient(to bottom, transparent, rgba(212,163,100,0.3) 30%, rgba(212,163,100,0.3) 70%, transparent);"></div>

      <!-- Decorative arc lines -->
      <svg class="absolute bottom-0 right-0 opacity-[0.06] w-96 h-96" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="400" cy="400" r="120" stroke="#d4a364" stroke-width="1"/>
        <circle cx="400" cy="400" r="200" stroke="#d4a364" stroke-width="1"/>
        <circle cx="400" cy="400" r="300" stroke="#d4a364" stroke-width="1"/>
      </svg>

      <!-- LOGO -->
      <div class="relative z-10 flex items-center gap-4">
        <div class="w-10 h-10 flex items-center justify-center" style="border: 1px solid rgba(212,163,100,0.5); border-radius: 2px;">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="#d4a364" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21" />
          </svg>
        </div>
        <div>
          <p class="text-xs tracking-[0.45em] uppercase font-body" style="color: rgba(212,163,100,0.55);">Sistem Manajemen</p>
          <p class="font-display tracking-[0.22em] uppercase text-sm" style="color: #d4a364; font-weight: 500;">Grand Hotel</p>
        </div>
      </div>

      <!-- CENTER CONTENT -->
      <div class="relative z-10">
        <div class="flex items-center gap-5 mb-12">
          <div class="h-px flex-1 max-w-[48px]" style="background: rgba(212,163,100,0.4);"></div>
          <span class="text-xs tracking-[0.45em] uppercase font-body" style="color: rgba(212,163,100,0.5);">Est. 2024</span>
        </div>

        <h1 class="font-display leading-[1.08] mb-8" style="color: #f5efe6; font-size: 3.75rem; font-weight: 300; letter-spacing: -0.01em;">
          Selamat<br />
          <span style="color: #d4a364; font-weight: 500; font-style: italic;">Datang</span><br />
          Kembali
        </h1>

        <p class="text-sm leading-relaxed max-w-[300px] mb-14 font-body" style="color: rgba(245,239,230,0.45); font-weight: 300; letter-spacing: 0.02em;">
          Kelola reservasi, kamar, dan laporan hotel dengan mudah dan efisien.
        </p>

        <!-- Stats -->
        <div class="flex gap-0 overflow-hidden" style="border: 1px solid rgba(212,163,100,0.2); border-radius: 3px;">
          <div class="flex-1 px-6 py-5 text-center" style="background: rgba(212,163,100,0.06);">
            <p class="font-display text-2xl" style="color: #d4a364; font-weight: 400;">71<span class="text-lg opacity-60">+</span></p>
            <p class="text-xs tracking-[0.35em] uppercase mt-1.5 font-body" style="color: rgba(245,239,230,0.35);">Kamar</p>
          </div>
          <div class="w-px" style="background: rgba(212,163,100,0.15);"></div>
          <div class="flex-1 px-6 py-5 text-center" style="background: rgba(212,163,100,0.06);">
            <p class="font-display text-2xl" style="color: #d4a364; font-weight: 400;">3<span class="text-base opacity-60">★</span></p>
            <p class="text-xs tracking-[0.35em] uppercase mt-1.5 font-body" style="color: rgba(245,239,230,0.35);">Tipe</p>
          </div>
          <div class="w-px" style="background: rgba(212,163,100,0.15);"></div>
          <div class="flex-1 px-6 py-5 text-center" style="background: rgba(212,163,100,0.06);">
            <p class="font-display text-2xl" style="color: #d4a364; font-weight: 400;">24<span class="text-base opacity-60">/7</span></p>
            <p class="text-xs tracking-[0.35em] uppercase mt-1.5 font-body" style="color: rgba(245,239,230,0.35);">Layanan</p>
          </div>
        </div>
      </div>

      <!-- BOTTOM -->
      <div class="relative z-10">
        <p class="text-xs tracking-widest font-body" style="color: rgba(212,163,100,0.25);">© 2024 Grand Hotel · All rights reserved.</p>
      </div>
    </div>

    <!-- ═══════════════ RIGHT PANEL ═══════════════ -->
    <div class="w-full lg:w-[45%] flex items-center justify-center p-8 relative overflow-hidden bg-stone-50">

      <!-- Top accent line -->
      <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-red-600 to-transparent"></div>

      <!-- Gradient blobs -->
      <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-red-100 opacity-40 blur-3xl"></div>
      <div class="absolute -bottom-32 -left-32 w-[28rem] h-[28rem] rounded-full bg-rose-100 opacity-30 blur-3xl"></div>
      <div class="absolute top-1/2 right-0 w-64 h-64 -translate-y-1/2 rounded-full bg-amber-100 opacity-25 blur-2xl"></div>

      <!-- Corner bracket ornaments -->
      <div class="absolute top-7 left-7 w-8 h-8 border-t-2 border-l-2 border-red-200 rounded-tl"></div>
      <div class="absolute top-7 right-7 w-8 h-8 border-t-2 border-r-2 border-red-200 rounded-tr"></div>
      <div class="absolute bottom-7 left-7 w-8 h-8 border-b-2 border-l-2 border-red-200 rounded-bl"></div>
      <div class="absolute bottom-7 right-7 w-8 h-8 border-b-2 border-r-2 border-red-200 rounded-br"></div>

      <div class="w-full max-w-[390px] relative z-10">

        <!-- Mobile Logo -->
        <div class="flex items-center gap-3 mb-10 lg:hidden">
          <div class="w-9 h-9 flex items-center justify-center" style="background: #1a0a0a; border-radius: 2px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="#d4a364" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21" />
            </svg>
          </div>
          <p class="font-display tracking-[0.22em] uppercase text-sm" style="color: #1a0a0a; font-weight: 500;">Grand Hotel</p>
        </div>

        <!-- Heading -->
        <div class="mb-10">
          <div class="flex items-center gap-3 mb-4">
            <div class="h-px w-8" style="background: #d4a364;"></div>
            <p class="text-xs tracking-[0.42em] uppercase font-body" style="color: #d4a364; font-weight: 500;">Portal Akses</p>
          </div>
          <h2 class="font-display mb-2" style="font-size: 2rem; font-weight: 300; color: #1a0a0a; letter-spacing: -0.01em;">
            Masuk ke Akun
          </h2>
          <p class="text-sm font-body" style="color: #9a8878; font-weight: 300; letter-spacing: 0.01em;">
            Masukkan kredensial Anda untuk melanjutkan
          </p>
        </div>

        <!-- TAB NAVIGASI -->
        <div class="flex gap-0 mb-10" style="border-bottom: 1px solid #e8e0d6;">
          <div class="flex-1 pb-3.5 text-xs tracking-[0.38em] uppercase text-center relative font-body tab-active">
            Masuk
            <span class="absolute bottom-0 left-0 w-full h-[2px] tab-underline"></span>
          </div>
          <NuxtLink to="/register"
            class="flex-1 pb-3.5 text-xs tracking-[0.38em] uppercase text-center relative font-body tab-inactive transition-colors duration-200">
            Daftar
          </NuxtLink>
        </div>

        <!-- ── FORMS ── -->
        <Transition name="slide-fade" mode="out-in">

          <!-- LOGIN -->
          <div key="login">
            <form @submit.prevent="handleLogin" class="space-y-6" autocomplete="off">

              <!-- Input dummy tersembunyi untuk mencegah autofill browser -->
              <input type="text" style="display:none" aria-hidden="true" />
              <input type="password" style="display:none" aria-hidden="true" />

              <!-- ── PILIH ROLE ── -->
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">
                  Masuk Sebagai
                </label>
                <div class="role-select-wrapper">
                  <select v-model="loginForm.role" required class="input-field role-select">
                    <option value="" disabled>— Pilih Peran —</option>
                    <option value="admin">Admin</option>
                    <option value="resepsionis">Resepsionis</option>
                    <option value="tamu">Tamu</option>
                  </select>
                  <!-- Icon chevron -->
                  <svg class="role-chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                  </svg>
                </div>
                <!-- Badge role yang dipilih -->
                <Transition name="slide-fade">
                  <div v-if="loginForm.role" class="flex items-center gap-2 mt-2.5">
                    <span class="role-badge" :class="`role-badge--${loginForm.role}`">
                      <span class="role-badge__dot"></span>
                      {{ roleLabel[loginForm.role] }}
                    </span>
                    <span class="text-xs font-body" style="color: #c4b8a8; font-weight: 300;">
                      → {{ rolePath[loginForm.role] }}
                    </span>
                  </div>
                </Transition>
              </div>

              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">Email</label>
                <input v-model="loginForm.email" type="email" placeholder="contoh@email.com" required
                  autocomplete="off" class="input-field" />
              </div>

              <div>
                <div class="flex items-center justify-between mb-2.5">
                  <label class="text-xs tracking-[0.35em] uppercase font-body" style="color: #9a8878; font-weight: 500;">Password</label>
                  <NuxtLink to="/forgot-password"
                    class="text-xs font-body transition-colors duration-200 hover:opacity-70"
                    style="color: #d4a364; font-weight: 500; letter-spacing: 0.04em;">
                    Lupa Password?
                  </NuxtLink>
                </div>
                <div class="relative">
                  <input v-model="loginForm.password" :type="showPassword ? 'text' : 'password'"
                    placeholder="••••••••" required autocomplete="new-password" class="input-field pr-12" />
                  <button type="button" @click="showPassword = !showPassword"
                    class="absolute right-4 top-1/2 -translate-y-1/2 transition-colors toggle-eye">
                    <svg v-if="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                  </button>
                </div>
              </div>

              <div v-if="errorMsg" class="flex items-start gap-2.5 text-sm px-4 py-3.5 rounded-sm font-body alert-error">
                <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                {{ errorMsg }}
              </div>

              <button type="submit" :disabled="loading || !loginForm.role" class="btn-primary mt-2">
                <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 14 8.373 14 12h-4z"></path>
                </svg>
                <span class="text-xs tracking-[0.38em] uppercase font-body font-semibold">
                  {{ loading ? 'Memproses...' : 'Masuk Sekarang' }}
                </span>
              </button>

              <!-- Belum punya akun -->
              <p class="text-center text-xs font-body pt-1" style="color: #c4b8a8; font-weight: 300;">
                Belum punya akun?
                <NuxtLink to="/register"
                  class="font-medium transition-colors duration-200 hover:opacity-70 ml-1"
                  style="color: #d4a364;">
                  Daftar di sini
                </NuxtLink>
              </p>

            </form>
          </div>

        </Transition>

      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'

const showPassword = ref(false)
const loading      = ref(false)
const errorMsg     = ref('')

const loginForm = reactive({ 
  email: '', 
  password: '', 
  role: '' 
})

// Label tampilan untuk setiap role
const roleLabel = {
  admin:       'Administrator',
  resepsionis: 'Resepsionis',
  tamu:        'Tamu',
}

// Path tujuan yang ditampilkan sebagai hint
const rolePath = {
  admin:       'Dashboard Admin',
  resepsionis: 'Dashboard Resepsionis',
  tamu:        'Dashboard Tamu',
}

// Mapping role → route navigasi
const roleRoute = {
  admin:       '/dashboard/admin',      // Sesuaikan dengan route admin Anda
  resepsionis: '/resepsionis/resepsionis',
  tamu:        '/tamu/tamu',
}

// Reset form saat halaman dimuat
onMounted(() => {
  loginForm.email    = ''
  loginForm.password = ''
  loginForm.role     = ''
})

// ============ API BASE URL ============
const apiBase = 'http://localhost:8000/api'

async function handleLogin() {
  if (!loginForm.role) {
    errorMsg.value = 'Silakan pilih peran terlebih dahulu.'
    return
  }

  loading.value  = true
  errorMsg.value = ''

  try {
    console.log('Mengirim request ke:', `${apiBase}/login`)
    console.log('Data:', {
      email: loginForm.email,
      password: loginForm.password,
      role: loginForm.role,
    })

    const res = await $fetch(`${apiBase}/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: {
        email:    loginForm.email,
        password: loginForm.password,
        role:     loginForm.role,
      },
    })

    console.log('Response dari server:', res)

    // ✅ AMBIL TOKEN DARI RESPONSE
    const token = res.access_token || res.token
    const user = res.user || res.data
    
    if (!token) {
      throw new Error('Token tidak ditemukan dalam response server')
    }

    // ✅ SIMPAN TOKEN KE LOCALSTORAGE (KEY YANG SAMA DENGAN admin.vue)
    localStorage.setItem('auth_token', token)
    localStorage.setItem('token', token) // simpan dengan dua key untuk kompatibilitas
    
    // ✅ SIMPAN DATA USER
    if (user) {
      localStorage.setItem('current_user', JSON.stringify({
        id_user  : user.id_user ?? user.id,
        nama_user: user.nama_user ?? user.name,
        email    : user.email,
        role     : user.role,
        foto     : user.foto ?? null,
      }))
    }

    console.log('Token tersimpan:', localStorage.getItem('auth_token'))
    console.log('User tersimpan:', localStorage.getItem('current_user'))

    // ✅ REDIRECT BERDASARKAN ROLE
    const role = user?.role || loginForm.role
    
    if (roleRoute[role]) {
      // Redirect ke halaman sesuai role
      navigateTo(roleRoute[role])
    } else {
      errorMsg.value = 'Role tidak dikenali. Hubungi administrator.'
    }
    
  } catch (err) {
    console.error('Error detail:', err)
    
    // Tampilkan pesan error yang lebih informatif
    if (err?.data?.message) {
      errorMsg.value = err.data.message
    } else if (err?.message) {
      errorMsg.value = err.message
    } else {
      errorMsg.value = 'Email, password, atau peran tidak sesuai.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap');

.font-display { font-family: 'Cormorant Garamond', Georgia, serif; }
.font-body    { font-family: 'Jost', system-ui, sans-serif; }

.input-field {
  width: 100%;
  padding: 0.875rem 1rem;
  font-size: 0.875rem;
  color: #1a0a0a;
  background: #ffffff;
  border: 1px solid #e8e0d6;
  border-radius: 2px;
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
  font-family: 'Jost', system-ui, sans-serif;
  font-weight: 300;
  letter-spacing: 0.01em;
}
.input-field::placeholder { color: #c4b8a8; }
.input-field:focus {
  border-color: #d4a364;
  box-shadow: 0 0 0 3px rgba(212,163,100,0.12);
}

/* ── Role Select ── */
.role-select-wrapper {
  position: relative;
}
.role-select {
  appearance: none;
  -webkit-appearance: none;
  padding-right: 2.75rem;
  cursor: pointer;
}
.role-select option { color: #1a0a0a; }
.role-chevron {
  position: absolute;
  right: 1rem;
  top: 50%;
  transform: translateY(-50%);
  width: 1rem;
  height: 1rem;
  color: #c4b8a8;
  pointer-events: none;
}

/* ── Role Badge ── */
.role-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.375rem;
  padding: 0.2rem 0.65rem;
  border-radius: 2px;
  font-size: 0.7rem;
  font-family: 'Jost', system-ui, sans-serif;
  font-weight: 500;
  letter-spacing: 0.08em;
  text-transform: uppercase;
}
.role-badge__dot {
  width: 5px;
  height: 5px;
  border-radius: 50%;
  flex-shrink: 0;
}
.role-badge--admin {
  background: rgba(180, 83, 9, 0.1);
  color: #b45309;
  border: 1px solid rgba(180, 83, 9, 0.2);
}
.role-badge--admin .role-badge__dot { background: #b45309; }

.role-badge--resepsionis {
  background: rgba(30, 64, 175, 0.08);
  color: #1e40af;
  border: 1px solid rgba(30, 64, 175, 0.18);
}
.role-badge--resepsionis .role-badge__dot { background: #1e40af; }

.role-badge--tamu {
  background: rgba(21, 128, 61, 0.08);
  color: #15803d;
  border: 1px solid rgba(21, 128, 61, 0.18);
}
.role-badge--tamu .role-badge__dot { background: #15803d; }

.btn-primary {
  width: 100%;
  padding: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  background: #1a0a0a;
  color: #d4a364;
  border: 1px solid #2d1a0a;
  border-radius: 2px;
  transition: all 0.25s ease;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}
.btn-primary::after {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(212,163,100,0.1) 0%, transparent 60%);
  opacity: 0;
  transition: opacity 0.25s ease;
}
.btn-primary:hover::after { opacity: 1; }
.btn-primary:hover { background: #2d0f0f; border-color: rgba(212,163,100,0.4); }
.btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }

.toggle-eye { color: #c4b8a8; }
.toggle-eye:hover { color: #d4a364; }

.tab-active   { color: #1a0a0a; font-weight: 500; }
.tab-inactive { color: #c4b8a8; font-weight: 300; }
.tab-inactive:hover { color: #9a8878; }
.tab-underline { background: linear-gradient(to right, #d4a364, #b91c1c); }

.alert-error   { background: #fdf5f5; border: 1px solid #f5d0d0; color: #9b2020; }
.alert-success { background: #f5fdf8; border: 1px solid #c6e8d4; color: #1a6639; }

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity 0.24s ease, transform 0.24s ease;
}
.slide-fade-enter-from { opacity: 0; transform: translateY(10px); }
.slide-fade-leave-to  { opacity: 0; transform: translateY(-10px); }
</style>