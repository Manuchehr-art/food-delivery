<?php /** @var App\Core\View $this */ ?>
<div class="text-center py-5">
  <h1>404</h1>
  <p class="sub"><?= $this->e($message ?? 'Саҳифа ёфт нашуд. Лутфан суроғаро санҷед.') ?></p>
  <a href="<?= $this->url('/') ?>" class="pri" style="display:inline-block;margin-top:20px;padding:12px 24px;text-decoration:none;">Ба саҳифаи асосӣ</a>
</div>