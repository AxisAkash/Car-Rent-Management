<section class="admin-shell">
    <div class="nv-container dashboard-layout">
        <?php require app_path('views/admin/partials/sidebar.php'); ?>
        <div class="admin-main">
            <div class="dashboard-head reveal">
                <div><p class="eyebrow">Enterprise dashboard</p><h1>Fleet intelligence.</h1><p>Manage cars, members, order history, revenue, and blog moderation from one calm admin panel.</p></div>
                <a class="nv-btn nv-btn-primary" href="<?= url('/admin/cars/create') ?>">Add vehicle</a>
            </div>
            <div class="metric-grid">
                <div class="metric-card reveal"><span>Total cars</span><strong><?= e($stats['cars']) ?></strong><small>Inventory records</small></div>
                <div class="metric-card reveal"><span>Members</span><strong><?= e($stats['members']) ?></strong><small>Registered users</small></div>
                <div class="metric-card reveal"><span>Orders</span><strong><?= e($stats['orders']) ?></strong><small>All rental requests</small></div>
                <div class="metric-card reveal"><span>Revenue</span><strong><?= money($stats['revenue']) ?></strong><small>Confirmed orders</small></div>
            </div>
            <div class="dashboard-grid">
                <div class="chart-card reveal"><div class="card-head"><h2>Booking status</h2><span>Live overview</span></div><canvas id="statusChart" height="145"></canvas></div>
                <div class="chart-card reveal"><div class="card-head"><h2>Operational focus</h2><span>This week</span></div><div class="progress-list"><div><span>Fleet availability</span><strong>84%</strong><i style="--w:84%"></i></div><div><span>Payment completion</span><strong>91%</strong><i style="--w:91%"></i></div><div><span>Member satisfaction</span><strong>96%</strong><i style="--w:96%"></i></div></div></div>
            </div>
            <div class="section-head section-head-row reveal"><div><p class="eyebrow">Recent activity</p><h2>Latest reservations.</h2></div><a class="text-link" href="<?= url('/admin/orders') ?>">View all</a></div>
            <div class="table-shell reveal"><table class="data-table"><thead><tr><th>Member</th><th>Car</th><th>Total</th><th>Status</th></tr></thead><tbody><?php foreach(array_slice($recentOrders,0,7) as $order): ?><tr><td><?= e($order['member_name']) ?></td><td><?= e($order['car_name']) ?></td><td><?= money($order['total_cost']) ?></td><td><span class="pill <?= $order['status']==='confirmed'?'pill-ok':($order['status']==='cancelled'?'pill-danger':'pill-warn') ?>"><?= e($order['status']) ?></span></td></tr><?php endforeach; ?><?php if(!$recentOrders): ?><tr><td colspan="4">No recent orders.</td></tr><?php endif; ?></tbody></table></div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const isLight = document.documentElement.getAttribute('data-theme') === 'light';
new Chart(document.getElementById('statusChart'), {
    type:'doughnut',
    data:{labels:['Pending','Confirmed','Cancelled'], datasets:[{data:[<?= (int)$statusCounts['pending'] ?>,<?= (int)$statusCounts['confirmed'] ?>,<?= (int)$statusCounts['cancelled'] ?>], borderWidth:0, backgroundColor:['#c7a66b','#475569','#9f4747']}]},
    options:{cutout:'72%', plugins:{legend:{position:'bottom', labels:{color:isLight?'#1f2937':'#d8d2c7', boxWidth:10, usePointStyle:true}}}}
});
</script>
