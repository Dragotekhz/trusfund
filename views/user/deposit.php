<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:6px;"><?= e(__('Submit a Deposit')) ?></h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 18px;"><?= e(__('Select a crypto network, send the exact amount to the settlement address shown, and upload your payment screenshot before submitting.')) ?></p>

    <form action="/dashboard/deposit" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label" for="deposit-gateway"><?= e(__('Payment Network')) ?></label>
        <select name="gateway_id" id="deposit-gateway" class="form-control" required>
          <option value="" selected disabled><?= e(__('Choose a payment network...')) ?></option>
          <?php foreach ($gateways as $gw):
            $gwName = (string) $gw['name'];
            $gwCurr = (string) $gw['currency'];
            $gwLabel = str_contains($gwName, '(' . $gwCurr . ')') ? $gwName : ($gwName . ' (' . $gwCurr . ')');
          ?>
            <option
              value="<?= (int) $gw['id'] ?>"
              data-address="<?= e($gw['wallet_address']) ?>"
              data-network="<?= e($gw['network']) ?>"
              data-instructions="<?= e(__($gw['instructions'])) ?>"
              data-min="<?= number_format((float) $gw['min_amount'], 0) ?>"
              data-max="<?= number_format((float) $gw['max_amount'], 0) ?>">
              <?= e($gwLabel) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <div id="gw-range" class="text-muted" style="font-size:12px; margin-top:5px;"></div>
      </div>

      <div id="gw-inline-box" class="gw-inline-box" hidden>
        <div class="gw-inline-head">
          <span class="eyebrow eyebrow-dark" style="margin:0;"><?= e(__('Settlement Instructions')) ?></span>
          <span id="gw-network" class="badge badge-success"></span>
        </div>
        <p id="gw-instructions" class="gw-inline-inst"></p>

        <label class="form-label" for="gw-address" style="color:#94a3b8; margin-bottom:6px;"><?= e(__('Settlement Wallet Address')) ?></label>
        <div class="copy-box" style="background:rgba(255,255,255,0.06); border-color:rgba(255,255,255,0.16);">
          <input id="gw-address" type="text" readonly style="color:#fff;">
          <button type="button" class="btn btn-primary btn-sm" data-copy-target="#gw-address" data-copied-label="<?= e(__('Copied!')) ?>"><?= e(__('Copy')) ?></button>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label" for="deposit-amount"><?= e(__('Amount (USD)')) ?></label>
        <input id="deposit-amount" type="number" step="0.01" name="amount" required min="10" class="form-control mono" placeholder="1000.00">
      </div>

      <div class="form-group">
        <label class="form-label" for="proof-image-input"><?= e(__('Payment Screenshot (Proof of Payment)')) ?> <span style="color:#f87171;">*</span></label>
        <label for="proof-image-input" class="proof-upload-box" id="proof-dropzone">
          <input id="proof-image-input" type="file" name="proof_image" accept="image/png,image/jpeg,image/webp" required class="proof-file-input">
          <div id="proof-empty-state" class="proof-empty-state">
            <div class="proof-upload-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            </div>
            <div>
              <strong style="display:block; font-size:13.5px;"><?= e(__('Upload screenshot of completed payment')) ?></strong>
              <span class="text-muted" style="font-size:12px;"><?= e(__('PNG, JPG or WEBP · Max 5 MB')) ?></span>
            </div>
          </div>
          <div id="proof-preview-wrap" class="proof-preview-wrap" hidden>
            <img id="proof-preview-img" src="" alt="<?= e(__('Payment proof preview')) ?>" class="proof-preview-img">
            <div class="proof-preview-meta">
              <strong id="proof-preview-name" style="display:block; font-size:13px; word-break:break-all;"></strong>
              <span class="text-accent" style="font-size:12px; font-weight:600;"><?= e(__('Click to change screenshot')) ?></span>
            </div>
          </div>
        </label>
      </div>

      <div class="form-group">
        <label class="form-label" for="proof-note"><?= e(__('Transaction ID / Hash (Optional if visible in screenshot)')) ?></label>
        <input id="proof-note" type="text" name="proof_note" class="form-control" placeholder="<?= e(__('e.g. 0x9f2c... or TRON / BTC transaction hash')) ?>">
        <div class="text-muted" style="font-size:12px; margin-top:5px;">
          <?= e(__('Paste the Transaction ID (TXID) from your wallet or exchange after sending your transfer.')) ?>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-lg btn-block"><?= e(__('Submit Deposit Request')) ?></button>
    </form>
  </div>

  <div class="card" style="background:var(--bg-dark); color:#fff; border-color:var(--border-dark);">
    <span class="eyebrow eyebrow-dark"><?= e(__('How to Deposit')) ?></span>
    <h3 style="color:#fff; margin-bottom:14px;"><?= e(__('Complete Your Deposit in 3 Steps')) ?></h3>

    <div style="display:grid; gap:12px; margin-bottom:20px;">
      <div style="padding:12px 14px; border-radius:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(148,163,184,0.14); font-size:13.5px; color:#cbd5e1;">
        <strong style="color:#34d399; display:block; margin-bottom:2px;">1. <?= e(__('Select Wallet & Copy Address')) ?></strong>
        <?= e(__('Choose your preferred network under Payment Network. The wallet address will appear right below it so you can copy it.')) ?>
      </div>
      <div style="padding:12px 14px; border-radius:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(148,163,184,0.14); font-size:13.5px; color:#cbd5e1;">
        <strong style="color:#34d399; display:block; margin-bottom:2px;">2. <?= e(__('Send Exact Amount')) ?></strong>
        <?= e(__('Transfer the exact amount from your crypto wallet or exchange and take a screenshot of the confirmation.')) ?>
      </div>
      <div style="padding:12px 14px; border-radius:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(148,163,184,0.14); font-size:13.5px; color:#cbd5e1;">
        <strong style="color:#34d399; display:block; margin-bottom:2px;">3. <?= e(__('Upload Proof & Submit')) ?></strong>
        <?= e(__('Attach your payment screenshot, enter the amount (and optional TXID), and submit for treasury verification.')) ?>
      </div>
    </div>

    <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
      <img src="/assets/img/gateways/usdt.png" alt="USDT" class="rail-thumb">
      <img src="/assets/img/gateways/btc.png" alt="BTC" class="rail-thumb">
      <img src="/assets/img/gateways/eth.png" alt="ETH" class="rail-thumb">
      <span class="text-muted" style="font-size:12px;"><?= e(__('Supported Crypto Networks')) ?></span>
    </div>

    <?php if (app_config('env') === 'local'): ?>
      <div style="margin-top:18px; padding:12px 14px; border-radius:12px; background:rgba(245,158,11,0.12); border:1px solid rgba(245,158,11,0.3); color:#fde68a; font-size:12.5px;">
        <strong>Local Test Note:</strong> Addresses above are placeholder test strings. Approve pending deposits from the <a href="/admin/deposits" style="text-decoration:underline;">Admin Console</a> during local testing.
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <div class="panel-header"><h3><?= e(__('Deposit History')) ?></h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th><?= e(__('Ref ID')) ?></th><th><?= e(__('Network')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('Proof / Note')) ?></th><th><?= e(__('Status')) ?></th><th><?= e(__('Date')) ?></th></tr></thead>
      <tbody>
        <?php if (!$deposits): ?>
          <tr><td colspan="6" class="text-center text-muted"><?= e(__('No deposits submitted yet.')) ?></td></tr>
        <?php else: foreach ($deposits as $d): ?>
          <tr>
            <td class="mono" style="font-size:12.5px;"><?= e($d['trx_id']) ?></td>
            <td><?= e($d['gateway_name']) ?></td>
            <td class="mono"><strong><?= money($d['amount']) ?></strong></td>
            <td style="font-size:12.5px;">
              <?= e($d['proof_note']) ?>
              <?php if (!empty($d['proof_image'])): ?>
                <div style="margin-top:5px;">
                  <a href="/deposits/proof/<?= (int) $d['id'] ?>" target="_blank" rel="noopener" class="proof-pill-link">
                    <img src="/deposits/proof/<?= (int) $d['id'] ?>" alt="<?= e(__('Screenshot')) ?>" class="proof-mini-thumb">
                    <span><?= e(__('View Screenshot')) ?></span>
                  </a>
                </div>
              <?php endif; ?>
              <?php if ($d['feedback']): ?><br><span class="text-muted"><?= e(__('Note')) ?>: <?= e($d['feedback']) ?></span><?php endif; ?>
            </td>
            <td><?= status_badge($d['status'], 'fund') ?></td>
            <td class="text-muted"><?= e(time_ago($d['created_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
