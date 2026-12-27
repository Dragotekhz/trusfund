<div class="card">
  <div class="panel-header"><h3>Support Tickets</h3></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>Code</th><th>Client</th><th>Subject</th><th>Priority</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (!$tickets): ?>
          <tr><td colspan="6" class="text-center text-muted">No support tickets.</td></tr>
        <?php else: foreach ($tickets as $t): ?>
          <tr>
            <td class="mono" style="font-size:12px;"><?= e($t['ticket_code']) ?></td>
            <td>@<?= e($t['username']) ?></td>
            <td><strong><?= e($t['subject']) ?></strong></td>
            <td><?= e($t['priority']) ?></td>
            <td><?= status_badge($t['status'], 'ticket') ?></td>
            <td><a href="/admin/tickets/<?= (int) $t['id'] ?>" class="btn btn-outline btn-sm">Reply</a></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>
