<p style='display:none;'>
<?php $id=$_GET['id'];
$update=$_POST['update']; include("../connection.php");
$save=$_POST['save'];
?>
</p>
<html>
<head>
    <title>แก้ไขข้อมูลหนังสือ</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <link type="text/css" rel="stylesheet" href="../css.css" />
    <script type="text/javascript">
        function show_pic() {
            document.myformid.action = 'php_upload.php';
            document.myformid.target = 'mypre';
            document.myformid.submit();
        }
        function submitdata() {
            document.getElementById("myformid").action = "";
            document.getElementById("myformid").target = "_self";
            document.getElementById("myformid").submit();
        }
    </script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        h1, h4 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }
        h1 {
            border-bottom: 3px solid #3498db;
            padding-bottom: 15px;
            display: inline-block;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: 1px solid #e1e8ed;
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
            font-weight: 600;
            color: #34495e;
        }
        .col-75 {
            flex: 0 0 75%;
            max-width: 75%;
        }
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="file"]:focus,
        select:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
            outline: none;
        }
        input[type="submit"],
        input[type="reset"],
        input[type="button"] {
            background: linear-gradient(to right, #3498db, #2980b9);
            color: white;
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(50, 50, 93, 0.11);
        }
        input[type="submit"]:hover {
            background: linear-gradient(to right, #2980b9, #1c6ea4);
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(50, 50, 93, 0.1);
        }
        input[type="reset"] {
            background: linear-gradient(to right, #e74c3c, #c0392b);
        }
        input[type="reset"]:hover {
            background: linear-gradient(to right, #c0392b, #a93226);
            transform: translateY(-2px);
        }
        input[type="button"] {
            background: linear-gradient(to right, #2ecc71, #27ae60);
        }
        input[type="button"]:hover {
            background: linear-gradient(to right, #27ae60, #219653);
            transform: translateY(-2px);
        }
        #mypic1 {
            margin-top: 20px;
            border: 3px dashed #bdc3c7;
            border-radius: 10px;
            padding: 15px;
            background: #f8f9fa;
            transition: border-color 0.3s;
        }
        #mypic1:hover {
            border-color: #3498db;
        }
        img {
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        img:hover {
            transform: scale(1.02);
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
        }
        .button-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 40px;
            padding-top: 25px;
            border-top: 2px solid #ecf0f1;
        }
        @media (max-width: 768px) {
            .col-25, .col-75 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            .col-25 {
                margin-bottom: 10px;
            }
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
<?php
if(isset($update)) {
    $book_ID = $_POST['book_ID'];
    $book_NAME = $_POST['book_NAME'];
    $book_price = $_POST['book_price'];
    $category_ID = $_POST['category_ID'];
    $book_img1 = $_POST['book_img1'];
    $book_img = $_FILES["book_img"];
    $dir = "../image/";
    $filedelete = "../tmp/*";
    $filetemp = "";
    
    if(!empty($book_img["size"])) {
        $pic = $dir.$book_img["name"];
        $savefile = "image/".$book_img["name"];
        $filetemp = $book_img["tmp_name"];
        copy($filetemp, $pic);
        $files = glob($filedelete);
        foreach($files as $file) {
            if(is_file($file)) unlink($file);
        }
    } else {
        $savefile = $book_img1;
    }
    
    $query = "update book set book_NAME='$book_NAME',book_price='$book_price',category_ID='$category_ID',book_img='$savefile' where book_ID='$book_ID'";
    $result = $conn->query($query);
    
    echo "<div class='success-message'>";
    echo "<h4>✅ แก้ไขข้อมูลลงฐานข้อมูลเรียบร้อยแล้ว</h4>";
    echo "</div>";
}
else {
    if(isset($id)) {
        $query = "Select * from book where book_ID='".$id."'";
        $result = $conn->query($query);
        if($data = $result->fetch_array()) {
            $book_ID = $data[0];
            $book_NAME = $data[1];
            $book_price = $data[2];
            $category_ID = $data[3];
            $book_img = $data[4];
        }
    }
?>
    <h1>📚 แก้ไขข้อมูลหนังสือ</h1>
    <div class="container">
        <form action="" method="post" enctype="multipart/form-data" name="myformid" target="_self" id="myformid">
            <div class="row">
                <div class="col-25">
                    <label for="book_ID">รหัสหนังสือ</label>
                </div>
                <div class="col-75">
                    <input type="text" id="book_ID" name="book_ID" placeholder="ป้อนรหัสหนังสือ" value="<?php echo $book_ID;?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-25">
                    <label for="book_NAME">ชื่อหนังสือ</label>
                </div>
                <div class="col-75">
                    <input type="text" id="book_NAME" name="book_NAME" placeholder="ป้อนชื่อหนังสือ" value="<?php echo $book_NAME;?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-25">
                    <label for="book_price">ราคา</label>
                </div>
                <div class="col-75">
                    <input type="number" id="book_price" name="book_price" placeholder="ป้อนราคา" value="<?php echo $book_price;?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-25">
                    <label for="category_ID">หมวดหมู่</label>
                </div>
                <div class="col-75">
                    <select name="category_ID">
                        <?php
                        $query = "Select category_ID, category_NAME from category";
                        $result = $conn->query($query);
                        while ($data = $result->fetch_array()) {
                            if($data['category_ID'] == $category_ID) {
                                echo "<option value='".$data['category_ID']."' selected>".$data['category_NAME']."</option>";
                            } else {
                                echo "<option value='".$data['category_ID']."'>".$data['category_NAME']."</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            
            <div class="row">
                <div class="col-25">
                    <label for="book_img">รูปภาพหนังสือ</label>
                </div>
                <div class="col-75">
                    <input type="file" name="book_img" id="book_img" size="60" onChange="show_pic();">
                    <input type="text" name="book_img1" size="60" value="<?php echo $book_img;?>" style="margin-top: 10px;">
                    <div id="mypic1" align="center">
                        <img src="../<?php echo $book_img;?>" alt="รูปภาพหนังสือ">
                    </div>
                    <iframe id="mypre" name="mypre" width="0" height="0" frameborder="0"></iframe>
                </div>
            </div>
            
            <div class="row button-container">
                <input type="submit" name="update" value="💾 แก้ไขข้อมูล" onClick="submitdata();">
                <input type="reset" name="clear" value="🗑️ เคลียร์ข้อมูล">
                <input type="button" name="button" value="← กลับไปหน้าแสดงผล" onClick="window.location.replace('category.php');">
            </div>
        </form>
    </div>
<?php
}
$conn->close();
?>
</body>
</html>