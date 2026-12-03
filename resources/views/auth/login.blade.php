<x-layout title="Login">
    <div class="auth-shell">
        {{-- Panel kiri brand --}}
        <div class="auth-left hidden md:flex">
            <div class="relative z-10">
                <div class="sidebar-brand-icon !w-12 !h-12 !text-lg mb-6">PB</div>
                <h1 class="text-3xl font-extrabold text-white leading-tight mb-3">
                    PINJAM<span class="text-blue-300">barang</span>
                </h1>
                <p class="text-white/70 text-sm max-w-sm leading-relaxed">
<<<<<<< HEAD
                    Sistem peminjaman barang untuk siswa, guru, dan admin. Kelola inventaris
                    dan pantau peminjaman dalam satu tempat.
=======
                    Sistem peminjaman barang untuk siswa, guru, dan admin. Kelola inventaris,
                    pantau peminjaman, dan ikuti pengumuman dalam satu tempat.
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
                </p>
                <ul class="mt-6 space-y-2 text-white/80 text-sm">
                    <li>• Katalog barang lengkap</li>
                    <li>• Pengajuan & pelacakan peminjaman</li>
                    <li>• Peran admin & user</li>
                </ul>
            </div>
        </div>

        {{-- Panel kanan form --}}
        <div class="auth-right !w-full md:!w-[58%]">
            <div class="auth-card">
                <div class="auth-card-eyebrow">PINJAMbarang</div>
                <h2 class="auth-card-title">Masuk</h2>
                <p class="auth-card-subtitle">Masuk dengan email atau username dan password Anda.</p>

                <x-flash />

                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <x-input name="login" label="Email atau username" placeholder="admin atau admin@example.com" required autofocus />

                    <x-input name="password" type="password" label="Password" placeholder="••••••••" required />

                    <div class="flex items-center justify-between mb-5">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="rounded border-app-border">
                            Ingat saya
                        </label>
                    </div>

                    <x-button type="submit" class="w-full !justify-center !py-2.5">Masuk</x-button>
                </form>

                <div class="auth-divider">atau</div>

                <p class="text-center text-sm text-app-muted">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-brand-accent font-semibold hover:underline">Daftar</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>


