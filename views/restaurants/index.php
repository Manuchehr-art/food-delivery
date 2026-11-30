<?php /** @var App\Core\View $this */ ?>

<!-- HERO-СЕКЦИЯ СТРАНИЦЫ -->
<section style="text-align:center;padding:50px 0 30px;">
  <h1 style="font-size:clamp(32px,6vw,56px);margin-bottom:16px;">
    Ҳамаи <span style="color:var(--sf);">ресторанҳо</span>
  </h1>
  <p style="color:var(--mu);font-size:18px;max-width:600px;margin:0 auto 30px;">
    Аз беҳтарин қаҳвахонаҳои шаҳр интихоб кунед
  </p>

  <!-- Форма поиска -->
  <form method="get" action="<?= $this->url('/restaurants') ?>" style="max-width:600px;margin:0 auto 24px;">
    <div style="display:flex;gap:12px;align-items:center;background:var(--card);border:1px solid var(--line);border-radius:99px;padding:8px;backdrop-filter:blur(10px);">
      <input 
        type="search" 
        name="q"
        value="<?= $this->e($filters['q'] ?? '') ?>"
        placeholder="🔍 Қаҳвахона ҷустуҷӯ кунед…" 
        style="flex:1;background:transparent;border:none;color:var(--tx);padding:12px 20px;font-size:16px;outline:none;"
      >
      <button type="submit" class="pri" style="padding:12px 28px;border-radius:99px;">Ҷустуҷӯ</button>
    </div>
  </form>

  <!-- Категории -->
  <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
    <a href="<?= $this->url('/restaurants') ?>" class="chip <?= empty($filters['category']) || $filters['category'] === 'Ҳама' ? 'on' : '' ?>" style="text-decoration:none;">
      Ҳама
    </a>
    <?php foreach ($categories as $c): ?>
      <a href="<?= $this->url('/restaurants?category=' . urlencode($c)) ?>" 
         class="chip <?= ($filters['category'] ?? '') === $c ? 'on' : '' ?>"
         style="text-decoration:none;">
        <?= $this->e($c) ?>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- РЕЗУЛЬТАТЫ ПОИСКА -->
<?php if (!empty($filters['q']) || (!empty($filters['category']) && $filters['category'] !== 'Ҳама')): ?>
  <div style="text-align:center;margin-bottom:30px;">
    <p style="color:var(--mu);font-size:16px;">
      Ёфт шуд: <b style="color:var(--sf);"><?= $pagination['total'] ?></b> ресторан
      <?php if (!empty($filters['q'])): ?>
        бо калимаи «<b style="color:var(--tx);"><?= $this->e($filters['q']) ?></b>»
      <?php endif; ?>
      <?php if (!empty($filters['category']) && $filters['category'] !== 'Ҳама'): ?>
        дар категорияи «<b style="color:var(--tx);"><?= $this->e($filters['category']) ?></b>»
      <?php endif; ?>
    </p>
  </div>
<?php endif; ?>

<!-- СЕТКА РЕСТОРАНОВ -->
<section style="margin:40px 0;">
  <?php if (empty($restaurants)): ?>
    <div style="text-align:center;padding:60px 20px;background:var(--card);border-radius:var(--r);border:1px dashed var(--line);">
      <div style="font-size:64px;margin-bottom:16px;">🔍</div>
      <h3 style="margin-bottom:8px;">Ҳеҷ чиз ёфт нашуд</h3>
      <p style="color:var(--mu);margin-bottom:20px;">Кӯшиш кунед калимаи дигарро ҷустуҷӯ кунед</p>
      <a href="<?= $this->url('/restaurants') ?>" class="pri" style="display:inline-block;padding:12px 28px;text-decoration:none;border-radius:99px;">
        Ҳамаи ресторанҳо
      </a>
    </div>
  <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:24px;">
      <?php foreach ($restaurants as $r): ?>
        <a href="<?= $this->url('/restaurants/' . (int)$r['id']) ?>" 
           style="text-decoration:none;color:inherit;background:var(--card);border:1px solid var(--line);border-radius:var(--r);overflow:hidden;backdrop-filter:blur(10px);transition:all 0.3s;"
           onmouseover="this.style.transform='translateY(-8px)';this.style.borderColor='var(--sf)';this.style.boxShadow='0 20px 40px rgba(255,183,3,0.15)'"
           onmouseout="this.style.transform='translateY(0)';this.style.borderColor='var(--line)';this.style.boxShadow='none'">
          
          <!-- Картинка или заглушка -->
          <?php 
            $hasImage = !empty($r['image']) 
                        && is_string($r['image']) 
                        && strlen(trim($r['image'])) > 5
                        && str_starts_with(trim($r['image']), 'http');
          ?>
          <?php if ($hasImage): ?>
            <img src="<?= $this->e(trim($r['image'])) ?>" 
                 alt="<?= $this->e($r['name']) ?>" 
                 style="width:100%;height:200px;object-fit:cover;display:block;"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div style="display:none;height:200px;background:linear-gradient(135deg,#6c2bd9,#ff5d73);align-items:center;justify-content:center;font-size:72px;">🍽️</div>
          <?php else: ?>
            <div style="height:200px;background:linear-gradient(135deg,#6c2bd9,#ff5d73);display:flex;align-items:center;justify-content:center;font-size:72px;">🍽️</div>
          <?php endif; ?>

          <div style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <h3 style="font-size:20px;margin:0;color:var(--tx);"><?= $this->e($r['name']) ?></h3>
              <span style="color:var(--sf);font-weight:700;">★ 4.8</span>
            </div>
            <p style="color:var(--mu);margin:0 0 16px;font-size:14px;min-height:40px;line-height:1.5;">
              <?= $this->e($r['description'] ?? '') ?>
            </p>
            <div style="display:flex;justify-content:space-between;align-items:center;">
              <span style="background:rgba(255,183,3,0.15);color:var(--sf);padding:6px 14px;border-radius:99px;font-size:12px;font-weight:700;">
                <?= $this->e($r['category'] ?? '') ?>
              </span>
              <span style="color:var(--mu);font-size:12px;">🛵 30 дақ · 📍 2 км</span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- ПАГИНАЦИЯ -->
<?php if ($pagination['pages'] > 1): ?>
<section style="margin:50px 0;text-align:center;">
  <div style="display:inline-flex;gap:8px;flex-wrap:wrap;justify-content:center;">
    <?php 
    // Собираем текущие GET-параметры
    $qs = http_build_query(array_filter($filters, fn($v) => $v !== '' && $v !== 'Ҳама'));
    ?>
    
    <?php if ($pagination['page'] > 1): ?>
      <a href="<?= $this->url('/restaurants?' . $qs . ($qs ? '&' : '') . 'page=' . ($pagination['page'] - 1)) ?>" 
         class="chip" style="text-decoration:none;">← Қафо</a>
    <?php endif; ?>

    <?php for ($p = 1; $p <= $pagination['pages']; $p++): ?>
      <a href="<?= $this->url('/restaurants?' . $qs . ($qs ? '&' : '') . 'page=' . $p) ?>" 
         class="chip <?= $p === $pagination['page'] ? 'on' : '' ?>" 
         style="text-decoration:none;min-width:44px;text-align:center;">
        <?= $p ?>
      </a>
    <?php endfor; ?>

    <?php if ($pagination['page'] < $pagination['pages']): ?>
      <a href="<?= $this->url('/restaurants?' . $qs . ($qs ? '&' : '') . 'page=' . ($pagination['page'] + 1)) ?>" 
         class="chip" style="text-decoration:none;">Пеш →</a>
    <?php endif; ?>
  </div>
  <p style="color:var(--mu);font-size:14px;margin-top:16px;">
    Саҳифа <?= $pagination['page'] ?> аз <?= $pagination['pages'] ?> · Ҳамагӣ <?= $pagination['total'] ?> ресторан
  </p>
</section>
<?php endif; ?>