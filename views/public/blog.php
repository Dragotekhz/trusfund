<section class="page-banner">
  <div class="container">
    <span class="eyebrow eyebrow-dark">Research &amp; Briefings</span>
    <h1>Market Insights &amp; Platform Notes</h1>
    <p>Crypto basis, G10 macro hedging, and treasury security updates from the <?= e(setting('site_title', 'TrustedFundsLtd')) ?> desk.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <?php foreach ($posts as $post): ?>
        <article class="card" style="display:flex; flex-direction:column; padding:0; overflow:hidden;">
          <div style="height:190px; background:#06131c; overflow:hidden;">
            <img src="<?= e($post['image'] ?: '/assets/img/how-it-works.jpg') ?>" alt="<?= e($post['title']) ?>" style="width:100%; height:100%; object-fit:cover;">
          </div>
          <div style="padding:22px; display:flex; flex-direction:column; flex:1;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; font-size:12px;">
              <span class="badge badge-info"><?= e($post['category']) ?></span>
              <span class="text-muted"><?= e(date('M j, Y', strtotime($post['created_at'] ?: 'now'))) ?></span>
            </div>
            <h3 style="font-size:1.15rem; margin-bottom:10px;"><?= e($post['title']) ?></h3>
            <p class="text-muted" style="font-size:14px; flex:1; margin:0 0 18px;"><?= e($post['excerpt']) ?></p>
            <a href="/blog/<?= (int) $post['id'] ?>" class="btn btn-outline btn-sm">Read Article &rarr;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
