<div class="card" style="margin-bottom:24px;">
  <h3 style="margin-bottom:14px;">Create Investor Tier / Rank</h3>
  <form action="/admin/rankings" method="post">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Tier Code</label>
        <input type="text" name="rank_name" required class="form-control" placeholder="Tier 6">
      </div>
      <div class="form-group">
        <label class="form-label">Rank Title</label>
        <input type="text" name="rank_label" required class="form-control" placeholder="Sovereign">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Min Allocated ($)</label>
        <input type="number" step="0.01" name="min_invest" required class="form-control mono" value="350000">
      </div>
      <div class="form-group">
        <label class="form-label">Min Deposited ($)</label>
        <input type="number" step="0.01" name="min_deposit" required class="form-control mono" value="100000">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Min Earnings ($)</label>
        <input type="number" step="0.01" name="min_earning" required class="form-control mono" value="75000">
      </div>
      <div class="form-group">
        <label class="form-label">Bonus Reward ($)</label>
        <input type="number" step="0.01" name="bonus_reward" required class="form-control mono" value="10000">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Description</label>
      <input type="text" name="description" class="form-control" placeholder="Unlocked upon reaching institutional volume.">
    </div>
    <button type="submit" class="btn btn-primary">Add Investor Tier</button>
  </form>
</div>

<div class="card">
  <div class="panel-header"><h3>Investor Tiers</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Tier</th><th>Title</th><th>Min Alloc</th><th>Min Dep</th><th>Bonus</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($rankings as $r): ?>
          <tr>
            <td><strong><?= e($r['rank_name']) ?></strong></td>
            <td><?= e($r['rank_label']) ?></td>
            <td class="mono"><?= money($r['min_invest']) ?></td>
            <td class="mono"><?= money($r['min_deposit']) ?></td>
            <td class="mono text-accent"><?= money($r['bonus_reward']) ?></td>
            <td><?= status_badge($r['status']) ?></td>
            <td>
              <form action="/admin/rankings/<?= (int) $r['id'] ?>/toggle" method="post" class="inline-form">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline btn-sm"><?= (int) $r['status'] === 1 ? 'Disable' : 'Enable' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
