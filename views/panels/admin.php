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
  <h1>Маъмур</h1>

  <div class="stats" style="margin-bottom:24px;">
    <div class="card pad"><b><?= (int)$stats['n'] ?></b><p class="mu">Расонида шуд</p></div>
    <div class="card pad"><b><?= number_format((float)$stats['s'], 2) ?> с.</b><p class="mu">Гардиши умумӣ</p></div>
    <div class="card pad"><b><?= (int)$users ?></b><p class="mu">Мизоҷон</p></div>
    <div class="card pad"><b><?= count($rests) ?> / <?= count($couriers) ?></b><p class="mu">Қаҳвахона / курйер</p></div>
  </div>

  <?php foreach (['restaurant' => ['Қаҳвахонаҳо', $rests], 'courier' => ['Курйерҳо', $couriers]] as $t => [$label, $list]): ?>
    <h2><?= $label ?></h2>
    <div class="card pad" style="margin-bottom:24px;">
      <?php foreach ($list as $x): ?>
        <div class="row" style="margin:6px 0;align-items:center;">
          <span>
            <?= $this->e($x['name']) ?> <span class="mu"><?= $this->e($x['email']) ?></span>
            <?php if ($t === 'courier'): ?>
              <?= (int)$x['is_free'] === 1 ? ' 🟢' : ' 🔴' ?>
            <?php endif; ?>
          </span>
          <form method="post" action="<?= $this->url('/admin/delete') ?>" onsubmit="return confirmDelete('Нест кардан мехоҳед?')">
            <input type="hidden" name="type" value="<?= $t ?>">
            <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
            <button type="submit">Нест</button>
          </form>
        </div>
      <?php endforeach; ?>

      <hr style="border-color:var(--line);margin:12px 0;">
      <form method="post" action="<?= $this->url('/admin/add') ?>" style="display:flex;flex-direction:column;gap:8px;">
        <input type="hidden" name="type" value="<?= $t ?>">
        <input class="form-control" name="name" required placeholder="Ном">
        <input class="form-control" name="email" type="email" required placeholder="Email">
        <input class="form-control" name="password" type="password" required minlength="6" placeholder="Парол">
        <button type="submit" class="pri">Илова кардан</button>
      </form>
    </div>
  <?php endforeach; ?>

  <h2>Фармоишҳои охирин</h2>
  <div class="card pad">
    <table class="tbl">
      <?php foreach ($orders as $x): ?>
        <tr>
          <td>#<?= (int)$x['id'] ?></td>
          <td><?= $this->e($x['rname']) ?></td>
          <td><?= $this->e($x['uname']) ?></td>
          <td><?= number_format((float)$x['total'], 2) ?> с.</td>
          <td><span class="badge <?= $this->e($x['status']) ?>"><?= $this->e($LB[$x['status']] ?? $x['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>
