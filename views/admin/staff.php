<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3 style="margin-bottom:14px;">Add Admin / Staff Member</h3>
    <form action="/admin/staff" method="post">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" required class="form-control" placeholder="Operations Officer">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Username</label>
          <input type="text" name="username" required class="form-control" placeholder="ops_lead">
        </div>
        <div class="form-group">
          <label class="form-label">Role</label>
          <select name="role" class="form-control">
            <option value="manager">Manager</option>
            <option value="support">Support Desk</option>
            <option value="superadmin">Super Admin</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email</label>
        <input type="email" name="email" required class="form-control" placeholder="ops@trustedfundsltd.com">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" required minlength="8" class="form-control" placeholder="Min. 8 characters">
      </div>
      <button type="submit" class="btn btn-primary">Create Staff Account</button>
    </form>
  </div>

  <div class="card">
    <div class="panel-header"><h3>Administrator Accounts</h3></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last Login</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($staff as $st): ?>
            <tr>
              <td><strong><?= e($st['name']) ?></strong><br><span class="text-muted" style="font-size:12px;">@<?= e($st['username']) ?> &middot; <?= e($st['email']) ?></span></td>
              <td><span class="badge badge-info"><?= e(ucfirst($st['role'])) ?></span></td>
              <td><?= status_badge($st['status'], 'user') ?></td>
              <td class="text-muted" style="font-size:12px;"><?= e(time_ago($st['last_login'])) ?></td>
              <td>
                <?php if ((int) $st['id'] !== (int) $currentAdmin['id']): ?>
                  <form action="/admin/staff/<?= (int) $st['id'] ?>/toggle" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm"><?= (int) $st['status'] === 1 ? 'Disable' : 'Enable' ?></button>
                  </form>
                <?php else: ?>
                  <span class="text-muted" style="font-size:12px;">Current</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
