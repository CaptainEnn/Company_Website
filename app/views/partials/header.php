<?php $visitor = Auth::user(); ?>
<header class="site-header">
  <div class="container nav-row">
    <a class="brand" href="<?= e(base_url()) ?>"><?php if (!empty($shop['logo'])): ?><img class="shop-logo" src="<?= e(base_url($shop['logo'])) ?>" alt=""><?php endif; ?><?= e($shop['company_name'] ?? config('app.name')) ?></a>
    <nav aria-label="Điều hướng chính">
      <a href="<?= e(base_url()) ?>"><?= isset($shop) ? 'Home' : 'Trang chủ' ?></a>
      <a href="../task3-4/Shopzone/product_website/index.html">Shop Store</a>
      <a href="<?= e(base_url('about')) ?>">About</a>
      <a href="../task3-4/Shopzone/blogpost_website/index.html"s>News</a>
      <a href="<?= e(base_url('faq')) ?>">FAQ</a>
      <a href="<?= e(base_url('contact')) ?>">Contact</a>
      <?php if ($visitor): ?>
        <a href="<?= e(base_url('profile')) ?>"><?= isset($shop) ? 'Profile' : 'Hồ sơ' ?></a>
        <?php if (Auth::isAdmin()): ?><a href="<?= e(base_url('admin/users')) ?>"><?= isset($shop) ? 'Admin' : 'Quản trị' ?></a><?php endif; ?>
        <form action="<?= e(base_url('logout')) ?>" method="post">
          <?= Csrf::field() ?>
          <button type="submit" class="button button-secondary"><?= isset($shop) ? 'Sign out' : 'Đăng xuất' ?></button>
        </form>
      <?php else: ?>
        <a href="<?= e(base_url('login')) ?>"><?= isset($shop) ? 'Sign in' : 'Đăng nhập' ?></a>
        <a class="button" href="<?= e(base_url('register')) ?>"><?= isset($shop) ? 'Sign up' : 'Đăng ký' ?></a>
      <?php endif; ?>
    </nav>
  </div>
</header>
