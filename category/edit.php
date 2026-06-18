<?php 
// Start output buffering
ob_start();

// Include database connection
include("../connection.php");

// Get parameters
$id = isset($_GET['id']) ? $_GET['id'] : '';
$update = isset($_GET['update']) ? $_GET['update'] : '';

// Initialize variables
$category_ID = '';
$category_NAME = '';
$form_submitted = false;
$success_message = '';
$error_message = '';

// Load category data for editing
if(isset($id) && !empty($id)) {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "SELECT * FROM category WHERE category_ID = '$id'";
    $result = $conn->query($sql);
    
    if($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $category_ID = $data['category_ID'];
        $category_NAME = $data['category_NAME'];
    } else {
        $error_message = "ไม่พบข้อมูลหมวดหมู่ที่ต้องการแก้ไข";
    }
}

// Process update
if(isset($update) && !empty($update)) {
    $form_submitted = true;
    
    // Get form data
    $category_ID = isset($_GET['category_ID']) ? mysqli_real_escape_string($conn, $_GET['category_ID']) : '';
    $category_NAME = isset($_GET['category_NAME']) ? trim(mysqli_real_escape_string($conn, $_GET['category_NAME'])) : '';
    $original_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
    
    // Validate data
    if(empty($category_NAME)) {
        $error_message = "กรุณากรอกชื่อหมวดหมู่";
    } else {
        // Update category
        $query = "UPDATE category SET category_NAME = '$category_NAME' WHERE category_ID = '$original_id'";
        $result = $conn->query($query);
        
        if($result) {
            $success_message = "แก้ไขข้อมูลหมวดหมู่ <strong>{$category_NAME}</strong> เรียบร้อยแล้ว";
            // Refresh the data after update
            $category_ID = $original_id;
        } else {
            $error_message = "เกิดข้อผิดพลาดในการแก้ไขข้อมูล: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลหมวดหมู่หนังสือ - Prakasit & Putiwat Book Store</title>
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
            max-width: 600px;
            margin: 0 auto;
            animation: slideUp 0.8s ease;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo {
            background: rgba(255, 255, 255, 0.9);
            padding: 25px 40px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.2);
            border: 2px solid var(--gold);
            display: inline-block;
            margin-bottom: 20px;
        }

        .logo h1 {
            color: var(--primary-brown);
            font-size: 2.8em;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(139, 69, 19, 0.2);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .logo p {
            color: var(--secondary-brown);
            font-size: 1.1em;
            opacity: 0.9;
            font-weight: 500;
        }

        /* Page Title */
        .page-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title h2 {
            color: var(--primary-brown);
            font-size: 2.4em;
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
            margin-top: 10px;
        }

        /* Form Container */
        .form-container {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.95) 0%, 
                rgba(255, 248, 225, 0.9) 100%);
            border-radius: 25px;
            padding: 40px 50px;
            box-shadow: 0 15px 40px rgba(139, 69, 19, 0.3);
            border: 3px solid var(--gold);
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
        }

        /* Form Styles */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 25px;
            align-items: center;
        }

        .col-25 {
            flex: 0 0 25%;
            padding-right: 20px;
            text-align: right;
            color: var(--primary-brown);
            font-weight: 600;
            font-size: 1.1em;
            position: relative;
        }

        .col-25::after {
            content: ':';
            position: absolute;
            right: 20px;
        }

        .col-75 {
            flex: 0 0 75%;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #E8D9C5;
            border-radius: 12px;
            font-size: 1.1em;
            background: linear-gradient(to bottom, 
                rgba(255, 253, 248, 0.9), 
                rgba(255, 248, 240, 0.8));
            transition: all 0.3s ease;
            color: #5D4037;
            font-weight: 500;
            box-shadow: inset 0 2px 5px rgba(139, 69, 19, 0.05);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 
                0 0 0 4px rgba(212, 175, 55, 0.25),
                0 5px 15px rgba(139, 69, 19, 0.1);
            background: white;
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: #B8A99A;
            opacity: 0.8;
        }

        .form-input[readonly] {
            background: #f0f0f0;
            color: #666;
            cursor: not-allowed;
            border-color: #ccc;
        }

        /* Button Group */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #F0E6D6;
        }

        .btn {
            padding: 16px 35px;
            border: none;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            min-width: 180px;
            justify-content: center;
        }

        .btn-update {
            background: linear-gradient(135deg, 
                var(--primary-brown) 0%, 
                var(--secondary-brown) 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.3);
        }

        .btn-update:hover {
            background: linear-gradient(135deg, 
                var(--secondary-brown) 0%, 
                var(--primary-brown) 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(139, 69, 19, 0.4);
        }

        .btn-reset {
            background: rgba(139, 69, 19, 0.1);
            color: var(--primary-brown);
            border: 2px solid var(--light-brown);
        }

        .btn-reset:hover {
            background: rgba(139, 69, 19, 0.2);
            transform: translateY(-2px);
        }

        .btn-back {
            background: rgba(212, 175, 55, 0.15);
            color: var(--primary-brown);
            text-decoration: none;
            border: 2px solid rgba(212, 175, 55, 0.3);
        }

        .btn-back:hover {
            background: rgba(212, 175, 55, 0.25);
            transform: translateY(-2px);
        }

        /* Success Message */
        .success-container {
            background: linear-gradient(135deg, 
                rgba(232, 246, 239, 0.95) 0%, 
                rgba(212, 239, 223, 0.9) 100%);
            border-radius: 25px;
            padding: 60px 40px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(139, 69, 19, 0.3);
            border: 3px solid var(--success-green);
            backdrop-filter: blur(10px);
            animation: fadeIn 0.8s ease;
        }

        .success-icon {
            font-size: 4em;
            color: var(--success-green);
            margin-bottom: 20px;
            animation: bounce 1s ease infinite alternate;
        }

        .success-title {
            color: var(--success-green);
            font-size: 2.2em;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .success-message {
            color: #5D4037;
            font-size: 1.2em;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .success-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        /* Error Message */
        .error-container {
            background: linear-gradient(135deg, 
                rgba(251, 234, 234, 0.95) 0%, 
                rgba(250, 212, 212, 0.9) 100%);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            border: 2px solid var(--error-red);
            animation: fadeIn 0.5s ease;
        }

        .error-title {
            color: var(--error-red);
            font-size: 1.3em;
            margin-bottom: 10px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Animations */
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes bounce {
            0% {
                transform: translateY(0) scale(1);
            }
            100% {
                transform: translateY(-20px) scale(1.1);
            }
        }

        /* Floating items */
        .floating-items {
            position: absolute;
            font-size: 2em;
            opacity: 0.1;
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
        @media (max-width: 768px) {
            .container {
                max-width: 95%;
            }
            
            .form-container {
                padding: 30px;
            }
            
            .logo {
                padding: 20px 30px;
            }
            
            .logo h1 {
                font-size: 2.2em;
            }
            
            .page-title h2 {
                font-size: 2em;
            }
            
            .row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .col-25 {
                flex: none;
                text-align: left;
                margin-bottom: 10px;
                padding-right: 0;
            }
            
            .col-25::after {
                content: '';
            }
            
            .col-75 {
                flex: none;
            }
            
            .button-group {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                min-width: auto;
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .form-container {
                padding: 25px 20px;
            }
            
            .logo h1 {
                font-size: 1.8em;
                flex-direction: column;
                gap: 10px;
            }
            
            .page-title h2 {
                font-size: 1.6em;
            }
            
            .form-input {
                padding: 14px 16px;
            }
            
            .btn {
                padding: 14px 25px;
            }
            
            .floating-items {
                display: none;
            }
        }

        /* Validation Styles */
        .form-input.error {
            border-color: var(--error-red);
            background: rgba(231, 76, 60, 0.05);
        }

        .error-message {
            color: var(--error-red);
            font-size: 0.9em;
            margin-top: 5px;
            display: none;
            font-weight: 500;
        }

        .required::before {
            content: '*';
            color: var(--error-red);
            margin-right: 5px;
        }

        /* Loading State */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Category ID Badge */
        .category-id-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary-brown) 0%, var(--secondary-brown) 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1em;
            box-shadow: 0 3px 10px rgba(139, 69, 19, 0.2);
        }
    </style>
</head>
<body>
    <!-- Floating items -->
    <div class="floating-items item-1">📚</div>
    <div class="floating-items item-2">📖</div>
    <div class="floating-items item-3">✏️</div>
    <div class="floating-items item-4">📝</div>

    <div class="container">
        <?php if(!empty($error_message) && $error_message !== "ไม่พบข้อมูลหมวดหมู่ที่ต้องการแก้ไข"): ?>
            <!-- Error Messages --><?php  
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
            <div class="error-container">
                <h3 class="error-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    เกิดข้อผิดพลาด
                </h3>
                <p><?php echo $error_message; ?></p>
            </div>
        <?php endif; ?>

        <?php if($form_submitted && !empty($success_message)): ?>
            <!-- Success Message -->
            <div class="success-container">
                <div class="success-icon">✓</div>
                <h2 class="success-title">แก้ไขข้อมูลสำเร็จ!</h2>
                <p class="success-message"><?php echo $success_message; ?></p>
                <div class="success-actions">
                    <a href="edit.php?id=<?php echo $category_ID; ?>" class="btn btn-update">
                        <i class="fas fa-edit"></i>
                        แก้ไขข้อมูลต่อ
                    </a>
                    <a href="category.php" class="btn btn-back">
                        <i class="fas fa-list"></i>
                        ดูรายการหมวดหมู่ทั้งหมด
                    </a>
                </div>
            </div>
        <?php elseif(empty($category_ID) && !empty($error_message)): ?>
            <!-- Not Found Message -->
            <div class="error-container" style="text-align: center;">
                <div style="font-size: 4em; color: var(--error-red); margin-bottom: 20px;">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="error-title">ไม่พบข้อมูลที่ต้องการ</h3>
                <p><?php echo $error_message; ?></p>
                <div class="button-group" style="margin-top: 30px;">
                    <a href="category.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i>
                        กลับไปหน้ารายการ
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Form -->
            <div class="form-container">
                <div class="page-title">
                    <h2>แก้ไขข้อมูลหมวดหมู่หนังสือ</h2>
                    <p>แก้ไขข้อมูลหมวดหมู่ <span class="category-id-badge">#<?php echo str_pad($category_ID, 3, '0', STR_PAD_LEFT); ?></span></p>
                </div>
                
                <form action="" method="get" id="categoryForm">
                    <!-- Hidden field for original ID -->
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($category_ID); ?>">
                    
                    <!-- รหัสหมวดหมู่ (Read Only) -->
                    <div class="row">
                        <div class="col-25">
                            <label for="category_ID">รหัสหมวดหมู่</label>
                        </div>
                        <div class="col-75">
                            <input type="text" 
                                   id="category_ID" 
                                   name="category_ID" 
                                   class="form-input"
                                   value="<?php echo htmlspecialchars($category_ID); ?>"
                                   readonly>
                            <small style="display: block; margin-top: 8px; color: #7A6855; font-size: 0.9em;">
                                <i class="fas fa-info-circle"></i> รหัสหมวดหมู่ไม่สามารถแก้ไขได้
                            </small>
                        </div>
                    </div>
                    
                    <!-- ชื่อหมวดหมู่ -->
                    <div class="row">
                        <div class="col-25">
                            <label for="category_NAME" class="required">ชื่อหมวดหมู่</label>
                        </div>
                        <div class="col-75">
                            <input type="text" 
                                   id="category_NAME" 
                                   name="category_NAME" 
                                   class="form-input" 
                                   placeholder="ป้อนชื่อหมวดหมู่ เช่น นิยาย, การ์ตูน, วิทยาศาสตร์"
                                   required
                                   maxlength="100"
                                   value="<?php echo htmlspecialchars($category_NAME); ?>">
                            <div class="error-message" id="category_NAME_error"></div>
                        </div>
                    </div>
                    
                    <!-- Hidden field for update -->
                    <input type="hidden" name="update" value="1">
                    
                    <!-- Button Group -->
                    <div class="button-group">
                        <button type="submit" name="update" class="btn btn-update" id="submitBtn">
                            <i class="fas fa-save"></i>
                            อัปเดตข้อมูล
                        </button>
                        <button type="reset" class="btn btn-reset" onclick="resetForm()">
                            <i class="fas fa-undo"></i>
                            คืนค่าข้อมูล
                        </button>
                        <a href="category.php" class="btn btn-back">
                            <i class="fas fa-times"></i>
                            ยกเลิก
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Form validation
        document.getElementById('categoryForm')?.addEventListener('submit', function(e) {
            const categoryName = document.getElementById('category_NAME');
            const errorMessage = document.getElementById('category_NAME_error');
            
            // Clear previous error
            categoryName.classList.remove('error');
            errorMessage.style.display = 'none';
            
            // Validate category name
            if (!categoryName.value.trim()) {
                e.preventDefault();
                categoryName.classList.add('error');
                errorMessage.textContent = 'กรุณากรอกชื่อหมวดหมู่';
                errorMessage.style.display = 'block';
                categoryName.focus();
                return;
            }
            
            if (categoryName.value.trim().length < 2) {
                e.preventDefault();
                categoryName.classList.add('error');
                errorMessage.textContent = 'ชื่อหมวดหมู่ต้องมีความยาวอย่างน้อย 2 ตัวอักษร';
                errorMessage.style.display = 'block';
                categoryName.focus();
                return;
            }
            
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            const originalHtml = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="loading"></span> กำลังอัปเดตข้อมูล...';
            submitBtn.disabled = true;
        });
        
        // Reset form (restore original values)
        function resetForm() {
            const categoryName = document.getElementById('category_NAME');
            const errorMessage = document.getElementById('category_NAME_error');
            
            categoryName.classList.remove('error');
            errorMessage.style.display = 'none';
            
            // Restore original value from PHP
            categoryName.value = "<?php echo htmlspecialchars($category_NAME, ENT_QUOTES); ?>";
        }
        
        // Auto focus on input
        document.addEventListener('DOMContentLoaded', function() {
            const categoryName = document.getElementById('category_NAME');
            if (categoryName) {
                categoryName.focus();
                categoryName.select();
            }
            
            // Check if there was an error
            const errorInput = document.querySelector('.form-input.error');
            if (errorInput) {
                errorInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                errorInput.focus();
            }
        });
        
        // Real-time validation
        document.getElementById('category_NAME')?.addEventListener('input', function() {
            const errorMessage = document.getElementById('category_NAME_error');
            const value = this.value.trim();
            
            if (value.length > 0 && value.length < 2) {
                this.classList.add('error');
                errorMessage.textContent = 'ชื่อหมวดหมู่ต้องมีความยาวอย่างน้อย 2 ตัวอักษร';
                errorMessage.style.display = 'block';
            } else {
                this.classList.remove('error');
                errorMessage.style.display = 'none';
            }
        });
        
        // Confirm before leaving if changes were made
        let originalCategoryName = "<?php echo htmlspecialchars($category_NAME, ENT_QUOTES); ?>";
        
        window.addEventListener('beforeunload', function(e) {
            const currentCategoryName = document.getElementById('category_NAME').value;
            
            if (currentCategoryName !== originalCategoryName) {
                e.preventDefault();
                e.returnValue = 'คุณมีข้อมูลที่ยังไม่ได้บันทึก คุณแน่ใจว่าต้องการออกจากหน้านี้หรือไม่?';
            }
        });
        
        // Prevent form reset from clearing original data
        document.querySelector('button[type="reset"]').addEventListener('click', function(e) {
            if(confirm('คุณแน่ใจว่าต้องการคืนค่าข้อมูลเป็นค่าเดิม?')) {
                resetForm();
            } else {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
<?php
// Close database connection
if(isset($conn)) {
    $conn->close();
}

// End output buffering
ob_end_flush();
?>