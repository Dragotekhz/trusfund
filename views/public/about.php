<section class="page-banner">
  <div class="container">
    <span class="eyebrow eyebrow-dark"><?= e(__('About TrustedFundsLtd')) ?></span>
    <h1><?= e(__('Disciplined Infrastructure for Digital & Multi-Asset Trading')) ?></h1>
    <p><?= e(__('Built to deliver clear accounting, transparent ledger history, and modern portfolio tooling at trustedfundsltd.com.')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-2" style="align-items:center; margin-bottom:44px;">
      <div class="card">
        <h2><?= e(__('Our Mission')) ?></h2>
        <p class="text-muted"><?= e(__('TrustedFundsLtd was designed to replace opaque legacy scripts with a clean, verifiable multi-asset portfolio experience. Every deposit, cycle accrual, referral bonus, internal transfer, and payout request writes an immutable entry to the client transaction ledger.')) ?></p>
        <p class="text-muted" style="margin-bottom:0;"><?= e(__('Our strategy framework spans spot crypto liquidity, basis arbitrage, G10 foreign exchange, and macro commodities so allocations stay diversified across market regimes.')) ?></p>
      </div>
      <div class="visual-frame" style="background:linear-gradient(135deg,#071b27,#0d2b3c); padding:24px;">
        <img src="/assets/img/global-earth.png" alt="Global multi-asset reach" style="max-height:290px; object-fit:contain; margin:0 auto;">
      </div>
    </div>

    <div class="grid-2" style="align-items:start; margin-bottom:44px;">
      <div class="visual-frame" style="background:linear-gradient(135deg,#071b27,#0d2b3c); padding:24px;">
        <img src="/assets/img/about-platform.png" alt="TrustedFundsLtd security" style="max-height:280px; object-fit:contain; margin:0 auto;">
      </div>
      <div class="card" style="background:var(--bg-dark); color:#fff; border-color:var(--border-dark);">
        <h2 style="color:#fff;"><?= e(__('Security Architecture')) ?></h2>
        <ul style="padding-left:18px; color:#cbd5e1; display:grid; gap:10px; margin:14px 0 0;">
          <li><?= e(__('Bcrypt password hashing and isolated user/admin sessions')) ?></li>
          <li><?= e(__('CSRF token enforcement across every state-changing endpoint')) ?></li>
          <li><?= e(__('Prepared PDO SQL statements preventing injection vectors')) ?></li>
          <li><?= e(__('Manual treasury approval workflow with auto-refund on rejected payouts')) ?></li>
          <li><?= e(__('Full KYC verification workflow for identity & address documents')) ?></li>
        </ul>
      </div>
    </div>

    <div class="grid-3">
      <div class="card"><h3><?= e(__('Investor Tiers')) ?></h3><p class="text-muted" style="margin:0;"><?= e(__('Five progressive partner ranks — Navigator through Apex Partner — tracking active volume and total earnings.')) ?></p></div>
      <div class="card"><h3><?= e(__('Multi-Network Funding')) ?></h3><p class="text-muted" style="margin:0;"><?= e(__('Supports USDT (TRC20), Bitcoin (BTC), and Ethereum (ETH) crypto settlement rails.')) ?></p></div>
      <div class="card"><h3><?= e(__('24/7 Client Desk')) ?></h3><p class="text-muted" style="margin:0;"><?= e(__('Integrated support ticketing directly inside every client account with full message history.')) ?></p></div>
    </div>
  </div>
</section>
