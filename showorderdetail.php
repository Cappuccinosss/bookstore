<!DOCTYPE html>
<html lang="th">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงรายละเอียดการสั่งซื้อหนังสือ</title>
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
            color: #333;
        }

        .header-banner {
            width: 100%;
            height: 200px;
            overflow: hidden;
            position: relative;
        }

        .header-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-banner::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(139, 69, 19, 0.3), rgba(139, 69, 19, 0.1));
        }

        .container {
            max-width: 1200px;
            margin: -50px auto 40px;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }

        .order-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
            border: 2px solid #e9d4b3;
        }

        .card-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            padding: 25px 30px;
            color: white;
            text-align: center;
            position: relative;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #D4AF37, #F5E6D3, #D4AF37);
        }

        .card-header h2 {
            font-size: 2em;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .order-id {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
            margin-top: 5px;
            display: inline-block;
        }

        .card-content {
            display: flex;
            flex-wrap: wrap;
            padding: 30px;
        }

        .customer-info-section {
            flex: 1;
            min-width: 300px;
            padding: 20px;
            border-right: 2px dashed #e9d4b3;
        }

        .books-section {
            flex: 1.5;
            min-width: 300px;
            padding: 20px;
        }

        .section-title {
            font-size: 1.4em;
            color: #8B4513;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #F5E6D3;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 10px;
            height: 10px;
            background: #8B4513;
            border-radius: 50%;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-label::before {
            content: '▶';
            color: #8B4513;
            font-size: 0.8em;
        }

        .info-value {
            background: #FFF8DC;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #F5E6D3;
            font-size: 1.05em;
            width: 100%;
            color: #333;
        }

        .info-value:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        textarea.info-value {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .shipping-method {
            display: inline-block;
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 5px;
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
        }

        .books-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .book-item {
            display: flex;
            gap: 20px;
            padding: 20px;
            background: linear-gradient(135deg, #ffffff 0%, #faf5ef 100%);
            border-radius: 15px;
            border: 2px solid #F5E6D3;
            transition: all 0.3s ease;
        }

        .book-item:hover {
            border-color: #8B4513;
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(139, 69, 19, 0.1);
        }

        .book-image {
            width: 120px;
            height: 160px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid #F5E6D3;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .book-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .book-title {
            font-size: 1.1em;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .book-price {
            color: #8B4513;
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: auto;
        }

        .quantity-label {
            font-weight: 600;
            color: #666;
        }

        .quantity-input {
            width: 70px;
            padding: 8px 12px;
            border: 2px solid #F5E6D3;
            border-radius: 8px;
            text-align: center;
            font-size: 1em;
            font-weight: 600;
            color: #8B4513;
            background: white;
        }

        .quantity-input:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }

        .unit {
            font-weight: 600;
            color: #666;
        }

        .total-section {
            margin-top: 30px;
            padding: 25px;
            background: linear-gradient(135deg, #FFF8DC 0%, #FAEBD7 100%);
            border-radius: 15px;
            text-align: center;
            border: 2px solid #F5E6D3;
        }

        .total-label {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 10px;
        }

        .total-price {
            font-size: 2.5em;
            font-weight: bold;
            color: #8B4513;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.1);
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 40px;
            border-radius: 30px;
            font-size: 1.05em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
            justify-content: center;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.4);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(139, 69, 19, 0.6);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6B5D4F 0%, #5D4E37 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(107, 93, 79, 0.4);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #5D4E37 0%, #4E3E2B 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(107, 93, 79, 0.6);
        }

        .btn-print {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }

        .btn-print:hover {
            background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(40, 167, 69, 0.6);
        }

        .footer-note {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            color: #666;
            font-size: 0.9em;
            border-top: 1px solid #F5E6D3;
        }

        .icon {
            font-size: 1.2em;
        }

        @media (max-width: 768px) {
            .header-banner {
                height: 150px;
            }
            
            .container {
                margin-top: -30px;
            }
            
            .card-content {
                flex-direction: column;
                padding: 20px;
            }
            
            .customer-info-section {
                border-right: none;
                border-bottom: 2px dashed #e9d4b3;
                padding-bottom: 30px;
            }
            
            .book-item {
                flex-direction: column;
                text-align: center;
            }
            
            .book-image {
                width: 100%;
                max-width: 150px;
                margin: 0 auto;
            }
            
            .quantity-control {
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
        }

        @media print {
            .action-buttons {
                display: none;
            }
            
            .header-banner {
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="header-banner">
        <img src="image/bg1.jpg" alt="Book Store Banner">
    </div>

    <div class="container">
        <div class="order-card">
            <div class="card-header">
                <h2><span class="icon">📋</span> ข้อมูลรายละเอียดการสั่งซื้อ</h2>
                <div class="order-id">หมายเลขคำสั่งซื้อ: <?php echo htmlspecialchars($_GET['id']); ?></div>
            </div>
            
            <div class="card-content">
                <?php
                $id = $_GET['id'];    
                include("connection.php"); 
                
                // ข้อมูลวิธีการจัดส่ง
                $post = array(
                    'ems' => '📮 EMS',
                    'register' => '📦 พัสดุลงทะเบียน',
                    'kerry' => '🚚 Kerry Express',
                    'flash' => '⚡ Flash Express',
                    'pickup' => '🏪 รับที่ร้าน'
                );
                
                $query = "SELECT order_ID, customer_NAME, customer_TEL, customer_email, customer_ADD, post_type, order_total FROM `_order` WHERE order_ID = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("s", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if($data = $result->fetch_array()) {
                    $customer_NAME = $data['customer_NAME'];
                    $customer_TEL = $data['customer_TEL'];
                    $customer_email = $data['customer_email'];
                    $customer_ADD = $data['customer_ADD'];
                    $post_type = $data['post_type'];
                    $order_total = $data['order_total'];
                }
                ?>
                
                <div class="customer-info-section">
                    <h3 class="section-title"><span class="icon">👤</span> ข้อมูลลูกค้า</h3>
                    
                    <div class="info-group">
                        <div class="info-label">ชื่อลูกค้า</div>
                        <input type="text" class="info-value" name="customer_NAME" value="<?php echo htmlspecialchars($customer_NAME); ?>" readonly>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">เบอร์โทรศัพท์</div>
                        <input type="text" class="info-value" name="customer_TEL" value="<?php echo htmlspecialchars($customer_TEL); ?>" readonly>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">อีเมล</div>
                        <input type="email" class="info-value" name="customer_email" value="<?php echo htmlspecialchars($customer_email); ?>" readonly>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">ที่อยู่สำหรับจัดส่ง</div>
                        <textarea class="info-value" name="customer_ADD" readonly><?php echo htmlspecialchars($customer_ADD); ?></textarea>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">วิธีการจัดส่ง</div>
                        <div class="shipping-method">
                            <?php echo isset($post[$post_type]) ? $post[$post_type] : 'ยังไม่ได้ระบุ'; ?>
                        </div>
                    </div>
                </div>
                
                <div class="books-section">
                    <h3 class="section-title"><span class="icon">📚</span> รายการหนังสือที่สั่งซื้อ</h3>
                    
                    <div class="books-list">
                        <?php
                        $querydetail = "SELECT order_detail.book_ID, book_NAME, order_detail.book_price, quantity, book_img 
                                       FROM order_detail, book 
                                       WHERE order_detail.book_ID = book.book_ID AND order_ID = ?";
                        $stmtdetail = $conn->prepare($querydetail);
                        $stmtdetail->bind_param("s", $id);
                        $stmtdetail->execute();
                        $resultdetail = $stmtdetail->get_result();
                        
                        $total_items = 0;
                        while($datadetail = $resultdetail->fetch_array()) {
                            $book_ID = $datadetail[0];    
                            $book_NAME = $datadetail[1];  
                            $book_price = $datadetail[2];
                            $quantity = $datadetail[3]; 
                            $book_img = $datadetail[4];
                            $total_items += $quantity;
                            
                            echo '<div class="book-item">';
                            echo '<img class="book-image" src="' . htmlspecialchars($book_img) . '" alt="' . htmlspecialchars($book_NAME) . '">';
                            echo '<div class="book-details">';
                            echo '<div class="book-title">' . htmlspecialchars($book_NAME) . '</div>';
                            echo '<div class="book-price">฿ ' . number_format($book_price, 2) . '</div>';
                            echo '<div class="quantity-control">';
                            echo '<span class="quantity-label">จำนวน:</span>';
                            echo '<input type="number" class="quantity-input" name="bookid[' . $book_ID . ']" value="' . $quantity . '" min="1" max="20" readonly>';
                            echo '<span class="unit">เล่ม</span>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                    
                    <div class="total-section">
                        <div class="info-group">
                            <div class="info-label">จำนวนหนังสือทั้งหมด</div>
                            <div style="font-size: 1.8em; font-weight: bold; color: #333;"><?php echo $total_items; ?> เล่ม</div>
                        </div>
                        <div class="total-label">ยอดรวมทั้งสิ้น</div>
                        <div class="total-price">฿ <?php echo isset($order_total) ? number_format($order_total, 2) : '0.00'; ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="action-buttons">
            <button class="btn btn-print" onclick="window.print()">
                <span class="icon">🖨️</span> พิมพ์ใบสั่งซื้อ
            </button>
            <button class="btn btn-primary" onclick="window.history.back()">
                <span class="icon">←</span> กลับไปหน้ารายการสั่งซื้อ
            </button>
            <button class="btn btn-secondary" onclick="window.location.href='index.php'">
                <span class="icon">🏠</span> กลับไปหน้าแรก
            </button>
        </div>
        
        <div class="footer-note">
            <p>📞 สอบถามข้อมูลเพิ่มเติม โทร: 02-XXX-XXXX | 📧 อีเมล: support@bookstore.com</p>
            <p>⏰ เปิดบริการทุกวัน 09:00 - 20:00 น.</p>
        </div>
    </div>

    <script>
        // เพิ่มฟังก์ชันสำหรับการพิมพ์ที่ปรับแต่งแล้ว
        function printOrder() {
            const originalTitle = document.title;
            document.title = "ใบสั่งซื้อหนังสือ - " + "<?php echo htmlspecialchars($_GET['id']); ?>";
            window.print();
            document.title = originalTitle;
        }
        
        // แทนที่ฟังก์ชันพิมพ์เดิม
        document.querySelector('.btn-print').onclick = printOrder;
    </script>
</body>
</html>
<?php 
if(isset($conn)) {
    $conn->close();
}
?>