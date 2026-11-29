<h1 class="h3 mb-4">Stats</h1>

<?php require __DIR__ . "/partials/filters.php" ?>

<div class="card mb-4">
    <div class="card-header">Events <span class="text-muted">(<?= $pagination['total'] ?>)</span></div>
    <div class="card-body p-0">
        <?php if ($events === []): ?>
            <p class="text-muted m-3">No events for the selected filters.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped table-hover mb-0">
                    <thead>
                    <tr>
                        <th>Time (UTC)</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Target</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= $this->e((string) $event['created_at']) ?></td>
                            <td><?= $this->e((string) $event['email']) ?></td>
                            <td><?= $this->e((string) $event['action']) ?></td>
                            <td><?= $this->e($event['target'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/partials/pagination.php' ?>
</div>

