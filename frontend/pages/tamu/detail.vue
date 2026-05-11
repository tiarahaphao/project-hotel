<template>
  <!-- Navbar -->
  <nav class="navbar">
    <div class="navbar-inner">
      <div class="navbar-brand">
        <div class="brand-logo">GH</div>
        <div>
          <span class="brand-name">Grand Hotel</span>
          <p class="brand-sub">& Resort</p>
        </div>
      </div>
      <div class="navbar-links">
        <a v-for="nav in navLinks" :key="nav.label" :href="nav.path" class="nav-link">{{ nav.label }}</a>
        <button v-if="!isLoggedIn" @click="goToLogin" class="btn-login">Log in</button>
        <div v-else class="dropdown-wrap" ref="dropdownRef">
          <button @click="showDropdown = !showDropdown" class="btn-user">
            <div class="user-avatar">
              <img v-if="currentUser.foto" :src="currentUser.foto" class="avatar-img" />
              <span v-else>{{ currentUser.initial }}</span>
            </div>
            <svg class="chevron" :class="{ rotated: showDropdown }" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
          <transition name="dropdown-fade">
            <div v-if="showDropdown" class="dropdown-menu">
              <div class="dropdown-header">
                <div class="user-avatar lg">
                  <img v-if="currentUser.foto" :src="currentUser.foto" class="avatar-img" />
                  <span v-else>{{ currentUser.initial }}</span>
                </div>
                <div class="min-w-0">
                  <p class="dropdown-name">{{ currentUser.name }}</p>
                  <p class="dropdown-email">{{ currentUser.email }}</p>
                </div>
              </div>
              <div class="dropdown-body">
                <button @click="showDropdown = false; showProfilModal = true" class="dropdown-item">
                  <span>👤</span> Profil Saya
                </button>
                <div class="dropdown-divider"></div>
                <button @click="handleLogout" class="dropdown-item danger">
                  <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                  </svg>
                  Logout
                </button>
              </div>
            </div>
          </transition>
        </div>
      </div>
      <button class="btn-hamburger" @click="mobileMenu = !mobileMenu">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
    <div v-if="mobileMenu" class="mobile-menu">
      <a v-for="nav in navLinks" :key="nav.label" :href="nav.path" class="nav-link">{{ nav.label }}</a>
      <button v-if="!isLoggedIn" @click="goToLogin" class="btn-login">Log in</button>
      <button v-else @click="handleLogout" class="btn-outline">Logout</button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-inner">
      <div class="breadcrumb">
        <a href="/tamu/pesanan" class="breadcrumb-link">
          <svg class="icon-sm" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
          </svg>
          Pesanan Saya
        </a>
        <span class="breadcrumb-sep">›</span>
        <span class="breadcrumb-current">Detail Pesanan</span>
      </div>
      <div class="hero-content">
        <div>
          <p class="hero-label">Grand Hotel & Resort</p>
          <h1 class="hero-title">Detail Pemesanan</h1>
          <p v-if="pesanan" class="hero-sub">
            <span class="font-semibold">{{ pesanan.nomor_pemesanan }}</span>
            <span class="hero-sep">·</span>
            <span>{{ formatDate(pesanan.created_at ?? pesanan.tgl_check_in) }}</span>
          </p>
        </div>
        <div v-if="pesanan">
          <span class="status-badge" :class="getStatusClass(pesanan.status_pemesanan ?? pesanan.status)">
            <span class="status-dot" :class="[getDotClass(pesanan.status_pemesanan ?? pesanan.status), isStatusPending(pesanan.status_pemesanan ?? pesanan.status) ? 'animate-pulse' : '']"></span>
            {{ pesanan.status_pemesanan ?? pesanan.status ?? 'Menunggu Pembayaran' }}
          </span>
        </div>
      </div>
    </div>
  </section>

  <!-- Loading -->
  <div v-if="loading" class="state-center">
    <div class="spinner"></div>
    <p class="state-text">Memuat detail pesanan...</p>
  </div>

  <!-- Error -->
  <div v-else-if="error" class="state-center">
    <div class="state-emoji">😕</div>
    <p class="state-title">Pesanan tidak ditemukan</p>
    <p class="state-text">{{ error }}</p>
    <a href="/tamu/pesanan" class="btn-primary mt-6">← Kembali ke Pesanan</a>
  </div>

  <!-- Main Content -->
  <div v-else-if="pesanan" class="page-bg">
    <div class="page-inner">

      <!-- Step Tracker -->
      <div class="card mb-6">
        <p class="section-label red mb-4">Progres Pemesanan</p>
        <div class="step-track">
          <template v-for="(step, i) in statusSteps" :key="step.key">
            <div class="step-item">
              <div class="step-circle" :class="isStepDone(step, i) ? 'step-done' : 'step-idle'">
                <span v-if="isStepDone(step, i)">✓</span>
                <span v-else class="step-num">{{ i + 1 }}</span>
              </div>
              <p class="step-label">{{ step.label }}</p>
            </div>
            <div v-if="i < statusSteps.length - 1" class="step-line" :class="currentStepIndex > i ? 'step-line-done' : 'step-line-idle'"></div>
          </template>
        </div>
      </div>

      <div class="main-grid">

        <!-- ── Kolom Kiri ── -->
        <div class="col-left">

          <!-- Nomor & Tanggal -->
          <div class="card">
            <div class="card-head-dark">
              <div class="card-icon gold">🧾</div>
              <div>
                <p class="card-head-label">Nomor Pemesanan</p>
                <p class="card-head-title">{{ pesanan.nomor_pemesanan }}</p>
              </div>
            </div>
            <div class="info-grid">
              <div>
                <p class="field-label">Tanggal Pemesanan</p>
                <p class="field-value">{{ formatDateFull(pesanan.created_at ?? pesanan.tgl_pemesanan ?? pesanan.tgl_check_in) }}</p>
              </div>
              <div>
                <p class="field-label">Metode Pembayaran</p>
                <div class="flex-row gap-1">
                  <span>{{ metodePembayaranTampilan === 'Transfer Bank' ? '🏦' : '💵' }}</span>
                  <p class="field-value">{{ metodePembayaranTampilan }}</p>
                </div>
              </div>
              <div>
                <p class="field-label">Status Pembayaran</p>
                <span class="status-badge sm" :class="getStatusClass(pesanan.status_pemesanan ?? pesanan.status)">
                  <span class="status-dot" :class="getDotClass(pesanan.status_pemesanan ?? pesanan.status)"></span>
                  {{ pesanan.status_pemesanan ?? pesanan.status ?? 'Menunggu Pembayaran' }}
                </span>
              </div>
              <div v-if="pesanan.created_at">
                <p class="field-label">Dibuat Pada</p>
                <p class="field-value">{{ formatTime(pesanan.created_at) }}</p>
              </div>
            </div>
          </div>

          <!-- Data Tamu -->
          <div class="card">
            <div class="card-head-light">
              <span>👤</span>
              <p class="section-label red">Data Tamu</p>
            </div>
            <div class="row-list">
              <div class="row-item">
                <span class="row-label">Nama Pemesan</span>
                <span class="row-value">{{ pesanan.nama_pemesan ?? '-' }}</span>
              </div>
              <div class="row-item shaded">
                <span class="row-label">Email</span>
                <span class="row-value truncate-val">{{ pesanan.email_pemesan ?? '-' }}</span>
              </div>
              <div v-if="pesanan.no_telepon" class="row-item">
                <span class="row-label">No. Telepon</span>
                <span class="row-value">{{ pesanan.no_telepon }}</span>
              </div>
              <div v-if="pesanan.catatan" class="row-item col" :class="pesanan.no_telepon ? 'shaded' : ''">
                <p class="row-label">Catatan Khusus</p>
                <p class="note-box">{{ pesanan.catatan }}</p>
              </div>
            </div>
          </div>

          <!-- Detail Kamar -->
          <div class="card">
            <div class="card-head-light">
              <span>🛏</span>
              <p class="section-label red">Detail Kamar</p>
            </div>
            <div class="row-list">
              <div class="row-item">
                <span class="row-label">Tipe Kamar</span>
                <span class="tipe-badge" :class="getTipeClass(namaTipeKamar)">
                  {{ namaTipeKamar }}
                </span>
              </div>
              <div v-if="pesanan.nomor_kamar" class="row-item shaded">
                <span class="row-label">Nomor Kamar</span>
                <span class="row-value bold">{{ pesanan.nomor_kamar }}</span>
              </div>
              <div class="row-item" :class="pesanan.nomor_kamar ? '' : 'shaded'">
                <span class="row-label">Check-in</span>
                <div class="text-right">
                  <p class="row-value">{{ formatDate(pesanan.tgl_check_in) }}</p>
                  <p class="row-hint">Mulai 14:00 WIB</p>
                </div>
              </div>
              <div class="row-item" :class="pesanan.nomor_kamar ? 'shaded' : ''">
                <span class="row-label">Check-out</span>
                <div class="text-right">
                  <p class="row-value">{{ formatDate(pesanan.tgl_check_out) }}</p>
                  <p class="row-hint">Maks. 12:00 WIB</p>
                </div>
              </div>
              <div class="row-item">
                <span class="row-label">Durasi Menginap</span>
                <div class="flex-row gap-2">
                  <span class="row-value">{{ getNights(pesanan) }} Malam</span>
                  <span class="badge-muted">· {{ pesanan.jumlah_kamar }} Kamar</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Upload Bukti Transfer - HANYA UNTUK TRANSFER BANK YANG BELUM UPLOAD -->
          <div v-if="perluUploadBukti" class="card">
            <div class="card-head-yellow">
              <span>📤</span>
              <div>
                <p class="section-label amber">Upload Bukti Transfer</p>
                <p class="section-sublabel">Upload bukti transfer untuk mendapatkan QR Check-in</p>
              </div>
            </div>

            <div class="rekening-wrap">
              <p class="section-label amber mb-3">Transfer ke Rekening</p>
              <div class="rekening-box">
                <div class="rekening-row">
                  <span class="row-label">Bank</span>
                  <span class="row-value">BCA</span>
                </div>
                <div class="rekening-row">
                  <span class="row-label">No. Rekening</span>
                  <div class="flex-row gap-2">
                    <span class="row-value">1234-5678-9012</span>
                    <button @click="copyRekening" class="btn-copy">{{ copied ? '✓ Disalin' : 'Salin' }}</button>
                  </div>
                </div>
                <div class="rekening-row">
                  <span class="row-label">Atas Nama</span>
                  <span class="row-value">Grand Hotel & Resort</span>
                </div>
                <div class="rekening-total">
                  <span class="row-value">Total Transfer</span>
                  <span class="total-amount">{{ formatRupiah(pesanan.total_harga) }}</span>
                </div>
              </div>
            </div>

            <div class="upload-wrap">
              <label class="upload-drop" :class="{ active: uploadFile }">
                <input type="file" accept="image/*,.pdf" class="hidden-input" @change="handleUploadChange" />
                <div v-if="!uploadFile" class="upload-empty">
                  <div class="upload-icon-wrap">📎</div>
                  <p class="upload-title">Klik untuk upload bukti transfer</p>
                  <p class="upload-hint">JPG, PNG, atau PDF · Maks. 2MB</p>
                </div>
                <div v-else class="upload-preview">
                  <div class="upload-file-icon">📄</div>
                  <div class="upload-file-info">
                    <p class="upload-filename">{{ uploadFileName }}</p>
                    <p class="upload-hint">Klik untuk ganti file</p>
                  </div>
                  <button type="button" @click.prevent="uploadFile = null; uploadFileName = ''" class="btn-remove">×</button>
                </div>
              </label>
              <button v-if="uploadFile" @click="submitBuktiTransfer" :disabled="uploading" class="btn-upload">
                <svg v-if="uploading" class="icon-sm animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                {{ uploading ? 'Mengupload...' : '📤 Upload Bukti Transfer' }}
              </button>
              <div v-if="uploadAlert.show" class="alert" :class="uploadAlert.type === 'success' ? 'alert-success' : 'alert-error'">
                {{ uploadAlert.type === 'success' ? '✅' : '⚠️' }} {{ uploadAlert.msg }}
              </div>
            </div>
          </div>

          <!-- Info Bukti Sudah Diupload (untuk transfer bank yang sudah upload) -->
          <div v-if="pesanan.bukti_transfer && metodePembayaranTampilan === 'Transfer Bank'" class="card">
            <div class="card-head-green">
              <span>✅</span>
              <div>
                <p class="section-label green">Bukti Transfer Terupload</p>
                <p class="section-sublabel">QR Check-in sudah aktif di sebelah kanan</p>
              </div>
            </div>
            <div class="upload-done-bar" style="border-bottom: none;">
              <div class="flex-row gap-2">
                <span class="text-lg">✅</span>
                <div>
                  <p class="upload-done-title">Bukti transfer sudah diupload</p>
                  <p class="upload-done-sub">QR Check-in sudah tersedia di sebelah kanan</p>
                </div>
              </div>
              <a :href="getBuktiTransferUrl(pesanan.bukti_transfer)" target="_blank" class="btn-lihat">Lihat Bukti</a>
            </div>
          </div>

        </div>

        <!-- ── Kolom Kanan ── -->
        <div class="col-right">

          <!-- Ringkasan Biaya -->
          <div class="card">
            <div class="card-head-light">
              <span>💰</span>
              <p class="section-label red">Ringkasan Biaya</p>
            </div>
            <div class="biaya-body">
              <div class="biaya-row">
                <span class="row-label">{{ namaTipeKamar }}</span>
                <span class="row-label">{{ formatRupiah(getHargaPerMalam(pesanan)) }}/malam</span>
              </div>
              <div class="biaya-row">
                <span class="row-label">{{ getNights(pesanan) }} malam × {{ pesanan.jumlah_kamar }} kamar</span>
                <span class="row-label">{{ formatRupiah(pesanan.total_harga) }}</span>
              </div>
              <div class="biaya-footer">
                <div class="biaya-total-row">
                  <span class="row-value">Total</span>
                  <span class="grand-total">{{ formatRupiah(pesanan.total_harga) }}</span>
                </div>
                <p class="biaya-note">Sudah termasuk pajak & layanan</p>
              </div>
            </div>
          </div>

          <!-- QR Aktif - PERUBAHAN: QR hanya muncul jika sudah upload bukti (untuk transfer) -->
          <div v-if="qrTersedia" class="card">
            <div class="card-head-green">
              <span>🎟️</span>
              <p class="section-label green">QR Check-in</p>
            </div>
            <div class="qr-body">
              <div class="qr-frame">
                <img :src="qrUrl" alt="QR Code Check-in" class="qr-img" />
              </div>
              <div class="text-center">
                <p class="qr-number">{{ pesanan.nomor_pemesanan }}</p>
                <p class="row-hint">Tunjukkan QR ini saat check-in</p>
              </div>
              <div class="qr-info success">
                <p class="qr-info-title">✅ {{ qrStatusText }}</p>
                <p class="qr-info-sub">Check-in mulai {{ formatDate(pesanan.tgl_check_in) }} pukul 14:00</p>
              </div>
            </div>
          </div>

          <!-- QR Terkunci (untuk transfer bank yang belum upload) -->
          <div v-else-if="metodePembayaranTampilan === 'Transfer Bank' && !pesanan.bukti_transfer" class="card">
            <div class="card-head-light">
              <span>🔒</span>
              <p class="section-label muted">QR Check-in</p>
            </div>
            <div class="qr-body">
              <div class="qr-locked-wrap">
                <img :src="qrUrl" alt="QR Terkunci" class="qr-img blurred" />
                <div class="qr-lock-overlay">
                  <div class="lock-icon">🔒</div>
                </div>
              </div>
              <div class="text-center">
                <p class="row-value">Upload Bukti Transfer</p>
                <p class="row-hint mt-1">Upload bukti transfer di sebelah kiri untuk mendapatkan QR check-in</p>
              </div>
              <div class="qr-info pending">
                <p class="qr-info-title">⏳ Menunggu Upload Bukti Transfer</p>
                <p class="qr-info-sub">QR akan aktif setelah Anda upload bukti transfer</p>
              </div>
            </div>
          </div>

          <!-- QR untuk Tunai (langsung aktif) -->
          <div v-else-if="metodePembayaranTampilan === 'Tunai'" class="card">
            <div class="card-head-green">
              <span>🎟️</span>
              <p class="section-label green">QR Check-in</p>
            </div>
            <div class="qr-body">
              <div class="qr-frame">
                <img :src="qrUrl" alt="QR Code Check-in" class="qr-img" />
              </div>
              <div class="text-center">
                <p class="qr-number">{{ pesanan.nomor_pemesanan }}</p>
                <p class="row-hint">Tunjukkan QR ini saat check-in</p>
              </div>
              <div class="qr-info success">
                <p class="qr-info-title">✅ Pembayaran Tunai saat Check-in</p>
                <p class="qr-info-sub">Check-in mulai {{ formatDate(pesanan.tgl_check_in) }} pukul 14:00</p>
              </div>
            </div>
          </div>

          <!-- Info Penting -->
          <div class="card info-card">
            <p class="section-label red mb-3">ℹ️ Info Penting</p>
            <div class="info-item"><span class="info-icon">🕑</span><p class="row-label">Check-in mulai pukul <strong class="txt-dark">14:00 WIB</strong></p></div>
            <div class="info-item"><span class="info-icon">🚪</span><p class="row-label">Check-out maks. pukul <strong class="txt-dark">12:00 WIB</strong></p></div>
            <div class="info-item"><span class="info-icon">⚠️</span><p class="row-label">Denda keterlambatan <strong class="txt-dark">Rp 50.000/jam</strong></p></div>
            <div class="info-item"><span class="info-icon">📞</span><p class="row-label">Bantuan: <strong class="txt-dark">+62 21-1234-5678</strong></p></div>
          </div>

          <!-- Aksi -->
          <div class="action-group">
            <button @click="printBukti" class="btn-print">🖨️ Cetak Bukti Pemesanan</button>
            <a href="/tamu/pesanan" class="btn-back">← Kembali ke Pesanan</a>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Modal Profil -->
  <transition name="modal-fade">
    <div v-if="showProfilModal" class="modal-overlay" @click.self="showProfilModal = false">
      <div class="modal-box">
        <div class="modal-head">
          <div class="modal-head-glow"></div>
          <div class="flex-row gap-4 relative z-10">
            <div class="modal-avatar">
              <img v-if="profilForm.foto_preview" :src="profilForm.foto_preview" class="avatar-img" />
              <span v-else>{{ currentUser.initial }}</span>
            </div>
            <div>
              <p class="modal-name">{{ currentUser.name }}</p>
              <span class="modal-role">Tamu</span>
            </div>
          </div>
          <button @click="showProfilModal = false" class="modal-close">×</button>
        </div>
        <div class="modal-body">
          <div>
            <label class="form-label">Foto Profil</label>
            <div class="flex-row gap-4">
              <div class="form-avatar">
                <img v-if="profilForm.foto_preview" :src="profilForm.foto_preview" class="avatar-img" />
                <span v-else>{{ currentUser.initial }}</span>
              </div>
              <label class="btn-foto">
                📷 Pilih Foto
                <input type="file" accept="image/*" class="hidden-input" @change="handleProfilFotoChange" />
              </label>
            </div>
          </div>
          <div>
            <label class="form-label">Nama Lengkap</label>
            <input v-model="profilForm.nama_user" type="text" class="form-input"
                   onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
          </div>
          <div>
            <label class="form-label">Email</label>
            <input v-model="profilForm.email" type="email" class="form-input"
                   onfocus="this.style.borderColor='#b91c1c'" onblur="this.style.borderColor='#e8ddd0'" />
          </div>
          <div v-if="profilAlert.show" class="alert" :class="profilAlert.type === 'success' ? 'alert-success' : 'alert-error'">
            {{ profilAlert.type === 'success' ? '✅' : '⚠️' }} {{ profilAlert.msg }}
          </div>
        </div>
        <div class="modal-footer">
          <button @click="showProfilModal = false" class="btn-outline">Tutup</button>
          <button @click="saveProfil" :disabled="profilLoading" class="btn-primary">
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

const pesanan      = ref(null)
const loading      = ref(true)
const error        = ref('')
const tipeKamarMap = ref({})
const tipeKamarList = ref([])

const uploadFile     = ref(null)
const uploadFileName = ref('')
const uploading      = ref(false)
const uploadAlert    = ref({ show: false, type: 'success', msg: '' })
const copied         = ref(false)

const showProfilModal = ref(false)
const profilLoading   = ref(false)
const profilAlert     = ref({ show: false, type: 'success', msg: '' })
const profilForm      = ref({ nama_user: '', email: '', foto_preview: null, foto_file: null })
const currentUser     = ref({ name: '', initial: '?', role: 'tamu', foto: null, id: null, email: '' })

// Status Steps
const statusSteps = [
  { key: 'baru',                label: 'Dibuat'     },
  { key: 'Menunggu Pembayaran', label: 'Bayar'      },
  { key: 'Menunggu Konfirmasi', label: 'Konfirmasi' },
  { key: 'Dibayar',             label: 'Dibayar'    },
  { key: 'Check-in',            label: 'Check-in'   },
  { key: 'Check-out',           label: 'Selesai'    },
]

const currentStepIndex = computed(() => {
  const s = pesanan.value?.status_pemesanan ?? pesanan.value?.status ?? 'baru'
  if (s === 'Dibatalkan') return -1
  const idx = statusSteps.findIndex(x =>
    x.key === s || (x.key === 'Check-in' && s === 'check_in') || (x.key === 'Check-out' && s === 'check_out')
  )
  return idx >= 0 ? idx : 0
})

function isStepDone(step, i) { return i <= currentStepIndex.value }

// Nama Tipe Kamar
const namaTipeKamar = computed(() => {
  if (!pesanan.value) return '-'
  
  if (pesanan.value.nama_tipe_kamar) {
    return pesanan.value.nama_tipe_kamar
  }
  
  const idTipe = pesanan.value.id_tipe_kamar || pesanan.value.id_tipe || pesanan.value.tipe_kamar_id
  if (idTipe && tipeKamarMap.value[idTipe]) {
    return tipeKamarMap.value[idTipe]
  }
  
  if (idTipe) {
    const idNumber = Number(idTipe)
    const idString = String(idTipe)
    if (tipeKamarMap.value[idNumber]) return tipeKamarMap.value[idNumber]
    if (tipeKamarMap.value[idString]) return tipeKamarMap.value[idString]
  }
  
  return '-'
})

// ========== METODE PEMBAYARAN TAMPILAN ==========
const metodePembayaranTampilan = computed(() => {
  if (!pesanan.value) return '-'
  
  const metodeDariBackend = pesanan.value.metode_pembayaran
  
  if (metodeDariBackend === 'qris') return 'Transfer Bank'
  if (metodeDariBackend === 'transfer') return 'Transfer Bank'
  if (metodeDariBackend === 'tunai') return 'Tunai'
  
  // Default ke Transfer Bank
  return 'Transfer Bank'
})

// ========== PERLU UPLOAD BUKTI ==========
// PERUBAHAN: Transfer bank WAJIB upload bukti (QR baru muncul setelah upload)
const perluUploadBukti = computed(() => {
  if (!pesanan.value) return false
  
  const status = pesanan.value.status_pemesanan ?? pesanan.value?.status ?? ''
  const metode = pesanan.value.metode_pembayaran
  const sudahUpload = pesanan.value.bukti_transfer
  
  // Sudah upload, jangan tampilkan form
  if (sudahUpload) return false
  
  // Jika status sudah lanjut, tidak perlu upload
  if (['Dibayar', 'Check-in', 'Check-out', 'check_in', 'check_out', 'Dikonfirmasi'].includes(status)) {
    return false
  }
  
  // Transfer bank: TAMPILKAN form upload (QR akan muncul setelah upload)
  if (metode === 'transfer' || metode === 'qris') {
    return true
  }
  
  // Tunai: tidak perlu upload
  return false
})

// ========== QR TERSEDIA ==========
// PERUBAHAN: QR untuk transfer bank hanya muncul jika sudah upload bukti
const qrTersedia = computed(() => {
  if (!pesanan.value) return false
  
  const metode = pesanan.value.metode_pembayaran
  const sudahUpload = pesanan.value.bukti_transfer
  
  // TUNAI: QR langsung muncul
  if (metode === 'tunai') return true
  
  // TRANSFER: QR muncul hanya jika sudah upload bukti
  if (metode === 'transfer' || metode === 'qris') {
    return !!sudahUpload
  }
  
  return false
})

// ========== QR STATUS TEXT ==========
const qrStatusText = computed(() => {
  if (!pesanan.value) return ''
  const metode = pesanan.value.metode_pembayaran
  
  if (metode === 'tunai') return 'Pembayaran Tunai saat Check-in'
  
  if (pesanan.value.bukti_transfer) {
    return 'Bukti Transfer Terupload - QR Aktif'
  }
  
  return 'Menunggu Upload Bukti Transfer'
})

const qrUrl = computed(() => {
  if (!pesanan.value) return ''
  const p = pesanan.value
  return `https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=${encodeURIComponent(`GRANDHOTEL|${p.nomor_pemesanan}|${p.tgl_check_in}|${p.tgl_check_out}`)}`
})

function formatDate(d)     { if (!d) return '-'; return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }
function formatDateFull(d) { if (!d) return '-'; return new Date(d).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) }
function formatTime(d)     { if (!d) return '-'; return new Date(d).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB' }
function formatRupiah(n)   { if (!n && n !== 0) return '-'; return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n) }
function getNights(item)   { if (!item?.tgl_check_in || !item?.tgl_check_out) return item?.jumlah_malam ?? '-'; return Math.max(0, Math.floor((new Date(item.tgl_check_out) - new Date(item.tgl_check_in)) / 86400000)) }
function getHargaPerMalam(item) { const n = getNights(item); const k = item.jumlah_kamar ?? 1; if (!n || !item.total_harga) return 0; return Math.round(item.total_harga / (n * k)) }

function getStatusClass(s) {
  const v = s ?? 'baru'
  if (v === 'Dibayar')                      return 'status-green'
  if (v === 'Check-in' || v === 'check_in') return 'status-blue'
  if (v === 'Check-out'|| v === 'check_out')return 'status-gray'
  if (v === 'Dibatalkan')                   return 'status-red'
  if (v === 'Menunggu Konfirmasi')          return 'status-yellow'
  if (v === 'Dikonfirmasi')                 return 'status-green'
  return 'status-yellow'
}

function getDotClass(s) {
  const v = s ?? 'baru'
  if (v === 'Dibayar')                      return 'dot-green'
  if (v === 'Check-in' || v === 'check_in') return 'dot-blue'
  if (v === 'Check-out'|| v === 'check_out')return 'dot-gray'
  if (v === 'Dibatalkan')                   return 'dot-red'
  if (v === 'Menunggu Konfirmasi')          return 'dot-amber'
  if (v === 'Dikonfirmasi')                 return 'dot-green'
  return 'dot-amber'
}

function isStatusPending(s) { return ['Menunggu Pembayaran','Menunggu Konfirmasi','baru','Baru'].includes(s ?? 'baru') }

function getTipeClass(t)    { 
  const v = (t ?? '').toLowerCase(); 
  if (v.includes('suite')) return 'tipe-suite'; 
  if (v.includes('deluxe')) return 'tipe-deluxe'; 
  if (v.includes('superior')) return 'tipe-deluxe';
  if (v.includes('president')) return 'tipe-suite';
  if (v.includes('family')) return 'tipe-deluxe';
  return 'tipe-standard' 
}

function getBuktiTransferUrl(path) {
  if (!path) return '#'
  if (path.startsWith('http')) return path
  if (path.startsWith('/storage')) return `${BASE_URL}${path}`
  return `${BASE_URL}/storage/${path}`
}

// Fetch Tipe Kamar
async function fetchTipeKamar() {
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/tipe-kamar`, { 
      headers: { 
        Accept: 'application/json', 
        ...(token ? { Authorization: `Bearer ${token}` } : {}) 
      } 
    })
    
    if (!res.ok) return
    
    const data = await res.json()
    
    let tipeKamarArray = []
    if (Array.isArray(data)) {
      tipeKamarArray = data
    } else if (data.data && Array.isArray(data.data)) {
      tipeKamarArray = data.data
    }
    
    tipeKamarMap.value = {}
    
    tipeKamarArray.forEach(t => {
      const id = t.id_tipe_kamar || t.id_tipe || t.id
      const nama = t.nama_tipe_kamar || t.nama_tipe || t.nama || '-'
      
      if (id) {
        tipeKamarMap.value[Number(id)] = nama
        tipeKamarMap.value[String(id)] = nama
      }
    })
    
    tipeKamarList.value = tipeKamarArray
    
  } catch (err) {
    console.error('Error fetching tipe kamar:', err)
  }
}

// Fetch Detail
async function fetchDetail() {
  loading.value = true
  error.value = ''
  try {
    const id = new URLSearchParams(window.location.search).get('id')
    if (!id) { 
      error.value = 'ID pesanan tidak ditemukan di URL.'
      loading.value = false
      return 
    }
    
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/pemesanan/${id}`, { 
      headers: { 
        Accept: 'application/json', 
        ...(token ? { Authorization: `Bearer ${token}` } : {}) 
      } 
    })
    
    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`)
    }
    
    const json = await res.json()
    const raw = json.data ?? json
    
    if (!raw.status_pemesanan && raw.status) {
      raw.status_pemesanan = raw.status
    }
    
    // Pastikan metode_pembayaran terbaca dengan benar
    if (raw.metode_pembayaran === 'qris') {
      raw.metode_pembayaran = 'transfer'
    }
    
    pesanan.value = raw
    
  } catch (err) {
    console.error('Error fetching detail:', err)
    error.value = 'Gagal memuat data pesanan. Silakan coba lagi.'
  } finally {
    loading.value = false
  }
}

function handleUploadChange(e) {
  const file = e.target.files[0]
  if (!file) return
  
  if (file.size > 2097152) { 
    uploadAlert.value = { show: true, type: 'error', msg: 'Ukuran file maks. 2MB' }
    setTimeout(() => { uploadAlert.value.show = false }, 3000)
    return 
  }
  
  uploadFile.value = file
  uploadFileName.value = file.name
  uploadAlert.value.show = false
}

// Submit Bukti Transfer
async function submitBuktiTransfer() {
  if (!uploadFile.value || !pesanan.value) return
  
  uploading.value = true
  uploadAlert.value.show = false
  
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const fd = new FormData()
    fd.append('bukti_transfer', uploadFile.value)
    
    const response = await fetch(`${BASE_URL}/api/pemesanan/${pesanan.value.id_pemesanan ?? pesanan.value.id}/upload-bukti`, { 
      method: 'POST',
      headers: { 
        'Accept': 'application/json',
        ...(token ? { 'Authorization': `Bearer ${token}` } : {})
      },
      body: fd 
    })
    
    const responseText = await response.text()
    let data
    try {
      data = JSON.parse(responseText)
    } catch (e) {
      throw new Error('Server returned invalid response')
    }
    
    if (!response.ok) {
      throw new Error(data.message || data.error || 'Gagal mengupload bukti')
    }
    
    uploadAlert.value = { 
      show: true, 
      type: 'success', 
      msg: '✅ Bukti transfer berhasil diupload! QR Check-in sudah aktif dan bisa digunakan untuk check-in.' 
    }
    
    uploadFile.value = null
    uploadFileName.value = ''
    
    await fetchDetail()
    
    setTimeout(() => { 
      if (uploadAlert.value.show) uploadAlert.value.show = false 
    }, 5000)
    
  } catch (err) {
    console.error('Upload error:', err)
    uploadAlert.value = { 
      show: true, 
      type: 'error', 
      msg: err.message || 'Gagal mengupload bukti. Silakan coba lagi.' 
    }
  } finally {
    uploading.value = false
  }
}

function copyRekening() { 
  navigator.clipboard.writeText('123456789012').catch(() => {})
  copied.value = true
  setTimeout(() => { copied.value = false }, 2000)
}

function printBukti() {
  const p = pesanan.value
  if (!p) return
  
  const nomor = p.nomor_pemesanan ?? '-'
  const nama = p.nama_pemesan ?? '-'
  const email = p.email_pemesan ?? '-'
  const kamar = namaTipeKamar.value
  const noKamar = p.nomor_kamar ?? null
  const checkIn = formatDate(p.tgl_check_in)
  const checkOut = formatDate(p.tgl_check_out)
  const malam = getNights(p)
  const jmlKamar = p.jumlah_kamar ?? 1
  const total = formatRupiah(p.total_harga)
  const status = p.status_pemesanan ?? p.status ?? 'Menunggu Pembayaran'
  const metode = metodePembayaranTampilan.value
  const qrImage = `https://api.qrserver.com/v1/create-qr-code/?size=130x130&data=${encodeURIComponent(`GRANDHOTEL|${nomor}|${p.tgl_check_in}|${p.tgl_check_out}`)}`
  const sc = status === 'Dibayar' || status === 'Check-in' ? '#15803d' : status === 'Dibatalkan' ? '#b91c1c' : '#854d0e'
  const sb = status === 'Dibayar' || status === 'Check-in' ? '#f0fdf4' : status === 'Dibatalkan' ? '#fef2f2' : '#fef9c3'
  
  const w = window.open('', '_blank', 'width=680,height=800')
  if (!w) { 
    alert('Izinkan pop-up untuk mencetak.')
    return 
  }
  
  w.document.write(`<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Bukti #${nomor}</title><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"><style>*{box-sizing:border-box;margin:0;padding:0}body{font-family:'DM Sans',sans-serif;background:#f5f0eb;display:flex;justify-content:center;padding:32px 16px}.card{background:#fff;border-radius:20px;overflow:hidden;width:100%;max-width:520px;box-shadow:0 8px 32px rgba(59,26,14,.12)}.header{background:linear-gradient(135deg,#3b1a0e,#7f1d1d);padding:24px 28px;display:flex;justify-content:space-between;align-items:center}.hotel-name{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff}.hotel-sub{font-size:10px;letter-spacing:.2em;color:#c9a84c;text-transform:uppercase;margin-top:2px}.badge{padding:6px 14px;border-radius:99px;font-size:11px;font-weight:700;background:${sb};color:${sc}}.code-section{background:#faf6f1;padding:20px 28px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e8ddd0}.code-label{font-size:9px;color:#a07850;text-transform:uppercase;letter-spacing:.2em;margin-bottom:4px}.code-value{font-family:'Playfair Display',serif;font-size:24px;font-weight:700;color:#7f1d1d}.qr-box{background:#fff;padding:8px;border-radius:10px;border:1px solid #e8ddd0;text-align:center}.qr-box img{width:90px;height:90px;display:block}.qr-hint{font-size:8px;color:#a07850;margin-top:3px}.body{padding:20px 28px}.stitle{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.18em;color:#7f1d1d;margin-bottom:12px}.table{width:100%;border-collapse:collapse}.table tr{border-bottom:1px solid #f0e8dc}.table td{padding:9px 4px;font-size:13px}.table td:first-child{color:#7a5c44;width:45%}.table td:last-child{font-weight:600;color:#1a1a1a;text-align:right}.tr td{border-top:2px solid #e8ddd0;border-bottom:none;padding-top:12px;font-size:15px;color:#7f1d1d;font-weight:700}.footer{background:#faf6f1;padding:14px 28px;border-top:1px solid #e8ddd0;font-size:10px;color:#a07850;display:flex;justify-content:space-between}@media print{body{background:#fff;padding:0}.card{box-shadow:none;border-radius:0}}</style></head><body><div class="card"><div class="header"><div><div class="hotel-name">Grand Hotel</div><div class="hotel-sub">& Resort — Bukti Pemesanan</div></div><div class="badge">${status}</div></div><div class="code-section"><div><div class="code-label">No. Pemesanan</div><div class="code-value">#${nomor}</div><div style="font-size:11px;color:#a07850;margin-top:4px">${checkIn} → ${checkOut}</div></div><div class="qr-box"><img src="${qrImage}" alt="QR"><div class="qr-hint">Scan saat check-in</div></div></div><div class="body"><div class="stitle">Informasi Pemesanan</div><table class="table"><tr><td>👤 Nama Pemesan</td><td>${nama}</td></tr>
          <tr><td>📧 Email</td><td>${email}</td></tr>
          <tr><td>🛏 Tipe Kamar</td><td>${kamar}</td></tr>
         ${noKamar ? `<tr><td>🔑 Nomor Kamar</td><td>${noKamar}</td></tr>` : ''}
          <tr><td>📅 Check-in</td><td>${checkIn}</td></tr>
          <tr><td>📅 Check-out</td><td>${checkOut}</td></tr>
          <tr><td>🚪 Jumlah Kamar</td><td>${jmlKamar} kamar</td></tr>
          <tr><td>🌙 Jumlah Malam</td><td>${malam} malam</td></tr>
          <tr><td>💳 Metode Bayar</td><td>${metode}</td></tr>
         <tr class="tr"><td>💰 Total Pembayaran</td><td>${total}</td></tr>
       </table>
     </div>
     <div class="footer">
       <span>⚠️ Check-out maks. 12:00 WIB · Denda Rp 50.000/jam</span>
       <span>Dicetak: ${new Date().toLocaleString('id-ID')}</span>
     </div>
   </div>
   <script>window.onload=()=>window.print()<\/script>
 </body></html>`)
  w.document.close()
}

function goToLogin()    { window.location.href = '/' }
function handleLogout() { 
  ;['auth_token','token','current_user'].forEach(k => localStorage.removeItem(k))
  isLoggedIn.value = false
  window.location.href = '/' 
}

async function fetchCurrentUser() {
  isLoggedIn.value = !!localStorage.getItem('auth_token')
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
    } catch(e) { console.error('Error parsing current_user:', e) }
  }
}

function resetProfilForm() { 
  profilForm.value = { 
    nama_user: currentUser.value.name, 
    email: currentUser.value.email ?? '', 
    foto_preview: currentUser.value.foto ?? null, 
    foto_file: null 
  }
  profilAlert.value.show = false 
}

function handleProfilFotoChange(e) { 
  const file = e.target.files[0]
  if (!file) return
  profilForm.value.foto_file = file
  const r = new FileReader()
  r.onload = ev => { profilForm.value.foto_preview = ev.target.result }
  r.readAsDataURL(file) 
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
      method: 'POST', 
      headers: { 
        Accept: 'application/json', 
        Authorization: `Bearer ${token}` 
      }, 
      body: fd 
    })
    if (!res.ok) throw new Error()
    
    currentUser.value.name = profilForm.value.nama_user
    currentUser.value.initial = profilForm.value.nama_user[0].toUpperCase()
    currentUser.value.email = profilForm.value.email
    
    profilAlert.value = { show: true, type: 'success', msg: 'Profil berhasil diperbarui!' }
    setTimeout(() => { profilAlert.value.show = false }, 3000)
  } catch { 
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
  resetProfilForm()
  await fetchTipeKamar()
  await fetchDetail()
  document.addEventListener('click', handleClickOutside)
})

onBeforeUnmount(() => document.removeEventListener('click', handleClickOutside))
</script>

<style scoped>
/* Styling sama seperti kode sebelumnya - tidak diubah */
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=DM+Sans:wght@300;400;500;600&display=swap');

* { font-family: 'DM Sans', sans-serif; }
.hidden-input { display: none; }
.text-center  { text-align: center; }
.text-right   { text-align: right; }
.text-lg      { font-size: 1.125rem; }
.min-w-0      { min-width: 0; }
.relative     { position: relative; }
.z-10         { z-index: 10; }
.mt-1         { margin-top: 0.25rem; }
.mt-6         { margin-top: 1.5rem; }
.mb-3         { margin-bottom: 0.75rem; }
.mb-4         { margin-bottom: 1rem; }
.mb-6         { margin-bottom: 1.5rem; }
.opacity-25   { opacity: 0.25; }
.opacity-75   { opacity: 0.75; }
.flex-row     { display: flex; align-items: center; }
.gap-1        { gap: 0.25rem; }
.gap-2        { gap: 0.5rem; }
.gap-4        { gap: 1rem; }
.font-semibold{ font-weight: 600; }
.truncate-val { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 200px; }
.bold         { font-weight: 700; }
.txt-dark     { color: #3b1a0e; }

/* Navbar */
.navbar {
  position: sticky; top: 0; z-index: 50;
  background: rgba(250,246,241,0.97);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid #e8ddd0;
}
.navbar-inner {
  max-width: 80rem; margin: 0 auto;
  padding: 1rem 1.5rem;
  display: flex; align-items: center; justify-content: space-between;
}
.navbar-brand { display: flex; align-items: center; gap: 0.75rem; }
.brand-logo {
  width: 2.5rem; height: 2.5rem; border-radius: 0.75rem;
  background: linear-gradient(135deg,#7f1d1d,#b91c1c);
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-weight: 700; font-size: 0.875rem;
}
.brand-name {
  font-family: 'Playfair Display', serif;
  font-weight: 700; font-size: 1.125rem;
  letter-spacing: 0.025em; color: #3b1a0e;
}
.brand-sub {
  font-size: 0.625rem; letter-spacing: 0.2em;
  text-transform: uppercase; font-weight: 600;
  color: #a07850; line-height: 1;
}
.navbar-links { display: none; align-items: center; gap: 2rem; }
@media (min-width: 768px) { .navbar-links { display: flex; } }

.nav-link { font-size: 0.875rem; font-weight: 500; color: #7a5c44; text-decoration: none; transition: color 0.2s; }
.nav-link:hover { color: #7f1d1d; }

.btn-login {
  padding: 0.5rem 1.25rem; border-radius: 0.75rem;
  font-size: 0.875rem; font-weight: 600; color: #fff;
  background: linear-gradient(135deg,#7f1d1d,#b91c1c);
  border: none; cursor: pointer;
  box-shadow: 0 2px 8px rgba(127,29,29,0.3);
  transition: all 0.2s;
}
.btn-login:hover { transform: translateY(-2px); }

.btn-hamburger { display: flex; background: none; border: none; cursor: pointer; color: #7f1d1d; }
@media (min-width: 768px) { .btn-hamburger { display: none; } }

.mobile-menu {
  display: flex; flex-direction: column; gap: 1rem;
  padding: 1rem 1.5rem;
  background: #faf6f1; border-top: 1px solid #e8ddd0;
}

/* Dropdown */
.dropdown-wrap { position: relative; }
.btn-user {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.375rem 0.75rem; border-radius: 0.75rem;
  background: #fff; border: 1px solid #e8ddd0;
  cursor: pointer; transition: all 0.2s;
}
.btn-user:hover { box-shadow: 0 2px 8px rgba(0,0,0,0.08); }

.chevron { width: 0.875rem; height: 0.875rem; color: #7a5c44; transition: transform 0.2s; }
.chevron.rotated { transform: rotate(180deg); }

.dropdown-menu {
  position: absolute; right: 0; top: calc(100% + 0.5rem);
  width: 13rem; border-radius: 1rem; overflow: hidden; z-index: 50;
  background: #fff; border: 1px solid #e8ddd0;
  box-shadow: 0 8px 24px rgba(59,26,14,0.12);
}
.dropdown-header {
  display: flex; align-items: center; gap: 0.75rem;
  padding: 0.75rem 1rem;
  background: #faf6f1; border-bottom: 1px solid #f0e8dc;
}
.dropdown-name  { font-size: 0.875rem; font-weight: 700; color: #3b1a0e; }
.dropdown-email { font-size: 0.625rem; color: #a07850; }
.dropdown-body  { padding: 0.25rem 0; }
.dropdown-item  {
  width: 100%; display: flex; align-items: center; gap: 0.75rem;
  padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 500;
  color: #3b1a0e; background: none; border: none; cursor: pointer;
  transition: background 0.15s;
}
.dropdown-item:hover { background: #fef2f2; }
.dropdown-item.danger { color: #7f1d1d; }
.dropdown-divider { margin: 0.25rem 0; border-top: 1px solid #f0e8dc; }

.user-avatar {
  width: 2rem; height: 2rem; border-radius: 9999px;
  background: linear-gradient(135deg,#7f1d1d,#b91c1c);
  display: flex; align-items: center; justify-content: center;
  font-size: 0.875rem; font-weight: 700; color: #fff;
  overflow: hidden; flex-shrink: 0;
}
.user-avatar.lg { width: 2.5rem; height: 2.5rem; }
.avatar-img { width: 100%; height: 100%; object-fit: cover; }
.icon-sm { width: 1rem; height: 1rem; }

/* Hero */
.hero {
  position: relative; overflow: hidden;
  padding: 2.5rem 1.5rem;
  background: linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%);
}
.hero-overlay {
  position: absolute; inset: 0; opacity: 0.1;
  background-image: radial-gradient(circle at 20% 80%,#c9a84c 0%,transparent 50%), radial-gradient(circle at 80% 20%,#fbbf24 0%,transparent 50%);
}
.hero-inner  { position: relative; max-width: 56rem; margin: 0 auto; }
.hero-content { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
.hero-label { font-size: 0.75rem; letter-spacing: 0.3em; text-transform: uppercase; font-weight: 600; color: #c9a84c; margin-bottom: 0.375rem; }
.hero-title { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 700; color: #fff; line-height: 1.2; }
@media (min-width: 768px) { .hero-title { font-size: 2rem; } }
.hero-sub  { font-size: 0.875rem; color: #e8c9a0; margin-top: 0.375rem; }
.hero-sep  { margin: 0 0.5rem; opacity: 0.4; }

.breadcrumb { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; }
.breadcrumb-link {
  display: flex; align-items: center; gap: 0.375rem;
  font-size: 0.75rem; font-weight: 500; color: #c9a84c;
  text-decoration: none; transition: opacity 0.2s;
}
.breadcrumb-link:hover { opacity: 0.8; }
.breadcrumb-sep     { color: rgba(255,255,255,0.3); font-size: 0.75rem; }
.breadcrumb-current { font-size: 0.75rem; color: rgba(255,255,255,0.5); }

/* Status Badge */
.status-badge {
  display: inline-flex; align-items: center; gap: 0.375rem;
  font-size: 0.75rem; font-weight: 700;
  padding: 0.375rem 0.75rem; border-radius: 9999px;
}
.status-badge.sm { font-size: 0.7rem; padding: 0.25rem 0.625rem; }
.status-green  { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.status-blue   { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
.status-gray   { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }
.status-red    { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
.status-yellow { background: #fef9c3; color: #854d0e; border: 1px solid #fde68a; }

.status-dot { width: 0.375rem; height: 0.375rem; border-radius: 9999px; display: inline-block; }
.dot-green  { background: #15803d; }
.dot-blue   { background: #1d4ed8; }
.dot-gray   { background: #374151; }
.dot-red    { background: #b91c1c; }
.dot-amber  { background: #d97706; }

/* State */
.state-center {
  display: flex; flex-direction: column; align-items: center;
  justify-content: center; padding: 6rem 1.5rem;
  min-height: 60vh; background: #f5f0eb;
}
.state-emoji { font-size: 3rem; margin-bottom: 1rem; }
.state-title { font-size: 1rem; font-weight: 700; color: #3b1a0e; margin-bottom: 0.25rem; }
.state-text  { font-size: 0.875rem; color: #a07850; }
.spinner {
  width: 3rem; height: 3rem; border-radius: 9999px;
  border: 4px solid #fee2e2; border-top-color: #b91c1c;
  animation: spin 1s linear infinite; margin-bottom: 1rem;
}

/* Page Layout */
.page-bg    { background: #f5f0eb; min-height: 60vh; padding-bottom: 5rem; }
.page-inner { max-width: 56rem; margin: 0 auto; padding: 2rem 1rem; }
@media (min-width: 768px) { .page-inner { padding: 2rem 1.5rem; } }

.main-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
@media (min-width: 1024px) { .main-grid { grid-template-columns: 2fr 1fr; } }
.col-left  { display: flex; flex-direction: column; gap: 1.25rem; }
.col-right { display: flex; flex-direction: column; gap: 1.25rem; }

/* Card */
.card {
  background: #fff; border: 1px solid #e8ddd0;
  border-radius: 1rem; overflow: hidden;
  box-shadow: 0 4px 20px rgba(59,26,14,0.06);
}

.card-head-dark {
  display: flex; align-items: center; gap: 0.75rem;
  padding: 1rem 1.25rem;
  background: linear-gradient(135deg,#3b1a0e,#7f1d1d);
  border-bottom: 1px solid #f0e8dc;
}
.card-icon {
  width: 2.25rem; height: 2.25rem; border-radius: 0.75rem;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.125rem; flex-shrink: 0;
}
.card-icon.gold { background: rgba(201,168,76,0.2); }
.card-head-label { font-size: 0.625rem; letter-spacing: 0.2em; text-transform: uppercase; font-weight: 600; color: #c9a84c; }
.card-head-title { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: #fff; }

.card-head-light {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.875rem 1.25rem;
  background: #faf6f1; border-bottom: 1px solid #f0e8dc;
}
.card-head-green {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.875rem 1.25rem;
  background: linear-gradient(135deg,#f0fdf4,#dcfce7);
  border-bottom: 1px solid #f0e8dc;
}
.card-head-yellow {
  display: flex; align-items: center; gap: 0.5rem;
  padding: 0.875rem 1.25rem;
  background: linear-gradient(135deg,#fef9c3,#fef3c7);
  border-bottom: 1px solid #fde68a;
}

/* Labels */
.section-label {
  font-size: 0.625rem; font-weight: 700;
  text-transform: uppercase; letter-spacing: 0.15em;
}
.section-label.red   { color: #7f1d1d; }
.section-label.amber { color: #854d0e; }
.section-label.green { color: #15803d; }
.section-label.muted { color: #a07850; }
.section-sublabel { font-size: 0.625rem; color: #92400e; margin-top: 2px; }

/* Info Grid */
.info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; padding: 1rem 1.25rem; }
.field-label { font-size: 0.625rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; color: #a07850; margin-bottom: 0.25rem; }
.field-value { font-size: 0.875rem; font-weight: 700; color: #3b1a0e; }

/* Row List */
.row-list { display: flex; flex-direction: column; }
.row-item {
  display: flex; align-items: center; justify-content: space-between;
  padding: 0.75rem 1.25rem; border-bottom: 1px solid #f0e8dc;
}
.row-item:last-child { border-bottom: none; }
.row-item.shaded { background: #faf6f1; }
.row-item.col   { flex-direction: column; align-items: flex-start; gap: 0.375rem; }

.row-label { font-size: 0.75rem; color: #7a5c44; }
.row-value { font-size: 0.875rem; font-weight: 600; color: #3b1a0e; }
.row-hint  { font-size: 0.625rem; color: #a07850; }

.note-box {
  font-size: 0.875rem; font-weight: 500;
  padding: 0.75rem; border-radius: 0.75rem;
  color: #3b1a0e; background: #fef9c3; border: 1px solid #fde68a;
  width: 100%;
}

/* Tipe Badge */
.tipe-badge { font-size: 0.75rem; padding: 0.25rem 0.75rem; border-radius: 9999px; font-weight: 600; }
.tipe-suite    { background: linear-gradient(135deg,#7f1d1d,#b91c1c); color: #fff; }
.tipe-deluxe   { background: linear-gradient(135deg,#c9a84c,#f0d080); color: #3b1a0e; }
.tipe-standard { background: #e8ddd0; color: #7a5c44; }
.badge-muted {
  font-size: 0.625rem; padding: 0.125rem 0.5rem; border-radius: 9999px; font-weight: 600;
  background: #faf6f1; color: #a07850; border: 1px solid #e8ddd0;
}

/* Step Tracker */
.step-track   { display: flex; align-items: center; }
.step-item    { display: flex; flex-direction: column; align-items: center; flex: 1; min-width: 0; }
.step-circle  {
  width: 2rem; height: 2rem; border-radius: 9999px;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.875rem; font-weight: 700;
  margin-bottom: 0.375rem; flex-shrink: 0; transition: all 0.3s;
}
.step-done { background: linear-gradient(135deg,#7f1d1d,#b91c1c); color: #fff; box-shadow: 0 2px 8px rgba(127,29,29,0.3); }
.step-idle { background: #f0e8dc; color: #a07850; }
.step-num  { font-size: 0.75rem; }
.step-label { font-size: 0.5625rem; font-weight: 600; text-align: center; color: #7a5c44; line-height: 1.2; padding: 0 0.25rem; }
.step-line  { height: 2px; flex-shrink: 0; width: 1.5rem; margin-bottom: 1.25rem; border-radius: 9999px; transition: all 0.3s; }
@media (min-width: 768px) { .step-line { width: 2.5rem; } }
.step-line-done { background: linear-gradient(90deg,#b91c1c,#7f1d1d); }
.step-line-idle { background: #e8ddd0; }

/* Rekening */
.rekening-wrap { padding: 1rem 1.25rem; background: #fffbeb; border-bottom: 1px solid #f0e8dc; }
.rekening-box  { border: 1px solid #fde68a; border-radius: 0.75rem; background: #fff; overflow: hidden; }
.rekening-row  { display: flex; align-items: center; justify-content: space-between; padding: 0.625rem 1rem; border-bottom: 1px solid #fef3c7; }
.rekening-row:last-child { border-bottom: none; }
.rekening-total { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 1rem; border-top: 1px solid #fde68a; }
.total-amount { font-size: 1rem; font-weight: 700; color: #7f1d1d; font-family: 'Playfair Display', serif; }

.btn-copy {
  font-size: 0.625rem; padding: 0.125rem 0.5rem; border-radius: 0.375rem; font-weight: 600;
  background: #fef9c3; color: #854d0e; border: 1px solid #fde68a; cursor: pointer; transition: all 0.15s;
}

/* Upload */
.upload-done-bar {
  display: flex; align-items: center; justify-content: space-between;
  padding: 0.75rem 1.25rem;
  background: #f0fdf4; border-bottom: 1px solid #bbf7d0;
}
.upload-done-title { font-size: 0.75rem; font-weight: 700; color: #15803d; }
.upload-done-sub   { font-size: 0.625rem; color: #16a34a; }
.btn-lihat {
  font-size: 0.75rem; font-weight: 600;
  padding: 0.375rem 0.75rem; border-radius: 0.75rem;
  background: #15803d; color: #fff; text-decoration: none; transition: all 0.2s;
}
.btn-lihat:hover { transform: translateY(-1px); }

.upload-wrap  { padding: 1rem 1.25rem; }
.upload-drop  {
  display: flex; flex-direction: column; align-items: center; gap: 0.75rem;
  padding: 1.25rem; border-radius: 0.75rem; cursor: pointer;
  transition: all 0.2s; border: 2px dashed #e8ddd0; background: #faf6f1;
}
.upload-drop.active { border-color: #b91c1c; background: #fef2f2; }
.upload-empty       { text-align: center; }
.upload-icon-wrap   {
  width: 3rem; height: 3rem; border-radius: 1rem;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.5rem; margin: 0 auto 0.5rem; background: #fee2e2;
}
.upload-title    { font-size: 0.875rem; font-weight: 600; color: #7a5c44; }
.upload-hint     { font-size: 0.75rem; color: #a07850; margin-top: 2px; }
.upload-preview  { display: flex; align-items: center; gap: 0.75rem; width: 100%; }
.upload-file-icon{
  width: 2.5rem; height: 2.5rem; border-radius: 0.75rem;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.25rem; flex-shrink: 0; background: #fee2e2;
}
.upload-file-info{ flex: 1; text-align: left; }
.upload-filename { font-size: 0.875rem; font-weight: 600; color: #3b1a0e; }
.btn-remove { font-size: 1.25rem; color: #f87171; background: none; border: none; cursor: pointer; line-height: 1; }
.btn-remove:hover { color: #dc2626; }
.btn-upload {
  margin-top: 0.75rem; width: 100%; padding: 0.75rem; border-radius: 0.75rem;
  font-size: 0.875rem; font-weight: 600; color: #fff; border: none; cursor: pointer;
  background: linear-gradient(135deg,#7f1d1d,#b91c1c);
  box-shadow: 0 2px 8px rgba(127,29,29,0.3); transition: all 0.2s;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
}
.btn-upload:hover:not(:disabled) { transform: translateY(-2px); }
.btn-upload:disabled { opacity: 0.5; cursor: not-allowed; }

/* Alerts */
.alert {
  margin-top: 0.75rem; padding: 0.75rem 1rem; border-radius: 0.75rem;
  font-size: 0.75rem; font-weight: 500;
  display: flex; align-items: center; gap: 0.5rem;
}
.alert-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.alert-error   { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

/* Biaya */
.biaya-body   { padding: 1rem 1.25rem; display: flex; flex-direction: column; gap: 0.75rem; }
.biaya-row    { display: flex; justify-content: space-between; font-size: 0.75rem; color: #7a5c44; }
.biaya-footer { padding-top: 0.75rem; border-top: 1px solid #f0e8dc; }
.biaya-total-row { display: flex; justify-content: space-between; align-items: center; }
.grand-total  { font-size: 1.25rem; font-weight: 700; color: #7f1d1d; font-family: 'Playfair Display', serif; }
.biaya-note   { font-size: 0.625rem; color: #a07850; text-align: right; margin-top: 0.25rem; }

/* QR */
.qr-body {
  padding: 1.25rem; display: flex; flex-direction: column;
  align-items: center; gap: 0.75rem;
}
.qr-frame { padding: 0.75rem; border-radius: 1rem; background: #faf6f1; border: 1px solid #e8ddd0; }
.qr-img   { width: 9rem; height: 9rem; display: block; border-radius: 0.75rem; }
.qr-img.blurred { filter: blur(8px); opacity: 0.4; }
.qr-number { font-size: 0.75rem; font-weight: 700; color: #3b1a0e; }

.qr-info { width: 100%; border-radius: 0.75rem; padding: 0.625rem 0.75rem; text-align: center; }
.qr-info.success { background: #f0fdf4; border: 1px solid #bbf7d0; }
.qr-info.pending { background: #fef9c3; border: 1px solid #fde68a; }
.qr-info-title { font-size: 0.625rem; font-weight: 700; }
.qr-info.success .qr-info-title { color: #15803d; }
.qr-info.pending .qr-info-title { color: #854d0e; }
.qr-info-sub { font-size: 0.625rem; margin-top: 2px; }
.qr-info.success .qr-info-sub { color: #16a34a; }
.qr-info.pending .qr-info-sub { color: #92400e; }

.qr-locked-wrap {
  position: relative; padding: 0.75rem; border-radius: 1rem;
  background: #faf6f1; border: 1px solid #e8ddd0;
}
.qr-lock-overlay {
  position: absolute; inset: 0; border-radius: 1rem;
  display: flex; align-items: center; justify-content: center;
}
.lock-icon {
  width: 3rem; height: 3rem; border-radius: 9999px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.5rem;
  background: rgba(255,255,255,0.95);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Info Card */
.info-card  { padding: 1rem 1.25rem; }
.info-item  { display: flex; align-items: flex-start; gap: 0.625rem; margin-bottom: 0.625rem; }
.info-item:last-child { margin-bottom: 0; }
.info-icon  { font-size: 0.875rem; flex-shrink: 0; }

/* Action Buttons */
.action-group { display: flex; flex-direction: column; gap: 0.625rem; }
.btn-print {
  width: 100%; padding: 0.75rem; border-radius: 0.75rem;
  font-size: 0.875rem; font-weight: 600; color: #fff;
  background: linear-gradient(135deg,#15803d,#16a34a);
  border: none; cursor: pointer;
  box-shadow: 0 2px 8px rgba(21,128,61,0.3);
  transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem;
}
.btn-print:hover { transform: translateY(-2px); }
.btn-back {
  width: 100%; padding: 0.75rem; border-radius: 0.75rem;
  font-size: 0.875rem; font-weight: 600; color: #7a5c44;
  background: #fff; border: 1px solid #e8ddd0; text-decoration: none;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem; transition: all 0.2s;
}
.btn-back:hover { background: #faf6f1; }

/* Buttons */
.btn-primary {
  padding: 0.625rem 1.5rem; border-radius: 0.75rem;
  font-size: 0.875rem; font-weight: 600; color: #fff;
  background: linear-gradient(135deg,#7f1d1d,#b91c1c);
  border: none; cursor: pointer;
  box-shadow: 0 2px 8px rgba(127,29,29,0.3); transition: all 0.2s;
}
.btn-primary:hover   { transform: translateY(-1px); }
.btn-primary:disabled{ opacity: 0.5; cursor: not-allowed; }
.btn-outline {
  padding: 0.625rem 1.25rem; border-radius: 0.75rem;
  font-size: 0.875rem; font-weight: 600;
  color: #7f1d1d; background: #fff;
  border: 1px solid #e8ddd0; cursor: pointer; transition: all 0.2s;
}
.btn-outline:hover { background: #faf6f1; }

/* Modal */
.modal-overlay {
  position: fixed; inset: 0; z-index: 50;
  display: flex; align-items: center; justify-content: center;
  padding: 1rem;
  background: rgba(59,26,14,0.6); backdrop-filter: blur(6px);
}
.modal-box {
  width: 100%; max-width: 28rem; border-radius: 1rem; overflow: hidden;
  background: #fff; box-shadow: 0 20px 60px rgba(59,26,14,0.2);
}
.modal-head {
  position: relative; padding: 1.25rem 1.5rem;
  display: flex; align-items: center; justify-content: space-between;
  background: linear-gradient(135deg,#3b1a0e,#7f1d1d);
}
.modal-head-glow {
  position: absolute; right: 0; top: 0; width: 10rem; height: 100%; opacity: 0.1;
  background: radial-gradient(circle at 80% 50%,#c9a84c 0%,transparent 60%);
}
.modal-name { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: #fff; }
.modal-role {
  font-size: 0.75rem; padding: 0.125rem 0.5rem; border-radius: 9999px; font-weight: 600;
  background: rgba(201,168,76,0.2); color: #c9a84c;
}
.modal-close {
  position: relative; z-index: 10; width: 1.75rem; height: 1.75rem; border-radius: 0.5rem;
  display: flex; align-items: center; justify-content: center;
  background: none; border: none; cursor: pointer;
  color: rgba(255,255,255,0.6); font-size: 1.25rem; transition: color 0.15s;
}
.modal-close:hover { color: #fff; }
.modal-avatar {
  width: 3.5rem; height: 3.5rem; border-radius: 1rem; overflow: hidden; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.25rem; font-weight: 700; color: #fff;
  background: linear-gradient(135deg,#b91c1c,#f87171);
  border: 2px solid rgba(201,168,76,0.4);
}
.modal-body {
  padding: 1.25rem 1.5rem; display: flex; flex-direction: column;
  gap: 1rem; max-height: 65vh; overflow-y: auto;
}
.modal-footer {
  display: flex; justify-content: flex-end; gap: 0.75rem;
  padding: 1rem 1.5rem;
  background: #faf6f1; border-top: 1px solid #f0e8dc;
}
.form-label {
  display: block; font-size: 0.625rem; font-weight: 700;
  letter-spacing: 0.15em; text-transform: uppercase;
  color: #7f1d1d; margin-bottom: 0.5rem;
}
.form-avatar {
  width: 3.5rem; height: 3.5rem; border-radius: 0.75rem; overflow: hidden; flex-shrink: 0;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.125rem; font-weight: 700; color: #fff;
  background: linear-gradient(135deg,#b91c1c,#f87171);
}
.form-input {
  width: 100%; padding: 0.625rem 1rem; border-radius: 0.75rem;
  font-size: 0.875rem; outline: none;
  border: 1px solid #e8ddd0; background: #faf6f1; color: #3b1a0e;
  transition: border-color 0.2s;
}
.btn-foto {
  display: inline-flex; align-items: center; gap: 0.5rem;
  padding: 0.5rem 1rem; border-radius: 0.75rem;
  font-size: 0.75rem; font-weight: 600; cursor: pointer;
  border: 1px solid #e8ddd0; color: #7f1d1d; background: #faf6f1; transition: background 0.15s;
}
.btn-foto:hover { background: #fee2e2; }

/* Transitions */
.dropdown-fade-enter-active, .dropdown-fade-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.dropdown-fade-enter-from,   .dropdown-fade-leave-to     { opacity: 0; transform: translateY(-6px); }
.modal-fade-enter-active,    .modal-fade-leave-active     { transition: opacity 0.25s ease; }
.modal-fade-enter-from,      .modal-fade-leave-to         { opacity: 0; }

@keyframes spin  { to { transform: rotate(360deg); } }
@keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
.animate-spin  { animation: spin  1s linear infinite; }
.animate-pulse { animation: pulse 2s ease-in-out infinite; }
</style>