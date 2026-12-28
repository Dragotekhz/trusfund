<div class="card" style="max-width:860px;">
  <div class="panel-header">
    <div>
      <span class="mono text-muted" style="font-size:12.5px;"><?= e($ticket['ticket_code']) ?> &middot; <?= e(__('Priority')) ?>: <?= e(__($ticket['priority'])) ?></span>
      <h3 style="margin-top:4px;"><?= e($ticket['subject']) ?></h3>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
      <?= status_badge($ticket['status'], 'ticket') ?>
      <a href="/dashboard/support" class="btn btn-outline btn-sm">&larr; <?= e(__('Back')) ?></a>
    </div>
  </div>

  <div style="display:grid; gap:14px; margin-bottom:24px;">
    <?php foreach ($messages as $m): $isAdmin = $m['sender_type'] === 'admin'; ?>
      <div style="padding:16px; border-radius:14px; background:<?= $isAdmin ? '#ecfdf5' : '#f8fafc' ?>; border:1px solid <?= $isAdmin ? '#a7f3d0' : 'var(--border-light)' ?>;">
        <div style="display:flex; justify-content:space-between; font-size:12.5px; margin-bottom:6px;">
          <strong><?= e($m['sender_name']) ?> <?= $isAdmin ? '<span class="badge badge-success">' . e(__('Support Desk')) . '</span>' : '' ?></strong>
          <span class="text-muted"><?= e(time_ago($m['created_at'])) ?></span>
        </div>
        <p style="margin:0; white-space:pre-line;"><?= e($m['message']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if ((int) $ticket['status'] !== 3): ?>
    <form action="/dashboard/support/<?= (int) $ticket['id'] ?>/reply" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label"><?= e(__('Reply Message')) ?></label>
        <textarea name="message" required class="form-control" placeholder="<?= e(__('Write your reply...')) ?>"></textarea>
      </div>
      <button type="submit" class="btn btn-primary"><?= e(__('Send Reply')) ?></button>
    </form>
  <?php else: ?>
    <div class="alert alert-info" style="margin:0;"><?= e(__('This ticket has been closed. Open a new ticket if you need further assistance.')) ?></div>
  <?php endif; ?>
</div>
