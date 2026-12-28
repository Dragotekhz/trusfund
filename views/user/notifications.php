<div class="card" style="margin-bottom:22px;">
  <div class="panel-header" style="margin-bottom:4px;">
    <h3 style="color:#fff;"><?= e(__('Email & Account Notifications')) ?></h3>
    <span class="badge badge-info"><?= count($emails) ?> <?= e(__('message(s)')) ?></span>
  </div>
  <p class="text-muted" style="font-size:13.5px; margin:0;"><?= e(__('View every branded email notification generated for your')) ?> <?= e(setting('site_domain', 'trustedfundsltd.com')) ?> <?= e(__('account.')) ?></p>
</div>

<?php if (!$emails): ?>
  <div class="card text-center text-muted"><?= e(__('No notifications have been sent yet.')) ?></div>
<?php else: ?>
  <div class="grid-2" style="align-items:start;">
    <div class="card" style="padding:14px;">
      <div style="display:grid; gap:8px;">
        <?php foreach ($emails as $em): $isActive = $selected && (int) $selected['id'] === (int) $em['id']; ?>
          <a href="/dashboard/notifications?id=<?= (int) $em['id'] ?>"
             style="display:block; padding:14px; border-radius:14px; border:1px solid <?= $isActive ? '#818cf8' : 'rgba(148,163,184,0.14)' ?>; background:<?= $isActive ? 'rgba(129,140,248,0.14)' : 'rgba(255,255,255,0.02)' ?>;">
            <div style="display:flex; justify-content:space-between; gap:10px; font-size:12px; color:#94a3b8; margin-bottom:4px;">
              <span><?= e(time_ago($em['created_at'])) ?></span>
              <span class="badge badge-success" style="font-size:10.5px;"><?= e($em['status']) ?></span>
            </div>
            <strong style="color:#fff; font-size:14px; display:block;"><?= e($em['subject']) ?></strong>
            <span style="font-size:12px; color:#94a3b8;"><?= e($em['recipient_email']) ?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
      <?php if ($selected): ?>
        <div style="padding:14px 18px; border-bottom:1px solid rgba(148,163,184,0.14); display:flex; justify-content:space-between; align-items:center;">
          <div>
            <strong style="color:#fff; font-size:14.5px; display:block;"><?= e($selected['subject']) ?></strong>
            <span class="text-muted" style="font-size:12px;"><?= e(__('To')) ?>: <?= e($selected['recipient_email']) ?> &middot; <?= e($selected['created_at']) ?></span>
          </div>
        </div>
        <iframe title="Email preview" sandbox="allow-same-origin" style="width:100%; height:560px; border:0; background:#050505;" srcdoc="<?= e($selected['body_html']) ?>"></iframe>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
