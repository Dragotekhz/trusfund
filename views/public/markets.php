<section class="page-banner">
  <div class="container">
    <span class="eyebrow eyebrow-dark"><?= e(__('Global Liquidity')) ?></span>
    <h1><?= e(__('Multi-Asset Markets')) ?></h1>
    <p><?= e(__('Representative digital assets, FX majors, equities indices, and commodities monitored by our allocation engine.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:center; margin-bottom:34px;">
      <div>
        <span class="eyebrow"><?= e(__('Institutional Liquidity')) ?></span>
        <h2><?= e(__('Crypto, FX, Indices & Commodities in One Feed')) ?></h2>
        <p class="text-muted"><?= e(__('Our multi-asset desk monitors spot digital assets alongside global macro instruments to balance directional momentum with hedged yield.')) ?></p>
      </div>
      <div class="visual-frame" style="background:linear-gradient(135deg,#071b27,#0d2b3c); padding:20px;">
        <img src="/assets/img/markets-visual.png" alt="Multi-asset market visualization" style="max-height:240px; object-fit:contain; margin:0 auto;">
      </div>
    </div>

    <div class="card">
      <div class="panel-header">
        <h3><?= e(__('Market Snapshot Board')) ?></h3>
        <span class="badge badge-info"><?= e(__('Indicative Reference Quotes')) ?></span>
      </div>
      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th><?= e(__('Instrument')) ?></th>
              <th><?= e(__('Asset Class')) ?></th>
              <th><?= e(__('Spot Price')) ?></th>
              <th><?= e(__('24h Change')) ?></th>
              <th><?= e(__('24h Volume')) ?></th>
              <th><?= e(__('Desk Action')) ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($markets as $m): ?>
              <tr>
                <td><strong><?= e($m['pair']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= e($m['name']) ?></span></td>
                <td><span class="badge badge-neutral"><?= e(__($m['class'])) ?></span></td>
                <td class="mono"><strong><?= e($m['price']) ?></strong></td>
                <td class="mono <?= $m['up'] ? 'text-accent' : 'text-danger' ?>"><strong><?= e($m['change']) ?></strong></td>
                <td class="mono text-muted"><?= e($m['volume']) ?></td>
                <td><a href="/plans" class="btn btn-outline btn-sm"><?= e(__('View Strategy')) ?></a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
