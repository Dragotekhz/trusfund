<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-bottom:14px;">Publish Market Insight / Blog Post</h3>
    <form action="/admin/blog" method="post">
      <?= csrf_field() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Title</label>
          <input type="text" name="title" required class="form-control" placeholder="Q1 Multi-Asset Outlook">
        </div>
        <div class="form-group">
          <label class="form-label">Category</label>
          <input type="text" name="category" required class="form-control" value="Digital Assets">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Summary / Excerpt</label>
        <input type="text" name="excerpt" required class="form-control" placeholder="Short summary shown on Insights grid">
      </div>
      <div class="form-group">
        <label class="form-label">Article Body</label>
        <textarea name="body" required class="form-control" style="min-height:130px;"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Publish Article</button>
    </form>
  </div>

  <div class="card">
    <div class="panel-header"><h3>Published Articles (<?= count($posts) ?>)</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($posts as $p): ?>
            <tr>
              <td><strong><?= e($p['title']) ?></strong><br><a href="/blog/<?= (int) $p['id'] ?>" target="_blank" class="text-accent" style="font-size:12px;">View live &rarr;</a></td>
              <td><?= e($p['category']) ?></td>
              <td><?= status_badge($p['status']) ?></td>
              <td>
                <form action="/admin/blog/<?= (int) $p['id'] ?>/toggle" method="post">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-outline btn-sm"><?= (int) $p['status'] === 1 ? 'Hide' : 'Publish' ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
