<?php
$domain = setting('site_domain', 'trustedfundsltd.com');
$webhookUrl = 'https://' . $domain . '/mail/webhook';
$hasResend = trim((string) app_config('mail.resend_api_key', '')) !== '';
?>
<div class="card" style="margin-bottom:22px; background:linear-gradient(135deg,#071b27,#0d2b3c); color:#fff; border-color:rgba(0,192,135,0.28);">
  <div class="panel-header" style="margin-bottom:10px;">
    <div>
      <span class="eyebrow eyebrow-dark">Resend Webmail &amp; Inbound Desk</span>
      <h3 style="color:#fff; margin:0;">TrustedFundsLtd Mail Center (<code>/mail</code>)</h3>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
      <span class="badge <?= $hasResend ? 'badge-success' : 'badge-pending' ?>">
        <?= $hasResend ? 'Resend API Connected' : 'Awaiting RESEND_API_KEY' ?>
      </span>
      <form action="/mail/sync" method="post" class="inline-form">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-primary btn-sm">Sync Inbound from Resend</button>
      </form>
    </div>
  </div>

  <div class="grid-2" style="gap:16px; margin-top:12px;">
    <div>
      <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">Resend Receiving Webhook URL (Event: <code>email.received</code>)</div>
      <div class="copy-box" style="background:rgba(255,255,255,0.06); border-color:rgba(255,255,255,0.16);">
        <input id="resend-webhook-url" type="text" readonly style="color:#fff;" value="<?= e($webhookUrl) ?>">
        <button type="button" class="btn btn-primary btn-sm" data-copy-target="#resend-webhook-url">Copy</button>
      </div>
    </div>
    <div>
      <div style="font-size:12px; color:#94a3b8; margin-bottom:5px;">Active Sender &amp; Receiving Addresses</div>
      <div style="font-size:13.5px; color:#e2e8f0; padding-top:6px;" class="mono">
        From: <?= e(app_config('mail.from_address', 'noreply@trustedfundsltd.com')) ?> &middot; Support: <?= e(setting('support_email', 'support@trustedfundsltd.com')) ?>
      </div>
    </div>
  </div>
</div>

<div class="pill-tabs">
  <a href="/mail?tab=inbox" class="pill-tab <?= $tab === 'inbox' ? 'active' : '' ?>">Inbox (<?= count($inbox) ?>)</a>
  <a href="/mail?tab=sent" class="pill-tab <?= $tab === 'sent' ? 'active' : '' ?>">Sent Outbox (<?= count($sent) ?>)</a>
  <a href="/mail?tab=compose" class="pill-tab <?= $tab === 'compose' ? 'active' : '' ?>">Compose / Reply</a>
</div>

<?php if ($tab === 'compose'): ?>
  <div class="card" style="max-width:740px;">
    <h3 style="margin-bottom:14px;">Compose Branded Email (Resend)</h3>
    <form action="/mail/send" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Recipient Email</label>
          <input type="email" name="to_email" required class="form-control" value="<?= e($replyTo) ?>" placeholder="client@domain.com">
        </div>
        <div class="form-group">
          <label class="form-label">Recipient Name</label>
          <input type="text" name="to_name" required class="form-control" value="<?= e($replyName ?: 'Valued Client') ?>">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Subject</label>
        <input type="text" name="subject" required class="form-control" value="<?= e($replySubject) ?>" placeholder="Subject line">
      </div>
      <div class="form-group">
        <label class="form-label">Message Body</label>
        <textarea name="body" required class="form-control" style="min-height:150px;" placeholder="Write your message..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-lg">Send via Resend</button>
    </form>
  </div>

<?php elseif ($tab === 'sent'): ?>
  <div class="grid-2" style="align-items:start;">
    <div class="card" style="padding:14px;">
      <div style="display:grid; gap:8px;">
        <?php if (!$sent): ?>
          <div class="text-muted text-center" style="padding:24px;">No sent emails logged yet.</div>
        <?php else: foreach ($sent as $em): $isSel = $selectedSent && (int) $selectedSent['id'] === (int) $em['id']; ?>
          <a href="/mail?tab=sent&id=<?= (int) $em['id'] ?>" style="display:block; padding:12px 14px; border-radius:12px; border:1px solid <?= $isSel ? '#0d2b4c' : 'var(--border-light)' ?>; background:<?= $isSel ? '#eef4fb' : '#fff' ?>;">
            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-muted); margin-bottom:4px;">
              <span>To: <?= e($em['recipient_email']) ?></span>
              <span><?= e(time_ago($em['created_at'])) ?></span>
            </div>
            <strong style="font-size:13.5px; display:block;"><?= e($em['subject']) ?></strong>
            <span class="badge badge-success" style="font-size:10.5px; margin-top:4px;"><?= e($em['status']) ?></span>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
      <?php if ($selectedSent): ?>
        <div style="padding:14px 18px; border-bottom:1px solid var(--border-light);">
          <strong><?= e($selectedSent['subject']) ?></strong>
          <div class="text-muted" style="font-size:12px;">To: <?= e($selectedSent['recipient_email']) ?> &middot; <?= e($selectedSent['status']) ?></div>
        </div>
        <iframe title="Sent email preview" sandbox="allow-same-origin" style="width:100%; height:560px; border:0; background:#050505;" srcdoc="<?= e($selectedSent['body_html']) ?>"></iframe>
      <?php else: ?>
        <div class="text-muted text-center" style="padding:40px;">Select a sent email to inspect it.</div>
      <?php endif; ?>
    </div>
  </div>

<?php else: ?>
  <div class="grid-2" style="align-items:start;">
    <div class="card" style="padding:14px;">
      <div style="display:grid; gap:8px;">
        <?php if (!$inbox): ?>
          <div class="text-muted text-center" style="padding:28px;">
            <strong>No inbound emails received yet.</strong><br>
            <span style="font-size:13px;">Point your Resend Receiving webhook (<code>email.received</code>) to <code><?= e($webhookUrl) ?></code> or click <strong>Sync Inbound from Resend</strong> after adding your API key.</span>
          </div>
        <?php else: foreach ($inbox as $in): $isSel = $selectedInbox && (int) $selectedInbox['id'] === (int) $in['id']; ?>
          <a href="/mail?tab=inbox&id=<?= (int) $in['id'] ?>" style="display:block; padding:12px 14px; border-radius:12px; border:1px solid <?= $isSel ? '#0d2b4c' : 'var(--border-light)' ?>; background:<?= $isSel ? '#eef4fb' : '#fff' ?>;">
            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-muted); margin-bottom:4px;">
              <span><?= e($in['from_email']) ?></span>
              <span><?= e(time_ago($in['received_at'])) ?></span>
            </div>
            <strong style="font-size:13.5px; display:block;"><?= e($in['subject']) ?></strong>
            <span class="text-muted" style="font-size:12px;">To: <?= e($in['to_email']) ?></span>
          </a>
        <?php endforeach; endif; ?>
      </div>
    </div>

    <div class="card">
      <?php if ($selectedInbox): ?>
        <div class="panel-header">
          <div>
            <h3 style="margin-bottom:4px;"><?= e($selectedInbox['subject']) ?></h3>
            <span class="text-muted" style="font-size:12.5px;">From: <strong><?= e($selectedInbox['from_name'] ? $selectedInbox['from_name'] . ' <' . $selectedInbox['from_email'] . '>' : $selectedInbox['from_email']) ?></strong> &rarr; <?= e($selectedInbox['to_email']) ?></span>
          </div>
          <a href="/mail?tab=compose&to=<?= urlencode($selectedInbox['from_email']) ?>&name=<?= urlencode($selectedInbox['from_name']) ?>&subject=<?= urlencode('Re: ' . $selectedInbox['subject']) ?>" class="btn btn-primary btn-sm">Reply &rarr;</a>
        </div>
        <div style="padding:16px; border-radius:12px; background:#f8fafc; border:1px solid var(--border-light); white-space:pre-line; font-size:14px;">
          <?= e($selectedInbox['body_text'] ?: strip_tags((string) $selectedInbox['body_html']) ?: '(No text body)') ?>
        </div>
      <?php else: ?>
        <div class="text-muted text-center" style="padding:40px;">Select a received email to read and reply.</div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
