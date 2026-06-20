<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result Colors – Activity 3</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .color-result-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
 
        .color-result-list li {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 12px;
            background-color: #fdf6ee;
            border: 1px solid #e0c9b0;
            transition: transform 0.15s;
        }
 
        .color-result-list li:hover {
            transform: translateX(4px);
        }
 
        .color-number {
            font-size: 0.8rem;
            font-weight: 700;
            color: #9e7b5e;
            min-width: 24px;
        }
 
        .big-swatch {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid #c8a88a;
            flex-shrink: 0;
        }
 
        .color-name-label {
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
 
        .color-hex-tag {
            margin-left: auto;
            font-size: 0.78rem;
            color: #9e7b5e;
            background: #f0e4d4;
            border: 1px solid #dcc8aa;
            border-radius: 12px;
            padding: 2px 10px;
        }
 
        .session-note {
            font-size: 0.82rem;
            color: #9e7b5e;
            text-align: center;
            margin-top: 14px;
        }
 
        .btn-destroy {
            display: block;
            width: 100%;
            padding: 11px;
            margin-top: 10px;
            background-color: #c0624a;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
 
        .btn-destroy:hover {
            background-color: #a04030;
        }
 
        .action-bar {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-top: 20px;
            width: auto;
        }
    </style>
</head>
<body>

<?php
session_start();
 
if (!isset($_SESSION['color1'])) {
    header('Location: act3_FavoriteColor.php');
    exit();
}
 
$colors = [
    1 => isset($_SESSION['color1']) ? $_SESSION['color1'] : '',
    2 => isset($_SESSION['color2']) ? $_SESSION['color2'] : '',
    3 => isset($_SESSION['color3']) ? $_SESSION['color3'] : '',
    4 => isset($_SESSION['color4']) ? $_SESSION['color4'] : '',
    5 => isset($_SESSION['color5']) ? $_SESSION['color5'] : '',
];
 

if (isset($_GET['destroy'])) {
    session_unset();
    session_destroy();
    header('Location: act3_FavoriteColor.php');
    exit();
}
?>
 
<div class="page-header">
    <h1>My Favorite Colors</h1>
    <p>Activity 3  — reading from <strong>$_SESSION</strong></p>
</div>
 
<nav class="top-nav">
    <a href="act1_get.php">Activity 1 – GET</a>
    <a href="act1_post.php">Activity 1 – POST</a>
    <a href="act2_cookies.php">Activity 2 – Cookies</a>
    <a href="act3_FavoriteColor.php" class="active">Activity 3 – Colors</a>
</nav>
 
<div class="result-box" style="max-width: 560px;">
    <h2>Your 5 Favorite Colors</h2>
 
    <ul class="color-result-list">
        <?php foreach ($colors as $num => $colorVal):
            $safe = htmlspecialchars($colorVal);
        ?>
        <li>
            <span class="color-number">#<?php echo $num; ?></span>
            <span class="big-swatch" style="background-color: <?php echo $safe; ?>;"></span>
            <span class="color-name-label" style="color: <?php echo $safe; ?>;">
                <?php echo $safe !== '' ? $safe : '<em style="color:#9e7b5e; font-weight:400;">Not set</em>'; ?>
            </span>
            <?php if ($safe !== ''): ?>
            <span class="color-hex-tag"><?php echo $safe; ?></span>
            <?php endif; ?>
        </li>
        <?php endforeach; ?>
    </ul>
 
    <p class="session-note">
        These values are stored in <code>$_SESSION</code> and will be available across pages until the session ends.
    </p>
</div>
 
<div class="action-bar">
    <a href="act3_FavoriteColor.php" class="btn-submit" style="display:inline-block; padding: 10px 18px; text-decoration: none; text-align: center; border-radius: 6px; white-space; nowrap; width: fit-content;">
        &larr; Change Colors
    </a>
    <a href="act3_ResultColors.php?destroy=1" class="btn-destroy" style="display:inline-block; padding: 10px 18px; text-decoration: none; text-align: center; border-radius: 6px; white-space; nowrap; width: fit-content;">
        Destroy Session
    </a>
</div>
 
 
 
</body>
</html>
 