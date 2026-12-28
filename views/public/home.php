<?php
$levelHints = [
    1 => 'Direct invites (people you refer)',
    2 => 'Invited by your Level 1 referrals',
    3 => '3rd-generation network invites',
    4 => '4th-generation network invites',
    5 => '5th-generation network invites',
];
?>
<section class="hero hero-with-bg" data-hero-slider>
  <div class="hero-bg-slides" aria-hidden="true">
    <div class="hero-bg-layer active" style="background-image:url('/assets/img/earth-bg.jpg');"></div>
    <div class="hero-bg-layer" style="background-image:url('/assets/img/hero-bg.jpg');"></div>
    <div class="hero-bg-layer" style="background-image:url('/assets/img/how-it-works.jpg');"></div>
    <div class="hero-bg-scrim"></div>
  </div>
  <div class="container hero-slider-shell">
    <!-- Slide 1: Multi-Asset Trading Desk -->
    <div class="hero-grid hero-slide active">
      <div>
        <span class="eyebrow eyebrow-dark"><span class="pulse-dot"></span> TrustedFundsLtd &middot; <?= e(__('Global Multi-Asset Desk')) ?></span>
        <h1><?= e(__('Trade Smarter Across')) ?> <span><?= e(__('Crypto & Global Markets')) ?></span></h1>
        <p class="lead">
          <?= e(__('Deploy capital into structured digital asset, perpetual futures, FX, and commodity mandates backed by real-time portfolio telemetry, automated cycle settlements, and strict risk governance.')) ?>
        </p>
        <div class="hero-cta">
          <a href="/register" class="btn btn-primary btn-lg"><?= e(__('Open Free Account')) ?> &rarr;</a>
          <a href="/plans" class="btn btn-outline-light btn-lg"><?= e(__('Explore Plans')) ?></a>
        </div>
        <div class="hero-trust">
          <div><strong>$48.6M+</strong><?= e(__('Active & settled volume')) ?></div>
          <div><strong>14,200+</strong><?= e(__('Registered global accounts')) ?></div>
          <div><strong>99.95%</strong><?= e(__('Platform execution uptime')) ?></div>
        </div>
      </div>

      <div class="hero-layered-stage">
        <div class="hero-layer-back" aria-hidden="true"></div>
        <div class="hero-visual-stack" style="position:relative; z-index:2;">
          <img src="/assets/img/hero-crypto.png" alt="TrustedFundsLtd multi-asset trading platform" class="hero-showcase-img hero-side-muted">
          <div class="terminal-card">
            <div class="terminal-top">
              <div>
                <div class="terminal-label"><?= e(__('Illustrative Multi-Asset Index')) ?></div>
                <div class="terminal-value mono">$128,450.00</div>
              </div>
              <span class="badge badge-success">+18.4% 90D</span>
            </div>
            <svg class="terminal-chart" viewBox="0 0 420 150" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="<?= e(__('Performance curve')) ?>">
              <defs>
                <linearGradient id="tflArea" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#00c087" stop-opacity="0.38"/>
                  <stop offset="100%" stop-color="#00c087" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="M0 124 L42 116 L84 120 L126 96 L168 102 L210 78 L252 84 L294 52 L336 60 L378 30 L420 18 L420 150 L0 150 Z" fill="url(#tflArea)"/>
              <path d="M0 124 L42 116 L84 120 L126 96 L168 102 L210 78 L252 84 L294 52 L336 60 L378 30 L420 18" stroke="#34d399" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
              <circle cx="420" cy="18" r="5" fill="#22d3ee"/>
            </svg>
            <div class="terminal-assets">
              <div class="asset-row">
                <div class="asset-meta">
                  <span class="asset-icon" style="background:#f59e0b;">BTC</span>
                  <div><div class="asset-name"><?= e(__('Bitcoin Spot & Basis')) ?></div><div class="asset-sub"><?= e(__('Core Liquidity Sleeve')) ?></div></div>
                </div>
                <div class="asset-price"><strong>$96,420.50</strong><span class="text-accent">+2.84%</span></div>
              </div>
              <div class="asset-row">
                <div class="asset-meta">
                  <span class="asset-icon" style="background:#38bdf8;">ETH</span>
                  <div><div class="asset-name"><?= e(__('Ethereum Yield & Perps')) ?></div><div class="asset-sub"><?= e(__('Market-Neutral Hedging')) ?></div></div>
                </div>
                <div class="asset-price"><strong>$3,418.20</strong><span class="text-accent">+3.12%</span></div>
              </div>
              <div class="asset-row">
                <div class="asset-meta">
                  <span class="asset-icon" style="background:#34d399;">FX</span>
                  <div><div class="asset-name"><?= e(__('FX & Gold Macro')) ?></div><div class="asset-sub"><?= e(__('Volatility Buffer')) ?></div></div>
                </div>
                <div class="asset-price"><strong>$2,684.10</strong><span class="text-accent">+0.74%</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Slide 2: Command Center & Printable Receipts -->
    <div class="hero-grid hero-slide">
      <div>
        <span class="eyebrow eyebrow-dark"><span class="pulse-dot"></span> <?= e(__('Command Center & Audit Receipts')) ?></span>
        <h1><?= e(__('Real-Time Portfolio')) ?> <span><?= e(__('Telemetry & Custody')) ?></span></h1>
        <p class="lead">
          <?= e(__('Track Net Worth across Deposit, Yield, and Active Capital wallets in one dark Command Center—complete with instant email alerts and printable PDF transaction receipts.')) ?>
        </p>
        <div class="hero-cta">
          <a href="/login" class="btn btn-primary btn-lg"><?= e(__('Launch Command Center')) ?> &rarr;</a>
          <a href="/markets" class="btn btn-outline-light btn-lg"><?= e(__('View Live Markets')) ?></a>
        </div>
        <div class="hero-trust">
          <div><strong>TOTP 2FA</strong><?= e(__('Authenticator protection')) ?></div>
          <div><strong>RCT-ID</strong><?= e(__('Instant audit receipts')) ?></div>
          <div><strong><?= e(__('5-Tier')) ?></strong><?= e(__('Partner commission tree')) ?></div>
        </div>
      </div>

      <div class="hero-layered-stage">
        <div class="hero-layer-back" aria-hidden="true"></div>
        <div class="terminal-card" style="position:relative; z-index:2; text-align:center;">
          <img src="/assets/img/about-platform.png" alt="Command Center telemetry" class="hero-side-muted" style="max-height:240px; margin:0 auto 18px; object-fit:contain;">
          <div class="terminal-assets" style="text-align:left;">
            <div class="asset-row">
              <div class="asset-meta"><span class="asset-icon" style="background:#a855f7; color:#fff;">2FA</span><div><div class="asset-name"><?= e(__('Hardware & App TOTP')) ?></div><div class="asset-sub"><?= e(__('Session & withdrawal guard')) ?></div></div></div>
              <span class="badge badge-success"><?= e(__('Active')) ?></span>
            </div>
            <div class="asset-row">
              <div class="asset-meta"><span class="asset-icon" style="background:#eab308;">RCT</span><div><div class="asset-name"><?= e(__('Printable Audit Receipts')) ?></div><div class="asset-sub"><?= e(__('Every deposit, yield & payout')) ?></div></div></div>
              <span class="badge badge-info"><?= e(__('PDF Ready')) ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Slide 3: Multi-Network Settlement -->
    <div class="hero-grid hero-slide">
      <div>
        <span class="eyebrow eyebrow-dark"><span class="pulse-dot"></span> <?= e(__('Global Crypto Treasury')) ?></span>
        <h1><?= e(__('Seamless Multi-Network')) ?> <span><?= e(__('Funding & Payouts')) ?></span></h1>
        <p class="lead">
          <?= e(__('Fund and settle via USDT (TRC20), Bitcoin (BTC), and Ethereum (ETH) with transparent fee schedules, payment proof verification, and rapid treasury approval.')) ?>
        </p>
        <div class="hero-cta">
          <a href="/register" class="btn btn-primary btn-lg"><?= e(__('Create Free Account')) ?> &rarr;</a>
          <a href="/contact" class="btn btn-outline-light btn-lg"><?= e(__('Contact Treasury Desk')) ?></a>
        </div>
        <div class="hero-trust">
          <div><strong>USDT (TRC20)</strong><?= e(__('Low-fee stablecoin rail')) ?></div>
          <div><strong>BTC / ETH</strong><?= e(__('Native mainnet rails')) ?></div>
          <div><strong><?= e(__('Proof Audit')) ?></strong><?= e(__('Fast treasury verification')) ?></div>
        </div>
      </div>

      <div class="hero-layered-stage">
        <div class="hero-layer-back" aria-hidden="true"></div>
        <div class="terminal-card" style="position:relative; z-index:2; text-align:center;">
          <img src="/assets/img/crypto-btc.png" alt="Global crypto settlement" class="hero-side-muted" style="max-height:220px; margin:0 auto 18px; object-fit:contain;">
          <div class="gateway-strip" style="justify-content:center;">
            <span class="gateway-pill" style="background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.14); color:#fff;"><img src="/assets/img/gateways/usdt.png" alt="USDT"> USDT</span>
            <span class="gateway-pill" style="background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.14); color:#fff;"><img src="/assets/img/gateways/btc.png" alt="BTC"> BTC</span>
            <span class="gateway-pill" style="background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.14); color:#fff;"><img src="/assets/img/gateways/eth.png" alt="ETH"> ETH</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Hero Carousel Controls -->
    <div class="hero-slider-bar">
      <div class="hero-slide-tabs">
        <button type="button" class="hero-tab-btn active" data-hero-tab>01 &middot; <?= e(__('Multi-Asset Desk')) ?></button>
        <button type="button" class="hero-tab-btn" data-hero-tab>02 &middot; <?= e(__('Command Center')) ?></button>
        <button type="button" class="hero-tab-btn" data-hero-tab>03 &middot; <?= e(__('Crypto Treasury')) ?></button>
      </div>
      <div class="hero-arrows">
        <button type="button" class="hero-arrow-btn" data-hero-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
        <button type="button" class="hero-arrow-btn" data-hero-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
      </div>
    </div>
  </div>
</section>

<div class="stats-strip">
  <div class="container">
    <div class="stats-box">
      <div class="stat-cell"><strong><?= (int) $stats['plans'] ?></strong><span><?= e(__('Active Investment Plans')) ?></span></div>
      <div class="stat-cell"><strong><?= (int) $stats['markets'] ?>+</strong><span><?= e(__('Tradeable Asset Pairs')) ?></span></div>
      <div class="stat-cell"><strong><?= e(__('5 Levels')) ?></strong><span><?= e(__('Affiliate Commission Tree')) ?></span></div>
      <div class="stat-cell"><strong>24/7</strong><span><?= e(__('Dedicated Client Support')) ?></span></div>
    </div>
  </div>
</div>

<!-- Markets / Asset Classes -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(__('Multi-Asset Coverage')) ?></span>
      <h2><?= e(__('One Unified Desk Across Four Core Markets')) ?></h2>
      <p><?= e(__('Capture directional momentum and non-correlated yield without juggling disconnected exchanges and spreadsheets.')) ?></p>
    </div>

    <div class="slider-wrap" data-slider>
      <div class="slider-head">
        <span class="text-muted" style="font-size:13px; font-weight:600;"><?= e(__('Swipe or use arrows to browse markets')) ?></span>
        <div class="slider-controls">
          <button type="button" class="slider-btn" data-slider-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
          <button type="button" class="slider-btn" data-slider-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
        </div>
      </div>
      <div class="slider-track">
        <div class="card slider-slide">
          <div class="icon-img-box"><img src="/assets/img/icons/invest.png" alt="Spot Crypto"></div>
          <h3><?= e(__('Spot Crypto')) ?></h3>
          <p class="text-muted" style="font-size:14px; margin:0;"><?= e(__('Deep liquidity access across Bitcoin, Ethereum, Solana, and institutional stablecoin reserves.')) ?></p>
        </div>
        <div class="card slider-slide">
          <div class="icon-img-box"><img src="/assets/img/icons/growth.png" alt="Futures and Basis"></div>
          <h3><?= e(__('Futures & Basis')) ?></h3>
          <p class="text-muted" style="font-size:14px; margin:0;"><?= e(__('Market-neutral funding-rate harvesting and cross-venue arbitrage designed to temper drawdowns.')) ?></p>
        </div>
        <div class="card slider-slide">
          <div class="icon-img-box"><img src="/assets/img/icons/transfer.png" alt="Forex Majors"></div>
          <h3><?= e(__('Forex Majors')) ?></h3>
          <p class="text-muted" style="font-size:14px; margin:0;"><?= e(__('Systematic exposure to high-volume G10 currency pairs with disciplined intraday risk limits.')) ?></p>
        </div>
        <div class="card slider-slide">
          <div class="icon-img-box"><img src="/assets/img/icons/padlock.png" alt="Commodities"></div>
          <h3><?= e(__('Commodities')) ?></h3>
          <p class="text-muted" style="font-size:14px; margin:0;"><?= e(__('Precious metals and energy futures integrated as macro hedges alongside digital assets.')) ?></p>
        </div>
        <div class="card slider-slide">
          <div class="icon-img-box"><img src="/assets/img/icons/badge.png" alt="Global Indices"></div>
          <h3><?= e(__('Global Indices')) ?></h3>
          <p class="text-muted" style="font-size:14px; margin:0;"><?= e(__('Tactical index futures overlays balancing crypto volatility with broad equity liquidity.')) ?></p>
        </div>
      </div>
      <div class="slider-dots"></div>
    </div>

    <div class="grid-2" style="align-items:center; margin-top:48px;">
      <div class="visual-frame" style="background:linear-gradient(135deg,#071b27,#0d2b3c); padding:24px;">
        <img src="/assets/img/about-platform.png" alt="TrustedFundsLtd portfolio analytics" style="max-height:320px; object-fit:contain; margin:0 auto;">
      </div>
      <div>
        <span class="eyebrow"><?= e(__('Execution & Custody')) ?></span>
        <h2 style="font-size:2rem;"><?= e(__('Built for Clarity Across Every Cycle')) ?></h2>
        <p class="text-muted"><?= e(__('Every deposit, strategy allocation, yield payout, and withdrawal writes an auditable ledger record with printable receipts and branded email confirmations.')) ?></p>
        <div class="gateway-strip" style="justify-content:flex-start; margin-top:20px;">
          <span class="gateway-pill"><img src="/assets/img/gateways/usdt.png" alt="USDT"> USDT (TRC20)</span>
          <span class="gateway-pill"><img src="/assets/img/gateways/btc.png" alt="BTC"> Bitcoin (BTC)</span>
          <span class="gateway-pill"><img src="/assets/img/gateways/eth.png" alt="ETH"> Ethereum (ETH)</span>
          <a href="/company-pdf" target="_blank" class="btn btn-outline btn-sm"><?= e(__('Company PDF')) ?> &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Strategies / Plans -->
<section class="section section-alt" id="strategies">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(__('Investment Plans')) ?></span>
      <h2><?= e(__('Structured Mandates Built for Every Capital Tier')) ?></h2>
      <p><?= e(__('Select your target strategy, track every daily cycle inside your client portal, and withdraw settled balances cleanly.')) ?></p>
    </div>

    <div class="slider-wrap" data-slider>
      <div class="slider-head">
        <span class="text-muted" style="font-size:13px; font-weight:600;"><?= e(__('Slide to compare investment plans')) ?></span>
        <div class="slider-controls">
          <button type="button" class="slider-btn" data-slider-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
          <button type="button" class="slider-btn" data-slider-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
        </div>
      </div>
      <div class="slider-track">
        <?php foreach ($plans as $plan): ?>
          <div class="plan-card slider-slide <?= (int) $plan['featured'] === 1 ? 'featured' : '' ?>">
            <?php if ($plan['badge']): ?>
              <span class="plan-badge"><?= e(__($plan['badge'])) ?></span>
            <?php endif; ?>
            <span class="plan-tag"><?= e(__($plan['strategy_tag'])) ?></span>
            <h3 style="margin-top:6px;"><?= e(__($plan['name'])) ?></h3>
            <div class="plan-rate mono"><?= number_format((float) $plan['profit_rate'], 2) ?>% <span>/ <?= e(__($plan['interval_label'])) ?></span></div>
            <p class="plan-desc"><?= e(__($plan['description'])) ?></p>
            <ul class="plan-list">
              <li><span><?= e(__('Minimum')) ?></span><strong><?= money($plan['minimum_amount']) ?></strong></li>
              <li><span><?= e(__('Maximum')) ?></span><strong><?= money($plan['maximum_amount']) ?></strong></li>
              <li><span><?= e(__('Cycle Length')) ?></span><strong><?= (int) $plan['maturity'] ?> <?= e(__($plan['interval_label'])) ?></strong></li>
              <li><span><?= e(__('Principal Return')) ?></span><strong><?= (int) $plan['is_capital_back'] === 1 ? e(__('Included')) : e(__('No')) ?></strong></li>
              <li><span><?= e(__('Est. Total ROI')) ?></span><strong><?= number_format((float) $plan['profit_rate'] * (int) $plan['maturity'], 1) ?>%</strong></li>
            </ul>
            <a href="/register" class="btn <?= (int) $plan['featured'] === 1 ? 'btn-primary' : 'btn-dark' ?> btn-block"><?= e(__('Select')) ?> <?= e(__($plan['name'])) ?></a>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="slider-dots"></div>
    </div>
  </div>
</section>

<!-- Interactive Yield Calculator -->
<section class="section">
  <div class="container">
    <div class="calc-panel">
      <div>
        <span class="eyebrow eyebrow-dark"><?= e(__('Projection Estimator')) ?></span>
        <h2 style="color:#fff; font-size:2rem; margin-bottom:10px;"><?= e(__('Estimate Your Cycle Payouts')) ?></h2>
        <p style="color:#94a3b8; margin-bottom:24px;"><?= e(__('Preview illustrative daily yield and maturity totals across any active strategy before funding your wallet.')) ?></p>

        <div data-yield-calc>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="calc-plan" style="color:#cbd5e1;"><?= e(__('Investment Plan')) ?></label>
              <select id="calc-plan" class="form-control form-control-dark">
                <?php foreach ($plans as $plan): ?>
                  <option
                    value="<?= (int) $plan['id'] ?>"
                    data-rate="<?= e($plan['profit_rate']) ?>"
                    data-cycles="<?= (int) $plan['maturity'] ?>"
                    data-min="<?= e($plan['minimum_amount']) ?>"
                    data-max="<?= e($plan['maximum_amount']) ?>"
                    data-interval="<?= e(__($plan['interval_label'])) ?>"
                    data-capback="<?= (int) $plan['is_capital_back'] ?>"
                    <?= (int) $plan['featured'] === 1 ? 'selected' : '' ?>>
                    <?= e(__($plan['name'])) ?> — <?= number_format((float) $plan['profit_rate'], 2) ?>% <?= e(__($plan['interval_label'])) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="calc-amount" style="color:#cbd5e1;"><?= e(__('Allocation Amount (USD)')) ?></label>
              <input id="calc-amount" type="number" class="form-control form-control-dark mono" value="5000" min="50" step="50">
              <input id="calc-range-slider" type="range" class="range-slider" min="250" max="50000" step="50" value="5000" aria-label="<?= e(__('Allocation slider')) ?>">
            </div>
          </div>
          <div id="calc-range" style="font-size:12.5px; color:#94a3b8;"></div>
        </div>
      </div>

      <div class="calc-output">
        <div style="font-size:12px; text-transform:uppercase; letter-spacing:0.08em; color:#94a3b8;"><?= e(__('Estimated Total Return')) ?></div>
        <div class="calc-big mono" id="calc-total-return">$0.00</div>
        <div style="margin-top:16px;">
          <div class="calc-row"><span><?= e(__('Yield per Cycle')) ?></span><strong class="mono text-accent" id="calc-daily">$0.00</strong></div>
          <div class="calc-row"><span><?= e(__('Total Accrued Yield')) ?></span><strong class="mono" id="calc-total-yield">$0.00</strong></div>
          <div class="calc-row"><span><?= e(__('Schedule')) ?></span><strong id="calc-duration">—</strong></div>
        </div>
        <a href="/register" class="btn btn-primary btn-block" style="margin-top:20px;"><?= e(__('Start With This Estimate')) ?></a>
      </div>
    </div>
  </div>
</section>

<!-- How It Works -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(__('Onboarding Flow')) ?></span>
      <h2><?= e(__('Live in Three Clear Steps')) ?></h2>
      <p><?= e(__('Streamlined registration, multi-network crypto deposits, and full visibility over every transaction.')) ?></p>
    </div>
    <div class="grid-2" style="align-items:center; margin-bottom:28px;">
      <div class="visual-frame">
        <img src="/assets/img/how-it-works.jpg" alt="TrustedFundsLtd onboarding workflow" style="max-height:280px; object-fit:cover;">
      </div>
      <div style="display:grid; gap:14px;">
        <div class="card" style="padding:18px 20px;">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="/assets/img/icons/users.png" alt="Step 1" style="width:28px; height:28px;">
            <div>
              <h3 style="margin:0 0 2px; font-size:16.5px;"><?= e(__('01. Create & Verify Account')) ?></h3>
              <p class="text-muted" style="margin:0; font-size:13.5px;"><?= e(__('Register in under a minute at trustedfundsltd.com and submit optional KYC verification.')) ?></p>
            </div>
          </div>
        </div>
        <div class="card" style="padding:18px 20px;">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="/assets/img/icons/deposit.png" alt="Step 2" style="width:28px; height:28px;">
            <div>
              <h3 style="margin:0 0 2px; font-size:16.5px;"><?= e(__('02. Fund & Allocate')) ?></h3>
              <p class="text-muted" style="margin:0; font-size:13.5px;"><?= e(__('Deposit via USDT, BTC, or ETH, upload your payment proof screenshot, and deploy capital into your chosen strategy.')) ?></p>
            </div>
          </div>
        </div>
        <div class="card" style="padding:18px 20px;">
          <div style="display:flex; align-items:center; gap:12px;">
            <img src="/assets/img/icons/payout.png" alt="Step 3" style="width:28px; height:28px;">
            <div>
              <h3 style="margin:0 0 2px; font-size:16.5px;"><?= e(__('03. Track & Withdraw')) ?></h3>
              <p class="text-muted" style="margin:0; font-size:13.5px;"><?= e(__('Review daily cycle payouts in your Command Center, print receipts, or withdraw anytime.')) ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Recent Platform Activity & Rankings -->
<section class="section">
  <div class="container">
    <div class="grid-2">
      <div class="card">
        <div class="panel-header">
          <h3><?= e(__('Recent Verified Deposits')) ?></h3>
          <span class="badge badge-success"><?= e(__('Live Ledger')) ?></span>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th><?= e(__('Account')) ?></th><th><?= e(__('Method')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('When')) ?></th></tr></thead>
            <tbody>
              <?php foreach ($recentDeposits as $d): ?>
                <tr>
                  <td><strong><?= e(substr($d['username'], 0, 3) . '***') ?></strong></td>
                  <td><?= e($d['gateway_name']) ?></td>
                  <td class="mono text-accent"><strong><?= money($d['amount']) ?></strong></td>
                  <td class="text-muted"><?= e(time_ago($d['created_at'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="panel-header">
          <h3><?= e(__('Recent Settled Payouts')) ?></h3>
          <span class="badge badge-info"><?= e(__('Settlements')) ?></span>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th><?= e(__('Account')) ?></th><th><?= e(__('Network')) ?></th><th><?= e(__('Amount')) ?></th><th><?= e(__('When')) ?></th></tr></thead>
            <tbody>
              <?php foreach ($recentPayouts as $p): ?>
                <tr>
                  <td><strong><?= e(substr($p['username'], 0, 3) . '***') ?></strong></td>
                  <td><?= e($p['method_name']) ?></td>
                  <td class="mono"><strong><?= money($p['amount']) ?></strong></td>
                  <td class="text-muted"><?= e(time_ago($p['created_at'])) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Partner Referral Section -->
<section class="section section-dark section-map-bg">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow eyebrow-dark"><?= e(__('Affiliate Network')) ?></span>
      <h2 style="color:#fff;"><?= e(__('Earn Across 5 Referral Levels')) ?></h2>
      <p><?= e(__('Invite friends or clients with your partner link. Whenever people in your invite network fund a strategy, you automatically earn tiered commissions from Level 1 (direct invites) down to Level 5:')) ?></p>
    </div>

    <div class="ref-level-grid">
      <?php foreach ($refLevels as $lvl):
        $num = (int) $lvl['level'];
        $hint = $levelHints[$num] ?? 'Network referral tier';
      ?>
        <div class="ref-level-card">
          <div style="font-size:12px; text-transform:uppercase; color:#94a3b8; font-weight:700;"><?= e(__('Level')) ?> <?= $num ?></div>
          <strong class="mono"><?= number_format((float) $lvl['percent'], 1) ?>%</strong>
          <div style="font-size:12.5px; color:#cbd5e1; font-weight:600;"><?= e(__('Strategy Commission')) ?></div>
          <div class="ref-level-sub"><?= e(__($hint)) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center" style="margin-top:30px;">
      <a href="/register" class="btn btn-primary btn-lg"><?= e(__('Get Your Partner Link')) ?></a>
    </div>
  </div>
</section>

<!-- Client Reviews Slider -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow"><?= e(__('Client Desk Reviews')) ?></span>
      <h2><?= e(__('Trusted by Active Multi-Asset Traders')) ?></h2>
      <p><?= e(__('Feedback from portfolio managers and individual traders using trustedfundsltd.com.')) ?></p>
    </div>
    <div class="slider-wrap" data-slider>
      <div class="slider-head">
        <span class="text-muted" style="font-size:13px; font-weight:600;"><?= e(__('Client stories')) ?></span>
        <div class="slider-controls">
          <button type="button" class="slider-btn" data-slider-prev aria-label="<?= e(__('Previous')) ?>">&lsaquo;</button>
          <button type="button" class="slider-btn" data-slider-next aria-label="<?= e(__('Next')) ?>">&rsaquo;</button>
        </div>
      </div>
      <div class="slider-track">
        <div class="card slider-slide-3">
          <div class="badge badge-success" style="margin-bottom:12px;"><?= e(__('Verified Client')) ?></div>
          <p class="text-muted" style="margin:0 0 16px;">"<?= e(__('The Command Center makes tracking daily crypto basis payouts effortless, and printable receipts keep our internal accounting clean.')) ?>"</p>
          <strong>Daniel Vance</strong><br><span class="text-muted" style="font-size:12.5px;">Quantitative Trader &middot; London</span>
        </div>
        <div class="card slider-slide-3">
          <div class="badge badge-info" style="margin-bottom:12px;"><?= e(__('Verified Client')) ?></div>
          <p class="text-muted" style="margin:0 0 16px;">"<?= e(__('USDT TRC20 deposits and payouts settle smoothly, and the instant email confirmations give our finance desk full audit visibility.')) ?>"</p>
          <strong>Sophia Alverez</strong><br><span class="text-muted" style="font-size:12.5px;">Treasury Lead &middot; Madrid</span>
        </div>
        <div class="card slider-slide-3">
          <div class="badge badge-pending" style="margin-bottom:12px;"><?= e(__('Verified Client')) ?></div>
          <p class="text-muted" style="margin:0 0 16px;">"<?= e(__('Moving between spot crypto and FX mandates inside one dashboard saved us from managing four separate exchange logins.')) ?>"</p>
          <strong>Kwame Mensah</strong><br><span class="text-muted" style="font-size:12.5px;">Multi-Asset Investor &middot; Accra</span>
        </div>
        <div class="card slider-slide-3">
          <div class="badge badge-success" style="margin-bottom:12px;"><?= e(__('Verified Client')) ?></div>
          <p class="text-muted" style="margin:0 0 16px;">"<?= e(__('Responsive support desk and clear fee breakdowns before every withdrawal. Feels like a native mobile trading app.')) ?>"</p>
          <strong>Hannah Lindqvist</strong><br><span class="text-muted" style="font-size:12.5px;">Portfolio Advisor &middot; Stockholm</span>
        </div>
      </div>
      <div class="slider-dots"></div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">FAQ</span>
      <h2><?= e(__('Frequently Asked Questions')) ?></h2>
      <p><?= e(__('Clear answers covering funding, strategy settlements, custody safeguards, and partner payouts.')) ?></p>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $idx => $faq): ?>
        <div class="faq-item <?= $idx === 0 ? 'open' : '' ?>">
          <button type="button" class="faq-q">
            <span><?= e(__($faq['question'])) ?></span>
            <span class="faq-icon">+</span>
          </button>
          <div class="faq-a"><p style="margin:0;"><?= e(__($faq['answer'])) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="card" style="background:linear-gradient(135deg,#071b27,#0c2c3d); color:#fff; padding:48px 34px; text-align:center; border-color:rgba(0,192,135,0.28);">
      <h2 style="color:#fff; font-size:clamp(1.7rem,3vw,2.4rem);"><?= e(__('Ready to Explore')) ?> <?= e(setting('site_title', 'TrustedFundsLtd')) ?>?</h2>
      <p style="color:#cbd5e1; max-width:600px; margin:0 auto 26px;">
        <?= e(__('Open an account in under a minute, fund with USDT, Bitcoin, or Ethereum, and monitor your multi-asset strategy from a clean dashboard.')) ?>
      </p>
      <div style="display:flex; justify-content:center; gap:14px; flex-wrap:wrap;">
        <a href="/register" class="btn btn-primary btn-lg"><?= e(__('Create Free Account')) ?></a>
        <a href="/plans" class="btn btn-outline-light btn-lg"><?= e(__('Compare Plans')) ?></a>
      </div>
    </div>
  </div>
</section>
