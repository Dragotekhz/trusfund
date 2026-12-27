<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:6px;">Submit a Deposit</h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;">Select a funding network, send the exact amount to the settlement address shown, and submit your transaction reference for treasury approval.</p>

    <form action="/dashboard/deposit" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label" for="deposit-gateway">Payment Rail</label>
        <select name="gateway_id" id="deposit-gateway" class="form-control" required>
          <?php foreach ($gateways as $gw): ?>
            <option
              value="<?= (int) $gw['id'] ?>"
              data-address="<?= e($gw['wallet_address']) ?>"
              data-network="<?= e($gw['network']) ?>"
              data-instructions="<?= e($gw['instructions']) ?>"
              data-min="<?= number_format((float) $gw['min_amount'], 0) ?>"
              data-max="<?= number_format((float) $gw['max_amount'], 0) ?>">
              <?= e($gw['name']) ?> (<?= e($gw['currency']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <div id="gw-range" class="text-muted" style="font-size:12px; margin-top:5px;"></div>
      </div>

      <div class="form-group">
        <label class="form-label">Amount (USD)</label>
        <input type="number" step="0.01" name="amount" required min="10" class="form-control mono" placeholder="1000.00">
      </div>

      <div class="form-group">
        <label class="form-label">Transaction Hash / Payment Reference</label>
        <input type="text" name="proof_note" required class="form-control" placeholder="e.g. TXID 0x9f2c... or wire reference number">
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block">Submit Deposit Request</button>
    </form>
  </div>

  <div class="card" style="background:var(--bg-dark); color:#fff; border-color:var(--border-dark);">
    <span class="eyebrow eyebrow-dark">Settlement Instructions</span>
    <h3 id="gw-network" style="color:#fff; margin-bottom:10px;">TRON (TRC20)</h3>
    <p id="gw-instructions" style="color:#cbd5e1; font-size:14px; margin:0 0 18px;"></p>

    <label class="form-label" style="color:#94a3b8;">Settlement Wallet / Account</label>
    <div class="copy-box" style="background:rgba(255,255,255,0.06); border-color:rgba(255,255,255,0.14);">
      <input id="gw-address" type="text" readonly style="color:#fff;">
      <button type="button" class="btn btn-primary btn-sm" data-copy-target="#gw-address">Copy</button>
    </div>

    <div style="margin-top:18px; display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
      <img src="/assets/img/gateways/usdt.png" alt="USDT" class="rail-thumb">
      <img src="/assets/img/gateways/btc.png" alt="BTC" class="rail-thumb">
      <img src="/assets/img/gateways/eth.png" alt="ETH" class="rail-thumb">
      <img src="/assets/img/gateways/wire.jpg" alt="Wire" class="rail-thumb">
      <span class="text-muted" style="font-size:12px;">Supported Settlement Rails</span>
    </div>

    <div style="margin-top:18px; padding:12px 14px; border-radius:12px; background:rgba(245,158,11,0.12); border:1px solid rgba(245,158,11,0.3); color:#fde68a; font-size:12.5px;">
      <strong>Local Test Note:</strong> Addresses above are placeholder test strings. Approve pending deposits from the <a href="/admin/deposits" style="text-decoration:underline;">Admin Console</a> during local testing.
    </div>
  </div>
</div>

<div class="card">
  <div class="panel-header"><h3>Deposit History</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Ref ID</th><th>Gateway</th><th>Amount</th><th>Proof / Note</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php if (!$deposits): ?>
          <tr><td colspan="6" class="text-center text-muted">No deposits submitted yet.</td></tr>
        <?php else: foreach ($deposits as $d): ?>
          <tr>
            <td class="mono" style="font-size:12.5px;"><?= e($d['trx_id']) ?></td>
            <td><?= e($d['gateway_name']) ?></td>
            <td class="mono"><strong><?= money($d['amount']) ?></strong></td>
            <td style="font-size:12.5px;"><?= e($d['proof_note']) ?><?php if ($d['feedback']): ?><br><span class="text-muted">Note: <?= e($d['feedback']) ?></span><?php endif; ?></td>
            <td><?= status_badge($d['status'], 'fund') ?></td>
            <td class="text-muted"><?= e(time_ago($d['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
