<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.html"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital@0;1&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <video autoplay muted loop id="bg-video"><source src="bg.mp4" type="video/mp4"></video>
    <div class="overlay-tint"></div>

    <header>
        <div class="logo">Bethel Marthoma Church Plappally</div>
        <i class="fas fa-bars menu-toggle" onclick="document.querySelector('.nav-links').classList.toggle('active')"></i>
        <nav class="nav-links">
            <span style="color:white; margin-right:20px;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="logout.php" style="color:#ff6b6b; border:1px solid #ff6b6b; padding:5px 15px; border-radius:20px;">Logout</a>
        </nav>
    </header>

    <div class="main-content">
        <div class="glass-box">
            <h2><i class="fas fa-columns"></i> Member Dashboard</h2>
            <p>Welcome to the digital portal of Bethel Marthoma Church.</p>
            
            <div class="grid-container">
                
                <div class="card" onclick="alert('Opening Lectionary...')">
                    <h3><i class="fas fa-bible"></i> Lectionary</h3>
                    <p>Readings for this Sunday.</p>
                </div>

                <div class="card">
                    <h3><i class="fas fa-users"></i> Prayer Groups</h3>
                    <p>Find your area prayer meeting.</p>
                </div>

                <div class="card">
                    <h3><i class="fas fa-music"></i> Choir</h3>
                    <p>Practice schedules and songs.</p>
                </div>

                <div class="card">
                    <h3><i class="fas fa-hand-holding-heart"></i> Giving</h3>
                    <p>Online offertory and donations.</p>
                </div>

            </div>
        </div>
    </div>

    <footer><p>&copy; 2025 Bethel MTC</p></footer>
</body>
</html>