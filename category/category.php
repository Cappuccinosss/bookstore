<?php  
include("../connection.php");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการหมวดหมู่หนังสือ - Prakasit & Putiwat Book Store</title>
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
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            background: rgba(255, 255, 255, 0.9);
            padding: 25px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.15);
            border: 2px solid var(--gold);
            display: inline-block;
            margin-bottom: 20px;
        }

        .logo h1 {
            color: var(--primary-brown);
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo p {
            color: var(--secondary-brown);
            font-size: 1.1em;
            font-weight: 500;
        }

        /* Page Title */
        .page-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title h2 {
            color: var(--primary-brown);
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .page-title h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--gold) 100%);
            border-radius: 2px;
        }

        .page-title p {
            color: #666;
            font-size: 1.1em;
        }

        /* Action Bar */
        .action-bar {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 25px 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.1);
            border: 2px solid var(--gold);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats {
            display: flex;
            gap: 30px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.2em;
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
            background: linear-gradient(135deg, var(--secondary-brown) 0%, var(--primary-brown) 100%);
        }

        .btn-secondary {
            background: rgba(139, 69, 19, 0.1);
            color: var(--primary-brown);
            border: 2px solid var(--light-brown);
        }

        .btn-secondary:hover {
            background: rgba(139, 69, 19, 0.2);
        }

        /* Search Bar */
        .search-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.1);
            border: 2px solid var(--gold);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #E8D9C5;
            border-radius: 10px;
            font-size: 1em;
            background: white;
            color: #5D4037;
            font-weight: 500;
        }

        .search-box:focus {
            outline: none;
            border-color: var(--gold);
        }

        .search-btn {
            padding: 12px 25px;
            background: linear-gradient(135deg, var(--gold) 0%, #B8860B 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-btn:hover {
            background: linear-gradient(135deg, #B8860B 0%, var(--gold) 100%);
        }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.15);
            overflow: hidden;
            border: 3px solid var(--gold);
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
        .category-table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-table thead {
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
        }

        .category-table th {
            padding: 18px 15px;
            text-align: center;
            color: white;
            font-weight: 600;
            font-size: 1.1em;
            border: none;
        }

        .category-table tbody tr {
            border-bottom: 1px solid rgba(139, 69, 19, 0.1);
        }

        .category-table tbody tr:hover {
            background: rgba(212, 175, 55, 0.05);
        }

        .category-table tbody tr:nth-child(even) {
            background: rgba(245, 230, 211, 0.3);
        }

        .category-table td {
            padding: 16px 15px;
            text-align: center;
            color: #5D4037;
            font-weight: 500;
            border: none;
        }

        .category-id {
            font-weight: 600;
            color: var(--primary-brown);
            background: rgba(212, 175, 55, 0.1);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
        }

        .category-name {
            font-weight: 600;
            color: #5D4037;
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
        }

        .btn-delete {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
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
        }

        .empty-state h3 {
            font-size: 1.8em;
            margin-bottom: 10px;
            color: var(--secondary-brown);
        }

        .empty-state p {
            font-size: 1.1em;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                max-width: 95%;
            }
            
            .logo h1 {
                font-size: 2em;
            }
            
            .page-title h2 {
                font-size: 1.8em;
            }
            
            .action-bar {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .stats {
                width: 100%;
                justify-content: space-around;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: center;
            }
            
            .search-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .search-box {
                width: 100%;
            }
            
            .search-btn {
                width: 100%;
                justify-content: center;
            }
            
            .category-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .logo {
                padding: 20px;
            }
            
            .logo h1 {
                font-size: 1.6em;
            }
            
            .page-title h2 {
                font-size: 1.4em;
            }
            
            .action-bar {
                padding: 20px;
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
            
            .action-buttons-cell {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-action {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Page Title -->
        <div class="page-title">
            <h2>จัดการหมวดหมู่หนังสือ</h2>
            <p>เพิ่ม แก้ไข หรือลบหมวดหมู่หนังสือในระบบ</p>
        </div>

        <!-- Action Bar -->
        <?php
        $sql_count = "SELECT COUNT(*) as total FROM category";
        $result_count = $conn->query($sql_count);
        $count_data = $result_count->fetch_assoc();
        $total_categories = $count_data['total'];
        
        $sql_books = "SELECT COUNT(*) as books FROM book";
        $result_books = $conn->query($sql_books);
        $books_data = $result_books->fetch_assoc();
        $total_books = $books_data['books'];
        ?>
        
        <div class="action-bar">
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total_categories; ?></div>
                    <div class="stat-label">หมวดหมู่ทั้งหมด</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total_books; ?></div>
                    <div class="stat-label">จำนวนหนังสือ</div>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="input.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i>
                    เพิ่มหมวดหมู่ใหม่
                </a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <input type="text" 
                   id="searchInput" 
                   class="search-box" 
                   placeholder="ค้นหาหมวดหมู่หนังสือ...">
            <button class="search-btn" id="searchBtn">
                <i class="fas fa-search"></i>
                ค้นหา
            </button>
            <button class="search-btn" id="clearSearch" style="background: linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%);">
                <i class="fas fa-times"></i>
                ล้างการค้นหา
            </button>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <?php 
            $sql = "SELECT * FROM category ORDER BY category_ID DESC";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0):
            ?>
            
            <table class="category-table">
                <thead>
                    <tr>
                        <th width="15%">ลำดับ</th>
                        <th width="55%">ชื่อหมวดหมู่</th>
                        <th width="15%">จัดการ</th>
                        <th width="15%">ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody id="categoryTableBody">
                    <?php 
                    while ($data = $result->fetch_assoc()): 
                    ?>
                    <tr data-name="<?php echo htmlspecialchars($data["category_NAME"]); ?>">
                        <td>
                            <span class="category-id">#<?php echo str_pad($data["category_ID"], 3, '0', STR_PAD_LEFT); ?></span>
                        </td>
                        <td>
                            <span class="category-name"><?php echo htmlspecialchars($data["category_NAME"]); ?></span>
                        </td>
                        <td>
                            <div class="action-buttons-cell">
                                <a href='edit.php?id=<?php echo $data["category_ID"]; ?>' 
                                   class='btn-action btn-edit'>
                                    <i class="fas fa-edit"></i>
                                    แก้ไข
                                </a>
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons-cell">
                                <a href='delete.php?id=<?php echo $data["category_ID"]; ?>' 
                                   class='btn-action btn-delete'
                                   onclick="return confirmDelete(<?php echo $data['category_ID']; ?>, '<?php echo htmlspecialchars($data['category_NAME']); ?>')">
                                    <i class="fas fa-trash-alt"></i>
                                    ลบ
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <?php else: ?>
            
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>ไม่พบข้อมูลหมวดหมู่</h3>
                <p>ยังไม่มีหมวดหมู่ในระบบ กรุณาเพิ่มหมวดหมู่ใหม่</p>
                <a href="add_category.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-plus-circle"></i>
                    เพิ่มหมวดหมู่แรก
                </a>
            </div>
            
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Confirm delete function
        function confirmDelete(id, name) {
            return confirm(`คุณแน่ใจว่าต้องการลบหมวดหมู่ "${name}"?\n\nหมายเหตุ: การลบหมวดหมู่จะไม่สามารถกู้คืนได้`);
        }
        
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchBtn = document.getElementById('searchBtn');
            const clearSearchBtn = document.getElementById('clearSearch');
            const rows = document.querySelectorAll('#categoryTableBody tr');
            
            function performSearch() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                
                rows.forEach(row => {
                    const categoryName = row.querySelector('.category-name').textContent.toLowerCase();
                    const categoryId = row.querySelector('.category-id').textContent.toLowerCase();
                    
                    if (categoryName.includes(searchTerm) || categoryId.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            searchBtn.addEventListener('click', performSearch);
            
            searchInput.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') {
                    performSearch();
                }
            });
            
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                rows.forEach(row => {
                    row.style.display = '';
                });
            });
            
            // Add search on input change
            searchInput.addEventListener('input', function() {
                if (this.value.trim() === '') {
                    performSearch();
                }
            });
        });
    </script>
</body>
</html>