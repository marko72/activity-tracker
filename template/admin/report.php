<div class="card mb-4">
    <div class="card-header">Daily activity</div>
    <div class="card-body">
        <?php if ($daily === []): ?>
            <p class="text-muted mb-0">No data for the selected filters.</p>
        <?php else: ?>
            <canvas id="daily-chart" height="100"></canvas>

            <div class="table-responsive mt-4">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th class="text-end">Page A views</th>
                        <th class="text-end">Page B views</th>
                        <th class="text-end">Buy a cow clicks</th>
                        <th class="text-end">Download clicks</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($daily as $row): ?>
                        <tr>
                            <td><?= $this->e((string) $row['day']) ?></td>
                            <td class="text-end"><?= (int) $row['page_a_views'] ?></td>
                            <td class="text-end"><?= (int) $row['page_b_views'] ?></td>
                            <td class="text-end"><?= (int) $row['buy_cow_clicks'] ?></td>
                            <td class="text-end"><?= (int) $row['downloads'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>



<?php if ($daily !== []): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const events = <?= json_encode($daily, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        console.log(events);

        new Chart(document.getElementById('daily-chart'), {
            type: 'bar',
            data: {
                labels: events.map(row => row.day),
                datasets: [
                    { label: 'Page A views', data: events.map(row => row.page_a_views), backgroundColor: '#0d6efd' },
                    { label: 'Page B views', data: events.map(row => row.page_b_views), backgroundColor: '#6f42c1' },
                    { label: 'Buy a cow clicks', data: events.map(row => row.buy_cow_clicks), backgroundColor: '#198754' },
                    { label: 'Download clicks', data: events.map(row => row.downloads), backgroundColor: '#fd7e14' },
                ],
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
            },
        });
    </script>
<?php endif; ?>