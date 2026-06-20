
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorite Colors – Activity 3</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .color-input-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }
        .color-input-row label {
            font-weight: 600;
            color: #7a5540;
            min-width: 130px;
            font-size: 0.88rem;
        }
        .color-input-row input[type="text"] {
            flex: 1;
            padding: 9px 13px;
            border: 1px solid #d4b896;
            border-radius: 6px;
            background-color: #fff9f3;
            color: #4a3728;
            font-size: 0.93rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .color-input-row input[type="text"]:focus {
            border-color: #b07850;
            box-shadow: 0 0 0 3px rgba(176, 120, 80, 0.15);
        }
        .color-input-row input[type="color"] {
            width: 42px;
            height: 38px;
            padding: 2px;
            border: 1px solid #d4b896;
            border-radius: 6px;
            cursor: pointer;
            background: #fff9f3;
        }
        .preview-swatch {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: 1px solid #c8a88a;
            flex-shrink: 0;
            transition: background-color 0.3s;
        }
        .hint {
            font-size: 0.8rem;
            color: #9e7b5e;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>

<?php
session_start();
 
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_colors'])) {
    $_SESSION['color1'] = isset($_POST['color1']) ? trim($_POST['color1']) : '';
    $_SESSION['color2'] = isset($_POST['color2']) ? trim($_POST['color2']) : '';
    $_SESSION['color3'] = isset($_POST['color3']) ? trim($_POST['color3']) : '';
    $_SESSION['color4'] = isset($_POST['color4']) ? trim($_POST['color4']) : '';
    $_SESSION['color5'] = isset($_POST['color5']) ? trim($_POST['color5']) : '';
 
    header('Location: act3_ResultColors.php');
    exit();
}
 

$vals = [
    isset($_SESSION['color1']) ? $_SESSION['color1'] : '',
    isset($_SESSION['color2']) ? $_SESSION['color2'] : '',
    isset($_SESSION['color3']) ? $_SESSION['color3'] : '',
    isset($_SESSION['color4']) ? $_SESSION['color4'] : '',
    isset($_SESSION['color5']) ? $_SESSION['color5'] : '',
];
?>
 
<div class="page-header">
    <h1>My Favorite Colors</h1>
    <p>Activity 3 &mdash; Using <strong>$_SESSION</strong> to store and pass colors</p>
</div>
 
<nav class="top-nav">
    <a href="act1_get.php">Activity 1 – GET</a>
    <a href="act1_post.php">Activity 1 – POST</a>
    <a href="act2_cookies.php">Activity 2 – Cookies</a>
    <a href="act3_FavoriteColor.php" class="active">Activity 3 – Colors</a>
</nav>
 
<div class="card" style="max-width: 560px;">
    <h2>Enter Your 5 Favorite Colors</h2>
    <p class="hint">Type a color name (e.g. <em>red</em>, <em>coral</em>) or a hex code (e.g. <em>#ff6347</em>). Use the color picker for precision.</p>
 
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
 
        <?php
        $labels = ['Favorite Color 1', 'Favorite Color 2', 'Favorite Color 3', 'Favorite Color 4', 'Favorite Color 5'];
        $names  = ['color1', 'color2', 'color3', 'color4', 'color5'];
 
        for ($i = 0; $i < 5; $i++):
            $val = htmlspecialchars($vals[$i]);
        ?>
        <div class="color-input-row">
            <label for="<?php echo $names[$i]; ?>"><?php echo $labels[$i]; ?></label>
            <input type="text"
                   id="<?php echo $names[$i]; ?>"
                   name="<?php echo $names[$i]; ?>"
                   value="<?php echo $val; ?>"
                   placeholder="e.g. red or #ff0000"
                   oninput="syncPicker(this, 'picker<?php echo $i+1; ?>', 'swatch<?php echo $i+1; ?>')"
            >
            <input type="color"
                   id="picker<?php echo $i+1; ?>"
                   value="<?php echo $val !== '' ? $val : '#8b5c3a'; ?>"
                   oninput="syncText(this, '<?php echo $names[$i]; ?>', 'swatch<?php echo $i+1; ?>')"
                   title="Pick a color"
            >
            <div class="preview-swatch"
                 id="swatch<?php echo $i+1; ?>"
                 style="background-color: <?php echo $val !== '' ? $val : 'transparent'; ?>;">
            </div>
        </div>
        <?php endfor; ?>
 
        <button type="submit" name="send_colors" class="btn-submit">Send Colors</button>
    </form>
</div>
 
 
 
<script>
function syncPicker(textInput, pickerId, swatchId) {
    var val = textInput.value.trim();
    var swatch = document.getElementById(swatchId);
    swatch.style.backgroundColor = val !== '' ? val : 'transparent';
    
    if (/^#[0-9a-fA-F]{6}$/.test(val)) {
        document.getElementById(pickerId).value = val;
    }
}
 
function syncText(pickerInput, textId, swatchId) {
    var hex = pickerInput.value;
    document.getElementById(textId).value = hex;
    document.getElementById(swatchId).style.backgroundColor = hex;
}
 

window.addEventListener('DOMContentLoaded', function() {
    var names  = ['color1','color2','color3','color4','color5'];
    var pickers = ['picker1','picker2','picker3','picker4','picker5'];
    var swatches = ['swatch1','swatch2','swatch3','swatch4','swatch5'];
    for (var i = 0; i < 5; i++) {
        var txt = document.getElementById(names[i]);
        var sw  = document.getElementById(swatches[i]);
        if (txt && txt.value.trim() !== '') {
            sw.style.backgroundColor = txt.value.trim();
        }
    }
});
</script>
 
</body>
</html>
 