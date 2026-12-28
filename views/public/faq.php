<section class="page-banner">
  <div class="container">
    <span class="eyebrow eyebrow-dark"><?= e(__('Knowledge Base')) ?></span>
    <h1><?= e(__('Frequently Asked Questions')) ?></h1>
    <p><?= e(__('Everything you need to know about funding, strategies, withdrawals, referrals, and security.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="faq-item <?= $idx === 0 ? 'open' : '' ?>">
          <button type="button" class="faq-q">
            <span><span class="badge badge-info" style="margin-right:8px;"><?= e(__($faq['category'])) ?></span><?= e(__($faq['question'])) ?></span>
            <span class="faq-icon">+</span>
          </button>
          <div class="faq-a"><p style="margin:0;"><?= e(__($faq['answer'])) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
