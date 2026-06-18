<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลระบบ - Prakasit & Putiwat Book Store</title>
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
            padding: 20px;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
            overflow: hidden;
        }

        .admin-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 30px 40px;
            text-align: center;
            border-bottom: 5px solid #D4AF37;
            position: relative;
        }

        .admin-header h1 {
            font-size: 2.8em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .admin-header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .user-info {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9em;
            backdrop-filter: blur(10px);
        }

        .logout-btn {
            display: inline-block;
            margin-left: 10px;
            padding: 5px 15px;
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 15px;
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            transform: scale(1.05);
        }

        .admin-nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            padding: 40px;
            background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
        }

        .nav-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid #D7CCC8;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            position: relative;
            overflow: hidden;
        }

        .nav-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: #8B4513;
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.3);
        }

        .nav-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .nav-card:hover::before {
            left: 100%;
        }

        .nav-icon {
            font-size: 3.5em;
            margin-bottom: 15px;
            color: #8B4513;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-title {
            color: #5D4037;
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .nav-description {
            color: #666;
            font-size: 1em;
            line-height: 1.5;
        }

        .nav-link {
            text-decoration: none;
            color: inherit;
            display: block;
            width: 100%;
            height: 100%;
        }

        .nav-link:hover {
            text-decoration: none;
        }

        .admin-content {
            padding: 20px 40px 40px;
            background: white;
        }

        .content-frame {
            width: 100%;
            height: 700px;
            border: 2px solid #D7CCC8;
            border-radius: 15px;
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .content-frame:hover {
            border-color: #8B4513;
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.2);
        }

        .admin-footer {
            background: linear-gradient(135deg, #5D4037 0%, #3E2723 100%);
            color: white;
            padding: 20px;
            text-align: center;
            border-top: 3px solid #D4AF37;
        }

        .footer-text {
            opacity: 0.8;
            font-size: 0.9em;
        }

        @media (max-width: 768px) {
            .admin-header {
                padding: 20px;
            }
            
            .admin-header h1 {
                font-size: 2em;
                flex-direction: column;
                gap: 10px;
            }
            
            .user-info {
                position: static;
                margin-top: 15px;
                display: inline-block;
            }
            
            .admin-nav {
                grid-template-columns: 1fr;
                padding: 20px;
                gap: 15px;
            }
            
            .nav-card {
                padding: 20px;
            }
            
            .admin-content {
                padding: 20px;
            }
            
            .content-frame {
                height: 500px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>
                <span>⚙️</span>
                ระบบจัดการหลังบ้าน
                <span>⚙️</span>
            </h1>
            <p>Prakasit & Putiwat Book Store - Admin Dashboard</p>
            
            <div class="user-info">
                ผู้ดูแลระบบ | 
                <a href="form_login.php" class="logout-btn">ออกจากระบบ</a>
            </div>
        </div>
        
        <div class="admin-nav">
            <a href="category/category.php" target="content" class="nav-link">
                <div class="nav-card">
                    <div class="nav-icon">📚</div>
                    <div class="nav-title">จัดการหมวดหมู่หนังสือ</div>
                    <div class="nav-description">เพิ่ม ลบ แก้ไข หมวดหมู่หนังสือต่างๆ ในร้านค้า</div>
                </div>
            </a>
            
            <a href="book/book.php" target="content" class="nav-link">
                <div class="nav-card">
                    <div class="nav-icon">📖</div>
                    <div class="nav-title">จัดการข้อมูลหนังสือ</div>
                    <div class="nav-description">จัดการรายการหนังสือทั้งหมดที่จำหน่ายในร้านค้า</div>
                </div>
            </a>
            
            <a href="showorderall.php" target="content" class="nav-link">
                <div class="nav-card">
                    <div class="nav-icon">🛒</div>
                    <div class="nav-title">แสดงรายการสั่งซื้อ</div>
                    <div class="nav-description">ดูและจัดการรายการสั่งซื้อหนังสือทั้งหมดจากลูกค้า</div>
                </div>
            </a>
            
            <a href="category/input.php" target="content" class="nav-link">
                <div class="nav-card">
                    <div class="nav-icon">➕</div>
                    <div class="nav-title">เพิ่มหมวดหมู่หนังสือ</div>
                    <div class="nav-description">เพิ่มหมวดหมู่หนังสือใหม่เข้าสู่ระบบร้านค้า</div>
                </div>
            </a>
            
            <a href="book/input.php" target="content" class="nav-link">
                <div class="nav-card">
                    <div class="nav-icon">📗</div>
                    <div class="nav-title">เพิ่มข้อมูลหนังสือ</div>
                    <div class="nav-description">เพิ่มหนังสือเล่มใหม่เข้าสู่ระบบร้านค้า</div>
                </div>
            </a>
        </div>
        
        <div class="admin-content">
            <iframe name="content" class="content-frame" src="category/category.php" frameborder="0"></iframe>
        </div>
        
        <div class="admin-footer">
            <div class="footer-text">
                © 2023 Prakasit & Putiwat Book Store - All Rights Reserved
            </div>
        </div>
    </div>
    
    <script>
        // ทำให้ iframe ทำงานได้ถูกต้อง
        document.addEventListener('DOMContentLoaded', function() {
            const iframe = document.querySelector('.content-frame');
            
            // ตั้งค่า iframe ให้โหลดหน้าแรก
            iframe.onload = function() {
                // ตรวจสอบว่า iframe โหลดเสร็จแล้ว
                console.log('iframe loaded');
            };
            
            // ป้องกันปัญหา when clicking links in iframe
            const links = document.querySelectorAll('.nav-link');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    // ให้ iframe โหลดหน้าที่เลือก
                    setTimeout(() => {
                        iframe.src = this.href;
                        e.preventDefault();
                    }, 100);
                });
            });
        });
    </script>
</body>
</html>