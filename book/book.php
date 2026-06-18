<?php  
include("../connection.php"); 
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลหนังสือ - Prakasit & Putiwat Book Store</title>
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
            --warning-orange: #f39c12;
            --error-red: #e74c3c;
            --light-gray: #f8f9fa;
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
            padding: 30px;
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
                radial-gradient(circle at 20% 80%, rgba(212, 175, 55, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.08) 0%, transparent 50%),
                url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="none"/><path d="M25,25 L75,25 M25,50 L75,50 M25,75 L75,75" stroke="%238B4513" stroke-opacity="0.03" stroke-width="1"/></svg>');
            background-size: cover, cover, 200px;
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            animation: fadeIn 0.8s ease;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            padding: 25px 40px;
            border-radius: 20px 20px 0 0;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.3);
            margin-bottom: 5px;
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--gold) 0%, transparent 100%);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .title-section h1 {
            font-size: 2.8em;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .title-section h1 i {
            color: var(--gold);
            animation: floatBook 4s ease-in-out infinite;
        }

        .title-section p {
            font-size: 1.1em;
            opacity: 0.9;
            font-weight: 300;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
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
            background: linear-gradient(135deg, var(--gold) 0%, var(--secondary-brown) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        /* Table Container */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 0 0 20px 20px;
            box-shadow: 0 15px 40px rgba(139, 69, 19, 0.2);
            overflow: hidden;
            padding: 30px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        /* Table Styles */
        .book-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0 auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .book-table thead {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
        }

        .book-table th {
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

        .book-table th:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 25%;
            height: 50%;
            width: 1px;
            background: rgba(255, 255, 255, 0.3);
        }

        .book-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        }

        .book-table tbody tr:hover {
            background: rgba(212, 175, 55, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.1);
        }

        .book-table tbody tr:nth-child(even) {
            background: rgba(245, 230, 211, 0.3);
        }

        .book-table tbody tr:nth-child(even):hover {
            background: rgba(212, 175, 55, 0.08);
        }

        .book-table td {
            padding: 18px 15px;
            text-align: center;
            color: #5D4037;
            font-weight: 500;
            border: none;
            vertical-align: middle;
        }

        .book-table td:first-child {
            font-weight: 600;
            color: var(--primary-brown);
        }

        /* Book Image */
        .book-image {
            width: 80px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid rgba(212, 175, 55, 0.3);
        }

        .book-image:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Action Buttons */
        .action-buttons-cell {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-action {
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.9em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-edit {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #2980b9 0%, #3498db 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-delete {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .price-tag {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            box-shadow: 0 3px 8px rgba(39, 174, 96, 0.2);
        }

        .category-badge {
            background: rgba(212, 175, 55, 0.15);
            color: var(--primary-brown);
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #7A6855;
        }

        .empty-state i {
            font-size: 4em;
            color: var(--light-brown);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.8em;
            margin-bottom: 10px;
            color: var(--secondary-brown);
        }

        .empty-state p {
            font-size: 1.1em;
            opacity: 0.8;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes floatBook {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-10px) rotate(5deg);
            }
        }

        /* Stats Bar */
        .stats-bar {
            display: flex;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .stat-item {
            text-align: center;
            flex: 1;
        }

        .stat-value {
            font-size: 2.5em;
            font-weight: 700;
            color: var(--primary-brown);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9em;
            color: #7A6855;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .container {
                max-width: 95%;
            }
        }

        @media (max-width: 992px) {
            .book-table {
                display: block;
                overflow-x: auto;
            }
            
            .header-content {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .header {
                padding: 20px;
            }
            
            .title-section h1 {
                font-size: 2.2em;
            }
            
            .table-container {
                padding: 20px;
            }
            
            .stats-bar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .title-section h1 {
                font-size: 1.8em;
                flex-direction: column;
                gap: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .action-buttons-cell {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }

        /* Floating books */
        .floating-book {
            position: absolute;
            font-size: 2em;
            opacity: 0.1;
            animation: floatBook 8s ease-in-out infinite;
            z-index: -1;
        }

        .fb-1 { top: 10%; left: 5%; animation-delay: 0s; }
        .fb-2 { top: 25%; right: 8%; animation-delay: 2s; }
        .fb-3 { bottom: 20%; left: 10%; animation-delay: 4s; }
        .fb-4 { bottom: 15%; right: 5%; animation-delay: 6s; }
        .fb-5 { top: 50%; left: 15%; animation-delay: 8s; }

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
    </style>
</head>
<body>
    <!-- Floating books -->
    <div class="floating-book fb-1">📚</div>
    <div class="floating-book fb-2">📖</div>
    <div class="floating-book fb-3">📘</div>
    <div class="floating-book fb-4">📗</div>
    <div class="floating-book fb-5">📙</div>

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="title-section">
                    <h1>
                        <i class="fas fa-book"></i>
                        จัดการข้อมูลหนังสือ
                    </h1>
                    <p>Prakasit & Putiwat Book Store - ระบบจัดการหนังสือ</p>
                </div>
                
                <div class="action-buttons">
                    <a href="input.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i>
                        เพิ่มหนังสือใหม่
                    </a>
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Bar -->
        <?php
        $sql_count = "SELECT COUNT(*) as total FROM book";
        $result_count = $conn->query($sql_count);
        $count_data = $result_count->fetch_assoc();
        $total_books = $count_data['total'];
        
        $sql_categories = "SELECT COUNT(DISTINCT category_ID) as categories FROM book";
        $result_categories = $conn->query($sql_categories);
        $cat_data = $result_categories->fetch_assoc();
        $total_categories = $cat_data['categories'];
        
        $sql_price = "SELECT SUM(book_price) as total_price FROM book";
        $result_price = $conn->query($sql_price);
        $price_data = $result_price->fetch_assoc();
        $total_price = $price_data['total_price'] ? number_format($price_data['total_price'], 2) : '0.00';
        ?>
        
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-value"><?php echo $total_books; ?></div>
                <div class="stat-label">จำนวนหนังสือทั้งหมด</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?php echo $total_categories; ?></div>
                <div class="stat-label">หมวดหมู่</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">฿<?php echo $total_price; ?></div>
                <div class="stat-label">มูลค่ารวมทั้งหมด</div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <?php 
            $sql = "SELECT book_ID, book_NAME, book_price, category_NAME, book_img 
                    FROM book, category 
                    WHERE book.category_ID = category.category_ID 
                    ORDER BY book_ID DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0):
            ?>
            
            <table class="book-table">
                <thead>
                    <tr>
                        <th width="8%">ลำดับ</th>
                        <th width="25%">ชื่อหนังสือ</th>
                        <th width="12%">ราคาหนังสือ</th>
                        <th width="18%">หมวดหนังสือ</th>
                        <th width="15%">รูปหนังสือ</th>
                        <th width="11%">จัดการ</th>
                        <th width="11%">ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    while ($data = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td>
                            <span class="book-id">#<?php echo str_pad($data["book_ID"], 3, '0', STR_PAD_LEFT); ?></span>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($data["book_NAME"]); ?></strong>
                        </td>
                        <td>
                            <span class="price-tag">฿<?php echo number_format($data["book_price"], 2); ?></span>
                        </td>
                        <td>
                            <span class="category-badge"><?php echo htmlspecialchars($data["category_NAME"]); ?></span>
                        </td>
                        <td>
                            <?php if($data["book_img"]): ?>
                            <img src="../<?php echo htmlspecialchars($data["book_img"]); ?>" 
                                 alt="<?php echo htmlspecialchars($data["book_NAME"]); ?>" 
                                 class="book-image"
                                 onerror="this.src='https://via.placeholder.com/80x100?text=No+Image'">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/80x100?text=No+Image" 
                                 alt="No Image" 
                                 class="book-image">
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons-cell">
                                <a href='edit.php?id=<?php echo $data["book_ID"]; ?>' 
                                   class='btn-action btn-edit'>
                                    <i class="fas fa-edit"></i>
                                    แก้ไข
                                </a>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons-cell">
                                <a href='delete.php?id=<?php echo $data["book_ID"]; ?>' 
                                   class='btn-action btn-delete'
                                   onclick="return confirm('คุณแน่ใจว่าต้องการลบหนังสือนี้?');">
                                    <i class="fas fa-trash-alt"></i>
                                    ลบ
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                    $counter++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
            
            <?php else: ?>
            
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>ไม่พบข้อมูลหนังสือ</h3>
                <p>ยังไม่มีหนังสือในระบบ กรุณาเพิ่มหนังสือใหม่</p>
                <a href="add_book.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-plus-circle"></i>
                    เพิ่มหนังสือเล่มแรก
                </a>
            </div>
            
            <?php endif; ?>
            
            <?php $conn->close(); ?>
        </div>
    </div>

    <script>
        // Add animation to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.book-table tbody tr');
            
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
                row.style.animation = 'fadeIn 0.5s ease forwards';
                row.style.opacity = '0';
            });
            
            // Confirm delete
            const deleteButtons = document.querySelectorAll('.btn-delete');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('คุณแน่ใจว่าต้องการลบหนังสือนี้?\nการลบข้อมูลนี้จะไม่สามารถกู้คืนได้')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Add CSS for row animation
            const style = document.createElement('style');
            style.textContent = `
                .book-table tbody tr {
                    animation: fadeIn 0.5s ease forwards;
                    opacity: 0;
                }
                
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: translateY(10px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
</body>
</html>