<template>
  <div class="min-h-screen flex font-body bg-stone-50">

    <!-- LEFT PANEL -->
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
      <svg class="absolute bottom-0 right-0 opacity-[0.06] w-96 h-96" viewBox="0 0 400 400" fill="none">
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
        <div class="flex items-center gap-5 mb-10">
          <div class="h-px flex-1 max-w-[48px]" style="background: rgba(212,163,100,0.4);"></div>
          <span class="text-xs tracking-[0.45em] uppercase font-body" style="color: rgba(212,163,100,0.5);">Bergabung Bersama Kami</span>
        </div>

        <h1 class="font-display leading-[1.08] mb-6" style="color: #f5efe6; font-size: 3.5rem; font-weight: 300; letter-spacing: -0.01em;">
          Buat<br />
          <span style="color: #d4a364; font-weight: 500; font-style: italic;">Akun</span><br />
          Baru
        </h1>

        <p class="text-sm leading-relaxed max-w-[300px] mb-12 font-body" style="color: rgba(245,239,230,0.45); font-weight: 300; letter-spacing: 0.02em;">
          Daftarkan diri Anda dan nikmati kemudahan memesan kamar serta layanan hotel kami.
        </p>

        <!-- Perks -->
        <div class="space-y-5">
          <div class="flex items-start gap-4">
            <div class="w-7 h-7 rounded-sm flex items-center justify-center shrink-0 mt-0.5"
              style="background: rgba(212,163,100,0.12); border: 1px solid rgba(212,163,100,0.3);">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="#d4a364" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-body font-medium" style="color: rgba(245,239,230,0.8);">Reservasi Mudah</p>
              <p class="text-xs font-body mt-0.5" style="color: rgba(245,239,230,0.35); font-weight: 300;">Pesan kamar kapan saja, di mana saja</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <div class="w-7 h-7 rounded-sm flex items-center justify-center shrink-0 mt-0.5"
              style="background: rgba(212,163,100,0.12); border: 1px solid rgba(212,163,100,0.3);">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="#d4a364" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-body font-medium" style="color: rgba(245,239,230,0.8);">Akun Aman</p>
              <p class="text-xs font-body mt-0.5" style="color: rgba(245,239,230,0.35); font-weight: 300;">Data pribadi Anda terlindungi</p>
            </div>
          </div>
          <div class="flex items-start gap-4">
            <div class="w-7 h-7 rounded-sm flex items-center justify-center shrink-0 mt-0.5"
              style="background: rgba(212,163,100,0.12); border: 1px solid rgba(212,163,100,0.3);">
              <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="#d4a364" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <p class="text-sm font-body font-medium" style="color: rgba(245,239,230,0.8);">Layanan 24/7</p>
              <p class="text-xs font-body mt-0.5" style="color: rgba(245,239,230,0.35); font-weight: 300;">Tim kami siap melayani setiap saat</p>
            </div>
          </div>
        </div>
      </div>

      <!-- BOTTOM -->
      <div class="relative z-10">
        <p class="text-xs tracking-widest font-body" style="color: rgba(212,163,100,0.25);">© 2024 Grand Hotel · All rights reserved.</p>
      </div>
    </div>

    <!-- RIGHT PANEL -->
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
        <div class="flex items-center gap-3 mb-8 lg:hidden">
          <div class="w-9 h-9 flex items-center justify-center" style="background: #1a0a0a; border-radius: 2px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="#d4a364" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21" />
            </svg>
          </div>
          <p class="font-display tracking-[0.22em] uppercase text-sm" style="color: #1a0a0a; font-weight: 500;">Grand Hotel</p>
        </div>

        <!-- Heading -->
        <div class="mb-8">
          <div class="flex items-center gap-3 mb-4">
            <div class="h-px w-8" style="background: #d4a364;"></div>
            <p class="text-xs tracking-[0.42em] uppercase font-body" style="color: #d4a364; font-weight: 500;">Pendaftaran Tamu</p>
          </div>
          <h2 class="font-display mb-2" style="font-size: 2rem; font-weight: 300; color: #1a0a0a; letter-spacing: -0.01em;">
            <template v-if="!registered">Buat Akun Baru</template>
            <template v-else>Pendaftaran Berhasil</template>
          </h2>
          <p class="text-sm font-body" style="color: #9a8878; font-weight: 300; letter-spacing: 0.01em;">
            <template v-if="!registered">Isi data di bawah untuk membuat akun tamu</template>
            <template v-else>Akun Anda telah berhasil dibuat</template>
          </p>
        </div>

        <!-- FORM / SUCCESS -->
        <Transition name="slide-fade" mode="out-in">

          <!-- Form -->
          <div v-if="!registered" key="form">
            <form @submit.prevent="handleRegister" class="space-y-5">

              <!-- Nama Lengkap -->
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">Nama Lengkap *</label>
                <input 
                  v-model="form.nama_user" 
                  type="text" 
                  placeholder="Nama lengkap Anda" 
                  required 
                  class="input-field"
                  @blur="checkNamaAvailability"
                />
                <p v-if="namaError" class="mt-1.5 text-xs font-body" style="color: #e53e3e;">
                  {{ namaError }}
                </p>
                <p v-else-if="namaSuccess && form.nama_user" class="mt-1.5 text-xs font-body" style="color: #38a169;">
                  ✓ Nama tersedia
                </p>
              </div>

              <!-- Foto Profil -->
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">Foto Profil</label>
                <div
                  class="relative flex flex-col items-center justify-center gap-2 cursor-pointer rounded-sm transition-all duration-200"
                  style="border: 1px dashed #e8e0d6; background: #ffffff; padding: 1.25rem 1rem;"
                  :style="fotoPreview ? 'border-color: #d4a364; box-shadow: 0 0 0 3px rgba(212,163,100,0.12);' : ''"
                  @click="$refs.fotoInput.click()"
                  @dragover.prevent
                  @drop.prevent="onFotoDrop"
                >
                  <template v-if="fotoPreview">
                    <img :src="fotoPreview" alt="Preview" class="w-20 h-20 rounded-full object-cover" style="border: 2px solid rgba(212,163,100,0.5);" />
                    <p class="text-xs font-body" style="color: #d4a364; font-weight: 400;">{{ fotoFile?.name }}</p>
                    <button type="button" @click.stop="hapusFoto"
                      class="text-xs font-body transition-colors duration-200"
                      style="color: #c4b8a8; font-weight: 300;"
                      onmouseover="this.style.color='#9b2020'" onmouseout="this.style.color='#c4b8a8'">
                      Hapus foto
                    </button>
                  </template>
                  <template v-else>
                    <div class="w-12 h-12 rounded-full flex items-center justify-center" style="background: rgba(212,163,100,0.08); border: 1px solid rgba(212,163,100,0.25);">
                      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="#d4a364" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                      </svg>
                    </div>
                    <p class="text-xs font-body" style="color: #9a8878; font-weight: 400;">Klik atau seret foto ke sini</p>
                    <p class="text-xs font-body" style="color: #c4b8a8; font-weight: 300;">JPG, PNG · Maks. 2 MB</p>
                  </template>
                  <input ref="fotoInput" type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onFotoChange" />
                </div>
                <p v-if="fotoError" class="mt-1.5 text-xs font-body" style="color: #9b2020;">{{ fotoError }}</p>
              </div>

              <!-- Email -->
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">Email *</label>
                <input 
                  v-model="form.email" 
                  type="email" 
                  placeholder="contoh@email.com" 
                  required 
                  class="input-field"
                  @blur="checkEmailAvailability"
                />
                <p v-if="emailError" class="mt-1.5 text-xs font-body" style="color: #e53e3e;">
                  {{ emailError }}
                </p>
                <p v-else-if="emailSuccess && form.email" class="mt-1.5 text-xs font-body" style="color: #38a169;">
                  ✓ Email tersedia
                </p>
              </div>

              <!-- Password -->
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">Password *</label>
                <div class="relative">
                  <input v-model="form.password" :type="showPassword ? 'text' : 'password'"
                    placeholder="Minimal 6 karakter" required class="input-field pr-12" />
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
                <p class="mt-1.5 text-xs font-body" style="color: #c4b8a8; font-weight: 300;">Minimal 6 karakter</p>
              </div>

              <!-- Konfirmasi Password -->
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">Konfirmasi Password *</label>
                <input v-model="form.password_confirmation" :type="showPassword ? 'text' : 'password'"
                  placeholder="Ulangi password" required class="input-field" />
              </div>

              <div v-if="errorMsg" class="flex items-start gap-2.5 text-sm px-4 py-3.5 rounded-sm font-body alert-error">
                <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                {{ errorMsg }}
              </div>

              <button type="submit" :disabled="loading || !isFormValid" class="btn-primary">
                <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 14 8.373 14 12h-4z"></path>
                </svg>
                <span class="text-xs tracking-[0.38em] uppercase font-body font-semibold">
                  {{ loading ? 'Memproses...' : 'Daftar Sekarang' }}
                </span>
              </button>

              <!-- Already have account -->
              <p class="text-center text-xs font-body pt-1" style="color: #c4b8a8; font-weight: 300;">
                Sudah punya akun?
                <NuxtLink to="/" class="font-medium transition-colors duration-200 hover:opacity-70 ml-1"
                  style="color: #d4a364;">
                  Masuk di sini
                </NuxtLink>
              </p>

            </form>
          </div>

          <!-- Success -->
          <div v-else key="success" class="text-center py-2">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-7"
              style="background: rgba(212,163,100,0.08); border: 1px solid rgba(212,163,100,0.3);">
              <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="color: #d4a364;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="mb-8 px-4 py-4 rounded-sm" style="background: rgba(212,163,100,0.06); border: 1px solid rgba(212,163,100,0.2);">
              <p class="text-xs tracking-widest uppercase font-body mb-1" style="color: rgba(212,163,100,0.6);">Selamat Datang</p>
              <p class="font-display text-lg" style="color: #1a0a0a; font-weight: 400;">{{ form.nama_user }}</p>
            </div>
            <p class="text-sm font-body leading-relaxed mb-8" style="color: #9a8878; font-weight: 300;">
              Akun Anda telah berhasil dibuat.<br />
              Silakan masuk untuk melanjutkan.
            </p>
            <NuxtLink to="/" class="btn-primary inline-flex">
              <span class="text-xs tracking-[0.38em] uppercase font-body font-semibold">Masuk Sekarang</span>
            </NuxtLink>
          </div>

        </Transition>

      </div>
    </div>

  </div>
</template>

<script setup>
const showPassword = ref(false)
const loading      = ref(false)
const errorMsg     = ref('')
const registered   = ref(false)

// Validasi Nama
const namaError = ref('')
const namaSuccess = ref(false)
let checkNamaTimeout = null

// Validasi Email
const emailError = ref('')
const emailSuccess = ref(false)
let checkEmailTimeout = null

const fotoFile    = ref(null)
const fotoPreview = ref('')
const fotoError   = ref('')

const form = reactive({
  nama_user: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const { public: { apiBase } } = useRuntimeConfig()

// Computed untuk validasi form
const isFormValid = computed(() => {
  return form.nama_user && 
         !namaError.value && 
         namaSuccess.value &&
         form.email && 
         !emailError.value &&
         emailSuccess.value &&
         form.password && 
         form.password_confirmation && 
         form.password === form.password_confirmation &&
         form.password.length >= 6
})

// Cek ketersediaan NAMA
async function checkNamaAvailability() {
  if (!form.nama_user || form.nama_user.length < 3) {
    namaError.value = ''
    namaSuccess.value = false
    return
  }
  
  if (checkNamaTimeout) clearTimeout(checkNamaTimeout)
  
  checkNamaTimeout = setTimeout(async () => {
    try {
      const response = await $fetch(`${apiBase}/check-nama`, {
        method: 'POST',
        body: { nama_user: form.nama_user }
      })
      
      if (response.exists) {
        namaError.value = `❌ Nama "${form.nama_user}" sudah digunakan. Silakan gunakan nama lain.`
        namaSuccess.value = false
      } else {
        namaError.value = ''
        namaSuccess.value = true
      }
    } catch (err) {
      console.error('Error checking nama:', err)
      namaError.value = ''
      namaSuccess.value = true
    }
  }, 500)
}

// Cek ketersediaan EMAIL
async function checkEmailAvailability() {
  if (!form.email || !form.email.includes('@')) {
    emailError.value = ''
    emailSuccess.value = false
    return
  }
  
  if (checkEmailTimeout) clearTimeout(checkEmailTimeout)
  
  checkEmailTimeout = setTimeout(async () => {
    try {
      const response = await $fetch(`${apiBase}/check-email`, {
        method: 'POST',
        body: { email: form.email }
      })
      
      if (response.exists) {
        emailError.value = `❌ Email "${form.email}" sudah digunakan. Silakan gunakan email lain.`
        emailSuccess.value = false
      } else {
        emailError.value = ''
        emailSuccess.value = true
      }
    } catch (err) {
      console.error('Error checking email:', err)
      emailError.value = ''
      emailSuccess.value = true
    }
  }, 500)
}

function onFotoChange(e) {
  const file = e.target.files?.[0]
  if (file) setFoto(file)
}

function onFotoDrop(e) {
  const file = e.dataTransfer.files?.[0]
  if (file) setFoto(file)
}

function setFoto(file) {
  fotoError.value = ''
  const allowedTypes = ['image/jpeg', 'image/png', 'image/webp']
  if (!allowedTypes.includes(file.type)) {
    fotoError.value = 'Format file tidak didukung. Gunakan JPG atau PNG.'
    return
  }
  if (file.size > 2 * 1024 * 1024) {
    fotoError.value = 'Ukuran file melebihi 2 MB.'
    return
  }
  fotoFile.value    = file
  fotoPreview.value = URL.createObjectURL(file)
}

function hapusFoto() {
  fotoFile.value    = null
  fotoPreview.value = ''
  fotoError.value   = ''
}

async function handleRegister() {
  loading.value  = true
  errorMsg.value = ''
  
  // Validasi nama sudah dicek
  if (namaError.value) {
    errorMsg.value = namaError.value
    loading.value = false
    return
  }
  
  // Validasi email sudah dicek
  if (emailError.value) {
    errorMsg.value = emailError.value
    loading.value = false
    return
  }
  
  if (form.password !== form.password_confirmation) {
    errorMsg.value = 'Password dan konfirmasi password tidak sama.'
    loading.value  = false
    return
  }
  
  if (form.password.length < 6) {
    errorMsg.value = 'Password minimal 6 karakter.'
    loading.value  = false
    return
  }
  
  try {
    let response
    if (fotoFile.value) {
      const body = new FormData()
      Object.entries({ ...form, role: 'tamu' }).forEach(([k, v]) => body.append(k, v))
      body.append('foto_profil', fotoFile.value)
      const res = await fetch(`${apiBase}/register`, { method: 'POST', body })
      if (!res.ok) {
        const json = await res.json().catch(() => ({}))
        throw { data: json }
      }
      response = await res.json()
    } else {
      response = await $fetch(`${apiBase}/register`, {
        method: 'POST',
        body: { ...form, role: 'tamu' }
      })
    }
    
    if (response.success) {
      registered.value = true
    } else {
      errorMsg.value = response.message || 'Gagal mendaftar. Coba lagi.'
    }
  } catch (err) {
    console.error('Registration error:', err)
    if (err?.data?.errors?.nama_user) {
      errorMsg.value = err.data.errors.nama_user[0]
    } else if (err?.data?.errors?.email) {
      errorMsg.value = err.data.errors.email[0]
    } else if (err?.data?.message) {
      errorMsg.value = err.data.message
    } else {
      errorMsg.value = 'Gagal mendaftar. Silakan coba lagi.'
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

.alert-error { background: #fdf5f5; border: 1px solid #f5d0d0; color: #9b2020; }

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity 0.24s ease, transform 0.24s ease;
}
.slide-fade-enter-from { opacity: 0; transform: translateY(10px); }
.slide-fade-leave-to  { opacity: 0; transform: translateY(-10px); }
</style>