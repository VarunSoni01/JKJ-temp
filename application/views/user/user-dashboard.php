<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard - Jeevan Ka Jal</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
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
            --success: #10b981;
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
            opacity: 0.3;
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

        /* Header */
        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 20px;
            margin: 28px auto;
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

        .wrap {
            max-width: 1100px;
            margin: 0 auto 48px;
            padding: 28px;
        }

        .container {
            background: var(--card);
            border-radius: var(--radius);
            padding: 40px;
            border: 1px solid rgba(18, 24, 32, 0.04);
            box-shadow: var(--shadow);
            animation: slideUp 0.4s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Call Support Box */
        .call-box {
            background: linear-gradient(90deg, var(--success), #20c997);
            padding: 35px 30px;
            border-radius: var(--radius);
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.2);
            overflow: hidden;
            max-width: 100%;
            box-sizing: border-box;
        }

        .call-box h2 {
            color: white;
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .call-box p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .phone-button {
            background: white;
            color: var(--success);
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform .18s ease, box-shadow .18s ease;
            letter-spacing: 0.5px;
            max-width: 100%;
            box-sizing: border-box;
            word-break: break-word;
        }

        .phone-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            text-decoration: none;
            color: var(--success);
        }

        .phone-icon {
            display: inline-block;
            animation: ring 2s infinite;
            margin-right: 8px;
        }

        @keyframes ring {

            0%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(-15deg);
            }

            20%,
            40% {
                transform: rotate(15deg);
            }
        }

        .support-hours {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-top: 20px;
        }

        /* Info Section */
        .info-section {
            background: linear-gradient(135deg, #fff9e6 0%, #ffe6cc 100%);
            padding: 35px 30px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            border: 2px solid var(--accent-gold);
            box-shadow: 0 12px 40px rgba(255, 191, 59, 0.15);
        }

        .info-section h3 {
            color: var(--text);
            font-size: 26px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 800;
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .info-section p {
            color: var(--text);
            font-size: 16px;
            line-height: 1.9;
            text-align: center;
            margin: 0;
        }

        .info-highlight {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin: 15px 0;
            border-left: 4px solid var(--accent-gold);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
            margin: 20px 0;
        }

        .feature-item {
            background: white;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            color: var(--text);
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        /* Steps */
        .steps {
            margin-top: 30px;
        }

        .step {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            padding: 20px;
            background: #fbfaf7;
            border-radius: var(--radius);
            border: 1px solid rgba(18, 24, 32, 0.04);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .step:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(18, 24, 32, 0.06);
        }

        .step-number {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
            color: #291900;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            flex-shrink: 0;
            margin-right: 15px;
        }

        .step-text {
            flex: 1;
        }

        .step-text strong {
            color: var(--text);
            font-size: 16px;
            display: block;
            margin-bottom: 5px;
            font-weight: 700;
        }

        .step-text p {
            color: var(--muted);
            font-size: 14px;
            margin: 0;
            line-height: 1.5;
        }

        /* User Type Cards */
        .user-type-section {
            margin-bottom: 30px;
        }

        .user-type-section h2 {
            color: var(--text);
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 700;
        }

        .user-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .user-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 30px;
            border: 1px solid rgba(18, 24, 32, 0.04);
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform .18s ease, box-shadow .18s ease;
            overflow: hidden;
            max-width: 100%;
            box-sizing: border-box;
        }

        .user-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(18, 24, 32, 0.1);
        }

        .user-card-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .user-card-icon.existing {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .user-card-icon.new {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-orange));
        }

        .user-card h3 {
            color: var(--text);
            font-size: 20px;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .user-card p {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .user-card-btn {
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-deep));
            color: #291900;
            padding: 16px 32px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 20px rgba(255, 150, 50, 0.08);
            transition: transform .18s ease, box-shadow .18s ease;
            font-size: 18px;
            max-width: 100%;
            box-sizing: border-box;
            word-break: break-word;
        }

        .user-card-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(255, 150, 50, 0.15);
            text-decoration: none;
            color: #291900;
        }

        .user-card-btn.secondary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .user-card-btn.secondary:hover {
            color: white;
        }

        .divider {
            text-align: center;
            margin: 40px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            height: 1px;
            background: rgba(18, 24, 32, 0.1);
        }

        .divider span {
            background: var(--bg-1);
            padding: 0 20px;
            position: relative;
            color: var(--muted);
            font-weight: 600;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .site-header {
                flex-direction: column;
                align-items: flex-start;
                margin: 15px;
                padding: 15px;
            }

            .brand-accent {
                width: 60px;
                height: 60px;
                flex: 0 0 60px;
            }

            .logo-img {
                width: 40px;
                height: 40px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-sub {
                font-size: 11px;
            }

            .site-nav {
                width: 100%;
                justify-content: flex-start;
                gap: 8px;
                flex-wrap: wrap;
            }

            .nav-link {
                padding: 6px 10px;
                font-size: 14px;
            }

            .wrap {
                padding: 15px;
                margin-bottom: 30px;
            }

            .container {
                padding: 25px 15px;
            }

            .user-type-section h2 {
                font-size: 20px;
            }

            .user-type-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .user-card {
                padding: 25px 15px;
            }

            .user-card h3 {
                font-size: 18px;
            }

            .user-card p {
                font-size: 15px;
            }

            .user-card-btn {
                font-size: 16px !important;
                padding: 14px 28px !important;
                width: 100%;
            }

            .call-box {
                padding: 25px 20px;
            }

            .call-box h2 {
                font-size: 18px;
            }

            .call-box p {
                font-size: 15px;
            }

            .phone-button {
                font-size: 18px !important;
                padding: 14px 28px !important;
                display: block;
                text-align: center;
            }

            .support-hours {
                font-size: 14px;
            }

            .info-section {
                padding: 25px 20px;
            }

            .info-section h3 {
                font-size: 20px;
            }

            .info-section p {
                font-size: 15px;
            }

            .info-highlight p {
                font-size: 16px !important;
            }

            .feature-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .feature-item {
                font-size: 12px;
                padding: 10px 8px;
            }

            .step {
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 15px;
            }

            .step-number {
                margin-right: 0;
                margin-bottom: 12px;
            }

            .divider {
                margin: 30px 0;
            }
        }

        @media (max-width: 576px) {
            .site-header {
                margin: 10px;
                padding: 12px;
            }

            .wrap {
                padding: 10px;
                margin-bottom: 20px;
            }

            .container {
                padding: 20px 12px;
            }

            .brand-accent {
                width: 50px;
                height: 50px;
                flex: 0 0 50px;
            }

            .logo-img {
                width: 35px;
                height: 35px;
            }

            .brand-name {
                font-size: 14px;
            }

            .brand-sub {
                font-size: 10px;
            }

            .user-type-section p {
                font-size: 15px !important;
                padding: 0 10px;
            }

            .user-card-icon {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }

            .call-box h2 {
                font-size: 16px;
            }

            .phone-button {
                font-size: 16px !important;
                padding: 12px 20px !important;
            }

            .info-section h3 {
                font-size: 18px;
            }

            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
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
            <a href="<?php echo site_url(); ?>" class="nav-link nav-active">Home</a>
            <a href="<?php echo site_url('plans'); ?>" class="nav-link">Plans</a>
            <!-- <a href="#" class="nav-link">About</a> -->
        </nav>
    </header>

    <div class="wrap">
        <div class="container">

            <!-- User Type Selection -->
            <div class="user-type-section">
                <h2>🙏 स्वागत है | Welcome</h2>
                <p style="text-align: center; color: var(--muted); margin-bottom: 30px; font-size: 17px;">कृपया अपनी स्थिति चुनें | Please choose your option</p>

                <div class="user-type-grid">


                    <!-- New User Card -->
                    <div class="user-card">
                        <div class="user-card-icon new">
                            ⭐
                        </div>
                        <h3>नए ग्राहक<br><small style="font-size: 16px; font-weight: 500;">New User</small></h3>
                        <p style="font-size: 17px;">पहली बार उपयोग कर रहे हैं?<br>प्लान देखें और खरीदें</p>
                        <p style="font-size: 15px; color: var(--muted); margin-top: -10px;">First time? View & buy plans</p>
                        <a href="<?php echo site_url('plans'); ?>" class="user-card-btn" style="font-size: 20px; padding: 18px 36px;">
                            📋 प्लान देखें
                        </a>
                    </div>

                    <!-- Existing Subscriber Card -->
                    <div class="user-card">
                        <div class="user-card-icon existing">
                            📱
                        </div>
                        <h3>पुराने ग्राहक<br><small style="font-size: 16px; font-weight: 500;">Old Subscriber</small></h3>
                        <p style="font-size: 17px;">मोबाइल बदल गया है?<br>नया मोबाइल पर चालू करने के लिए कॉल करें</p>
                        <p style="font-size: 15px; color: var(--muted); margin-top: -10px;">Changed phone? Call to activate</p>
                        <a href="tel:+919179185316" class="user-card-btn secondary" style="font-size: 20px; padding: 18px 36px;">
                            📞 कॉल करें
                        </a>
                    </div>
                </div>
            </div>

            <div class="divider">
                <span>या | OR</span>
            </div>

            <!-- Support Section -->
            <div class="call-box">
                <h2>📞 मदद चाहिए? Need Help?</h2>
                <p style="font-size: 17px;">किसी भी सहायता के लिए कॉल करें<br>Call for any assistance</p>
                <a href="tel:+919179185316" class="phone-button" style="font-size: 24px; padding: 18px 40px;">
                    <span class="phone-icon">📱</span>
                    +91 91791 85316
                </a>
                <div class="support-hours" style="font-size: 16px;">
                    ⏰ सोमवार - शनिवार | Mon - Sat<br>सुबह 9 बजे से शाम 6 बजे तक | 9 AM - 6 PM
                </div>
            </div>

            <!-- About Jeevan Ka Jal -->
            <div class="info-section">
                <h3>📰 जीवन का जल | Jeevan Ka Jal</h3>

                <div class="info-highlight">
                    <p style="font-size: 18px; font-weight: 700; color: var(--accent-deep); margin-bottom: 5px;">
                        परिवार केंद्रित प्रेरक मीडिया
                    </p>
                    <p style="font-size: 16px; font-weight: 600;">
                        Family Focused Motivational Media
                    </p>
                </div>

                <p style="font-size: 17px; font-weight: 700; margin: 25px 0 15px; color: var(--text);">
                    🌟 हमारे विषय | Our Topics:
                </p>

                <div class="feature-grid">
                    <div class="feature-item">👨‍👩‍👧‍👦 पारिवारिक स्वास्थ्य<br><small>Family Wellness</small></div>
                    <div class="feature-item">💪 स्वास्थ्य<br><small>Health</small></div>
                    <div class="feature-item">📚 शिक्षा<br><small>Education</small></div>
                    <div class="feature-item">💼 रोजगार<br><small>Employment</small></div>
                    <div class="feature-item">✨ व्यक्तित्व<br><small>Personality</small></div>
                    <div class="feature-item">💰 आय वृद्धि<br><small>Income</small></div>
                    <div class="feature-item">🗣️ संवाद<br><small>Communication</small></div>
                </div>

                <div class="info-highlight" style="margin-top: 25px;">
                    <p style="font-size: 17px; font-weight: 700; color: var(--text);">
                        📱 Print and ePaper
                    </p>
                </div>

                <div class="info-highlight">
                    <p style="font-size: 17px; font-weight: 700; color: var(--text);">
                        🤝 Nayara - सामाजिक पहल | Social Initiatives
                    </p>
                </div>

                <p style="margin-top: 20px; font-size: 14px; color: var(--muted); font-weight: 600;">
                    RNI NO: MPBIL-2009-30100
                </p>

                <div style="background: linear-gradient(90deg, var(--success), #20c997); color: white; padding: 15px 20px; border-radius: 10px; margin-top: 20px; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.2);">
                    <p style="font-size: 20px; font-weight: 800; margin: 0; color: white;">
                        ✓ कोई नकारात्मक खबर नहीं
                    </p>
                    <p style="font-size: 16px; font-weight: 600; margin: 5px 0 0; color: rgba(255, 255, 255, 0.95);">
                        No Negative News
                    </p>
                </div>
            </div>

        </div>
    </div>
</body>

<script>
    const baseUrl = '<?php echo base_url(); ?>';
</script>
<script src="<?php echo base_url('assets/js/common-js.js'); ?>"></script>
<script>
    (async function() {
        const checkData = await checkVerificationStatus();
        console.log()
        if (checkData) {
            window.location.href = '<?php echo site_url('campaigns'); ?>';
        }
    })();
</script>

</html>