<!-- SmartSchool Update Siswa v2.0 | Build: 2026-07-27 Direct-API -->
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
                    <svg x-show="toast.type === 'success'" class="w-5 h-5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <svg x-show="toast.type === 'error'" class="w-5 h-5 text-rose-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <svg x-show="toast.type === 'info'" class="w-5 h-5 text-sky-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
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

                    <button type="submit" :disabled="loading"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-700 hover:to-indigo-700 text-white font-bold rounded-xl text-sm shadow-lg shadow-brand-600/30 focus:outline-none focus:ring-2 focus:ring-brand-500/50 transition duration-200 flex items-center justify-center gap-2">
                        <svg x-show="loading" class="w-5 h-5 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                        </svg>
                        <span x-text="loading ? 'Memproses Authentication...' : 'Masuk ke Pengisian Form'"></span>
                        <svg x-show="!loading" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </button>
                </form>

                <!-- Information Banner: Tes Gaya Belajar VAK -->
                <div class="mt-6 bg-gradient-to-r from-violet-50 via-purple-50 to-indigo-50 border border-violet-200/90 rounded-2xl p-4 text-left shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-violet-600 flex items-center justify-center text-white flex-shrink-0 shadow-md shadow-violet-500/20 mt-0.5">
                            <i data-lucide="brain" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-extrabold text-violet-900">Tes Gaya Belajar Siswa</span>
                                <span class="px-2 py-0.5 text-[9px] font-extrabold bg-violet-600 text-white rounded-full uppercase tracking-wider">VAK Test</span>
                            </div>
                            <p class="text-[11px] text-slate-600 leading-relaxed mt-1">
                                Setelah memperbarui data profil mandiri, siswa akan mengikuti <strong>Tes Gaya Belajar (Visual, Auditori, Kinestetik)</strong> untuk mengetahui profil dan strategi belajar yang optimal.
                            </p>
                        </div>
                    </div>
                </div>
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
                                <svg x-show="loading" class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                                </svg>
                                <svg x-show="!loading" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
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

                    <button @click="activeTab = 'gayabelajar'; fetchGayaBelajar()"
                            class="px-5 py-3 rounded-xl text-xs font-bold flex items-center gap-2 whitespace-nowrap transition border relative"
                            :class="activeTab === 'gayabelajar' ? 'bg-violet-600 text-white border-violet-600 shadow-md shadow-violet-600/25' : 'bg-white text-slate-600 hover:text-slate-900 border-slate-200 hover:border-slate-300 shadow-sm'">
                        <i data-lucide="brain" class="w-4 h-4"></i>
                        <span>5. Gaya Belajar & Minat</span>
                        <template x-if="gayaBelajarResult">
                            <span class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-emerald-500 rounded-full border-2 border-white"></span>
                        </template>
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

                    <!-- TAB 5: GAYA BELAJAR & MINAT -->
                    <div x-show="activeTab === 'gayabelajar'" class="glass-panel p-6 sm:p-8 rounded-2xl border border-slate-200/90 shadow-sm space-y-6">
                        <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                                    <i data-lucide="brain" class="w-5 h-5 text-violet-600"></i>
                                    Profil Gaya Belajar & Minat Siswa
                                </h3>
                                <p class="text-xs text-slate-500 mt-1">Hasil tes gaya belajar VAK (Visual, Auditori, Kinestetik) berdasarkan kuesioner self-assessment.</p>
                            </div>
                            <!-- Jika BELUM pernah tes: Tombol Mulai Tes -->
                            <template x-if="!gayaBelajarResult">
                                <button type="button" @click="openGayaBelajarModalAfterSave()"
                                        class="px-4 py-2.5 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-xs font-bold rounded-xl flex items-center gap-2 transition shadow-md shadow-violet-600/20 whitespace-nowrap">
                                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                                    <span>Mulai Tes Gaya Belajar</span>
                                </button>
                            </template>
                            <!-- Jika SUDAH pernah tes: Badge Status Selesai -->
                            <template x-if="gayaBelajarResult">
                                <div class="px-3.5 py-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-bold flex items-center gap-2 whitespace-nowrap">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Tes Sudah Selesai (1x)</span>
                                </div>
                            </template>
                        </div>

                        <!-- Jika sudah ada hasil -->
                        <div x-show="gayaBelajarResult" class="space-y-6">
                            <!-- Hasil Dominan -->
                            <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                                <div class="p-5 text-center"
                                     :class="{
                                        'bg-gradient-to-br from-blue-50 to-sky-100 border-b border-blue-200': gayaBelajarResult?.dominant === 'Visual',
                                        'bg-gradient-to-br from-emerald-50 to-teal-100 border-b border-emerald-200': gayaBelajarResult?.dominant === 'Auditori',
                                        'bg-gradient-to-br from-orange-50 to-amber-100 border-b border-orange-200': gayaBelajarResult?.dominant === 'Kinestetik'
                                     }">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl mb-3 shadow-lg"
                                         :class="{
                                            'bg-blue-500 text-white shadow-blue-300': gayaBelajarResult?.dominant === 'Visual',
                                            'bg-emerald-500 text-white shadow-emerald-300': gayaBelajarResult?.dominant === 'Auditori',
                                            'bg-orange-500 text-white shadow-orange-300': gayaBelajarResult?.dominant === 'Kinestetik'
                                         }">
                                        <template x-if="gayaBelajarResult?.dominant === 'Visual'"><i data-lucide="eye" class="w-8 h-8"></i></template>
                                        <template x-if="gayaBelajarResult?.dominant === 'Auditori'"><i data-lucide="ear" class="w-8 h-8"></i></template>
                                        <template x-if="gayaBelajarResult?.dominant === 'Kinestetik'"><i data-lucide="hand" class="w-8 h-8"></i></template>
                                    </div>
                                    <p class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-1">Gaya Belajar Dominan</p>
                                    <h4 class="text-2xl font-extrabold text-slate-900" x-text="gayaBelajarResult?.dominant"></h4>
                                    <p class="text-xs text-slate-600 mt-2 max-w-sm mx-auto" x-text="gayaBelajarResult?.description"></p>
                                </div>
                                <!-- Skor Bar Chart -->
                                <div class="p-5 bg-white space-y-3">
                                    <p class="text-xs font-bold text-slate-700 mb-3">Distribusi Skor VAK:</p>
                                    <!-- Visual -->
                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-blue-700 flex items-center gap-1.5"><i data-lucide="eye" class="w-3.5 h-3.5"></i> Visual</span>
                                            <span class="text-xs font-mono font-bold text-slate-700" x-text="gayaBelajarResult?.skor?.visual + ' poin'"></span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-3">
                                            <div class="bg-blue-500 h-3 rounded-full transition-all duration-700" :style="'width: ' + ((gayaBelajarResult?.skor?.visual / 40) * 100) + '%'"></div>
                                        </div>
                                    </div>
                                    <!-- Auditori -->
                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-emerald-700 flex items-center gap-1.5"><i data-lucide="ear" class="w-3.5 h-3.5"></i> Auditori</span>
                                            <span class="text-xs font-mono font-bold text-slate-700" x-text="gayaBelajarResult?.skor?.auditori + ' poin'"></span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-3">
                                            <div class="bg-emerald-500 h-3 rounded-full transition-all duration-700" :style="'width: ' + ((gayaBelajarResult?.skor?.auditori / 40) * 100) + '%'"></div>
                                        </div>
                                    </div>
                                    <!-- Kinestetik -->
                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-bold text-orange-700 flex items-center gap-1.5"><i data-lucide="hand" class="w-3.5 h-3.5"></i> Kinestetik</span>
                                            <span class="text-xs font-mono font-bold text-slate-700" x-text="gayaBelajarResult?.skor?.kinestetik + ' poin'"></span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-3">
                                            <div class="bg-orange-500 h-3 rounded-full transition-all duration-700" :style="'width: ' + ((gayaBelajarResult?.skor?.kinestetik / 40) * 100) + '%'"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tips Belajar -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Visual Tips -->
                                <div class="rounded-xl p-4 bg-blue-50 border border-blue-200">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-7 h-7 rounded-lg bg-blue-500 flex items-center justify-center text-white"><i data-lucide="eye" class="w-4 h-4"></i></div>
                                        <span class="text-xs font-bold text-blue-800">Tips Visual</span>
                                    </div>
                                    <ul class="text-xs text-blue-700 space-y-1 list-disc list-inside">
                                        <li>Gunakan mind map & diagram</li>
                                        <li>Belajar dengan warna & highlight</li>
                                        <li>Tonton video pembelajaran</li>
                                        <li>Gunakan flashcard bergambar</li>
                                    </ul>
                                </div>
                                <!-- Auditori Tips -->
                                <div class="rounded-xl p-4 bg-emerald-50 border border-emerald-200">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-7 h-7 rounded-lg bg-emerald-500 flex items-center justify-center text-white"><i data-lucide="ear" class="w-4 h-4"></i></div>
                                        <span class="text-xs font-bold text-emerald-800">Tips Auditori</span>
                                    </div>
                                    <ul class="text-xs text-emerald-700 space-y-1 list-disc list-inside">
                                        <li>Dengarkan rekaman materi</li>
                                        <li>Diskusi & tanya jawab aktif</li>
                                        <li>Baca keras-keras saat belajar</li>
                                        <li>Gunakan podcast edukasi</li>
                                    </ul>
                                </div>
                                <!-- Kinestetik Tips -->
                                <div class="rounded-xl p-4 bg-orange-50 border border-orange-200">
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-7 h-7 rounded-lg bg-orange-500 flex items-center justify-center text-white"><i data-lucide="hand" class="w-4 h-4"></i></div>
                                        <span class="text-xs font-bold text-orange-800">Tips Kinestetik</span>
                                    </div>
                                    <ul class="text-xs text-orange-700 space-y-1 list-disc list-inside">
                                        <li>Praktik langsung & eksperimen</li>
                                        <li>Role play & simulasi</li>
                                        <li>Buat catatan tulis tangan</li>
                                        <li>Belajar sambil bergerak</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="text-center text-xs text-slate-400 pt-2">
                                <span x-text="gayaBelajarResult?.tanggal ? 'Tes dilakukan: ' + gayaBelajarResult.tanggal : ''"></span>
                            </div>
                        </div>

                        <!-- Jika belum ada hasil -->
                        <div x-show="!gayaBelajarResult" class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-violet-100 text-violet-600 mb-4">
                                <i data-lucide="brain" class="w-10 h-10"></i>
                            </div>
                            <h4 class="text-base font-extrabold text-slate-900 mb-2">Belum Ada Data Gaya Belajar</h4>
                            <p class="text-xs text-slate-500 max-w-sm mx-auto mb-6">Ikuti tes gaya belajar VAK singkat (10 soal) untuk mengetahui bagaimana cara belajar terbaik Anda!</p>
                            <button type="button" @click="openGayaBelajarModal = true"
                                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-violet-600/25 transition">
                                <i data-lucide="play-circle" class="w-5 h-5"></i>
                                Mulai Tes Sekarang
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
                            <svg x-show="loading" class="w-3.5 h-3.5 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                            </svg>
                            <span>Unggah Foto</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 4. MODAL TES GAYA BELAJAR VAK -->
        <div x-show="openGayaBelajarModal" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-900/60 backdrop-blur-sm"
             style="display:none">
            <div class="w-full max-w-2xl glass-panel rounded-2xl border border-slate-200 shadow-2xl shadow-violet-900/20 overflow-hidden flex flex-col" style="max-height:90vh">

                <!-- HEADER Modal -->
                <div class="bg-gradient-to-r from-violet-600 to-purple-600 p-5 flex items-center justify-between flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-white">
                            <i data-lucide="brain" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-white">Tes Gaya Belajar VAK</h3>
                            <p class="text-violet-200 text-xs">Visual · Auditori · Kinestetik</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <!-- Progress indicator -->
                        <template x-if="gaya_step === 'quiz'">
                            <div class="text-right">
                                <p class="text-white text-xs font-bold" x-text="'Soal ' + (gaya_currentQ + 1) + ' / ' + gaya_questions.length"></p>
                                <div class="w-24 bg-white/30 rounded-full h-1.5 mt-1">
                                    <div class="bg-white h-1.5 rounded-full transition-all duration-300" :style="'width: ' + (((gaya_currentQ + 1) / gaya_questions.length) * 100) + '%'"></div>
                                </div>
                            </div>
                        </template>
                        <button @click="closeGayaBelajarModal()" class="text-white/70 hover:text-white transition p-1">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>

                <!-- BODY: scrollable -->
                <div class="overflow-y-auto flex-1 p-6">

                    <!-- STEP: intro -->
                    <div x-show="gaya_step === 'intro'" class="text-center py-4 space-y-5">
                        <div class="grid grid-cols-3 gap-3 mb-2">
                            <div class="bg-blue-50 border border-blue-200 rounded-xl p-3 text-center">
                                <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center text-white mx-auto mb-2"><i data-lucide="eye" class="w-5 h-5"></i></div>
                                <p class="text-xs font-bold text-blue-800">Visual</p>
                                <p class="text-[11px] text-blue-600 mt-0.5">Belajar lewat melihat</p>
                            </div>
                            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-center">
                                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center text-white mx-auto mb-2"><i data-lucide="ear" class="w-5 h-5"></i></div>
                                <p class="text-xs font-bold text-emerald-800">Auditori</p>
                                <p class="text-[11px] text-emerald-600 mt-0.5">Belajar lewat mendengar</p>
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-3 text-center">
                                <div class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-white mx-auto mb-2"><i data-lucide="hand" class="w-5 h-5"></i></div>
                                <p class="text-xs font-bold text-orange-800">Kinestetik</p>
                                <p class="text-[11px] text-orange-600 mt-0.5">Belajar lewat gerakan</p>
                            </div>
                        </div>
                        <p class="text-sm text-slate-700 font-medium">Beri rating untuk <strong class="text-violet-700">30 pernyataan</strong> berikut sesuai kebiasaan belajar Anda yang sebenarnya.</p>
                        <p class="text-xs text-slate-500">Tidak ada jawaban benar atau salah. Jawab sejujur mungkin agar hasilnya akurat!</p>
                        <div class="grid grid-cols-4 gap-2 mt-1">
                            <div class="bg-slate-100 rounded-lg p-2 text-center">
                                <div class="text-lg font-black text-slate-400">1</div>
                                <div class="text-[10px] font-bold text-slate-500 leading-tight">Tidak Pernah</div>
                            </div>
                            <div class="bg-yellow-50 rounded-lg p-2 text-center border border-yellow-200">
                                <div class="text-lg font-black text-yellow-500">2</div>
                                <div class="text-[10px] font-bold text-yellow-700 leading-tight">Kadang-kadang</div>
                            </div>
                            <div class="bg-blue-50 rounded-lg p-2 text-center border border-blue-200">
                                <div class="text-lg font-black text-blue-500">3</div>
                                <div class="text-[10px] font-bold text-blue-700 leading-tight">Sering</div>
                            </div>
                            <div class="bg-emerald-50 rounded-lg p-2 text-center border border-emerald-200">
                                <div class="text-lg font-black text-emerald-500">4</div>
                                <div class="text-[10px] font-bold text-emerald-700 leading-tight">Selalu</div>
                            </div>
                        </div>
                        <button @click="startGayaQuiz()" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg shadow-violet-600/30 transition text-sm">
                            <i data-lucide="play-circle" class="w-5 h-5"></i>
                            Mulai Tes!
                        </button>
                    </div><!-- end intro step -->

                    <!-- STEP: quiz -->
                    <div x-show="gaya_step === 'quiz'" class="space-y-4">
                        <template x-if="gaya_questions.length > 0">
                            <div>
                                <!-- Header progress -->
                                <div class="bg-violet-50 border border-violet-200 rounded-xl p-3 mb-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-violet-600 text-white text-xs font-extrabold" x-text="gaya_currentQ + 1"></span>
                                            <span class="text-xs font-bold text-slate-600" x-text="'dari ' + gaya_questions.length + ' pernyataan'"></span>
                                        </div>
                                        <span class="text-xs font-mono font-bold text-violet-700"
                                              x-text="gaya_answers.filter(a => a > 0).length + ' terjawab'"></span>
                                    </div>
                                    <div class="w-full bg-violet-200 rounded-full h-2">
                                        <div class="bg-violet-600 h-2 rounded-full transition-all duration-500"
                                             :style="'width: ' + ((gaya_answers.filter(a => a > 0).length / gaya_questions.length) * 100) + '%'"></div>
                                    </div>
                                </div>

                                <!-- Pernyataan -->
                                <div class="bg-white border-2 border-slate-200 rounded-xl p-4 mb-5 shadow-sm">
                                    <p class="text-sm font-semibold text-slate-900 leading-relaxed" x-text="gaya_questions[gaya_currentQ]?.text"></p>
                                </div>

                                <!-- Likert Scale Buttons - 4 pilihan statis -->
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 text-center">Seberapa sering pernyataan ini berlaku untuk Anda?</p>
                                <div class="grid grid-cols-4 gap-2">
                                    <!-- 1: Tidak Pernah -->
                                    <button type="button" @click="rateGayaStatement(1)"
                                            class="flex flex-col items-center justify-center py-3 px-1 rounded-xl border-2 transition-all duration-200 font-bold text-center"
                                            :class="gaya_answers[gaya_currentQ] === 1
                                                ? 'border-slate-500 bg-slate-200 text-slate-800 shadow-md scale-105'
                                                : 'border-slate-300 bg-slate-50 hover:bg-slate-100 hover:border-slate-400 text-slate-600'">
                                        <span class="text-xl font-black">1</span>
                                        <span class="text-[9px] font-bold leading-tight mt-0.5">Tidak Pernah</span>
                                    </button>
                                    <!-- 2: Kadang-kadang -->
                                    <button type="button" @click="rateGayaStatement(2)"
                                            class="flex flex-col items-center justify-center py-3 px-1 rounded-xl border-2 transition-all duration-200 font-bold text-center"
                                            :class="gaya_answers[gaya_currentQ] === 2
                                                ? 'border-yellow-500 bg-yellow-200 text-yellow-900 shadow-md scale-105'
                                                : 'border-yellow-200 bg-yellow-50 hover:bg-yellow-100 hover:border-yellow-400 text-yellow-700'">
                                        <span class="text-xl font-black">2</span>
                                        <span class="text-[9px] font-bold leading-tight mt-0.5">Kadang</span>
                                    </button>
                                    <!-- 3: Sering -->
                                    <button type="button" @click="rateGayaStatement(3)"
                                            class="flex flex-col items-center justify-center py-3 px-1 rounded-xl border-2 transition-all duration-200 font-bold text-center"
                                            :class="gaya_answers[gaya_currentQ] === 3
                                                ? 'border-blue-500 bg-blue-200 text-blue-900 shadow-md scale-105'
                                                : 'border-blue-200 bg-blue-50 hover:bg-blue-100 hover:border-blue-400 text-blue-700'">
                                        <span class="text-xl font-black">3</span>
                                        <span class="text-[9px] font-bold leading-tight mt-0.5">Sering</span>
                                    </button>
                                    <!-- 4: Selalu -->
                                    <button type="button" @click="rateGayaStatement(4)"
                                            class="flex flex-col items-center justify-center py-3 px-1 rounded-xl border-2 transition-all duration-200 font-bold text-center"
                                            :class="gaya_answers[gaya_currentQ] === 4
                                                ? 'border-emerald-500 bg-emerald-200 text-emerald-900 shadow-md scale-105'
                                                : 'border-emerald-200 bg-emerald-50 hover:bg-emerald-100 hover:border-emerald-400 text-emerald-700'">
                                        <span class="text-xl font-black">4</span>
                                        <span class="text-[9px] font-bold leading-tight mt-0.5">Selalu</span>
                                    </button>
                                </div>

                                <!-- Navigation Prev / Next -->
                                <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-200">
                                    <button type="button"
                                            @click="gaya_currentQ > 0 ? gaya_currentQ-- : gaya_step = 'intro'"
                                            class="flex items-center gap-1.5 text-xs text-slate-500 hover:text-slate-800 font-bold transition px-3 py-2 rounded-lg hover:bg-slate-100">
                                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                                        <span x-text="gaya_currentQ > 0 ? 'Sebelumnya' : 'Ke Intro'"></span>
                                    </button>
                                    <template x-if="gaya_answers[gaya_currentQ] > 0 && gaya_currentQ < gaya_questions.length - 1">
                                        <button type="button"
                                                @click="gaya_currentQ++"
                                                class="flex items-center gap-1.5 text-xs text-violet-700 hover:text-violet-900 font-bold transition px-3 py-2 rounded-lg hover:bg-violet-50 border border-violet-200">
                                            <span>Berikutnya</span>
                                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </template>
                                    <template x-if="gaya_answers[gaya_currentQ] > 0 && gaya_currentQ === gaya_questions.length - 1 && gaya_answers.filter(a => a > 0).length === gaya_questions.length">
                                        <button type="button"
                                                @click="calculateVAK(); gaya_step = 'result'"
                                                class="flex items-center gap-1.5 text-xs text-white font-bold transition px-4 py-2 rounded-lg bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 shadow-md">
                                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i>
                                            <span>Lihat Hasil</span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div><!-- end quiz step -->


                    <!-- STEP: result -->
                    <div x-show="gaya_step === 'result'" class="space-y-4">
                        <!-- Category Badge -->
                        <div class="text-center py-2">
                            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold mb-3"
                                 :class="{
                                    'bg-violet-100 text-violet-800 border border-violet-300': gaya_tempResult?.category === 'Multimodal',
                                    'bg-blue-100 text-blue-800 border border-blue-300': gaya_tempResult?.dominant === 'Visual' && gaya_tempResult?.category !== 'Multimodal',
                                    'bg-emerald-100 text-emerald-800 border border-emerald-300': gaya_tempResult?.dominant === 'Auditori' && gaya_tempResult?.category !== 'Multimodal',
                                    'bg-orange-100 text-orange-800 border border-orange-300': gaya_tempResult?.dominant === 'Kinestetik' && gaya_tempResult?.category !== 'Multimodal'
                                 }">
                                <i data-lucide="award" class="w-3.5 h-3.5"></i>
                                <span x-text="gaya_tempResult?.category"></span>
                            </div>
                            <h4 class="text-2xl font-extrabold text-slate-900" x-text="gaya_tempResult?.dominant"></h4>
                            <p class="text-xs text-slate-500 mt-1" x-text="gaya_tempResult?.subtitle"></p>
                        </div>

                        <!-- Score Chart -->
                        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm space-y-3">
                            <p class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Profil Skor Detail</p>
                            <!-- Visual -->
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-xs font-bold text-blue-700 flex items-center gap-1">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i> Visual
                                        <template x-if="gaya_tempResult?.dominant === 'Visual'"><span class="ml-1 text-[9px] bg-blue-500 text-white px-1.5 py-0.5 rounded-full">DOMINAN</span></template>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-mono font-bold text-slate-600" x-text="gaya_tempResult?.skor?.visual + '/40'"></span>
                                        <span class="text-xs font-extrabold px-2 py-0.5 rounded-full bg-blue-100 text-blue-800" x-text="gaya_tempResult?.persen?.visual + '%'"></span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                    <div class="h-3 rounded-full transition-all duration-700 bg-gradient-to-r from-blue-400 to-blue-600"
                                         :style="'width: ' + gaya_tempResult?.persen?.visual + '%'"></div>
                                </div>
                                <div class="flex mt-1">
                                    <template x-for="i in 4" :key="i">
                                        <div class="text-[9px] text-slate-400 flex-1" :class="i === 1 ? 'text-left' : i === 4 ? 'text-right' : 'text-center'">
                                            <span x-text="[0,'Rendah','Sedang','Tinggi','Sangat Tinggi'][i]"></span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <!-- Auditori -->
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-xs font-bold text-emerald-700 flex items-center gap-1">
                                        <i data-lucide="ear" class="w-3.5 h-3.5"></i> Auditori
                                        <template x-if="gaya_tempResult?.dominant === 'Auditori'"><span class="ml-1 text-[9px] bg-emerald-500 text-white px-1.5 py-0.5 rounded-full">DOMINAN</span></template>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-mono font-bold text-slate-600" x-text="gaya_tempResult?.skor?.auditori + '/40'"></span>
                                        <span class="text-xs font-extrabold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800" x-text="gaya_tempResult?.persen?.auditori + '%'"></span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                    <div class="h-3 rounded-full transition-all duration-700 bg-gradient-to-r from-emerald-400 to-emerald-600"
                                         :style="'width: ' + gaya_tempResult?.persen?.auditori + '%'"></div>
                                </div>
                            </div>
                            <!-- Kinestetik -->
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-xs font-bold text-orange-700 flex items-center gap-1">
                                        <i data-lucide="hand" class="w-3.5 h-3.5"></i> Kinestetik
                                        <template x-if="gaya_tempResult?.dominant === 'Kinestetik'"><span class="ml-1 text-[9px] bg-orange-500 text-white px-1.5 py-0.5 rounded-full">DOMINAN</span></template>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-mono font-bold text-slate-600" x-text="gaya_tempResult?.skor?.kinestetik + '/40'"></span>
                                        <span class="text-xs font-extrabold px-2 py-0.5 rounded-full bg-orange-100 text-orange-800" x-text="gaya_tempResult?.persen?.kinestetik + '%'"></span>
                                    </div>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                                    <div class="h-3 rounded-full transition-all duration-700 bg-gradient-to-r from-orange-400 to-orange-600"
                                         :style="'width: ' + gaya_tempResult?.persen?.kinestetik + '%'"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Interpretasi & Deskripsi -->
                        <div class="rounded-xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="px-4 py-2.5 font-bold text-xs text-white flex items-center gap-1.5"
                                 :class="{
                                    'bg-blue-600': gaya_tempResult?.dominant === 'Visual',
                                    'bg-emerald-600': gaya_tempResult?.dominant === 'Auditori',
                                    'bg-orange-600': gaya_tempResult?.dominant === 'Kinestetik',
                                    'bg-violet-600': gaya_tempResult?.category === 'Multimodal'
                                 }">
                                <i data-lucide="book-open" class="w-3.5 h-3.5"></i>
                                Profil &amp; Interpretasi Gaya Belajar
                            </div>
                            <div class="p-4 bg-white">
                                <p class="text-xs text-slate-700 leading-relaxed" x-text="gaya_tempResult?.description"></p>
                                <div class="mt-3 pt-3 border-t border-slate-100">
                                    <p class="text-xs font-extrabold text-slate-700 mb-2">💡 Rekomendasi Strategi Belajar:</p>
                                    <ul class="space-y-1">
                                        <template x-for="tip in gaya_tempResult?.tips" :key="tip">
                                            <li class="flex items-start gap-2 text-xs text-slate-600">
                                                <span class="text-violet-500 font-bold mt-0.5">▸</span>
                                                <span x-text="tip"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800 flex items-start gap-2">
                            <i data-lucide="info" class="w-4 h-4 flex-shrink-0 mt-0.5"></i>
                            <span>Klik <strong>Simpan Hasil</strong> untuk menyimpan profil gaya belajar ini ke akun SmartSchool Anda.</span>
                        </div>
                    </div>

                </div><!-- end scrollable body -->

                <!-- FOOTER Modal -->
                <div class="border-t border-slate-200 bg-white/80 p-4 flex-shrink-0">
                    <!-- Intro footer -->
                    <template x-if="gaya_step === 'intro'">
                        <div class="flex justify-between items-center">
                            <p class="text-xs text-slate-500">⏱️ Estimasi: ~10 menit &bull; 30 pernyataan</p>
                            <button @click="closeGayaBelajarModal()" class="text-xs text-slate-500 hover:text-slate-700 underline">Lewati untuk sekarang</button>
                        </div>
                    </template>
                    <!-- Quiz footer -->
                    <template x-if="gaya_step === 'quiz'">
                        <div class="flex items-center justify-between">
                            <p class="text-xs text-slate-400">Klik angka 1-4 untuk memberi penilaian</p>
                            <template x-if="gaya_answers.filter(a => a > 0).length === gaya_questions.length">
                                <button type="button"
                                        @click="calculateVAK(); gaya_step = 'result'"
                                        class="text-xs font-bold text-violet-700 hover:text-violet-900 flex items-center gap-1 px-3 py-1.5 rounded-lg border border-violet-300 hover:bg-violet-50 transition">
                                    <i data-lucide="bar-chart-2" class="w-3.5 h-3.5"></i>
                                    Lihat Hasil
                                </button>
                            </template>
                        </div>
                    </template>
                    <!-- Result footer -->
                    <template x-if="gaya_step === 'result'">
                        <div>
                            <button type="button" @click="submitGayaBelajar()" :disabled="loading"
                                    class="w-full py-3 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-700 hover:to-purple-700 text-white text-xs font-bold rounded-xl flex items-center justify-center gap-2 transition shadow-md">
                                <svg x-show="loading" class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
                                </svg>
                                <svg x-show="!loading" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/>
                                    <polyline points="7 3 7 8 15 8"/>
                                </svg>
                                Simpan Hasil ke Profil
                            </button>
                        </div>
                    </template>
                </div>

            </div>
        </div>
    </div>

    <!-- Alpine App Logic -->
    <script>
        // ─── Konfigurasi API SmartSchool v3 ────────────────────────────────────────
        // CORS sudah Allow-Origin: * sehingga dapat dipanggil langsung dari browser
        const SMARTSCHOOL_API = '{{ rtrim(config("services.smartschool.api_url", "https://smartschoolv3-rev4-s1um9n.siswamusaba.my.id"), "/") }}/api';

        function studentApp() {
            return {
                isLoggedIn: false,
                token: '',
                loading: false,
                showPassword: false,
                activeTab: 'pribadi',
                openPhotoModal: false,
                openGayaBelajarModal: false,
                photoFile: null,
                photoPreview: null,
                toasts: [],

                // Gaya Belajar State
                gayaBelajarResult: null,
                gaya_step: 'intro',          // 'intro' | 'quiz' | 'result'
                gaya_currentQ: 0,
                gaya_tempResult: null,
                gaya_answers: [],

                // ─── Instrumen Tes Gaya Belajar VAK (30 pernyataan, Likert 4-poin) ────────
                // Berdasarkan: Fleming VARK Model, Dunn & Dunn Learning Style,
                // dan Rose & Nicholl Accelerated Learning Framework
                // dim: V=Visual, A=Auditori, K=Kinestetik
                // Skala: 1=Tidak Pernah, 2=Kadang-kadang, 3=Sering, 4=Selalu
                gaya_questions: [
                    // ── VISUAL (10 pernyataan) ──────────────────────────────────
                    { dim:'V', text:'Saya lebih mudah memahami materi baru jika disajikan dalam bentuk diagram, grafik, tabel, atau gambar.' },
                    { dim:'V', text:'Saat membuat catatan, saya menggunakan warna, highlight, garis bawah, atau simbol visual untuk membedakan informasi penting.' },
                    { dim:'V', text:'Saya dapat mengingat informasi lebih baik jika saya melihatnya secara tertulis atau tergambar, bukan hanya mendengar.' },
                    { dim:'V', text:'Saya lebih menyukai presentasi atau penjelasan guru yang menggunakan slide, video, animasi, atau gambar.' },
                    { dim:'V', text:'Saya sering membuat peta pikiran (mind map), bagan alir, atau sketsa untuk memahami hubungan antar konsep.' },
                    { dim:'V', text:'Saya mudah mengingat wajah, tampilan, warna, atau tata letak sebuah halaman buku daripada isinya.' },
                    { dim:'V', text:'Saya cenderung memvisualisasikan atau membayangkan gambaran mental dari konsep yang sedang saya pelajari.' },
                    { dim:'V', text:'Saya lebih mudah memahami instruksi atau petunjuk kerja jika tersedia dalam bentuk gambar langkah-langkah (ilustrasi).' },
                    { dim:'V', text:'Saya merasa lebih terbantu belajar mandiri melalui menonton video tutorial, animasi, atau presentasi visual.' },
                    { dim:'V', text:'Saya mudah terganggu saat belajar jika lingkungan sekitar penuh dengan gerakan atau warna yang tidak beraturan.' },

                    // ── AUDITORI (10 pernyataan) ───────────────────────────────
                    { dim:'A', text:'Saya lebih mudah memahami materi yang dijelaskan secara lisan oleh guru daripada membaca sendiri dari buku teks.' },
                    { dim:'A', text:'Saya sering mendiskusikan materi pelajaran dengan teman, orang tua, atau siapa saja sebelum atau sesudah belajar.' },
                    { dim:'A', text:'Saya dengan mudah mengingat melodi lagu, jingle iklan, atau ritme tertentu dalam waktu lama.' },
                    { dim:'A', text:'Saya sering membaca dengan bersuara keras, bergumam, atau mengulang-ulang informasi dalam kepala menggunakan kata-kata.' },
                    { dim:'A', text:'Saya aktif bertanya, menanggapi, dan berpartisipasi dalam sesi diskusi atau tanya jawab di kelas.' },
                    { dim:'A', text:'Saya lebih mudah mengingat dan mengikuti instruksi yang disampaikan secara lisan tanpa perlu menuliskannya.' },
                    { dim:'A', text:'Saya menikmati mendengarkan ceramah, podcast edukatif, rekaman materi, atau audio book sebagai cara belajar.' },
                    { dim:'A', text:'Saya sering menjelaskan ulang materi kepada diri sendiri atau kepada orang lain sebagai cara untuk memahaminya.' },
                    { dim:'A', text:'Saya mudah terganggu konsentrasinya oleh suara bising, percakapan orang lain, atau musik keras saat sedang belajar.' },
                    { dim:'A', text:'Saya merasa lebih percaya diri memahami suatu topik setelah mendengar penjelasan lisan daripada setelah membacanya.' },

                    // ── KINESTETIK (10 pernyataan) ─────────────────────────────
                    { dim:'K', text:'Saya belajar paling efektif ketika langsung mencoba, mempraktikkan, atau melakukan eksperimen sendiri.' },
                    { dim:'K', text:'Saya lebih suka kegiatan pembelajaran yang melibatkan gerakan fisik, seperti praktikum, demonstrasi, atau kunjungan lapangan.' },
                    { dim:'K', text:'Saya merasa tidak nyaman atau mudah bosan jika harus duduk diam mendengarkan ceramah dalam waktu lebih dari 30 menit.' },
                    { dim:'K', text:'Saya sering melakukan gerakan kecil tanpa sadar saat berpikir, seperti mengetuk meja, menggoyangkan kaki, atau mencoret-coret.' },
                    { dim:'K', text:'Saya lebih mudah mengingat bagaimana cara melakukan sesuatu (prosedur) daripada mengingat fakta atau teori.' },
                    { dim:'K', text:'Saya lebih suka tugas atau ujian yang bersifat praktik langsung, proyek, atau portofolio daripada ujian teori tertulis.' },
                    { dim:'K', text:'Saya mudah memahami konsep abstrak ketika disajikan melalui permainan peran, simulasi, atau contoh nyata dalam kehidupan.' },
                    { dim:'K', text:'Saya lebih suka membuat catatan dengan menulis tangan daripada mengetik, karena gerakan menulis membantu saya mengingat.' },
                    { dim:'K', text:'Saya merasa belajar lebih menyenangkan dan efektif jika dilakukan di luar kelas atau dengan aktivitas yang bervariasi.' },
                    { dim:'K', text:'Saya mudah memahami materi baru melalui contoh konkret, demonstrasi langsung, atau mencoba sendiri sebelum teori dijelaskan.' }
                ],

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
                        // Panggil langsung ke SmartSchool API (CORS sudah Allow-Origin: *)
                        const res = await fetch(SMARTSCHOOL_API + '/login', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                role: this.loginForm.role,
                                id: this.loginForm.id,
                                password: this.loginForm.password
                            })
                        });

                        let data;
                        const text = await res.text();
                        try {
                            data = JSON.parse(text);
                        } catch (e) {
                            throw new Error('Server API tidak merespon dengan JSON. (Status: ' + res.status + ')');
                        }

                        if (data.success && data.token) {
                            this.token = data.token;
                            localStorage.setItem('ssv3_student_token', data.token);
                            this.isLoggedIn = true;
                            this.showToast('Login berhasil! Selamat datang, ' + (data.user?.nama || ''), 'success');
                            await this.fetchStudentProfile();
                        } else {
                            this.showToast(data.message || 'Login gagal. Periksa kembali NIS/Password Anda.', 'error');
                        }
                    } catch (err) {
                        this.showToast(err.message || 'Gagal terhubung ke server API.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async fetchStudentProfile() {
                    if (!this.token) return;
                    this.loading = true;
                    try {
                        const res = await fetch(SMARTSCHOOL_API + '/mobile/siswa/profil', {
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
                        const res = await fetch(SMARTSCHOOL_API + '/mobile/siswa/profil', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.studentData)
                        });

                        const data = await res.json();
                        if (res.ok && (data.success !== false)) {
                            this.showToast(data.message || 'Data profil siswa berhasil diperbarui!', 'success');
                            // Tampilkan modal tes gaya belajar HANYA jika siswa BELUM pernah tes
                            if (!this.gayaBelajarResult) {
                                setTimeout(() => {
                                    this.openGayaBelajarModalAfterSave();
                                }, 800);
                            }
                        } else {
                            this.showToast(data.message || 'Gagal memperbarui data profil.', 'error');
                        }
                    } catch (err) {
                        this.showToast('Kesalahan koneksi saat menyimpan data.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                openGayaBelajarModalAfterSave() {
                    // Cek jika siswa sudah pernah mengerjakan tes
                    if (this.gayaBelajarResult) {
                        this.showToast('Anda sudah menyelesaikan Tes Gaya Belajar. Tes hanya dapat dilakukan 1 kali.', 'info');
                        return;
                    }
                    // Reset state tes ke awal
                    this.gaya_step = 'intro';
                    this.gaya_currentQ = 0;
                    this.gaya_answers = Array(this.gaya_questions.length).fill(0);
                    this.gaya_tempResult = null;
                    this.openGayaBelajarModal = true;
                    this.$nextTick(() => lucide.createIcons());
                },

                startGayaQuiz() {
                    // Acak (shuffle) pertanyaan menggunakan Fisher-Yates shuffle
                    for (let i = this.gaya_questions.length - 1; i > 0; i--) {
                        const j = Math.floor(Math.random() * (i + 1));
                        [this.gaya_questions[i], this.gaya_questions[j]] = [this.gaya_questions[j], this.gaya_questions[i]];
                    }
                    this.gaya_step = 'quiz';
                    this.gaya_currentQ = 0;
                    this.gaya_answers = Array(this.gaya_questions.length).fill(0);
                    this.gaya_tempResult = null;
                    this.$nextTick(() => lucide.createIcons());
                },

                closeGayaBelajarModal() {
                    this.openGayaBelajarModal = false;
                    this.$nextTick(() => lucide.createIcons());
                },

                rateGayaStatement(value) {
                    // Set jawaban untuk soal saat ini
                    this.gaya_answers[this.gaya_currentQ] = value;
                    // Auto-advance ke soal berikutnya setelah 300ms (UX smooth)
                    setTimeout(() => {
                        if (this.gaya_currentQ < this.gaya_questions.length - 1) {
                            this.gaya_currentQ++;
                        }
                        // Jika semua sudah dijawab, tampilkan tombol Lihat Hasil
                        this.$nextTick(() => lucide.createIcons());
                    }, 300);
                },

                calculateVAK() {
                    // ── Hitung skor per dimensi (max 40 per dimensi, 10 soal × 4 poin) ─────
                    let V = 0, A = 0, K = 0;
                    this.gaya_questions.forEach((q, i) => {
                        const ans = this.gaya_answers[i] || 0;
                        if (q.dim === 'V') V += ans;
                        else if (q.dim === 'A') A += ans;
                        else if (q.dim === 'K') K += ans;
                    });

                    const maxScore = 40; // 10 soal × 4 poin max
                    const pV = Math.round((V / maxScore) * 100);
                    const pA = Math.round((A / maxScore) * 100);
                    const pK = Math.round((K / maxScore) * 100);

                    // ── Tentukan kategori & gaya dominan ─────────────────────────────────
                    const scores = [{dim:'Visual',v:V},{dim:'Auditori',v:A},{dim:'Kinestetik',v:K}];
                    scores.sort((a,b) => b.v - a.v);
                    const highest = scores[0];
                    const second  = scores[1];
                    const third   = scores[2];

                    let dominant, category, subtitle;
                    const gap12 = highest.v - second.v;
                    const gap13 = highest.v - third.v;

                    if (gap13 <= 4) {
                        // Semua skor sangat dekat → Multimodal
                        dominant = 'Multimodal';
                        category = 'Gaya Multimodal';
                        subtitle = 'Anda memiliki fleksibilitas belajar yang tinggi di semua modalitas';
                    } else if (gap12 <= 4) {
                        // Dua dimensi tertinggi hampir sama → Bimodal
                        dominant = highest.dim + '-' + second.dim;
                        category = 'Gaya Bimodal';
                        subtitle = 'Anda memiliki dua gaya belajar yang sama-sama kuat';
                    } else {
                        // Satu dimensi jelas dominan
                        dominant = highest.dim;
                        category = 'Gaya Dominan';
                        subtitle = 'Anda memiliki satu gaya belajar yang sangat menonjol';
                    }

                    // ── Level per dimensi (untuk interpretasi) ──────────────────────────
                    const levelOf = (s) => s >= 36 ? 'Sangat Tinggi' : s >= 28 ? 'Tinggi' : s >= 20 ? 'Sedang' : 'Rendah';

                    // ── Deskripsi & tips berdasarkan hasil ───────────────────────────────
                    const descMap = {
                        'Visual': `Anda adalah seorang pelajar Visual yang kuat (skor ${pV}%). Otak Anda memproses informasi paling efisien melalui rangsangan visual seperti gambar, warna, diagram, dan tata letak spasial. Anda cenderung berpikir dalam gambar dan mudah mengingat apa yang Anda lihat. Lingkungan belajar yang rapi dan terstruktur secara visual sangat mendukung konsentrasi Anda.`,
                        'Auditori': `Anda adalah seorang pelajar Auditori yang kuat (skor ${pA}%). Sistem pendengaran Anda adalah jalur utama masuknya informasi ke dalam memori. Anda belajar paling baik melalui mendengarkan, berbicara, berdiskusi, dan menjelaskan. Ritme, nada, dan kata-kata sangat membantu Anda dalam memahami dan mengingat materi.`,
                        'Kinestetik': `Anda adalah seorang pelajar Kinestetik yang kuat (skor ${pK}%). Anda belajar melalui pengalaman langsung, sentuhan, dan gerakan fisik. Memori Anda bekerja paling baik ketika ada keterlibatan tubuh dan emosi dalam proses belajar. Anda cenderung lebih menyukai belajar dengan melakukan daripada hanya melihat atau mendengar.`,
                        'Multimodal': `Anda memiliki profil belajar Multimodal yang seimbang (V:${pV}%, A:${pA}%, K:${pK}%). Ini artinya Anda sangat fleksibel dan dapat menyesuaikan gaya belajar dengan berbagai situasi. Anda dapat memanfaatkan beragam metode belajar secara efektif dan mampu beradaptasi dengan cara penyajian materi yang berbeda-beda.`,
                        'Visual-Auditori': `Anda memiliki kekuatan gaya belajar Visual dan Auditori (Bimodal). Anda belajar paling baik ketika informasi disajikan secara visual DAN dijelaskan secara lisan. Kombinasi membaca sambil mendengarkan penjelasan adalah strategi optimal Anda.`,
                        'Visual-Kinestetik': `Anda memiliki kekuatan gaya belajar Visual dan Kinestetik (Bimodal). Anda belajar paling baik melalui kombinasi melihat dan melakukan. Demonstrasi visual yang dapat Anda ikuti secara praktik adalah pendekatan belajar terbaik Anda.`,
                        'Auditori-Kinestetik': `Anda memiliki kekuatan gaya belajar Auditori dan Kinestetik (Bimodal). Anda belajar paling baik melalui diskusi yang melibatkan praktik langsung. Belajar kelompok dengan kegiatan aktif sangat cocok untuk profil belajar Anda.`,
                        'Kinestetik-Visual': `Anda memiliki kekuatan gaya belajar Kinestetik dan Visual (Bimodal). Demonstrasi visual yang dapat Anda ikuti secara praktik adalah pendekatan belajar terbaik Anda.`,
                        'Kinestetik-Auditori': `Anda memiliki kekuatan gaya belajar Kinestetik dan Auditori (Bimodal). Belajar kelompok dengan kegiatan aktif sangat cocok untuk profil belajar Anda.`,
                        'Auditori-Visual': `Anda memiliki kekuatan gaya belajar Auditori dan Visual (Bimodal). Kombinasi mendengarkan penjelasan sambil melihat tampilan visual adalah strategi optimal Anda.`,
                    };

                    const tipsMap = {
                        'Visual': [
                            'Buat mind map, bagan, atau diagram untuk setiap topik yang dipelajari',
                            'Gunakan stabilo berbeda warna untuk menandai kategori informasi berbeda',
                            'Konversi catatan teks menjadi infografis atau skema visual',
                            'Pilih buku teks yang kaya ilustrasi, grafik, dan foto',
                            'Manfaatkan video tutorial YouTube atau animasi edukasi',
                            'Duduk di bagian depan kelas agar dapat melihat papan tulis dengan jelas',
                            'Susun ruang belajar agar rapi dan terorganisir untuk meminimalkan distraksi'
                        ],
                        'Auditori': [
                            'Rekam penjelasan guru lalu putar ulang saat belajar mandiri',
                            'Baca materi dengan suara keras atau bisikkan saat menghafalkan',
                            'Bentuk kelompok belajar untuk mendiskusikan dan memperdebatkan materi',
                            'Jelaskan konsep yang baru dipelajari kepada teman sebaya (peer teaching)',
                            'Manfaatkan podcast edukasi, audiobook, atau ceramah online',
                            'Buat jingle, rima, atau ritme untuk menghafalkan rumus atau daftar',
                            'Minta guru menjelaskan ulang secara lisan jika ada konsep yang belum dipahami'
                        ],
                        'Kinestetik': [
                            'Prioritaskan kegiatan praktikum, eksperimen, dan simulasi dalam belajar',
                            'Kerjakan banyak soal latihan dan contoh soal secara aktif',
                            'Gunakan objek fisik, model 3D, atau alat peraga saat mempelajari konsep abstrak',
                            'Ambil jeda aktif setiap 20-30 menit: berdiri, stretching, atau berjalan sebentar',
                            'Buat catatan tangan secara aktif daripada mengetik atau hanya membaca',
                            'Manfaatkan kegiatan bermain peran (role play) untuk simulasi skenario nyata',
                            'Hubungkan setiap materi dengan pengalaman atau kejadian nyata dalam hidupmu'
                        ],
                        'Multimodal': [
                            'Manfaatkan fleksibilitas Anda: variasikan metode belajar setiap sesi',
                            'Identifikasi metode mana yang paling efektif untuk jenis materi tertentu',
                            'Kombinasikan catatan visual dengan diskusi lisan dan latihan praktik',
                            'Jadikan dirimu fasilitator belajar kelompok karena Anda bisa memahami semua gaya',
                            'Gunakan berbagai media belajar: buku, video, podcast, dan latihan soal'
                        ]
                    };

                    const dominantForDesc = dominant.includes('-') ? dominant : dominant;
                    const dominantForTips = dominant === 'Multimodal' ? 'Multimodal'
                        : dominant.includes('Visual') ? 'Visual'
                        : dominant.includes('Auditori') ? 'Auditori'
                        : 'Kinestetik';

                    this.gaya_tempResult = {
                        dominant:    dominant,
                        category:    category,
                        subtitle:    subtitle,
                        skor:        { visual: V, auditori: A, kinestetik: K },
                        persen:      { visual: pV, auditori: pA, kinestetik: pK },
                        level:       { visual: levelOf(V), auditori: levelOf(A), kinestetik: levelOf(K) },
                        description: descMap[dominant] || descMap[dominantForTips] || '',
                        tips:        tipsMap[dominantForTips] || tipsMap['Multimodal'],
                        tanggal:     new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })
                    };
                    this.$nextTick(() => lucide.createIcons());
                },

                async fetchGayaBelajar() {
                    if (!this.token) return;
                    try {
                        const res = await fetch(SMARTSCHOOL_API + '/mobile/siswa/gaya-belajar', {
                            method: 'GET',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Accept': 'application/json'
                            }
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data.data) {
                                const d = data.data;
                                const dominant = d.gaya_dominan || d.dominant || '';
                                const pV = d.persen_visual   || (d.skor_visual   ? Math.round((d.skor_visual/40)*100)   : 0);
                                const pA = d.persen_auditori || (d.skor_auditori ? Math.round((d.skor_auditori/40)*100) : 0);
                                const pK = d.persen_kinestetik || (d.skor_kinestetik ? Math.round((d.skor_kinestetik/40)*100) : 0);

                                const descMap = {
                                    'Visual': `Anda adalah seorang pelajar Visual yang kuat (skor ${pV}%). Otak Anda memproses informasi paling efisien melalui rangsangan visual seperti gambar, warna, diagram, dan tata letak spasial.`,
                                    'Auditori': `Anda adalah seorang pelajar Auditori yang kuat (skor ${pA}%). Sistem pendengaran Anda adalah jalur utama masuknya informasi ke dalam memori. Anda belajar paling baik melalui mendengarkan, berbicara, dan berdiskusi.`,
                                    'Kinestetik': `Anda adalah seorang pelajar Kinestetik yang kuat (skor ${pK}%). Anda belajar melalui pengalaman langsung, sentuhan, dan gerakan fisik. Memori Anda bekerja paling baik ketika ada keterlibatan tubuh dalam proses belajar.`,
                                    'Multimodal': `Anda memiliki profil belajar Multimodal yang seimbang. Anda sangat fleksibel dan dapat menyesuaikan gaya belajar dengan berbagai situasi.`
                                };
                                const tipsMap = {
                                    'Visual':['Buat mind map dan diagram untuk setiap topik','Gunakan warna berbeda untuk kategori informasi berbeda','Manfaatkan video tutorial dan animasi edukasi','Duduk di depan agar dapat melihat papan tulis dengan jelas'],
                                    'Auditori':['Rekam penjelasan guru dan putar ulang saat belajar','Diskusikan materi dengan teman (peer teaching)','Buat jingle/rima untuk menghafalkan rumus','Minta guru menjelaskan ulang jika ada yang belum dipahami'],
                                    'Kinestetik':['Prioritaskan praktikum dan simulasi dalam belajar','Kerjakan banyak soal latihan secara aktif','Ambil jeda aktif setiap 20-30 menit saat belajar','Hubungkan materi dengan pengalaman nyata dalam hidup'],
                                    'Multimodal':['Variasikan metode belajar setiap sesi','Kombinasikan catatan visual, diskusi lisan, dan latihan praktik','Jadilah fasilitator belajar kelompok']
                                };
                                const dominantKey = Object.keys(descMap).find(k => dominant.includes(k)) || dominant;

                                this.gayaBelajarResult = {
                                    dominant:    dominant,
                                    category:    d.kategori || 'Gaya Dominan',
                                    subtitle:    'Data diambil dari riwayat tes sebelumnya',
                                    skor:        { visual: d.skor_visual||0, auditori: d.skor_auditori||0, kinestetik: d.skor_kinestetik||0 },
                                    persen:      { visual: pV, auditori: pA, kinestetik: pK },
                                    description: descMap[dominantKey] || '',
                                    tips:        tipsMap[dominantKey] || tipsMap['Multimodal'],
                                    tanggal:     d.created_at ? new Date(d.created_at).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'}) : ''
                                };
                                this.$nextTick(() => lucide.createIcons());
                            }
                        }
                    } catch (err) {
                        console.warn('Gagal fetch gaya belajar:', err.message);
                    }
                },

                async submitGayaBelajar() {
                    if (!this.token || !this.gaya_tempResult) return;
                    this.loading = true;
                    try {
                        // Kirim payload lengkap ke API SmartSchool
                        const payload = {
                            // Field utama sesuai standar API
                            gaya_dominan:    this.gaya_tempResult.dominant,
                            skor_visual:     this.gaya_tempResult.skor.visual,
                            skor_auditori:   this.gaya_tempResult.skor.auditori,
                            skor_kinestetik: this.gaya_tempResult.skor.kinestetik,
                            persen_visual:    this.gaya_tempResult.persen.visual,
                            persen_auditori:  this.gaya_tempResult.persen.auditori,
                            persen_kinestetik:this.gaya_tempResult.persen.kinestetik,
                            kategori:         this.gaya_tempResult.category,
                            // Field alternatif
                            dominant:  this.gaya_tempResult.dominant,
                            skor:      this.gaya_tempResult.skor,
                            persen:    this.gaya_tempResult.persen,
                            // Rekam jawaban mentah (array 30 nilai 1-4)
                            jawaban:   this.gaya_answers,
                            jumlah_soal: this.gaya_questions.length
                        };

                        const res = await fetch(SMARTSCHOOL_API + '/mobile/siswa/gaya-belajar/submit', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(payload)
                        });

                        const data = await res.json();
                        if (res.ok && (data.success !== false)) {
                            // Simpan hasil ke state lokal
                            this.gayaBelajarResult = { ...this.gaya_tempResult };
                            this.showToast('✅ Profil gaya belajar berhasil disimpan! Dominan: ' + this.gaya_tempResult.dominant, 'success');
                            this.openGayaBelajarModal = false;
                            // Pindah ke tab gaya belajar untuk menampilkan hasilnya
                            this.activeTab = 'gayabelajar';
                            this.$nextTick(() => lucide.createIcons());
                        } else {
                            this.showToast(data.message || 'Gagal menyimpan hasil gaya belajar ke server.', 'error');
                        }
                    } catch (err) {
                        this.showToast('Kesalahan koneksi saat menyimpan hasil gaya belajar.', 'error');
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
                        const res = await fetch(SMARTSCHOOL_API + '/mobile/siswa/foto', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.token,
                                'Accept': 'application/json'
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
                    this.gayaBelajarResult = null;
                    this.showToast('Anda telah keluar dari aplikasi.', 'info');
                }
            };
        }
    </script>
</body>
</html>
