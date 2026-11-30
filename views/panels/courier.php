<?php /** @var App\Core\View $this */ ?>
<?php
$LB = [
    'accepted' => 'Қабул шуд',
    'preparing' => 'Омода мешавад',
    'on_the_way' => 'Дар роҳ',
    'delivered' => 'Расонида шуд',
    'cancelled' => 'Бекор шуд',
];
?>
<section style="padding:20px 0;">
  <h1>Курйер</h1>
  <p class="sub">
    Ҳолат: <span class="badge <?= $free ? 'delivered' : '' ?>"><?= $free ? 'Озод — фармоиш мегирад' : 'Банд' ?></span>
    · Имрӯз расонидам: <b><?= (int)$done ?></b>
  </p>

  <?php if (empty($orders)): ?>
    <p class="mu">Фармоиш нест</p>
  <?php else: ?>
    <?php foreach ($orders as $x): ?>
      <div class="card ord" style="margin-bottom:12px;">
        <div class="row">
          <b>#<?= (int)$x['id'] ?> · <?= $this->e($x['rname']) ?></b>
          <span class="badge <?= $this->e($x['status']) ?>"><?= $this->e($LB[$x['status']] ?? $x['status']) ?></span>
        </div>
        <p class="mu">
          Ба: <?= $this->e($x['uname']) ?> <?= $this->e($x['phone']) ?><br>
          📍 <?= $this->e($x['address']) ?> · <?= number_format((float)$x['total'], 2) ?> с.
        </p>
        <?php if ($x['status'] === 'preparing'): ?>
          <form method="post" action="<?= $this->url('/courier/orders/' . (int)$x['id'] . '/status') ?>">
            <button type="submit" class="pri">Гирифтам — дар роҳ</button>
          </form>
        <?php elseif ($x['status'] === 'on_the_way'): ?>
          <form method="post" action="<?= $this->url('/courier/orders/' . (int)$x['id'] . '/status') ?>">
            <button type="submit" class="pri">Расонида шуд</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
