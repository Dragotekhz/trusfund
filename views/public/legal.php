<section class="page-banner">
  <div class="container">
    <h1><?= e($heading) ?></h1>
    <p>Effective date: <?= date('F j, Y') ?> &middot; <?= e(setting('site_domain', 'trustedfundsltd.com')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="card" style="padding:36px;">
      <?php foreach ($sections as $sec): ?>
        <h3 style="margin-top:20px;"><?= e($sec['title']) ?></h3>
        <p class="text-muted"><?= e($sec['body']) ?></p>
      <?php endforeach; ?>
    </div>
  </div>
</section>
