<?php $visitor = Auth::user(); ?>
<header class="site-header">
  <div class="container nav-row">
    <a class="brand" href="<?= e(base_url()) ?>"><img class="shop-logo" src="<?= e(base_url(!empty($shop['logo']) ? $shop['logo'] : 'assets/img/fashion-center-logo.svg')) ?>" alt=""><?= e($shop['company_name'] ?? config('app.name')) ?></a>
    <nav aria-label="Main navigation">
      <a href="<?= e(base_url()) ?>">Home</a>
      <a href="<?= e(storefront_url()) ?>">Shop Store</a>
      <a href="<?= e(base_url('about')) ?>">About</a>
      <a href="<?= e(storefront_url('news')) ?>">News</a>
      <a href="<?= e(base_url('faq')) ?>">FAQ</a>
      <a href="<?= e(base_url('contact')) ?>">Contact</a>
      <?php if ($visitor): ?>
        <a href="<?= e(base_url('profile')) ?>">Profile</a>
        <?php if (Auth::isAdmin()): ?><a href="<?= e(base_url('admin/users')) ?>">Admin</a><?php endif; ?>
        <form action="<?= e(base_url('logout')) ?>" method="post">
          <?= Csrf::field() ?>
          <button type="submit" class="button button-secondary">Sign out</button>
        </form>
      <?php else: ?>
        <a href="<?= e(base_url('login')) ?>">Sign in</a>
        <a class="button" href="<?= e(base_url('register')) ?>">Sign up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
