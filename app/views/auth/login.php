<section class="panel auth-panel">
  <h1>Sign in</h1>
  <form action="<?= e(base_url('login')) ?>" method="post">
    <?= Csrf::field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($values['email']) ?>" maxlength="150" required autocomplete="username">
    <label for="login-password">Password</label>
    <input id="login-password" name="password" type="password" maxlength="72" required autocomplete="current-password">
    <button type="submit">Sign in</button>
  </form>
  <p>Do not have an account? <a href="<?= e(base_url('register')) ?>">Sign up</a></p>
</section>
