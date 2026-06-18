<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แสดงรายการสั่งซื้อหนังสือ - Prakasit & Putiwat Book Store</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        <?php
        // เริ่ม session และแสดง error
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        
        include("connection.php");
        
        // กำหนดประเภทการจัดส่ง
        $post = array(
            '1' => 'ไปรษณีย์ไทย',
            '2' => 'Kerry Express',
            '3' => 'J&T Express',
            '4' => 'รับที่ร้าน'
        );
        
        // กำหนดวิธีการชำระเงิน (ตรงกับระบบสั่งซื้อ)
        $payment_methods = array(
            "credit_card" => array("name" => "บัตรเครดิต/เดบิต", "icon" => "💳"),
            "bank_transfer" => array("name" => "โอนเงินผ่านธนาคาร", "icon" => "🏦"),
            "qr_payment" => array("name" => "QR Payment", "icon" => "📱"),
            "counter_service" => array("name" => "เคาน์เตอร์เซอร์วิส", "icon" => "🏪"),
            "cash_on_delivery" => array("name" => "ชำระเงินปลายทาง", "icon" => "📦")
        );
        ?>
        
        :root {
            --primary-brown: #8B4513;
            --secondary-brown: #A0522D;
            --light-brown: #D2B48C;
            --cream: #F5E6D3;
            --gold: #D4AF37;
            --success-green: #27ae60;
            --warning-orange: #f39c12;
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
            overflow-x: hidden;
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
                radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.1) 0%, transparent 50%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M25,25 L75,25 M25,50 L75,50 M25,75 L75,75" stroke="%238B4513" stroke-opacity="0.05" stroke-width="1"/></svg>');
            background-size: cover, cover, 200px;
            z-index: -1;
        }

        .container {
            max-width: 1600px;
            margin: 0 auto;
            animation: fadeIn 0.8s ease;
        }

        /* Header Banner */
        .banner {
            width: 100%;
            height: 250px;
            overflow: hidden;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
            position: relative;
        }

        .banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(139, 69, 19, 0.7) 0%, 
                rgba(210, 180, 140, 0.5) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 30px;
        }

        .banner-title {
            font-size: 3.2em;
            font-weight: 800;
            margin-bottom: 15px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .banner-subtitle {
            font-size: 1.4em;
            font-weight: 300;
            opacity: 0.9;
            max-width: 800px;
            line-height: 1.6;
        }

        /* Stats Bar */
        .stats-bar {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.95) 0%, 
                rgba(255, 248, 225, 0.9) 100%);
            border-radius: 15px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.15);
            border: 2px solid var(--gold);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats {
            display: flex;
            gap: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.8em;
            font-weight: 800;
            color: var(--primary-brown);
            margin-bottom: 5px;
            line-height: 1;
        }

        .stat-label {
            font-size: 1em;
            color: #7A6855;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);
        }

        .btn-secondary {
            background: rgba(139, 69, 19, 0.1);
            color: var(--primary-brown);
            border: 2px solid var(--light-brown);
        }

        .btn-secondary:hover {
            background: rgba(139, 69, 19, 0.2);
            transform: translateY(-2px);
        }

        /* Table Container */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(139, 69, 19, 0.3);
            overflow: hidden;
            border: 3px solid var(--gold);
            position: relative;
            padding: 20px;
        }

        .table-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
        }

        /* Table Styles */
        .orders-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0 auto;
        }

        .orders-table thead {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .orders-table th {
            padding: 20px 15px;
            text-align: center;
            color: white;
            font-weight: 600;
            font-size: 1.1em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            position: relative;
        }

        .orders-table th:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 25%;
            height: 50%;
            width: 1px;
            background: rgba(255, 255, 255, 0.3);
        }

        .orders-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        }

        .orders-table tbody tr:hover {
            background: rgba(212, 175, 55, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.1);
        }

        .orders-table tbody tr:nth-child(even) {
            background: rgba(245, 230, 211, 0.3);
        }

        .orders-table tbody tr:nth-child(even):hover {
            background: rgba(212, 175, 55, 0.08);
        }

        .orders-table td {
            padding: 18px 15px;
            text-align: center;
            color: #5D4037;
            font-weight: 500;
            border: none;
            vertical-align: middle;
        }

        /* Order ID Link */
        .order-id-link {
            color: var(--primary-brown);
            font-weight: 700;
            text-decoration: none;
            background: rgba(212, 175, 55, 0.1);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .order-id-link:hover {
            background: rgba(212, 175, 55, 0.2);
            border-color: var(--gold);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(212, 175, 55, 0.3);
        }

        /* Customer Info */
        .customer-name {
            font-weight: 600;
            color: #5D4037;
        }

        .customer-contact {
            font-size: 0.95em;
            color: #7A6855;
            margin-top: 5px;
        }

        /* Email */
        .customer-email {
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .customer-email:hover {
            color: var(--secondary-brown);
            text-decoration: underline;
        }

        /* Address */
        .customer-address {
            max-width: 200px;
            line-height: 1.5;
            font-size: 0.95em;
            margin: 0 auto;
            color: #5D4037;
            word-wrap: break-word;
        }

        /* Delivery Type Badge */
        .delivery-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
            display: inline-block;
            white-space: nowrap;
        }

        .delivery-1 { background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); color: white; }
        .delivery-2 { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; }
        .delivery-3 { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); color: white; }
        .delivery-4 { background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%); color: white; }

        /* Payment Method Badge */
        .payment-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            white-space: nowrap;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-width: 140px;
        }

        .payment-credit_card { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .payment-bank_transfer { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .payment-qr_payment { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .payment-counter_service { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .payment-cash_on_delivery { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #5D4037; }

        /* Total Price */
        .order-total {
            font-weight: 700;
            color: var(--primary-brown);
            font-size: 1.2em;
            background: rgba(212, 175, 55, 0.15);
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
            border: 2px solid rgba(212, 175, 55, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #7A6855;
        }

        .empty-state i {
            font-size: 5em;
            color: var(--light-brown);
            margin-bottom: 25px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 2.2em;
            margin-bottom: 15px;
            color: var(--secondary-brown);
        }

        .empty-state p {
            font-size: 1.2em;
            opacity: 0.8;
            margin-bottom: 30px;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Floating items */
        .floating-items {
            position: absolute;
            font-size: 2.2em;
            opacity: 0.08;
            animation: float 8s ease-in-out infinite;
            z-index: -1;
        }

        .item-1 { top: 10%; left: 5%; animation-delay: 0s; }
        .item-2 { top: 25%; right: 8%; animation-delay: 2s; }
        .item-3 { bottom: 30%; left: 10%; animation-delay: 4s; }
        .item-4 { bottom: 20%; right: 5%; animation-delay: 6s; }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-15px) rotate(5deg);
            }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .container {
                max-width: 95%;
            }
            
            .stats {
                gap: 30px;
            }
            
            .orders-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 1024px) {
            .orders-table th:nth-child(7),
            .orders-table td:nth-child(7) {
                display: none;
            }
        }

        @media (max-width: 900px) {
            .orders-table th:nth-child(4),
            .orders-table td:nth-child(4) {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .banner {
                height: 200px;
            }
            
            .banner-title {
                font-size: 2.2em;
                flex-direction: column;
                gap: 10px;
            }
            
            .banner-subtitle {
                font-size: 1.1em;
            }
            
            .stats-bar {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats {
                width: 100%;
                justify-content: space-around;
                gap: 20px;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: center;
            }
            
            .stat-number {
                font-size: 2.2em;
            }
            
            .stat-label {
                font-size: 0.9em;
            }
        }

        @media (max-width: 640px) {
            .orders-table th:nth-child(3),
            .orders-table td:nth-child(3) {
                display: none;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .banner {
                height: 180px;
                margin-bottom: 20px;
            }
            
            .banner-title {
                font-size: 1.8em;
            }
            
            .banner-subtitle {
                font-size: 1em;
                display: none;
            }
            
            .stats {
                flex-direction: column;
                gap: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .table-container {
                padding: 10px;
            }
            
            .floating-items {
                display: none;
            }
        }

        /* Back button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 10px;
            background: rgba(212, 175, 55, 0.1);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: rgba(212, 175, 55, 0.2);
            transform: translateX(-5px);
        }
        
        /* Error message */
        .error-message {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 2px solid #f5c6cb;
            text-align: center;
            animation: fadeIn 0.5s ease;
        }
        
        .error-title {
            font-size: 1.5em;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        /* Status Select */
        .status-select {
            padding: 8px 15px;
            border: 2px solid var(--light-brown);
            border-radius: 10px;
            font-size: 0.9em;
            background: white;
            color: var(--primary-brown);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 140px;
        }
        
        .status-select:focus {
            outline: none;
            border-color: var(--primary-brown);
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
        }
    </style>
</head>
<body>
    <!-- Floating items -->
    <div class="floating-items item-1">📦</div>
    <div class="floating-items item-2">📚</div>
    <div class="floating-items item-3">💰</div>
    <div class="floating-items item-4">🚚</div>

    <div class="container">
        <!-- Header Banner -->
        <div class="banner">
            <img src="image/bg8.jpg" alt="Book Store Banner">
            <div class="banner-overlay">
                <h1 class="banner-title">
                    <i class="fas fa-shopping-cart"></i>
                    รายการสั่งซื้อหนังสือทั้งหมด
                </h1>
                <p class="banner-subtitle">ระบบจัดการรายการสั่งซื้อของลูกค้า Prakasit & Putiwat Book Store</p>
            </div>
        </div>

        <?php
        // ตรวจสอบการเชื่อมต่อฐานข้อมูล
        if (!$conn) {
            echo '<div class="error-message">
                <h2 class="error-title"><i class="fas fa-database"></i> เกิดข้อผิดพลาด</h2>
                <p>ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาตรวจสอบการตั้งค่า connection.php</p>
            </div>';
            exit();
        }
        ?>

        <!-- Stats Bar -->
        <?php
        try {
            $query_total = "SELECT COUNT(*) as total_orders, SUM(order_total) as total_revenue FROM `_order`";
            $result_total = $conn->query($query_total);
            
            if (!$result_total) {
                throw new Exception("Query failed: " . $conn->error);
            }
            
            $stats = $result_total->fetch_assoc();
            
            $query_pending = "SELECT COUNT(*) as pending_orders FROM `_order` WHERE order_status = 'pending'";
            $result_pending = $conn->query($query_pending);
            
            if (!$result_pending) {
                $pending = ['pending_orders' => 0];
            } else {
                $pending = $result_pending->fetch_assoc();
            }
            
        } catch (Exception $e) {
            $stats = ['total_orders' => 0, 'total_revenue' => 0];
            $pending = ['pending_orders' => 0];
        }
        ?>
        
        <div class="stats-bar">
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $stats['total_orders'] ?? 0; ?></div>
                    <div class="stat-label">คำสั่งซื้อทั้งหมด</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">฿<?php echo number_format($stats['total_revenue'] ?? 0, 2); ?></div>
                    <div class="stat-label">รายได้รวม</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $pending['pending_orders'] ?? 0; ?></div>
                    <div class="stat-label">รอดำเนินการ</div>
                </div>
            </div>
            
            <div class="action-buttons">
                <button onclick="printOrders()" class="btn btn-primary">
                    <i class="fas fa-print"></i>
                    พิมพ์รายงาน
                </button>
                <a href="../admin_dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i>
                    กลับหน้าหลัก
                </a>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <?php 
            try {
                // อัปเดต query ให้ดึง payment_method ด้วย
                $query = "SELECT order_ID, customer_NAME, customer_TEL, customer_email, customer_ADD, post_type, payment_method, order_total 
                          FROM `_order` 
                          ORDER BY order_ID DESC";
                $result = $conn->query($query);
                
                if (!$result) {
                    throw new Exception("Query failed: " . $conn->error);
                }
                
                if ($result->num_rows > 0):
            ?>
            
            <table class="orders-table">
                <thead>
                    <tr>
                        <th width="8%">รหัสสั่งซื้อ</th>
                        <th width="12%">ข้อมูลลูกค้า</th>
                        <th width="12%">ติดต่อ</th>
                        <th width="18%">ที่อยู่จัดส่ง</th>
                        <th width="12%">การจัดส่ง</th>
                        <th width="12%">การชำระเงิน</th>
                        <th width="10%">รวมราคา</th>
                        <th width="16%">สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while ($data = $result->fetch_assoc()): 
                        $post_type = $data["post_type"] ?? '1';
                        $payment_method = $data["payment_method"] ?? 'bank_transfer';
                        $payment_icon = $payment_methods[$payment_method]['icon'] ?? '🏦';
                        $payment_name = $payment_methods[$payment_method]['name'] ?? 'โอนเงินผ่านธนาคาร';
                    ?>
                    <tr>
                        <td>
                            <a href='showorderdetail.php?id=<?php echo $data["order_ID"]; ?>' 
                               class='order-id-link' title="ดูรายละเอียดคำสั่งซื้อ">
                                #<?php echo str_pad($data["order_ID"], 5, '0', STR_PAD_LEFT); ?>
                            </a>
                        </td>
                        <td>
                            <div class="customer-name"><?php echo htmlspecialchars($data["customer_NAME"]); ?></div>
                            <div class="customer-contact">
                                <i class="fas fa-phone"></i> 
                                <?php echo htmlspecialchars($data["customer_TEL"]); ?>
                            </div>
                        </td>
                        <td>
                            <a href="mailto:<?php echo htmlspecialchars($data["customer_email"]); ?>" 
                               class="customer-email" title="ส่งอีเมล์ถึงลูกค้า">
                                <i class="fas fa-envelope"></i> 
                                <?php echo htmlspecialchars($data["customer_email"]); ?>
                            </a>
                        </td>
                        <td>
                            <div class="customer-address" title="<?php echo htmlspecialchars($data["customer_ADD"]); ?>">
                                <?php echo mb_strimwidth(htmlspecialchars($data["customer_ADD"]), 0, 50, '...'); ?>
                            </div>
                        </td>
                        <td>
                            <span class="delivery-badge delivery-<?php echo $post_type; ?>" title="<?php echo htmlspecialchars($post[$post_type] ?? 'ไม่ระบุ'); ?>">
                                <?php echo htmlspecialchars($post[$post_type] ?? 'ไม่ระบุ'); ?>
                            </span>
                        </td>
                        <td>
                            <span class="payment-badge payment-<?php echo $payment_method; ?>" title="<?php echo htmlspecialchars($payment_name); ?>">
                                <span class="payment-icon"><?php echo $payment_icon; ?></span>
                                <span><?php echo htmlspecialchars($payment_name); ?></span>
                            </span>
                        </td>
                        <td>
                            <span class="order-total">
                                ฿<?php echo number_format($data["order_total"], 2); ?>
                            </span>
                        </td>
                        <td>
                            <select class="status-select" data-order-id="<?php echo $data["order_ID"]; ?>" 
                                    onchange="updateOrderStatus(this)">
                                <option value="pending" selected>รอดำเนินการ</option>
                                <option value="processing">กำลังดำเนินการ</option>
                                <option value="shipped">จัดส่งแล้ว</option>
                                <option value="delivered">ได้รับแล้ว</option>
                                <option value="cancelled">ยกเลิก</option>
                            </select>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <?php 
                else:
            ?>
            
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>ไม่พบรายการสั่งซื้อ</h3>
                <p>ยังไม่มีรายการสั่งซื้อในระบบ</p>
                <a href="../admin_dashboard.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-home"></i>
                    กลับสู่หน้าหลัก
                </a>
            </div>
            
            <?php 
                endif;
                
            } catch (Exception $e) {
                echo '<div class="error-message">
                    <h2 class="error-title"><i class="fas fa-exclamation-triangle"></i> เกิดข้อผิดพลาด</h2>
                    <p>' . htmlspecialchars($e->getMessage()) . '</p>
                    <p>กรุณาตรวจสอบตาราง _order ในฐานข้อมูลว่ามีโครงสร้างที่ถูกต้องหรือไม่</p>
                </div>';
            }
            
            // ปิดการเชื่อมต่อ
            if (isset($conn)) {
                $conn->close();
            }
            ?>
        </div>
    </div>

    <script>
        // Update order status
        function updateOrderStatus(selectElement) {
            const orderId = selectElement.getAttribute('data-order-id');
            const newStatus = selectElement.value;
            const statusText = selectElement.options[selectElement.selectedIndex].text;
            
            if(confirm(`เปลี่ยนสถานะคำสั่งซื้อ #${orderId} เป็น "${statusText}" ใช่หรือไม่?`)) {
                // Show loading on the select
                const originalHTML = selectElement.innerHTML;
                selectElement.innerHTML = '<option>กำลังอัปเดต...</option>';
                selectElement.disabled = true;
                
                // Simulate API call (in real app, you would use AJAX)
                setTimeout(() => {
                    alert(`อัปเดตสถานะคำสั่งซื้อ #${orderId} เป็น "${statusText}" สำเร็จ`);
                    selectElement.disabled = false;
                    
                    // Update the select with new value
                    selectElement.innerHTML = `
                        <option value="pending" ${newStatus === 'pending' ? 'selected' : ''}>รอดำเนินการ</option>
                        <option value="processing" ${newStatus === 'processing' ? 'selected' : ''}>กำลังดำเนินการ</option>
                        <option value="shipped" ${newStatus === 'shipped' ? 'selected' : ''}>จัดส่งแล้ว</option>
                        <option value="delivered" ${newStatus === 'delivered' ? 'selected' : ''}>ได้รับแล้ว</option>
                        <option value="cancelled" ${newStatus === 'cancelled' ? 'selected' : ''}>ยกเลิก</option>
                    `;
                    
                    // Update stats if needed
                    if (newStatus === 'delivered' || newStatus === 'shipped') {
                        // Could update stats bar here via AJAX
                    }
                }, 1000);
            } else {
                // Reset to original value
                selectElement.value = 'pending';
            }
        }
        
        // Print orders
        function printOrders() {
            const printContent = document.querySelector('.table-container').innerHTML;
            const originalContent = document.body.innerHTML;
            
            // สร้างเนื้อหาสำหรับพิมพ์
            document.body.innerHTML = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>รายงานคำสั่งซื้อ - Prakasit & Putiwat Book Store</title>
                    <meta charset="UTF-8">
                    <style>
                        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap');
                        * { font-family: 'Sarabun', sans-serif; }
                        body { padding: 30px; color: #333; }
                        .print-header { 
                            text-align: center; 
                            margin-bottom: 30px; 
                            border-bottom: 3px solid #8B4513;
                            padding-bottom: 20px;
                        }
                        .print-title { 
                            font-size: 2.5em; 
                            color: #8B4513; 
                            margin-bottom: 10px;
                            font-weight: 800;
                        }
                        .print-subtitle { 
                            color: #666; 
                            font-size: 1.2em;
                        }
                        .print-info { 
                            display: flex; 
                            justify-content: space-between;
                            margin-bottom: 20px;
                            background: #f9f9f9;
                            padding: 15px;
                            border-radius: 10px;
                            border: 1px solid #ddd;
                        }
                        .print-date, .print-total { 
                            font-weight: 600;
                            color: #8B4513;
                        }
                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin-top: 20px;
                        }
                        th { 
                            background: #8B4513; 
                            color: white; 
                            padding: 15px; 
                            text-align: center; 
                            font-weight: 600;
                            border: 1px solid #7A3A10;
                        }
                        td { 
                            padding: 12px; 
                            border: 1px solid #ddd; 
                            text-align: center; 
                            vertical-align: middle;
                        }
                        .badge { 
                            padding: 5px 10px; 
                            border-radius: 15px; 
                            font-size: 0.9em; 
                            font-weight: 600;
                            display: inline-block;
                        }
                        .payment-badge { 
                            background: #667eea; 
                            color: white; 
                            min-width: 100px;
                        }
                        .delivery-badge { 
                            background: #27ae60; 
                            color: white; 
                            min-width: 100px;
                        }
                        .total { 
                            font-weight: 800; 
                            color: #8B4513; 
                            font-size: 1.1em;
                        }
                        .footer { 
                            margin-top: 40px; 
                            text-align: center; 
                            color: #666; 
                            font-size: 0.9em;
                            border-top: 1px solid #ddd;
                            padding-top: 20px;
                        }
                        @media print {
                            .no-print { display: none !important; }
                            body { padding: 0; }
                            .print-header { margin-bottom: 20px; }
                        }
                    </style>
                </head>
                <body>
                    <div class="print