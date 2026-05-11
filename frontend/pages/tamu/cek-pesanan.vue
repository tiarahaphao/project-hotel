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
        <a href="/tamu/pesanan"
          class="px-5 py-2 rounded-xl text-sm font-semibold transition-all duration-200"
          style="border:1px solid #e8ddd0;color:#7a5c44;background:#fff"
          @mouseover="$event.currentTarget.style.background='#faf6f1'"
          @mouseleave="$event.currentTarget.style.background='#fff'">
          📋 Pesanan Saya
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
      <a href="/tamu/pesanan" class="px-5 py-2 rounded-xl text-sm font-semibold w-fit"
        style="border:1px solid #e8ddd0;color:#7a5c44">📋 Pesanan Saya</a>
      <button v-if="!isLoggedIn" @click="goToLogin" class="px-5 py-2 rounded-xl text-sm font-semibold text-white w-fit" style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">Log in</button>
      <button v-else @click="handleLogout" class="px-5 py-2 rounded-xl text-sm font-semibold w-fit" style="border:1px solid #e8ddd0;color:#7f1d1d">Logout</button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="py-12 px-6 relative overflow-hidden" style="background:linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%)">
    <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 80%,#c9a84c 0%,transparent 50%),radial-gradient(circle at 80% 20%,#fbbf24 0%,transparent 50%)"></div>
    <div class="relative max-w-7xl mx-auto text-center">
      <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-2" style="color:#c9a84c">Grand Hotel & Resort</p>
      <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 leading-tight" style="font-family:'Playfair Display',serif">Cek Pesanan</h1>
      <p class="text-sm" style="color:#e8c9a0">Masukkan nomor pemesanan dan email untuk melihat detail pesanan Anda.</p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="max-w-3xl mx-auto px-6 py-12 pb-20">
    
    <!-- Form Cek Pesanan -->
    <div class="rounded-2xl overflow-hidden shadow-xl" style="background:#fff;border:1px solid #e8ddd0">
      <div class="px-6 py-5" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl" style="background:rgba(201,168,76,0.2)">🔍</div>
          <div>
            <p class="text-xs tracking-widest uppercase font-semibold" style="color:#c9a84c">Cek Status Pesanan</p>
            <h3 class="text-lg font-bold text-white" style="font-family:'Playfair Display',serif">Cek Pesanan</h3>
          </div>
        </div>
      </div>

      <div class="px-6 py-6 space-y-5">
        <p class="text-sm" style="color:#7a5c44">Masukkan nomor pemesanan dan email untuk melihat detail dan mencetak bukti pesanan Anda.</p>

        <div>
          <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Nomor Pemesanan</label>
          <input v-model="cekForm.nomorPemesanan" type="text" placeholder="Contoh: INV-20260419-ROISSW"
            class="w-full px-4 py-3 rounded-xl text-sm outline-none transition-all"
            style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
            @focus="$event.target.style.borderColor='#b91c1c'"
            @blur="$event.target.style.borderColor='#e8ddd0'"
            @keyup.enter="submitCekPesanan" />
        </div>

        <div>
          <label class="block text-[10px] font-bold uppercase tracking-widest mb-1.5" style="color:#a07850">Email Pemesan</label>
          <input v-model="cekForm.email" type="email" placeholder="email@contoh.com"
            class="w-full px-4 py-3 rounded-xl text-sm outline-none transition-all"
            style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
            @focus="$event.target.style.borderColor='#b91c1c'"
            @blur="$event.target.style.borderColor='#e8ddd0'"
            @keyup.enter="submitCekPesanan" />
        </div>

        <div v-if="cekError" class="flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium"
          style="background:#fef2f2;color:#b91c1c;border:1px solid #fecaca">
          ⚠️ {{ cekError }}
        </div>

        <button @click="submitCekPesanan" :disabled="cekLoading"
          class="w-full py-3 rounded-xl text-sm font-semibold text-white shadow-md transition-all hover:-translate-y-0.5 disabled:opacity-50 flex items-center justify-center gap-2"
          style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
          <span v-if="cekLoading">⏳ Mencari...</span>
          <span v-else>🔍 Cek Pesanan</span>
        </button>
      </div>
    </div>

    <div v-if="cekLoading" class="flex flex-col items-center justify-center py-12">
      <div class="w-10 h-10 border-4 border-red-100 border-t-red-600 rounded-full animate-spin mb-3"></div>
      <p class="text-sm" style="color:#a07850">Mencari pesanan...</p>
    </div>

    <transition name="fade">
      <div v-if="cekResult && !cekLoading" class="mt-6 rounded-2xl overflow-hidden" style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 4px 20px rgba(59,26,14,0.08)">
        
        <div class="px-6 py-4" style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-[10px] tracking-widest uppercase font-semibold" style="color:#c9a84c">Hasil Pencarian</p>
              <p class="text-base font-bold text-white" style="font-family:'Playfair Display',serif">#{{ cekResult.nomor_pemesanan }}</p>
            </div>
            <span class="text-xs px-3 py-1.5 rounded-full font-bold"
              :style="getStatusBadge(cekResult.status_pemesanan)">
              {{ getStatusLabel(cekResult.status_pemesanan) }}
            </span>
          </div>
        </div>

        <div class="flex justify-center py-4" style="background:#faf6f1;border-bottom:1px solid #e8ddd0">
          <div class="text-center">
            <div class="p-3 rounded-xl" style="background:#fff;border:1px solid #e8ddd0">
              <img :src="qrCodeUrl" alt="QR Code" class="w-32 h-32" />
            </div>
            <p class="text-[10px] mt-2" style="color:#a07850">Scan QR Code ini saat check-in</p>
          </div>
        </div>

        <div class="p-6 space-y-3" style="background:#faf6f1">
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Nama Pemesan</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ cekResult.nama_pemesan }}</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Email</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ cekResult.email_pemesan }}</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Tipe Kamar</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ displayTipeKamar }}</span>
          </div>
          <div v-if="cekResult.nomor_kamar" class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Nomor Kamar</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ cekResult.nomor_kamar }}</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Check-in</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ formatDate(cekResult.tgl_check_in) }}</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Check-out</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ formatDate(cekResult.tgl_check_out) }}</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Durasi</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ getNights(cekResult) }} malam</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Jumlah Kamar</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ cekResult.jumlah_kamar }} kamar</span>
          </div>
          <div class="flex justify-between text-sm py-2" style="border-bottom:1px solid #e8ddd0">
            <span style="color:#a07850">Metode Pembayaran</span>
            <span class="font-semibold" style="color:#3b1a0e">{{ getMetodePembayaran(cekResult) }}</span>
          </div>
          <div class="flex justify-between text-base py-3" style="border-top:2px solid #e8ddd0;margin-top:8px">
            <span class="font-bold" style="color:#3b1a0e">Total Pembayaran</span>
            <span class="font-bold text-xl" style="color:#7f1d1d;font-family:'Playfair Display',serif">{{ formatRupiah(cekResult.total_harga) }}</span>
          </div>
        </div>

        <!-- Tombol Cetak Bukti - Tampilkan untuk semua status kecuali Dibatalkan dan Baru -->
        <div class="px-6 py-4 flex gap-3" style="background:#fff;border-top:1px solid #f0e8dc">
          <button @click="printBukti"
            class="flex-1 py-3 rounded-xl text-sm font-semibold text-white transition-all hover:-translate-y-0.5 flex items-center justify-center gap-2"
            style="background:linear-gradient(135deg,#15803d,#16a34a)">
            🖨️ Cetak Bukti (QR Code)
          </button>
          <button @click="resetForm"
            class="flex-1 py-3 rounded-xl text-sm font-semibold"
            style="border:1px solid #e8ddd0;color:#7a5c44">
            🔍 Cek Pesanan Lain
          </button>
        </div>
      </div>
    </transition>
  </div>

  <!-- Modal Profil -->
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
                @mouseover="$event.currentTarget.style.background='#fee2e2'"
                @mouseout="$event.currentTarget.style.background='#faf6f1'">
                📷 Pilih Foto
                <input type="file" accept="image/*" class="hidden" @change="handleProfilFotoChange" />
              </label>
            </div>
          </div>
          <div>
            <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Nama Lengkap</label>
            <input v-model="profilForm.nama_user" type="text" class="w-full px-4 py-2.5 rounded-xl text-sm outline-none"
              style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
              @focus="$event.target.style.borderColor='#b91c1c'"
              @blur="$event.target.style.borderColor='#e8ddd0'" />
          </div>
          <div>
            <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Email</label>
            <input v-model="profilForm.email" type="email" class="w-full px-4 py-2.5 rounded-xl text-sm outline-none"
              style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
              @focus="$event.target.style.borderColor='#b91c1c'"
              @blur="$event.target.style.borderColor='#e8ddd0'" />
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

const mobileMenu   = ref(false)
const isLoggedIn   = ref(false)
const showDropdown = ref(false)
const dropdownRef  = ref(null)

const navLinks = [
  { label: 'Home',    path: '/tamu/tamu' },
  { label: 'Rooms',   path: '/tamu/rooms' },
  { label: 'Contact', path: '/tamu/contact' },
]

// Data tipe kamar dari API
const daftarTipeKamar = ref([])
const tipeKamarMap = ref(new Map())

const cekLoading   = ref(false)
const cekError     = ref('')
const cekResult    = ref(null)
const cekForm      = ref({ nomorPemesanan: '', email: '' })

const qrCodeUrl = computed(() => {
  if (!cekResult.value) return ''
  const data = `GRANDHOTEL|${cekResult.value.nomor_pemesanan}|${cekResult.value.tgl_check_in}|${cekResult.value.tgl_check_out}`
  return `https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=${encodeURIComponent(data)}`
})

// Computed property untuk menampilkan tipe kamar
const displayTipeKamar = computed(() => {
  if (!cekResult.value) return '-'
  
  if (cekResult.value.nama_tipe_kamar && cekResult.value.nama_tipe_kamar !== '-') {
    return cekResult.value.nama_tipe_kamar
  }
  
  if (cekResult.value.id_tipe_kamar && tipeKamarMap.value.has(cekResult.value.id_tipe_kamar)) {
    return tipeKamarMap.value.get(cekResult.value.id_tipe_kamar)
  }
  
  return '-'
})

const showProfilModal = ref(false)
const profilLoading   = ref(false)
const profilAlert     = ref({ show: false, type: 'success', msg: '' })
const profilForm      = ref({ nama_user: '', email: '', foto_preview: null, foto_file: null })

const currentUser = ref({ name: '', initial: '?', role: 'tamu', foto: null, id: null, email: '' })

async function fetchTipeKamar() {
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const response = await fetch(`${BASE_URL}/api/tipe-kamar`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {})
      }
    })
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`)
    }
    
    const result = await response.json()
    console.log('Response API Tipe Kamar:', result)
    
    let tipeKamarArray = []
    if (result.data && Array.isArray(result.data)) {
      tipeKamarArray = result.data
    } else if (Array.isArray(result)) {
      tipeKamarArray = result
    } else {
      tipeKamarArray = []
    }
    
    tipeKamarMap.value.clear()
    daftarTipeKamar.value = tipeKamarArray
    
    tipeKamarArray.forEach(tipe => {
      const id = tipe.id_tipe_kamar
      const nama = tipe.nama_tipe_kamar
      if (id && nama) {
        tipeKamarMap.value.set(id, nama)
        console.log(`Mapping: ID ${id} -> ${nama}`)
      }
    })
    
    console.log('Tipe Kamar Map size:', tipeKamarMap.value.size)
  } catch (error) {
    console.error('Error fetching tipe kamar:', error)
  }
}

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

function getMetodePembayaran(item) {
  if (!item) return '-'
  const total = item.total_harga || 0
  const metode = item.metode_pembayaran ?? ''
  // Prioritas 1: total > 500rb selalu transfer
  if (total > 500000) return 'Transfer Bank'
  // Prioritas 2: cek semua kemungkinan nilai transfer dari backend
  const isTransfer = ['qris', 'transfer', 'Transfer Bank', 'transfer_bank'].includes(metode)
  return isTransfer ? 'Transfer Bank' : 'Tunai'
}

function getStatusBadge(status) {
  const s = status ?? 'baru'
  if (s === 'Dikonfirmasi')      return 'background:#166534;color:#fff'
  if (s === 'Dibayar')           return 'background:#15803d;color:#fff'
  if (s === 'Check-in' || s === 'check_in') return 'background:#1d4ed8;color:#fff'
  if (s === 'Check-out' || s === 'check_out') return 'background:#374151;color:#fff'
  if (s === 'Dibatalkan')        return 'background:#b91c1c;color:#fff'
  if (s === 'Menunggu Konfirmasi') return 'background:#854d0e;color:#fff'
  if (s === 'baru' || s === 'Baru') return 'background:#d97706;color:#fff'
  return 'background:#854d0e;color:#fff'
}

function getStatusLabel(status) {
  const s = status ?? 'baru'
  if (s === 'Dikonfirmasi')      return 'DIKONFIRMASI'
  if (s === 'Dibayar')           return 'LUNAS'
  if (s === 'Check-in' || s === 'check_in') return 'CHECK-IN'
  if (s === 'Check-out' || s === 'check_out') return 'SELESAI'
  if (s === 'Dibatalkan')        return 'BATAL'
  if (s === 'Menunggu Konfirmasi') return 'MENUNGGU KONFIRMASI'
  if (s === 'baru' || s === 'Baru') return 'BARU'
  return 'BARU'
}

function resetForm() {
  cekResult.value = null
  cekError.value = ''
  cekForm.value = { nomorPemesanan: '', email: '' }
}

async function submitCekPesanan() {
  cekError.value = ''
  cekResult.value = null
  
  if (!cekForm.value.nomorPemesanan.trim()) {
    cekError.value = 'Masukkan nomor pemesanan'
    return
  }
  if (!cekForm.value.email.trim()) {
    cekError.value = 'Masukkan email pemesan'
    return
  }
  
  cekLoading.value = true
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/pemesanan/cek`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        ...(token ? { Authorization: `Bearer ${token}` } : {})
      },
      body: JSON.stringify({
        nomor_pemesanan: cekForm.value.nomorPemesanan.trim(),
        email_pemesan: cekForm.value.email.trim()
      })
    })
    
    const data = await res.json()
    console.log('Response Cek Pesanan:', data)
    
    if (!res.ok) throw new Error(data.message ?? 'Pesanan tidak ditemukan')
    
    cekResult.value = data.data
    
    // PERUBAHAN: HAPUS AUTO CONFIRM - Status tidak berubah otomatis
    // Biarkan status aslinya (Menunggu Konfirmasi tetap Menunggu Konfirmasi)
    
    // Jika response tidak memiliki nama_tipe_kamar, coba cari dari map
    if (cekResult.value && !cekResult.value.nama_tipe_kamar && cekResult.value.id_tipe_kamar) {
      if (tipeKamarMap.value.has(cekResult.value.id_tipe_kamar)) {
        cekResult.value.nama_tipe_kamar = tipeKamarMap.value.get(cekResult.value.id_tipe_kamar)
      }
    }
    
    console.log('Display Tipe Kamar:', displayTipeKamar.value)
  } catch (err) {
    cekError.value = err.message
  } finally {
    cekLoading.value = false
  }
}

function printBukti() {
  const r = cekResult.value
  if (!r) return
  
  const malam = getNights(r)
  const statusColor = r.status_pemesanan === 'Dikonfirmasi' ? '#166534' :
                      r.status_pemesanan === 'Dibayar' || r.status_pemesanan === 'Check-in' ? '#15803d' : 
                      r.status_pemesanan === 'Menunggu Konfirmasi' ? '#854d0e' : '#d97706'
  const statusBg = r.status_pemesanan === 'Dikonfirmasi' ? '#dcfce7' :
                   r.status_pemesanan === 'Dibayar' || r.status_pemesanan === 'Check-in' ? '#f0fdf4' :
                   r.status_pemesanan === 'Menunggu Konfirmasi' ? '#fef9c3' : '#fef9c3'
  
  const w = window.open('', '_blank', 'width=680,height=800')
  if (!w) { alert('Izinkan pop-up untuk mencetak.'); return }
  
  w.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8">
  <title>Bukti Pesanan #${r.nomor_pemesanan}</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'DM Sans',sans-serif;background:#f5f0ea;padding:24px;display:flex;justify-content:center}
    .card{background:#fff;border-radius:16px;overflow:hidden;max-width:480px;width:100%;box-shadow:0 4px 24px rgba(0,0,0,0.12)}
    .header{background:linear-gradient(135deg,#3b1a0e,#7f1d1d);padding:20px 28px;display:flex;align-items:center;justify-content:space-between}
    .hotel-name{font-size:20px;font-weight:700;color:#fff;font-family:'Playfair Display',serif}
    .hotel-sub{font-size:11px;color:#c9a84c;margin-top:2px}
    .badge{font-size:11px;font-weight:700;padding:5px 12px;border-radius:20px;background:${statusBg};color:${statusColor}}
    .code-section{background:#faf6f1;padding:16px 28px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e8ddd0}
    .code-label{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.15em;color:#a07850}
    .code-value{font-size:22px;font-weight:700;color:#3b1a0e;margin-top:4px;font-family:'Playfair Display',serif}
    .qr-box{text-align:center}
    .qr-hint{font-size:9px;color:#a07850;margin-top:4px}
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
    <div class="header"><div><div class="hotel-name">Grand Hotel</div><div class="hotel-sub">& Resort — Bukti Pemesanan</div></div><div class="badge">${getStatusLabel(r.status_pemesanan)}</div></div>
    <div class="code-section">
      <div><div class="code-label">No. Pemesanan</div><div class="code-value">#${r.nomor_pemesanan}</div><div style="font-size:11px;color:#a07850;margin-top:4px">${formatDate(r.tgl_check_in)} → ${formatDate(r.tgl_check_out)}</div></div>
      <div class="qr-box"><img src="${qrCodeUrl.value}" alt="QR" style="width:90px;height:90px"><div class="qr-hint">Scan saat check-in</div></div>
    </div>
    <div class="body">
      <div class="section-title">Informasi Pemesanan</div>
      <table class="table">
        <tr><td>👤 Nama Pemesan</td><td>${r.nama_pemesan}</td></tr>
        <tr><td>📧 Email</td><td>${cekForm.value.email}</td></tr>
        <tr><td>🛏 Tipe Kamar</td><td>${displayTipeKamar.value}</td></tr>
        ${r.nomor_kamar ? `<tr><td>🔑 Nomor Kamar</td><td>${r.nomor_kamar}</td></tr>` : ''}
        <tr><td>📅 Check-in</td><td>${formatDate(r.tgl_check_in)}</td></tr>
        <tr><td>📅 Check-out</td><td>${formatDate(r.tgl_check_out)}</td></tr>
        <tr><td>🚪 Jumlah Kamar</td><td>${r.jumlah_kamar} kamar</td></tr>
        <tr><td>🌙 Jumlah Malam</td><td>${malam} malam</td></tr>
        <tr class="total-row"><td>💰 Total Pembayaran</td><td>${formatRupiah(r.total_harga)}</td></tr>
      </table>
    </div>
    <div class="footer"><span>⚠️ Check-out maks. 12:00 WIB · Denda Rp 50.000/jam</span><span>Dicetak: ${new Date().toLocaleString('id-ID')}</span></div>
  </div>
  <script>window.onload=()=>window.print()<\/script></body></html>`)
  w.document.close()
}

function goToLogin() { window.location.href = '/' }
function handleLogout() {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('token')
  localStorage.removeItem('current_user')
  isLoggedIn.value = false
  window.location.href = '/'
}

async function fetchCurrentUser() {
  const token = localStorage.getItem('auth_token')
  isLoggedIn.value = !!token
  
  const stored = localStorage.getItem('current_user')
  if (stored) {
    try {
      const u = JSON.parse(stored)
      currentUser.value = {
        name: u.nama_user ?? u.name ?? 'Tamu',
        initial: (u.nama_user ?? u.name ?? 'T')[0].toUpperCase(),
        role: u.role ?? 'tamu',
        foto: u.foto ?? null,
        id: u.id_user ?? u.id ?? null,
        email: u.email ?? ''
      }
      profilForm.value = { 
        nama_user: currentUser.value.name, 
        email: currentUser.value.email, 
        foto_preview: currentUser.value.foto, 
        foto_file: null 
      }
    } catch (err) { 
      console.error('Error parsing current_user:', err)
    }
  }
}

function handleProfilFotoChange(e) {
  const file = e.target.files[0]
  if (!file) return
  profilForm.value.foto_file = file
  const reader = new FileReader()
  reader.onload = ev => { profilForm.value.foto_preview = ev.target.result }
  reader.readAsDataURL(file)
}

async function saveProfil() {
  if (!currentUser.value.id) {
    profilAlert.value = { show: true, type: 'error', msg: 'User ID tidak ditemukan.' }
    return
  }
  
  profilLoading.value = true
  profilAlert.value.show = false
  
  const token = localStorage.getItem('auth_token') ?? ''
  const fd = new FormData()
  fd.append('nama_user', profilForm.value.nama_user)
  fd.append('email', profilForm.value.email)
  if (profilForm.value.foto_file) fd.append('foto_file', profilForm.value.foto_file)
  fd.append('_method', 'PUT')
  
  try {
    const response = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST',
      headers: { 
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: fd
    })
    
    if (!response.ok) throw new Error('Gagal menyimpan profil')
    
    const result = await response.json()
    
    currentUser.value.name = profilForm.value.nama_user
    currentUser.value.initial = profilForm.value.nama_user[0].toUpperCase()
    currentUser.value.email = profilForm.value.email
    if (result.data && result.data.foto) {
      currentUser.value.foto = result.data.foto
    }
    
    const updatedUser = {
      ...JSON.parse(localStorage.getItem('current_user') || '{}'),
      nama_user: profilForm.value.nama_user,
      email: profilForm.value.email,
      foto: result.data?.foto || currentUser.value.foto
    }
    localStorage.setItem('current_user', JSON.stringify(updatedUser))
    
    profilAlert.value = { show: true, type: 'success', msg: 'Profil berhasil diperbarui!' }
    setTimeout(() => { profilAlert.value.show = false }, 3000)
  } catch (error) {
    console.error('Error saving profile:', error)
    profilAlert.value = { show: true, type: 'error', msg: 'Gagal menyimpan profil.' }
  } finally { 
    profilLoading.value = false 
  }
}

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    showDropdown.value = false
  }
}

onMounted(async () => {
  await fetchCurrentUser()
  await fetchTipeKamar()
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
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
.animate-spin { animation: spin 1s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>