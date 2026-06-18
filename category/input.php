<p style="display:none">
<?php  
include("../connection.php"); 
$category_ID=$_GET['category_ID'];
$category_NAME=$_GET['category_NAME'];
$save=$_GET['save'];
?>
</p>
<!DOCTYPE html>
<html lang="th">
<head>
    <title>เพิ่มข้อมูลหมวดหมู่หนังสือ - Prakasit & Putiwat Book Store</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <link type="text/css" rel="stylesheet" href="../css.css" />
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

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        /* Header */
        h1 {
            text-align: center;
            color: var(--primary-brown);
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--gold);
            position: relative;
        }

        h1::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 3px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--gold) 100%);
        }

        /* Form Container */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.15);
            padding: 40px;
            border: 3px solid var(--gold);
            margin-bottom: 30px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 25px;
            align-items: center;
        }

        .col-25 {
            flex: 0 0 25%;
            max-width: 25%;
            padding-right: 15px;
            text-align: right;
            color: var(--primary-brown);
            font-weight: 600;
            font-size: 1.1em;
        }

        .col-75 {
            flex: 0 0 75%;
            max-width: 75%;
        }

        .form-input {
            width: 100%;
            padding: 14px 20px;
            border: 2px solid #E8D9C5;
            border-radius: 10px;
            font-size: 1.1em;
            background: white;
            color: #5D4037;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        }

        .form-input::placeholder {
            color: #B8A99A;
        }

        /* Button Styles */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #F0E6D6;
        }

        input[type="submit"],
        input[type="reset"],
        input[type="button"] {
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            min-width: 180px;
            justify-content: center;
            transition: all 0.3s ease;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            color: white;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, var(--secondary-brown) 0%, var(--primary-brown) 100%);
        }

        input[type="reset"] {
            background: rgba(139, 69, 19, 0.1);
            color: var(--primary-brown);
            border: 2px solid var(--light-brown);
        }

        input[type="reset"]:hover {
            background: rgba(139, 69, 19, 0.2);
        }

        input[type="button"] {
            background: rgba(212, 175, 55, 0.15);
            color: var(--primary-brown);
            border: 2px solid rgba(212, 175, 55, 0.3);
        }

        input[type="button"]:hover {
            background: rgba(212, 175, 55, 0.25);
        }

        /* Success Message */
        .success-container {
            background: linear-gradient(135deg, #d4efdf 0%, #a3e4c1 100%);
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
            border: 2px solid var(--success-green);
            text-align: center;
        }

        .success-container h4 {
            color: #196F3D;
            font-size: 1.3em;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .success-container a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .success-container a:hover {
            background: linear-gradient(135deg, var(--secondary-brown) 0%, var(--primary-brown) 100%);
        }

        /* Info Section */
        .info-section {
            background: rgba(210, 180, 140, 0.1);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid var(--primary-brown);
        }

        .info-section p {
            color: #5D4037;
            font-size: 1em;
            margin-bottom: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .form-container {
                padding: 30px 20px;
            }

            .col-25, .col-75 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .col-25 {
                text-align: left;
                margin-bottom: 10px;
                padding-right: 0;
            }

            .button-group {
                flex-direction: column;
                gap: 15px;
            }

            input[type="submit"],
            input[type="reset"],
            input[type="button"] {
                width: 100%;
                min-width: auto;
            }

            h1 {
                font-size: 1.8em;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .form-container {
                padding: 25px 15px;
            }

            h1 {
                font-size: 1.5em;
            }

            .form-input {
                padding: 12px 15px;
                font-size: 1em;
            }

            input[type="submit"],
            input[type="reset"],
            input[type="button"] {
                padding: 12px 20px;
                font-size: 1em;
            }
        }

        /* Label Styling */
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 1.05em;
        }

        /* Info Text */
        .info-text {
            color: #7A6855;
            font-size: 0.9em;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>เพิ่มข้อมูลหมวดหมู่หนังสือ</h1>
        
        <?php 
        if(isset($save)){
            $query = "INSERT INTO category(category_NAME) VALUES ('$category_NAME')";
            $result = $conn->query($query);
            $num_rows = mysqli_affected_rows($conn);
        ?>
        
        <div class="success-container">
            <h4>เพิ่มข้อมูลลงฐานข้อมูลเรียบร้อยแล้ว จำนวน <?php echo $num_rows; ?> เรคคอร์ด</h4>
        </div>
        
        <?php } else { ?>
        
        <div class="form-container">
            <div class="info-section">
                <p><strong>คำแนะนำ:</strong> กรอกชื่อหมวดหมู่หนังสือ เช่น นิยาย, การ์ตูน, วิทยาศาสตร์</p>
                <p><strong>หมายเหตุ:</strong> ชื่อหมวดหมู่ต้องไม่ซ้ำกับที่มีอยู่แล้วในระบบ</p>
            </div>
            
            <form action="" method="get">
                <div class="row">
                    <div class="col-25">
                        <label for="category_NAME">ชื่อหมวดหมู่</label>
                    </div>
                    <div class="col-75">
                        <input type="text" 
                               id="category_NAME" 
                               name="category_NAME" 
                               class="form-input" 
                               placeholder="ป้อนชื่อหมวดหมู่ เช่น นิยาย, การ์ตูน, วิทยาศาสตร์"
                               value="<?php echo isset($category_NAME) ? htmlspecialchars($category_NAME) : ''; ?>">
                        <div class="info-text">
                            <i class="fas fa-info-circle"></i>
                            กรุณากรอกชื่อหมวดหมู่ให้ชัดเจน
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="save" value="1">
                
                <div class="button-group">
                    <input type="submit" name="save" value="บันทึกข้อมูล">
                    <input type="reset" name="clear" value="เคลียร์ข้อมูล">
                    <input type="button" name="button" value="กลับไปหน้าแสดงผล" onClick="window.location.replace('category.php');">
                </div>
            </form>
        </div>
        
        <?php } ?>
    </div>
</body>
</html>