<?php /** @var App\Core\View $this */ ?>
<section style="padding:20px 0;">
  <h1>Меню — ҳамаи таомҳо</h1>
  <p class="sub">Ҳамаи таомҳо аз ҳамаи ресторанҳо.</p>

  <!-- Форма фильтров -->
  <form method="get" action="<?= $this->url('/menu-items') ?>" class="card pad" style="margin-bottom:24px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
    <input class="form-control" type="search" name="q" value="<?= $this->e($filters['q'] ?? '') ?>" placeholder="🔍 Ҷустуҷӯи таом…" style="flex:2;min-width:180px;">
    <select class="form-select" name="restaurant_id" style="flex:1;min-width:160px;">
      <option value="">Ҳамаи ресторанҳо</option>
      <?php foreach ($restaurants as $r): ?>
        <option value="<?= (int)$r['id'] ?>" <?= (int)($filters['restaurant_id'] ?? 0) === (int)$r['id'] ? 'selected' : '' ?>>
          <?= $this->e($r['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <select class="form-select" name="category" style="flex:1;min-width:140px;">
      <option value="">Ҳамаи категорияҳо</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $this->e($c) ?>" <?= ($filters['category'] ?? '') === $c ? 'selected' : '' ?>>
          <?= $this->e($c) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="pri">Ҷустуҷӯ</button>
  </form>

  <?php if (empty($result['items'])): ?>
    <p class="mu">Таом ёфт нашуд</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($result['items'] as $m): ?>
        <div class="card">
          <?php
            $mImg = trim((string)($m['image'] ?? ''));
            $hasMImg = $mImg !== '' && str_starts_with($mImg, 'http');
          ?>
          <?php if ($hasMImg): ?>
            <img src="<?= $this->e($mImg) ?>" alt="<?= $this->e($m['name']) ?>" style="width:100%;height:170px;object-fit:cover;display:block;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div style="display:none;height:170px;background:linear-gradient(135deg,#2a2a40,#1c1c2e);align-items:center;justify-content:center;font-size:52px;">🍲</div>
          <?php else: ?>
            <div style="height:170px;background:linear-gradient(135deg,#2a2a40,#1c1c2e);display:flex;align-items:center;justify-content:center;font-size:52px;">🍲</div>
          <?php endif; ?>

          <div class="pad" style="display:flex;flex-direction:column;justify-content:space-between;flex:1;">
            <div>
              <div class="row" style="align-items:center;margin-bottom:6px;">
                <b><?= $this->e($m['name']) ?></b>
                <a href="<?= $this->url('/restaurants/' . (int)$m['restaurant_id']) ?>" class="badge" style="text-decoration:none;">
                  <?= $this->e($m['restaurant_name']) ?>
                </a>
              </div>
              <p class="mu"><?= $this->e($m['description'] ?? '') ?></p>
            </div>

            <form method="post" action="<?= $this->url('/cart/add') ?>" class="row" style="margin-top:14px;align-items:center;gap:8px;">
              <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
              <span class="price"><?= number_format((float)$m['price'], 2) ?> с.</span>
              <div style="display:flex;align-items:center;gap:6px;margin-left:auto;">
                <input type="number" name="qty" value="1" min="1" max="50" style="width:62px;padding:6px 8px;text-align:center;" title="Миқдор">
                <button type="submit" class="pri">+ Ба сабад</button>
              </div>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if (($result['pages'] ?? 1) > 1): ?>
      <nav aria-label="Саҳифаҳо" class="mt-4">
        <ul class="pagination justify-content-center">
          <?php
          $qs = http_build_query(array_filter($filters, fn($v) => $v !== '' && $v !== 0));
          for ($p = 1; $p <= $result['pages']; $p++): ?>
            <li class="page-item <?= $p === $result['page'] ? 'active' : '' ?>">
              <a class="page-link" href="<?= $this->url('/menu-items?' . $qs . ($qs ? '&' : '') . 'page=' . $p) ?>"><?= $p ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
