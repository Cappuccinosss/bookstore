<p style="display:none;">
<?php  
include("../connection.php"); 
$book_NAME=$_POST['book_NAME'];
$book_price=$_POST['book_price'];
$category_ID=$_POST['category_ID'];
$book_img=$_FILES["book_img"];	
$save=$_POST['save'];
?>
</p>
<!DOCTYPE html>
<html lang="th">
<head>
    <title>เพิ่มข้อมูลหนังสือ - Prakasit & Putiwat Book Store</title>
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
        }

        /* Form Container */
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.15);
            padding: 40px;
            border: 3px solid var(--gold);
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
            padding: 12px 20px;
            border: 2px solid #E8D9C5;
            border-radius: 10px;
            font-size: 1.1em;
            background: white;
            color: #5D4037;
            font-weight: 500;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .form-input::placeholder {
            color: #B8A99A;
        }

        select.form-input {
            cursor: pointer;
        }

        /* File Input */
        input[type="file"] {
            padding: 10px;
            background: white;
        }

        /* Image Preview */
        #mypic1 {
            margin-top: 15px;
            border: 2px dashed var(--light-brown);
            border-radius: 10px;
            padding: 20px;
            background: rgba(245, 230, 211, 0.3);
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7A6855;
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
            min-width: 180px;
            justify-content: center;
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
        .success-message {
            background: linear-gradient(135deg, #d4efdf 0%, #a3e4c1 100%);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            border: 2px solid var(--success-green);
            margin: 30px auto;
            max-width: 600px;
        }

        .success-message h4 {
            color: #196F3D;
            font-size: 1.3em;
            font-weight: 600;
        }

        /* Label Styling */
        label {
            display: block;
            margin-bottom: 8px;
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
                padding: 10px 15px;
                font-size: 1em;
            }

            input[type="submit"],
            input[type="reset"],
            input[type="button"] {
                padding: 12px 20px;
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <?php
    $dir = "../image/";
    $filedelete = "tmp/*";
    $filetemp = "";
    
    if(isset($save)){
        if(!empty($book_img["size"])){
            $pic = $dir.$book_img["name"];   
            $savefile = "image/".$book_img["name"];
            $filetemp = $book_img["tmp_name"];
            copy($filetemp, $pic);
            $files = glob($filedelete); 
            foreach($files as $file){ 
                if(is_file($file))
                    unlink($file); 
            }
        }
        
        $query = "INSERT INTO book(book_NAME,book_price,category_ID,book_img) VALUES('$book_NAME','$book_price','$category_ID','$savefile');"; 
        $result = $conn->query($query);
        $conn->close();
        
        echo "<div class='success-message'>";
        echo "<h4>เพิ่มข้อมูลลงฐานข้อมูลเรียบร้อยแล้ว</h4>";
        echo "</div>";
        
    } else {
    ?>
    
    <div class="container">
        <h1>ฟอร์มป้อนข้อมูลหนังสือ</h1>
        
        <div class="form-container">
            <form action="" method="post" enctype="multipart/form-data" name="myformid" target="_self" id="myformid">
                <div class="row">
                    <div class="col-25">
                        <label for="book_NAME">ชื่อหนังสือ</label>
                    </div>
                    <div class="col-75">
                        <input type="text" 
                               id="book_NAME" 
                               name="book_NAME" 
                               class="form-input" 
                               placeholder="ป้อนชื่อหนังสือ"
                               value="">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-25">
                        <label for="book_price">ราคาหนังสือ</label>
                    </div>
                    <div class="col-75">
                        <input type="number" 
                               id="book_price" 
                               name="book_price" 
                               class="form-input" 
                               placeholder="ป้อนราคาหนังสือ"
                               value="">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-25">
                        <label for="category_ID">หมวดหมู่หนังสือ</label>
                    </div>
                    <div class="col-75">
                        <select name="category_ID" class="form-input">
                            <?php
                            $query = "SELECT category_ID, category_NAME FROM category";
                            $result = $conn->query($query);
                            while ($data = $result->fetch_array()) {
                                echo "<option value='".$data['category_ID']."'>".$data['category_NAME']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-25">
                        <label for="book_img">รูปหนังสือ</label>
                    </div>
                    <div class="col-75">
                        <input type="file" 
                               name="book_img" 
                               id="book_img" 
                               class="form-input" 
                               onChange="show_pic();">
                        <div id="mypic1" align="center">
                            รูปภาพจะปรากฏที่นี่หลังจากอัปโหลด
                        </div>
                        <iframe id="mypre" name="mypre" width="0" height="0" frameborder="0"></iframe>
                    </div>
                </div>
                
                <div class="button-group">
                    <input type="submit" name="save" value="บันทึกข้อมูล" onClick="submitdata();">
                    <input type="reset" name="clear" value="เคลียร์ข้อมูล">
                </div>
            </form>
        </div>
    </div>
    
    <?php
        $conn->close(); 
    }
    ?>
    
    <script>
        function show_pic(){
            document.myformid.action='php_upload.php';
            document.myformid.target='mypre';
            document.myformid.submit();
        }
        function submitdata(){
            document.getElementById("myformid").action="";
            document.getElementById("myformid").target="_self";
            document.getElementById("myformid").submit();
        }
    </script>
</body>
</html>