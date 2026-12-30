<?php require __DIR__ . '/partials/header.php'; ?>
<section class="form-panel">
  <h1>Login admin</h1>
  <p>Masuk untuk melihat dashboard pengelolaan pelatihan.</p>
  <?php if ($error): ?>
    <div class="message error" role="alert">
      <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>
  <form method="post" action="index.php?page=login">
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
        autocomplete="current-password"
      >
    </div>
    <button class="button" type="submit">Masuk</button>
  </form>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
