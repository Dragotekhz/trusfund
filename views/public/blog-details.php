<section class="page-banner">
  <div class="container" style="max-width:860px;">
    <span class="badge badge-info" style="margin-bottom:12px;"><?= e(__($post['category'])) ?></span>
    <h1><?= e($post['title']) ?></h1>
    <p><?= e(__('Published')) ?> <?= e(date('F j, Y', strtotime($post['created_at'] ?: 'now'))) ?> &middot; <?= e(setting('site_title', 'TrustedFundsLtd')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="card" style="padding:0; overflow:hidden;">
      <?php if ($post['image']): ?>
        <div style="max-height:360px; background:#06131c; overflow:hidden;">
          <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" style="width:100%; max-height:360px; object-fit:cover;">
        </div>
      <?php endif; ?>
      <div style="padding:32px;">
        <p style="font-size:16.5px; font-weight:600; color:var(--text-main); margin-top:0;"><?= e($post['excerpt']) ?></p>
        <div style="white-space:pre-line; color:var(--text-secondary); line-height:1.8; font-size:15px;">
          <?= e($post['body']) ?>
        </div>
        <div style="margin-top:28px; padding-top:20px; border-top:1px solid var(--border-light); display:flex; justify-content:space-between; flex-wrap:wrap; gap:12px;">
          <a href="/blog" class="btn btn-outline btn-sm">&larr; <?= e(__('All Articles')) ?></a>
          <a href="/plans" class="btn btn-primary btn-sm"><?= e(__('Explore Trading Strategies')) ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
