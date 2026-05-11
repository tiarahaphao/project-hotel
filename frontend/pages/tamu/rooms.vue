<template>
  <div class="min-h-screen font-sans" style="background:#faf6f1">
    <!-- Navbar (sama dengan tamu.vue) -->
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
        <button class="md:hidden" style="color:#7f1d1d" @click="mobileMenu = !mobileMenu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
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
    <section class="py-16 px-6 relative overflow-hidden" style="background:linear-gradient(135deg,#3b1a0e 0%,#7f1d1d 50%,#92400e 100%)">
      <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(circle at 20% 80%, #c9a84c 0%, transparent 50%), radial-gradient(circle at 80% 20%, #fbbf24 0%, transparent 50%)"></div>
      <div class="relative max-w-4xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase font-semibold mb-3" style="color:#c9a84c">Our Collection</p>
        <h1 class="text-3xl md:text-5xl font-bold text-white mb-4 leading-tight" style="font-family:'Playfair Display',serif">
          Explore Our Rooms
        </h1>
        <p class="text-base md:text-lg" style="color:#e8c9a0">
          Discover comfort, luxury, and unforgettable experiences
        </p>
      </div>
    </section>

    <!-- Filter & Search -->
    <section class="max-w-7xl mx-auto px-6 py-8">
      <div class="flex flex-col md:flex-row gap-6 items-center justify-between">
        <!-- Search Bar -->
        <div class="flex-1 w-full">
          <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4" style="color:#a07850" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="10" cy="10" r="7" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6" />
            </svg>
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by room name or type..."
              class="w-full pl-11 pr-4 py-3 rounded-xl text-sm outline-none transition-all"
              style="border:1px solid #e8ddd0;background:#fff;color:#3b1a0e"
              @focus="$event.target.style.borderColor='#b91c1c';$event.target.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
              @blur="$event.target.style.borderColor='#e8ddd0';$event.target.style.boxShadow='none'"
            />
          </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex gap-2 flex-wrap">
          <button
            v-for="filter in filters"
            :key="filter"
            @click="activeFilter = filter"
            :style="activeFilter === filter
              ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff;border-color:transparent;box-shadow:0 4px 12px rgba(127,29,29,0.3)'
              : 'background:#fff;color:#7a5c44;border-color:#e8ddd0'"
            class="px-5 py-2 rounded-full text-sm font-medium border transition-all duration-200 hover:border-red-300"
          >
            {{ filter }}
          </button>
        </div>

        <!-- Sort -->
        <div class="relative">
          <select
            v-model="sortBy"
            class="px-4 py-2 rounded-xl text-sm outline-none cursor-pointer appearance-none pr-10"
            style="border:1px solid #e8ddd0;background:#fff;color:#3b1a0e"
            @focus="$event.target.style.borderColor='#b91c1c'"
            @blur="$event.target.style.borderColor='#e8ddd0'"
          >
            <option value="default">Sort by: Default</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
            <option value="rating">Rating</option>
          </select>
          <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 pointer-events-none" style="color:#a07850" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
      </div>

      <!-- Stats -->
      <div class="flex justify-between items-center mt-6 pt-4 border-t" style="border-color:#e8ddd0">
        <p class="text-sm font-semibold" style="color:#a07850">
          Showing <span class="text-red-700">{{ filteredAndSortedRooms.length }}</span> of {{ rooms.length }} rooms
        </p>
        <button
          @click="resetFilters"
          class="text-xs font-medium transition-colors duration-200 flex items-center gap-1"
          style="color:#7f1d1d"
        >
          <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Reset Filters
        </button>
      </div>
    </section>

    <!-- Room Cards Grid -->
    <section class="max-w-7xl mx-auto px-6 pb-20">
      <div v-if="loading" class="text-center py-20">
        <div class="inline-block w-10 h-10 border-4 border-red-200 border-t-red-600 rounded-full animate-spin"></div>
        <p class="mt-4 text-sm" style="color:#a07850">Loading rooms...</p>
      </div>
      
      <div v-else-if="filteredAndSortedRooms.length === 0" class="text-center py-20" style="color:#a07850">
        <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.75h16.5M3.75 14.25h16.5M12 4.5v15m-7.5-15h15a2.25 2.25 0 012.25 2.25v10.5A2.25 2.25 0 0119.5 19.5h-15a2.25 2.25 0 01-2.25-2.25V6.75A2.25 2.25 0 014.5 4.5z" />
        </svg>
        <p class="text-sm font-semibold">No rooms found matching your criteria.</p>
        <button
          @click="resetFilters"
          class="mt-4 px-6 py-2 rounded-xl text-sm font-semibold text-white transition-all duration-200"
          style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)"
        >
          Clear Filters
        </button>
      </div>

      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="room in filteredAndSortedRooms"
          :key="room.id"
          class="rounded-2xl overflow-hidden group transition-all duration-300 hover:-translate-y-1 cursor-pointer"
          style="background:#fff;border:1px solid #e8ddd0;box-shadow:0 2px 10px rgba(59,26,14,0.06)"
          @mouseover="$event.currentTarget.style.boxShadow='0 12px 40px rgba(127,29,29,0.15)'"
          @mouseleave="$event.currentTarget.style.boxShadow='0 2px 10px rgba(59,26,14,0.06)'"
          @click="viewRoomDetail(room)"
        >
          <!-- Room Image -->
          <div class="relative overflow-hidden h-56">
            <img
              :src="room.image"
              :alt="room.name"
              class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            />
            <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(59,26,14,0.4) 0%,transparent 60%)"></div>
            
            <!-- Type Badge -->
            <span
              :style="room.type === 'Deluxe'
                ? 'background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e'
                : room.type === 'Suite'
                ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff'
                : 'background:rgba(255,255,255,0.92);color:#7a5c44'"
              class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-bold shadow-md z-10"
            >
              {{ room.type }}
            </span>

            <!-- Wishlist Button -->
            <button
              @click.stop="toggleWishlist(room.id)"
              class="absolute top-3 right-3 w-8 h-8 rounded-full flex items-center justify-center transition-all duration-200 z-10"
              style="background:rgba(255,255,255,0.85)"
              @mouseover="$event.currentTarget.style.background='#fff'"
              @mouseleave="$event.currentTarget.style.background='rgba(255,255,255,0.85)'"
            >
              <svg
                :style="wishlist.includes(room.id) ? 'color:#b91c1c;fill:#b91c1c' : 'color:#a07850;fill:none'"
                class="w-4 h-4"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
              </svg>
            </button>

            <!-- Quick View Overlay -->
            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
              <span class="px-4 py-2 rounded-full text-sm font-semibold bg-white/90 text-red-700">
                Quick View
              </span>
            </div>
          </div>

          <!-- Card Body -->
          <div class="p-5">
            <div class="flex items-start justify-between mb-1">
              <h3 class="font-bold text-lg leading-tight" style="color:#3b1a0e;font-family:'Playfair Display',serif">{{ room.name }}</h3>
              <div class="flex items-center gap-1 shrink-0 ml-2">
                <svg class="w-4 h-4" style="color:#c9a84c;fill:#c9a84c" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                <span class="text-xs font-bold" style="color:#7a5c44">{{ room.rating }}</span>
              </div>
            </div>
            <p class="text-xs mb-3" style="color:#a07850">{{ room.bed }} · {{ room.size }} · Floor {{ room.lantai }}</p>

            <!-- Facilities -->
            <div class="flex flex-wrap gap-2 mb-4">
              <span
                v-for="fac in room.facilities.slice(0, 4)"
                :key="fac.label"
                class="flex items-center gap-1 text-xs px-2 py-1 rounded-lg"
                style="background:#faf6f1;color:#7a5c44;border:1px solid #e8ddd0"
              >
                <span v-if="fac.icon" v-html="fac.icon" class="w-3 h-3 shrink-0"></span>
                {{ fac.label }}
              </span>
              <span v-if="room.facilities.length > 4" class="text-xs px-2 py-1 rounded-lg" style="background:#faf6f1;color:#a07850">
                +{{ room.facilities.length - 4 }}
              </span>
            </div>

            <!-- Price & Availability -->
            <div class="flex items-center justify-between pt-3" style="border-top:1px solid #e8ddd0">
              <div>
                <p class="text-xl font-bold" style="color:#3b1a0e;font-family:'Playfair Display',serif">
                  {{ formatRupiah(room.price) }}<span class="text-sm font-normal" style="color:#a07850">/malam</span>
                </p>
                <p class="text-xs" :style="room.availableRooms > 0 ? 'color:#15803d;font-weight:600' : 'color:#b91c1c;font-weight:600'">
                  {{ room.availableRooms > 0 ? `${room.availableRooms} kamar tersedia` : 'Habis' }}
                </p>
              </div>
              <button
                @click.stop="bookNow(room)"
                :disabled="room.availableRooms === 0"
                class="px-4 py-2 rounded-xl text-sm font-semibold text-white transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)"
              >
                Book Now
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Room Detail Modal -->
    <transition name="modal-fade">
      <div v-if="showDetailModal"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(59,26,14,0.8);backdrop-filter:blur(8px)"
           @click.self="showDetailModal = false">
        <div class="w-full max-w-3xl rounded-2xl overflow-hidden shadow-2xl" style="background:#fff">
          <!-- Modal Header -->
          <div class="relative px-6 py-4 flex items-center justify-between"
               style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
            <h3 class="text-xl font-bold text-white" style="font-family:'Playfair Display',serif">{{ selectedRoom?.name }}</h3>
            <button @click="showDetailModal = false"
                    class="w-8 h-8 rounded-lg flex items-center justify-center text-white/60 hover:text-white hover:bg-white/15 transition-all text-2xl">×</button>
          </div>

          <!-- Modal Body -->
          <div class="p-6 max-h-[70vh] overflow-y-auto">
            <div class="grid md:grid-cols-2 gap-6">
              <!-- Image -->
              <div>
                <img :src="selectedRoom?.image" :alt="selectedRoom?.name" class="w-full h-64 object-cover rounded-xl" />
                <div class="flex gap-2 mt-3">
                  <div v-for="i in 3" :key="i" class="w-20 h-16 rounded-lg overflow-hidden">
                    <img :src="selectedRoom?.image" class="w-full h-full object-cover opacity-70 hover:opacity-100 transition-opacity cursor-pointer" />
                  </div>
                </div>
              </div>

              <!-- Details -->
              <div>
                <div class="flex items-center gap-2 mb-3">
                  <span class="px-3 py-1 rounded-full text-xs font-bold"
                    :style="selectedRoom?.type === 'Deluxe'
                      ? 'background:linear-gradient(135deg,#c9a84c,#f0d080);color:#3b1a0e'
                      : selectedRoom?.type === 'Suite'
                      ? 'background:linear-gradient(135deg,#7f1d1d,#b91c1c);color:#fff'
                      : 'background:#faf6f1;color:#7a5c44'">
                    {{ selectedRoom?.type }}
                  </span>
                  <div class="flex items-center gap-1">
                    <svg class="w-4 h-4" style="color:#c9a84c;fill:#c9a84c" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="text-sm font-bold" style="color:#3b1a0e">{{ selectedRoom?.rating }}</span>
                  </div>
                </div>

                <p class="text-sm mb-4" style="color:#a07850">{{ selectedRoom?.bed }} · {{ selectedRoom?.size }} · Floor {{ selectedRoom?.lantai }}</p>

                <p class="text-sm leading-relaxed mb-4" style="color:#5c3d28">
                  {{ selectedRoom?.deskripsi || `Experience luxury and comfort in our ${selectedRoom?.name}. Perfect for business or leisure travelers, this room features modern amenities and elegant decor.` }}
                </p>

                <!-- Facilities -->
                <div class="mb-4">
                  <h4 class="text-sm font-bold mb-2" style="color:#3b1a0e">Facilities</h4>
                  <div class="flex flex-wrap gap-2">
                    <span v-for="fac in selectedRoom?.facilities" :key="fac.label"
                          class="flex items-center gap-1 text-xs px-3 py-1.5 rounded-lg"
                          style="background:#faf6f1;color:#7a5c44;border:1px solid #e8ddd0">
                      <span v-if="fac.icon" v-html="fac.icon" class="shrink-0"></span> {{ fac.label }}
                    </span>
                  </div>
                </div>

                <!-- Price -->
                <div class="pt-4 border-t" style="border-color:#e8ddd0">
                  <p class="text-2xl font-bold" style="color:#3b1a0e">
                    {{ formatRupiah(selectedRoom?.price) }}<span class="text-sm font-normal" style="color:#a07850">/malam</span>
                  </p>
                  <p class="text-xs mt-1" :style="selectedRoom?.availableRooms > 0 ? 'color:#15803d' : 'color:#b91c1c'">
                    {{ selectedRoom?.availableRooms > 0 ? `${selectedRoom?.availableRooms} kamar tersedia` : 'Habis' }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="px-6 py-4 flex justify-end gap-3 border-t" style="background:#faf6f1;border-color:#f0e8dc">
            <button @click="showDetailModal = false"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors"
                    style="border:1px solid #e8ddd0;color:#7f1d1d"
                    @mouseover="$event.target.style.background='#fee2e2'"
                    @mouseleave="$event.target.style.background='transparent'">
              Close
            </button>
            <button
              @click="bookNow(selectedRoom)"
              :disabled="selectedRoom?.availableRooms === 0"
              class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
              style="background:linear-gradient(135deg,#7f1d1d,#b91c1c)">
              Book This Room
            </button>
          </div>
        </div>
      </div>
    </transition>

    <!-- Profil Modal (sama) -->
    <transition name="modal-fade">
      <div v-if="showProfilModal"
           class="fixed inset-0 z-50 flex items-center justify-center p-4"
           style="background:rgba(59,26,14,0.6);backdrop-filter:blur(6px)"
           @click.self="showProfilModal = false">
        <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-2xl" style="background:#fff">
          <div class="relative px-6 py-5 flex items-center justify-between"
               style="background:linear-gradient(135deg,#3b1a0e,#7f1d1d)">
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

          <div class="px-6 py-5 space-y-4 max-h-[65vh] overflow-y-auto">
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
                         @mouseover="$event.target.style.background='#fee2e2'"
                         @mouseleave="$event.target.style.background='#faf6f1'">
                    📷 Pilih Foto
                    <input type="file" accept="image/*" class="hidden" @change="handleProfilFotoChange" />
                  </label>
                  <p class="text-[10px] mt-1" style="color:#a07850">JPG, PNG maks. 2MB</p>
                </div>
              </div>
            </div>

            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Nama Lengkap</label>
              <input v-model="profilForm.nama_user" type="text"
                     class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                     style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                     @focus="$event.target.style.borderColor='#b91c1c';$event.target.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                     @blur="$event.target.style.borderColor='#e8ddd0';$event.target.style.boxShadow='none'" />
            </div>

            <div>
              <label class="block text-[10px] font-bold tracking-widest uppercase mb-2" style="color:#7f1d1d">Email</label>
              <input v-model="profilForm.email" type="email"
                     class="w-full px-4 py-2.5 rounded-xl text-sm outline-none transition-all"
                     style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e"
                     @focus="$event.target.style.borderColor='#b91c1c';$event.target.style.boxShadow='0 0 0 3px rgba(185,28,28,0.1)'"
                     @blur="$event.target.style.borderColor='#e8ddd0';$event.target.style.boxShadow='none'" />
            </div>

            <div class="pt-2 border-t" style="border-color:#f0e8dc">
              <p class="text-[10px] font-bold tracking-widest uppercase mb-3" style="color:#7f1d1d">Ubah Password</p>
              <div class="space-y-3">
                <div>
                  <label class="block text-[10px] font-semibold mb-1.5" style="color:#a07850">Password Lama</label>
                  <div class="relative">
                    <input v-model="profilForm.password_lama" :type="profilShowPass.lama ? 'text' : 'password'"
                           placeholder="Masukkan password lama"
                           class="w-full px-4 py-2.5 pr-10 rounded-xl text-sm outline-none transition-all"
                           style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e" />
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
                           style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e" />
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
                           style="border:1px solid #e8ddd0;background:#faf6f1;color:#3b1a0e" />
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

            <div v-if="profilAlert.show"
                 class="flex items-center gap-2 px-4 py-3 rounded-xl text-sm font-medium"
                 :style="profilAlert.type === 'success'
                   ? 'background:#f0fdf4;color:#15803d;border:1px solid #bbf7d0'
                   : 'background:#fef2f2;color:#b91c1c;border:1px solid #fecaca'">
              {{ profilAlert.type === 'success' ? '✅' : '⚠️' }} {{ profilAlert.msg }}
            </div>
          </div>

          <div class="px-6 py-4 flex justify-end gap-3 border-t" style="background:#faf6f1;border-color:#f0e8dc">
            <button @click="resetProfilForm"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors"
                    style="border:1px solid #e8ddd0;color:#7f1d1d"
                    @mouseover="$event.target.style.background='#fee2e2'"
                    @mouseleave="$event.target.style.background='transparent'">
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
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const BASE_URL = import.meta.env.VITE_API_URL ?? 'http://127.0.0.1:8000'

// State
const mobileMenu = ref(false)
const showDropdown = ref(false)
const dropdownRef = ref(null)
const loading = ref(true)
const isLoggedIn = ref(false)
const searchQuery = ref('')
const activeFilter = ref('All')
const sortBy = ref('default')
const wishlist = ref([])
const showDetailModal = ref(false)
const selectedRoom = ref(null)
const showProfilModal = ref(false)
const profilLoading = ref(false)
const profilShowPass = ref({ lama: false, baru: false, konfirm: false })
const profilAlert = ref({ show: false, type: 'success', msg: '' })

const navLinks = [
  { label: 'Home',    path: '/tamu/tamu' },
  { label: 'Rooms',   path: '/tamu/rooms' },
  { label: 'Contact', path: '/tamu/contact' },
]

const filters = computed(() => {
  const types = [...new Set(rooms.value.map(r => r.type))]
  return ['All', ...types]
})

// Rooms Data
const rooms = ref([])

const profilForm = ref({
  nama_user: '', email: '', foto_preview: null, foto_file: null,
  password_lama: '', password_baru: '', password_konfirm: ''
})

const currentUser = ref({ name: '', initial: '?', role: 'tamu', foto: null, id: null, email: '' })

// Computed
const filteredAndSortedRooms = computed(() => {
  let filtered = rooms.value

  // Filter by search
  if (searchQuery.value) {
    const query = searchQuery.value.toLowerCase()
    filtered = filtered.filter(room =>
      room.name.toLowerCase().includes(query) ||
      room.type.toLowerCase().includes(query)
    )
  }

  // Filter by type
  if (activeFilter.value !== 'All') {
    filtered = filtered.filter(room => room.type === activeFilter.value)
  }

  // Sort
  if (sortBy.value === 'price_asc') {
    filtered = [...filtered].sort((a, b) => a.price - b.price)
  } else if (sortBy.value === 'price_desc') {
    filtered = [...filtered].sort((a, b) => b.price - a.price)
  } else if (sortBy.value === 'rating') {
    filtered = [...filtered].sort((a, b) => b.rating - a.rating)
  }

  return filtered
})

// Methods
function resetFilters() {
  searchQuery.value = ''
  activeFilter.value = 'All'
  sortBy.value = 'default'
}

function viewRoomDetail(room) {
  selectedRoom.value = room
  showDetailModal.value = true
}

function bookNow(room) {
  showDetailModal.value = false
  router.push({
    path: '/tamu/reservation',
    query: {
      room_id: room.id,
      room_name: room.name,
      room_type: room.type,
      room_price: room.price,
      room_image: room.image,
      room_bed: room.bed,
      room_size: room.size,
    }
  })
}

function toggleWishlist(id) {
  const idx = wishlist.value.indexOf(id)
  if (idx === -1) wishlist.value.push(id)
  else wishlist.value.splice(idx, 1)
}

function goToLogin() {
  window.location.href = '/'
}

function handleLogout() {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('token')
  localStorage.removeItem('current_user')
  isLoggedIn.value = false
  window.location.href = '/'
}

// Fetch data dari /api/tipe-kamar
async function fetchRooms(silent = false) {
  if (!silent) loading.value = true
  try {
    const token = localStorage.getItem('auth_token') ?? ''
    const res = await fetch(`${BASE_URL}/api/tipe-kamar`, {
      headers: {
        'Accept': 'application/json',
        ...(token ? { 'Authorization': `Bearer ${token}` } : {})
      }
    })

    if (!res.ok) throw new Error(`HTTP ${res.status}`)

    const data = await res.json()
    const list = Array.isArray(data) ? data : (data.data ?? [])

    rooms.value = list.map((t, i) => ({
      id            : t.id_tipe_kamar,
      name          : t.nama_tipe_kamar ?? `Tipe ${t.id_tipe_kamar}`,
      type          : getRoomTypeCategory(t.nama_tipe_kamar),
      bed           : getBedTypeFromNama(t.nama_tipe_kamar),
      size          : getRoomSizeFromNama(t.nama_tipe_kamar),
      price         : t.harga ?? 0,
      availableRooms: t.stok ?? 0,
      rating        : 4.5,
      image         : getRoomImage(t.foto, i),
      facilities    : getFacilitiesFromString(t.fasilitas_tipe),
      lantai        : 1,
      deskripsi     : t.deskripsi ?? '',
    }))

    // Fetch /api/kamar untuk hitung jumlah kamar tersedia per tipe
    try {
      const resKamar = await fetch(`${BASE_URL}/api/kamar`, {
        headers: {
          'Accept': 'application/json',
          ...(token ? { 'Authorization': `Bearer ${token}` } : {})
        }
      })
      if (resKamar.ok) {
        const dataKamar = await resKamar.json()
        const listKamar = Array.isArray(dataKamar) ? dataKamar : (dataKamar.data ?? [])
        // Hitung kamar dengan status tersedia per id_tipe_kamar
        const countMap = {}
        listKamar.forEach(k => {
          const tipeId = k.id_tipe_kamar
          if (!countMap[tipeId]) countMap[tipeId] = 0
          const status = (k.status_kamar ?? k.status ?? '').toLowerCase()
          if (status === 'tersedia' || status === 'available') {
            countMap[tipeId]++
          }
        })

        // DEBUG: bandingkan countMap dengan id tipe kamar di rooms
        console.log('📊 countMap (id_tipe_kamar → jumlah tersedia):', countMap)
        console.log('📋 rooms id_tipe_kamar:', rooms.value.map(r => ({ id: r.id, nama: r.name })))
        console.log('📦 Raw listKamar dari /api/kamar:', listKamar.map(k => ({
          id_kamar: k.id_kamar,
          nomor: k.nomor_kamar,
          id_tipe_kamar: k.id_tipe_kamar,
          status: k.status_kamar ?? k.status
        })))

        // Override availableRooms dengan hasil hitungan dari /api/kamar
        rooms.value = rooms.value.map(r => ({
          ...r,
          availableRooms: countMap[r.id] ?? 0
        }))
      }
    } catch (errKamar) {
      console.error('Gagal fetch kamar:', errKamar)
      // Biarkan availableRooms dari tipe-kamar (t.stok) jika fetch kamar gagal
    }
  } catch (err) {
    console.error('Gagal fetch tipe kamar:', err)
    setDummyRooms()
  } finally {
    if (!silent) loading.value = false
  }
}

function getRoomTypeCategory(nama) {
  if (!nama) return 'Standard'
  const n = nama.toLowerCase()
  if (n.includes('suite')) return 'Suite'
  if (n.includes('deluxe')) return 'Deluxe'
  if (n.includes('superior')) return 'Superior'
  if (n.includes('standard')) return 'Standard'
  // fallback: return nama aslinya agar filter tetap bisa match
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
  if (n.includes('suite')) return '65 m²'
  if (n.includes('deluxe')) return '40 m²'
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
    const icon = iconMap[label.toLowerCase()] ?? ''
    return { label, icon }
  })
}

function formatRupiah(amount) {
  if (!amount && amount !== 0) return 'Rp -'
  return 'Rp ' + Number(amount).toLocaleString('id-ID')
}

function setDummyRooms() {
  rooms.value = [
    { id: 1, name: 'Superior Room', type: 'Superior', bed: 'Queen Bed', size: '32 m²', price: 1900000, availableRooms: 5, rating: 4.8, lantai: 2, image: 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=600&auto=format&fit=crop', facilities: [{ label: 'WiFi', icon: '📶' }, { label: 'AC', icon: '❄️' }, { label: 'Pool', icon: '🏊' }] },
    { id: 2, name: 'Deluxe Room',   type: 'Deluxe',   bed: 'King Bed',  size: '40 m²', price: 2500000, availableRooms: 3, rating: 4.9, lantai: 3, image: 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=600&auto=format&fit=crop', facilities: [{ label: 'WiFi', icon: '📶' }, { label: 'AC', icon: '❄️' }, { label: 'Pool', icon: '🏊' }, { label: 'TV', icon: '📺' }] },
    { id: 3, name: 'Executive Suite', type: 'Suite', bed: 'King Bed',  size: '65 m²', price: 4500000, availableRooms: 2, rating: 5.0, lantai: 5, image: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=600&auto=format&fit=crop', facilities: [{ label: 'WiFi', icon: '📶' }, { label: 'AC', icon: '❄️' }, { label: 'Pool', icon: '🏊' }, { label: 'Bathtub', icon: '🛁' }] },
    { id: 4, name: 'Standard Room', type: 'Standard', bed: 'Double Bed', size: '25 m²', price: 1200000, availableRooms: 7, rating: 4.2, lantai: 1, image: 'https://images.unsplash.com/photo-1631049552240-59c37f38802b?w=600&auto=format&fit=crop', facilities: [{ label: 'WiFi', icon: '📶' }, { label: 'AC', icon: '❄️' }] }
  ]
}

// Profil functions
function resetProfilForm() {
  profilForm.value = {
    nama_user: currentUser.value.name,
    email: currentUser.value.email ?? '',
    foto_preview: currentUser.value.foto ?? null,
    foto_file: null,
    password_lama: '', password_baru: '', password_konfirm: ''
  }
  profilAlert.value.show = false
}

function handleProfilFotoChange(e) {
  const file = e.target.files[0]
  if (!file) return
  if (file.size > 2 * 1024 * 1024) {
    profilAlert.value = { show: true, type: 'error', msg: 'Ukuran foto maks. 2MB.' }
    return
  }
  profilForm.value.foto_file = file
  const reader = new FileReader()
  reader.onload = ev => { profilForm.value.foto_preview = ev.target.result }
  reader.readAsDataURL(file)
}

async function saveProfil() {
  if (profilForm.value.password_baru) {
    if (profilForm.value.password_baru !== profilForm.value.password_konfirm) {
      profilAlert.value = { show: true, type: 'error', msg: 'Konfirmasi password tidak cocok.' }
      return
    }
    if (profilForm.value.password_baru.length < 6) {
      profilAlert.value = { show: true, type: 'error', msg: 'Password baru minimal 6 karakter.' }
      return
    }
    if (!profilForm.value.password_lama) {
      profilAlert.value = { show: true, type: 'error', msg: 'Masukkan password lama terlebih dahulu.' }
      return
    }
  }

  profilLoading.value = true
  profilAlert.value.show = false

  const token = localStorage.getItem('auth_token') ?? ''
  const fd = new FormData()
  fd.append('nama_user', profilForm.value.nama_user)
  fd.append('email', profilForm.value.email)
  if (profilForm.value.foto_file) fd.append('foto_file', profilForm.value.foto_file)
  if (profilForm.value.password_baru) {
    fd.append('password', profilForm.value.password_baru)
    fd.append('password_lama', profilForm.value.password_lama)
  }
  fd.append('_method', 'PUT')

  try {
    const res = await fetch(`${BASE_URL}/api/users/${currentUser.value.id}`, {
      method: 'POST',
      headers: { 'Accept': 'application/json', Authorization: `Bearer ${token}` },
      body: fd
    })
    if (!res.ok) throw new Error(`HTTP ${res.status}`)
    
    const result = await res.json()
    const updated = result.data ?? {}
    const fotoUrl = _normalizeFoto(updated.foto) ?? currentUser.value.foto

    currentUser.value.name = profilForm.value.nama_user
    currentUser.value.initial = profilForm.value.nama_user[0].toUpperCase()
    currentUser.value.email = profilForm.value.email
    currentUser.value.foto = fotoUrl

    localStorage.setItem('current_user', JSON.stringify({
      id_user: currentUser.value.id,
      nama_user: profilForm.value.nama_user,
      email: profilForm.value.email,
      role: currentUser.value.role,
      foto: fotoUrl,
    }))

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

async function fetchCurrentUser() {
  isLoggedIn.value = !!localStorage.getItem('auth_token')
  if (!isLoggedIn.value) return

  const token = localStorage.getItem('auth_token') ?? ''
  try {
    const stored = localStorage.getItem('current_user')
    if (stored) {
      const u = JSON.parse(stored)
      currentUser.value = {
        name: u.nama_user ?? u.name ?? 'Tamu',
        initial: (u.nama_user ?? u.name ?? 'T')[0].toUpperCase(),
        role: u.role ?? 'tamu',
        foto: u.foto ?? null,
        id: u.id_user ?? u.id ?? null,
        email: u.email ?? ''
      }
      resetProfilForm()
    }
  } catch (err) {
    console.error('Error loading user:', err)
  }
}

function handleClickOutside(e) {
  if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
    showDropdown.value = false
  }
}

// Polling interval untuk refresh stok kamar otomatis setiap 30 detik
let pollingInterval = null

onMounted(async () => {
  await fetchCurrentUser()
  await fetchRooms()
  document.addEventListener('click', handleClickOutside)
  // Auto-refresh stok setiap 30 detik agar sinkron dengan check-in/checkout resepsionis
  pollingInterval = setInterval(() => fetchRooms(true), 30000)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside)
  if (pollingInterval) clearInterval(pollingInterval)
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
.animate-spin {
  animation: spin 1s linear infinite;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
</style>