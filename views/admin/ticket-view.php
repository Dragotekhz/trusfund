<div class="card" style="max-width:860px;">
  <div class="panel-header">
    <div>
      <span class="mono text-muted" style="font-size:12px;"><?= e($ticket['ticket_code']) ?> &middot; @<?= e($ticket['username']) ?></span>
      <h3 style="margin-top:4px;"><?= e($ticket['subject']) ?></h3>
    </div>
    <div style="display:flex; gap:8px; align-items:center;">
      <?= status_badge($ticket['status'], 'ticket') ?>
      <a href="/admin/tickets" class="btn btn-outline btn-sm">&larr; Back</a>
    </div>
  </div>

  <div style="display:grid; gap:14px; margin-bottom:22px;">
    <?php foreach ($messages as $m): $isAdmin = $m['sender_type'] === 'admin'; ?>
      <div style="padding:15px; border-radius:14px; background:<?= $isAdmin ? '#ecfdf5' : '#f8fafc' ?>; border:1px solid <?= $isAdmin ? '#a7f3d0' : 'var(--border-light)' ?>;">
        <div style="display:flex; justify-content:space-between; font-size:12.5px; margin-bottom:6px;">
          <strong><?= e($m['sender_name']) ?></strong>
          <span class="text-muted"><?= e(time_ago($m['created_at'])) ?></span>
        </div>
        <p style="margin:0; white-space:pre-line;"><?= e($m['message']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>

  <form action="/admin/tickets/<?= (int) $ticket['id'] ?>/reply" method="post">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label">Admin Response</label>
      <textarea name="message" required class="form-control" placeholder="Write your response to the client..."></textarea>
    </div>
    <div style="display:flex; gap:10px;">
      <button type="submit" name="close" value="0" class="btn btn-primary">Send Reply</button>
      <button type="submit" name="close" value="1" class="btn btn-outline">Reply &amp; Close Ticket</button>
    </div>
  </form>
</div>
