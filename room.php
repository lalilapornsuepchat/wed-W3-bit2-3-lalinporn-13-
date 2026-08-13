<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลห้องพัก - StayManager</title>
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

        /* --- Page Header --- */
        .page-header {
            margin-bottom: 1.75rem;
        }

        .page-title {
            font-size: 1.35rem;
            font-weight: 600;
            letter-spacing: -0.01em;
            color: var(--text-primary);
        }

        .page-subtitle {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.2rem;
        }

        /* --- Table Card Minimalist --- */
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

        .room-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            background-color: #f1f5f9;
            color: #334155;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid var(--border-color);
        }

        .price-text {
            font-weight: 600;
            color: var(--text-primary);
        }

        /* --- Action Links --- */
        .action-bar {
            margin-top: 1.5rem;
            display: flex;
            gap: 0.5rem;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.85rem;
            font-size: 0.85rem;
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
            background-color: #f1f5f9;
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
            .nav-container, 
            .footer-container {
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
            <a href="index.php" class="brand-logo">StayManager</a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">รายชื่อเข้าพัก</a></li>
                <li><a href="room.php" class="nav-link active">ห้องพัก</a></li>
                <li><a href="manage_order.php" class="nav-link">จัดการรายการ</a></li>
                
                <li><a href="add_order.php" class="nav-link btn-add">+ เพิ่มข้อมูล</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="main-container">

        <header class="page-header">
            <h1 class="page-title">ข้อมูลผู้เข้าพัก / รายละเอียดห้องพัก</h1>
            <p class="page-subtitle">แสดงรายการห้องพักและสิ่งอำนวยความสะดวกทั้งหมด</p>
        </header>

        <?php
            include "action/connect.php";

            // ดึงทั้งหมด จากตาราง rooms
            $sql = "SELECT * FROM rooms";
            $result = mysqli_query($con, $sql);
        ?>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>รหัสรายการ</th>
                        <th>สูบบุหรี่</th>
                        <th>อ่างอาบน้ำ</th>
                        <th>ราคา</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach($result as $rooms){
                            ?>  
                                <tr>
                                    <td><span class="room-badge">ห้อง <?= htmlspecialchars($rooms["room_id"]) ?></span></td>
                                    <td><?= htmlspecialchars($rooms["smoke"]) ?></td>
                                    <td><?= htmlspecialchars($rooms["bathtud"]) ?></td>
                                    <td class="price-text"><?= htmlspecialchars($rooms["price"]) ?> บาท</td>
                                </tr>
                            <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="action-bar">
            <a href="index.php" class="action-link">กลับหน้า orders</a>
        </div>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <p>&copy; <?= date("Y") ?> Sarayut. All rights reserved.</p>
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