<section class="admin-shell">
    <div class="nv-container dashboard-layout">
        <?php require app_path('views/admin/partials/sidebar.php'); ?>
        <div class="admin-main">
            <div class="dashboard-head reveal"><div><p class="eyebrow">User management</p><h1>Members.</h1><p>Delete registered member accounts and related records through controlled admin actions.</p></div></div>
            <div class="table-shell reveal"><table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th>Action</th></tr></thead><tbody>
            <?php foreach($members as $member): ?><tr id="member-row-<?= e($member['id']) ?>"><td><?= e($member['name']) ?></td><td><?= e($member['email']) ?></td><td><?= e($member['phone']) ?></td><td><?= e($member['address']) ?></td><td><button class="nv-btn nv-btn-danger nv-btn-small" onclick="deleteMember('<?= url('/admin/members/' . $member['id'] . '/delete') ?>','member-row-<?= e($member['id']) ?>')">Delete</button></td></tr><?php endforeach; ?>
            <?php if(!$members): ?><tr><td colspan="5">No members found.</td></tr><?php endif; ?>
            </tbody></table></div>
        </div>
    </div>
</section>
