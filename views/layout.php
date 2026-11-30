<?php /** @var App\Core\View $this */ ?>
<!doctype html>
<html lang="tg">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $this->e($title ?? 'FoodGo — расонидани хӯрок') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&family=Unbounded:wght@700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $this->url('/assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
  <!-- Декоративные блобы -->
  <div class="blob b1"></div>
  <div class="blob b2"></div>
  <div class="blob b3"></div>

  <!-- ШАПКА -->
  <header>
    <a href="<?= $this->url('/') ?>" class="logo" style="text-decoration:none;color:inherit;flex-shrink:0;">
      Food<span>Go</span>
    </a>

    <!-- Навигация -->
    <nav style="display:flex;gap:12px;align-items:center;">
      <a href="<?= $this->url('/') ?>" class="nav-link <?= ($active ?? '') === 'home' ? 'active' : '' ?>">Асосӣ</a>
      <a href="<?= $this->url('/restaurants') ?>" class="nav-link <?= ($active ?? '') === 'restaurants' ? 'active' : '' ?>">Ресторанҳо</a>
      <a href="<?= $this->url('/menu-items') ?>" class="nav-link <?= ($active ?? '') === 'menu' ? 'active' : '' ?>">Меню</a>

      <?php
      $navUser = null;
      if (!empty($_SESSION['uid'])) {
          $navSt = App\Core\Database::connection()->prepare('SELECT id, name, role FROM users WHERE id = ?');
          $navSt->execute([$_SESSION['uid']]);
          $navUser = $navSt->fetch() ?: null;
      }
      ?>

      <?php if (!$navUser || $navUser['role'] === 'customer'): ?>
        <!-- Ссылка на корзину со счётчиком из сессии -->
        <a href="<?= $this->url('/cart') ?>" class="nav-link <?= ($active ?? '') === 'cart' ? 'active' : '' ?>" style="position:relative;">
          🛒 Сабад
          <?php
          $cartCount = array_sum($_SESSION['cart'] ?? []);
          if ($cartCount > 0): ?>
            <span style="position:absolute;top:-8px;right:-12px;background:var(--co);color:white;border-radius:99px;padding:2px 7px;font-size:11px;font-weight:700;">
              <?= $cartCount ?>
            </span>
          <?php endif; ?>
        </a>
      <?php endif; ?>

      <!-- Кнопка входа/выхода и роли -->
      <?php if ($navUser): ?>
        <span style="font-size:14px;color:var(--mu);">👋 <?= $this->e($navUser['name']) ?></span>
        <?php if ($navUser['role'] === 'customer'): ?>
          <a href="<?= $this->url('/orders') ?>" class="nav-link <?= ($active ?? '') === 'orders' ? 'active' : '' ?>">Фармоишҳо</a>
        <?php else: ?>
          <a href="<?= $this->url('/dash') ?>" class="nav-link <?= ($active ?? '') === 'dash' ? 'active' : '' ?>">Панел</a>
        <?php endif; ?>
        <a href="<?= $this->url('/logout') ?>" class="nav-link">Баромад</a>
      <?php else: ?>
        <a href="<?= $this->url('/login') ?>" class="nav-link <?= ($active ?? '') === 'login' ? 'active' : '' ?>">Ворид</a>
      <?php endif; ?>
    </nav>
  </header>

  <!-- Уведомления из сессии (flash messages) -->
  <?php if (!empty($_SESSION['flash'])): ?>
    <div style="max-width:1200px;margin:20px auto 0;padding:0 5vw;">
      <?php foreach ($_SESSION['flash'] as $msg): ?>
        <div class="toast" style="position:relative;transform:none;left:auto;bottom:auto;margin-bottom:8px;">
          <?= $this->e($msg) ?>
        </div>
      <?php endforeach; ?>
      <?php unset($_SESSION['flash']); // очищаем после показа ?>
    </div>
  <?php endif; ?>

  <!-- ОСНОВНОЙ КОНТЕНТ (без id="app", PHP сам рендерит) -->
  <main>
    <?= $content ?? '' ?>
  </main>

  <!-- ПОДВАЛ -->
  <footer>
    FoodGo © <?= date('Y') ?> — Технология ва забонҳои интернет барномасозӣ
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Минимальный JS: только toast и confirm -->
  <script>
    function toast(message, type = 'success') {
      const el = document.createElement('div');
      el.className = 'toast ' + type;
      el.textContent = message;
      document.body.appendChild(el);
      setTimeout(() => el.remove(), 3000);
    }
    function confirmDelete(message) {
      return confirm(message || 'Нест кардан мехоҳед?');
    }
    // Авто-скрытие flash-сообщений
    document.querySelectorAll('.toast').forEach(t => {
      setTimeout(() => t.remove(), 3000);
    });
  </script>
</body>
</html>