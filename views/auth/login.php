<?php /** @var App\Core\View $this */ ?>
<div class="card form" style="max-width: 400px; margin: 40px auto; padding: 26px;">
  <h2 style="margin-top: 0; text-align: center;">Ворид шудан</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger" style="padding: 10px 14px; border-radius: 8px; margin-bottom: 16px;">
      <?= $this->e($error) ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= $this->url('/login') ?>">
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input class="form-control" type="email" id="email" name="email" required value="<?= $this->e($oldEmail ?? '') ?>" placeholder="name@example.com">
    </div>

    <div class="mb-3">
      <label class="form-label" for="password">Парол</label>
      <input class="form-control" type="password" id="password" name="password" required placeholder="••••••••">
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%;">Ворид шудан</button>
  </form>

  <p class="mu text-center mt-3" style="font-size: 14px;">
    Аккаунт надоред? <a href="<?= $this->url('/register') ?>" style="color: var(--sf); text-decoration: none;">Сабти ном</a>
  </p>
</div>
