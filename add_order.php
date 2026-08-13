<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มข้อมูลการเข้าพัก - StayManager</title>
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
            max-width: 520px;
            width: 100%;
            margin: 2.5rem auto;
            padding: 0 1.5rem;
            flex: 1;
        }

        /* --- Form Card Minimalist --- */
        .form-card {
            background-color: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 2rem;
            box-shadow: var(--shadow-subtle);
        }

        .form-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .form-title {
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .form-subtitle {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.2rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.4rem;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 0.65rem 0.85rem;
            background-color: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.9rem;
            color: var(--text-primary);
            transition: all 0.15s ease;
            outline: none;
        }

        input[type="text"]:focus,
        select:focus {
            background-color: #ffffff;
            border-color: #94a3b8;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
        }

        button {
            width: 100%;
            background-color: var(--text-primary);
            color: #ffffff;
            border: none;
            padding: 0.75rem;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background-color 0.15s ease;
        }

        button:hover {
            background-color: #334155;
        }

        .back-link-wrapper {
            margin-top: 1.25rem;
            text-align: center;
        }

        .back-link-wrapper a {
            display: inline-block;
            text-decoration: none;
            color: var(--text-secondary);
            font-size: 0.85rem;
            padding: 0.4rem 0.85rem;
            border-radius: var(--radius-sm);
            transition: all 0.15s ease;
        }

        .back-link-wrapper a:hover {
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
            <a href="index.php" class="brand-logo">Stay lalinporn </a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link">รายชื่อเข้าพัก</a></li>
                <li><a href="room.php" class="nav-link">ห้องพัก</a></li>
                <li><a href="manage_order.php" class="nav-link">จัดการรายการ</a></li>
                <li><a href="report.php" class="nav-link">รายงาน</a></li>
                <li><a href="add_order.php" class="nav-link btn-add active">+ เพิ่มข้อมูล</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Form Container -->
    <main class="main-container">
        
        <div class="form-card">
            <div class="form-header">
                <h1 class="form-title">เพิ่มข้อมูลการเข้าพัก</h1>
                <p class="form-subtitle">กรอกรายละเอียดเพื่อบันทึกรายการเข้าพักใหม่</p>
            </div>

            <form action="action/insert_order.php" method="post">
                <div class="form-group">
                    <label for="name">ชื่อผู้เข้าพัก</label>
                    <input type="text" id="name" name="name"><br>
                </div>

                <div class="form-group">
                    <label for="payment">การใช้เงิน</label>
                    <input type="text" id="payment" name="payment"><br>
                </div>

                <div class="form-group">
                    <label for="usage_type">ประเภคการใช้งาน</label>
                    <input type="text" id="usage_type" name="usage_type"><br>
                </div>

                <div class="form-group">
                    <label for="image">ภาพผู้เข้าพัก</label>
                    <input type="text" id="image" name="image"><br>
                </div>

                <?php
                include "action/connect.php";
                // ดึงทั้งหมด จากตาราง rooms
                $sql = "SELECT * FROM rooms";
                $result = mysqli_query($con, $sql);
                ?>

                <div class="form-group">
                    <label for="room_id">เลือกห้องพัก</label>
                    <select name="room_id" id="room_id">
                        <?php 
                        foreach($result as $room){
                            ?>
                            <option value="<?= $room["room_id"]?>">
                                <?= $room["room_id"]."_". $room["price"] . "บาท"?>
                            </option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit">บันทึก</button>
            </form>
        </div>

        <div class="back-link-wrapper">
            <a href="index.php">กลับหน้าindex</a>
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
                <a href="edit_order.php">รายงาน</a>
            </div>
        </div>
    </footer>

</body>
</html>