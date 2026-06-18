<!DOCTYPE html>
<html lang="th">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกรายการสั่งซื้อ - Prakasit & Putiwat Book Store</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
            overflow: hidden;
            padding: 30px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #8B4513;
            position: relative;
        }

        .header h2 {
            color: #8B4513;
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.1);
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            border-radius: 3px;
        }

        .content-wrapper {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .form-section {
            flex: 1;
            min-width: 300px;
        }

        .books-preview-section {
            flex: 1;
            min-width: 300px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #5D4037;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="number"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #D7CCC8;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #FFF8E1;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.2);
            background: white;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #A1887F;
        }

        .shipping-methods,
        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 10px;
        }

        .shipping-option,
        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px;
            background: #FFF8E1;
            border-radius: 10px;
            border: 2px solid #D7CCC8;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .shipping-option:hover,
        .payment-option:hover {
            border-color: #8B4513;
            background: #FFECB3;
        }

        .shipping-option input[type="radio"],
        .payment-option input[type="radio"] {
            width: 20px;
            height: 20px;
            accent-color: #8B4513;
        }

        .shipping-option label,
        .payment-option label {
            margin: 0;
            font-weight: 500;
            color: #5D4037;
            cursor: pointer;
            flex: 1;
        }

        .payment-icon {
            font-size: 1.5em;
            margin-right: 10px;
            width: 30px;
            text-align: center;
        }

        .payment-details {
            margin-top: 15px;
            padding: 15px;
            background: #FFF8E1;
            border-radius: 10px;
            border: 2px solid #D7CCC8;
            display: none;
        }

        .payment-details.active {
            display: block;
        }

        /* สไตล์สำหรับหนังสือที่เลือกซื้อ */
        .selected-books-container {
            background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
            border-radius: 15px;
            padding: 25px;
            border: 2px solid #D7CCC8;
            height: 100%;
        }

        .selected-books-container h3 {
            color: #8B4513;
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8em;
            padding-bottom: 10px;
            border-bottom: 2px solid #8B4513;
        }

        .books-list {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .book-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .book-item img {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #D7CCC8;
        }

        .book-info {
            flex: 1;
        }

        .book-title {
            color: #5D4037;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 1.1em;
            line-height: 1.3;
        }

        .book-price {
            color: #8B4513;
            font-weight: bold;
            font-size: 1.2em;
            margin-bottom: 10px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .quantity-control label {
            color: #5D4037;
            font-weight: 500;
            font-size: 0.9em;
        }

        .quantity-control input[type="number"] {
            width: 70px;
            padding: 8px;
            border: 2px solid #D7CCC8;
            border-radius: 5px;
            text-align: center;
            background: white;
            font-size: 0.9em;
        }

        .quantity-control input[type="number"]:focus {
            border-color: #8B4513;
            outline: none;
        }

        .total-section {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 2px solid #D7CCC8;
        }

        .total-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .total-amount {
            font-weight: bold;
            color: #8B4513;
            font-size: 1.3em;
        }

        .submit-btn {
            display: block;
            width: 100%;
            max-width: 300px;
            margin: 40px auto 0;
            padding: 16px 40px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.4);
        }

        .submit-btn:hover {
            background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.6);
        }

        .submit-btn:disabled {
            background: #cccccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .success-message {
            text-align: center;
            padding: 40px;
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            border-radius: 15px;
            margin: 30px 0;
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.4);
        }

        .success-message h4 {
            font-size: 1.8em;
            margin-bottom: 20px;
        }

        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.4);
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(33, 150, 243, 0.6);
        }

        .empty-cart {
            text-align: center;
            padding: 40px;
            color: #666;
            background: white;
            border-radius: 10px;
            border: 2px dashed #D7CCC8;
        }

        .empty-cart h3 {
            color: #8B4513;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }
            
            .content-wrapper {
                flex-direction: column;
            }
            
            .books-preview-section {
                order: -1;
            }
            
            .book-item {
                flex-direction: column;
                text-align: center;
                align-items: center;
            }
            
            .book-item img {
                width: 120px;
                height: 170px;
            }
            
            .books-list {
                max-height: 400px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>สั่งซื้อหนังสือ</h2>
            <p style="color: #666; font-size: 1.1em;">กรุณากรอกข้อมูลเพื่อทำการสั่งซื้อหนังสือ</p>
        </div>
        
        <?php
        // เริ่ม PHP สำหรับดึงข้อมูล
        error_reporting(E_ALL & ~E_NOTICE); // ปิดการแจ้งเตือน notice
        
        $chk = isset($_GET['chk']) ? $_GET['chk'] : array();
        include("connection.php");
        $save = isset($_GET['save']) ? $_GET['save'] : '';
        
        // ตรวจสอบว่า $chk เป็น array
        if (!is_array($chk) && !empty($chk)) {
            $chk = explode(',', $chk);
        }
        
        // ข้อมูลวิธีการจัดส่ง
        $post = array("ไปรษณีย์ไทย", "Kerry Express", "J&T Express", "รับที่ร้าน");
        
        // ข้อมูลวิธีการชำระเงิน
        $payment_methods = array(
            "credit_card" => array("name" => "💳 บัตรเครดิต/เดบิต", "icon" => "💳"),
            "bank_transfer" => array("name" => "🏦 โอนเงินผ่านธนาคาร", "icon" => "🏦"),
            "qr_payment" => array("name" => "📱 QR Payment", "icon" => "📱"),
            "counter_service" => array("name" => "🏪 เคาน์เตอร์เซอร์วิส", "icon" => "🏪"),
            "cash_on_delivery" => array("name" => "📦 ชำระเงินปลายทาง", "icon" => "📦")
        );
        
        if(empty($chk) && !isset($save)) {
            echo '<div class="empty-cart">
                <h3>🛒 ตะกร้าสินค้าว่างเปล่า</h3>
                <p>คุณยังไม่ได้เลือกหนังสือสำหรับสั่งซื้อ</p>
                <a href="index.php" class="back-btn">← กลับไปเลือกหนังสือ</a>
            </div>';
        } else {
        ?>
        
        <form name="orderbook" method="GET" action="">
            <?php 
            // สร้าง hidden input สำหรับแต่ละ book ID
            if(is_array($chk) && !empty($chk)) {
                foreach($chk as $bookId) {
                    echo '<input type="hidden" name="chk[]" value="' . htmlspecialchars($bookId) . '">';
                }
            }
            ?>
            
            <div class="content-wrapper">
                <div class="form-section">
                    <div class="form-group">
                        <label for="customer_NAME">📛 ชื่อลูกค้า</label>
                        <input type="text" id="customer_NAME" name="customer_NAME" size="25" placeholder="กรุณากรอกชื่อ-สกุล" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_TEL">📞 เบอร์โทรศัพท์</label>
                        <input type="text" id="customer_TEL" name="customer_TEL" size="25" placeholder="กรุณากรอกเบอร์โทรศัพท์" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_email">📧 อีเมล์</label>
                        <input type="email" id="customer_email" name="customer_email" size="25" placeholder="กรุณากรอกอีเมล์" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_ADD">🏠 ที่อยู่สำหรับจัดส่ง</label>
                        <textarea id="customer_ADD" name="customer_ADD" cols="50" rows="5" placeholder="กรุณากรอกที่อยู่สำหรับจัดส่ง" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>🚚 วิธีการจัดส่ง</label>
                        <div class="shipping-methods">
                            <?php
                            for($i = 0; $i < count($post); $i++) {
                                echo '<div class="shipping-option">';
                                echo '<input type="radio" id="post'.$i.'" name="post_type" value="'.$i.'" '.($i==0?'checked':'').'>';
                                echo '<label for="post'.$i.'">'.$post[$i].'</label>';
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- เพิ่มส่วนวิธีการชำระเงิน -->
                    <div class="form-group">
                        <label>💰 วิธีการชำระเงิน</label>
                        <div class="payment-methods">
                            <?php
                            $payment_index = 0;
                            foreach($payment_methods as $key => $method) {
                                echo '<div class="payment-option">';
                                echo '<input type="radio" id="payment_'.$key.'" name="payment_method" value="'.$key.'" '.($payment_index==0?'checked':'').' data-payment-type="'.$key.'">';
                                echo '<span class="payment-icon">'.$method['icon'].'</span>';
                                echo '<label for="payment_'.$key.'">'.$method['name'].'</label>';
                                echo '</div>';
                                $payment_index++;
                            }
                            ?>
                        </div>
                        
                        <!-- รายละเอียดเพิ่มเติมสำหรับแต่ละวิธีชำระเงิน -->
                        <div id="payment_details">
                            <!-- สำหรับบัตรเครดิต -->
                            <div class="payment-details" id="credit_card_details">
                                <h4>ข้อมูลบัตรเครดิต/เดบิต</h4>
                                <div class="form-group">
                                    <label for="card_number">หมายเลขบัตร</label>
                                    <input type="text" id="card_number" name="card_number" placeholder="xxxx-xxxx-xxxx-xxxx" maxlength="19">
                                </div>
                                <div class="form-group">
                                    <label for="card_expiry">วันหมดอายุ</label>
                                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="form-group">
                                    <label for="card_cvv">CVV</label>
                                    <input type="text" id="card_cvv" name="card_cvv" placeholder="123" maxlength="3">
                                </div>
                            </div>
                            
                            <!-- สำหรับโอนเงินผ่านธนาคาร -->
                            <div class="payment-details" id="bank_transfer_details">
                                <h4>ข้อมูลสำหรับโอนเงิน</h4>
                                <p><strong>ธนาคาร: กสิกรไทย</strong></p>
                                <p><strong>ชื่อบัญชี: ร้านหนังสือ Prakasit & Putiwat</strong></p>
                                <p><strong>เลขที่บัญชี: 123-4-56789-0</strong></p>
                                <p>กรุณาโอนเงินภายใน 24 ชั่วโมง และเก็บหลักฐานการโอนเงินเพื่อยืนยันการชำระเงิน</p>
                            </div>
                            
                            <!-- สำหรับ QR Payment -->
                            <div class="payment-details" id="qr_payment_details">
                                <h4>สแกน QR Code เพื่อชำระเงิน</h4>
                                <p>กรุณาใช้แอปพลิเคชันธนาคารหรือแอปพลิเคชันชำระเงินเพื่อสแกน QR Code ด้านล่าง</p>
                                <div style="text-align: center; margin: 15px 0;">
                                    <!-- QR Code -->
                                    <div style="width: 200px; height: 200px; background: #ddd; margin: 0 auto; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                                        <img src="image\qrpromptpay.jpg" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                                    </div>
                                </div>
                                <p><strong>รหัสอ้างอิง:</strong> ORDER-<?php echo time(); ?></p>
                            </div>
                            
                            <!-- สำหรับเคาน์เตอร์เซอร์วิส -->
                            <div class="payment-details" id="counter_service_details">
                                <h4>ชำระเงินผ่านเคาน์เตอร์เซอร์วิส</h4>
                                <p>คุณสามารถชำระเงินผ่านเคาน์เตอร์เซอร์วิสต่างๆ ดังนี้:</p>
                                <ul style="padding-left: 20px; margin-top: 10px;">
                                    <li>7-Eleven</li>
                                    <li>Family Mart</li>
                                    <li>True Money</li>
                                    <li>Counter Service</li>
                                </ul>
                                <p>รหัสการชำระเงิน: <strong>CS-<?php echo time(); ?></strong></p>
                                <p>กรุณาชำระเงินภายใน 48 ชั่วโมง</p>
                            </div>
                            
                            <!-- สำหรับชำระเงินปลายทาง -->
                            <div class="payment-details" id="cash_on_delivery_details">
                                <h4>ชำระเงินปลายทาง</h4>
                                <p>คุณสามารถชำระเงินเป็นเงินสดเมื่อได้รับสินค้า</p>
                                <p><strong>หมายเหตุ:</strong> ค่าธรรมเนียมเพิ่มเติม 20 บาทสำหรับการชำระเงินปลายทาง</p>
                                <p>ผู้จัดส่งจะแจ้งยอดรวมให้ทราบก่อนทำการจัดส่ง</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- แสดงหนังสือที่เลือกซื้อแทนรูปภาพ -->
                <div class="books-preview-section">
                    <div class="selected-books-container">
                        <h3>📚 หนังสือที่เลือกซื้อ</h3>
                        <div class="books-list">
                            <?php
                            $totalPrice = 0;
                            if(is_array($chk) && !empty($chk)) {
                                foreach($chk as $bookId) {
                                    $query = "SELECT book_ID, book_NAME, book_price, book_img FROM book WHERE book_ID = " . intval($bookId);
                                    $result = $conn->query($query);
                                    
                                    if($data = $result->fetch_array()) {
                                        $book_ID = $data[0];
                                        $book_NAME = $data[1];
                                        $book_price = $data[2];
                                        $book_img = $data[3];
                                        $totalPrice += $book_price;
                                        
                                        echo '<div class="book-item" data-book-id="' . $book_ID . '">';
                                        echo '<img src="' . $book_img . '" alt="' . $book_NAME . '">';
                                        echo '<div class="book-info">';
                                        echo '<div class="book-title">' . $book_NAME . '</div>';
                                        echo '<div class="book-price" data-price="' . $book_price . '">' . number_format($book_price) . ' บาท/เล่ม</div>';
                                        echo '<div class="quantity-control">';
                                        echo '<input type="hidden" name="bookprice[' . $bookId . ']" value="' . $book_price . '" class="book-price-input">';
                                        echo '<label for="book_' . $bookId . '">จำนวน:</label>';
                                        echo '<input type="number" id="book_' . $bookId . '" name="book_ID[' . $bookId . ']" min="1" max="20" value="1" class="quantity-input" data-book-id="' . $bookId . '" data-unit-price="' . $book_price . '">';
                                        echo '<span>เล่ม</span>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                }
                            }
                            ?>
                        </div>
                        
                        <div class="total-section">
                            <div class="total-item">
                                <span>จำนวนหนังสือทั้งหมด:</span>
                                <span id="totalItems"><?php echo is_array($chk) ? count($chk) : 0; ?> เล่ม</span>
                            </div>
                            <div class="total-item">
                                <span>ยอดรวม:</span>
                                <span class="total-amount" id="totalAmount"><?php echo number_format($totalPrice); ?> บาท</span>
                            </div>
                            <p style="color: #666; font-size: 0.9em; margin-top: 10px; text-align: center;">
                                *ราคานี้ยังไม่รวมค่าจัดส่ง
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" name="save" value="บันทึกการสั่งซื้อ" class="submit-btn" id="submitOrder">
                ✅ บันทึกการสั่งซื้อ
            </button>
        </form>
        
        <?php } ?>
        
        <?php
        if(isset($save)) {
            // ตรวจสอบว่ามีข้อมูลที่จำเป็นหรือไม่
            if(!isset($_GET['customer_NAME']) || !isset($_GET['book_ID']) || !is_array($_GET['book_ID'])) {
                echo '<div class="success-message" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);">';
                echo '<h4>⚠️</h4>';
                echo '<p>กรุณากรอกข้อมูลให้ครบถ้วนและเลือกหนังสือก่อนทำการสั่งซื้อ</p>';
                echo '<a href="index.php" class="back-btn">← กลับไปเลือกหนังสือ</a>';
                echo '</div>';
            } else {
                $order_ID = time();
                $customer_NAME = isset($_GET['customer_NAME']) ? $_GET['customer_NAME'] : '';
                $customer_TEL = isset($_GET['customer_TEL']) ? $_GET['customer_TEL'] : '';
                $customer_email = isset($_GET['customer_email']) ? $_GET['customer_email'] : '';
                $customer_ADD = isset($_GET['customer_ADD']) ? $_GET['customer_ADD'] : '';
                $post_type = isset($_GET['post_type']) ? $_GET['post_type'] : 0;
                $payment_method = isset($_GET['payment_method']) ? $_GET['payment_method'] : 'bank_transfer';
                $bookprice = isset($_GET['bookprice']) ? $_GET['bookprice'] : array();
                $book_ID = isset($_GET['book_ID']) ? $_GET['book_ID'] : array();
                $total = 0;
                
                // ตรวจสอบว่า $book_ID เป็น array
                if(is_array($book_ID)) {
                    foreach ($book_ID as $k => $v) {
                        if(isset($bookprice[$k])) {
                            $query = "INSERT INTO order_detail(order_ID, book_ID, book_price, quantity) VALUES('$order_ID', '$k', '$bookprice[$k]', '$v');";
                            $result = $conn->query($query);
                            $total += $bookprice[$k] * $v;
                        }
                    }
                }
                
                // เพิ่มคอลัมน์ payment_method ใน query
                $queryorder = "INSERT INTO `bookshop`.`_order`(order_ID, customer_NAME, customer_TEL, customer_email, customer_ADD, post_type, payment_method, order_total) 
                              VALUES ('$order_ID', '$customer_NAME', '$customer_TEL', '$customer_email', '$customer_ADD', '$post_type', '$payment_method', '$total');";
                $resultorder = $conn->query($queryorder);
                
                echo '<div class="success-message">';
                echo '<h4>✅ บันทึกข้อมูลการสั่งซื้อเรียบร้อยแล้ว!</h4>';
                echo '<p>รหัสการสั่งซื้อของคุณ: <strong>' . $order_ID . '</strong></p>';
                echo '<p>จำนวนหนังสือ: <strong>' . (is_array($book_ID) ? count($book_ID) : 0) . ' เล่ม</strong></p>';
                echo '<p>ยอดรวมทั้งหมด: <strong>' . number_format($total, 2) . ' บาท</strong></p>';
                echo '<p>วิธีการชำระเงิน: <strong>' . $payment_methods[$payment_method]['name'] . '</strong></p>';
                echo '<p>ขอบคุณที่ใช้บริการ Prakasit & Putiwat Book Store</p>';
                echo '<a href="index.php" class="back-btn">← กลับไปหน้ารายการหนังสือ</a>';
                echo '</div>';
            }
        }
        
        if(isset($conn)) {
            $conn->close();
        }
        ?>
    </div>

    <script>
        // JavaScript สำหรับจัดการการแสดงรายละเอียดวิธีการชำระเงิน
        document.addEventListener('DOMContentLoaded', function() {
            const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
            const paymentDetails = document.getElementById('payment_details');
            const allDetails = paymentDetails.querySelectorAll('.payment-details');
            
            // ฟังก์ชันแสดงรายละเอียดวิธีการชำระเงินที่เลือก
            function showPaymentDetails() {
                const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
                
                if (selectedPayment) {
                    const paymentType = selectedPayment.value;
                    
                    // ซ่อนรายละเอียดทั้งหมดก่อน
                    allDetails.forEach(detail => {
                        detail.classList.remove('active');
                    });
                    
                    // แสดงรายละเอียดของวิธีที่เลือก
                    const selectedDetail = document.getElementById(paymentType + '_details');
                    if (selectedDetail) {
                        selectedDetail.classList.add('active');
                    }
                }
            }
            
            // เพิ่ม Event Listener ให้กับ radio buttons
            paymentRadios.forEach(radio => {
                radio.addEventListener('change', showPaymentDetails);
            });
            
            // แสดงรายละเอียดเริ่มต้น
            showPaymentDetails();
            
            // ฟังก์ชันคำนวณยอดรวมทั้งหมด
            function calculateTotal() {
                let totalItems = 0;
                let totalAmount = 0;
                
                // หา input จำนวนสินค้าทั้งหมด
                const quantityInputs = document.querySelectorAll('.quantity-input');
                
                quantityInputs.forEach(input => {
                    const quantity = parseInt(input.value) || 0;
                    const unitPrice = parseFloat(input.getAttribute('data-unit-price')) || 0;
                    
                    totalItems += quantity;
                    totalAmount += quantity * unitPrice;
                    
                    // อัปเดต hidden input สำหรับราคา
                    const bookId = input.getAttribute('data-book-id');
                    const priceInput = document.querySelector(`input[name="bookprice[${bookId}]"]`);
                    if (priceInput) {
                        priceInput.value = unitPrice;
                    }
                });
                
                // อัปเดตแสดงผล
                document.getElementById('totalItems').textContent = totalItems + ' เล่ม';
                document.getElementById('totalAmount').textContent = totalAmount.toLocaleString('th-TH') + ' บาท';
                
                // อัปเดตจำนวนหนังสือทั้งหมด
                const totalBooksSpan = document.querySelector('.total-section .total-item:first-child span:last-child');
                if (totalBooksSpan) {
                    totalBooksSpan.textContent = totalItems + ' เล่ม';
                }
            }
            
            // เพิ่ม Event Listener ให้กับ input จำนวนสินค้า
            const quantityInputs = document.querySelectorAll('.quantity-input');
            quantityInputs.forEach(input => {
                input.addEventListener('input', calculateTotal);
                input.addEventListener('change', calculateTotal);
            });
            
            // คำนวณยอดรวมเริ่มต้น
            calculateTotal();
            
            // ตรวจสอบฟอร์มก่อนส่ง
            const orderForm = document.forms['orderbook'];
            const submitBtn = document.getElementById('submitOrder');
            
            orderForm.addEventListener('submit', function(e) {
                const customerName = document.getElementById('customer_NAME').value.trim();
                const customerTel = document.getElementById('customer_TEL').value.trim();
                const customerEmail = document.getElementById('customer_email').value.trim();
                const customerAddress = document.getElementById('customer_ADD').value.trim();
                
                if (!customerName || !customerTel || !customerEmail || !customerAddress) {
                    e.preventDefault();
                    alert('กรุณากรอกข้อมูลให้ครบถ้วนก่อนทำการสั่งซื้อ');
                    return false;
                }
                
                // ตรวจสอบว่ามีสินค้าหรือไม่
                const totalItems = parseInt(document.getElementById('totalItems').textContent) || 0;
                if (totalItems === 0) {
                    e.preventDefault();
                    alert('กรุณาเลือกหนังสืออย่างน้อย 1 เล่ม');
                    return false;
                }
                
                // ตรวจสอบข้อมูลบัตรเครดิตหากเลือกวิธีนั้น
                const selectedPayment = document.querySelector('input[name="payment_method"]:checked');
                if (selectedPayment && selectedPayment.value === 'credit_card') {
                    const cardNumber = document.getElementById('card_number').value.trim();
                    const cardExpiry = document.getElementById('card_expiry').value.trim();
                    const cardCvv = document.getElementById('card_cvv').value.trim();
                    
                    if (!cardNumber || !cardExpiry || !cardCvv) {
                        e.preventDefault();
                        alert('กรุณากรอกข้อมูลบัตรเครดิตให้ครบถ้วน');
                        return false;
                    }
                }
                
                // แสดงข้อความยืนยัน
                if (!confirm('คุณต้องการยืนยันการสั่งซื้อใช่หรือไม่?')) {
                    e.preventDefault();
                    return false;
                }
                
                // ปุ่ม submit
                submitBtn.disabled = true;
                submitBtn.innerHTML = '⏳ กำลังบันทึกข้อมูล...';
            });
            
            // เพิ่มฟังก์ชันสำหรับปุ่มเพิ่ม/ลดจำนวน
            function setupQuantityButtons() {
                const bookItems = document.querySelectorAll('.book-item');
                
                bookItems.forEach(item => {
                    const quantityInput = item.querySelector('.quantity-input');
                    const decreaseBtn = document.createElement('button');
                    const increaseBtn = document.createElement('button');
                    
                    // สร้างปุ่มลด
                    decreaseBtn.type = 'button';
                    decreaseBtn.innerHTML = '−';
                    decreaseBtn.style.cssText = `
                        width: 30px;
                        height: 30px;
                        border: 2px solid #D7CCC8;
                        border-radius: 50%;
                        background: white;
                        font-size: 16px;
                        font-weight: bold;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: all 0.3s ease;
                    `;
                    
                    // สร้างปุ่มเพิ่ม
                    increaseBtn.type = 'button';
                    increaseBtn.innerHTML = '+';
                    increaseBtn.style.cssText = `
                        width: 30px;
                        height: 30px;
                        border: 2px solid #D7CCC8;
                        border-radius: 50%;
                        background: white;
                        font-size: 16px;
                        font-weight: bold;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: all 0.3s ease;
                    `;
                    
                    // เพิ่มเอฟเฟกต์ hover
                    decreaseBtn.addEventListener('mouseover', () => {
                        decreaseBtn.style.borderColor = '#8B4513';
                        decreaseBtn.style.backgroundColor = '#F5E6D3';
                    });
                    decreaseBtn.addEventListener('mouseout', () => {
                        decreaseBtn.style.borderColor = '#D7CCC8';
                        decreaseBtn.style.backgroundColor = 'white';
                    });
                    
                    increaseBtn.addEventListener('mouseover', () => {
                        increaseBtn.style.borderColor = '#8B4513';
                        increaseBtn.style.backgroundColor = '#F5E6D3';
                    });
                    increaseBtn.addEventListener('mouseout', () => {
                        increaseBtn.style.borderColor = '#D7CCC8';
                        increaseBtn.style.backgroundColor = 'white';
                    });
                    
                    // ฟังก์ชันลดจำนวน
                    decreaseBtn.addEventListener('click', () => {
                        const currentValue = parseInt(quantityInput.value) || 0;
                        if (currentValue > 1) {
                            quantityInput.value = currentValue - 1;
                            quantityInput.dispatchEvent(new Event('input'));
                            quantityInput.dispatchEvent(new Event('change'));
                        }
                    });
                    
                    // ฟังก์ชันเพิ่มจำนวน
                    increaseBtn.addEventListener('click', () => {
                        const currentValue = parseInt(quantityInput.value) || 0;
                        const maxValue = parseInt(quantityInput.max) || 20;
                        if (currentValue < maxValue) {
                            quantityInput.value = currentValue + 1;
                            quantityInput.dispatchEvent(new Event('input'));
                            quantityInput.dispatchEvent(new Event('change'));
                        }
                    });
                    
                    // แทรกปุ่มเพิ่ม/ลดรอบๆ input
                    const quantityControl = item.querySelector('.quantity-control');
                    quantityControl.insertBefore(decreaseBtn, quantityInput);
                    quantityControl.insertBefore(increaseBtn, quantityInput.nextSibling);
                });
            }
            
            // เรียกใช้ฟังก์ชันตั้งค่าปุ่มเพิ่ม/ลด
            setupQuantityButtons();
        });
    </script>
</body>
</html>