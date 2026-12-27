<div class="card" style="max-width:640px;">
  <h3 style="margin-bottom:6px;">5-Level Referral Commission Percentages</h3>
  <p class="text-muted" style="font-size:13.5px; margin:0 0 20px;">Commissions are automatically credited to the upline Yield Wallet when a referred client allocates into a strategy.</p>

  <form action="/admin/referrals" method="post">
    <?= csrf_field() ?>
    <?php foreach ($levels as $lvl): ?>
      <div class="form-group" style="display:flex; align-items:center; justify-content:space-between; gap:16px;">
        <label class="form-label" style="margin:0;">Level <?= (int) $lvl['level'] ?> Commission (%)</label>
        <input type="number" step="0.1" min="0" max="50" name="levels[<?= (int) $lvl['id'] ?>]" value="<?= e($lvl['percent']) ?>" class="form-control mono" style="width:140px;">
      </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-primary">Save Commission Structure</button>
  </form>
</div>
