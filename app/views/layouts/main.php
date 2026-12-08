<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(isset($title) ? $title . ' | ' . ($shop['company_name'] ?? config('app.name')) : ($shop['company_name'] ?? config('app.name'))) ?></title>
  <meta name="description" content="<?= e($metaDesc ?? 'Explore Fashion Center and manage your account.') ?>">
  <?php if (!empty($noIndex)): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/shop-pages.css')) ?>">
  <script src="<?= e(base_url('assets/js/main.js')) ?>" defer></script>
  <script src="<?= e(base_url('assets/js/shop-pages.js')) ?>" defer></script>
</head>
<body class="shop-page">
  <a class="skip-link" href="#main">Skip to main content</a>
  <?php require BASE_PATH . '/app/views/partials/header.php'; ?>
  <main class="container content" id="main">
    <?php require BASE_PATH . '/app/views/partials/messages.php'; ?>
    <?php require $viewFile; ?>
  </main>
  <?php require BASE_PATH . '/app/views/partials/footer.php'; ?>
</body>
</html>
