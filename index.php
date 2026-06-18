<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store - Prakasit & Putiwat</title>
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
        }

        .header {
            width: 100%;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            position: relative;
            background: white;
        }

        .nav-bar {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            padding: 20px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: relative;
        }

        .nav-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #D4AF37, #F5E6D3, #D4AF37);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-title {
            color: white;
            font-size: 1.3em;
            font-weight: 600;
            width: 100%;
            text-align: center;
            order: 1;
        }

        .category-filter {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            order: 2;
        }

        .category-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
            padding: 10px 24px;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95em;
            font-weight: 600;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .category-btn:hover, .category-btn.active {
            background: white;
            color: #8B4513;
            border-color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(255,255,255,0.4);
        }

        .category-btn.preorder-btn {
            background: rgba(220, 53, 69, 0.3);
            border-color: rgba(220, 53, 69, 0.5);
        }

        .category-btn.preorder-btn:hover, .category-btn.preorder-btn.active {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .stats-bar {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            border: 2px solid #e9ecef;
        }

        .stat-item {
            text-align: center;
            position: relative;
            padding: 10px 20px;
        }

        .stat-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            border-radius: 2px;
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.1);
        }

        .stat-label {
            color: #666;
            font-size: 0.95em;
            margin-top: 8px;
            font-weight: 500;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }

        .section-title {
            font-size: 2em;
            color: #333;
            font-weight: 700;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 5px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            border-radius: 3px;
            box-shadow: 0 2px 8px rgba(139, 69, 19, 0.3);
        }

        .book-count {
            color: #666;
            font-size: 1.05em;
            background: rgba(139, 69, 19, 0.1);
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            padding: 0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 2px solid #e0e0e0;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .book-card:hover {
            box-shadow: 0 12px 35px rgba(139, 69, 19, 0.25);
            transform: translateY(-10px) scale(1.02);
            border-color: #8B4513;
        }

        .book-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
            z-index: 1;
        }

        .book-card:hover::before {
            left: 100%;
        }

        .book-image-wrapper {
            position: relative;
            width: 100%;
            padding-top: 140%;
            background: linear-gradient(135deg, #fafafa 0%, #f0f0f0 100%);
            overflow: hidden;
        }

        .book-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .book-card:hover .book-image {
            transform: scale(1.05);
        }

        .category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75em;
            font-weight: 600;
            z-index: 1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .category-badge.preorder {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 2px 8px rgba(220, 53, 69, 0.4);
            }
            50% {
                box-shadow: 0 4px 16px rgba(220, 53, 69, 0.8);
            }
        }

        .book-info {
            padding: 18px;
        }

        .book-title {
            color: #333;
            font-size: 0.95em;
            margin-bottom: 8px;
            height: 40px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 1.4;
            font-weight: 500;
        }

        .book-author {
            color: #888;
            font-size: 0.85em;
            margin-bottom: 12px;
            height: 20px;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .book-author::before {
            content: '📚';
            font-size: 0.9em;
        }

        .price-section {
            margin-bottom: 12px;
        }

        .current-price {
            color: #8B4513;
            font-size: 1.3em;
            font-weight: bold;
        }

        .checkbox-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px;
            background: linear-gradient(135deg, #FFF8DC 0%, #FAEBD7 100%);
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .checkbox-section:hover {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        }

        .checkbox-section:hover .select-label {
            color: white;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #8B4513;
        }

        .select-label {
            color: #8B4513;
            font-size: 0.95em;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            align-items: center;
            width: 100%;
            justify-content: center;
            order: 3;
        }

        .button-container {
            text-align: center;
            margin-top: 50px;
            padding: 40px 0;
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* เพิ่มสไตล์สำหรับปุ่มตะกร้าสีแดง */
        .cart-btn {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            padding: 14px 35px;
            font-size: 1.05em;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.5);
        }

        .cart-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(220, 53, 69, 0.7);
        }

        .cart-btn::before {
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

        .cart-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .cart-badge {
            background: white;
            color: #dc3545;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8em;
            font-weight: bold;
            margin-left: 5px;
        }

        input[type="submit"], input[type="reset"] {
            color: white;
            border: none;
            padding: 14px 40px;
            font-size: 1.05em;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.5);
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(40, 167, 69, 0.7);
        }

        input[type="reset"] {
            background: linear-gradient(135deg, #6B5D4F 0%, #5D4E37 100%);
            box-shadow: 0 4px 15px rgba(107, 93, 79, 0.4);
        }

        input[type="reset"]:hover {
            background: linear-gradient(135deg, #5D4E37 0%, #4E3E2B 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(107, 93, 79, 0.6);
        }

        /* Modal ตะกร้าสินค้า */
        .cart-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .cart-modal.active {
            display: flex;
        }

        .cart-content {
            background: white;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        .cart-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h2 {
            font-size: 1.8em;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .close-cart {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            font-size: 1.5em;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .close-cart:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .cart-body {
            padding: 20px 30px;
            flex-grow: 1;
            overflow-y: auto;
            max-height: 50vh;
        }

        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 10px;
            border: 1px solid #eee;
        }

        .cart-item-image {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            margin-right: 15px;
        }

        .cart-item-info {
            flex-grow: 1;
        }

        .cart-item-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .cart-item-category {
            font-size: 0.85em;
            color: #888;
            margin-bottom: 5px;
        }

        .cart-item-price {
            color: #8B4513;
            font-weight: bold;
        }

        .cart-item-remove {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .cart-item-remove:hover {
            background: #c82333;
            transform: scale(1.05);
        }

        .cart-empty {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            font-size: 1.1em;
        }

        .cart-footer {
            padding: 20px 30px;
            background: #f8f9fa;
            border-top: 1px solid #eee;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        .cart-total span:last-child {
            color: #8B4513;
            font-weight: bold;
            font-size: 1.3em;
        }

        .cart-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }

        .cart-action-btn {
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cart-checkout {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
        }

        .cart-checkout:hover {
            background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
            transform: translateY(-2px);
        }

        .cart-clear {
            background: #6c757d;
            color: white;
        }

        .cart-clear:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .no-books {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            font-size: 1.2em;
        }

        @media (max-width: 768px) {
            .book-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .section-title {
                font-size: 1.4em;
            }

            .nav-container {
                justify-content: center;
            }

            .category-filter {
                justify-content: center;
            }

            .action-buttons {
                width: 100%;
                justify-content: center;
            }
            
            .cart-content {
                width: 95%;
                max-height: 90vh;
            }
            
            .cart-item {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .cart-item-image {
                margin-right: 0;
            }
            
            .cart-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="image/header-bg.png" alt="Prakasit & Putiwat Book Store" style="width: 100%; height: auto; display: block;">
    </div>

    <div class="nav-bar">
        <div class="nav-container">
            <div class="nav-title">📖 เลือกหมวดหมู่หนังสือ</div>
            <div class="category-filter">
                <button class="category-btn active" onclick="filterBooks('all')">ทั้งหมด</button>
                <?php
                include("connection.php"); 
                
                // Category name mapping
                $categoryNames = array(
                    '000' => 'คอมพิวเตอร์',
                    '100' => 'นิยายแปล',
                    '200' => 'มังงะ,การ์ตูน',
                    '300' => 'ไลท์โนเวล (Light Novel)',
                    '400' => 'หนังสือเตรียมสอบ,แนวข้อสอบ',
                    '500' => 'บ้านและสวน',
                    '600' => 'จิตวิทยา,การพัฒนาตนเอง',
                    '700' => 'หนังสือเด็ก',
                    '800' => 'นิยายแฟนตาซี',
                    '900' => 'พรีออเดอร์'
                );
                
                // Get all categories
                $catQuery = "SELECT DISTINCT category_NAME FROM category ORDER BY category_NAME";
                $catResult = $conn->query($catQuery);
                
                while ($cat = $catResult->fetch_array()) {
                    $catCode = $cat[0];
                    $displayName = isset($categoryNames[$catCode]) ? $categoryNames[$catCode] : $catCode;
                    $buttonClass = ($catCode == '900') ? "category-btn preorder-btn" : "category-btn";
                    echo "<button class='" . $buttonClass . "' onclick=\"filterBooks('" . htmlspecialchars($catCode) . "')\">" . htmlspecialchars($displayName) . "</button>";
                }
                ?>
            </div>
            <div class="action-buttons">
                <!-- ปุ่มตะกร้าสีแดงเพียงปุ่มเดียว (ลบปุ่มล้างข้อมูลออก) -->
                <button class="cart-btn" onclick="showCart()">
                    🛒 ตะกร้าสินค้า
                    <span class="cart-badge" id="cart-badge">0</span>
                </button>
                <!-- ปุ่มล้างข้อมูลถูกลบออกแล้ว -->
            </div>
        </div>
    </div>

    <div class="container">
        <?php
        // Get statistics
        $totalBooksQuery = "SELECT COUNT(*) as total FROM book";
        $totalBooksResult = $conn->query($totalBooksQuery);
        $totalBooks = $totalBooksResult->fetch_array()['total'];

        $totalCategoriesQuery = "SELECT COUNT(DISTINCT category_ID) as total FROM category";
        $totalCategoriesResult = $conn->query($totalCategoriesQuery);
        $totalCategories = $totalCategoriesResult->fetch_array()['total'];
        ?>

        <div class="stats-bar">
            <div class="stat-item">
                <span class="stat-number"><?php echo $totalBooks; ?></span>
                <span class="stat-label">หนังสือทั้งหมด</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo $totalCategories; ?></span>
                <span class="stat-label">หมวดหมู่</span>
            </div>
            <div class="stat-item">
                <span class="stat-number" id="selected-count">0</span>
                <span class="stat-label">เลือกแล้ว</span>
            </div>
        </div>

        <div class="section-header">
            <h2 class="section-title">หนังสือทั้งหมด</h2>
            <span class="book-count">แสดง <span id="display-count"><?php echo $totalBooks; ?></span> รายการ</span>
        </div>
        
        <form name="order" id="orderForm" action="saveorder.php">
            <?php
            // Category name mapping
            $categoryNames = array(
                '000' => 'คอมพิวเตอร์',
                '100' => 'นิยายแปล',
                '200' => 'มังงะ,การ์ตูน',
                '300' => 'ไลท์โนเวล (Light Novel)',
                '400' => 'หนังสือเตรียมสอบ,แนวข้อสอบ',
                '500' => 'บ้านและสวน',
                '600' => 'จิตวิทยา,การพัฒนาตนเอง',
                '700' => 'หนังสือเด็ก',
                '800' => 'นิยายแฟนตาซี',
                '900' => 'พรีออเดอร์'
            );
            
            $query="SELECT book_ID, book_NAME, book_price, category_NAME, book_img FROM book, category WHERE book.category_ID = category.category_ID ORDER BY book_NAME";
            $result=$conn->query($query);
            
            // สร้างอาร์เรย์เก็บข้อมูลหนังสือ
            $booksData = array();
            while ($data = $result->fetch_array()) {
                $booksData[$data[0]] = array(
                    'name' => $data[1],
                    'price' => $data[2],
                    'category' => $data[3],
                    'image' => $data[4]
                );
            }
            ?>
            
            <div class="book-grid" id="bookGrid">
                <?php
                foreach ($booksData as $bookId => $book) {
                    $catCode = $book['category'];
                    $displayCategoryName = isset($categoryNames[$catCode]) ? $categoryNames[$catCode] : $catCode;
                    $badgeClass = ($catCode == '900') ? "category-badge preorder" : "category-badge";
                    
                    echo "<div class='book-card' data-category='" . htmlspecialchars($catCode) . "' data-book-id='" . $bookId . "'>";
                    echo "<div class='book-image-wrapper'>";
                    echo "<div class='" . $badgeClass . "'>" . htmlspecialchars($displayCategoryName) . "</div>";
                    echo "<img src='" . $book['image'] . "' alt='Book' class='book-image'>";
                    echo "</div>";
                    echo "<div class='book-info'>";
                    echo "<div class='book-title'>" . $book['name'] . "</div>";
                    echo "<div class='book-author'>" . htmlspecialchars($displayCategoryName) . "</div>";
                    echo "<div class='price-section'>";
                    echo "<span class='current-price'>฿ " . number_format($book['price'], 2) . "</span>";
                    echo "</div>";
                    echo "<div class='checkbox-section'>";
                    echo "<input type='checkbox' name='chk[]' value='" . $bookId . "' onchange='updateSelectedCount()'>";
                    echo "<span class='select-label'>เลือกซื้อ</span>";
                    echo "</div>";
                    echo "</div></div>";
                }
                ?>
            </div>
        </form>
    </div>

    <!-- ตะกร้าสินค้า Modal -->
    <div class="cart-modal" id="cartModal">
        <div class="cart-content">
            <div class="cart-header">
                <h2>🛒 ตะกร้าสินค้า</h2>
                <button class="close-cart" onclick="hideCart()">×</button>
            </div>
            <div class="cart-body" id="cartBody">
                <div class="cart-empty" id="cartEmpty">ตะกร้าสินค้าว่างเปล่า</div>
                <div class="cart-items" id="cartItems"></div>
            </div>
            <div class="cart-footer">
                <div class="cart-total">
                    <span>รวมทั้งหมด:</span>
                    <span id="cartTotalPrice">฿ 0.00</span>
                </div>
                <div class="cart-actions">
                    <button class="cart-action-btn cart-clear" onclick="clearCart()">ล้างตะกร้า</button>
                    <button class="cart-action-btn cart-checkout" onclick="checkout()">สั่งซื้อ</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ข้อมูลหนังสือจาก PHP
        const booksData = <?php echo json_encode($booksData); ?>;
        let cart = [];
        
        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('input[name="chk[]"]:checked');
            const checkedCount = checkboxes.length;
            document.getElementById('selected-count').textContent = checkedCount;
            document.getElementById('cart-badge').textContent = checkedCount;
            
            // อัปเดตตะกร้า
            cart = Array.from(checkboxes).map(cb => cb.value);
            
            // ถ้าเปิดตะกร้าอยู่ ให้รีเฟรชตะกร้า
            if (document.getElementById('cartModal').classList.contains('active')) {
                renderCart();
            }
        }
        
        function filterBooks(category) {
            const cards = document.querySelectorAll('.book-card');
            const buttons = document.querySelectorAll('.category-btn');
            let visibleCount = 0;
            
            // Update active button
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Filter books
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update count
            document.getElementById('display-count').textContent = visibleCount;
            
            // Show message if no books
            const grid = document.getElementById('bookGrid');
            const existingMsg = document.querySelector('.no-books');
            if (existingMsg) existingMsg.remove();
            
            if (visibleCount === 0) {
                const msg = document.createElement('div');
                msg.className = 'no-books';
                msg.textContent = '😔 ไม่พบหนังสือในหมวดหมู่นี้';
                grid.appendChild(msg);
            }
        }
        
        // แสดงตะกร้าสินค้า
        function showCart() {
            renderCart();
            document.getElementById('cartModal').classList.add('active');
        }
        
        // ซ่อนตะกร้าสินค้า
        function hideCart() {
            document.getElementById('cartModal').classList.remove('active');
        }
        
        // แสดงข้อมูลในตะกร้า
        function renderCart() {
            const cartItemsContainer = document.getElementById('cartItems');
            const cartEmpty = document.getElementById('cartEmpty');
            const cartTotalPrice = document.getElementById('cartTotalPrice');
            
            cartItemsContainer.innerHTML = '';
            
            if (cart.length === 0) {
                cartEmpty.style.display = 'block';
                cartTotalPrice.textContent = '฿ 0.00';
                return;
            }
            
            cartEmpty.style.display = 'none';
            
            let totalPrice = 0;
            
            cart.forEach(bookId => {
                const book = booksData[bookId];
                if (book) {
                    const itemElement = document.createElement('div');
                    itemElement.className = 'cart-item';
                    itemElement.innerHTML = `
                        <img src="${book.image}" alt="${book.name}" class="cart-item-image">
                        <div class="cart-item-info">
                            <div class="cart-item-title">${book.name}</div>
                            <div class="cart-item-category">${getCategoryName(book.category)}</div>
                            <div class="cart-item-price">฿ ${parseFloat(book.price).toFixed(2)}</div>
                        </div>
                        <button class="cart-item-remove" onclick="removeFromCart('${bookId}')">ลบ</button>
                    `;
                    cartItemsContainer.appendChild(itemElement);
                    
                    totalPrice += parseFloat(book.price);
                }
            });
            
            cartTotalPrice.textContent = '฿ ' + totalPrice.toFixed(2);
        }
        
        // ลบหนังสือออกจากตะกร้า
        function removeFromCart(bookId) {
            const checkbox = document.querySelector(`input[name="chk[]"][value="${bookId}"]`);
            if (checkbox) {
                checkbox.checked = false;
                updateSelectedCount();
            }
        }
        
        // ล้างตะกร้าทั้งหมด
        function clearCart() {
            document.querySelectorAll('input[name="chk[]"]:checked').forEach(cb => {
                cb.checked = false;
            });
            updateSelectedCount();
        }
        
        // สั่งซื้อหนังสือ
        function checkout() {
            if (cart.length === 0) {
                alert('กรุณาเลือกหนังสือก่อนสั่งซื้อ');
                return;
            }
            
            document.getElementById('orderForm').submit();
        }
        
        // ฟังก์ชันช่วยเหลือ: แปลงรหัสหมวดหมู่เป็นชื่อ
        function getCategoryName(categoryCode) {
            const categoryNames = {
                '000': 'คอมพิวเตอร์',
                '100': 'นิยายแปล',
                '200': 'มังงะ,การ์ตูน',
                '300': 'ไลท์โนเวล (Light Novel)',
                '400': 'หนังสือเตรียมสอบ,แนวข้อสอบ',
                '500': 'บ้านและสวน',
                '600': 'จิตวิทยา,การพัฒนาตนเอง',
                '700': 'หนังสือเด็ก',
                '800': 'นิยายแฟนตาซี',
                '900': 'พรีออเดอร์'
            };
            return categoryNames[categoryCode] || categoryCode;
        }
        
        // ปิด modal เมื่อคลิกนอกพื้นที่
        document.getElementById('cartModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideCart();
            }
        });
    </script>
</body>
</html>