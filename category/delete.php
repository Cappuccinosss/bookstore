<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ลบหมวดหมู่หนังสือ - Prakasit & Putiwat Book Store</title>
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

        .warning {
            color: var(--warning-orange);
        }

        .category-info {
            background: rgba(245, 230, 211, 0.5);
            padding: 20px;
            border-radius: 15px;
            margin: 25px 0;
            border-left: 4px solid var(--light-brown);
        }

        .category-info p {
            color: #5D4037;
            font-size: 1.1em;
            margin-bottom: 10px;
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
        }
    </style>
</head>
<body>
    <?php
    include("../connection.php");
    $id=$_GET['id'];
    //ค้นหาข้อมูลในตาราง Category 
    $sql="Select * from category where category_ID='".$id."'";
    $result=$conn->query($sql);
    if($data=$result->fetch_array()){
        $category_ID=$data[0];
        $category_NAME=$data[1];
    }
    //ค้นหาหนังสือที่มี Category เท่ากับ $id หรือไม่ ถ้ามีจะไม่ให้ทำการลบข้อมูล
    $query="Select * from book where category_ID='$id'";
    $result=$conn->query($query);
    $num_rows = mysqli_num_rows($result);
    //หาก num_rows=0 แสดงว่าไม่พบข้อมูลหนังสือตาม category_ID ลบข้อมูลได้
    //หาก num_rows>0 แสดงว่าพบข้อมูลหนังสือตาม category_ID ไม่สามารถลบข้อมูลได้
    ?>
    
    <div class="result-container">
        <?php if($num_rows==0): 
        $query = "delete from category where category_ID='$id'";	
        $result=$conn->query($query);
        $conn->close();
        ?>
        
        <i class="result-icon success fas fa-check-circle"></i>
        <h1 class="result-title">ลบข้อมูลสำเร็จ</h1>
        
        <div class="category-info">
            <p><strong>รหัสหมวดหมู่:</strong> #<?php echo $category_ID; ?></p>
            <p><strong>ชื่อหมวดหมู่:</strong> <?php echo htmlspecialchars($category_NAME); ?></p>
        </div>
        
        <div class="result-message">
            ลบข้อมูลหมวดหมู่หนังสือเรียบร้อยแล้ว
        </div>
        
        <?php else: ?>
        
        <i class="result-icon error fas fa-exclamation-triangle"></i>
        <h1 class="result-title">ไม่สามารถลบข้อมูลได้</h1>
        
        <div class="category-info">
            <p><strong>รหัสหมวดหมู่:</strong> #<?php echo $category_ID; ?></p>
            <p><strong>ชื่อหมวดหมู่:</strong> <?php echo htmlspecialchars($category_NAME); ?></p>
        </div>
        
        <div class="result-message">
            มีหนังสือในหมวดหมู่ <strong>"<?php echo htmlspecialchars($category_NAME); ?>"</strong><br>
            ไม่สามารถลบหมวดหมู่นี้ได้
        </div>
        
        <?php endif; ?>
        
        <div class="button-group">
            <a href="category.php" class="btn btn-primary">
                <i class="fas fa-list"></i>
                กลับไปหน้าแสดงผลหมวดหมู่
            </a>
            <a href="javascript:history.back()" class="btn btn-back">
                <i class="fas fa-arrow-left"></i>
                กลับไปหน้าก่อนหน้า
            </a>
        </div>
    </div>
</body>
</html>