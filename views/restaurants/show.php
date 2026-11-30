<?php /** @var App\Core\View $this */ ?>
<nav aria-label="breadcrumb" style="margin-bottom:16px;">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= $this->url('/restaurants') ?>" style="color:var(--mu)">Ресторанҳо</a></li>
    <li class="breadcrumb-item active"><?= $this->e($restaurant['name']) ?></li>
  </ol>
</nav>

<div class="mh" style="margin-bottom:24px;">
  <?php
    $rImg = trim((string)($restaurant['image'] ?? ''));
    $hasRImg = $rImg !== '' && str_starts_with($rImg, 'http');
  ?>
  <?php if ($hasRImg): ?>
    <img src="<?= $this->e($rImg) ?>" alt="<?= $this->e($restaurant['name']) ?>" onerror="this.style.display='none'">
  <?php endif; ?>
  <div>
    <h1><?= $this->e($restaurant['name']) ?></h1>
    <p class="sub"><?= $this->e($restaurant['description'] ?? '') ?></p>
    <span class="badge"><?= $this->e($restaurant['category'] ?? 'Дигар') ?></span>
    <span class="star">★ <?= !empty($restaurant['rating']) ? $this->e($restaurant['rating']) : '—' ?></span>
    <span class="mu">(<?= (int)($restaurant['votes'] ?? 0) ?> баҳо) · 🛵 расонидан 5 с.</span>
  </div>
</div>

<!-- Менюи ресторан -->
<h2 style="margin-bottom:16px;">Меню</h2>
<?php if (empty($menuItems)): ?>
  <p class="mu">Таом ёфт нашуд</p>
<?php else: ?>
  <div class="grid" style="margin-bottom:36px;">
    <?php foreach ($menuItems as $x): ?>
      <div class="card">
        <?php
          $mImg = trim((string)($x['image'] ?? ''));
          $hasMImg = $mImg !== '' && str_starts_with($mImg, 'http');
        ?>
        <?php if ($hasMImg): ?>
          <img src="<?= $this->e($mImg) ?>" alt="<?= $this->e($x['name']) ?>" style="width:100%;height:170px;object-fit:cover;display:block;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
          <div style="display:none;height:170px;background:linear-gradient(135deg,#2a2a40,#1c1c2e);align-items:center;justify-content:center;font-size:52px;">🍲</div>
        <?php else: ?>
          <div style="height:170px;background:linear-gradient(135deg,#2a2a40,#1c1c2e);display:flex;align-items:center;justify-content:center;font-size:52px;">🍲</div>
        <?php endif; ?>

        <div class="pad" style="display:flex;flex-direction:column;justify-content:space-between;flex:1;">
          <div>
            <b><?= $this->e($x['name']) ?></b>
            <p class="mu" style="margin-top:6px;"><?= $this->e($x['description'] ?? '') ?></p>
          </div>

          <form method="post" action="<?= $this->url('/cart/add') ?>" class="row" style="margin-top:14px;align-items:center;gap:8px;">
            <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
            <span class="price"><?= number_format((float)$x['price'], 2) ?> с.</span>
            <div style="display:flex;align-items:center;gap:6px;margin-left:auto;">
              <input type="number" name="qty" value="1" min="1" max="50" style="width:62px;padding:6px 8px;text-align:center;" title="Миқдор">
              <button type="submit" class="pri">+ Ба сабад</button>
            </div>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<!-- Шарҳҳо -->
<h2 style="margin-bottom:14px;">Шарҳҳо</h2>
<?php if (empty($reviews)): ?>
  <p class="mu">Ҳанӯз шарҳ нест</p>
<?php else: ?>
  <?php foreach ($reviews as $v): ?>
    <div class="card pad" style="margin-bottom:10px;">
      <span class="star"><?= str_repeat('★', (int)$v['rating']) ?></span>
      <b><?= $this->e($v['name']) ?></b>
      <?php if (!empty($v['comment'])): ?>
        <p class="mu" style="margin:6px 0 0;"><?= $this->e($v['comment']) ?></p>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
