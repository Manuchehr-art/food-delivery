<?php /** @var App\Core\View $this */ ?>
<?php
$ST = ['accepted', 'preparing', 'on_the_way', 'delivered'];
$LB = [
    'accepted' => 'Қабул шуд',
    'preparing' => 'Омода мешавад',
    'on_the_way' => 'Дар роҳ',
    'delivered' => 'Расонида шуд',
    'cancelled' => 'Бекор шуд',
];
?>
<section style="padding:20px 0;">
  <h1>Утоқи шахсӣ</h1>
  <p class="sub">Рӯйхати фармоишҳои шумо ва ҳолати онҳо.</p>

  <?php if (empty($orders)): ?>
    <p class="mu">Ҳанӯз фармоиш нест. <a href="<?= $this->url('/restaurants') ?>" style="color:var(--sf);">Қаҳвахонаро интихоб кунед</a></p>
  <?php else: ?>
    <?php foreach ($orders as $x): ?>
      <div class="card ord" style="margin-bottom:14px;">
        <div class="row">
          <b>#<?= (int)$x['id'] ?> · <?= $this->e($x['rname']) ?></b>
          <span class="badge <?= $this->e($x['status']) ?>"><?= $this->e($LB[$x['status']] ?? $x['status']) ?></span>
        </div>
        <p class="mu">
          <?= $this->e(implode(', ', $x['items'] ?? [])) ?><br>
          📍 <?= $this->e($x['address']) ?>
          <?php if (!empty($x['cname'])): ?> · 🛵 <?= $this->e($x['cname']) ?><?php endif; ?>
        </p>
        <div class="price"><?= number_format((float)$x['total'], 2) ?> с.</div>

        <?php if ($x['status'] !== 'cancelled'): ?>
          <?php $idx = array_search($x['status'], $ST, true); ?>
          <div class="steps">
            <?php foreach ($ST as $j => $st): ?>
              <i class="<?= ($j < $idx || $x['status'] === 'delivered') ? 'on' : ($j === $idx ? 'cur' : '') ?>"></i>
            <?php endforeach; ?>
          </div>
          <div class="lab">
            <?php foreach ($ST as $st): ?>
              <span><?= $this->e($LB[$st]) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if ($x['status'] === 'accepted'): ?>
          <form method="post" action="<?= $this->url('/orders/' . (int)$x['id'] . '/cancel') ?>" style="margin-top:10px;">
            <button type="submit">Бекор кардан</button>
          </form>
        <?php endif; ?>

        <?php if ($x['status'] === 'delivered'): ?>
          <?php if (!empty($x['rating'])): ?>
            <p class="star" style="margin-top:10px;">Баҳои шумо: <?= str_repeat('★', (int)$x['rating']) ?></p>
          <?php else: ?>
            <form method="post" action="<?= $this->url('/orders/' . (int)$x['id'] . '/review') ?>" class="row" style="margin-top:12px;gap:8px;align-items:center;">
              <input name="comment" placeholder="Шарҳ" style="flex:1;">
              <select name="rating" style="width:70px;">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="1">1</option>
              </select>
              <button type="submit" class="pri">Баҳо додан</button>
            </form>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>
