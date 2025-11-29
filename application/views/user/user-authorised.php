<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jeevan Ka Jal - User Authentication</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css" rel="stylesheet" />

    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('<?php echo base_url('assets/images/bg-image.png'); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.5;
            z-index: 0;
            pointer-events: none;
        }

        body {
            font-family: "Poppins", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }

        .auth-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            padding: 40px;
            text-align: center;
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            z-index: 1;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-container {
            margin-bottom: 30px;
        }

        .logo-img {
            width: 80px;
            height: 80px;
            margin-bottom: 15px;
        }

        .auth-container h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .auth-container p {
            color: #666;
            font-size: 15px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        /* Loading State */
        .loading-state {
            display: block;
        }

        .spinner-container {
            margin: 40px 0;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Success State */
        .success-state {
            display: none;
        }

        .success-icon {
            width: 80px;
            height: 80px;
            background: #28a745;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: scaleIn 0.5s ease-out;
        }

        .success-icon i {
            color: white;
            font-size: 40px;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }

        .user-info p {
            margin: 8px 0;
            color: #555;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .user-info strong {
            color: #333;
            font-weight: 600;
        }

        #successMobile {
            font-weight: 400;
            white-space: nowrap;
            display: inline-block;
        }

        /* Error State */
        .error-state {
            display: none;
        }

        .error-icon {
            width: 80px;
            height: 80px;
            background: #dc3545;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: shake 0.5s ease-out;
        }

        .error-icon i {
            color: white;
            font-size: 40px;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-10px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(10px);
            }
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #dc3545;
        }

        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #6675df 100%);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 20px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .btn-secondary-custom {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-secondary-custom:hover {
            background: #5a6268;
            color: white;
            text-decoration: none;
        }

        /* Info Box */
        .info-box {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #17a2b8;
            margin: 20px 0;
            text-align: left;
        }

        .info-box i {
            margin-right: 8px;
        }

        /* Support Contact Box */
        .support-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            text-align: center;
        }

        .support-box h3 {
            color: #856404;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .support-number {
            background: white;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin: 15px 0;
            letter-spacing: 1px;
            display: inline-block;
        }

        .support-number i {
            margin-right: 10px;
            color: #28a745;
        }

        .support-text {
            color: #856404;
            font-size: 14px;
            margin-top: 10px;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .auth-container {
                padding: 30px 20px;
            }

            .auth-container h1 {
                font-size: 24px;
            }

            .btn-primary-custom {
                padding: 12px 24px;
                font-size: 15px;
            }

            .user-info p {
                font-size: 14px;
                word-break: normal;
            }

            .user-info strong {
                font-weight: 600;
            }

            #successMobile {
                font-weight: 400;
                white-space: nowrap;
                font-size: 14px;
            }

            .support-number {
                font-size: 18px;
                padding: 12px 15px;
                letter-spacing: 0.5px;
                white-space: nowrap;
            }

            .support-number i {
                margin-right: 6px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <div class="logo-container">
            <img src="<?php echo base_url('assets/images/jkj-logo.png'); ?>" alt="Jeevan Ka Jal Logo" class="logo-img" />
            <h1>Jeevan Ka Jal</h1>
        </div>

        <!-- Loading State -->
        <div class="loading-state" id="loadingState">
            <p>Verifying your access link...</p>
            <div class="spinner-container">
                <div class="spinner"></div>
            </div>
            <p style="font-size: 13px; color: #999;">Please wait while we authenticate your request</p>
        </div>

        <!-- Success State -->
        <div class="success-state" id="successState">
            <div class="success-icon">
                <i class="bi bi-check-lg"></i>
            </div>
            <h1 style="color: #28a745;">Authentication Successful!</h1>
            <p>Your access has been verified successfully.</p>

            <div class="user-info">
                <p><strong>Mobile Number:</strong> <span id="successMobile"></span></p>
                <p><strong>Status:</strong> <span style="color: #28a745;">Authorized</span></p>
                <p><strong>Access Granted:</strong> <span id="accessTime"></span></p>
            </div>

            <div class="info-box">
                <i class="bi bi-info-circle-fill"></i>
                <strong>Note:</strong> This link has been marked as used and cannot be used again.
            </div>

            <div style="background: #e7f3ff; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea;">
                <p style="margin: 0; color: #333; font-size: 15px;">
                    <i class="bi bi-arrow-right-circle-fill" style="color: #667eea;"></i>
                    Redirecting to campaigns in <strong><span id="countdown">5</span></strong> seconds...
                </p>
            </div>

            <a href="<?php echo base_url('campaigns'); ?>" class="btn-primary-custom">
                <i class="bi bi-newspaper"></i> View Campaigns Now
            </a>
        </div>

        <!-- Error State -->
        <div class="error-state" id="errorState">
            <div class="error-icon">
                <i class="bi bi-x-lg"></i>
            </div>
            <h1 style="color: #dc3545;">Authentication Failed</h1>
            <p>We couldn't verify your access link.</p>

            <div class="error-message" id="errorMessage">
                <!-- Error message will be inserted here -->
            </div>


            <div class="support-box">
                <h3><i class="bi bi-headset"></i> Need Help?</h3>
                <p style="color: #856404; margin-bottom: 15px;">Contact our support team for assistance</p>
                <div class="support-number">
                    <i class="bi bi-telephone-fill"></i>
                    <a href="tel:+919179185316" style="color: #667eea; text-decoration: none;">+919179 185316</a>
                </div>
                <p class="support-text">
                    <i class="bi bi-clock"></i> Available: Mon - Sat, 9:00 AM - 6:00 PM
                </p>
            </div>


            <div class="info-box">
                <i class="bi bi-info-circle-fill"></i>
                <strong>Common reasons:</strong>
                <ul style="margin: 10px 0 0 25px; text-align: left; line-height: 1.8;">
                    <li>Link has already been used</li>
                    <li>Link has expired (24 hours)</li>
                    <li>Invalid or tampered link</li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        const baseUrl = '<?php echo base_url(); ?>';
    </script>

    <script>
        // Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyCqbFW9VUAXKhrLdtqSXhpYFzInCASkrXA",
            authDomain: "onon-4b94c.firebaseapp.com",
            databaseURL: "https://onon-4b94c-default-rtdb.firebaseio.com",
            projectId: "onon-4b94c",
            storageBucket: "onon-4b94c.appspot.com",
            messagingSenderId: "737439084552",
            appId: "1:737439084552:web:3d94bedc3d8526b58d61bd",
            measurementId: "G-QD3GM558ZM",
        };

        // Initialize Firebase
        const app = firebase.initializeApp(firebaseConfig);
        const firestore = firebase.firestore();

        // Get URL parameters
        function getUrlParameter(name) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(name);
        }

        // Show state
        function showState(state) {
            document.getElementById('loadingState').style.display = state === 'loading' ? 'block' : 'none';
            document.getElementById('successState').style.display = state === 'success' ? 'block' : 'none';
            document.getElementById('errorState').style.display = state === 'error' ? 'block' : 'none';
        }

        // Verify token and authenticate user
        async function verifyAndAuthenticate() {
            try {
                const token = getUrlParameter('token');
                const mobileNumber = getUrlParameter('mobile');

                // Validate parameters
                if (!token || !mobileNumber) {
                    throw new Error('Missing authentication parameters. Please use the complete link provided.');
                }

                // Query Firestore for the token
                const tokenQuery = await firestore.collection('auth-tokens')
                    .where('token', '==', token)
                    .where('mobileNumber', '==', mobileNumber)
                    .limit(1)
                    .get();

                if (tokenQuery.empty) {
                    throw new Error('Invalid authentication link. This link may have been tampered with.');
                }

                const tokenDoc = tokenQuery.docs[0];
                const tokenData = tokenDoc.data();

                // Check if token is already used
                if (tokenData.used) {
                    throw new Error('This link has already been used. Each link can only be used once.');
                }

                // Check if token is expired
                const now = firebase.firestore.Timestamp.now();
                if (tokenData.expiresAt.toMillis() < now.toMillis()) {
                    throw new Error('This link has expired. Links are valid for 24 hours only.');
                }

                // Check if user exists and is active via API
                const userCheckUrl = '<?php echo base_url('api/check-user-status'); ?>';
                const userCheckResponse = await fetch(userCheckUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        mobile_number: mobileNumber
                    })
                });

                const userCheckData = await userCheckResponse.json();

                if (!userCheckResponse.ok || userCheckData.status === 'error') {
                    throw new Error(userCheckData.message || 'Unable to verify user status. Please try again.');
                }

                if (!userCheckData.exists) {
                    throw new Error('User not found in the system. Please contact support for assistance at +919179 185316.');
                }

                if (userCheckData.user_status !== 'ACTIVE') {
                    throw new Error('Your account is not active. Please contact support for assistance at +919179 185316.');
                }

                // Mark token as used
                await tokenDoc.ref.update({
                    used: true,
                    usedAt: firebase.firestore.FieldValue.serverTimestamp()
                });

                // await userDoc.ref.update({
                //     last_update: firebase.firestore.FieldValue.serverTimestamp()
                // });

                try {
                    const apiUrl = '<?php echo base_url('update-user-token'); ?>';
                    const requestData = {
                        user_number: mobileNumber
                    };
                    // Call API to verify token
                    const response = await fetch(apiUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(requestData)
                    });

                    const data = await response.json();
                    console.log('Token verification response:', data);
                    if (data.success) {
                        console.log('Token is valid. Storing user data in localStorage.');
                        localStorage.setItem('userToken', data.data.userToken);
                        localStorage.setItem('userNumber', data.data.userNumber);
                        localStorage.setItem('isVerified', data.data.isVerified);
                        localStorage.setItem('verificationTime', data.data.verificationTime);
                        localStorage.setItem('expiryTime', data.data.expiryTime);
                    } else {
                        console.log('Token is invalid or expired. Clearing localStorage.');
                        // Token expired or invalid, clear localStorage
                        localStorage.removeItem('isVerified');
                        localStorage.removeItem('verificationTime');
                        localStorage.removeItem('userNumber');
                        localStorage.removeItem('userToken');
                        localStorage.removeItem('expiryTime');
                    }
                } catch (error) {
                    console.error('Error verifying token:', error);
                }


                // // Store authentication in local storage and cookie
                // const date = new Date();
                // date.setTime(date.getTime() + (28 * 24 * 60 * 60 * 1000)); // 28 day in milliseconds
                // const expires = "expires=" + date.toUTCString();
                // document.cookie = `mobileNumber=${mobileNumber};${expires};path=/`;
                // localStorage.setItem('isVerified', 'true');
                // localStorage.setItem('verificationTime', new Date().getTime());



                // Show success state
                document.getElementById('successMobile').textContent = mobileNumber;
                document.getElementById('accessTime').textContent = new Date().toLocaleString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });

                showState('success');

                // Start countdown timer
                let countdown = 5;
                const countdownElement = document.getElementById('countdown');

                const countdownInterval = setInterval(() => {
                    countdown--;
                    countdownElement.textContent = countdown;

                    if (countdown <= 0) {
                        clearInterval(countdownInterval);
                        window.location.href = '<?php echo base_url('campaigns'); ?>';
                    }
                }, 1000);

            } catch (error) {
                console.error('Authentication error:', error);
                document.getElementById('errorMessage').innerHTML = `
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <strong>Error:</strong> ${error.message}
                `;
                showState('error');
            }
        }

        // Generate unique user ID
        function generateUserId() {
            return Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
        }

        // Start verification when page loads
        window.addEventListener('DOMContentLoaded', () => {
            // Add a small delay for better UX
            setTimeout(() => {
                verifyAndAuthenticate();
            }, 800);
        });
    </script>
</body>

</html>