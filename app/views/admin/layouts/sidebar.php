<aside class="flex w-full flex-col border-b border-gray-200 bg-white px-5 py-5 lg:w-72 lg:border-r lg:border-b-0">
  <div class="mb-4 text-lg font-semibold text-gray-800"><?= e(config('app.name')) ?></div>
  <nav aria-label="Admin">
    <ul>
      <li>
        <a class="menu-item<?= strpos(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/admin/users') !== false ? ' menu-item-active' : '' ?>" href="<?= e(base_url('admin/users')) ?>">
          <span class="menu-item-text">Users</span>
        </a>
      </li>
      <?php foreach (['admin/site'=>'Home & contact settings','admin/contacts'=>'Customer contacts','admin/about'=>'About page','admin/faq'=>'FAQs'] as $path=>$label): ?>
      <li><a class="menu-item<?= strpos(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'.$path) !== false ? ' menu-item-active' : '' ?>" href="<?= e(base_url($path)) ?>"><span class="menu-item-text"><?= e($label) ?></span></a></li>
      <?php endforeach; ?>
      <li>
        <a class="menu-item" href="<?= e(dirname(rtrim(base_url(), '/')) . '/task3-4/admin/index.php') ?>">
          <span class="menu-item-text">Shop Management</span>
        </a>
      </li>
    </ul>
  </nav>
</aside>
