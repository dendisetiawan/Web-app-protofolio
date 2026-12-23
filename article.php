<?php
include 'koneksi.php';

// Ambil data artikel dari database, urutkan dari yang terbaru
$query = "SELECT * FROM articles ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wanter Solutions | Insights & Articles</title>
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0077b6;
            --accent-cyan: #00b4d8;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Navbar Sederhana Selaras dengan Landing Page */
        header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--text-dark);
            text-decoration: none;
        }

        .logo span {
            color: var(--primary-blue);
        }

        .nav-back {
            text-decoration: none;
            color: var(--text-gray);
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .nav-back:hover {
            color: var(--primary-blue);
        }

        /* Hero Header Artikel */
        .article-hero {
            text-align: center;
            padding: 60px 20px 40px;
            max-width: 800px;
            margin: 0 auto;
        }

        .article-hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-dark);
        }

        .article-hero p {
            color: var(--text-gray);
            font-size: 1.1rem;
        }

        /* Container Grid Artikel */
        .container {
            max-width: 1200px;
            margin: 0 auto 80px;
            padding: 0 20px;
        }

        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        /* Card Artikel Modern & Smooth */
        .article-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 119, 182, 0.08);
            border-color: var(--accent-cyan);
        }

        .article-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .article-date {
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-bottom: 10px;
            font-weight: 500;
        }

        .article-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 12px;
            text-decoration: none;
            transition: color 0.2s;
        }

        .article-title:hover {
            color: var(--primary-blue);
        }

        .article-snippet {
            font-size: 0.95rem;
            color: var(--text-gray);
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .read-more {
            text-decoration: none;
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: gap 0.2s;
        }

        .read-more:hover {
            gap: 8px;
        }

        .no-article {
            text-align: center;
            grid-column: 1 / -1;
            padding: 50px;
            color: var(--text-gray);
        }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <header>
        <a href="index.php" class="logo">Wanter<span>Solutions</span></a>
        <a href="index.php" class="nav-back">&larr; Kembali ke Beranda</a>
    </header>

    <!-- Hero Section -->
    <div class="article-hero">
        <h1>Wanter Insights</h1>
        <p>Eksplorasi mendalam seputar arsitektur sistem, otomatisasi QA, dan strategi digital enterprise.</p>
    </div>

    <!-- Daftar Artikel -->
    <div class="container">
        <div class="articles-grid">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $snippet = substr(strip_tags($row['content']), 0, 120) . '...';
                    $tanggal = date('d M Y', strtotime($row['created_at']));
                    
                    echo '
                    <div class="article-card">
                        <div class="article-content">
                            <div class="article-date">' . $tanggal . '</div>
                            <a href="detail-article.php?id=' . $row['id'] . '" class="article-title">' . htmlspecialchars($row['title']) . '</a>
                            <div class="article-snippet">' . htmlspecialchars($snippet) . '</div>
                            <a href="detail-article.php?id=' . $row['id'] . '" class="read-more">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                    ';
                }
            } else {
                echo '<div class="no-article">Belum ada artikel yang dipublikasikan. Silakan buat tabel <b>articles</b> di database <b>db_wanter</b> terlebih dahulu.</div>';
            }
            ?>
        </div>
    </div>

</body>
</html>