<?php /** @var App\Core\View $this */ ?>
<?php
$LB = [
    'accepted' => 'Қабул шуд',
    'preparing' => 'Омода мешавад',
    'on_the_way' => 'Дар роҳ',
    'delivered' => 'Расонида шуд',
    'cancelled' => 'Бекор шуд',
];
$newOrders = count(array_filter($orders, fn($x) => $x['status'] === 'accepted'));
$delivCount = array_sum(array_column($daily, 'n'));
$delivSum = array_sum(array_column($daily, 's'));
$mx = max(1, ...array_map(fn($x) => (float)$x['s'], $daily ?: [['s' => 1]]));
?>
<section style="padding:20px 0;">
  <h1><?= $this->e($rest['name']) ?></h1>

  <div class="stats" style="margin-bottom:24px;">
    <div class="card pad"><b><?= $newOrders ?></b><p class="mu">Фармоиши нав</p></div>
    <div class="card pad"><b><?= (int)$delivCount ?></b><p class="mu">Расонида шуд</p></div>
    <div class="card pad"><b><?= number_format((float)$delivSum, 2) ?> с.</b><p class="mu">Фурӯши 7 рӯз</p></div>
  </div>

  <h2>Фармоишҳо</h2>
  <?php if (empty($orders)): ?>
    <p class="mu">Фармоиш нест</p>
  <?php else: ?>
    <?php foreach ($orders as $x): ?>
      <div class="card ord" style="margin-bottom:12px;">
        <div class="row">
          <b>#<?= (int)$x['id'] ?> · <?= $this->e($x['uname']) ?></b>
          <span class="badge <?= $this->e($x['status']) ?>"><?= $this->e($LB[$x['status']] ?? $x['status']) ?></span>
        </div>
        <p class="mu">
          <?= $this->e(implode(', ', $x['items'] ?? [])) ?> · <?= number_format((float)$x['total'], 2) ?> с.<br>
          📍 <?= $this->e($x['address']) ?>
          <?php if (!empty($x['cname'])): ?> · 🛵 <?= $this->e($x['cname']) ?><?php elseif ($x['status'] === 'preparing'): ?> · интизори курйер…<?php endif; ?>
        </p>
        <?php if ($x['status'] === 'accepted'): ?>
          <div style="display:flex;gap:8px;">
            <form method="post" action="<?= $this->url('/restaurant/orders/' . (int)$x['id'] . '/prepare') ?>">
              <button type="submit" class="pri">Қабул ва омода кардан</button>
            </form>
            <form method="post" action="<?= $this->url('/restaurant/orders/' . (int)$x['id'] . '/cancel') ?>">
              <button type="submit">Рад кардан</button>
            </form>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <h2 style="margin-top:28px;">Ҳисоботи фурӯш</h2>
  <div class="card pad" style="margin-bottom:24px;">
    <?php if (empty($daily)): ?>
      <p class="mu">Ҳанӯз фурӯш нест</p>
    <?php else: ?>
      <?php foreach ($daily as $d): ?>
        <div style="margin:10px 0;">
          <div class="row mu"><span><?= $this->e($d['d']) ?> · <?= (int)$d['n'] ?> фармоиш</span><b class="price"><?= number_format((float)$d['s'], 2) ?> с.</b></div>
          <div class="bar" style="width:<?= ((float)$d['s'] / $mx * 100) ?>%;"></div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
    <p class="mu" style="margin-top:12px;">
      Маъмултарин: <?= !empty($top) ? $this->e(implode(', ', array_map(fn($t) => $t['name'] . ' (' . $t['n'] . ')', $top))) : '—' ?>
    </p>
  </div>

  <h2>Профили қаҳвахона</h2>
  <form method="post" action="<?= $this->url('/restaurant/profile') ?>" class="card pad" style="margin-bottom:24px;display:flex;flex-direction:column;gap:10px;">
    <input class="form-control" name="description" value="<?= $this->e($rest['description'] ?? '') ?>" placeholder="Тавсиф">
    <input class="form-control" name="image" value="<?= $this->e($rest['image'] ?? '') ?>" placeholder="URL-и акс">
    <input class="form-control" name="category" value="<?= $this->e($rest['category'] ?? '') ?>" placeholder="Категория">
    <button type="submit" class="pri">Захира кардан</button>
  </form>

  <h2>Меню</h2>
  <form method="post" action="<?= $this->url('/restaurant/menu/add') ?>" class="card pad" style="margin-bottom:14px;display:flex;flex-direction:column;gap:10px;">
    <input class="form-control" name="name" required placeholder="Номи таом">
    <input class="form-control" name="description" placeholder="Тавсиф">
    <input class="form-control" name="price" type="number" step="0.01" required placeholder="Нарх">
    <input class="form-control" name="image" placeholder="URL-и акс">
    <button type="submit" class="pri">Илова кардан</button>
  </form>

  <div>
    <?php foreach ($menu as $m): ?>
      <div class="row card pad" style="margin-bottom:8px;align-items:center;">
        <span><?= $this->e($m['name']) ?> · <?= number_format((float)$m['price'], 2) ?> с.</span>
        <form method="post" action="<?= $this->url('/restaurant/menu/' . (int)$m['id'] . '/toggle') ?>">
          <button type="submit"><?= (int)$m['is_active'] === 1 ? 'Пинҳон' : 'Намоён' ?></button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
