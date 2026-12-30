<?php require __DIR__ . '/partials/header.php'; ?>
<section class="form-panel">
  <h1>Buat akun admin</h1>
  <p>Form ini hanya dipakai sekali setelah database siap.</p>
  <?php if ($error): ?>
    <div class="message error" role="alert">
      <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>
  <?php if ($success): ?>
    <div class="message success" role="status">
      <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>
  <form method="post" action="buat_admin.php">
    <input
      type="hidden"
      name="csrf_token"
      value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>"
    >
    <div class="form-field">
      <label for="username">Username</label>
      <input
        id="username"
        name="username"
        type="text"
        value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>"
        required
        minlength="4"
        autocomplete="username"
      >
    </div>
    <div class="form-field">
      <label for="password">Password</label>
      <input
        id="password"
        name="password"
        type="password"
        required
        minlength="8"
        autocomplete="new-password"
      >
    </div>
    <div class="form-field">
      <label for="password_confirmation">Ulangi password</label>
      <input
        id="password_confirmation"
        name="password_confirmation"
        type="password"
        required
        minlength="8"
        autocomplete="new-password"
      >
    </div>
    <button class="button" type="submit">Buat admin</button>
  </form>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
