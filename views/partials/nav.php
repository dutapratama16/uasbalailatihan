<nav aria-label="Navigasi utama">
    <ul class="nav-list">
        <?php if (Session::login()): ?>
            <li><a href="index.php?page=dashboard">Dashboard</a></li>
            <li><a href="index.php">Jadwal pelatihan</a></li>
            <li><a href="buat_admin.php">Admin</a></li>
        <?php else: ?>
            <li><a href="index.php">Jadwal pelatihan</a></li>
            <li><a href="index.php?page=login">Login</a></li>
        <?php endif; ?>
        <li><a href="index.php?page=tentang">Tentang balai</a></li>
        <?php if (Session::login()): ?>
            <li>
                <form method="post" action="index.php?page=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="nav-button" type="submit">Keluar</button>
                </form>
            </li>
        <?php endif; ?>
    </ul>
</nav>
