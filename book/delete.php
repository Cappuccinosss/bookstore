<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลบหนังสือ - Prakasit & Putiwat Book Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-brown: #8B4513;
            --secondary-brown: #A0522D;
            --light-brown: #D2B48C;
            --cream: #F5E6D3;
            --gold: #D4AF37;
            --success-green: #27ae60;
            --error-red: #e74c3c;
            --warning-orange: #f39c12;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Sarabun', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #F5E6D3 0%, #D2B48C 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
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
                radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.1) 0%, transparent 50%);
            z-index: -1;
        }

        .result-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(139, 69, 19, 0.25);
            padding: 50px;
            border: 3px solid var(--gold);
            max-width: 600px;
            width: 100%;
            text-align: center;
            position: relative;
        }

        .result-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            border-radius: 20px 20px 0 0;
        }

        .result-icon {
            font-size: 5em;
            margin-bottom: 25px;
            display: block;
        }

        .result-title {
            color: var(--primary-brown);
            font-size: 2em;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 1px 1px 3px rgba(139, 69, 19, 0.1);
        }

        .result-message {
            font-size: 1.3em;
            color: #5D4037;
            margin-bottom: 30px;
            line-height: 1.6;
            padding: 0 20px;
        }

        .result-message strong {
            color: var(--primary-brown);
        }

        .book-info {
            background: rgba(245, 230, 211, 0.5);
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
            border-left: 4px solid var(--light-brown);
            text-align: left;
        }

        .info-row {
            display: flex;
            margin-bottom: 15px;
            align-items: center;
        }

        .info-label {
            flex: 0 0 120px;
            color: var(--primary-brown);
            font-weight: 600;
            font-size: 1.1em;
        }

        .info-value {
            flex: 1;
            color: #5D4037;
            font-size: 1.1em;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #F0E6D6;
        }

        .btn {
            padding: 14px 35px;
            border: none;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            min-width: 180px;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--secondary-brown) 0%, var(--primary-brown) 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 69, 19, 0.3);
        }

        .btn-back {
            background: rgba(212, 175, 55, 0.15);
            color: var(--primary-brown);
            border: 2px solid rgba(212, 175, 55, 0.3);
        }

        .btn-back:hover {
            background: rgba(212, 175, 55, 0.25);
            transform: translateY(-3px);
        }

        .success {
            color: var(--success-green);
        }

        .error {
            color: var(--error-red);
        }

        @media (max-width: 768px) {
            .result-container {
                padding: 30px 20px;
                margin: 20px;
            }

            .result-icon {
                font-size: 4em;
            }

            .result-title {
                font-size: 1.6em;
            }

            .result-message {
                font-size: 1.1em;
                padding: 0 10px;
            }

            .book-info {
                padding: 20px 15px;
            }

            .info-row {
                flex-direction: column;
                align-items: flex-start;
                margin-bottom: 12px;
            }

            .info-label {
                flex: none;
                margin-bottom: 5px;
                font-size: 1em;
            }

            .info-value {
                flex: none;
                font-size: 1em;
            }

            .button-group {
                flex-direction: column;
                gap: 15px;
            }

            .btn {
                width: 100%;
                min-width: auto;
                padding: 12px 25px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .result-container {
                padding: 25px 15px;
            }

            .result-title {
                font-size: 1.4em;
            }

            .result-message {
                font-size: 1em;
            }

            .info-label {
                font-size: 0.9em;
            }

            .info-value {
                font-size: 0.9em;
            }
        }

        .price-tag {
            color: var(--secondary-brown);
            font-weight: 700;
            background: rgba(212, 175, 55, 0.1);
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
    </style>
</head>
<body>
    <?php
    include("../connection.php");

    $id = $_GET['id'];

    // ค้นหาข้อมูลหนังสือก่อนลบ
    $sql = "SELECT * FROM book WHERE book_ID = '$id'";
    $result = $conn->query($sql);

    if ($data = $result->fetch_array()) {
        $book_ID     = $data["book_ID"];
        $book_NAME   = $data["book_NAME"];
        $book_price  = $data["book_price"];
        $category_ID = $data["category_ID"];
        $book_img    = $data["book_img"];

        // หาชื่อหมวดหมู่
        $cat_sql = "SELECT category_NAME FROM category WHERE category_ID = '$category_ID'";
        $cat_result = $conn->query($cat_sql);
        $cat_data = $cat_result->fetch_array();
        $category_NAME = $cat_data ? $cat_data['category_NAME'] : 'ไม่ระบุ';
        
        // ลบข้อมูลหนังสือ
        $delete = "DELETE FROM book WHERE book_ID = '$book_ID'";
        $conn->query($delete);

        // (ถ้ามีไฟล์รูปและต้องการลบรูปออกด้วย)
        if (!empty($book_img) && file_exists("../".$book_img)) {
            unlink("../".$book_img);
        }
    ?>
    
    <div class="result-container">
        <i class="result-icon success fas fa-check-circle"></i>
        <h1 class="result-title">ลบหนังสือสำเร็จ</h1>
        
        <div class="result-message">
            ลบหนังสือออกจากระบบเรียบร้อยแล้ว
        </div>
        
        <div class="book-info">
            <div class="info-row">
                <div class="info-label">รหัสหนังสือ:</div>
                <div class="info-value">#<?php echo $book_ID; ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">ชื่อหนังสือ:</div>
                <div class="info-value"><?php echo htmlspecialchars($book_NAME); ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">ราคา:</div>
                <div class="info-value">
                    <span class="price-tag">฿<?php echo number_format($book_price, 2); ?></span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">หมวดหมู่:</div>
                <div class="info-value"><?php echo htmlspecialchars($category_NAME); ?></div>
            </div>
            <?php if(!empty($book_img)): ?>
            <div class="info-row">
                <div class="info-label">รูปภาพ:</div>
                <div class="info-value">
                    <i class="fas fa-image" style="color: var(--light-brown); margin-right: 5px;"></i>
                    ถูกลบออกจากระบบแล้ว
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php } else { ?>
        
        <div class="result-container">
            <i class="result-icon error fas fa-exclamation-triangle"></i>
            <h1 class="result-title">ไม่พบข้อมูลหนังสือ</h1>
            
            <div class="result-message">
                ไม่พบข้อมูลหนังสือที่ต้องการลบ<br>
                อาจถูกลบไปแล้วหรือเกิดข้อผิดพลาด
            </div>
            
        <?php } ?>
        
        <div class="button-group">
            <a href="book.php" class="btn btn-primary">
                <i class="fas fa-list"></i>
                กลับไปหน้าแสดงผลหนังสือ
            </a>
            <a href="javascript:history.back()" class="btn btn-back">
                <i class="fas fa-arrow-left"></i>
                กลับไปหน้าก่อนหน้า
            </a>
        </div>
    </div>
    
    <?php
    $conn->close();
    ?>
</body>
</html>