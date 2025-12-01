<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edition Details - Jeevan Ka Jal</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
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

        .brand-sub {
            display: none;
        }

        /* Header */
        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 20px;
            margin: 28px;
            border-radius: 12px;
            /* max-width: 1500px; */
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
            /* max-width: 1500px; */
            margin: 0 auto 48px;
            padding: 28px
        }

        .spinner {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #0077b6;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
            display: block;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .hidden {
            display: none;
        }

        .gallery img {
            display: block;
            max-width: 100%;
            margin: 10px auto;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        /* Info Section */
        .info-section {
            background: linear-gradient(135deg, #fff9e6 0%, #ffe6cc 100%);
            padding: 35px 30px;
            border-radius: var(--radius);
            margin-top: 25px;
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

        /* Responsive */
        @media (max-width: 768px) {
            .site-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .site-nav {
                width: 100%;
                justify-content: flex-start;
            }
        }

        @media (max-width: 576px) {
            .wrap {
                padding: 20px;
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


    <div class="spinner" id="spinner"></div>
    <div class="gallery" id="campaign-images"></div>

    <div class="wrap">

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
</body>

<script>
    const baseUrl = '<?php echo base_url(); ?>';
</script>

<script src=" <?php echo base_url('assets/js/common-js.js'); ?>"></script>

<script>
    // Fetch campaign images sorted by position
    async function fetchCampaigns() {
        const spinner = document.getElementById("spinner");

        const campaignUid = decodeURIComponent("<?php echo ($campaignName); ?>");
        console.log("Campaign UID:", campaignUid);

        try {
            // Fetch campaign images from API
            const response = await fetch(baseUrl + 'api/get-campaign-images/' + encodeURIComponent(campaignUid), {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to fetch campaign images');
            }

            const result = await response.json();

            if (result.status === 'error') {
                console.error('Error fetching campaign images:', result.message);
                return;
            }

            const images = result.images;
            console.log("Images:", images);

            // Display images
            images.forEach((imageData) => {
                const img = document.createElement("img");
                img.src = "<?php echo base_url('assets/images/image-loading-placeholder.png'); ?>"; // Placeholder
                img.alt = "Campaign Image";
                img.style.width = "100%";
                img.style.pointerEvents = "none";
                img.style.userSelect = "none";
                document.getElementById('campaign-images').appendChild(img);

                // Load actual image
                const actualImage = new Image();
                actualImage.onload = () => {
                    img.src = actualImage.src; // Replace with actual image
                };
                actualImage.src = baseUrl + imageData.image_path;
            });
        } catch (error) {
            console.error("Error fetching campaigns:", error);
        } finally {
            // Hide spinner after fetching is complete
            spinner.classList.add("hidden");
        }
    }

    // Check if user is already verified within the last 2 hours
    // const checkVerificationStatus = () => {
    //     const isVerified = localStorage.getItem('isVerified');
    //     const verificationTime = localStorage.getItem('verificationTime');
    //     const currentTime = new Date().getTime();
    //     const sevenDays = 28 * 24 * 60 * 60 * 1000; // 28 days in milliseconds

    //     if (isVerified && verificationTime && (currentTime - verificationTime < sevenDays)) {} else {
    //         window.location.href = "";
    //     }
    // };

    async function checkLogin() {
        const verificationStatus = await checkVerificationStatus();
        if (!verificationStatus) {
            window.location.href = '<?php echo base_url(); ?>';
        }
    }



    // Call the checkVerificationStatus function on page load
    window.onload = checkLogin();


    // Call the function to fetch campaigns
    fetchCampaigns();
</script>

</html>