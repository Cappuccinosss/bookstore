<?php
// เปิดใช้งาน Session ด้านบนสุดเพื่อดึงค่าจากระบบล็อกอิน
session_start();

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Store - Prakasit & Putiwat</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* สไตล์สำหรับปุ่ม Login สีเขียว */
        .login-btn {
            background: linear-gradient(135deg, #28a745 0%, #218838 100%);
            color: white;
            border: none;
            padding: 14px 25px;
            font-size: 1.05em;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
            text-decoration: none;
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(40, 167, 69, 0.6);
        }

        /* สไตล์สำหรับปุ่ม Logout สีแดง */
        .logout-btn {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            border: none;
            padding: 14px 25px;
            font-size: 1.05em;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
            text-decoration: none;
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(220, 53, 69, 0.6);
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
                <button class="category-btn active" onclick="filterBooks('all', this)">ทั้งหมด</button>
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
                    echo "<button class='" . $buttonClass . "' onclick=\"filterBooks('" . htmlspecialchars($catCode) . "', this)\">" . htmlspecialchars($displayName) . "</button>";
                }
                ?>
            </div>
            <div class="action-buttons">
                <button class="cart-btn" onclick="showCart()">
                    🛒 ตะกร้าสินค้า
                    <span class="cart-badge" id="cart-badge">0</span>
                </button>
                
                <?php
                // เปลี่ยนมาเช็กตัวแปร $_SESSION['login'] ให้ตรงกับระบบล็อกอินของคุณ
                if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
                    // ถ้าล็อกอินแล้ว -> แสดงปุ่ม Logout สีแดงแทนที่
                    echo '<a href="logout.php" class="logout-btn">❌ ออกจากระบบ</a>';
                } else {
                    // ถ้ายังไม่ได้ล็อกอิน -> แสดงปุ่ม Login สีเขียว
                    echo '<a href="form_login.php" class="login-btn">👤 เข้าสู่ระบบ</a>';
                }
                ?>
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
            $query = "SELECT book_ID, book_NAME, book_price, category_NAME, book_img FROM book, category WHERE book.category_ID = category.category_ID ORDER BY book_NAME";
            $result = $conn->query($query);
            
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
        const booksData = <?php echo json_encode($booksData); ?>;
        let cart = [];
        
        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('input[name="chk[]"]:checked');
            const checkedCount = checkboxes.length;
            document.getElementById('selected-count').textContent = checkedCount;
            document.getElementById('cart-badge').textContent = checkedCount;
            
            cart = Array.from(checkboxes).map(cb => cb.value);
            
            if (document.getElementById('cartModal').classList.contains('active')) {
                renderCart();
            }
        }
        
        function filterBooks(category, buttonElement) {
            const cards = document.querySelectorAll('.book-card');
            const buttons = document.querySelectorAll('.category-btn');
            let visibleCount = 0;
            
            buttons.forEach(btn => btn.classList.remove('active'));
            if (buttonElement) {
                buttonElement.classList.add('active');
            }
            
            cards.forEach(card => {
                if (category === 'all' || card.dataset.category === category) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            document.getElementById('display-count').textContent = visibleCount;
            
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
        
        function showCart() {
            renderCart();
            document.getElementById('cartModal').classList.add('active');
        }
        
        function hideCart() {
            document.getElementById('cartModal').classList.remove('active');
        }
        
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
        
        function removeFromCart(bookId) {
            const checkbox = document.querySelector(`input[name="chk[]"][value="${bookId}"]`);
            if (checkbox) {
                checkbox.checked = false;
                updateSelectedCount();
            }
        }
        
        function clearCart() {
            document.querySelectorAll('input[name="chk[]"]:checked').forEach(cb => {
                cb.checked = false;
            });
            updateSelectedCount();
        }
        
        function checkout() {
            if (cart.length === 0) {
                alert('กรุณาเลือกหนังสือก่อนสั่งซื้อ');
                return;
            }
            document.getElementById('orderForm').submit();
        }
        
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
    </script>
</body>
</html>