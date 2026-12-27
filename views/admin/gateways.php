<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:14px;">Add Deposit Gateway</h3>
    <form action="/admin/gateways" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Gateway Name</label>
          <input type="text" name="name" required class="form-control" placeholder="Solana (SOL)">
        </div>
        <div class="form-group">
          <label class="form-label">Currency / Network</label>
          <input type="text" name="currency" required class="form-control" placeholder="SOL">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Network Label</label>
        <input type="text" name="network" class="form-control" placeholder="Solana Mainnet">
      </div>
      <div class="form-group">
        <label class="form-label">Deposit Wallet Address / Account</label>
        <input type="text" name="wallet_address" required class="form-control mono" placeholder="Wallet address or wire instructions">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Min Amount (USD)</label>
          <input type="number" step="0.01" name="min_amount" required class="form-control mono" value="50">
        </div>
        <div class="form-group">
          <label class="form-label">Max Amount (USD)</label>
          <input type="number" step="0.01" name="max_amount" required class="form-control mono" value="250000">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Instructions</label>
        <input type="text" name="instructions" class="form-control" placeholder="Send only on the specified network.">
      </div>
      <button type="submit" class="btn btn-primary">Add Deposit Gateway</button>
    </form>
  </div>

  <div class="card">
    <h3 style="margin-bottom:14px;">Add Payout Method</h3>
    <form action="/admin/payout-methods" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Method Name</label>
          <input type="text" name="name" required class="form-control" placeholder="USDT (ERC20)">
        </div>
        <div class="form-group">
          <label class="form-label">Network</label>
          <input type="text" name="network" class="form-control" placeholder="Ethereum (ERC20)">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Min Payout</label>
          <input type="number" step="0.01" name="min_amount" required class="form-control mono" value="50">
        </div>
        <div class="form-group">
          <label class="form-label">Max Payout</label>
          <input type="number" step="0.01" name="max_amount" required class="form-control mono" value="100000">
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Fixed Charge ($)</label>
          <input type="number" step="0.01" name="fixed_charge" required class="form-control mono" value="2">
        </div>
        <div class="form-group">
          <label class="form-label">Percent Charge (%)</label>
          <input type="number" step="0.01" name="percent_charge" required class="form-control mono" value="1">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Processing Time</label>
        <input type="text" name="processing_time" class="form-control" value="Within 2–12 hours">
      </div>
      <button type="submit" class="btn btn-dark">Add Payout Method</button>
    </form>
  </div>
</div>

<div class="card" style="margin-bottom:24px;">
  <div class="panel-header"><h3>Deposit Gateways (Edit Wallet Addresses &amp; Status)</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Gateway</th><th>Wallet Address / Account</th><th>Limits</th><th>Status</th><th>Save</th></tr></thead>
      <tbody>
        <?php foreach ($gateways as $gw): ?>
          <tr>
            <td><strong><?= e($gw['name']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= e($gw['network']) ?></span></td>
            <td>
              <form action="/admin/gateways/<?= (int) $gw['id'] ?>/update" method="post" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                <?= csrf_field() ?>
                <input type="text" name="wallet_address" value="<?= e($gw['wallet_address']) ?>" class="form-control mono" style="padding:6px 8px; font-size:12px; min-width:250px;">
                <input type="number" step="0.01" name="min_amount" value="<?= e($gw['min_amount']) ?>" class="form-control mono" style="padding:6px 8px; width:85px; font-size:12px;" title="Min">
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
              </form>
            </td>
            <td class="mono" style="font-size:12px;"><?= money($gw['min_amount']) ?>–<?= money($gw['max_amount']) ?></td>
            <td><?= status_badge($gw['status']) ?></td>
            <td>
              <form action="/admin/gateways/<?= (int) $gw['id'] ?>/toggle" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline btn-sm"><?= (int) $gw['status'] === 1 ? 'Disable' : 'Enable' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <div class="panel-header"><h3>Payout Methods</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Method</th><th>Limits</th><th>Fees</th><th>Processing</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php foreach ($methods as $m): ?>
          <tr>
            <td><strong><?= e($m['name']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= e($m['network']) ?></span></td>
            <td class="mono" style="font-size:12px;"><?= money($m['min_amount']) ?>–<?= money($m['max_amount']) ?></td>
            <td class="mono" style="font-size:12px;">$<?= number_format((float) $m['fixed_charge'], 2) ?> + <?= number_format((float) $m['percent_charge'], 1) ?>%</td>
            <td style="font-size:12.5px;"><?= e($m['processing_time']) ?></td>
            <td><?= status_badge($m['status']) ?></td>
            <td>
              <form action="/admin/payout-methods/<?= (int) $m['id'] ?>/toggle" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline btn-sm"><?= (int) $m['status'] === 1 ? 'Disable' : 'Enable' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
