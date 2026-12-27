<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-bottom:14px;">Contact Form Messages</h3>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>From</th><th>Message</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (!$messages): ?>
            <tr><td colspan="3" class="text-center text-muted">No contact inquiries yet.</td></tr>
          <?php else: foreach ($messages as $m): ?>
            <tr>
              <td><strong><?= e($m['name']) ?></strong><br><span class="text-muted" style="font-size:12px;"><?= e($m['email']) ?></span></td>
              <td><strong><?= e($m['subject']) ?></strong><br><span class="text-muted" style="font-size:12.5px;"><?= e($m['message']) ?></span></td>
              <td class="text-muted" style="font-size:12px;"><?= e(time_ago($m['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <h3 style="margin-bottom:14px;">Newsletter Subscribers (<?= count($subscribers) ?>)</h3>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Email</th><th>Subscribed</th></tr></thead>
        <tbody>
          <?php if (!$subscribers): ?>
            <tr><td colspan="2" class="text-center text-muted">No subscribers yet.</td></tr>
          <?php else: foreach ($subscribers as $s): ?>
            <tr>
              <td><?= e($s['email']) ?></td>
              <td class="text-muted" style="font-size:12px;"><?= e(time_ago($s['created_at'])) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
