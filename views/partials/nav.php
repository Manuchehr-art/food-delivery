<?php /** @var App\Core\View $this */ ?>
<nav class="navbar navbar-expand-lg app-navbar">
  <div class="container">
    <a class="navbar-brand" href="<?= $this->url('/') ?>">Food<span>Go</span> · Болаззат</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= $this->url('/') ?>">Асосӣ</a></li>
        <li class="nav-item"><a class="nav-link <?= $active === 'restaurants' ? 'active' : '' ?>" href="<?= $this->url('/restaurants') ?>">Ресторанҳо</a></li>
        <li class="nav-item"><a class="nav-link <?= $active === 'login' ? 'active' : '' ?>" href="<?= $this->url('/login') ?>">Ворид шудан</a></li>
      </ul>
    </div>
  </div>
</nav>