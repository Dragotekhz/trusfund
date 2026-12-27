<div class="card" style="margin-bottom:24px;">
  <h3 style="margin-bottom:16px;">Create New Trading Plan</h3>
  <form action="/admin/plans" method="post">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Plan Name</label>
        <input type="text" name="name" required class="form-control" placeholder="e.g. Quantum Yield">
      </div>
      <div class="form-group">
        <label class="form-label">Strategy Tag</label>
        <input type="text" name="strategy_tag" class="form-control" value="Multi-Asset">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Minimum (USD)</label>
        <input type="number" step="0.01" name="minimum_amount" required class="form-control mono" value="1000">
      </div>
      <div class="form-group">
        <label class="form-label">Maximum (USD)</label>
        <input type="number" step="0.01" name="maximum_amount" required class="form-control mono" value="25000">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Profit Rate (% per cycle)</label>
        <input type="number" step="0.01" name="profit_rate" required class="form-control mono" value="1.50">
      </div>
      <div class="form-group">
        <label class="form-label">Maturity (cycles)</label>
        <input type="number" name="maturity" required class="form-control mono" value="20">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Accrual Schedule</label>
        <select name="interval_hours" class="form-control">
          <option value="1">Hourly (Every 1 hour)</option>
          <option value="24" selected>Daily (Every 24 hours)</option>
          <option value="168">Weekly (Every 7 days)</option>
          <option value="720">Monthly (Every 30 days)</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Badge (Optional)</label>
        <input type="text" name="badge" class="form-control" placeholder="Featured">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Options</label>
      <div style="display:flex; gap:18px; padding-top:4px; font-size:13.5px;">
        <label><input type="checkbox" name="is_capital_back" value="1" checked> Principal back</label>
        <label><input type="checkbox" name="featured" value="1"> Featured</label>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Short Description</label>
      <input type="text" name="description" class="form-control" placeholder="Brief summary shown on pricing cards">
    </div>
    <button type="submit" class="btn btn-primary">Create Strategy Plan</button>
  </form>
</div>

<div class="card">
  <div class="panel-header"><h3>Existing Plans</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Name</th><th>Tag</th><th>Range</th><th>Rate</th><th>Cycles</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($plans as $p): ?>
          <tr>
            <td><strong><?= e($p['name']) ?></strong> <?php if ($p['featured']): ?><span class="badge badge-info">Featured</span><?php endif; ?></td>
            <td><?= e($p['strategy_tag']) ?></td>
            <td class="mono"><?= money($p['minimum_amount']) ?> – <?= money($p['maximum_amount']) ?></td>
            <td class="mono text-accent"><strong><?= number_format((float) $p['profit_rate'], 2) ?>%</strong></td>
            <td class="mono"><?= (int) $p['maturity'] ?> <?= e($p['interval_label']) ?></td>
            <td><?= status_badge($p['status']) ?></td>
            <td>
              <form action="/admin/plans/<?= (int) $p['id'] ?>/toggle" method="post" class="inline-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline btn-sm"><?= (int) $p['status'] === 1 ? 'Disable' : 'Enable' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
