<?php
/**
 * Expected data (everything is optional, the page renders empty without it):
 *
 * @var array $daily   rows: day, page_a_views, page_b_views, buy_cow_clicks, downloads
 * @var array $events  rows: created_at, email, action, target, ip
 * @var array $users   App\Models\User[] for the user filter
 * @var array $filters current filter values from $_GET: date_from, date_to, user_id, action
 */

$events = $events ?? [];
$filters = $filters ?? [];
?>
<h1 class="h3 mb-4">Stats</h1>

<form method="get" action="/stats" class="card card-body mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label for="date_from" class="form-label">Date from</label>
            <input type="date" id="date_from" name="date_from" class="form-control"
                   value="<?= $this->e($filters['date_from'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label for="date_to" class="form-label">Date to</label>
            <input type="date" id="date_to" name="date_to" class="form-control"
                   value="<?= $this->e($filters['date_to'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label for="user_id" class="form-label">User</label>
            <select id="user_id" name="user_id" class="form-select">
                <option value="">All users</option>
                <?php foreach ($users as $user): ?>
                    <option value="<?= $user->id ?>"
                        <?= (string) $user->id === (string) ($filters['user_id'] ?? '') ? 'selected' : '' ?>>
                        <?= $this->e($user->email) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label for="action" class="form-label">Action</label>
            <select id="action" name="action" class="form-select">
                <option value="">All actions</option>
                <?php foreach ($actions as $action): ?>
                    <option value="<?= $action->value ?>"
                        <?= $action->value === ($filters['action'] ?? '') ? 'selected' : '' ?>>
                        <?= $this->e($action->value) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="/stats" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card mb-4">
    <div class="card-header">Events <span class="text-muted">(<?= count($events) ?>)</span></div>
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
</div>

