<footer class="site-footer">
  <div class="container">© <?= date('Y') ?> <?= e($shop['company_name'] ?? config('app.name')) ?><?php if(isset($shop)): ?> · <a href="<?= e(base_url('contact')) ?>">Contact</a> · <a href="<?= e(base_url('faq')) ?>">Help center</a><?php endif; ?></div>
</footer>
