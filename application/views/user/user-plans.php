<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Plans</title>
    <style>
        :root {
            --bg-1: #fffaf5;
            --bg-2: #fff8ee;
            --card: #ffffff;
            --text: #0b1420;
            --muted: #6b7280;
            --accent-gold: #ffbf3b;
            --accent-orange: #ff8a00;
            --accent-deep: #ff6a00;
            --radius: 12px;
            --shadow: 0 12px 30px rgba(14, 18, 26, 0.08);
        }

        html,
        body {
            height: 100%;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('<?php echo base_url("assets/images/bg-image.png"); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.5;
            z-index: -1;
            pointer-events: none;
        }

        body {
            font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
            margin: 0;
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background: linear-gradient(180deg, var(--bg-1) 0%, var(--bg-2) 100%);
        }

        .wrap {
            max-width: 1100px;
            margin: 48px auto;
            padding: 28px
        }

        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px
        }

        .hero .left h1 {
            margin: 0;
            font-size: 30px;
            color: var(--text)
        }

        .hero .left p {
            margin: 6px 0 0;
            color: var(--muted)
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px
        }

        /* Header */
        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 20px;
            margin: 18px auto 28px;
            border-radius: 12px;
            max-width: 1100px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(18, 24, 32, 0.06);
            border: 1px solid rgba(18, 24, 32, 0.04)
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px
        }

        .brand-accent {
            width: 72px;
            height: 72px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 72px;
            box-shadow: 0 8px 20px rgba(255, 160, 50, 0.06);
            background: linear-gradient(180deg, var(--accent-gold), var(--accent-orange))
        }

        .logo-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: contain
        }

        .brand-text {
            line-height: 1
        }

        .brand-name {
            font-weight: 800;
            color: var(--text);
            font-size: 18px
        }

        .brand-sub {
            font-size: 12px;
            color: var(--muted)
        }

        .site-nav {
            display: flex;
            gap: 12px
        }

        .nav-link {
            color: var(--muted);
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: color .18s ease;
            position: relative;
            overflow: visible;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 12px;
            right: 12px;
            bottom: 6px;
            height: 3px;
            background: transparent;
            border-radius: 999px;
            transform: scaleX(0);
            transform-origin: left center;
            transition: transform .18s ease, background .18s ease, opacity .18s;
            opacity: 0;
        }

        .nav-active:hover {
            color: #ffffff;
            transform: none;
        }

        .nav-link:hover::after {
            transform: scaleX(1);
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
            opacity: 1;
        }

        .nav-active {
            background: linear-gradient(90deg, rgba(255, 203, 80, 1), rgba(255, 138, 0, 0.95));
            color: #2b1b00;
            box-shadow: 0 6px 18px rgba(255, 160, 50, 0.08)
        }

        .card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 20px;
            border: 1px solid rgba(18, 24, 32, 0.04);
            box-shadow: var(--shadow);
            transition: transform .18s ease, box-shadow .18s ease
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(18, 24, 32, 0.08)
        }

        .card .title {
            display: flex;
            align-items: center;
            justify-content: space-between
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
            color: var(--text)
        }

        .badge {
            font-size: 13px;
            padding: 6px 10px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
            color: #2b1b00;
            font-weight: 700
        }

        .price {
            font-weight: 800;
            font-size: 22px;
            margin-top: 12px;
            color: var(--text)
        }

        .per {
            color: var(--muted);
            font-size: 13px;
            margin-left: 8px;
            font-weight: 600
        }

        .features {
            margin-top: 14px;
            margin-bottom: 16px
        }

        .features li {
            margin: 8px 0;
            color: var(--text);
            display: flex;
            gap: 10px;
            align-items: flex-start
        }

        .features svg {
            flex: 0 0 18px;
            margin-top: 3px;
            fill: var(--accent-gold)
        }

        .actions {
            display: flex;
            gap: 12px;
            align-items: center
        }

        .btn {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
            color: #291900;
            padding: 10px 14px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(255, 150, 50, 0.08)
        }

        .btn.secondary {
            background: transparent;
            color: var(--accent-orange);
            border: 1px solid rgba(255, 170, 80, 0.08)
        }

        /* Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(14, 18, 26, 0.35);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px
        }

        .modal {
            background: var(--card);
            border-radius: 12px;
            max-width: 520px;
            width: 100%;
            padding: 20px;
            box-shadow: 0 30px 80px rgba(14, 18, 26, 0.12);
            border: 1px solid rgba(18, 24, 32, 0.04)
        }

        .modal h4 {
            margin: 0 0 8px;
            color: var(--text)
        }

        .modal .row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0
        }

        .mono {
            font-family: Menlo, monospace;
            background: #fbfaf7;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid rgba(18, 24, 32, 0.04);
            color: var(--text)
        }

        .toast {
            position: fixed;
            right: 20px;
            bottom: 20px;
            background: linear-gradient(90deg, var(--accent-deep), var(--accent-gold));
            color: #2b1b00;
            padding: 12px 16px;
            border-radius: 12px;
            display: none;
            font-weight: 700
        }

        @media (max-width:480px) {
            .hero {
                flex-direction: column;
                align-items: flex-start
            }

            .hero .left h1 {
                font-size: 22px
            }
        }
    </style>

    <!-- Site header / branding -->
    <header class="site-header">
        <div class="brand">
            <div class="brand-accent">
                <img src="<?php echo base_url('assets/images/jkj-logo.png'); ?>" alt="Jeevan Ka Jal" class="logo-img" />
            </div>
            <div class="brand-text">
                <div class="brand-name">Jeevan Ka Jal</div>
                <div class="brand-sub">Water for life — donations &amp; plans</div>
            </div>
        </div>
        <nav class="site-nav">
            <a href="<?php echo site_url(); ?>" class="nav-link">Home</a>
            <a href="<?php echo site_url('plans'); ?>" class="nav-link nav-active">Plans</a>
            <!-- <a href="#" class="nav-link">About</a> -->
        </nav>
    </header>

    <div class="wrap">
        <div class="hero">
            <div class="left">
                <h1>Choose a plan</h1>
                <p>Simple, transparent pricing. Upgrade anytime. Secure payments via PhonePe.</p>
            </div>
            <div class="right">
                <span style="color:var(--muted)">Need help?</span>
                <a href="#" class="btn secondary" style="margin-left:10px">Contact Sales</a>
            </div>
        </div>

        <div class="grid">
            <?php foreach ($plans as $plan): ?>
                <div class="card" data-planid="<?php echo htmlspecialchars($plan['id']); ?>">
                    <div class="title">
                        <h3><?php echo htmlspecialchars($plan['name']); ?></h3>
                        <div class="badge">Best value</div>
                    </div>

                    <div class="price">₹<?php echo number_format($plan['price'], 0); ?><span class="per">/ one-year</span></div>

                    <ul class="features">
                        <?php foreach ($plan['features'] as $f): ?>
                            <li>
                                <svg width="16" height="16" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M9 16.2l-3.5-3.5L4 14.2 9 19.2 20 8.2 18.6 6.8z" />
                                </svg>
                                <span><?php echo htmlspecialchars($f); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="actions">
                        <button class="btn purchase" data-amount="<?php echo intval($plan['price']); ?>" data-planid="<?php echo htmlspecialchars($plan['id']); ?>">Purchase</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal-backdrop" id="modalBackdrop">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button id="modalClose" style="float:right;border:0;background:transparent;font-size:18px;cursor:pointer">&times;</button>
            <h4 id="modalTitle">Confirm purchase</h4>
            <div id="modalBody">
                <div class="row"><strong>Plan</strong><span id="m_plan"></span></div>
                <div class="row"><strong>Amount</strong><span id="m_amount" class="mono"></span></div>
                <div class="row"><strong>Order ID</strong><span id="m_order" class="mono"></span></div>
                <div style="margin-top:16px">
                    <label for="mobileNumber" style="display:block;margin-bottom:6px;font-weight:600;color:var(--text)">Mobile Number <span style="color:#c53030">*</span></label>
                    <input type="tel" id="mobileNumber" placeholder="Enter 10-digit mobile number" maxlength="10" style="width:100%;padding:10px 12px;border:1px solid rgba(18,24,32,0.08);border-radius:8px;font-size:14px;font-family:inherit;box-sizing:border-box" />
                    <div id="mobileError" style="color:#c53030;font-size:12px;margin-top:4px;display:none"></div>
                </div>
            </div>
            <div style="margin-top:12px;display:flex;gap:12px;justify-content:flex-end">
                <button id="btnCancel" class="btn secondary">Cancel</button>
                <button id="btnConfirm" class="btn" disabled style="opacity:0.5;cursor:not-allowed">Pay now</button>
            </div>
            <div id="modalResult" style="margin-top:12px;display:none"></div>
        </div>
    </div>

    <div class="toast" id="toast"></div>

    <script>
        (function() {
            const modal = document.getElementById('modalBackdrop');
            const mPlan = document.getElementById('m_plan');
            const mAmount = document.getElementById('m_amount');
            const mOrder = document.getElementById('m_order');
            const mobileNumber = document.getElementById('mobileNumber');
            const mobileError = document.getElementById('mobileError');
            const btnConfirm = document.getElementById('btnConfirm');
            const btnCancel = document.getElementById('btnCancel');
            const modalClose = document.getElementById('modalClose');
            const modalResult = document.getElementById('modalResult');
            const toast = document.getElementById('toast');

            let current = {};

            function showToast(msg, timeout = 3000) {
                toast.textContent = msg;
                toast.style.display = 'block';
                setTimeout(() => toast.style.display = 'none', timeout);
            }

            function validateMobile(mobile) {
                const regex = /^[6-9]\d{9}$/;
                return regex.test(mobile);
            }

            function updatePayButton() {
                const mobile = mobileNumber.value.trim();
                if (validateMobile(mobile)) {
                    btnConfirm.disabled = false;
                    btnConfirm.style.opacity = '1';
                    btnConfirm.style.cursor = 'pointer';
                    mobileError.style.display = 'none';
                } else {
                    btnConfirm.disabled = true;
                    btnConfirm.style.opacity = '0.5';
                    btnConfirm.style.cursor = 'not-allowed';
                    if (mobile.length > 0) {
                        mobileError.textContent = 'Please enter a valid 10-digit mobile number';
                        mobileError.style.display = 'block';
                    } else {
                        mobileError.style.display = 'none';
                    }
                }
            }

            function openModal(planId, planName, amount) {
                current = {
                    planId,
                    planName,
                    amount
                };
                mPlan.textContent = planName;
                mAmount.textContent = '₹' + (amount / 100).toFixed(2);
                mOrder.textContent = planId + '_' + Date.now();
                mobileNumber.value = '';
                mobileError.style.display = 'none';
                btnConfirm.disabled = true;
                btnConfirm.style.opacity = '0.5';
                btnConfirm.style.cursor = 'not-allowed';
                modal.style.display = 'flex';
                modalResult.style.display = 'none';
            }

            function closeModal() {
                modal.style.display = 'none';
                mobileNumber.value = '';
                mobileError.style.display = 'none';
            }

            mobileNumber.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/[^\d]/g, '');
                updatePayButton();
            });

            mobileNumber.addEventListener('blur', updatePayButton);

            document.querySelectorAll('.purchase').forEach(btn => {
                btn.addEventListener('click', e => {
                    const planId = btn.getAttribute('data-planid');
                    const amount = parseInt(btn.getAttribute('data-amount')) * 100; // convert to paise
                    const card = btn.closest('.card');
                    const planName = card.querySelector('h3').textContent.trim();
                    openModal(planId, planName, amount);
                });
            });

            btnCancel.addEventListener('click', closeModal);
            modalClose.addEventListener('click', closeModal);

            btnConfirm.addEventListener('click', function() {
                const mobile = mobileNumber.value.trim();
                if (!validateMobile(mobile)) {
                    showToast('Please enter a valid mobile number');
                    return;
                }

                btnConfirm.disabled = true;
                btnConfirm.textContent = 'Processing...';
                const payload = {
                    merchantOrderId: mOrder.textContent,
                    amount: current.amount,
                    customer: {
                        name: 'Guest',
                        mobile: mobile
                    }
                };

                fetch('<?php echo site_url('api/phonepe/initiate'); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                }).then(r => r.json()).then(data => {
                    btnConfirm.disabled = false;
                    btnConfirm.textContent = 'Pay now';
                    if (data.error || !data.success) {
                        modalResult.style.display = 'block';
                        modalResult.innerHTML = '<div style="color:#c53030">Error: ' + (data.error || data.message || 'Unknown') + '</div>';
                        showToast('Payment initiation failed');
                    } else {
                        if (data.success && data.redirectUrl) {
                            showToast('Redirecting to payment gateway...');
                            // Redirect through proxy domain to avoid PhonePe security block
                            // This ensures PhonePe sees the request coming from the registered domain
                            const proxyRedirectUrl = 'http://localhost/parinayparichay/phonepe-redirect.html?url=' + encodeURIComponent(data.redirectUrl);
                            window.location.href = proxyRedirectUrl;
                            return;
                        }
                        modalResult.style.display = 'block';
                        modalResult.innerHTML = '<div style="color:var(--success)">Initiated (no redirect URL returned)</div><pre style="background:#f7fafc;padding:10px;border-radius:8px;border:1px solid #eef2f7">' + JSON.stringify(data, null, 2) + '</pre>';
                        showToast('Initiation successful');
                    }
                }).catch(err => {
                    btnConfirm.disabled = false;
                    btnConfirm.textContent = 'Pay now';
                    modalResult.style.display = 'block';
                    modalResult.innerHTML = '<div style="color:#c53030">Network error</div>';
                    showToast('Network error');
                });
            });

            // close modal on backdrop click
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
        })();
    </script>
    </body>

</html>