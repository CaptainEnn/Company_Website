<label for="<?= e($imageKey) ?>"><?= e($imageLabel) ?></label>
<?php if(!empty($values[$imageKey])): ?><img src="<?= e(base_url($values[$imageKey])) ?>" alt="Current image" style="max-width:240px;max-height:140px"><label class="check-label"><input type="checkbox" name="remove_<?= e($imageKey) ?>" value="1"> Remove current image</label><?php endif; ?>
<input type="file" id="<?= e($imageKey) ?>" name="<?= e($imageKey) ?>" accept="image/jpeg,image/png,image/webp,image/svg+xml" data-image-limit="<?= e(config('upload.max_size')) ?>">
<small>JPEG, PNG, WebP hoặc SVG; tối đa 2 MB.</small>
