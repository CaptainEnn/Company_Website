<label for="password"><?= e($passwordLabel ?? 'New password') ?></label>
<input id="password" name="password" type="password" minlength="8" maxlength="72" required
  autocomplete="new-password" data-new-password aria-describedby="password-rules">
<small id="password-rules">At least 8 characters, up to 72 bytes.</small>
<label for="confirmation">Confirm password</label>
<input id="confirmation" name="confirmation" type="password" required
  autocomplete="new-password" data-confirm-password>
