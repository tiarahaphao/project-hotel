<template>
  <div class="flex min-h-screen bg-gray-50 font-sans">

    <!-- SIDEBAR -->
    <aside class="fixed top-0 left-0 h-full w-64 flex flex-col z-50 shadow-2xl"
           style="background: linear-gradient(170deg, #7f1d1d 0%, #450a0a 60%, #1a0505 100%)">

      <!-- Brand -->
      <div class="px-6 py-6 border-b border-red-900/40">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl"
               style="background: linear-gradient(135deg,#c9a84c,#f0d080)">🏨</div>
          <div>
            <p class="text-white font-bold text-base leading-tight tracking-wide"
               style="font-family:'Playfair Display',serif">Grand Velour</p>
            <p class="text-xs tracking-widest uppercase" style="color:#c9a84c">Hotel & Resort</p>
          </div>
        </div>
      </div>

      <!-- Admin Info -->
      <div class="px-5 py-4 border-b border-white/5 flex items-center gap-3 cursor-pointer hover:bg-white/5 transition-colors"
           @click="activePage = 'profile'">
        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-white border-2 border-red-400/40 overflow-hidden"
             style="background:linear-gradient(135deg,#dc2626,#f87171)">
          <img v-if="currentUser.foto" :src="currentUser.foto" class="w-full h-full object-cover" />
          <span v-else>{{ currentUser.initial }}</span>
        </div>
        <div>
          <p class="text-white text-sm font-semibold leading-tight">{{ currentUser.name }}</p>
          <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-red-500/30 text-red-200">{{ currentUser.role }}</span>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="flex-1 px-3 py-4 overflow-y-auto">
        <p class="px-3 mb-2 text-[10px] font-bold tracking-widest uppercase text-white/25">Menu Admin</p>
        <button v-for="item in adminNavItems" :key="item.key"
                @click="activePage = item.key"
                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium mb-1 transition-all duration-200 text-left"
                :class="activePage === item.key ? 'text-white shadow-lg' : 'text-white/50 hover:text-white hover:bg-white/5'"
                :style="activePage === item.key ? 'background:linear-gradient(90deg,rgba(220,38,38,0.7),rgba(185,28,28,0.35));box-shadow:0 4px 15px rgba(220,38,38,0.25)' : ''">
          <span class="text-base">{{ item.icon }}</span>
          <span>{{ item.label }}</span>
          <span v-if="activePage === item.key" class="ml-auto w-1.5 h-1.5 rounded-full" style="background:#c9a84c"></span>
        </button>

        <div class="mt-6 mx-3 px-3 py-3 rounded-xl border border-red-800/40" style="background:rgba(220,38,38,0.08)">
          <div class="flex items-center gap-2 mb-1">
            <span class="text-xs">🔐</span>
            <p class="text-[10px] font-bold text-red-300 uppercase tracking-widest">Akses Admin</p>
          </div>
          <p class="text-[10px] text-white/30 leading-relaxed">Halaman ini hanya dapat diakses oleh Administrator.</p>
        </div>
      </nav>

    </aside>

    <!-- MAIN AREA -->
    <div class="ml-64 flex-1 flex flex-col min-h-screen">

      <!-- TOPBAR -->
      <header class="sticky top-0 z-40 bg-white border-b border-red-100 px-8 h-16 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
          <div class="w-1.5 h-5 rounded-full bg-red-600"></div>
          <h1 class="text-lg font-bold text-red-900" style="font-family:'Playfair Display',serif">{{ pageTitle }}</h1>
        </div>
        <div class="flex items-center gap-3">
          <div class="flex items-center gap-2 bg-red-50 border border-red-100 rounded-xl px-3 py-2 w-56 focus-within:ring-2 focus-within:ring-red-300 transition-all">
            <span class="text-red-300 text-sm">🔍</span>
            <input v-model="searchQuery" type="text" placeholder="Cari..."
                   class="bg-transparent outline-none text-sm text-gray-700 w-full placeholder-gray-300" />
          </div>
          <!-- Avatar Dropdown -->
          <div class="relative pl-3 border-l border-red-100" ref="adminDropdownRef">
            <button
              @click="showAdminDropdown = !showAdminDropdown"
              class="flex items-center gap-2 px-3 py-1.5 rounded-xl transition-all duration-200 hover:shadow-md"
              style="background:#fff;border:1px solid #fecaca"
            >
              <div class="w-8 h-8 rounded-full overflow-hidden flex items-center justify-center text-xs font-bold text-white shrink-0"
                   style="background:linear-gradient(135deg,#dc2626,#f87171)">
                <img v-if="currentUser.foto" :src="currentUser.foto" class="w-full h-full object-cover" />
                <span v-else>{{ currentUser.initial }}</span>
              </div>
              <svg class="w-3.5 h-3.5 transition-transform duration-200" :style="showAdminDropdown ? 'transform:rotate(180deg)' : ''" style="color:#dc2626" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <!-- Dropdown -->
            <transition name="dropdown-fade">
              <div v-if="showAdminDropdown"
                   class="absolute right-0 mt-2 w-52 rounded-2xl shadow-xl overflow-hidden z-50"
                   style="background:#fff;border:1px solid #fecaca">
                <div class="px-4 py-3 border-b" style="border-color:#fee2e2;background:#fff1f1">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden flex items-center justify-center text-sm font-bold text-white shrink-0"
                         style="background:linear-gradient(135deg,#dc2626,#f87171)">
                      <img v-if="currentUser.foto" :src="currentUser.foto" class="w-full h-full object-cover" />
                      <span v-else>{{ currentUser.initial }}</span>
                    </div>
                    <div class="min-w-0">
                      <p class="text-sm font-bold truncate" style="color:#1a0a0a">{{ currentUser.name }}</p>
                      <p class="text-[10px] truncate" style="color:#dc2626">{{ currentUser.email }}</p>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <button
                    @click="showAdminDropdown = false; activePage = 'profile'"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                    style="color:#1a0a0a"
                  >
                    <span class="text-base">👤</span>
                    Profil Saya
                  </button>
                  <div class="my-1 border-t" style="border-color:#fee2e2"></div>
                  <button
                    @click="handleLogout"
                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors duration-150 hover:bg-red-50"
                    style="color:#dc2626"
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

      <main class="flex-1 p-8">

        <!-- ═══ DASHBOARD ═══ -->
        <div v-if="activePage === 'dashboard'">
          <div class="rounded-2xl p-6 mb-7 flex items-center justify-between overflow-hidden relative"
               style="background:linear-gradient(120deg,#7f1d1d,#450a0a)">
            <div class="absolute right-0 top-0 w-64 h-full opacity-10"
                 style="background:radial-gradient(circle at 80% 50%, #c9a84c 0%, transparent 60%)"></div>
            <div>
              <p class="text-red-200 text-sm mb-1">Selamat datang kembali,</p>
              <h2 class="text-white text-2xl font-bold" style="font-family:'Playfair Display',serif">{{ currentUser.name }} 👋</h2>
              <p class="text-red-300 text-xs mt-1">Administrator · Grand Velour Hotel & Resort</p>
            </div>
            <div class="text-5xl opacity-20">🏨</div>
          </div>

          <div class="grid grid-cols-5 gap-5 mb-7">
            <div v-for="stat in stats" :key="stat.label"
                 class="bg-white rounded-2xl p-5 border border-red-50 shadow-sm hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 relative overflow-hidden">
              <div class="absolute top-0 right-0 w-20 h-20 rounded-bl-full opacity-5" :style="`background:${stat.color}`"></div>
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg mb-3" :style="`background:${stat.bgLight}`">{{ stat.icon }}</div>
              <p class="text-2xl font-bold text-gray-900" style="font-family:'Playfair Display',serif">{{ stat.value }}</p>
              <p class="text-xs text-gray-400 font-semibold mt-0.5">{{ stat.label }}</p>
              <p class="text-[11px] mt-2 font-semibold" :style="`color:${stat.changeColor}`">{{ stat.change }}</p>
            </div>
          </div>
        </div>

        <!-- ═══ ROOM MANAGEMENT ═══ -->
        <div v-if="activePage === 'rooms'">
          <div class="grid grid-cols-5 gap-5 mb-7">
            <div v-for="stat in stats" :key="stat.label"
                 class="bg-white rounded-2xl p-5 border border-red-50 shadow-sm hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 relative overflow-hidden">
              <div class="absolute top-0 right-0 w-20 h-20 rounded-bl-full opacity-5" :style="`background:${stat.color}`"></div>
              <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg mb-3" :style="`background:${stat.bgLight}`">{{ stat.icon }}</div>
              <p class="text-2xl font-bold text-gray-900" style="font-family:'Playfair Display',serif">{{ stat.value }}</p>
              <p class="text-xs text-gray-400 font-semibold mt-0.5">{{ stat.label }}</p>
            </div>
          </div>

          <div class="bg-white rounded-2xl border border-red-50 shadow-sm overflow-hidden">
            <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
            <div class="px-6 py-4 flex items-center justify-between border-b border-red-50" style="background:linear-gradient(90deg,#fff1f1,#fff)">
              <div>
                <h2 class="font-bold text-red-900 text-base" style="font-family:'Playfair Display',serif">Daftar Kamar</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ filteredRooms.length }} kamar ditemukan</p>
              </div>
              <div class="flex gap-2">
                <select v-model="filterStatus" class="text-sm bg-white border border-red-100 rounded-xl px-3 py-2 text-gray-600 outline-none focus:ring-2 focus:ring-red-300 transition-all">
                  <option value="">Semua Status</option>
                  <option value="tersedia">Tersedia</option>
                  <option value="terisi">Terisi</option>
                  <option value="kotor">Kotor</option>
                  <option value="perbaikan">Perbaikan</option>
                </select>
                <button @click="openRoomModal('add')"
                        class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200"
                        style="background:linear-gradient(135deg,#b91c1c,#dc2626)">＋ Tambah Kamar</button>
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="bg-gray-50/80 border-b border-red-50">
                    <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">ID</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Nomor Kamar</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Tipe</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Status</th>
                    <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Lantai</th>
                    <th class="px-4 py-3 text-right text-[10px] font-bold tracking-widest uppercase text-gray-400">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="room in filteredRooms" :key="room.id"
                      class="border-b border-red-50/60 hover:bg-red-50/30 transition-colors duration-150">
                    <td class="px-4 py-3.5">
                      <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-white"
                           style="background:linear-gradient(135deg,#b91c1c,#ef4444)">{{ room.id }}</div>
                    </td>
                    <td class="px-4 py-3.5"><span class="font-bold text-gray-800 text-sm">{{ room.nomor }}</span></td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold" :class="tipeBadgeClass(room.tipe)">{{ tipeName(room.tipe) }}</span>
                    </td>
                    <td class="px-4 py-3.5">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold"
                            :class="statusBadgeClass(room.status)">
                        <span class="w-1.5 h-1.5 rounded-full" :class="statusDotClass(room.status)"></span>
                        {{ statusName(room.status) }}
                      </span>
                      <!-- Countdown pembersihan untuk status kotor -->
                      <p v-if="room.status === 'kotor' && room.tersedia_pada"
                         class="text-[10px] text-amber-500 font-semibold mt-1 tabular-nums animate-pulse">
                        🧹 Tersedia {{ getCountdownText(room.tersedia_pada) }}
                      </p>
                    </td>
                    <td class="px-4 py-3.5 text-sm text-gray-500 font-medium">{{ room.lantai }}</td>
                    <td class="px-4 py-3.5 text-right">
                      <button @click="openRoomModal('edit', room)"
                              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12px] font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors mr-2">✏️ Edit</button>
                      <button @click="deleteRoom(room.id)"
                              class="inline-flex items-control gap-1.5 px-3 py-1.5 rounded-lg text-[12px] font-semibold bg-red-50 text-red-600 hover:bg-red-100 transition-colors">🗑️ Hapus</button>
                    </td>
                  </tr>
                  <tr v-if="filteredRooms.length === 0">
                    <td colspan="6" class="text-center py-12 text-gray-300 text-sm">Tidak ada kamar ditemukan</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- ═══ USER MANAGEMENT ═══ -->
        <div v-if="activePage === 'users'">
          <div class="bg-white rounded-2xl border border-red-50 shadow-sm overflow-hidden">
            <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
            <div class="px-6 py-4 border-b border-red-50 flex items-center justify-between" style="background:linear-gradient(90deg,#fff1f1,#fff)">
              <div>
                <h2 class="font-bold text-red-900 text-base" style="font-family:'Playfair Display',serif">Manajemen Pengguna</h2>
                <p class="text-xs text-gray-400 mt-0.5">Kelola akun tamu & resepsionis · Registrasi user aktif otomatis</p>
              </div>
            </div>
            <table class="w-full">
              <thead>
                <tr class="bg-gray-50/80 border-b border-red-50">
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">ID User</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Nama</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Email</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Role</th>
                  <th class="px-6 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">Status</th>
                  <th class="px-6 py-3 text-right text-[10px] font-bold tracking-widest uppercase text-gray-400">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="user in filteredUsers" :key="user.id"
                    class="border-b border-red-50/60 hover:bg-red-50/20 transition-colors">
                  <td class="px-6 py-4 text-sm font-mono text-gray-500">{{ user.id }}</td>
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white"
                           style="background:linear-gradient(135deg,#dc2626,#f87171)">
                        {{ (user.nama_user || user.name || '?')[0] }}
                      </div>
                      <span class="font-semibold text-gray-800 text-sm">{{ user.nama_user || user.name }}</span>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ user.email }}</td>
                  <td class="px-6 py-4">
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold"
                          :class="user.role === 'resepsionis' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'">
                      {{ user.role }}
                    </span>
                  </td>
                  <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-green-600">
                      <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Aktif
                    </span>
                  </td>
                  <td class="px-6 py-4 text-right">
                    <button @click="openUserModal(user)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12px] font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors mr-2">✏️ Edit</button>
                    <button @click="deleteUser(user.id)"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[12px] font-semibold bg-red-50 text-red-600 hover:bg-red-100 transition-colors">🗑️ Hapus</button>
                  </td>
                </tr>
                <tr v-if="filteredUsers.length === 0">
                  <td colspan="6" class="text-center py-12 text-gray-300 text-sm">Tidak ada user ditemukan</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ═══ ROOM TYPE MANAGEMENT ═══ -->
        <div v-if="activePage === 'room-types'">
          <div class="flex items-center justify-between mb-5">
            <h2 class="font-bold text-red-900 text-lg" style="font-family:'Playfair Display',serif">Tipe Kamar</h2>
            <button @click="openRoomTypeModal('add')"
                    class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white shadow-md hover:-translate-y-0.5 transition-all"
                    style="background:linear-gradient(135deg,#b91c1c,#dc2626)">＋ Tambah Tipe</button>
          </div>
          
          <div v-if="roomTypesLoading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-red-200 border-t-red-600"></div>
            <p class="text-gray-500 text-sm mt-3">Memuat data tipe kamar...</p>
          </div>
          
          <div v-else-if="roomTypes.length === 0" class="text-center py-12 bg-white rounded-2xl border border-red-50">
            <p class="text-4xl mb-3">📭</p>
            <p class="text-gray-500 font-medium">Belum ada tipe kamar</p>
            <p class="text-gray-400 text-sm mt-1">Tambahkan tipe kamar pertama Anda</p>
          </div>
          
          <div v-else class="grid grid-cols-3 gap-5">
            <div v-for="type in roomTypes" :key="type.id"
                 class="bg-white rounded-2xl border border-red-50 shadow-sm overflow-hidden hover:-translate-y-0.5 hover:shadow-md transition-all duration-200">
              <div class="relative h-40 w-full overflow-hidden bg-red-50">
                <img v-if="type.foto"
                     :src="normalizeFotoTipe(type.foto)"
                     :alt="type.name"
                     class="w-full h-full object-cover" />
                <div v-else class="w-full h-full flex items-center justify-center text-5xl">
                  {{ getIconForType(type.name) }}
                </div>
              </div>
              <div class="p-6">
                <h3 class="font-bold text-red-900 text-lg mb-1" style="font-family:'Playfair Display',serif">{{ type.name }}</h3>
                <p class="text-xs text-gray-400 mb-3 line-clamp-2">{{ type.desc || 'Tidak ada deskripsi' }}</p>
                
                <div class="flex items-center justify-between mb-4">
                  <span class="text-red-700 font-bold text-sm">Rp {{ formatNumber(type.price) }}</span>
                  <span class="text-[11px] bg-red-50 text-red-500 px-2 py-1 rounded-full font-semibold">{{ type.count ?? 0 }} kamar</span>
                </div>
                
                <div v-if="type.fasilitas" class="mb-4">
                  <p class="text-[10px] text-gray-400 uppercase tracking-wider mb-1">Fasilitas</p>
                  <p class="text-xs text-gray-600">{{ type.fasilitas }}</p>
                </div>
                
                <div class="flex gap-2 pt-4 border-t border-red-50">
                  <button @click="openRoomTypeModal('edit', type)"
                          class="flex-1 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition-colors">✏️ Edit</button>
                  <button @click="deleteRoomType(type.id)"
                          class="flex-1 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 transition-colors">🗑️ Hapus</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ═══ LAPORAN PEMESANAN HOTEL ═══ -->
        <div v-if="activePage === 'laporan'">
          <div class="mb-6">
            <h2 class="text-xl font-bold text-red-900" style="font-family:'Playfair Display',serif">Laporan Pemesanan Hotel</h2>
            <p class="text-sm text-gray-500 mt-1">Detail transaksi pemesanan kamar berdasarkan periode dan resepsionis</p>
          </div>

          <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5 mb-6">
            <div class="flex flex-wrap items-end gap-4">
              <div class="min-w-[150px]">
                <label class="block text-[11px] font-bold tracking-widest uppercase text-gray-500 mb-1.5">Bulan</label>
                <select v-model="laporanFilter.bulan" 
                        class="w-full px-4 py-2.5 rounded-xl border border-red-200 bg-red-50/30 text-sm outline-none focus:ring-2 focus:ring-red-300 transition-all">
                  <option value="">Semua Bulan</option>
                  <option value="01">Januari</option>
                  <option value="02">Februari</option>
                  <option value="03">Maret</option>
                  <option value="04">April</option>
                  <option value="05">Mei</option>
                  <option value="06">Juni</option>
                  <option value="07">Juli</option>
                  <option value="08">Agustus</option>
                  <option value="09">September</option>
                  <option value="10">Oktober</option>
                  <option value="11">November</option>
                  <option value="12">Desember</option>
                </select>
              </div>
              
              <div class="min-w-[120px]">
                <label class="block text-[11px] font-bold tracking-widest uppercase text-gray-500 mb-1.5">Tahun</label>
                <select v-model="laporanFilter.tahun" 
                        class="w-full px-4 py-2.5 rounded-xl border border-red-200 bg-red-50/30 text-sm outline-none focus:ring-2 focus:ring-red-300 transition-all">
                  <option value="">Semua Tahun</option>
                  <option v-for="t in tahunOptions" :key="t" :value="t">{{ t }}</option>
                </select>
              </div>
              
              <div class="min-w-[180px]">
                <label class="block text-[11px] font-bold tracking-widest uppercase text-gray-500 mb-1.5">Resepsionis</label>
                <select v-model="laporanFilter.resepsionisId" 
                        class="w-full px-4 py-2.5 rounded-xl border border-red-200 bg-red-50/30 text-sm outline-none focus:ring-2 focus:ring-red-300 transition-all">
                  <option value="">Semua Resepsionis</option>
                  <option v-for="res in resepsionisList" :key="res.id" :value="res.id">{{ res.nama_user }}</option>
                </select>
              </div>
              
              <div>
                <button @click="generateLaporan"
                        :disabled="laporanLoading"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg transition-all disabled:opacity-50"
                        style="background:linear-gradient(135deg,#b91c1c,#dc2626)">
                  {{ laporanLoading ? '⏳ Memuat...' : 'Terapkan' }}
                </button>
              </div>
              <div>
                <button @click="resetLaporanFilter"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition-all">
                  Reset
                </button>
              </div>
            </div>
          </div>

          <div v-if="laporanLoading" class="bg-white rounded-2xl border border-red-50 shadow-sm p-8 text-center">
            <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-red-200 border-t-red-600"></div>
            <p class="text-gray-500 mt-3">Memuat data laporan...</p>
          </div>

          <div v-else>
            <div class="bg-white rounded-2xl border border-red-50 shadow-sm overflow-hidden">
              <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50/80 border-b border-red-50">
                      <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">NO. PEMESANAN</th>
                      <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">TANGGAL</th>
                      <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">NAMA TAMU</th>
                      <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">TIPE KAMAR</th>
                      <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">CHECK-IN / CHECK-OUT</th>
                      <th class="px-4 py-3 text-right text-[10px] font-bold tracking-widest uppercase text-gray-400">TOTAL</th>
                      <th class="px-4 py-3 text-center text-[10px] font-bold tracking-widest uppercase text-gray-400">JAM TERLAMBAT</th>
                      <th class="px-4 py-3 text-right text-[10px] font-bold tracking-widest uppercase text-gray-400">DENDA</th>
                      <th class="px-4 py-3 text-left text-[10px] font-bold tracking-widest uppercase text-gray-400">RESEPSIONIS</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="item in laporanDataPaginated" :key="item.id"
                        class="border-b border-red-50/60 hover:bg-red-50/20 transition-colors">
                      <td class="px-4 py-4 font-mono text-xs font-semibold text-gray-700">{{ item.noPemesanan }}</td>
                      <td class="px-4 py-4 text-sm text-gray-500">{{ formatTanggalIndo(item.tanggal) }}</td>
                      <td class="px-4 py-4 text-sm font-medium text-gray-800">{{ item.namaTamu }}</td>
                      <td class="px-4 py-4 text-sm text-gray-600">{{ item.tipeKamar }}</td>
                      <td class="px-4 py-4 text-sm text-gray-500">
                        <div>In: {{ formatTanggalShort(item.checkin) }}</div>
                        <div class="text-red-600">Out: {{ formatTanggalShort(item.checkout) }}</div>
                      </td>
                      <td class="px-4 py-4 text-sm font-bold text-green-700 text-right">{{ formatRupiah(item.totalHarga) }}</td>
                      <td class="px-4 py-4 text-sm text-center">
                        <span v-if="item.jamTerlambat > 0" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">
                          ⏰ {{ item.jamTerlambat }} jam
                        </span>
                        <span v-else-if="item.jamCheckout" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700">
                          ✅ Tepat waktu
                        </span>
                        <span v-else class="text-gray-300 text-xs">-</span>
                      </td>
                      <td class="px-4 py-4 text-sm font-semibold text-orange-600 text-right">
                        {{ item.denda > 0 ? formatRupiah(item.denda) : '-' }}
                      </td>
                      <td class="px-4 py-4 text-sm text-gray-500">
                        <span class="inline-flex items-center gap-1">
                          <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center text-[10px] font-bold">
                            {{ (item.resepsionis || 'A')[0] }}
                          </span>
                          {{ item.resepsionis || '-' }}
                        </span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div v-if="laporanDataFiltered.length > 0" class="flex justify-between items-center mt-5">
              <div class="flex gap-3">
                <button @click="prevLaporanPage" :disabled="laporanCurrentPage === 1"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border border-red-200 text-red-600 hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                  ◀ Previous
                </button>
                <button @click="nextLaporanPage" :disabled="laporanCurrentPage === laporanTotalPages"
                        class="px-4 py-2 rounded-xl text-sm font-semibold border border-red-200 text-red-600 hover:bg-red-50 disabled:opacity-50 disabled:cursor-not-allowed transition-all">
                  Next ▶
                </button>
              </div>
              <span class="text-sm text-gray-500">
                Halaman {{ laporanCurrentPage }} dari {{ laporanTotalPages }}
              </span>
            </div>

            <div class="grid grid-cols-5 gap-4 mt-6">
              <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-2xl p-4 text-center border border-red-200">
                <p class="text-[10px] font-bold uppercase tracking-wider text-red-400">Total Booking</p>
                <p class="text-2xl font-bold text-red-700">{{ laporanSummary.totalTransaksi }}</p>
              </div>
              <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 rounded-2xl p-4 text-center border border-yellow-200">
                <p class="text-[10px] font-bold uppercase tracking-wider text-yellow-500">Menunggu</p>
                <p class="text-2xl font-bold text-yellow-700">{{ laporanSummary.menungguKonfirmasi }}</p>
              </div>
              <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-2xl p-4 text-center border border-green-200">
                <p class="text-[10px] font-bold uppercase tracking-wider text-green-500">Check-in Hari Ini</p>
                <p class="text-2xl font-bold text-green-700">{{ laporanSummary.checkinHariIni }}</p>
              </div>
              <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-2xl p-4 text-center border border-blue-200">
                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-500">Check-out Hari Ini</p>
                <p class="text-2xl font-bold text-blue-700">{{ laporanSummary.checkoutHariIni }}</p>
              </div>
              <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-2xl p-4 text-center border border-purple-200">
                <p class="text-[10px] font-bold uppercase tracking-wider text-purple-500">Total Pendapatan</p>
                <p class="text-xl font-bold text-purple-700">{{ formatRupiah(laporanSummary.totalPendapatan) }}</p>
                <p class="text-[9px] text-gray-400 mt-0.5">*Belum termasuk pajak & service charge</p>
              </div>
            </div>

            <div class="flex justify-end mt-6">
              <button @click="downloadLaporan"
                      :disabled="laporanDataFiltered.length === 0"
                      class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-red-200 text-red-600 hover:bg-red-50 transition-all disabled:opacity-50">
                ⬇️ Download CSV
              </button>
            </div>
          </div>
        </div>

        <!-- ═══ PROFIL ADMIN ═══ -->
        <div v-if="activePage === 'profile'">
          <div class="max-w-2xl mx-auto">
            <div class="rounded-2xl p-6 mb-6 flex items-center gap-5 relative overflow-hidden"
                 style="background:linear-gradient(120deg,#7f1d1d,#450a0a)">
              <div class="absolute right-0 top-0 w-64 h-full opacity-10"
                   style="background:radial-gradient(circle at 80% 50%, #c9a84c 0%, transparent 60%)"></div>
              <div class="w-20 h-20 rounded-2xl flex items-center justify-center text-3xl font-bold text-white border-2 border-white/20 overflow-hidden flex-shrink-0"
                   style="background:linear-gradient(135deg,#dc2626,#f87171)">
                <img v-if="profileForm.foto_preview" :src="profileForm.foto_preview" class="w-full h-full object-cover" />
                <span v-else>{{ currentUser.initial }}</span>
              </div>
              <div>
                <p class="text-red-200 text-xs mb-1">Profil Administrator</p>
                <h2 class="text-white text-2xl font-bold" style="font-family:'Playfair Display',serif">{{ currentUser.name }}</h2>
                <p class="text-red-300 text-xs mt-1">{{ currentUser.role }} · Grand Velour Hotel & Resort</p>
              </div>
            </div>

            <div class="bg-white rounded-2xl border border-red-50 shadow-sm overflow-hidden">
              <div class="h-0.5 w-full" style="background:linear-gradient(90deg,#c9a84c,transparent)"></div>
              <div class="px-6 py-5 border-b border-red-50" style="background:linear-gradient(90deg,#fff1f1,#fff)">
                <h3 class="font-bold text-red-900 text-base" style="font-family:'Playfair Display',serif">Edit Data Profil</h3>
                <p class="text-xs text-gray-400 mt-0.5">Perbarui informasi akun Anda</p>
              </div>

              <div class="px-6 py-6 space-y-5">
                <div>
                  <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Foto Profil</label>
                  <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl overflow-hidden flex items-center justify-center text-xl font-bold text-white flex-shrink-0"
                         style="background:linear-gradient(135deg,#dc2626,#f87171)">
                      <img v-if="profileForm.foto_preview" :src="profileForm.foto_preview" class="w-full h-full object-cover" />
                      <span v-else>{{ currentUser.initial }}</span>
                    </div>
                    <div>
                      <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border border-red-200 text-red-600 bg-red-50 hover:bg-red-100 transition-colors">
                        📷 Pilih Foto
                        <input type="file" accept="image/*" class="hidden" @change="handleFotoChange" />
                      </label>
                      <p class="text-[10px] text-gray-400 mt-1">JPG, PNG maks. 2MB</p>
                    </div>
                  </div>
                </div>

                <div>
                  <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Nama Lengkap</label>
                  <input v-model="profileForm.nama_user" type="text"
                         class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
                </div>

                <div>
                  <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Email</label>
                  <input v-model="profileForm.email" type="email"
                         class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
                </div>

                <div class="pt-2 border-t border-red-50">
                  <p class="text-[11px] font-bold tracking-widest uppercase text-red-900 mb-3">Ubah Password</p>
                  <div class="space-y-3">
                    <div>
                      <label class="block text-[10px] font-semibold text-gray-500 mb-1.5">Password Lama</label>
                      <div class="relative">
                        <input v-model="profileForm.password_lama" :type="showPass.lama ? 'text' : 'password'"
                               placeholder="Masukkan password lama"
                               class="w-full px-4 py-2.5 pr-10 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
                        <button type="button" @click="showPass.lama = !showPass.lama"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm">
                          {{ showPass.lama ? '🙈' : '👁️' }}
                        </button>
                      </div>
                    </div>
                    <div>
                      <label class="block text-[10px] font-semibold text-gray-500 mb-1.5">Password Baru</label>
                      <div class="relative">
                        <input v-model="profileForm.password_baru" :type="showPass.baru ? 'text' : 'password'"
                               placeholder="Min. 8 karakter (kosongkan jika tidak ingin ubah)"
                               class="w-full px-4 py-2.5 pr-10 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
                        <button type="button" @click="showPass.baru = !showPass.baru"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm">
                          {{ showPass.baru ? '🙈' : '👁️' }}
                        </button>
                      </div>
                    </div>
                    <div>
                      <label class="block text-[10px] font-semibold text-gray-500 mb-1.5">Konfirmasi Password Baru</label>
                      <div class="relative">
                        <input v-model="profileForm.password_konfirm" :type="showPass.konfirm ? 'text' : 'password'"
                               placeholder="Ulangi password baru"
                               class="w-full px-4 py-2.5 pr-10 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
                        <button type="button" @click="showPass.konfirm = !showPass.konfirm"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm">
                          {{ showPass.konfirm ? '🙈' : '👁️' }}
                        </button>
                      </div>
                      <p v-if="profileForm.password_baru && profileForm.password_konfirm && profileForm.password_baru !== profileForm.password_konfirm"
                         class="text-xs text-red-500 mt-1">Password tidak cocok</p>
                    </div>
                  </div>
                </div>

                <div v-if="profileAlert.show"
                     class="flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium"
                     :class="profileAlert.type === 'success' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-red-50 text-red-700 border border-red-100'">
                  {{ profileAlert.type === 'success' ? '✅' : '⚠️' }} {{ profileAlert.msg }}
                </div>
              </div>

              <div class="px-6 py-4 bg-gray-50 border-t border-red-50 flex justify-end gap-3">
                <button @click="resetProfileForm"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition-colors">Reset</button>
                <button @click="saveProfile" :disabled="profileSaving"
                        class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                        style="background:linear-gradient(135deg,#b91c1c,#dc2626)">
                  {{ profileSaving ? '⏳ Menyimpan...' : '💾 Simpan Profil' }}
                </button>
              </div>
            </div>
          </div>
        </div>

      </main>
    </div>

    <!-- ══ TOAST NOTIFICATION ══ -->
    <transition name="toast">
      <div v-if="toast.show"
           class="fixed bottom-6 right-6 z-[100] flex items-center gap-3 px-5 py-4 rounded-2xl shadow-2xl min-w-[280px] max-w-sm"
           :style="toast.type === 'success' ? 'background:linear-gradient(135deg,#166534,#16a34a)' : toast.type === 'error' ? 'background:linear-gradient(135deg,#7f1d1d,#dc2626)' : 'background:linear-gradient(135deg,#92400e,#d97706)'">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg shrink-0"
             style="background:rgba(255,255,255,0.15)">
          {{ toast.type === 'success' ? '✅' : toast.type === 'error' ? '❌' : '⚠️' }}
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-white font-bold text-sm leading-tight">{{ toast.title }}</p>
          <p class="text-white/80 text-xs mt-0.5 leading-snug">{{ toast.msg }}</p>
        </div>
        <button @click="toast.show = false" class="text-white/50 hover:text-white text-xl leading-none ml-1 shrink-0">×</button>
      </div>
    </transition>

    <!-- ══ CONFIRM HAPUS KAMAR ══ -->
    <transition name="modal">
      <div v-if="confirmRoom.show" class="fixed inset-0 z-[90] flex items-center justify-center p-4"
           style="background:rgba(26,10,10,0.65);backdrop-filter:blur(5px)">
        <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden">
          <div class="px-6 py-5" style="background:linear-gradient(90deg,#7f1d1d,#450a0a)">
            <h3 class="text-white font-bold text-base" style="font-family:'Playfair Display',serif">🗑️ Hapus Kamar</h3>
          </div>
          <div class="px-6 py-5">
            <p class="text-gray-700 text-sm font-semibold mb-1">Yakin ingin menghapus kamar ini?</p>
            <p class="text-gray-400 text-xs">Kamar <span class="font-bold text-red-600">{{ confirmRoom.nomor }}</span> akan dihapus secara permanen dan tidak dapat dikembalikan.</p>
          </div>
          <div class="px-6 py-4 bg-gray-50 border-t border-red-50 flex justify-end gap-3">
            <button @click="confirmRoom.show = false" class="px-5 py-2 rounded-xl text-sm font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition-colors">Batal</button>
            <button @click="doDeleteRoom" class="px-5 py-2 rounded-xl text-sm font-semibold text-white shadow-md transition-all"
                    style="background:linear-gradient(135deg,#b91c1c,#dc2626)">Ya, Hapus</button>
          </div>
        </div>
      </div>
    </transition>

    <!-- ══ MODAL KAMAR ══ -->
    <transition name="modal">
      <div v-if="showRoomModal" class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(26,10,10,0.65);backdrop-filter:blur(5px)" @click.self="closeRoomModal">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
          <div class="px-6 py-5 flex items-center justify-between" style="background:linear-gradient(90deg,#7f1d1d,#450a0a)">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center text-base" style="background:rgba(201,168,76,0.2)">🚪</div>
              <h3 class="text-white font-bold text-lg" style="font-family:'Playfair Display',serif">
                {{ roomModalMode === 'edit' ? `Edit Kamar #${roomForm.id}` : 'Tambah Kamar Baru' }}
              </h3>
            </div>
            <button @click="closeRoomModal" class="w-7 h-7 rounded-lg flex items-center justify-center text-white/60 hover:text-white hover:bg-white/15 transition-all text-lg">×</button>
          </div>
          <div class="px-6 py-5 space-y-4">
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Nomor Kamar</label>
              <input v-model="roomForm.nomor" type="number" placeholder="e.g. 101"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Tipe Kamar</label>
              <select v-model="roomForm.tipe" class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 transition-all">
                <option v-for="t in roomTypes" :key="t.id" :value="String(t.id)">{{ t.id }} – {{ t.name }}</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Status</label>
              <select v-model="roomForm.status" class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 transition-all">
                <option value="tersedia">Tersedia</option>
                <option value="terisi">Terisi</option>
                <option value="kotor">Kotor</option>
                <option value="perbaikan">Perbaikan</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Lantai</label>
              <input v-model="roomForm.lantai" type="number" placeholder="1"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
          </div>
          <div class="px-6 py-4 bg-gray-50 border-t border-red-50 flex justify-end gap-3">
            <button @click="closeRoomModal" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition-colors">Batal</button>
            <button @click="saveRoom" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200"
                    style="background:linear-gradient(135deg,#b91c1c,#dc2626)">💾 Simpan</button>
          </div>
        </div>
      </div>
    </transition>

    <!-- ══ MODAL USER EDIT ══ -->
    <transition name="modal">
      <div v-if="showUserModal" class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(26,10,10,0.65);backdrop-filter:blur(5px)" @click.self="closeUserModal">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
          <div class="px-6 py-5 flex items-center justify-between" style="background:linear-gradient(90deg,#7f1d1d,#450a0a)">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center text-base" style="background:rgba(201,168,76,0.2)">👤</div>
              <h3 class="text-white font-bold text-lg" style="font-family:'Playfair Display',serif">Edit User</h3>
            </div>
            <button @click="closeUserModal" class="w-7 h-7 rounded-lg flex items-center justify-center text-white/60 hover:text-white hover:bg-white/15 transition-all text-lg">×</button>
          </div>
          <div class="px-6 py-5 space-y-4">
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Nama User</label>
              <input v-model="userForm.nama_user" type="text"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Email</label>
              <input v-model="userForm.email" type="email"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Role</label>
              <select v-model="userForm.role" class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 transition-all">
                <option value="resepsionis">Resepsionis</option>
              </select>
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Reset Password (opsional)</label>
              <input v-model="userForm.password_baru" type="password" placeholder="Kosongkan jika tidak diubah"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
          </div>
          <div class="px-6 py-4 bg-gray-50 border-t border-red-50 flex justify-end gap-3">
            <button @click="closeUserModal" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition-colors">Batal</button>
            <button @click="saveUser" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200"
                    style="background:linear-gradient(135deg,#b91c1c,#dc2626)">💾 Simpan</button>
          </div>
        </div>
      </div>
    </transition>

    <!-- ══ MODAL ROOM TYPE ══ -->
    <transition name="modal">
      <div v-if="showRoomTypeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(26,10,10,0.65);backdrop-filter:blur(5px)" @click.self="closeRoomTypeModal">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden">
          <div class="px-6 py-5 flex items-center justify-between" style="background:linear-gradient(90deg,#7f1d1d,#450a0a)">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg flex items-center justify-center text-base" style="background:rgba(201,168,76,0.2)">🏷️</div>
              <h3 class="text-white font-bold text-lg" style="font-family:'Playfair Display',serif">
                {{ roomTypeModalMode === 'edit' ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar' }}
              </h3>
            </div>
            <button @click="closeRoomTypeModal" class="w-7 h-7 rounded-lg flex items-center justify-center text-white/60 hover:text-white hover:bg-white/15 transition-all text-lg">×</button>
          </div>
          <div class="px-6 py-5 space-y-4">
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Nama Tipe <span class="text-red-500 normal-case font-normal">*wajib</span></label>
              <input v-model="roomTypeForm.name" type="text" placeholder="e.g. Deluxe"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Deskripsi</label>
              <textarea v-model="roomTypeForm.desc" rows="3" placeholder="Deskripsi singkat tipe kamar"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all resize-none"></textarea>
            </div>
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Harga / Malam (Rp)</label>
                <input v-model="roomTypeForm.price" type="number" min="0" placeholder="300000"
                       class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
              </div>
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Fasilitas</label>
              <input v-model="roomTypeForm.fasilitas" type="text" placeholder="e.g. AC, TV, WiFi, Kamar Mandi Dalam"
                     class="w-full px-4 py-2.5 rounded-xl border border-red-100 bg-red-50/50 text-sm outline-none focus:ring-2 focus:ring-red-300 focus:bg-white transition-all" />
            </div>
            <div>
              <label class="block text-[11px] font-bold tracking-widest uppercase text-red-900 mb-2">Foto Kamar</label>
              <div class="flex items-center gap-4">
                <div class="w-20 h-16 rounded-xl overflow-hidden border border-red-100 bg-red-50/50 flex items-center justify-center shrink-0">
                  <img v-if="roomTypeForm.foto_preview" :src="roomTypeForm.foto_preview" class="w-full h-full object-cover" />
                  <span v-else class="text-2xl">{{ getIconForType(roomTypeForm.name) }}</span>
                </div>
                <div>
                  <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold border border-red-200 text-red-600 bg-red-50 hover:bg-red-100 transition-colors">
                    🖼️ Pilih Foto
                    <input type="file" accept="image/*" class="hidden" @change="handleRoomTypeFotoChange" />
                  </label>
                  <p class="text-[10px] text-gray-400 mt-1">JPG, PNG maks. 2MB</p>
                </div>
              </div>
            </div>
          </div>
          <div class="px-6 py-4 bg-gray-50 border-t border-red-50 flex justify-end gap-3">
            <button @click="closeRoomTypeModal" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-red-700 border border-red-200 hover:bg-red-50 transition-colors">Batal</button>
            <button @click="saveRoomType" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200"
                    style="background:linear-gradient(135deg,#b91c1c,#dc2626)">💾 Simpan</button>
          </div>
        </div>
      </div>
    </transition>

  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, onUnmounted } from 'vue'

const BASE_URL = import.meta.env.VITE_API_URL ?? 'http://localhost:8000'

function _normalizeFoto(foto) {
  if (!foto) return null
  if (foto.startsWith('http://') || foto.startsWith('https://')) return foto
  if (foto.startsWith('/storage/')) return BASE_URL + foto
  if (foto.startsWith('storage/'))  return BASE_URL + '/' + foto
  return BASE_URL + '/storage/users/' + foto
}

// ── CURRENT USER ──────────────────────────────────────
const currentUser = ref({ name: 'Admin', initial: 'A', role: 'admin', foto: null, id: null, email: '' })

// ── ADMIN DROPDOWN ────────────────────────────────────
const showAdminDropdown = ref(false)
const adminDropdownRef  = ref(null)

function handleClickOutside(e) {
  if (adminDropdownRef.value && !adminDropdownRef.value.contains(e.target)) {
    showAdminDropdown.value = false
  }
}

function handleLogout() {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('token')
  localStorage.removeItem('current_user')
  window.location.href = '/'
}

// ── NAVIGATION ────────────────────────────────────────
const adminNavItems = [
  { key: 'dashboard',    label: 'Dashboard',            icon: '📊' },
  { key: 'rooms',        label: 'Room Management',      icon: '🚪' },
  { key: 'users',        label: 'User Management',      icon: '👥' },
  { key: 'room-types',   label: 'Room Type',            icon: '🏷️' },
  { key: 'laporan',      label: 'Laporan Pemesanan',    icon: '📋' },
]

const activePage   = ref('dashboard')
const searchQuery  = ref('')
const filterStatus = ref('')

const pageTitle = computed(() => {
  const found = adminNavItems.find(n => n.key === activePage.value)
  return found ? found.label : 'Dashboard'
})

// ══════════════════════════════════════════════════════
//  HELPER FETCH DENGAN AUTH TOKEN
// ══════════════════════════════════════════════════════
async function apiFetch(path, options = {}) {
  const token = localStorage.getItem('auth_token') ?? ''
  const res = await fetch(`${BASE_URL}${path}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
      ...(options.headers ?? {}),
    },
  })
  
  if (res.status === 401) {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('current_user')
    window.location.href = '/'
    throw new Error('Unauthorized')
  }
  
  const data = await res.json()
  
  if (!res.ok) {
    if (data.errors) {
      const errorMessages = Object.entries(data.errors)
        .map(([field, messages]) => `${field}: ${messages.join(', ')}`)
        .join('; ')
      throw new Error(errorMessages)
    }
    throw new Error(data.message || `HTTP ${res.status}: ${res.statusText}`)
  }
  
  return data
}

// ══════════════════════════════════════════════════════
//  FETCH PROFILE
// ══════════════════════════════════════════════════════
async function fetchProfile() {
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) return
    const stored = localStorage.getItem('current_user')
    if (stored) {
      const u = JSON.parse(stored)
      const userId = u.id_user ?? u.id ?? u.user_id ?? null
      currentUser.value = {
        name:    u.nama_user ?? u.name ?? 'Admin',
        initial: (u.nama_user ?? u.name ?? 'A')[0].toUpperCase(),
        role:    u.role ?? 'admin',
        foto:    _normalizeFoto(u.foto),
        id:      userId,
        email:   u.email ?? '',
      }
      resetProfileForm()
    }
    if (currentUser.value.id) {
      const data = await apiFetch(`/api/users/${currentUser.value.id}`)
      const profile = data.data ?? data
      currentUser.value = {
        name:    profile.nama_user ?? currentUser.value.name,
        initial: (profile.nama_user ?? currentUser.value.name)[0].toUpperCase(),
        role:    profile.role ?? currentUser.value.role,
        foto:    _normalizeFoto(profile.foto) ?? currentUser.value.foto,
        id:      profile.id_user ?? profile.id ?? currentUser.value.id,
        email:   profile.email ?? currentUser.value.email,
      }
      try {
        localStorage.setItem('current_user', JSON.stringify({
          id_user  : profile.id_user ?? profile.id ?? currentUser.value.id,
          nama_user: profile.nama_user ?? currentUser.value.name,
          email    : profile.email ?? currentUser.value.email,
          role     : profile.role ?? currentUser.value.role,
          foto     : profile.foto ?? null,
        }))
      } catch {}
      resetProfileForm()
    }
  } catch (err) {
    console.error('Gagal fetch profile:', err)
  }
}

// ══════════════════════════════════════════════════════
//  CEK LOGIN
// ══════════════════════════════════════════════════════
function isLoggedIn() {
  return !!localStorage.getItem('auth_token')
}

// ══════════════════════════════════════════════════════
//  STATS
// ══════════════════════════════════════════════════════
const stats = ref([
  { label: 'Total Kamar', value: 0, icon: '🏠', color: '#dc2626', bgLight: '#fee2e2', change: 'Total keseluruhan', changeColor: '#6b7280' },
  { label: 'Tersedia',    value: 0, icon: '✅', color: '#16a34a', bgLight: '#dcfce7', change: 'Siap dipesan', changeColor: '#16a34a' },
  { label: 'Terisi',      value: 0, icon: '👥', color: '#3b82f6', bgLight: '#dbeafe', change: 'Sedang ditempati', changeColor: '#3b82f6' },
  { label: 'Kotor',       value: 0, icon: '🧹', color: '#d97706', bgLight: '#fef3c7', change: 'Perlu dibersihkan', changeColor: '#d97706' },
  { label: 'Perbaikan',   value: 0, icon: '🔧', color: '#ca8a04', bgLight: '#fef9c3', change: 'Dalam perbaikan', changeColor: '#ca8a04' },
])

// ══════════════════════════════════════════════════════
//  ROOMS - HANYA MENGANDALKAN BACKEND
// ══════════════════════════════════════════════════════
const rooms = ref([])
let refreshInterval = null

// Hitung sisa waktu countdown
function getCountdownText(tersediaPada) {
  if (!tersediaPada) return ''
  const targetTime = new Date(tersediaPada)
  const now = new Date()
  const selisihMs = targetTime - now
  
  if (selisihMs <= 0) {
    return '✅ Tersedia sekarang'
  }
  
  const detikSisa = Math.ceil(selisihMs / 1000)
  if (detikSisa >= 60) {
    const menit = Math.floor(detikSisa / 60)
    const detik = detikSisa % 60
    return `⏳ ${menit}m ${detik}d lagi`
  }
  return `⏳ ${detikSisa} detik lagi`
}

async function fetchRooms() {
  try {
    // Panggil refresh-clean untuk update kamar kotor yang sudah lewat waktu
    try {
      await apiFetch('/api/kamar/refresh-clean', { method: 'POST' })
    } catch (err) {
      console.log('Refresh clean error:', err)
    }

    const response = await apiFetch('/api/kamar')
    const roomsData = response.success ? response.data : (Array.isArray(response) ? response : (response.data ?? []))
    
    rooms.value = roomsData.map(room => ({
      id: room.id_kamar,
      nomor: String(room.nomor_kamar),
      tipe: room.id_tipe_kamar,
      status: room.status_kamar,
      lantai: room.lantai ?? 1,
      tipeData: room.tipe_kamar,
      tersedia_pada: room.tersedia_pada ?? null,
      checked_in_at: room.checked_in_at ?? null,
    }))
    
    // Update stats
    if (rooms.value.length) {
      const tersedia   = rooms.value.filter(r => r.status === 'tersedia').length
      const terisi     = rooms.value.filter(r => r.status === 'terisi').length
      const kotor      = rooms.value.filter(r => r.status === 'kotor').length
      const perbaikan  = rooms.value.filter(r => r.status === 'perbaikan').length
      
      stats.value[0].value = rooms.value.length
      stats.value[1].value = tersedia
      stats.value[2].value = terisi
      stats.value[3].value = kotor
      stats.value[4].value = perbaikan
    }
  } catch (err) {
    console.error('Gagal fetch rooms:', err)
  }
}

const filteredRooms = computed(() =>
  rooms.value.filter(r => {
    const q = searchQuery.value.toLowerCase()
    const matchSearch = !q || (r.nomor ?? '').toLowerCase().includes(q) || String(r.id).includes(q)
    const matchStatus = !filterStatus.value || r.status === filterStatus.value
    return matchSearch && matchStatus
  })
)

const availableMapComputed = computed(() => {
  const map = {}
  rooms.value.forEach(r => {
    const tid = String(r.tipe)
    if (r.status === 'tersedia') {
      map[tid] = (map[tid] ?? 0) + 1
    }
  })
  return map
})

const showRoomModal = ref(false)
const roomModalMode = ref('add')
const roomForm      = ref({ id: null, nomor: '', tipe: '1', status: 'tersedia', lantai: 1 })

const toast = ref({ show: false, type: 'success', title: '', msg: '' })
let toastTimer = null
function showToast(type, title, msg) {
  if (toastTimer) clearTimeout(toastTimer)
  toast.value = { show: true, type, title, msg }
  toastTimer = setTimeout(() => { toast.value.show = false }, 3500)
}

const confirmRoom = ref({ show: false, id: null, nomor: '' })

function openRoomModal(mode, room = null) {
  roomModalMode.value = mode
  roomForm.value = mode === 'edit' && room ? { ...room } : { id: null, nomor: '', tipe: roomTypes.value[0]?.id ?? '1', status: 'tersedia', lantai: 1 }
  showRoomModal.value = true
}
function closeRoomModal() { showRoomModal.value = false }

async function saveRoom() {
  const nomorInt = parseInt(roomForm.value.nomor) || 0
  
  if (!nomorInt || nomorInt <= 0) {
    showToast('error', 'Validasi Gagal', 'Nomor kamar harus berupa angka positif')
    return
  }
  
  if (roomModalMode.value === 'add') {
    const exists = rooms.value.some(r => parseInt(r.nomor) === nomorInt)
    if (exists) {
      showToast('error', 'Validasi Gagal', `Nomor kamar ${nomorInt} sudah terdaftar!`)
      return
    }
  } else {
    const exists = rooms.value.some(r => parseInt(r.nomor) === nomorInt && r.id !== roomForm.value.id)
    if (exists) {
      showToast('error', 'Validasi Gagal', `Nomor kamar ${nomorInt} sudah digunakan kamar lain!`)
      return
    }
  }
  
  const payload = {
    nomor_kamar: nomorInt,
    id_tipe_kamar: parseInt(roomForm.value.tipe),
    status_kamar: roomForm.value.status,
    lantai: parseInt(roomForm.value.lantai) || 1,
  }
  
  try {
    if (roomModalMode.value === 'edit') {
      await apiFetch(`/api/kamar/${roomForm.value.id}`, { 
        method: 'PUT', 
        body: JSON.stringify(payload) 
      })
      showToast('success', 'Kamar Diperbarui', `Kamar ${nomorInt} berhasil diedit.`)
      if (payload.status_kamar === 'kotor') {
        showToast('info', 'Kamar Kotor', `Kamar ${nomorInt} akan tersedia kembali dalam 10 detik`)
      }
    } else {
      await apiFetch('/api/kamar', { 
        method: 'POST', 
        body: JSON.stringify(payload) 
      })
      showToast('success', 'Kamar Ditambahkan', `Kamar ${nomorInt} berhasil ditambahkan.`)
      if (payload.status_kamar === 'kotor') {
        showToast('info', 'Kamar Kotor', `Kamar ${nomorInt} akan tersedia kembali dalam 10 detik`)
      }
    }
    
    // Refresh data dari backend
    await fetchRooms()
    await fetchRoomTypes()
    
    closeRoomModal()
  } catch (err) {
    showToast('error', 'Gagal Menyimpan', err.message ?? 'Terjadi kesalahan saat menyimpan kamar.')
  }
}

function deleteRoom(id) {
  const room = rooms.value.find(r => r.id === id)
  confirmRoom.value = { show: true, id, nomor: room?.nomor ?? `#${id}` }
}

async function doDeleteRoom() {
  const { id, nomor } = confirmRoom.value
  confirmRoom.value.show = false
  try {
    await apiFetch(`/api/kamar/${id}`, { method: 'DELETE' })
    await fetchRooms()
    await fetchRoomTypes()
    showToast('success', 'Kamar Dihapus', `Kamar ${nomor} berhasil dihapus.`)
  } catch (err) {
    showToast('error', 'Gagal Menghapus', err.message ?? 'Terjadi kesalahan saat menghapus kamar.')
  }
}

// ══════════════════════════════════════════════════════
//  USERS
// ══════════════════════════════════════════════════════
const users = ref([])

async function fetchUsers() {
  try {
    const data = await apiFetch('/api/users')
    const raw = Array.isArray(data) ? data : (data.data ?? data.users ?? [])
    users.value = raw
      .filter(u => u.role !== 'admin')
      .map(u => ({
        id:        u.id_user,
        name:      u.nama_user,
        nama_user: u.nama_user,
        email:     u.email,
        role:      u.role,
        foto:      u.foto ?? null,
      }))
  } catch (err) {
    console.error('Gagal fetch users:', err)
    users.value = []
  }
}

const filteredUsers = computed(() => {
  const q = searchQuery.value.toLowerCase()
  const resepsionis = users.value.filter(u => u.role === 'resepsionis')
  return !q ? resepsionis : resepsionis.filter(u =>
    (u.name ?? '').toLowerCase().includes(q) ||
    (u.email ?? '').toLowerCase().includes(q) ||
    (u.role  ?? '').toLowerCase().includes(q)
  )
})

const resepsionisList = computed(() => users.value.filter(u => u.role === 'resepsionis'))

const showUserModal = ref(false)
const userForm      = ref({ id: null, nama_user: '', email: '', role: 'resepsionis', password_baru: '' })

function openUserModal(user) {
  userForm.value = { id: user.id, nama_user: user.nama_user ?? user.name, email: user.email, role: user.role, password_baru: '' }
  showUserModal.value = true
}
function closeUserModal() { showUserModal.value = false }

async function saveUser() {
  const payload = {
    nama_user: userForm.value.nama_user,
    email:     userForm.value.email,
    role:      userForm.value.role,
    ...(userForm.value.password_baru ? { password: userForm.value.password_baru } : {}),
  }
  try {
    await apiFetch(`/api/users/${userForm.value.id}`, { method: 'PUT', body: JSON.stringify(payload) })
    const idx = users.value.findIndex(u => u.id === userForm.value.id)
    if (idx !== -1) {
      users.value[idx] = { ...users.value[idx], name: payload.nama_user, nama_user: payload.nama_user, email: payload.email, role: payload.role }
    }
    closeUserModal()
    showToast('success', 'User Diperbarui', `Data ${payload.nama_user} berhasil diperbarui.`)
  } catch (err) {
    showToast('error', 'Gagal', 'Gagal menyimpan user: ' + (err.message ?? 'Terjadi kesalahan'))
  }
}

async function deleteUser(id) {
  if (!confirm(`Hapus user #${id}?`)) return
  try {
    await apiFetch(`/api/users/${id}`, { method: 'DELETE' })
    users.value = users.value.filter(u => u.id !== id)
    showToast('success', 'User Dihapus', `User #${id} berhasil dihapus.`)
  } catch (err) {
    showToast('error', 'Gagal', 'Gagal menghapus user: ' + (err.message ?? 'Terjadi kesalahan'))
  }
}

// ══════════════════════════════════════════════════════
//  ROOM TYPES
// ══════════════════════════════════════════════════════
const roomTypes        = ref([])
const roomTypesLoading = ref(false)

async function fetchRoomTypes() {
  roomTypesLoading.value = true
  try {
    const response = await apiFetch('/api/tipe-kamar')
    const data = response.success ? response.data : (Array.isArray(response) ? response : (response.data ?? []))
    const countMap = {}
    const availMap = {}
    rooms.value.forEach(r => {
      const tid = String(r.tipe)
      countMap[tid] = (countMap[tid] ?? 0) + 1
      if (r.status === 'tersedia') {
        availMap[tid] = (availMap[tid] ?? 0) + 1
      }
    })
    roomTypes.value = data.map(t => ({
      id:        t.id_tipe_kamar,
      name:      t.nama_tipe_kamar ?? `Tipe ${t.id_tipe_kamar}`,
      desc:      t.deskripsi ?? '',
      price:     t.harga ?? 0,
      fasilitas: t.fasilitas_tipe ?? '',
      stok:      availMap[String(t.id_tipe_kamar)] ?? 0,
      foto:      t.foto ?? null,
      count:     countMap[String(t.id_tipe_kamar)] ?? (t.kamars?.length ?? 0),
    }))
  } catch (err) {
    console.error('Gagal fetch room types:', err)
    roomTypes.value = [
      { id: 1, name: 'Standar', desc: 'Kamar nyaman untuk tamu individu',       price: 300000,  fasilitas: 'AC, TV',                          stok: 10, count: 0 },
      { id: 2, name: 'Deluxe',  desc: 'Kamar premium dengan view kota',          price: 650000,  fasilitas: 'AC, TV, WiFi, Mini Bar',           stok: 8,  count: 0 },
      { id: 3, name: 'Suite',   desc: 'Kamar eksklusif dengan fasilitas lengkap',price: 1200000, fasilitas: 'AC, TV, WiFi, Mini Bar, Jacuzzi',  stok: 5,  count: 0 },
    ]
  } finally {
    roomTypesLoading.value = false
  }
}

function getIconForType(typeName) {
  const icons = { 'Standar': '🛏️', 'Deluxe': '🛎️', 'Suite': '👑', 'Presidential': '🏆', 'Family': '👨‍👩‍👧‍👦' }
  return icons[typeName] || '🏨'
}

function normalizeFotoTipe(foto) {
  if (!foto) return null
  if (foto.startsWith('http://') || foto.startsWith('https://')) return foto
  if (foto.startsWith('/storage/')) return BASE_URL + foto
  return `${BASE_URL}/storage/${foto}`
}

function handleRoomTypeFotoChange(e) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) {
    showToast('error', 'File Terlalu Besar', 'Ukuran foto maks. 2MB.')
    return
  }
  roomTypeForm.value.foto_file = file
  const reader = new FileReader()
  reader.onload = ev => { roomTypeForm.value.foto_preview = ev.target.result }
  reader.readAsDataURL(file)
}

function formatNumber(val) {
  return Number(val ?? 0).toLocaleString('id-ID')
}

const showRoomTypeModal = ref(false)
const roomTypeModalMode = ref('add')
const roomTypeForm = ref({ id: null, name: '', desc: '', price: '', fasilitas: '', stok: '', foto: null, foto_file: null, foto_preview: null })

function openRoomTypeModal(mode, type = null) {
  roomTypeModalMode.value = mode
  if (mode === 'edit' && type) {
    roomTypeForm.value = { id: type.id, name: type.name, desc: type.desc ?? '', price: String(type.price ?? ''), fasilitas: type.fasilitas ?? '', stok: String(type.stok ?? ''), foto: type.foto ?? null, foto_file: null, foto_preview: type.foto ? normalizeFotoTipe(type.foto) : null }
  } else {
    roomTypeForm.value = { id: null, name: '', desc: '', price: '', fasilitas: '', stok: '', foto: null, foto_file: null, foto_preview: null }
  }
  showRoomTypeModal.value = true
}
function closeRoomTypeModal() { showRoomTypeModal.value = false }

async function saveRoomType() {
  if (!roomTypeForm.value.name?.trim()) { showToast('error', 'Validasi Gagal', 'Nama tipe kamar wajib diisi'); return }
  const priceNum = parseInt(roomTypeForm.value.price) || 0
  const stokNum = roomTypeModalMode.value === 'edit' && roomTypeForm.value.id
    ? (availableMapComputed.value[String(roomTypeForm.value.id)] ?? 0)
    : 0

  const fd = new FormData()
  fd.append('nama_tipe_kamar', roomTypeForm.value.name.trim())
  fd.append('deskripsi',       roomTypeForm.value.desc ?? '')
  fd.append('harga',           priceNum)
  fd.append('fasilitas_tipe',  roomTypeForm.value.fasilitas ?? '')
  fd.append('stok',            stokNum)
  if (roomTypeForm.value.foto_file) {
    fd.append('foto', roomTypeForm.value.foto_file)
  }

  const token = localStorage.getItem('auth_token') ?? ''
  const headers = { 'Accept': 'application/json', ...(token ? { Authorization: `Bearer ${token}` } : {}) }

  try {
    if (roomTypeModalMode.value === 'edit') {
      fd.append('_method', 'PUT')
      const res = await fetch(`${BASE_URL}/api/tipe-kamar/${roomTypeForm.value.id}`, { method: 'POST', headers, body: fd })
      const result = await res.json()
      if (!res.ok) {
        const errDetail = result.errors ? Object.values(result.errors).flat().join(', ') : (result.message ?? `HTTP ${res.status}`)
        throw new Error(errDetail)
      }
      const updated = result.data ?? result
      const idx = roomTypes.value.findIndex(t => t.id === roomTypeForm.value.id)
      if (idx !== -1) {
        const newStokEdit = roomTypes.value[idx]?.stok ?? 0
        roomTypes.value[idx] = { ...roomTypes.value[idx], name: roomTypeForm.value.name, desc: roomTypeForm.value.desc, price: priceNum, fasilitas: roomTypeForm.value.fasilitas, stok: newStokEdit, foto: updated.foto ?? roomTypes.value[idx].foto }
      }
    } else {
      const res = await fetch(`${BASE_URL}/api/tipe-kamar`, { method: 'POST', headers, body: fd })
      const result  = await res.json()
      if (!res.ok) {
        const errDetail = result.errors ? Object.values(result.errors).flat().join(', ') : (result.message ?? `HTTP ${res.status}`)
        throw new Error(errDetail)
      }
      const newType = result.data ?? result
      roomTypes.value.push({
        id:        newType.id_tipe_kamar ?? newType.id ?? Date.now(),
        name:      newType.nama_tipe_kamar ?? roomTypeForm.value.name,
        desc:      newType.deskripsi ?? roomTypeForm.value.desc ?? '',
        price:     newType.harga ?? priceNum,
        fasilitas: newType.fasilitas_tipe ?? roomTypeForm.value.fasilitas ?? '',
        stok:      0,
        foto:      newType.foto ?? null,
        count:     0,
      })
    }
    closeRoomTypeModal()
    showToast('success', roomTypeModalMode.value === 'edit' ? 'Tipe Diperbarui' : 'Tipe Ditambahkan', `Tipe "${roomTypeForm.value.name}" berhasil disimpan.`)
    await fetchRooms()
  } catch (err) {
    showToast('error', 'Gagal Menyimpan', err.message ?? 'Terjadi kesalahan saat menyimpan tipe kamar.')
  }
}

async function deleteRoomType(id) {
  const typeRooms = rooms.value.filter(r => String(r.tipe) === String(id))
  if (typeRooms.length > 0) {
    if (!confirm(`Tipe ini masih digunakan oleh ${typeRooms.length} kamar. Hapus tipe akan memengaruhi kamar-kamar tersebut. Lanjutkan?`)) return
  } else {
    if (!confirm(`Hapus tipe kamar #${id}? Tindakan ini tidak dapat dibatalkan.`)) return
  }
  try {
    await apiFetch(`/api/tipe-kamar/${id}`, { method: 'DELETE' })
    roomTypes.value = roomTypes.value.filter(t => t.id !== id)
    showToast('success', 'Tipe Dihapus', 'Tipe kamar berhasil dihapus.')
    await fetchRooms()
  } catch (err) {
    showToast('error', 'Gagal Menghapus', err.message ?? 'Terjadi kesalahan saat menghapus tipe kamar.')
  }
}

// ══════════════════════════════════════════════════════
//  LAPORAN PEMESANAN HOTEL
// ══════════════════════════════════════════════════════
const laporanFilter = ref({ bulan: '', tahun: '', resepsionisId: '' })
const laporanData = ref([])
const laporanLoading = ref(false)
const laporanCurrentPage = ref(1)
const laporanItemsPerPage = ref(10)

const currentYear = new Date().getFullYear()
const tahunOptions = computed(() => {
  const years = []
  for (let i = currentYear - 5; i <= currentYear + 2; i++) {
    years.push(i)
  }
  return years
})

const laporanDataFiltered = computed(() => {
  let data = [...laporanData.value]
  
  if (laporanFilter.value.bulan) {
    data = data.filter(item => {
      const date = new Date(item.tanggal)
      const month = (date.getMonth() + 1).toString().padStart(2, '0')
      return month === laporanFilter.value.bulan
    })
  }
  
  if (laporanFilter.value.tahun) {
    data = data.filter(item => {
      const date = new Date(item.tanggal)
      return date.getFullYear() === parseInt(laporanFilter.value.tahun)
    })
  }
  
  if (laporanFilter.value.resepsionisId) {
    data = data.filter(item => item.id_resepsionis === parseInt(laporanFilter.value.resepsionisId))
  }
  
  data.sort((a, b) => new Date(b.tanggal) - new Date(a.tanggal))
  
  return data
})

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

function resetLaporanFilter() {
  laporanFilter.value = { bulan: '', tahun: '', resepsionisId: '' }
  generateLaporan()
}

const laporanSummary = computed(() => {
  const data = laporanDataFiltered.value
  const totalPendapatan = data.reduce((sum, item) => sum + (item.totalHarga || 0), 0)
  const totalDenda = data.reduce((sum, item) => sum + (item.denda || 0), 0)
  const totalTransaksi = data.length
  const menungguKonfirmasi = data.filter(item => item.status_pemesanan === 'Menunggu Konfirmasi' || item.status_pemesanan === 'baru').length
  
  const today = new Date().toISOString().split('T')[0]
  const checkinHariIni = data.filter(item => item.checkin === today && item.status_pemesanan !== 'dibatalkan' && item.status_pemesanan !== 'check_out').length
  const checkoutHariIni = data.filter(item => item.checkout === today && item.status_pemesanan === 'check_out').length
  
  return {
    totalPendapatan,
    totalDenda,
    grandTotal: totalPendapatan + totalDenda,
    totalTransaksi,
    menungguKonfirmasi,
    checkinHariIni,
    checkoutHariIni
  }
})

function formatTanggalIndo(tanggal) {
  if (!tanggal) return '-'
  const date = new Date(tanggal)
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
  return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`
}

function formatTanggalShort(tanggal) {
  if (!tanggal) return '-'
  const date = new Date(tanggal)
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
  return `${date.getDate()} ${months[date.getMonth()]}`
}

function formatRupiah(val) {
  if (!val && val !== 0) return 'Rp -'
  return 'Rp ' + Number(val).toLocaleString('id-ID')
}

async function generateLaporan() {
  laporanLoading.value = true
  laporanData.value = []
  
  try {
    const token = localStorage.getItem('auth_token')
    if (!token) throw new Error('Token tidak ditemukan')
    
    const res = await fetch(`${BASE_URL}/api/pemesanan`, {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json'
      }
    })
    
    if (res.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('current_user')
      window.location.href = '/'
      return
    }
    
    if (!res.ok) throw new Error('Gagal memuat data')
    
    const json = await res.json()
    const allReservations = json.data ?? []
    
    const userMap = {}
    users.value.forEach(u => {
      userMap[u.id] = u.nama_user || u.name
    })
    
    const tipeKamarMap = {}
    roomTypes.value.forEach(t => {
      tipeKamarMap[t.id] = t.name
    })
    
    laporanData.value = allReservations.map(r => {
      const jamCheckoutAktual = r.jam_checkout_aktual || null
      let jamTerlambatValue = r.jam_terlambat || 0
      let dendaValue = r.denda || 0
      
      let jamTerlambat = jamTerlambatValue
      let denda = dendaValue
      
      if (jamTerlambatValue === 0 && jamCheckoutAktual && r.tgl_check_out && r.status_pemesanan === 'check_out') {
        const batasCheckout = new Date(`${r.tgl_check_out}T12:00:00`)
        const [jamStr, menitStr] = jamCheckoutAktual.split(':')
        const jam = parseInt(jamStr)
        const menit = parseInt(menitStr) || 0
        const totalMenitLewat = (jam - 12) * 60 + menit
        if (totalMenitLewat > 0) {
          jamTerlambat = Math.ceil(totalMenitLewat / 60)
          denda = jamTerlambat * 50000
        }
      }
      
      let status = r.status_pemesanan
      if (status === 'baru') status = 'Baru'
      else if (status === 'Menunggu Konfirmasi') status = 'Menunggu Konfirmasi'
      else if (status === 'Dikonfirmasi') status = 'Dikonfirmasi'
      else if (status === 'Dibayar') status = 'Dibayar'
      else if (status === 'check_in') status = 'Check-in'
      else if (status === 'check_out') status = 'Check-out'
      else if (status === 'dibatalkan') status = 'Dibatalkan'
      
      return {
        id: r.id_pemesanan,
        noPemesanan: r.nomor_pemesanan ?? `INV${r.id_pemesanan}`,
        tanggal: r.tgl_pemesanan || r.created_at || r.tgl_check_in,
        namaTamu: r.nama_pemesan ?? '-',
        tipeKamar: tipeKamarMap[r.id_tipe_kamar] || r.nama_tipe_kamar || `Tipe ${r.id_tipe_kamar}`,
        nomorKamar: r.nomor_kamar || '-',
        checkin: r.tgl_check_in,
        checkout: r.tgl_check_out,
        jamCheckout: jamCheckoutAktual,
        jamTerlambat: jamTerlambat,
        totalHarga: r.total_harga ?? 0,
        denda: denda,
        grandTotal: (r.total_harga ?? 0) + denda,
        status: status,
        status_pemesanan: r.status_pemesanan,
        id_resepsionis: r.id_user ?? null,
        resepsionis: r.id_user ? (userMap[r.id_user] || '-') : '-'
      }
    })
    
    laporanCurrentPage.value = 1
    
    if (laporanData.value.length === 0) {
      showToast('info', 'Info', 'Tidak ada data pemesanan.')
    } else {
      showToast('success', 'Sukses', `${laporanData.value.length} data pemesanan ditemukan.`)
    }
    
  } catch (err) {
    console.error('Gagal generate laporan:', err)
    showToast('error', 'Gagal', err.message ?? 'Terjadi kesalahan saat memuat laporan.')
  } finally {
    laporanLoading.value = false
  }
}

function downloadLaporan() {
  if (laporanDataFiltered.value.length === 0) {
    showToast('error', 'Gagal', 'Tidak ada data untuk diunduh. Generate laporan terlebih dahulu.')
    return
  }
  
  const header = ['NO. PEMESANAN', 'TANGGAL', 'NAMA TAMU', 'TIPE KAMAR', 'NOMOR KAMAR', 'CHECK-IN', 'CHECK-OUT', 'JAM CHECKOUT', 'TOTAL HARGA', 'JAM TERLAMBAT', 'DENDA', 'GRAND TOTAL', 'RESEPSIONIS']
  const rows = laporanDataFiltered.value.map(item => [
    item.noPemesanan,
    formatTanggalIndo(item.tanggal),
    item.namaTamu,
    item.tipeKamar,
    item.nomorKamar || '-',
    item.checkin,
    item.checkout,
    item.jamCheckout || '-',
    item.totalHarga,
    item.jamTerlambat > 0 ? `${item.jamTerlambat} jam` : '-',
    item.denda > 0 ? item.denda : '-',
    item.grandTotal,
    item.resepsionis || '-'
  ])
  
  const summaryRows = [
    [],
    ['TOTAL', '', '', '', '', '', '', '', laporanSummary.value.totalPendapatan, '', '', '', '']
  ]
  
  const allRows = [header, ...rows, ...summaryRows]
  const csv = allRows.map(row => 
    row.map(cell => `"${String(cell).replace(/"/g, '""')}"`).join(',')
  ).join('\n')
  
  const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  const dateStr = new Date().toISOString().slice(0, 10)
  a.href = url
  a.download = `laporan-pemesanan-${dateStr}.csv`
  a.click()
  URL.revokeObjectURL(url)
  
  showToast('success', 'Berhasil', 'Laporan berhasil diunduh.')
}

// ══════════════════════════════════════════════════════
//  PROFIL ADMIN
// ══════════════════════════════════════════════════════
const profileForm = ref({
  nama_user: '', email: '', foto_preview: null, foto_file: null,
  password_lama: '', password_baru: '', password_konfirm: '',
})
const showPass     = ref({ lama: false, baru: false, konfirm: false })
const profileAlert = ref({ show: false, type: 'success', msg: '' })
const profileSaving = ref(false)

function resetProfileForm() {
  profileForm.value = {
    nama_user    : currentUser.value.name,
    email        : currentUser.value.email ?? '',
    foto_preview : currentUser.value.foto  ?? null,
    foto_file    : null,
    password_lama: '', password_baru: '', password_konfirm: '',
  }
  profileAlert.value.show = false
}

function handleFotoChange(e) {
  const file = e.target.files[0]
  if (!file) return
  profileForm.value.foto_file = file
  const reader = new FileReader()
  reader.onload = ev => { profileForm.value.foto_preview = ev.target.result }
  reader.readAsDataURL(file)
}

async function saveProfile() {
  if (profileForm.value.password_baru) {
    if (profileForm.value.password_baru !== profileForm.value.password_konfirm) {
      profileAlert.value = { show: true, type: 'error', msg: 'Konfirmasi password tidak cocok.' }
      return
    }
    if (profileForm.value.password_baru.length < 8) {
      profileAlert.value = { show: true, type: 'error', msg: 'Password baru minimal 8 karakter.' }
      return
    }
    if (!profileForm.value.password_lama) {
      profileAlert.value = { show: true, type: 'error', msg: 'Masukkan password lama terlebih dahulu.' }
      return
    }
  }

  if (!currentUser.value.id) {
    profileAlert.value = { show: true, type: 'error', msg: 'User ID tidak ditemukan. Silakan login ulang.' }
    return
  }

  profileSaving.value = true
  profileAlert.value.show = false

  try {
    const token = localStorage.getItem('auth_token') ?? ''

    const formData = new FormData()
    formData.append('_method', 'PUT')
    formData.append('nama_user', profileForm.value.nama_user)
    formData.append('email', profileForm.value.email)

    if (profileForm.value.password_baru) {
      formData.append('password_lama', profileForm.value.password_lama)
      formData.append('password', profileForm.value.password_baru)
    }

    if (profileForm.value.foto_file) {
      formData.append('foto_file', profileForm.value.foto_file)
    }

    const res = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
      },
      body: formData,
    })

    if (res.status === 401) {
      localStorage.removeItem('auth_token')
      localStorage.removeItem('current_user')
      window.location.href = '/'
      return
    }

    const result = await res.json()

    if (!res.ok) {
      const errMsg = result.message ?? result.errors ? JSON.stringify(result.errors) : `HTTP ${res.status}`
      throw new Error(errMsg)
    }

    const updated = result.data ?? result

    currentUser.value.name    = updated.nama_user ?? profileForm.value.nama_user
    currentUser.value.initial = (updated.nama_user ?? profileForm.value.nama_user)[0].toUpperCase()
    currentUser.value.email   = updated.email ?? profileForm.value.email

    if (updated.foto) {
      const fotoUrl = _normalizeFoto(updated.foto)
      currentUser.value.foto        = fotoUrl
      profileForm.value.foto_preview = fotoUrl
    }

    try {
      const stored = localStorage.getItem('current_user')
      const u = stored ? JSON.parse(stored) : {}
      u.nama_user = updated.nama_user ?? profileForm.value.nama_user
      u.email     = updated.email ?? profileForm.value.email
      if (updated.foto) u.foto = updated.foto
      u.id_user   = currentUser.value.id
      localStorage.setItem('current_user', JSON.stringify(u))
    } catch {}

    profileForm.value.password_lama    = ''
    profileForm.value.password_baru    = ''
    profileForm.value.password_konfirm = ''
    profileForm.value.foto_file        = null

    profileAlert.value = { show: true, type: 'success', msg: 'Profil berhasil diperbarui!' }
    setTimeout(() => { profileAlert.value.show = false }, 3000)

    await fetchUsers()
  } catch (err) {
    console.error('Gagal save profile:', err)
    profileAlert.value = { show: true, type: 'error', msg: err.message ?? 'Gagal menyimpan profil.' }
  } finally {
    profileSaving.value = false
  }
}

// ══════════════════════════════════════════════════════
//  BADGE HELPERS
// ══════════════════════════════════════════════════════
function tipeBadgeClass(tipe) {
  const types = { '1': 'bg-blue-100 text-blue-700', '2': 'bg-green-100 text-green-700', '3': 'bg-yellow-100 text-yellow-700' }
  return types[String(tipe)] || 'bg-gray-100 text-gray-600'
}

function tipeName(tipe) {
  const rt = roomTypes.value.find(t => String(t.id) === String(tipe))
  return rt ? rt.name : `Tipe ${tipe}`
}

function statusBadgeClass(status) {
  const statuses = { 
    tersedia: 'bg-green-100 text-green-700', 
    terisi: 'bg-blue-100 text-blue-700',
    kotor: 'bg-amber-100 text-amber-700', 
    perbaikan: 'bg-yellow-100 text-yellow-700' 
  }
  return statuses[status] || 'bg-gray-100 text-gray-600'
}

function statusDotClass(status) {
  const dots = { 
    tersedia: 'bg-green-500', 
    terisi: 'bg-blue-500',
    kotor: 'bg-amber-500', 
    perbaikan: 'bg-yellow-500' 
  }
  return dots[status] || 'bg-gray-400'
}

function statusName(status) {
  const names = {
    tersedia: '✅ Tersedia',
    terisi: '👥 Terisi',
    kotor: '🧹 Kotor',
    perbaikan: '🔧 Perbaikan'
  }
  return names[status] || status
}

// ══════════════════════════════════════════════════════
//  MOUNT & CLEANUP
// ══════════════════════════════════════════════════════
onMounted(async () => {
  if (!isLoggedIn()) { window.location.href = '/'; return }
  const stored = localStorage.getItem('current_user')
  const role = stored ? (JSON.parse(stored).role ?? '') : ''
  if (role !== 'admin') { window.location.href = '/'; return }
  
  await Promise.allSettled([fetchUsers(), fetchRooms(), fetchRoomTypes(), fetchProfile()])
  document.addEventListener('click', handleClickOutside)
  
  // Auto-refresh setiap 5 detik (cukup untuk update countdown)
  refreshInterval = setInterval(() => {
    fetchRooms()
  }, 5000)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
  if (refreshInterval) clearInterval(refreshInterval)
})

onUnmounted(() => {
  if (refreshInterval) clearInterval(refreshInterval)
})
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=DM+Sans:wght@300;400;500;600&display=swap');
* { font-family: 'DM Sans', sans-serif; }
.modal-enter-active, .modal-leave-active { transition: opacity 0.25s ease; }
.dropdown-fade-enter-active, .dropdown-fade-leave-active { transition: opacity 0.15s ease, transform 0.15s ease; }
.dropdown-fade-enter-from, .dropdown-fade-leave-to { opacity: 0; transform: translateY(-6px); }
.modal-enter-from, .modal-leave-to { opacity: 0; }
.toast-enter-active { transition: all 0.35s cubic-bezier(0.34,1.56,0.64,1); }
.toast-leave-active { transition: all 0.25s ease; }
.toast-enter-from { opacity: 0; transform: translateY(20px) scale(0.95); }
.toast-leave-to { opacity: 0; transform: translateY(10px) scale(0.97); }
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-thumb { background: #fca5a5; border-radius: 10px; }
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.6; }
}
.animate-pulse {
  animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>