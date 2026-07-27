<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50 font-sans text-slate-800">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SmartSchool v3 - Update Data Siswa</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 selection:bg-brand-500 selection:text-white antialiased"
      x-data="studentApp()"
      x-init="initApp()">

    <!-- Toast Notification Overlay -->
    <div class="fixed top-5 right-5 z-50 flex flex-col gap-3 max-w-md w-full px-4 pointer-events-none">
        <template x-for="toast in toasts" :key="toast.id">
            <div class="pointer-events-auto flex items-center p-4 rounded-xl shadow-xl text-sm font-medium transition-all duration-300 transform border"
                 :class="{
                    'bg-emerald-50 text-emerald-900 border-emerald-300 shadow-emerald-100': toast.type === 'success',
                    'bg-rose-50 text-rose-900 border-rose-300 shadow-rose-100': toast.type === 'error',
                    'bg-sky-50 text-sky-900 border-sky-300 shadow-sky-100': toast.type === 'info'
                 }">
                <div class="mr-3">
                    <template x-if="toast.type === 'success'"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i></template>
                    <template x-if="toast.type === 'error'"><i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i></template>
                    <template x-if="toast.type === 'info'"><i data-lucide="info" class="w-5 h-5 text-sky-600"></i></template>
                </div>
                <div class="flex-1" x-text="toast.message"></div>
                <button @click="removeToast(toast.id)" class="ml-3 text-slate-400 hover:text-slate-600 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </template>
    </div>

    <!-- MAIN APP WRAPPER -->
    <div class="min-h-screen flex flex-col relative overflow-x-hidden bg-gradient-to-br from-indigo-50/60 via-slate-50 to-blue-50/40">
        <!-- Ambient Soft Orbs -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-200/40 rounded-full filter blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-sky-200/40 rounded-full filter blur-3xl pointer-events-none"></div>

        <!-- 1. LOGIN SCREEN -->
        <div x-show="!isLoggedIn" x-cloak class="min-h-screen flex items-center justify-center p-4 sm:p-6 z-10">
            <div class="w-full max-w-md glass-panel rounded-3xl p-8 shadow-2xl shadow-indigo-100/80 border border-slate-200/90 relative">
                <!-- Branding Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white shadow-xl shadow-brand-500/25 mb-4">
                        <i data-lucide="graduation-cap" class="w-8 h-8"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">SmartSchool v3</h1>
                    <p class="text-xs font-bold text-brand-600 uppercase tracking-widest mt-1">UPDATE DATA MANDIRI SISWA</p>
                    <p class="text-xs text-slate-500 mt-2">Silakan login menggunakan NIS / Username & Password Anda</p>
                </div>

                <!-- Login Form -->
                <form @submit.prevent="handleLogin()" class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">NIS / USERNAME SISWA</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>
                            <input type="text" x-model="loginForm.id" required placeholder="Masukkan NIS Anda"
                                   class="w-full pl-10 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-500/20 transition shadow-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">PASSWORD</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input :type="showPassword ? 'text' : 'password'" x-model="loginForm.password" required placeholder="••••••••"
                                   class="w-full pl-10 pr-10 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-500/20 transition shadow-sm">
                            <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                <i x-show="!showPassword" data-lucide="eye" class="w-4 h-4"></i>
                                <i x-show="showPassword" data-lucide="eye-off" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">ROLE OTENTIKASI</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="shield" class="w-4 h-4"></i>
                            </div>
                            <select x-model="loginForm.role" class="w-full pl-10 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-900 text-sm focus:outline-none focus:border-brand-600 focus:ring-2 focus:ring-brand-500/20 transition shadow-sm appearance-none">
                                <option value="siswa">Siswa</option>
                                <option value="orang_tua">Orang Tua / Wali</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <!-- API Base URL Info -->
                    <div class="p-3 rounded-xl bg-slate-100/80 border border-slate-200 text-[11px] text-slate-600 flex items-center justify-between shadow-inner">
                        <span class="flex items-center gap-1.5 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            API Target:
                        </span>
                        <span class="font-mono text-slate-800 font-semibold truncate max-w-[200px]" title="https://smartschoolv3-rev1-4grcx8.siswamusaba.my.id">smartschoolv3-rev1...</span>
                    </div>

                    <button type="submit" :disabled="loading"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 text-white font-bold rounded-xl text-sm shadow-lg shadow-brand-600/30 focus:outline-none focus:ring-2 focus:ring-brand-500/50 transition duration-200 flex items-center justify-center gap-2">
                        <template x-if="loading">
                            <i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i>
                        </template>
                        <span x-text="loading ? 'Memproses Authentication...' : 'Masuk ke Pengisian Form'"></span>
                        <template x-if="!loading">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </template>
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. DASHBOARD / FORM APP UI -->
        <div x-show="isLoggedIn" x-cloak class="min-h-screen flex flex-col z-10">
            <!-- Navigation Header -->
            <header class="glass-panel sticky top-0 z-40 border-b border-slate-200/90 px-4 sm:px-8 py-3.5 shadow-sm">
                <div class="max-w-7xl mx-auto flex items-center justify-between">
                    <!-- Brand -->
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md shadow-brand-500/20">
                            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h1 class="text-base font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                                SmartSchool v3
                                <span class="px-2 py-0.5 text-[10px] font-bold bg-brand-100 text-brand-700 border border-brand-200 rounded-full uppercase">Update Siswa</span>
                            </h1>
                            <p class="text-xs text-slate-500 hidden sm:block">Portal Pembaruan Data Mandiri Siswa</p>
                        </div>
                    </div>

                    <!-- User Info & Logout -->
                    <div class="flex items-center gap-4">
                        <!-- Student Mini Card -->
                        <div class="flex items-center gap-3 bg-white px-3.5 py-1.5 rounded-xl border border-slate-200 shadow-sm">
                            <div class="relative cursor-pointer" @click="openPhotoModal = true" title="Klik untuk ubah foto">
                                <img :src="studentData.foto_url || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(studentData.nama_siswa || 'Siswa') + '&background=4f46e5&color=fff'"
                                     alt="Avatar" class="w-9 h-9 rounded-lg object-cover border border-brand-200">
                                <div class="absolute -bottom-1 -right-1 bg-brand-600 p-0.5 rounded-full text-white">
                                    <i data-lucide="camera" class="w-2.5 h-2.5"></i>
                                </div>
                            </div>
                            <div class="text-left hidden sm:block">
                                <div class="text-xs font-bold text-slate-900 truncate max-w-[150px]" x-text="studentData.nama_siswa || 'Loading...'"></div>
                                <div class="text-[11px] text-slate-500 font-mono" x-text="'NIS: ' + (studentData.nis || '-')"></div>
                            </div>
                        </div>

                        <!-- Action buttons -->
                        <button @click="fetchStudentProfile()" :disabled="loading" title="Refresh Data"
                                class="p-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-600 hover:text-slate-900 border border-slate-200 shadow-sm transition">
                            <i data-lucide="refresh-cw" class="w-4 h-4" :class="{ 'animate-spin': loading }"></i>
                        </button>
                        <button @click="logout()" title="Logout"
                                class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold flex items-center gap-1.5 transition">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Main Content Container -->
            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-8">
                <!-- Completion Progress Card -->
                <div class="glass-panel p-6 rounded-2xl mb-8 border border-slate-200/90 shadow-sm relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-3">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                Status Kelengkapan Data Profil
                                <span class="text-xs font-mono font-bold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200"
                                      x-text="calculateProgress() + '% Terisi'"></span>
                            </h2>
                            <p class="text-xs text-slate-500 mt-1">Pastikan data pribadi, data orang tua, data wali, dan alamat terisi sesuai database.</p>
                        </div>
                        <div class="flex gap-2">
                            <button @click="saveProfile()" :disabled="loading"
                                    class="px-5 py-2.5 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-brand-600/20 flex items-center gap-2 transition">
                                <template x-if="loading">
                                    <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
                                </template>
                                <template x-if="!loading">
                                    <i data-lucide="save" class="w-4 h-4"></i>
                                </template>
                                <span>Simpan Semua Perubahan</span>
                            </button>
                        </div>
                    </div>
                    <!-- Progress Bar -->
                    <div class="w-full bg-slate-200 rounded-full h-2.5 overflow-hidden border border-slate-300">
                        <div class="bg-gradient-to-r from-brand-600 via-indigo-600 to-emerald-500 h-2.5 rounded-full transition-all duration-500"
                             :style="'width: ' + calculateProgress() + '%'"></div>
                    </div>
                </div>

                <!-- Tab Navigation Buttons -->
                <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-6 scrollbar-none">
                    <button @click="activeTab = 'pribadi'"
                            class="px-5 py-3 rounded-xl text-xs font-bold flex items-center gap-2 whitespace-nowrap transition border"
                            :class="activeTab === 'pribadi' ? 'bg-brand-600 text-white border-brand-600 shadow-md shadow-brand-600/25' : 'bg-white text-slate-600 hover:text-slate-900 border-slate-200 hover:border-slate-300 shadow-sm'">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span>1. Data Pribadi Siswa</span>
                    </button>

                    <button @click="activeTab = 'orangtua'"
                            class="px-5 py-3 rounded-xl text-xs font-bold flex items-center gap-2 whitespace-nowrap transition border"
                            :class="activeTab === 'orangtua' ? 'bg-brand-600 text-white border-brand-600 shadow-md shadow-brand-600/25' : 'bg-white text-slate-600 hover:text-slate-900 border-slate-200 hover:border-slate-300 shadow-sm'">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>2. Data Orang Tua</span>
                    </button>

                    <button @click="activeTab = 'wali'"
                            class="px-5 py-3 rounded-xl text-xs font-bold flex items-center gap-2 whitespace-nowrap transition border"
                            :class="activeTab === 'wali' ? 'bg-brand-600 text-white border-brand-600 shadow-md shadow-brand-600/25' : 'bg-white text-slate-600 hover:text-slate-900 border-slate-200 hover:border-slate-300 shadow-sm'">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        <span>3. Data Wali</span>
                    </button>

                    <button @click="activeTab = 'alamat'"
                            class="px-5 py-3 rounded-xl text-xs font-bold flex items-center gap-2 whitespace-nowrap transition border"
                            :class="activeTab === 'alamat' ? 'bg-brand-600 text-white border-brand-600 shadow-md shadow-brand-600/25' : 'bg-white text-slate-600 hover:text-slate-900 border-slate-200 hover:border-slate-300 shadow-sm'">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                        <span>4. Alamat & Kesehatan</span>
                    </button>
                </div>

                <!-- FORM CONTENT SECTIONS -->
                <form @submit.prevent="saveProfile()">
                    <!-- TAB 1: DATA PRIBADI SISWA -->
                    <div x-show="activeTab === 'pribadi'" class="glass-panel p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-sm space-y-6">
                        <div class="border-b border-slate-200 pb-4">
                            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                <i data-lucide="user" class="w-5 h-5 text-brand-600"></i>
                                Informasi Identitas Diri Siswa
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">Disesuaikan dengan tabel database <code class="text-brand-700 font-mono font-semibold">user_siswa</code> & <code class="text-brand-700 font-mono font-semibold">detail_siswa</code>.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">NIS (Nomor Induk Siswa)</label>
                                <input type="text" x-model="studentData.nis" readonly disabled
                                       class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-500 cursor-not-allowed font-mono">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Siswa</label>
                                <input type="text" x-model="studentData.nama_siswa" placeholder="Nama lengkap siswa"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">NISN</label>
                                <input type="text" x-model="studentData.nisn" placeholder="Nomor Induk Siswa Nasional"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 font-mono shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (No. KTP Siswa)</label>
                                <input type="text" x-model="studentData.nik" placeholder="16 Digit NIK Siswa"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 font-mono shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin</label>
                                <select x-model="studentData.jenkel" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                    <option value="L">Laki-laki (L)</option>
                                    <option value="P">Perempuan (P)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir</label>
                                <input type="text" x-model="studentData.tempat_lahir" placeholder="Tempat Lahir"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir</label>
                                <input type="date" x-model="studentData.tgl_lahir"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Agama (<code class="text-slate-500 font-mono">agama</code>)</label>
                                <select x-model="studentData.agama" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Golongan Darah (<code class="text-slate-500 font-mono">golongan_darah</code>)</label>
                                <select x-model="studentData.golongan_darah" class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                    <option value="">-- Pilih Golongan Darah --</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="AB">AB</option>
                                    <option value="O">O</option>
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    No. WA Notifikasi Presensi (<code class="text-emerald-600 font-mono font-semibold">no_wa_presensi</code>) *
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-emerald-600">
                                        <i data-lucide="message-square" class="w-4 h-4"></i>
                                    </div>
                                    <input type="text" x-model="studentData.no_wa_presensi" placeholder="Contoh: 081234567890 (Nomor WhatsApp Penerima Notifikasi Presensi Harian)"
                                           class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1">Nomor WhatsApp ini akan digunakan sistem untuk mengirim notifikasi absensi/presensi siswa.</p>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="button" @click="activeTab = 'orangtua'"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl flex items-center gap-2 transition shadow-md">
                                <span>Lanjut: Data Orang Tua</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- TAB 2: DATA ORANG TUA (AYAH & IBU) -->
                    <div x-show="activeTab === 'orangtua'" class="glass-panel p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-sm space-y-8">
                        <!-- AYAH SECTION -->
                        <div class="space-y-4">
                            <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                    <i data-lucide="user-check" class="w-5 h-5 text-indigo-600"></i>
                                    Data Ayah Kandung
                                </h3>
                                <span class="text-xs bg-indigo-50 text-indigo-700 border border-indigo-200 px-2.5 py-0.5 rounded-full font-bold">Tabel detail_siswa</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Ayah (<code class="text-slate-500 font-mono">nama_ayah</code>)</label>
                                    <input type="text" x-model="studentData.nama_ayah" placeholder="Nama Ayah"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan Ayah (<code class="text-slate-500 font-mono">pekerjaan_ayah</code>)</label>
                                    <input type="text" x-model="studentData.pekerjaan_ayah" placeholder="Pekerjaan Ayah"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telp / HP Ayah (<code class="text-slate-500 font-mono">no_telp_ayah</code>)</label>
                                    <input type="text" x-model="studentData.no_telp_ayah" placeholder="08xxxxxxxxxx"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <!-- IBU SECTION -->
                        <div class="space-y-4 pt-4 border-t border-slate-200">
                            <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                    <i data-lucide="user-heart" class="w-5 h-5 text-rose-600"></i>
                                    Data Ibu Kandung
                                </h3>
                                <span class="text-xs bg-rose-50 text-rose-700 border border-rose-200 px-2.5 py-0.5 rounded-full font-bold">Tabel detail_siswa</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Ibu (<code class="text-slate-500 font-mono">nama_ibu</code>)</label>
                                    <input type="text" x-model="studentData.nama_ibu" placeholder="Nama Ibu"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan Ibu (<code class="text-slate-500 font-mono">pekerjaan_ibu</code>)</label>
                                    <input type="text" x-model="studentData.pekerjaan_ibu" placeholder="Pekerjaan Ibu"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telp / HP Ibu (<code class="text-slate-500 font-mono">no_telp_ibu</code>)</label>
                                    <input type="text" x-model="studentData.no_telp_ibu" placeholder="08xxxxxxxxxx"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <button type="button" @click="activeTab = 'pribadi'"
                                    class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-xl flex items-center gap-2 transition">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                <span>Kembali: Data Pribadi</span>
                            </button>
                            <button type="button" @click="activeTab = 'wali'"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl flex items-center gap-2 transition shadow-md">
                                <span>Lanjut: Data Wali</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- TAB 3: DATA WALI -->
                    <div x-show="activeTab === 'wali'" class="glass-panel p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-sm space-y-6">
                        <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                    <i data-lucide="user-check" class="w-5 h-5 text-emerald-600"></i>
                                    Informasi Wali Siswa
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">Disesuaikan dengan field <code class="text-emerald-700 font-mono font-semibold">nama_wali</code>, <code class="text-emerald-700 font-mono font-semibold">pekerjaan_wali</code>, dan <code class="text-emerald-700 font-mono font-semibold">no_telp_wali</code>.</p>
                            </div>
                            <button type="button" @click="copyParentToWali()"
                                    class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-300 rounded-xl text-xs font-bold flex items-center gap-2 transition shadow-sm">
                                <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                <span>Salin dari Data Ayah</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Wali (<code class="text-slate-500 font-mono">nama_wali</code>)</label>
                                <input type="text" x-model="studentData.nama_wali" placeholder="Nama wali siswa"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pekerjaan Wali (<code class="text-slate-500 font-mono">pekerjaan_wali</code>)</label>
                                <input type="text" x-model="studentData.pekerjaan_wali" placeholder="Pekerjaan Wali"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telp / HP Wali (<code class="text-slate-500 font-mono">no_telp_wali</code>)</label>
                                <input type="text" x-model="studentData.no_telp_wali" placeholder="08xxxxxxxxxx"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-4">
                            <button type="button" @click="activeTab = 'orangtua'"
                                    class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-xl flex items-center gap-2 transition">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                <span>Kembali: Data Orang Tua</span>
                            </button>
                            <button type="button" @click="activeTab = 'alamat'"
                                    class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-xl flex items-center gap-2 transition shadow-md">
                                <span>Lanjut: Alamat & Kesehatan</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- TAB 4: DATA ALAMAT & KESEHATAN -->
                    <div x-show="activeTab === 'alamat'" class="glass-panel p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-sm space-y-6">
                        <div class="border-b border-slate-200 pb-4">
                            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-5 h-5 text-purple-600"></i>
                                Alamat Domisili & Informasi Kesehatan
                            </h3>
                            <p class="text-xs text-slate-500 mt-1">Sesuai field <code class="text-purple-700 font-mono font-semibold">alamat</code> pada tabel <code class="text-purple-700 font-mono font-semibold">detail_siswa</code> dan data kesehatan.</p>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Tempat Tinggal (<code class="text-slate-500 font-mono">alamat</code>) *</label>
                                <textarea x-model="studentData.alamat" rows="3" placeholder="Alamat rumah / tempat tinggal lengkap"
                                          class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm"></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-slate-200">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Penyakit Bawaan (Optional)</label>
                                    <input type="text" x-model="studentData.penyakit_bawaan" placeholder="Misal: Asma, Diabetes"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alergi Obat/Makanan (Optional)</label>
                                    <input type="text" x-model="studentData.alergi" placeholder="Misal: Alergi Seafood, Penisilin"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Riwayat Penyakit (Optional)</label>
                                    <input type="text" x-model="studentData.riwayat_penyakit" placeholder="Riwayat medis sebelumnya"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Khusus (Optional)</label>
                                    <input type="text" x-model="studentData.catatan_khusus" placeholder="Catatan khusus dari orang tua/siswa"
                                           class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-xs text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-500 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-slate-200">
                            <button type="button" @click="activeTab = 'wali'"
                                    class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-xl flex items-center gap-2 transition">
                                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                <span>Kembali: Data Wali</span>
                            </button>
                            <button type="submit" :disabled="loading"
                                    class="px-7 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-emerald-600/30 flex items-center gap-2 transition">
                                <template x-if="loading"><i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i></template>
                                <template x-if="!loading"><i data-lucide="check-circle" class="w-4 h-4"></i></template>
                                <span>Simpan Seluruh Data Profil</span>
                            </button>
                        </div>
                    </div>
                </form>
            </main>

            <!-- Footer -->
            <footer class="mt-auto border-t border-slate-200 py-4 px-6 text-center text-xs text-slate-500 bg-white/50">
                &copy; {{ date('Y') }} SmartSchool v3 - Integrated Student Management Portal. All rights reserved.
            </footer>
        </div>

        <!-- 3. MODAL UPLOAD FOTO PROFIL -->
        <div x-show="openPhotoModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            <div @click.away="openPhotoModal = false" class="w-full max-w-md glass-panel p-6 rounded-2xl border border-slate-200 space-y-4 shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <i data-lucide="camera" class="w-4 h-4 text-brand-600"></i>
                        Unggah Foto Profil Siswa (<code class="text-brand-600 font-mono">foto</code>)
                    </h3>
                    <button @click="openPhotoModal = false" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <form @submit.prevent="handleUploadPhoto()" class="space-y-4">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto rounded-2xl overflow-hidden border-2 border-brand-500 mb-3 relative bg-slate-100 flex items-center justify-center shadow-md">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Preview" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <img :src="studentData.foto_url || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(studentData.nama_siswa || 'Siswa')" alt="Avatar" class="w-full h-full object-cover">
                            </template>
                        </div>

                        <label class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl border border-slate-300 transition shadow-sm">
                            <i data-lucide="image" class="w-4 h-4 text-brand-600"></i>
                            <span>Pilih File Foto (JPG/PNG, Max 2MB)</span>
                            <input type="file" @change="onPhotoSelected($event)" accept="image/jpeg,image/png" class="hidden">
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-slate-200">
                        <button type="button" @click="openPhotoModal = false" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold rounded-xl">Batal</button>
                        <button type="submit" :disabled="!photoFile || loading" class="px-5 py-2 bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold rounded-xl flex items-center gap-2 transition shadow-md">
                            <template x-if="loading"><i data-lucide="loader-2" class="w-3.5 h-3.5 animate-spin"></i></template>
                            <span>Unggah Foto</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine App Logic -->
    <script>
        function studentApp() {
            return {
                isLoggedIn: false,
                token: '',
                loading: false,
                showPassword: false,
                activeTab: 'pribadi',
                openPhotoModal: false,
                photoFile: null,
                photoPreview: null,
                toasts: [],

                loginForm: {
                    id: '',
                    password: '',
                    role: 'siswa'
                },

                studentData: {
                    // user_siswa fields
                    nis: '',
                    nisn: '',
                    nik: '',
                    nama_siswa: '',
                    jenkel: 'L',
                    tempat_lahir: '',
                    tgl_lahir: '',

                    // detail_siswa fields
                    foto: '',
                    foto_url: '',
                    alamat: '',
                    agama: 'Islam',
                    golongan_darah: '',
                    nama_ayah: '',
                    pekerjaan_ayah: '',
                    no_telp_ayah: '',
                    nama_ibu: '',
                    pekerjaan_ibu: '',
                    no_telp_ibu: '',
                    nama_wali: '',
                    pekerjaan_wali: '',
                    no_telp_wali: '',
                    no_wa_presensi: '',

                    // health info
                    penyakit_bawaan: '',
                    alergi: '',
                    riwayat_penyakit: '',
                    catatan_khusus: ''
                },

                initApp() {
                    const savedToken = localStorage.getItem('ssv3_student_token');
                    if (savedToken) {
                        this.token = savedToken;
                        this.isLoggedIn = true;
                        this.fetchStudentProfile();
                    }
                    this.$nextTick(() => {
                        lucide.createIcons();
                    });
                },

                showToast(message, type = 'info') {
                    const id = Date.now();
                    this.toasts.push({ id, message, type });
                    setTimeout(() => this.removeToast(id), 4000);
                    this.$nextTick(() => lucide.createIcons());
                },

                removeToast(id) {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                },

                async handleLogin() {
                    this.loading = true;
                    try {
                        const res = await fetch('/api-proxy/login', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                            },
                            body: JSON.stringify(this.loginForm)
                        });

                        const data = await res.json();
                        if (res.ok && data.token) {
                            this.token = data.token;
                            localStorage.setItem('ssv3_student_token', data.token);
                            this.isLoggedIn = true;
                            this.showToast(data.message || 'Login berhasil!', 'success');
                            await this.fetchStudentProfile();
                        } else {
                            this.showToast(data.message || 'Login gagal. Periksa kembali NIS/Password Anda.', 'error');
                        }
                    } catch (err) {
                        this.showToast('Gagal terhubung ke server API: ' + err.message, 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async fetchStudentProfile() {
                    if (!this.token) return;
                    this.loading = true;
                    try {
                        const res = await fetch('/api-proxy/siswa/profil', {
                            method: 'GET',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Accept': 'application/json'
                            }
                        });

                        const data = await res.json();
                        if (res.ok && data.data) {
                            const raw = data.data;
                            this.studentData.nis = raw.nis || '';
                            this.studentData.nisn = raw.nisn || '';
                            this.studentData.nik = raw.nik || '';
                            this.studentData.nama_siswa = raw.nama_siswa || raw.nama || '';
                            this.studentData.jenkel = raw.jenkel || 'L';
                            this.studentData.tempat_lahir = raw.tempat_lahir || '';
                            this.studentData.tgl_lahir = raw.tgl_lahir || '';
                            
                            if (raw.detail) {
                                this.studentData.alamat = raw.detail.alamat || '';
                                this.studentData.agama = raw.detail.agama || 'Islam';
                                this.studentData.golongan_darah = raw.detail.golongan_darah || '';
                                this.studentData.nama_ayah = raw.detail.nama_ayah || '';
                                this.studentData.pekerjaan_ayah = raw.detail.pekerjaan_ayah || '';
                                this.studentData.no_telp_ayah = raw.detail.no_telp_ayah || '';
                                this.studentData.nama_ibu = raw.detail.nama_ibu || '';
                                this.studentData.pekerjaan_ibu = raw.detail.pekerjaan_ibu || '';
                                this.studentData.no_telp_ibu = raw.detail.no_telp_ibu || '';
                                this.studentData.nama_wali = raw.detail.nama_wali || '';
                                this.studentData.pekerjaan_wali = raw.detail.pekerjaan_wali || '';
                                this.studentData.no_telp_wali = raw.detail.no_telp_wali || '';
                                this.studentData.no_wa_presensi = raw.detail.no_wa_presensi || '';
                                this.studentData.foto_url = raw.detail.foto_url || '';
                            }

                            if (raw.riwayat_kesehatan && raw.riwayat_kesehatan.length > 0) {
                                const k = raw.riwayat_kesehatan[0];
                                this.studentData.penyakit_bawaan = k.penyakit_bawaan || '';
                                this.studentData.alergi = k.alergi || '';
                                this.studentData.riwayat_penyakit = k.riwayat_penyakit || '';
                                this.studentData.catatan_khusus = k.catatan_khusus || '';
                            }

                            this.showToast('Data profil siswa berhasil dimuat.', 'success');
                        } else {
                            this.showToast(data.message || 'Gagal memuat data profil.', 'error');
                        }
                    } catch (err) {
                        this.showToast('Terjadi kesalahan saat mengambil profil.', 'error');
                    } finally {
                        this.loading = false;
                        this.$nextTick(() => lucide.createIcons());
                    }
                },

                async saveProfile() {
                    if (!this.token) return;
                    this.loading = true;
                    try {
                        const res = await fetch('/api-proxy/siswa/profil', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                            },
                            body: JSON.stringify(this.studentData)
                        });

                        const data = await res.json();
                        if (res.ok && (data.success !== false)) {
                            this.showToast(data.message || 'Data profil siswa berhasil diperbarui!', 'success');
                        } else {
                            this.showToast(data.message || 'Gagal memperbarui data profil.', 'error');
                        }
                    } catch (err) {
                        this.showToast('Kesalahan koneksi saat menyimpan data.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                onPhotoSelected(e) {
                    const file = e.target.files[0];
                    if (file) {
                        this.photoFile = file;
                        this.photoPreview = URL.createObjectURL(file);
                    }
                },

                async handleUploadPhoto() {
                    if (!this.photoFile || !this.token) return;
                    this.loading = true;
                    const formData = new FormData();
                    formData.append('foto', this.photoFile);

                    try {
                        const res = await fetch('/api-proxy/siswa/foto', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                            },
                            body: formData
                        });

                        const data = await res.json();
                        if (res.ok && (data.foto_url || data.success)) {
                            this.studentData.foto_url = data.foto_url || this.photoPreview;
                            this.showToast('Foto profil berhasil diunggah!', 'success');
                            this.openPhotoModal = false;
                            this.photoFile = null;
                            this.photoPreview = null;
                        } else {
                            this.showToast(data.message || 'Gagal mengunggah foto profil.', 'error');
                        }
                    } catch (err) {
                        this.showToast('Terjadi kesalahan saat upload foto.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                copyParentToWali() {
                    this.studentData.nama_wali = this.studentData.nama_ayah;
                    this.studentData.no_telp_wali = this.studentData.no_telp_ayah;
                    this.studentData.pekerjaan_wali = this.studentData.pekerjaan_ayah;
                    this.showToast('Data Wali berhasil disalin dari Data Ayah.', 'info');
                },

                calculateProgress() {
                    const fields = [
                        'nama_siswa', 'nisn', 'nik', 'tempat_lahir', 'tgl_lahir',
                        'agama', 'golongan_darah', 'no_wa_presensi',
                        'nama_ayah', 'pekerjaan_ayah', 'no_telp_ayah',
                        'nama_ibu', 'pekerjaan_ibu', 'no_telp_ibu',
                        'alamat'
                    ];
                    let filled = 0;
                    fields.forEach(f => {
                        if (this.studentData[f] && String(this.studentData[f]).trim() !== '') {
                            filled++;
                        }
                    });
                    return Math.round((filled / fields.length) * 100);
                },

                logout() {
                    localStorage.removeItem('ssv3_student_token');
                    this.token = '';
                    this.isLoggedIn = false;
                    this.showToast('Anda telah keluar dari aplikasi.', 'info');
                }
            };
        }
    </script>
</body>
</html>
