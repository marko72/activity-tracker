<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->e($title ?? 'Activity Tracker') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">Activity Tracker</a>
        <div class="navbar-nav">
            <?php if(isset($currentUser)): ?>
                <a class="nav-link" href="/page-a">Page A</a>
                <a class="nav-link" href="/page-b">Page B</a>
                <?php if($currentUser->isAdmin()): ?>
                    <a class="nav-link" href="/stats">Stat</a>
                    <a class="nav-link" href="/reports">Reports</a>
                <?php endif ?>
                <form method="post" action="/logout">
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            <?php else: ?>
                <a class="nav-link" href="/login">Login</a>
                <a class="nav-link" href="/register">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container">
    <?= $content ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('form.needs-validation').forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
            }
            form.classList.add('was-validated');
        });
    });
</script>
</body>
</html>