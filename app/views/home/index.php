<section class="shop-hero shop-hero-home">
  <div class="shop-hero-inner"><span class="shop-kicker">THE <?= e(strtoupper($shop['company_name'])) ?> STORE</span>
  <h1><?= e($shop['home_title']) ?></h1><p><?= e($shop['home_intro']) ?></p>
  <form class="shop-search" method="get" action="<?= e(base_url('products')) ?>"><label class="visually-hidden" for="product-search">Search products</label><input id="product-search" name="q" maxlength="150" placeholder="Search electronics, clothing, accessories..."><button>Search</button></form>
  <div class="shop-actions"><a class="button" href="<?= e(base_url('products')) ?>">Explore products</a><a class="button button-secondary" href="<?= e(base_url('about')) ?>">About us</a></div></div>
  <?php if (!empty($shop['home_image'])): ?><img class="shop-hero-image" src="<?= e(base_url($shop['home_image'])) ?>" alt="ShopZone collection"><?php endif; ?>
</section>
<section class="shop-section"><span class="shop-kicker">FIND YOUR NEXT FAVORITE</span><h2>Shop by category</h2><div class="shop-grid shop-categories">
<?php foreach (['Electronics'=>'devices','Clothing'=>'shirt','Accessories'=>'bag'] as $name=>$image): ?>
<a class="shop-card shop-category" href="<?= e(base_url('products').'?q='.urlencode($name)) ?>"><img src="<?= e(base_url('assets/img/shop-'.$image.'.svg')) ?>" alt=""><div class="shop-card-body"><h3><?= e($name) ?></h3><p>Explore the collection &rarr;</p></div></a>
<?php endforeach; ?></div></section>
<section class="shop-section"><div class="shop-heading"><div><span class="shop-kicker">JUST IN</span><h2>Latest products</h2></div><a href="<?= e(base_url('products')) ?>">View all products &rarr;</a></div>
<?php if (!$products): ?><p class="shop-empty">Our product collection is coming soon. Check back for new arrivals.</p><?php else: ?><div class="shop-grid shop-products">
<?php foreach($products as $product): ?><article class="shop-card"><a href="<?= e(base_url('products').'?q='.urlencode($product['name'])) ?>"><img loading="lazy" src="<?= e(base_url($product['image_path'] ?: 'assets/img/shop-bag.svg')) ?>" alt="<?= e($product['name']) ?>"></a><div class="shop-card-body"><span class="shop-kicker">NEW ARRIVAL</span><h3><?= e($product['name']) ?></h3><p class="shop-price"><?= e(number_format((float)$product['price'],0,',','.')) ?> ₫</p></div></article><?php endforeach; ?></div><?php endif; ?></section>
<section class="shop-strip"><div><h2>Need a little help?</h2><p>Find answers, shopping tips and support from our team.</p></div><div class="shop-actions"><a class="button button-secondary" href="<?= e(base_url('faq')) ?>">FAQs</a><a class="button" href="<?= e(base_url('contact')) ?>">Contact us</a></div></section>
