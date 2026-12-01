<h1><?= e($title) ?></h1><section class="panel"><form method="post" enctype="multipart/form-data" action="<?= e(base_url($path)) ?>" data-shop-validate><?= Csrf::field() ?>
<label for="page-title">Title</label><input id="page-title" name="title" required maxlength="200" value="<?= e($values['title']) ?>">
<label for="body">Page content (plain text)</label><textarea class="shop-admin-textarea" id="body" name="body" required maxlength="20000" rows="12"><?= e($values['body']) ?></textarea>
<label for="meta_description">SEO description</label><textarea class="shop-admin-textarea" id="meta_description" name="meta_description" maxlength="255" rows="3"><?= e($values['meta_description']) ?></textarea>
<?php $imageKey='image_path'; $imageLabel='Page image'; require __DIR__.'/image.php'; ?>
<button>Save page</button></form></section>
