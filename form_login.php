<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Prakasit & Putiwat Book Store</title>
    <link rel="stylesheet" href="stylelogin.css">
    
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