<h1>User Management</h1>
<section class="overflow-hidden rounded-xl border border-gray-200 bg-white">
  <div class="p-4 md:p-6">
    <form method="get" action="<?= e(base_url('admin/users')) ?>" class="search-form">
      <label for="user-search">Search by name or email</label>
      <input id="user-search" name="q" maxlength="150" type="search" value="<?= e($search) ?>">
      <button type="submit">Search</button>
    </form>
    <p><?= e($pagination->total) ?> account(s)</p>
  </div>
  <div class="relative overflow-x-auto" tabindex="0" role="region" aria-label="User list">
    <table class="account-table">
      <thead><tr><th scope="col">Full name</th><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($accounts as $record): ?>
          <tr>
            <td><?= e($record['name']) ?></td>
            <td><?= e($record['email']) ?></td>
            <td><?= $record['role'] === 'admin' ? 'Administrator' : 'Member' ?></td>
            <td><span class="<?= $record['status'] === 'active' ? 'status-active' : 'status-banned' ?>"><?= $record['status'] === 'active' ? 'Active' : 'Locked' ?></span></td>
            <td><a href="<?= e(base_url('admin/users/' . $record['id'])) ?>">Details<span class="visually-hidden"> of <?= e($record['name']) ?></span></a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$accounts): ?><tr><td colspan="5">Account not found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="p-4">
    <?php $paginationPath = 'admin/users'; $paginationQuery = ['q' => $search]; ?>
    <?php require BASE_PATH . '/app/views/partials/pagination.php'; ?>
  </div>
</section>
