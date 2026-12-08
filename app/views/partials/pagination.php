<?php if ($pagination->pages() > 1): ?>
  <nav class="pagination" aria-label="Pagination">
    <?php if ($pagination->page > 1): ?>
      <a class="button button-secondary" href="<?= e(base_url($paginationPath) . '?' . http_build_query(array_merge($paginationQuery ?? [], ['page' => $pagination->page - 1]))) ?>">Previous</a>
    <?php endif; ?>
    <span>Page <?= e($pagination->page) ?> / <?= e($pagination->pages()) ?></span>
    <?php if ($pagination->page < $pagination->pages()): ?>
      <a class="button button-secondary" href="<?= e(base_url($paginationPath) . '?' . http_build_query(array_merge($paginationQuery ?? [], ['page' => $pagination->page + 1]))) ?>">Next</a>
    <?php endif; ?>
  </nav>
<?php endif; ?>
