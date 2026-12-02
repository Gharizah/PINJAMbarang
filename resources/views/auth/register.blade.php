<x-layout title="Register">
    <div class="auth-shell">
        <div class="auth-left hidden md:flex">
            <div class="relative z-10">
                <div class="sidebar-brand-icon !w-12 !h-12 !text-lg mb-6">PB</div>
                <h1 class="text-3xl font-extrabold text-white leading-tight mb-3">Buat Akun</h1>
                <p class="text-white/70 text-sm max-w-sm">Daftar sebagai siswa atau guru untuk mulai meminjam barang.</p>
            </div>
        </div>

        <div class="auth-right !w-full md:!w-[58%]">
            <div class="auth-card auth-register-card">
                <div class="auth-card-eyebrow">PINJAMbarang</div>
                <h2 class="auth-card-title">Daftar</h2>
                <p class="auth-card-subtitle">Isi data diri Anda.</p>

                <x-flash />

                <form method="POST" action="{{ route('register.store') }}">
                    @csrf
                    <div class="auth-register-grid">
                        <x-input name="username" label="Username" required maxlength="50" />
                        <x-input name="name" label="Nama" required maxlength="100" />
                        <x-input name="email" type="email" label="Email" required maxlength="120" />
                        <x-input name="phone" label="Telepon" maxlength="20" />
                        <x-input name="class_unit" label="Rombel" maxlength="50" />
                        <x-input name="nis" label="NIS" maxlength="30" />
                        <x-select name="user_type" label="Tipe" :options="['siswa' => 'Siswa', 'guru' => 'Guru']" value="siswa" />
                        <div></div>
                        <x-input name="password" type="password" label="Password" required minlength="8" />
                        <x-input name="password_confirmation" type="password" label="Konfirmasi Password" required minlength="8" />
                    </div>

                    <x-button type="submit" class="w-full !justify-center !py-2.5">Daftar</x-button>
                </form>

                <p class="text-center text-sm text-app-muted mt-4">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-brand-accent font-semibold hover:underline">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>
