<div class="card" style="margin-bottom:24px; background:linear-gradient(135deg,#071b27,#0d2b3c); color:#fff; border-color:rgba(0,192,135,0.28);">
  <span class="eyebrow eyebrow-dark">Partner Program</span>
  <h3 style="color:#fff; font-size:1.5rem; margin-bottom:6px;">Your Referral Link</h3>
  <p style="color:#cbd5e1; margin:0 0 16px; max-width:560px;">Earn up to 5 tiers of commissions whenever referred members deploy capital into an active strategy.</p>
  <div class="copy-box" style="max-width:560px; background:rgba(255,255,255,0.06); border-color:rgba(255,255,255,0.16);">
    <input id="partner-link" type="text" readonly style="color:#fff;" value="<?= e(url('/register?ref=' . urlencode($user['username']))) ?>">
    <button type="button" class="btn btn-primary btn-sm" data-copy-target="#partner-link">Copy Link</button>
  </div>
  <div class="ref-level-grid" style="margin-top:22px;">
    <?php foreach ($levels as $lvl): ?>
      <div class="ref-level-card">
        <div style="font-size:11.5px; color:#94a3b8; font-weight:700;">LEVEL <?= (int) $lvl['level'] ?></div>
        <strong class="mono"><?= number_format((float) $lvl['percent'], 1) ?>%</strong>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <div class="panel-header"><h3>Direct Referred Members (<?= count($referrals) ?>)</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Member</th><th>Allocated</th><th>Joined</th></tr></thead>
        <tbody>
          <?php if (!$referrals): ?>
            <tr><td colspan="3" class="text-center text-muted">No referrals yet. Share your link to start building your network.</td></tr>
          <?php else: foreach ($referrals as $r): ?>
            <tr>
              <td><strong><?= e($r['firstname'] . ' ' . $r['lastname']) ?></strong><br><span class="text-muted" style="font-size:12px;">@<?= e($r['username']) ?></span></td>
              <td class="mono"><?= money($r['total_invest']) ?></td>
              <td class="text-muted"><?= e(date('M j, Y', strtotime($r['created_at']))) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="panel-header"><h3>Commission History</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>From</th><th>Level</th><th>Amount</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (!$bonuses): ?>
            <tr><td colspan="4" class="text-center text-muted">No referral commissions earned yet.</td></tr>
          <?php else: foreach ($bonuses as $b): ?>
            <tr>
              <td>@<?= e($b['from_username']) ?></td>
              <td><span class="badge badge-info">L<?= (int) $b['level'] ?></span></td>
              <td class="mono text-accent"><strong>+<?= money($b['amount']) ?></strong></td>
              <td class="text-muted"><?= e(time_ago($b['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
