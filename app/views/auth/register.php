<section class="panel auth-panel">
  <h1>Sign up</h1>
  <form action="<?= e(base_url('register')) ?>" method="post">
    <?= Csrf::field() ?>
    <?php require BASE_PATH . '/app/views/partials/account-fields.php'; ?>
    <?php $passwordLabel = 'Password'; require BASE_PATH . '/app/views/partials/new-password.php'; ?>
    <button type="submit">Create account</button>
  </form>
  <p>Already have an account? <a href="<?= e(base_url('login')) ?>">Sign in</a></p>
</section>
