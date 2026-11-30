<?php /** @var App\Core\View $this */ ?>

<section style="padding:40px 0;">
  <h1 style="font-size:36px;margin-bottom:24px;">Сабад</h1>

  <?php if (empty($items)): ?>
    <div style="text-align:center;padding:60px 20px;background:var(--card);border-radius:var(--r);border:1px dashed var(--line);">
      <div style="font-size:64px;margin-bottom:16px;">🛒</div>
      <h3 style="margin-bottom:8px;">Сабад холӣ аст</h3>
      <p style="color:var(--mu);margin-bottom:20px;">Таомҳоро аз менюи ресторанҳо интихоб кунед</p>
      <a href="<?= $this->url('/restaurants') ?>" class="btn-submit" style="display:inline-block;text-decoration:none;">
        Дидани ресторанҳо
      </a>
    </div>
  <?php else: ?>
    <div style="max-width:800px;margin:0 auto;">
      <?php foreach ($items as $item): ?>
        <div class="cart-item">
          <div class="cart-item-info">
            <div class="cart-item-name"><?= $this->e($item['name']) ?></div>
            <div style="color:var(--mu);font-size:14px;"><?= $this->e($item['restaurant_name'] ?? '') ?></div>
            <div class="cart-item-price" style="margin-top:4px;"><?= number_format($item['price'], 2) ?> с. × <?= $item['qty'] ?></div>
          </div>
          <div class="cart-item-controls">
            <form method="post" action="<?= $this->url('/cart/remove') ?>" style="display:inline;">
              <input type="hidden" name="id" value="<?= $item['id'] ?>">
              <input type="hidden" name="mode" value="dec">
              <button type="submit" title="Кам кардан">−</button>
            </form>
            <span class="cart-item-qty"><?= $item['qty'] ?></span>
            <form method="post" action="<?= $this->url('/cart/add') ?>" style="display:inline;">
              <input type="hidden" name="id" value="<?= $item['id'] ?>">
              <input type="hidden" name="qty" value="1">
              <button type="submit" title="Илова кардан">+</button>
            </form>
          </div>
          <div style="font-weight:700;color:var(--sf);min-width:100px;text-align:right;">
            <?= number_format($item['subtotal'], 2) ?> с.
          </div>
        </div>
      <?php endforeach; ?>

      <div class="cart-total">
        <div class="cart-total-row">
          <span>Таомҳо:</span>
          <span><?= number_format($total, 2) ?> с.</span>
        </div>
        <div class="cart-total-row">
          <span>Расонидан:</span>
          <span><?= number_format($delivery_fee, 2) ?> с.</span>
        </div>
        <div class="cart-total-row final">
          <span>Ҳамагӣ:</span>
          <span><?= number_format($total + $delivery_fee, 2) ?> с.</span>
        </div>

        <?php if (!empty($user) && $user['role'] !== 'customer'): ?>
          <p class="mu" style="margin-top:16px;">Танҳо мизоҷ метавонад фармоиш диҳад.</p>
        <?php else: ?>
          <form method="post" action="<?= $this->url('/order') ?>" style="margin-top:20px;">
            <div class="mb-3">
              <label class="form-label" for="addr">Суроғаи расонидан</label>
              <textarea class="form-control" id="addr" name="address" rows="2" required placeholder="Кӯча, хона, ҳуҷра..."></textarea>
            </div>
            <div class="mb-3">
              <label class="form-label" for="note">Ёддошт барои қаҳвахона (ихтиёрӣ)</label>
              <input class="form-control" type="text" id="note" name="note" maxlength="200" placeholder="Масалан: бе пиёз">
            </div>
            <p class="mu" style="margin-bottom:12px;">💵 Пардохт: нақд ба курйер</p>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
              <button type="submit" class="btn-submit" style="flex:1;min-width:200px;">
                Фармоиш додан
              </button>
              <button type="submit" form="clear-cart-form" class="btn-submit" style="flex:1;min-width:200px;background:var(--co);color:white;">
                Тоза кардан
              </button>
            </div>
          </form>
          <form id="clear-cart-form" method="post" action="<?= $this->url('/cart/clear') ?>" onsubmit="return confirmDelete('Сабадро тоза кардан мехоҳед?')"></form>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</section>