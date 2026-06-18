<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สร้างบัญชีผู้ใช้ - Prakasit & Putiwat Book Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-brown: #8B4513;
            --secondary-brown: #A0522D;
            --light-brown: #D2B48C;
            --cream: #F5E6D3;
            --gold: #D4AF37;
            --dark-gold: #B8860B;
            --success-green: #27ae60;
            --error-red: #e74c3c;
            --warning-orange: #f39c12;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Sarabun', sans-serif;
            background: linear-gradient(135deg, var(--cream) 0%, var(--light-brown) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.1) 0%, transparent 50%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M25,25 L75,25 M25,50 L75,50 M25,75 L75,75" stroke="%238B4513" stroke-opacity="0.05" stroke-width="1"/></svg>');
            background-size: cover, cover, 200px;
            background-position: center;
            z-index: -1;
        }

        .register-container {
            width: 100%;
            max-width: 520px;
            animation: slideUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .logo-decoration {
            position: absolute;
            width: 100%;
            height: 20px;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            display: flex;
            justify-content: space-between;
            align-items: center;
            opacity: 0.3;
        }

        .logo-decoration span {
            font-size: 1.5em;
            color: var(--primary-brown);
        }

        .logo {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.9);
            padding: 15px 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.15);
            border: 2px solid var(--gold);
            display: inline-block;
        }

        .logo h1 {
            color: var(--primary-brown);
            font-size: 2.5em;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.2);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            letter-spacing: 1px;
        }

        .logo p {
            color: var(--secondary-brown);
            font-size: 1.05em;
            opacity: 0.9;
            font-weight: 500;
        }

        .logo-icon {
            animation: float 3s ease-in-out infinite;
        }

        .logo-icon:nth-child(1) {
            animation-delay: 0s;
        }

        .logo-icon:nth-child(3) {
            animation-delay: 1.5s;
        }

        .wrapper {
            background: rgba(255, 255, 255, 0.97);
            border-radius: 25px;
            box-shadow: 
                0 20px 50px rgba(139, 69, 19, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.6);
            overflow: hidden;
            padding: 40px 45px;
            border: 3px solid var(--gold);
            position: relative;
            backdrop-filter: blur(10px);
        }

        .wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 50%, var(--gold) 100%);
        }

        .wrapper::after {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 4px;
            background: rgba(212, 175, 55, 0.5);
            border-radius: 2px;
        }

        .inner-warpper {
            margin-bottom: 20px;
        }

        .title {
            color: var(--primary-brown);
            font-size: 2.1em;
            margin-bottom: 30px;
            font-weight: 700;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 90px;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--gold) 100%);
            border-radius: 2px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .form-group {
            position: relative;
            margin-bottom: 8px;
        }

        .form-group label {
            position: absolute;
            top: -10px;
            left: 15px;
            background: linear-gradient(to bottom, white, #FFF8F0);
            padding: 0 12px;
            color: var(--primary-brown);
            font-weight: 700;
            font-size: 0.9em;
            z-index: 1;
            transition: all 0.3s ease;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(139, 69, 19, 0.1);
            border: 1px solid var(--light-brown);
        }

        .form-group input {
            width: 100%;
            padding: 17px 50px 17px 20px;
            border: 2px solid #E0D3C6;
            border-radius: 15px;
            font-size: 1.1em;
            background: linear-gradient(to bottom, #FFFDF8, #FFF8F0);
            transition: all 0.3s ease;
            color: #5D4037;
            font-weight: 500;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 
                0 0 0 4px rgba(212, 175, 55, 0.25),
                0 5px 15px rgba(139, 69, 19, 0.1);
            background: white;
            transform: translateY(-3px);
        }

        .form-group input::placeholder {
            color: #B8A99A;
            opacity: 0.7;
            font-weight: 400;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-brown);
            font-size: 1.3em;
            background: rgba(212, 175, 55, 0.1);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .form-group input:focus + .input-icon {
            background: rgba(212, 175, 55, 0.2);
            transform: translateY(-50%) scale(1.1);
            color: var(--dark-gold);
        }

        .password-strength-container {
            margin-top: 10px;
        }

        .strength-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.85em;
            color: #666;
            margin-bottom: 5px;
        }

        .password-strength {
            height: 8px;
            background: #e9e1d8;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
            margin-bottom: 5px;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            background: var(--error-red);
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            border-radius: 4px;
            position: relative;
            overflow: hidden;
        }

        .strength-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, 
                transparent 0%, 
                rgba(255, 255, 255, 0.4) 50%, 
                transparent 100%);
            animation: shine 2s infinite;
        }

        .strength-bar.weak { 
            width: 30%; 
            background: var(--error-red); 
        }
        .strength-bar.fair { 
            width: 50%; 
            background: #ff9966; 
        }
        .strength-bar.medium { 
            width: 70%; 
            background: var(--warning-orange); 
        }
        .strength-bar.strong { 
            width: 90%; 
            background: #4cd964; 
        }
        .strength-bar.very-strong { 
            width: 100%; 
            background: var(--success-green); 
        }

        .strength-text {
            font-size: 0.8em;
            font-weight: 600;
            text-align: right;
            transition: all 0.3s ease;
        }

        .strength-text.weak { color: var(--error-red); }
        .strength-text.fair { color: #ff9966; }
        .strength-text.medium { color: var(--warning-orange); }
        .strength-text.strong { color: #4cd964; }
        .strength-text.very-strong { color: var(--success-green); }

        .password-requirements {
            font-size: 0.85em;
            margin-top: 10px;
            padding-left: 5px;
        }

        .requirement {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
            padding: 5px 10px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .requirement:hover {
            background: rgba(139, 69, 19, 0.05);
            transform: translateX(5px);
        }

        .requirement.valid {
            color: var(--success-green);
        }

        .requirement.invalid {
            color: #aaa;
        }

        .requirement i {
            font-size: 0.9em;
            width: 18px;
            text-align: center;
        }

        .terms {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
            padding: 15px;
            background: linear-gradient(to right, rgba(212, 175, 55, 0.05), rgba(139, 69, 19, 0.05));
            border-radius: 12px;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .terms input[type="checkbox"] {
            width: 22px;
            height: 22px;
            accent-color: var(--gold);
            cursor: pointer;
            flex-shrink: 0;
        }

        .terms label {
            cursor: pointer;
            color: #5D4037;
            font-weight: 500;
            line-height: 1.5;
        }

        .terms a {
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 700;
            position: relative;
        }

        .terms a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .terms a:hover::after {
            width: 100%;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 50%, var(--primary-brown) 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 15px;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            margin-top: 25px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);
            background-size: 200% 100%;
        }

        button[type="submit"]:hover {
            background-position: 100% 0;
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(139, 69, 19, 0.5);
        }

        button[type="submit"]:active {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(139, 69, 19, 0.4);
        }

        button[type="submit"]:disabled {
            background: #aaa;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.8s;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        .button-icon {
            font-size: 1.3em;
            animation: pulse 2s infinite;
        }

        .login-link {
            text-align: center;
            padding-top: 25px;
            border-top: 2px solid #F0E6D6;
            margin-top: 25px;
            position: relative;
        }

        .login-link::before {
            content: 'หรือ';
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 0 15px;
            color: var(--secondary-brown);
            font-size: 0.9em;
            font-weight: 600;
        }

        .login-link a {
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            font-size: 1.05em;
            padding: 10px 20px;
            border-radius: 10px;
            background: rgba(212, 175, 55, 0.1);
        }

        .login-link a:hover {
            color: white;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.2);
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #7A6855;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            font-size: 0.95em;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 8px;
        }

        .back-home a:hover {
            color: var(--primary-brown);
            background: rgba(212, 175, 55, 0.1);
            transform: translateX(-5px);
        }

        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(60px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-15px) rotate(5deg);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        .floating-items {
            position: absolute;
            font-size: 2.8em;
            opacity: 0.15;
            animation: float 10s ease-in-out infinite;
            z-index: -1;
            filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.1));
        }

        .item-1 { top: 8%; left: 8%; animation-delay: 0s; }
        .item-2 { top: 18%; right: 10%; animation-delay: 2s; }
        .item-3 { bottom: 28%; left: 10%; animation-delay: 4s; }
        .item-4 { bottom: 18%; right: 8%; animation-delay: 6s; }
        .item-5 { top: 45%; left: 18%; animation-delay: 8s; }

        /* Message styling */
        .message {
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            border: 2px solid;
            display: none;
            font-weight: 600;
            text-align: center;
            animation: fadeIn 0.5s ease;
            position: relative;
            overflow: hidden;
        }

        .message::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.5);
        }

        .message.show {
            display: block;
        }

        .message.error {
            background: linear-gradient(135deg, #fdeaea 0%, #fad4d4 100%);
            color: #a71e2c;
            border-color: #f5c6cb;
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.2);
        }

        .message.success {
            background: linear-gradient(135deg, #e8f6ef 0%, #d4efdf 100%);
            color: #1e7e34;
            border-color: #c3e6cb;
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.2);
        }

        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(-15px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-container {
                max-width: 90%;
            }
            
            .wrapper {
                padding: 35px 30px;
            }
            
            .logo h1 {
                font-size: 2.2em;
            }
            
            .title {
                font-size: 1.9em;
            }
            
            .floating-items {
                font-size: 2.2em;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .wrapper {
                padding: 30px 25px;
                border-radius: 20px;
            }
            
            .logo {
                padding: 12px 20px;
            }
            
            .logo h1 {
                font-size: 1.9em;
            }
            
            .title {
                font-size: 1.7em;
            }
            
            .form-group input {
                padding: 15px 45px 15px 15px;
                font-size: 1em;
            }
            
            button[type="submit"] {
                padding: 16px;
                font-size: 1.1em;
            }
            
            .floating-items {
                display: none;
            }
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1e9e0;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, var(--light-brown), var(--primary-brown));
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, var(--primary-brown), var(--secondary-brown));
        }
    </style>
</head>
<body>
    <!-- Floating items -->
    <div class="floating-items item-1">📚</div>
    <div class="floating-items item-2">📖</div>
    <div class="floating-items item-3">✍️</div>
    <div class="floating-items item-4">📝</div>
    <div class="floating-items item-5">🔐</div>

    <div class="register-container">
        <div class="logo-container">
            <div class="logo-decoration">
                <span>✦</span>
                <span>✦</span>
                <span>✦</span>
                <span>✦</span>
                <span>✦</span>
            </div>
            <div class="logo">
                <h1>
                    <span class="logo-icon">📚</span>
                    Prakasit & Putiwat
                    <span class="logo-icon">📚</span>
                </h1>
                <p>สมัครสมาชิกร้านหนังสือออนไลน์</p>
            </div>
        </div>
        
        <!-- Message Area -->
        <div id="messageArea"></div>
        
        <div class="wrapper">
            <div class="inner-warpper">
                <h2 class="title">สร้างบัญชีผู้ใช้</h2>
                <form action="process_register.php" method="POST" id="registerForm">
                    <div class="form-group">
                        <label for="username_account">ชื่อผู้ใช้</label>
                        <input name="username_account" id="username_account" type="text" placeholder="กรอกชื่อผู้ใช้" required minlength="3" maxlength="30">
                        <div class="input-icon">👤</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email_account">อีเมล</label>
                        <input name="email_account" id="email_account" type="email" placeholder="กรอกอีเมล" required>
                        <div class="input-icon">📧</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_account1">รหัสผ่าน</label>
                        <input name="password_account1" id="password_account1" type="password" placeholder="กรอกรหัสผ่าน" required minlength="6">
                        <div class="input-icon">🔒</div>
                        <div class="password-strength-container">
                            <div class="strength-label">
                                <span>ความแข็งแกร่งของรหัสผ่าน:</span>
                                <span class="strength-text" id="strengthText">อ่อนมาก</span>
                            </div>
                            <div class="password-strength">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                        </div>
                        <div class="password-requirements" id="passwordReqs">
                            <div class="requirement invalid" id="reqLength"><i class="fas fa-times"></i> อย่างน้อย 6 ตัวอักษร</div>
                            <div class="requirement invalid" id="reqUpper"><i class="fas fa-times"></i> ตัวอักษรพิมพ์ใหญ่</div>
                            <div class="requirement invalid" id="reqLower"><i class="fas fa-times"></i> ตัวอักษรพิมพ์เล็ก</div>
                            <div class="requirement invalid" id="reqNumber"><i class="fas fa-times"></i> ตัวเลข</div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password_account2">ยืนยันรหัสผ่าน</label>
                        <input name="password_account2" id="password_account2" type="password" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                        <div class="input-icon">✓</div>
                        <div id="passwordMatch" style="font-size: 0.85em; margin-top: 5px; font-weight: 500;"></div>
                    </div>
                    
                    <div class="terms">
                        <input type="checkbox" id="agreeTerms" name="agreeTerms" required>
                        <label for="agreeTerms">
                            ฉันยอมรับ <a href="terms.html" target="_blank">ข้อกำหนดและเงื่อนไข</a> ของเว็บไซต์
                        </label>
                    </div>
                    
                    <button type="submit" id="submitBtn">
                        <span class="button-icon">📝</span>
                        สร้างบัญชีผู้ใช้
                    </button>
                </form>
            </div>
            
            <div class="login-link">
                <a href="form_login.php">
                    <span><i class="fas fa-sign-in-alt"></i></span>
                    มีบัญชีผู้ใช้แล้ว? เข้าสู่ระบบ
                </a>
            </div>
            
            <div class="back-home">
                <a href="index.php">
                    <span><i class="fas fa-home"></i></span>
                    กลับไปหน้าหลัก
                </a>
            </div>
        </div>
    </div>

    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
    <script>
        $(document).ready(function() {
            // เพิ่มลูกเล่นเมื่อโฟกัสที่ input
            $('input').on('focus', function() {
                $(this).parent().addClass('focused');
            }).on('blur', function() {
                if ($(this).val() === '') {
                    $(this).parent().removeClass('focused');
                }
            });
            
            // Password strength checker
            $('#password_account1').on('input', function() {
                checkPasswordStrength($(this).val());
            });
            
            // Password match checker
            $('#password_account2').on('input', function() {
                checkPasswordMatch();
            });
            
            // Form validation
            $('#registerForm').submit(function(e) {
                e.preventDefault();
                
                // Clear previous messages
                $('#messageArea').empty();
                
                // Get form values
                const username = $('#username_account').val().trim();
                const email = $('#email_account').val().trim();
                const password1 = $('#password_account1').val();
                const password2 = $('#password_account2').val();
                const agreeTerms = $('#agreeTerms').is(':checked');
                
                // Validation
                let isValid = true;
                let errorMessage = '';
                
                if (username.length < 3) {
                    isValid = false;
                    errorMessage = 'ชื่อผู้ใช้ต้องมีอย่างน้อย 3 ตัวอักษร';
                } else if (!isValidEmail(email)) {
                    isValid = false;
                    errorMessage = 'กรุณากรอกอีเมลให้ถูกต้อง';
                } else if (password1.length < 6) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
                } else if (password1 !== password2) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านไม่ตรงกัน';
                } else if (!checkPasswordRequirements(password1)) {
                    isValid = false;
                    errorMessage = 'รหัสผ่านต้องมีตัวอักษรพิมพ์ใหญ่ พิมพ์เล็ก และตัวเลข';
                } else if (!agreeTerms) {
                    isValid = false;
                    errorMessage = 'กรุณายอมรับข้อกำหนดและเงื่อนไข';
                }
                
                if (!isValid) {
                    showMessage(errorMessage, 'error');
                    // Shake animation for error
                    $('.wrapper').css('animation', 'shake 0.5s');
                    setTimeout(() => {
                        $('.wrapper').css('animation', '');
                    }, 500);
                    return;
                }
                
                // Disable submit button and show loading
                const originalText = $('#submitBtn').html();
                $('#submitBtn').prop('disabled', true).html('<span class="button-icon"><i class="fas fa-spinner fa-spin"></i></span> กำลังสร้างบัญชี...');
                
                // Add success animation
                $('.wrapper').css('animation', 'successPulse 1.5s');
                
                // If validation passes, submit the form
                setTimeout(() => {
                    // In real application, you would submit the form here
                    // For demo, show success message
                    showMessage('🎉 สมัครสมาชิกสำเร็จ! กรุณาตรวจสอบอีเมลเพื่อยืนยันบัญชี', 'success');
                    
                    // Reset form
                    $('#registerForm')[0].reset();
                    
                    // Reset button
                    setTimeout(() => {
                        $('#submitBtn').prop('disabled', false).html(originalText);
                        $('.wrapper').css('animation', '');
                    }, 3000);
                }, 2000);
            });
        });
        
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function checkPasswordStrength(password) {
            let strength = 0;
            const strengthTexts = ['อ่อนมาก', 'อ่อน', 'ปานกลาง', 'แข็งแรง', 'แข็งแรงมาก'];
            const strengthClasses = ['weak', 'fair', 'medium', 'strong', 'very-strong'];
            
            // Check length
            if (password.length >= 6) {
                strength++;
                $('#reqLength').removeClass('invalid').addClass('valid').html('<i class="fas fa-check"></i> อย่างน้อย 6 ตัวอักษร');
            } else {
                $('#reqLength').removeClass('valid').addClass('invalid').html('<i class="fas fa-times"></i> อย่างน้อย 6 ตัวอักษร');
            }
            
            // Check uppercase
            if (/[A-Z]/.test(password)) {
                strength++;
                $('#reqUpper').removeClass('invalid').addClass('valid').html('<i class="fas fa-check"></i> ตัวอักษรพิมพ์ใหญ่');
            } else {
                $('#reqUpper').removeClass('valid').addClass('invalid').html('<i class="fas fa-times"></i> ตัวอักษรพิมพ์ใหญ่');
            }
            
            // Check lowercase
            if (/[a-z]/.test(password)) {
                strength++;
                $('#reqLower').removeClass('invalid').addClass('valid').html('<i class="fas fa-check"></i> ตัวอักษรพิมพ์เล็ก');
            } else {
                $('#reqLower').removeClass('valid').addClass('invalid').html('<i class="fas fa-times"></i> ตัวอักษรพิมพ์เล็ก');
            }
            
            // Check number
            if (/[0-9]/.test(password)) {
                strength++;
                $('#reqNumber').removeClass('invalid').addClass('valid').html('<i class="fas fa-check"></i> ตัวเลข');
            } else {
                $('#reqNumber').removeClass('valid').addClass('invalid').html('<i class="fas fa-times"></i> ตัวเลข');
            }
            
            // Check special character (bonus)
            if (/[^A-Za-z0-9]/.test(password)) {
                strength = Math.min(strength + 0.5, 5);
            }
            
            // Update strength bar and text
            const $strengthBar = $('#strengthBar');
            const $strengthText = $('#strengthText');
            
            // Determine strength level
            let strengthLevel = Math.floor(strength);
            if (password.length === 0) strengthLevel = 0;
            
            $strengthBar.removeClass('weak fair medium strong very-strong');
            $strengthText.removeClass('weak fair medium strong very-strong');
            
            if (password.length === 0) {
                $strengthText.text('อ่อนมาก').addClass('weak');
            } else {
                $strengthBar.addClass(strengthClasses[strengthLevel]);
                $strengthText.text(strengthTexts[strengthLevel]).addClass(strengthClasses[strengthLevel]);
            }
        }
        
        function checkPasswordRequirements(password) {
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            return password.length >= 6 && hasUpper && hasLower && hasNumber;
        }
        
        function checkPasswordMatch() {
            const password1 = $('#password_account1').val();
            const password2 = $('#password_account2').val();
            const $matchMsg = $('#passwordMatch');
            
            if (password2 === '') {
                $matchMsg.html('').css('color', '');
            } else if (password1 === password2) {
                $matchMsg.html('✓ รหัสผ่านตรงกัน').css('color', 'var(--success-green)');
            } else {
                $matchMsg.html('✗ รหัสผ่านไม่ตรงกัน').css('color', 'var(--error-red)');
            }
        }
