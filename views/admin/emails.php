<div class="grid-2" style="align-items:start; margin-bottom:24px;">
  <div class="card">
    <h3 style="margin-bottom:6px;">Command Center Notification Banner</h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 16px;">Controls the live notification card displayed at the top of every client's Command Center dashboard.</p>
    <form action="/admin/banner" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Banner Title</label>
        <input type="text" name="banner_title" required class="form-control" value="<?= e($settings['banner_title'] ?? 'Notification') ?>">
      </div>
      <div class="form-group">
        <label class="form-label">Banner Message</label>
        <textarea name="banner_message" required class="form-control"><?= e($settings['banner_message'] ?? '') ?></textarea>
      </div>
      <div class="form-group">
        <label style="font-size:14px;"><input type="checkbox" name="banner_active" value="1" <?= (int) ($settings['banner_active'] ?? 1) === 1 ? 'checked' : '' ?>> Display banner on client Command Center</label>
      </div>
      <button type="submit" class="btn btn-primary">Save Live Banner</button>
    </form>
  </div>

  <div class="card">
    <h3 style="margin-bottom:6px;">Send Test Email Notification</h3>
    <p class="text-muted" style="font-size:13.5px; margin:0 0 16px;">Generates a live obsidian-and-gold branded email preview logged below and visible in the client's Notifications tab.</p>
    <form action="/admin/emails/test" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Recipient Client</label>
        <select name="user_id" class="form-control" required>
          <?php foreach ($clients as $c): ?>
            <option value="<?= (int) $c['id'] ?>"><?= e($c['firstname'] . ' ' . $c['lastname']) ?> (<?= e($c['email']) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Subject</label>
          <input type="text" name="subject" required class="form-control" value="Withdrawal Application Received">
        </div>
        <div class="form-group">
          <label class="form-label">Amount (Sample)</label>
          <input type="text" name="amount" required class="form-control mono" value="$550.00">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Status Label</label>
        <input type="text" name="status_label" required class="form-control" value="Pending approval">
      </div>
      <button type="submit" class="btn btn-dark">Generate Branded Email</button>
    </form>
  </div>
</div>

<div class="card" style="margin-bottom:24px;">
  <h3 style="margin-bottom:6px;">Broadcast Email to All Active Clients</h3>
  <p class="text-muted" style="font-size:13.5px; margin:0 0 14px;">Sends a branded Resend announcement to every active client account.</p>
  <form action="/admin/emails/broadcast" method="post">
    <?= csrf_field() ?>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Broadcast Subject</label>
        <input type="text" name="subject" required class="form-control" placeholder="Quarterly Portfolio Desk Update">
      </div>
      <div class="form-group">
        <label class="form-label">Intro Line</label>
        <input type="text" name="intro" required class="form-control" value="Important announcement from TrustedFundsLtd.">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Message Body</label>
      <textarea name="body" required class="form-control" style="min-height:80px;" placeholder="Write your announcement..."></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Send Broadcast to All Clients</button>
  </form>
</div>

<div class="grid-2" style="align-items:start;">
  <div class="card" style="padding:16px;">
    <div class="panel-header" style="margin-bottom:10px;">
      <h3>Recent Email Logs (<?= count($emails) ?>)</h3>
    </div>
    <div style="display:grid; gap:8px;">
      <?php if (!$emails): ?>
        <div class="text-muted text-center" style="padding:20px;">No email notifications logged yet.</div>
      <?php else: foreach ($emails as $em): $isActive = $selected && (int) $selected['id'] === (int) $em['id']; ?>
        <a href="/admin/emails?id=<?= (int) $em['id'] ?>" style="display:block; padding:12px 14px; border-radius:12px; border:1px solid <?= $isActive ? '#0d2b4c' : 'var(--border-light)' ?>; background:<?= $isActive ? '#eef4fb' : '#fff' ?>;">
          <div style="display:flex; justify-content:space-between; font-size:11.5px; color:var(--text-muted); margin-bottom:3px;">
            <span><?= e($em['recipient_email']) ?></span>
            <span><?= e(time_ago($em['created_at'])) ?></span>
          </div>
          <strong style="font-size:13.5px;"><?= e($em['subject']) ?></strong>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </div>

  <div class="card" style="padding:0; overflow:hidden;">
    <?php if ($selected): ?>
      <div style="padding:14px 18px; border-bottom:1px solid var(--border-light);">
        <strong><?= e($selected['subject']) ?></strong>
        <div class="text-muted" style="font-size:12px;">To: <?= e($selected['recipient_name']) ?> &lt;<?= e($selected['recipient_email']) ?>&gt; &middot; <?= e($selected['status']) ?></div>
      </div>
      <iframe title="Admin email preview" sandbox="allow-same-origin" style="width:100%; height:620px; border:0; background:#050505;" srcdoc="<?= e($selected['body_html']) ?>"></iframe>
    <?php else: ?>
      <div class="text-muted text-center" style="padding:40px;">Select an email from the left to preview the obsidian-and-gold HTML template.</div>
    <?php endif; ?>
  </div>
</div>
