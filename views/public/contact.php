<section class="page-banner">
  <div class="container">
    <span class="eyebrow eyebrow-dark"><?= e(__('Client Desk')) ?></span>
    <h1><?= e(__('Contact')) ?> <?= e(setting('site_title', 'TrustedFundsLtd')) ?></h1>
    <p><?= e(__('Reach our operations and support team for account, funding, or institutional desk inquiries.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:start;">
      <div class="card">
        <h3 style="margin-bottom:18px;"><?= e(__('Send a Message')) ?></h3>
        <form action="/contact" method="post">
          <?= csrf_field() ?>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label"><?= e(__('Full Name')) ?></label>
              <input type="text" name="name" required class="form-control" value="<?= e(old('name')) ?>" placeholder="Alex Morgan">
            </div>
            <div class="form-group">
              <label class="form-label"><?= e(__('Email Address')) ?></label>
              <input type="email" name="email" required class="form-control" value="<?= e(old('email')) ?>" placeholder="alex@domain.com">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('Subject')) ?></label>
            <input type="text" name="subject" required class="form-control" value="<?= e(old('subject')) ?>" placeholder="<?= e(__('How can our team help?')) ?>">
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(__('Message')) ?></label>
            <textarea name="message" required class="form-control" placeholder="<?= e(__('How can our team help?')) ?>"><?= e(old('message')) ?></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg"><?= e(__('Submit Inquiry')) ?></button>
        </form>
      </div>

      <div style="display:grid; gap:18px;">
        <div class="visual-frame" style="background:linear-gradient(135deg,#071b27,#0d2b3c); padding:18px;">
          <img src="/assets/img/contact-desk.png" alt="TrustedFundsLtd Support Desk" style="max-height:210px; object-fit:contain; margin:0 auto;">
        </div>
        <div class="card">
          <div class="icon-box">@</div>
          <h3><?= e(__('Support Email')) ?></h3>
          <p class="text-muted" style="margin:0;"><a href="mailto:<?= e(setting('support_email')) ?>" class="text-accent"><strong><?= e(setting('support_email')) ?></strong></a></p>
        </div>
        <div class="card">
          <div class="icon-box">&#9742;</div>
          <h3><?= e(__('Client Desk Phone')) ?></h3>
          <p class="text-muted" style="margin:0;"><?= e(setting('support_phone')) ?></p>
        </div>
        <div class="card">
          <div class="icon-box">&#9906;</div>
          <h3><?= e(__('Registered Office')) ?></h3>
          <p class="text-muted" style="margin:0;"><?= e(setting('office_address')) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
