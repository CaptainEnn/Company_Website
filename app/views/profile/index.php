<h1>My Profile</h1>
<?php if ($account['must_change_password']): ?>
  <p class="notice notice-error">Your current password is temporary. Please change it to use your account.</p>
<?php endif; ?>
<div class="profile-grid">
  <?php if (!$account['must_change_password']): ?>
    <section class="panel">
      <h2>Personal Information</h2>
      <form action="<?= e(base_url('profile/details')) ?>" method="post">
        <?= Csrf::field() ?>
        <?php $showPhone = true; require BASE_PATH . '/app/views/partials/account-fields.php'; ?>
        <label for="email-password">Current password (required when changing email)</label>
        <input id="email-password" name="email_password" type="password" autocomplete="current-password"
          data-email-password data-original-email="<?= e($account['email']) ?>">
        <button type="submit">Save changes</button>
      </form>
    </section>
    <section class="panel">
      <h2>Profile Picture</h2>
      <?php if ($account['avatar']): ?>
        <img class="avatar" src="<?= e(base_url($account['avatar'])) ?>" alt="Profile picture of <?= e($account['name']) ?>" width="96" height="96">
      <?php else: ?>
        <p>No profile picture yet.</p>
      <?php endif; ?>
      <form action="<?= e(base_url('profile/avatar')) ?>" method="post" enctype="multipart/form-data">
        <?= Csrf::field() ?>
        <label for="avatar">Choose a new image</label>
        <input id="avatar" name="avatar" type="file" required accept="image/jpeg,image/png,image/webp"
          data-image-limit="<?= e(config('upload.max_size')) ?>" aria-describedby="avatar-hint">
        <small id="avatar-hint">JPEG, PNG or WebP. Maximum <?= e(config('upload.max_size') / 1048576) ?> MB.</small>
        <button type="submit">Upload image</button>
      </form>
    </section>
  <?php endif; ?>
  <section class="panel">
    <h2>Change Password</h2>
    <form action="<?= e(base_url('profile/password')) ?>" method="post">
      <?= Csrf::field() ?>
      <label for="current-password">Current password</label>
      <input id="current-password" name="current_password" type="password" required autocomplete="current-password">
      <?php require BASE_PATH . '/app/views/partials/new-password.php'; ?>
      <button type="submit">Change Password</button>
    </form>
  </section>
</div>
