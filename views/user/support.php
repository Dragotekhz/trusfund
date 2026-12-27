<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-bottom:16px;">Open a Support Ticket</h3>
    <form action="/dashboard/support" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Subject</label>
        <input type="text" name="subject" required class="form-control" placeholder="Deposit confirmation, strategy question, etc.">
      </div>
      <div class="form-group">
        <label class="form-label">Priority</label>
        <select name="priority" class="form-control">
          <option value="Normal">Normal</option>
          <option value="High">High</option>
          <option value="Urgent">Urgent</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Message</label>
        <textarea name="message" required class="form-control" placeholder="Describe your request clearly..."></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Create Ticket</button>
    </form>
  </div>

  <div class="card">
    <div class="panel-header"><h3>Your Tickets</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Ticket</th><th>Subject</th><th>Priority</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php if (!$tickets): ?>
            <tr><td colspan="5" class="text-center text-muted">No tickets opened yet.</td></tr>
          <?php else: foreach ($tickets as $t): ?>
            <tr>
              <td class="mono" style="font-size:12.5px;"><?= e($t['ticket_code']) ?></td>
              <td><strong><?= e($t['subject']) ?></strong><br><span class="text-muted" style="font-size:12px;">Updated <?= e(time_ago($t['last_reply'])) ?></span></td>
              <td><?= e($t['priority']) ?></td>
              <td><?= status_badge($t['status'], 'ticket') ?></td>
              <td><a href="/dashboard/support/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
