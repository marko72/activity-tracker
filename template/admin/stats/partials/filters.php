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