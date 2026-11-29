<?php
    $pageUrl = fn(int $number): string => '/stats?' . http_build_query(array_merge($filters, ['page' => $number]));

    $start = max(2, $pagination['page'] - 2);
    $end = min($pagination['lastPage'] - 1, $pagination['page'] + 2);
?>
<?php if ($pagination['lastPage'] > 1): ?>
    <div class="card-footer">
        <ul class="pagination pagination-sm justify-content-center mb-0">
            <li class="page-item <?= $pagination['page'] <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $this->e($pageUrl($pagination['page'] - 1)) ?>">Previous</a>
            </li>
            <li class="page-item <?= $pagination['page'] === 1 ? 'active' : '' ?>">
                <a class="page-link" href="<?= $this->e($pageUrl(1)) ?>">1</a>
            </li>
            <?php if ($start > 2): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
            <?php for ($number = $start; $number <= $end; $number++): ?>
                <li class="page-item <?= $number === $pagination['page'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $this->e($pageUrl($number)) ?>"><?= $number ?></a>
                </li>
            <?php endfor; ?>
            <?php if ($end < $pagination['lastPage'] - 1): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
            <li class="page-item <?= $pagination['page'] === $pagination['lastPage'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= $this->e($pageUrl($pagination['lastPage'])) ?>"><?= $pagination['lastPage'] ?></a>
            </li>
            <li class="page-item <?= $pagination['page'] >= $pagination['lastPage'] ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $this->e($pageUrl($pagination['page'] + 1)) ?>">Next</a>
            </li>
        </ul>
    </div>
<?php endif; ?>