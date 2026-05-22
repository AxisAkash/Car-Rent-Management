<section class="page-hero compact-page-hero">
    <div class="nv-container reveal">
        <p class="eyebrow">Nordvale Stories</p>
        <h1>Rental experiences, shared clearly.</h1>
        <p>Members can publish experiences. Admins can moderate every post according to the project requirement.</p>
    </div>
</section>

<section class="nv-section section-tight">
    <div class="nv-container blog-layout">
        <?php if(Auth::check()): ?>
        <form class="form-card reveal" id="blogForm" action="<?= url('/api/blogs') ?>" method="POST">
            <?= Csrf::field() ?>
            <h2>Post an experience</h2>
            <div class="form-group"><label class="label">Title</label><input class="input" name="title" data-required data-label="Title" placeholder="Example: Smooth airport transfer"><small class="error-text js-error"></small></div>
            <div class="form-group"><label class="label">Content</label><textarea class="textarea" name="content" data-required data-label="Content" placeholder="Write your rental experience..."></textarea><small class="error-text js-error"></small></div>
            <button class="nv-btn nv-btn-primary full-btn" type="submit">Publish story</button>
        </form>
        <?php else: ?>
            <div class="form-card reveal"><h2>Want to share?</h2><p>Please <a href="<?= url('/login') ?>">login</a> to post your experience.</p></div>
        <?php endif; ?>

        <div class="blog-feed" id="blogList">
            <?php foreach($blogs as $blog): ?>
            <article class="blog-post-card reveal">
                <div class="blog-meta"><span><?= e($blog['author_name']) ?></span><span><?= e($blog['created_at']) ?></span><span class="pill"><?= e($blog['author_role']) ?></span></div>
                <h3><?= e($blog['title']) ?></h3>
                <p><?= nl2br(e($blog['content'])) ?></p>
                <?php if(Auth::isAdmin() || (Auth::check() && (int)$blog['user_id'] === Auth::id())): ?><button class="nv-btn nv-btn-danger nv-btn-small" onclick="deleteBlog('<?= e($blog['id']) ?>')">Delete</button><?php endif; ?>
            </article>
            <?php endforeach; ?>
            <?php if(!$blogs): ?><div class="empty-state reveal"><h3>No stories yet</h3><p>Be the first to share a rental experience.</p></div><?php endif; ?>
        </div>
    </div>
</section>
<script>window.currentUserId='<?= e((string)(Auth::id() ?? '')) ?>';window.currentUserRole='<?= e((string)(Auth::role() ?? 'guest')) ?>';window.blogDeleteBase='<?= url('/api/blogs') ?>';</script>
<script src="<?= asset('js/blog.js') ?>"></script>
