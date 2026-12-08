<p><a href="<?= e(base_url('admin/users')) ?>">← User list</a></p>
<h1><?= e($account['name']) ?></h1>
<section class="panel">
  <h2>Account Information</h2>
  <?php if ($account['avatar']): ?>
    <img class="avatar" src="<?= e(base_url($account['avatar'])) ?>" alt="Profile Picture" width="96" height="96">
  <?php endif; ?>
  <dl class="account-details">
    <dt>Email</dt><dd><?= e($account['email']) ?></dd>
    <dt>Phone number</dt><dd><?= e($account['phone'] ?: 'Not provided') ?></dd>
    <dt>Role</dt><dd><?= $account['role'] === 'admin' ? 'Administrator' : 'Member' ?></dd>
    <dt>Status</dt><dd><?= $account['status'] === 'active' ? 'Active' : 'Locked' ?></dd>
    <dt>Created at</dt><dd><?= e($account['created_at']) ?></dd>
  </dl>
</section>
<?php if ($account['role'] === 'member'): ?>
  <?php $path = 'admin/users/' . $account['id']; ?>
  <div class="profile-grid admin-actions">
    <section class="panel">
      <h2>Edit Information</h2>
      <form action="<?= e(base_url($path . '/edit')) ?>" method="post">
        <?= Csrf::field() ?>
        <?php $showPhone = true; require BASE_PATH . '/app/views/partials/account-fields.php'; ?>
        <button type="submit">Save changes</button>
      </form>
    </section>
    <section class="panel">
      <h2>Reset Password</h2>
      <p>Send the temporary password to the member privately. The member must change it at the next sign-in.</p>
      <form action="<?= e(base_url($path . '/reset')) ?>" method="post">
        <?= Csrf::field() ?>
        <?php $passwordLabel = 'Temporary password'; require BASE_PATH . '/app/views/partials/new-password.php'; ?>
        <button type="submit">Reset Password</button>
      </form>
    </section>
    <section class="panel">
      <h2>Status and Access</h2>
      <form action="<?= e(base_url($path . '/status')) ?>" method="post">
        <?= Csrf::field() ?>
        <input type="hidden" name="status" value="<?= $account['status'] === 'active' ? 'banned' : 'active' ?>">
        <button class="button button-secondary" type="submit"><?= $account['status'] === 'active' ? 'Lock account' : 'Unlock account' ?></button>
      </form>
      <form class="delete-form" action="<?= e(base_url($path . '/delete')) ?>" method="post">
        <?= Csrf::field() ?>
        <label class="check-label"><input type="checkbox" name="confirm_delete" value="1" required> I confirm that I want to delete this account</label>
        <button class="button button-danger" type="submit">Delete account</button>
      </form>
    </section>
  </div>
<?php endif; ?>
