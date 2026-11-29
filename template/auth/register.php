<div class="row justify-content-center">
    <div class="col-md-5">
        <h1 class="h3 mb-3">Registration</h1>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= $this->e($error) ?></div>
        <?php endif; ?>
        <form method="post" action="/register" class="card card-body needs-validation" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="<?= $this->e($email ?? '') ?>" class="form-control" required>
                <div class="invalid-feedback">Enter a valid email address.</div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                <div class="invalid-feedback">Password must be at least 8 characters long.</div>
            </div>
            <button type="submit" class="btn btn-success">Register</button>
        </form>
    </div>
</div>