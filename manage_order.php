<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลการเข้าพัก - StayManager</title>
    <!-- Google Fonts for clean minimalist typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-main: #f8fafc;
            --surface: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --danger-color: #ef4444;
            --radius-sm: 6px;
            --radius-md: 10px;
            --shadow-subtle: 0 1px 3px rgba(0,0,0,0.03), 0 1px 2px rgba(0,0,0,0.02);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* --- Navbar Minimalist --- */
        .navbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1080px;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-logo {
            font-weight: 600;
            font-size: 1.15rem;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.01em;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 1.75rem;
            align-items: center;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 0.9rem;
            font-weight: 400;
            transition: color 0.15s ease;
        }

        .nav-link:hover, 
        .nav-link.active {
            color: var(--text-primary);
            font-weight: 500;
        }

        .nav-link.btn-add {
            background-color: var(--text-primary);
            color: #ffffff !important;
            padding: 0.4rem 0.85rem;
            border-radius: var(--radius-sm);
            font-weight: 400;
            transition: background-color 0.15s ease;
        }

        .nav-link.btn-add:hover {
            background-color: #334155;
        }

        /* --- Layout Container --- */
        .main-container {
            max-width: 1080px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        /* --- Header Section --- */
        .page-header {
            margin-bottom: 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: var(--text-primary);
        }

        .page-subtitle {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-top: 0.15rem;
        }

        /* --- Table Styling --- */
        .table-card {
            background-color: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            overflow-x: auto;
            box-shadow: var(--shadow-subtle);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        thead {
            background-color: #f8fafc;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            padding: 0.85rem 1.25rem;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.02em;
            color: var(--text-secondary);
        }

        td {
            padding: 0.9rem 1.25rem;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background-color 0.15s ease;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Cell Specifics */
        .order-id {
            font-family: ui-monospace, SFMono-Regular, monospace;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .guest-name {
            font-weight: 500;
        }

        .room-badge {
            display: inline-block;
            padding: 0.15rem 0.55rem;
            background-color: #f1f5f9;
            color: #334155;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            border: 1px solid var(--border-color);
        }

        .img-thumb {
            width: 42px;
            height: 42px;
            object-fit: cover;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            display: block;
            background-color: #f1f5f9;
        }

        /* --- Action Buttons --- */
        .btn-action {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            padding: 0.3rem 0.65rem;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            font-weight: 400;
            transition: all 0.15s ease;
            margin-right: 0.25rem;
        }

        .btn-edit {
            background-color: var(--surface);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        .btn-edit:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }

        .btn-delete {
            background-color: #fef2f2;
            color: var(--danger-color);
            border: 1px solid #fecaca;
        }

        .btn-delete:hover {
            background-color: var(--danger-color);
            color: #ffffff;
            border-color: var(--danger-color);
        }

        /* --- Quick Action Links Bar --- */
        .action-bar {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.85rem;
            font-size: 0.825rem;
            font-weight: 400;
            color: var(--text-secondary);
            background-color: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .action-link:hover {
            color: var(--text-primary);
            border-color: #cbd5e1;
            background-color: #f8fafc;
        }

        /* --- Footer Minimalist --- */
        .footer {
            background-color: var(--surface);
            border-top: 1px solid var(--border-color);
            padding: 1.5rem 0;
            margin-top: auto;
        }

        .footer-container {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.825rem;
            color: var(--text-secondary);
        }

        .footer-links {
            display: flex;
            gap: 1.25rem;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .footer-links a:hover {
            color: var(--text-primary);
        }

        @media (max-width: 640px) {
            .nav-container, .page-header, .footer-container {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            .nav-menu {
                gap: 1rem;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar (เชื่อมโยง 5 หน้าหลัก) -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand-logo">Stay lalinporn</a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">รายชื่อเข้าพัก</a></li>
                <li><a href="room.php" class="nav-link">ห้องพัก</a></li>
                <li><a href="manage_order.php" class="nav-link active">จัดการรายการ</a></li>
                
                <li><a href="add_order.php" class="nav-link btn-add">+ เพิ่มข้อมูล</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-container">
        
        <?php
        include "action/connect.php";
        $sql = "SELECT * FROM orders";
        $result = mysqli_query($con, $sql);
        ?>

        <header class="page-header">
            <div>
                <h1 class="page-title">จัดการข้อมูลการเข้าพัก</h1>
                <p class="page-subtitle">แก้ไขหรือลบรายการข้อมูลผู้เข้าพัก</p>
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>รหัสรายการ</th>
                        <th>ชื่อผู้เข้าพัก</th>
                        <th>ชำระเงิน</th>
                        <th>ประเภท</th>
                        <th>ห้อง</th>
                        <th>ภาพ</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($result as $order){
                    ?>
                    <tr>
                        <td class="order-id">#<?= htmlspecialchars($order["orders_id"]) ?></td>
                        <td class="guest-name"><?= htmlspecialchars($order["name"]) ?></td>
                        <td><?= htmlspecialchars($order["payment"]) ?></td>
                        <td><?= htmlspecialchars($order["usage_type"]) ?></td>
                        <td><span class="room-badge">ห้อง <?= htmlspecialchars($order["room_id"]) ?></span></td>
                        <td>
                            <img 
                                src="<?= htmlspecialchars($order["image"]) ?>"
                                alt="ภาพสลิป/ผู้เข้าพัก"
                                class="img-thumb"
                            >
                        </td>
                        <td>
                            <a href="edit_order.php?id=<?= $order["orders_id"] ?>" class="btn-action btn-edit">แก้ไข</a>
                            <a href="action/delete_order.php?id=<?= $order["orders_id"] ?>" class="btn-action btn-delete" onclick="return confirm('คุณต้องการลบรายการนี้ใช่หรือไม่?')">ลบ</a>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- ปุ่มกดลิงก์เดิม -->
        <div class="action-bar">
            <a href="add_order.php" class="action-link">เพิ่ม</a>
            <a href="index.php" class="action-link">กลับหน้า index</a>
        </div>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date("Y") ?> lalinporn </p>
            <div class="footer-links">
                <a href="index.php">หน้าแรก</a>
                <a href="room.php">ห้องพัก</a>
                <a href="add_order.php">เพิ่มข้อมูล</a>
                <a href="manage_order.php">แก้ไขข้อมูล</a>
             
            </div>
        </div>
    </footer>

</body>
</html>
