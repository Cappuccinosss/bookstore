<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Prakasit & Putiwat Book Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Sarabun', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #F5E6D3 0%, #D2B48C 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            opacity: 0.1;
            z-index: -1;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.8s ease;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #8B4513;
            font-size: 2.8em;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.2);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo p {
            color: #666;
            font-size: 1.1em;
            opacity: 0.8;
        }

        .wrapper {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(139, 69, 19, 0.3);
            overflow: hidden;
            padding: 40px;
            border: 3px solid #D4AF37;
            position: relative;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        }

        .inner-warpper {
            margin-bottom: 30px;
        }

        .title {
            color: #8B4513;
            font-size: 2.2em;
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
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            border-radius: 2px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .input-group {
            position: relative;
        }

        .input-group label {
            position: absolute;
            top: -10px;
            left: 15px;
            background: white;
            padding: 0 10px;
            color: #8B4513;
            font-weight: 600;
            font-size: 0.9em;
            z-index: 1;
        }

        .input-group input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #D7CCC8;
            border-radius: 12px;
            font-size: 1.1em;
            background: #FFF8E1;
            transition: all 0.3s ease;
            color: #5D4037;
        }

        .input-group input:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 4px rgba(139, 69, 19, 0.2);
            background: white;
            transform: translateY(-2px);
        }

        .input-group input::placeholder {
            color: #A1887F;
            opacity: 0.7;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #8B4513;
            font-size: 1.2em;
        }

        button[type="submit"] {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.4);
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        button[type="submit"]:hover::before {
            width: 300px;
            height: 300px;
        }

        .signup-wrapper {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid #D7CCC8;
            margin-top: 25px;
        }

        .signup-wrapper a {
            color: #666;
            text-decoration: none;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .signup-wrapper a:hover {
            color: #8B4513;
        }

        .signup-wrapper .text-primary {
            color: #8B4513;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .signup-wrapper a:hover .text-primary {
            color: #A0522D;
            text-decoration: underline;
        }

        .forgot-password {
            text-align: right;
            margin-top: -10px;
        }

        .forgot-password a {
            color: #666;
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }

        .forgot-password a:hover {
            color: #8B4513;
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #8B4513;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-home a:hover {
            color: #A0522D;
            transform: translateX(-5px);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .floating-books {
            position: absolute;
            font-size: 2em;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .book-1 { top: 10%; left: 5%; animation-delay: 0s; }
        .book-2 { top: 20%; right: 8%; animation-delay: 1s; }
        .book-3 { bottom: 30%; left: 10%; animation-delay: 2s; }
        .book-4 { bottom: 20%; right: 5%; animation-delay: 3s; }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                max-width: 90%;
            }
            
            .wrapper {
                padding: 30px 25px;
            }
            
            .logo h1 {
                font-size: 2.2em;
            }
            
            .title {
                font-size: 1.8em;
            }
            
            .floating-books {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .wrapper {
                padding: 25px 20px;
            }
            
            .logo h1 {
                font-size: 1.8em;
            }
            
            .title {
                font-size: 1.6em;
            }
            
            .input-group input {
                padding: 14px 16px;
                font-size: 1em;
            }
            
            button[type="submit"] {
                padding: 14px;
                font-size: 1.1em;
            }
        }

        /* Error message styling */
        .error-message {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px solid #f5c6cb;
            display: none;
            font-weight: 600;
            text-align: center;
        }

        .error-message.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        /* Success message styling */
        .success-message {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 2px solid #c3e6cb;
            display: none;
            font-weight: 600;
            text-align: center;
        }

        .success-message.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }
    </style>
</head>
<body>
    <!-- Floating book icons -->
    <div class="floating-books book-1">📚</div>
    <div class="floating-books book-2">📖</div>
    <div class="floating-books book-3">📘</div>
    <div class="floating-books book-4">📗</div>

    <div class="login-container">
        <div class="logo">
            <h1>
                <span>📚</span>
                Prakasit & Putiwat
                <span>📚</span>
            </h1>
            <p>ร้านหนังสือออนไลน์</p>
        </div>
        
        <!-- Error/Success Message Area -->
        <div id="messageArea"></div>
        
        <div class="wrapper">
            <div class="inner-warpper">
                <h2 class="title">เข้าสู่ระบบ</h2>
                <form action="process_login.php" method="POST" id="loginForm">
                    <div class="input-group">
                        <label for="email_account">อีเมลผู้ใช้</label>
                        <input name="email_account" id="email_account" type="email" placeholder="กรอกอีเมลผู้ใช้" required>
                        <div class="input-icon">📧</div>
                    </div>
                    
                    <div class="input-group">
                        <label for="password_account">รหัสผ่าน</label>
                        <input name="password_account" id="password_account" type="password" placeholder="กรอกรหัสผ่าน" required>
                        <div class="input-icon">🔒</div>
                    </div>
                    
                    <div class="forgot-password">
                        <a href="forgot_password.php">ลืมรหัสผ่าน?</a>
                    </div>
                    
                    <button type="submit">
                        <span>🔑</span>
                        เข้าสู่ระบบ
                    </button>
                </form>
            </div>
            
            <div class="signup-wrapper">
                <a href="form_register.php">ยังไม่มีบัญชีผู้ใช้? <span class="text-primary">สร้างบัญชีใหม่</span></a>
            </div>
            
            <div class="back-home">
                <a href="index.php">
                    <span>←</span>
                    กลับไปหน้าหลัก
                </a>
            </div>
        </div>
    </div>

    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>
    <script>
        // Form validation
        $(document).ready(function() {
            $('#loginForm').submit(function(e) {
                e.preventDefault();
                
                // Clear previous messages
                $('#messageArea').empty();
                
                // Basic validation
                const email = $('#email_account').val();
                const password = $('#password_account').val();
                
                if (!email || !password) {
                    showMessage('กรุณากรอกข้อมูลให้ครบถ้วน', 'error');
                    return;
                }
                
                if (!isValidEmail(email)) {
                    showMessage('กรุณากรอกอีเมลให้ถูกต้อง', 'error');
                    return;
                }
                
                // If validation passes, submit the form
                this.submit();
            });
            
            // Add focus effects
            $('input').focus(function() {
                $(this).parent().addClass('focused');
            }).blur(function() {
                if ($(this).val() === '') {
                    $(this).parent().removeClass('focused');
                }
            });
            
            // Add typing effect to inputs
            $('input').on('input', function() {
                if ($(this).val().length > 0) {
                    $(this).addClass('has-value');
                } else {
                    $(this).removeClass('has-value');
                }
            });
        });
        
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function showMessage(text, type) {
            const messageClass = type === 'error' ? 'error-message' : 'success-message';
            const messageHtml = `<div class="${messageClass} show">${text}</div>`;
            $('#messageArea').html(messageHtml);
            
            // Auto remove message after 5 seconds
            setTimeout(() => {
                $('#messageArea').empty();
            }, 5000);
        }
        
        // Check for URL parameters to show messages
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const error = urlParams.get('error');
            const success = urlParams.get('success');
            
            if (error) {
                showMessage(decodeURIComponent(error), 'error');
            }
            
            if (success) {
                showMessage(decodeURIComponent(success), 'success');
            }
        });
    </script>
</body>
</html>