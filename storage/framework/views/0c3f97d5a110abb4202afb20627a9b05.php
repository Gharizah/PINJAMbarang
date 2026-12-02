<?php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin();
?>

<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">PB</div>
        <div class="sidebar-brand-text">
            <div class="sidebar-brand-title">PINJAM<span>barang</span></div>
            <div class="sidebar-brand-subtitle">Sistem Peminjaman</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php if($isAdmin): ?>
            <div class="sidebar-nav-label">Administrasi</div>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>
            <a href="<?php echo e(route('admin.items.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin.items.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/></svg>
                Barang
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="4"/><path d="M3 21a6 6 0 0 1 12 0"/><path d="M16 11a4 4 0 0 1 5 3"/><path d="M21 21v-1a4 4 0 0 0-3-3.87"/></svg>
                Pengguna
            </a>
            <a href="<?php echo e(route('admin.loans.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin.loans.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18M3 12h18M3 17h12"/></svg>
                Peminjaman
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 11a3 3 0 0 0 0-6M17 14a5 5 0 0 1 4 5"/></svg>
                Pengguna
            </a>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h7"/></svg>
                Pengaturan Kategori
            </a>
            <a href="<?php echo e(route('announcements.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('announcements.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                Pengumuman
            </a>
        <?php else: ?>
            <div class="sidebar-nav-label">Menu</div>
            <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Dashboard
            </a>
            <a href="<?php echo e(route('catalog.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('catalog.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                Katalog Barang
            </a>
            <a href="<?php echo e(route('loans.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('loans.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h18M3 12h18M3 17h12"/></svg>
                Peminjaman
            </a>
            <a href="<?php echo e(route('announcements.index')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('announcements.*') ? 'active' : ''); ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11l18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                Pengumuman
            </a>
        <?php endif; ?>

        <div class="sidebar-nav-label">Akun</div>
        <a href="<?php echo e(route('profile.show')); ?>" class="sidebar-nav-item <?php echo e(request()->routeIs('profile.*') ? 'active' : ''); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
            Profil
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user-card">
            <div class="sidebar-user-avatar"><?php echo e($user ? strtoupper(substr($user->name, 0, 1)) : '?'); ?></div>
            <div>
                <div class="sidebar-user-name"><?php echo e($user->name ?? 'Pengguna'); ?></div>
                <div class="sidebar-user-role"><?php echo e($isAdmin ? 'Admin' : ucfirst($user->user_type ?? 'user')); ?></div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="sidebar-logout-btn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Logout
            </button>
        </form>
    </div>
</aside>
<?php /**PATH C:\laragon-2\www\PINJAMbarang\resources\views/components/sidebar.blade.php ENDPATH**/ ?>