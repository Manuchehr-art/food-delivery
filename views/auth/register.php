<?php /** @var App\Core\View $this */ ?>
<div class="card form" style="max-width: 400px; margin: 40px auto; padding: 26px;">
  <h2 style="margin-top: 0; text-align: center;">Сабти ном</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="padding: 10px 14px; border-radius: 8px; margin-bottom: 16px;">
      <?= $this->e($error) ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= $this->url('/register') ?>">
    <div class="mb-3">
      <label class="form-label" for="name">Ном</label>
      <input class="form-control" type="text" id="name" name="name" required value="<?= $this->e($old['name'] ?? '') ?>" placeholder="Номи шумо">
    </div>

    <div class="mb-3">
      <label class="form-label" for="phone">Телефон</label>
      <input class="form-control" type="text" id="phone" name="phone" value="<?= $this->e($old['phone'] ?? '') ?>" placeholder="+992 ...">
    </div>

    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input class="form-control" type="email" id="email" name="email" required value="<?= $this->e($old['email'] ?? '') ?>" placeholder="name@example.com">
    </div>

    <div class="mb-3">
      <label class="form-label" for="password">Парол</label>
      <input class="form-control" type="password" id="password" name="password" required minlength="6" placeholder="На кам аз 6 аломат">
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%;">Сабт шудан</button>
  </form>

  <p class="mu text-center mt-3" style="font-size: 14px;">
    Аллакай аккаунт доред? <a href="<?= $this->url('/login') ?>" style="color: var(--sf); text-decoration: none;">Ворид шудан</a>
  </p>
</div>
