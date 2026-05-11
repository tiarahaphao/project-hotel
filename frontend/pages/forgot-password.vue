<template>
  <div class="min-h-screen flex font-body bg-stone-50">

    <!-- LEFT PANEL -->
    <div class="hidden lg:flex lg:w-[55%] relative flex-col justify-between p-14 overflow-hidden"
      style="background: linear-gradient(160deg, #1a0a0a 0%, #2d0f0f 45%, #3d1515 100%);">

      <div class="absolute top-0 right-0 w-[600px] h-[600px] rounded-full opacity-20"
        style="background: radial-gradient(circle, #b91c1c 0%, transparent 70%); transform: translate(30%, -30%);"></div>
      <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full opacity-10"
        style="background: radial-gradient(circle, #c2410c 0%, transparent 70%); transform: translate(-30%, 30%);"></div>

      <div class="absolute right-0 top-0 h-full w-px"
        style="background: linear-gradient(to bottom, transparent, rgba(212,163,100,0.3) 30%, rgba(212,163,100,0.3) 70%, transparent);"></div>

      <svg class="absolute bottom-0 right-0 opacity-[0.06] w-96 h-96" viewBox="0 0 400 400" fill="none">
        <circle cx="400" cy="400" r="120" stroke="#d4a364" stroke-width="1"/>
        <circle cx="400" cy="400" r="200" stroke="#d4a364" stroke-width="1"/>
        <circle cx="400" cy="400" r="300" stroke="#d4a364" stroke-width="1"/>
      </svg>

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

      <div class="relative z-10">
        <div class="flex items-center gap-5 mb-10">
          <div class="h-px flex-1 max-w-[48px]" style="background: rgba(212,163,100,0.4);"></div>
          <span class="text-xs tracking-[0.45em] uppercase font-body" style="color: rgba(212,163,100,0.5);">Keamanan Akun</span>
        </div>

        <h1 class="font-display leading-[1.08] mb-6" style="color: #f5efe6; font-size: 3.5rem; font-weight: 300; letter-spacing: -0.01em;">
          Reset<br />
          <span style="color: #d4a364; font-weight: 500; font-style: italic;">Kata</span><br />
          Sandi
        </h1>

        <p class="text-sm leading-relaxed max-w-[300px] mb-12 font-body" style="color: rgba(245,239,230,0.45); font-weight: 300; letter-spacing: 0.02em;">
          Masukkan email akun Anda. Kami akan kirimkan kode OTP ke email penerima yang terdaftar.
        </p>

        <div class="space-y-4">
          <div class="flex items-center gap-4">
            <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 text-xs font-body font-medium"
              :style="step >= 1 ? 'background: rgba(212,163,100,0.15); border: 1px solid rgba(212,163,100,0.4); color: #d4a364;' : 'background: rgba(212,163,100,0.06); border: 1px solid rgba(212,163,100,0.15); color: rgba(212,163,100,0.4);'">1</div>
            <p class="text-sm font-body" :style="step >= 1 ? 'color: rgba(245,239,230,0.7);' : 'color: rgba(245,239,230,0.25);'">Masukkan email akun & email penerima OTP</p>
          </div>
          <div class="flex items-center gap-4">
            <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 text-xs font-body font-medium"
              :style="step >= 2 ? 'background: rgba(212,163,100,0.15); border: 1px solid rgba(212,163,100,0.4); color: #d4a364;' : 'background: rgba(212,163,100,0.06); border: 1px solid rgba(212,163,100,0.15); color: rgba(212,163,100,0.4);'">2</div>
            <p class="text-sm font-body" :style="step >= 2 ? 'color: rgba(245,239,230,0.7);' : 'color: rgba(245,239,230,0.25);'">Masukkan kode OTP</p>
          </div>
          <div class="flex items-center gap-4">
            <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 text-xs font-body font-medium"
              :style="step >= 3 ? 'background: rgba(212,163,100,0.15); border: 1px solid rgba(212,163,100,0.4); color: #d4a364;' : 'background: rgba(212,163,100,0.06); border: 1px solid rgba(212,163,100,0.15); color: rgba(212,163,100,0.4);'">3</div>
            <p class="text-sm font-body" :style="step >= 3 ? 'color: rgba(245,239,230,0.7);' : 'color: rgba(245,239,230,0.25);'">Buat kata sandi baru</p>
          </div>
        </div>
      </div>

      <div class="relative z-10">
        <p class="text-xs tracking-widest font-body" style="color: rgba(212,163,100,0.25);">© 2024 Grand Hotel · All rights reserved.</p>
      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full lg:w-[45%] flex items-center justify-center p-8 relative overflow-hidden bg-stone-50">

      <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-red-600 to-transparent"></div>

      <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-red-100 opacity-40 blur-3xl"></div>
      <div class="absolute -bottom-32 -left-32 w-[28rem] h-[28rem] rounded-full bg-rose-100 opacity-30 blur-3xl"></div>
      <div class="absolute top-1/2 right-0 w-64 h-64 -translate-y-1/2 rounded-full bg-amber-100 opacity-25 blur-2xl"></div>

      <div class="absolute top-7 left-7 w-8 h-8 border-t-2 border-l-2 border-red-200 rounded-tl"></div>
      <div class="absolute top-7 right-7 w-8 h-8 border-t-2 border-r-2 border-red-200 rounded-tr"></div>
      <div class="absolute bottom-7 left-7 w-8 h-8 border-b-2 border-l-2 border-red-200 rounded-bl"></div>
      <div class="absolute bottom-7 right-7 w-8 h-8 border-b-2 border-r-2 border-red-200 rounded-br"></div>

      <div class="w-full max-w-[390px] relative z-10">

        <div class="flex items-center gap-3 mb-10 lg:hidden">
          <div class="w-9 h-9 flex items-center justify-center" style="background: #1a0a0a; border-radius: 2px;">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="#d4a364" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21" />
            </svg>
          </div>
          <p class="font-display tracking-[0.22em] uppercase text-sm" style="color: #1a0a0a; font-weight: 500;">Grand Hotel</p>
        </div>

        <NuxtLink to="/"
          class="inline-flex items-center gap-2 mb-10 text-xs tracking-widest uppercase font-body transition-colors duration-200 hover:opacity-70"
          style="color: #d4a364; font-weight: 500;">
          <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
          </svg>
          Kembali ke Masuk
        </NuxtLink>

        <div class="mb-10">
          <div class="flex items-center gap-3 mb-4">
            <div class="h-px w-8" style="background: #d4a364;"></div>
            <p class="text-xs tracking-[0.42em] uppercase font-body" style="color: #d4a364; font-weight: 500;">Pemulihan Akun</p>
          </div>
          <h2 class="font-display mb-2" style="font-size: 2rem; font-weight: 300; color: #1a0a0a; letter-spacing: -0.01em;">
            <template v-if="step === 1">Lupa Kata Sandi?</template>
            <template v-else-if="step === 2">Verifikasi Kode OTP</template>
            <template v-else>Buat Password Baru</template>
          </h2>
          <p class="text-sm font-body" style="color: #9a8878; font-weight: 300; letter-spacing: 0.01em;">
            <template v-if="step === 1">Masukkan email akun dan email penerima OTP</template>
            <template v-else-if="step === 2">Kode OTP telah dikirim ke email penerima Anda</template>
            <template v-else>Buat kata sandi baru untuk akun Anda</template>
          </p>
        </div>

        <Transition name="slide-fade" mode="out-in">

          <!-- STEP 1: Input Email Akun & Email Penerima -->
          <div v-if="step === 1" key="step1">
            <div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-lg">
              <p class="text-xs font-bold text-amber-800 mb-1">⚠️ PERHATIAN PENTING!</p>
              <p class="text-xs text-amber-700">
                <strong>Email Gateway (pengirim):</strong> araa9867@gmail.com<br>
                ☑ Email ini <strong>TIDAK BISA</strong> menerima OTP karena merupakan email PENGIRIM.<br>
                ☑ Gunakan email <strong>LAIN</strong> untuk menerima kode OTP.
              </p>
            </div>

            <form @submit.prevent="sendOTP" class="space-y-6">
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">
                  Email Akun *
                </label>
                <input
                  v-model="accountEmail"
                  type="email"
                  placeholder="email@domain.com"
                  required
                  class="input-field"
                />
                <p class="mt-1.5 text-xs font-body" style="color: #c4b8a8; font-weight: 300;">
                  Email yang digunakan untuk login ke sistem
                </p>
              </div>

              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">
                  Email Penerima OTP *
                </label>
                <input
                  v-model="recipientEmail"
                  type="email"
                  placeholder="penerima@email.com"
                  required
                  class="input-field"
                />
                <p class="mt-1.5 text-xs font-body" style="color: #c4b8a8; font-weight: 300;">
                  Email tujuan untuk menerima kode verifikasi (tidak boleh araa9867@gmail.com)
                </p>
              </div>

              <div v-if="errorMsg" class="flex items-start gap-2.5 text-sm px-4 py-3.5 rounded-sm font-body alert-error">
                <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                {{ errorMsg }}
              </div>

              <button type="submit" :disabled="loading" class="btn-primary">
                <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 14 8.373 14 12h-4z"></path>
                </svg>
                <span class="text-xs tracking-[0.38em] uppercase font-body font-semibold">
                  {{ loading ? 'Mengirim...' : 'Kirim Kode OTP' }}
                </span>
              </button>
            </form>
          </div>

          <!-- STEP 2: Input OTP -->
          <div v-else-if="step === 2" key="step2">
            <form @submit.prevent="verifyOTP" class="space-y-6">
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">
                  Kode OTP
                </label>
                <input
                  v-model="otpCode"
                  type="text"
                  placeholder="000000"
                  maxlength="6"
                  required
                  class="input-field text-center text-2xl tracking-[0.3em]"
                  style="font-size: 1.5rem; letter-spacing: 0.3em;"
                />
                <p class="mt-2.5 text-xs font-body leading-relaxed" style="color: #c4b8a8; font-weight: 300;">
                  Kode OTP telah dikirim ke <strong>{{ recipientEmail }}</strong>. Berlaku selama 5 menit. Cek folder Spam jika tidak ditemukan.
                </p>
              </div>

              <div v-if="errorMsg" class="flex items-start gap-2.5 text-sm px-4 py-3.5 rounded-sm font-body alert-error">
                <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                {{ errorMsg }}
              </div>

              <button type="submit" :disabled="loading" class="btn-primary">
                <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 14 8.373 14 12h-4z"></path>
                </svg>
                <span class="text-xs tracking-[0.38em] uppercase font-body font-semibold">
                  {{ loading ? 'Memverifikasi...' : 'Verifikasi OTP' }}
                </span>
              </button>

              <div class="text-center mt-4">
                <button type="button" @click="resendOTP" :disabled="resendCooldown > 0" class="text-xs font-body transition-colors" style="color: #d4a364;">
                  <template v-if="resendCooldown > 0">Kirim ulang dalam {{ resendCooldown }} detik</template>
                  <template v-else>Kirim ulang kode OTP</template>
                </button>
              </div>

              <div class="text-center">
                <button type="button" @click="goBackToStep1" class="text-xs font-body transition-colors" style="color: #9a8878;">
                  Gunakan email lain
                </button>
              </div>
            </form>
          </div>

          <!-- STEP 3: Reset Password -->
          <div v-else key="step3">
            <form @submit.prevent="resetPassword" class="space-y-6">
              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">
                  Password Baru
                </label>
                <input
                  v-model="newPassword"
                  type="password"
                  placeholder="••••••••"
                  required
                  class="input-field"
                />
                <p class="mt-1.5 text-xs font-body" style="color: #c4b8a8; font-weight: 300;">
                  Minimal 6 karakter
                </p>
              </div>

              <div>
                <label class="block text-xs tracking-[0.35em] uppercase mb-2.5 font-body" style="color: #9a8878; font-weight: 500;">
                  Konfirmasi Password
                </label>
                <input
                  v-model="confirmPassword"
                  type="password"
                  placeholder="••••••••"
                  required
                  class="input-field"
                />
                <p v-if="passwordMismatch" class="mt-2.5 text-xs font-body" style="color: #e53e3e;">
                  Password tidak cocok
                </p>
              </div>

              <div v-if="errorMsg" class="flex items-start gap-2.5 text-sm px-4 py-3.5 rounded-sm font-body alert-error">
                <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                {{ errorMsg }}
              </div>

              <button type="submit" :disabled="loading || passwordMismatch" class="btn-primary">
                <svg v-if="loading" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 14 8.373 14 12h-4z"></path>
                </svg>
                <span class="text-xs tracking-[0.38em] uppercase font-body font-semibold">
                  {{ loading ? 'Menyimpan...' : 'Reset Password' }}
                </span>
              </button>
            </form>
          </div>

        </Transition>

        <!-- Success Modal -->
        <div v-if="showSuccess" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50" @click.self="closeSuccess">
          <div class="bg-white rounded-sm p-8 max-w-sm text-center mx-4">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
              <svg class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <h3 class="font-display text-xl mb-2" style="color: #1a0a0a;">Berhasil!</h3>
            <p class="text-sm font-body" style="color: #9a8878;">Password Anda telah berhasil direset.</p>
            <NuxtLink to="/" class="btn-primary mt-6 inline-block text-center">
              Kembali ke Masuk
            </NuxtLink>
          </div>
        </div>

      </div>
    </div>

  </div>
</template>

<script setup>
const loading = ref(false)
const errorMsg = ref('')
const step = ref(1)

// Step 1
const accountEmail = ref('')
const recipientEmail = ref('')

// Step 2
const otpCode = ref('')
const resendCooldown = ref(0)
let resendTimer = null

// Step 3
const newPassword = ref('')
const confirmPassword = ref('')
const showSuccess = ref(false)

const config = useRuntimeConfig()
const apiBase = config.public.apiBase

const SYSTEM_SENDER_EMAIL = 'araa9867@gmail.com'

const passwordMismatch = computed(() => {
  return newPassword.value !== confirmPassword.value && confirmPassword.value !== ''
})

async function sendOTP() {
  loading.value = true
  errorMsg.value = ''
  
  if (!recipientEmail.value) {
    errorMsg.value = 'Email penerima OTP harus diisi'
    loading.value = false
    return
  }
  
  if (recipientEmail.value.toLowerCase() === SYSTEM_SENDER_EMAIL.toLowerCase()) {
    errorMsg.value = '❌ Email penerima OTP tidak boleh menggunakan email pengirim sistem (' + SYSTEM_SENDER_EMAIL + '). Email ini adalah GATEWAY PENGIRIM dan TIDAK BISA menerima OTP. Silakan gunakan email lain.'
    loading.value = false
    return
  }
  
  if (recipientEmail.value.toLowerCase() === accountEmail.value.toLowerCase()) {
    errorMsg.value = '❌ Email penerima OTP tidak boleh sama dengan email akun. Silakan gunakan email lain.'
    loading.value = false
    return
  }
  
  if (!accountEmail.value) {
    errorMsg.value = 'Email akun harus diisi'
    loading.value = false
    return
  }
  
  try {
    const response = await $fetch(`${apiBase}/send-otp-email`, {
      method: 'POST',
      body: { 
        accountEmail: accountEmail.value,
        recipientEmail: recipientEmail.value
      }
    })
    
    if (response.success) {
      step.value = 2
      startResendCooldown()
    } else {
      errorMsg.value = response.message || 'Gagal mengirim OTP'
    }
  } catch (err) {
    console.error('Send OTP error:', err)
    errorMsg.value = err?.data?.message || 'Email akun tidak ditemukan atau email penerima tidak valid.'
  } finally {
    loading.value = false
  }
}

async function verifyOTP() {
  loading.value = true
  errorMsg.value = ''
  
  if (!otpCode.value || otpCode.value.length !== 6) {
    errorMsg.value = 'Kode OTP harus 6 digit'
    loading.value = false
    return
  }
  
  try {
    const response = await $fetch(`${apiBase}/verify-otp-email`, {
      method: 'POST',
      body: { 
        accountEmail: accountEmail.value,
        recipientEmail: recipientEmail.value,
        otp: otpCode.value 
      }
    })
    
    if (response.success) {
      step.value = 3
    } else {
      errorMsg.value = response.message || 'Kode OTP salah atau sudah kadaluarsa.'
    }
  } catch (err) {
    console.error('Verify OTP error:', err)
    errorMsg.value = err?.data?.message || 'Kode OTP salah atau sudah kadaluarsa.'
  } finally {
    loading.value = false
  }
}

async function resendOTP() {
  if (resendCooldown.value > 0) return
  
  loading.value = true
  errorMsg.value = ''
  
  try {
    const response = await $fetch(`${apiBase}/send-otp-email`, {
      method: 'POST',
      body: { 
        accountEmail: accountEmail.value,
        recipientEmail: recipientEmail.value
      }
    })
    
    if (response.success) {
      startResendCooldown()
      errorMsg.value = ''
    } else {
      errorMsg.value = response.message || 'Gagal mengirim ulang OTP.'
    }
  } catch (err) {
    console.error('Resend OTP error:', err)
    errorMsg.value = err?.data?.message || 'Gagal mengirim ulang OTP.'
  } finally {
    loading.value = false
  }
}

function startResendCooldown() {
  resendCooldown.value = 60
  if (resendTimer) clearInterval(resendTimer)
  resendTimer = setInterval(() => {
    if (resendCooldown.value > 0) {
      resendCooldown.value--
    } else {
      clearInterval(resendTimer)
    }
  }, 1000)
}

function goBackToStep1() {
  step.value = 1
  otpCode.value = ''
  errorMsg.value = ''
}

async function resetPassword() {
  if (passwordMismatch.value) {
    errorMsg.value = 'Password dan konfirmasi password tidak cocok'
    return
  }
  
  if (newPassword.value.length < 6) {
    errorMsg.value = 'Password minimal 6 karakter'
    return
  }
  
  loading.value = true
  errorMsg.value = ''
  
  try {
    const response = await $fetch(`${apiBase}/reset-password-otp`, {
      method: 'POST',
      body: {
        accountEmail: accountEmail.value,
        otp: otpCode.value,
        newPassword: newPassword.value
      }
    })
    
    if (response.success) {
      showSuccess.value = true
    } else {
      errorMsg.value = response.message || 'Gagal mereset password. Silakan coba lagi.'
    }
  } catch (err) {
    console.error('Reset password error:', err)
    errorMsg.value = err?.data?.message || 'Gagal mereset password. Silakan coba lagi.'
  } finally {
    loading.value = false
  }
}

function closeSuccess() {
  showSuccess.value = false
  navigateTo('/')
}

onUnmounted(() => {
  if (resendTimer) clearInterval(resendTimer)
})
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

.alert-error { background: #fdf5f5; border: 1px solid #f5d0d0; color: #9b2020; }

.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity 0.24s ease, transform 0.24s ease;
}
.slide-fade-enter-from { opacity: 0; transform: translateY(10px); }
.slide-fade-leave-to  { opacity: 0; transform: translateY(-10px); }
</style>