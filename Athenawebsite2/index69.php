<?php
// Database Connection
$host = 'localhost';
$user = 'root';
$pass = 'Haha@0325';
$db   = 'neontube_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Videos
$sql = "SELECT * FROM videos ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>NeonTube - Live Grid</title>
    <style>
        /* ... (Insert CSS from the previous response here) ... */
        
        .video-card a {
            text-decoration: none;
            color: inherit;
        }
        
        /* Neon Play Button Overlay */
        .thumbnail::after {
            content: '▶';
            position: absolute;
            font-size: 3rem;
            color: var(--neon-pink);
            text-shadow: 0 0 15px var(--neon-pink);
            opacity: 0;
            transition: 0.3s;
        }
        
        .video-card:hover .thumbnail::after {
            opacity: 1;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">NEONTUBE</div>
    <div class="search-container">
        <input type="text" class="search-bar" placeholder="Scan the network...">
    </div>
    <div style="color: var(--neon-pink)">SYSTEM_USER</div>
</header>

<div class="wrapper">
    <nav>
        <div class="nav-item active">🏠 Home</div>
        <div class="nav-item">🔥 Trending</div>
        <div class="nav-item">📚 Library</div>
    </nav>

    <main class="home-feed">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="video-card">
                    <a href="watch.php?id=<?php echo $row['id']; ?>">
                        <div class="thumbnail" style="background-image: url('<?php echo $row['thumbnail_url']; ?>'); background-size: cover;">
                            </div>
                        <div class="card-content">
                            <div class="card-title"><?php echo htmlspecialchars($row['title']); ?></div>
                            <div class="card-meta">
                                <span><?php echo htmlspecialchars($row['channel_name']); ?></span><br>
                                <?php echo $row['views']; ?> views • Just now
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No neon signals detected in this sector.</p>
        <?php endif; ?>
    </main>
</div>


<!-- Vercel Speed Insights -->
<script>
  window.si = window.si || function () { (window.siq = window.siq || []).push(arguments); };
</script>
<script defer src="/_vercel/speed-insights/script.js"></script>

</body>
</html>
