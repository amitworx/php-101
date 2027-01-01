<h1>Log in</h1>
<?php if ($problem !== null): ?>
    <p role="alert"><?= $e($problem) ?></p>
<?php endif ?>
<form method="post" action="/login">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <label for="email">Email address</label>
    <input id="email" name="email" type="email" autocomplete="username" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button>Log in</button>
</form>
