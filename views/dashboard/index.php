<?php /** @var App\Core\View $this */ ?>

<!-- ===== HERO СЕКЦИЯ (БЕЗ ПОИСКА) ===== -->
<section class="hero-section" style="position:relative;padding:80px 0 60px;overflow:hidden;">
  <div style="position:absolute;top:-100px;right:-100px;width:400px;height:400px;background:radial-gradient(circle,rgba(255,183,3,0.15) 0%,transparent 70%);border-radius:50%;"></div>
  <div style="position:absolute;bottom:-150px;left:-150px;width:500px;height:500px;background:radial-gradient(circle,rgba(108,43,217,0.15) 0%,transparent 70%);border-radius:50%;"></div>
  
  <div style="position:relative;z-index:1;text-align:center;max-width:900px;margin:0 auto;">
    <div style="display:inline-block;padding:8px 20px;background:rgba(255,183,3,0.15);border:1px solid rgba(255,183,3,0.3);border-radius:99px;margin-bottom:24px;">
      <span style="color:var(--sf);font-size:14px;font-weight:600;">🚀 Расонидани тез дар 30 дақиқа</span>
    </div>
    
    <h1 style="font-size:clamp(36px,7vw,72px);margin-bottom:20px;line-height:1.1;">
      Хӯроки гарм,<br>
      <span style="background:linear-gradient(135deg,var(--sf),#ff8a00);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">
        то дари хонаатон
      </span>
    </h1>
    
    <p style="font-size:18px;color:var(--mu);max-width:600px;margin:0 auto 40px;line-height:1.6;">
      Аз беҳтарин қаҳвахонаҳои шаҳр интихоб кунед. Курйери озод фармоишро дар вақти муайян мерасонад.
    </p>

    <!-- Категории (без поиска) -->
    <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
      <a href="<?= $this->url('/restaurants') ?>" class="chip" style="text-decoration:none;">
        Ҳамаи ресторанҳо →
      </a>
      <?php foreach ($categories as $c): ?>
        <a href="<?= $this->url('/restaurants?category=' . urlencode($c)) ?>" 
           class="chip" style="text-decoration:none;">
          <?= $this->e($c) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== СТАТИСТИКА ===== -->
<section style="margin:60px 0;">
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;">
    <div class="stat-card" style="background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:30px;text-align:center;backdrop-filter:blur(10px);transition:transform 0.3s;">
      <div style="font-size:48px;margin-bottom:12px;">🏪</div>
      <b style="font-size:36px;color:var(--sf);display:block;margin-bottom:8px;"><?= $this->e($stats['restaurants'] ?? 0) ?></b>
      <p style="color:var(--mu);margin:0;font-size:14px;">Ресторанҳо</p>
    </div>
    <div class="stat-card" style="background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:30px;text-align:center;backdrop-filter:blur(10px);transition:transform 0.3s;">
      <div style="font-size:48px;margin-bottom:12px;">🍽️</div>
      <b style="font-size:36px;color:var(--sf);display:block;margin-bottom:8px;"><?= $this->e($stats['dishes'] ?? 0) ?></b>
      <p style="color:var(--mu);margin:0;font-size:14px;">Таомҳо</p>
    </div>
    <div class="stat-card" style="background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:30px;text-align:center;backdrop-filter:blur(10px);transition:transform 0.3s;">
      <div style="font-size:48px;margin-bottom:12px;">📦</div>
      <b style="font-size:36px;color:var(--sf);display:block;margin-bottom:8px;"><?= $this->e($stats['delivered_orders'] ?? 0) ?></b>
      <p style="color:var(--mu);margin:0;font-size:14px;">Расонида шуд</p>
    </div>
    <div class="stat-card" style="background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:30px;text-align:center;backdrop-filter:blur(10px);transition:transform 0.3s;">
      <div style="font-size:48px;margin-bottom:12px;">⏱️</div>
      <b style="font-size:36px;color:var(--sf);display:block;margin-bottom:8px;"><?= $this->e($stats['categories'] ?? 0) ?></b>
      <p style="color:var(--mu);margin:0;font-size:14px;">Категорияҳо</p>
    </div>
  </div>
</section>

<!-- ===== ПОПУЛЯРНЫЕ РЕСТОРАНЫ ===== -->
<section style="margin:80px 0;">
  <div style="text-align:center;margin-bottom:40px;">
    <h2 style="font-size:36px;margin-bottom:12px;">Ресторанҳои маъмул</h2>
    <p style="color:var(--mu);font-size:16px;">Беҳтарин қаҳвахонаҳои шаҳр бо баҳои баланд</p>
  </div>

  <?php if (empty($popularRestaurants)): ?>
    <div style="text-align:center;padding:60px 20px;background:var(--card);border-radius:var(--r);">
      <p style="color:var(--mu);font-size:18px;">Ҳанӯз ресторанҳо илова нашудаанд</p>
    </div>
  <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;">
      <?php foreach ($popularRestaurants as $r): ?>
        <a href="<?= $this->url('/restaurants/' . (int)$r['id']) ?>" 
           style="text-decoration:none;color:inherit;background:var(--card);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;backdrop-filter:blur(10px);transition:all 0.3s;"
           onmouseover="this.style.transform='translateY(-8px)';this.style.borderColor='var(--sf)'"
           onmouseout="this.style.transform='translateY(0)';this.style.borderColor='var(--line)'">
          <div style="height:180px;background:linear-gradient(135deg,#6c2bd9,var(--co));display:flex;align-items:center;justify-content:center;font-size:64px;">
            🍽️
          </div>
          <div style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <h3 style="font-size:20px;margin:0;"><?= $this->e($r['name']) ?></h3>
            </div>
            <p style="color:var(--mu);margin:0 0 16px;font-size:14px;min-height:40px;"><?= $this->e($r['description'] ?? '') ?></p>
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <span style="background:rgba(255,183,3,0.15);color:var(--sf);padding:6px 14px;border-radius:99px;font-size:12px;font-weight:700;">
                <?= $this->e($r['category']) ?>
              </span>
              <span style="color:var(--mu);font-size:12px;">🛵 30 дақ</span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div style="text-align:center;margin-top:40px;">
    <a href="<?= $this->url('/restaurants') ?>" class="pri" style="display:inline-block;padding:14px 36px;text-decoration:none;border-radius:99px;font-weight:700;">
      Ҳамаи ресторанҳо →
    </a>
  </div>
</section>

<!-- ===== ПОПУЛЯРНЫЕ БЛЮДА ===== -->
<?php if (!empty($popularDishes)): ?>
<section style="margin:80px 0;">
  <div style="text-align:center;margin-bottom:40px;">
    <h2 style="font-size:36px;margin-bottom:12px;">Таомҳои маъмул</h2>
    <p style="color:var(--mu);font-size:16px;">Беҳтарин интихоби мизоҷони мо</p>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:20px;">
    <?php foreach ($popularDishes as $dish): 
      $hasImage = !empty($dish['image']) && is_string($dish['image']) && strlen(trim($dish['image'])) > 5 && str_starts_with(trim($dish['image']), 'http');
    ?>
      <div style="background:var(--card);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;backdrop-filter:blur(10px);transition:transform 0.3s;" onmouseover="this.style.transform='translateY(-6px)'" onmouseout="this.style.transform='translateY(0)'">
        <?php if ($hasImage): ?>
          <img src="<?= $this->e(trim($dish['image'])) ?>" alt="<?= $this->e($dish['name']) ?>" style="width:100%;height:180px;object-fit:cover;display:block;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
          <div style="display:none;height:180px;background:linear-gradient(135deg,#6c2bd9,#ff5d73);align-items:center;justify-content:center;font-size:64px;">🍽️</div>
        <?php else: ?>
          <div style="height:180px;background:linear-gradient(135deg,#6c2bd9,#ff5d73);display:flex;align-items:center;justify-content:center;font-size:64px;">🍽️</div>
        <?php endif; ?>

        <div style="padding:16px;">
          <h4 style="font-size:16px;margin:0 0 6px;color:var(--tx);"><?= $this->e($dish['name']) ?></h4>
          <p style="color:var(--mu);margin:0 0 4px;font-size:13px;">🏪 <?= $this->e($dish['restaurant_name'] ?? 'Номаълум') ?></p>
          <?php if (!empty($dish['description'])): ?>
            <p style="color:var(--mu);margin:0 0 12px;font-size:12px;min-height:32px;"><?= $this->e($dish['description']) ?></p>
          <?php else: ?>
            <p style="color:var(--mu);margin:0 0 12px;font-size:12px;min-height:32px;">—</p>
          <?php endif; ?>
          <div style="display:flex;justify-content:space-between;align-items:center;">
            <span style="color:var(--sf);font-weight:700;font-size:18px;"><?= number_format((float)$dish['price'], 2) ?> с.</span>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- ===== КАК ЭТО РАБОТАЕТ ===== -->
<section style="margin:80px 0;padding:60px 0;background:linear-gradient(135deg,rgba(108,43,217,0.1),rgba(255,93,115,0.1));border-radius:var(--r);">
  <div style="text-align:center;margin-bottom:50px;">
    <h2 style="font-size:36px;margin-bottom:12px;">Чӣ тавр кор мекунад?</h2>
    <p style="color:var(--mu);font-size:16px;">Танҳо 3 қадам то хӯроки гарм</p>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;max-width:1000px;margin:0 auto;padding:0 20px;">
    <div style="text-align:center;">
      <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--sf),#ff8a00);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:36px;margin:0 auto 20px;box-shadow:0 10px 30px rgba(255,183,3,0.3);">🔍</div>
      <h3 style="font-size:20px;margin-bottom:12px;">Интихоб кунед</h3>
      <p style="color:var(--mu);margin:0;line-height:1.6;">Аз рӯйхати ресторанҳо ва таомҳо интихоб кунед</p>
    </div>
    <div style="text-align:center;">
      <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--sf),#ff8a00);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:36px;margin:0 auto 20px;box-shadow:0 10px 30px rgba(255,183,3,0.3);">🛒</div>
      <h3 style="font-size:20px;margin-bottom:12px;">Фармоиш диҳед</h3>
      <p style="color:var(--mu);margin:0;line-height:1.6;">Сабадро пур кунед ва суроғаи расониданро нависед</p>
    </div>
    <div style="text-align:center;">
      <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--sf),#ff8a00);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:36px;margin:0 auto 20px;box-shadow:0 10px 30px rgba(255,183,3,0.3);">🛵</div>
      <h3 style="font-size:20px;margin-bottom:12px;">Интизор шавед</h3>
      <p style="color:var(--mu);margin:0;line-height:1.6;">Курйер фармоишро дар 30 дақиқа мерасонад</p>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section style="margin:80px 0;padding:60px 40px;background:linear-gradient(135deg,rgba(255,183,3,0.2),rgba(255,93,115,0.2));border:2px solid var(--sf);border-radius:var(--r);text-align:center;">
  <h2 style="font-size:36px;margin-bottom:16px;">Омодаед фармоиш диҳед?</h2>
  <p style="color:var(--mu);font-size:18px;max-width:600px;margin:0 auto 30px;line-height:1.6;">
    Ҳоло ворид шавед ё сабти ном кунед, то аввалин фармоиши худро диҳед!
  </p>
  <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
    <a href="<?= $this->url('/login') ?>" class="pri" style="padding:16px 40px;text-decoration:none;border-radius:99px;font-weight:700;font-size:16px;">Ворид шудан</a>
    <a href="<?= $this->url('/restaurants') ?>" style="padding:16px 40px;background:transparent;border:2px solid var(--tx);color:var(--tx);text-decoration:none;border-radius:99px;font-weight:700;font-size:16px;">Дидани ресторанҳо</a>
  </div>
</section>