<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies – Activity 2</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cookie-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 10px;
            border: 1px solid #e0c9b0;
            background-color: #fff9f3;
            font-size: 0.93rem;
        }
        .cookie-row .c-label {
            font-weight: 600;
            color: #7a5540;
            min-width: 130px;
        }
        .cookie-row .c-value {
            flex: 1;
            color: #4a3728;
        }
        .cookie-row .c-expires {
            font-size: 0.78rem;
            color: #9e7b5e;
            text-align: right;
        }
        .status-active  { border-color: #a8d4a8; background-color: #f0f9f0; }
        .status-expired { border-color: #e0c9b0; background-color: #fdf6ee; opacity: 0.65; }
        .tag-active  { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; background-color: #c8e6c8; color: #2d5a2d; margin-left: 6px; }
        .tag-expired { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; background-color: #e8d5c0; color: #6b4226; margin-left: 6px; }
        .alert-banner { padding: 10px 16px; border-radius: 6px; margin-bottom: 18px; font-size: 0.9rem; }
        .alert-success { background: #e8f4e8; border: 1px solid #a8d4a8; color: #2d5a2d; }
        .alert-info    { background: #fef3e0; border: 1px solid #f0d090; color: #7a5000; }
        .btn-delete { background-color: #c0624a; margin-top: 0; }
        .btn-delete:hover { background-color: #a04030; }
        .two-btns { display: flex; gap: 10px; margin-top: 10px; }
        .two-btns .btn-submit { margin-top: 0; }
        #countdown-box { text-align: center; font-size: 0.88rem; color: #9e7b5e; margin-top: 12px; }
    </style>
</head>
<body>

<?php
$action = isset($_POST['action']) ? $_POST['action'] : '';
 
if ($action === 'set') {
    $firstname  = isset($_POST['firstname'])  ? $_POST['firstname']  : '';
    $middlename = isset($_POST['middlename']) ? $_POST['middlename'] : '';
    $lastname   = isset($_POST['lastname'])   ? $_POST['lastname']   : '';
 
    
    setcookie('firstname',  $firstname,  time() + 10, '/');
    setcookie('middlename', $middlename, time() + 20, '/');
    setcookie('lastname',   $lastname,   time() + 30, '/');
    header('Location: ' . $_SERVER['PHP_SELF'] . '?set=1');
    exit();
}
 
if ($action === 'delete') {
    setcookie('firstname',  '', time() - 3600, '/');
    setcookie('middlename', '', time() - 3600, '/');
    setcookie('lastname',   '', time() - 3600, '/');
    header('Location: ' . $_SERVER['PHP_SELF'] . '?deleted=1');
    exit();
}
 
$c_firstname  = isset($_COOKIE['firstname'])  ? htmlspecialchars($_COOKIE['firstname'])  : null;
$c_middlename = isset($_COOKIE['middlename']) ? htmlspecialchars($_COOKIE['middlename']) : null;
$c_lastname   = isset($_COOKIE['lastname'])   ? htmlspecialchars($_COOKIE['lastname'])   : null;
 
$justSet     = isset($_GET['set']);
$justDeleted = isset($_GET['deleted']);
?>
 
<div class="page-header">
    <h1>Cookie Management</h1>
    <p>Activity 2 &mdash; Using <strong>setcookie()</strong> with timed expiry</p>
</div>
 
<nav class="top-nav">
    <a href="act1_get.php">Activity 1 – GET</a>
    <a href="act1_post.php">Activity 1 – POST</a>
    <a href="act2_cookies.php" class="active">Activity 2 – Cookies</a>
    <a href="act3_FavoriteColor.php">Activity 3 – Colors</a>
</nav>
 
<!-- Form to set cookies -->
<div class="card">
    <h2>Set Name Cookies</h2>
 
    <?php if ($justSet): ?>
    <div class="alert-banner alert-success">
        ✓ Cookies set! First name expires in <strong>10s</strong>, Middle name in <strong>20s</strong>, Last name in <strong>30s</strong>.
        <div id="countdown-box">Page auto-refreshes to show expiry changes.</div>
    </div>
    <?php endif; ?>
 
    <?php if ($justDeleted): ?>
    <div class="alert-banner alert-info">All cookies have been deleted.</div>
    <?php endif; ?>
 
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
        <input type="hidden" name="action" value="set">
 
        <div class="form-group">
            <label for="firstname">First Name <small>(cookie: 10 seconds)</small></label>
            <input type="text" id="firstname" name="firstname"
                   value="<?php echo $c_firstname ?? ''; ?>" placeholder="e.g. Juan">
        </div>
 
        <div class="form-group">
            <label for="middlename">Middle Name <small>(cookie: 20 seconds)</small></label>
            <input type="text" id="middlename" name="middlename"
                   value="<?php echo $c_middlename ?? ''; ?>" placeholder="e.g. Santos">
        </div>
 
        <div class="form-group">
            <label for="lastname">Last Name <small>(cookie: 30 seconds)</small></label>
            <input type="text" id="lastname" name="lastname"
                   value="<?php echo $c_lastname ?? ''; ?>" placeholder="e.g. Dela Cruz">
        </div>
 
        <div class="two-btns">
            <button type="submit" class="btn-submit">Set Cookies</button>
 
            
        </div>
    </form>
 
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post"
          style="margin-top: 10px;">
        <input type="hidden" name="action" value="delete">
        <button type="submit" class="btn-submit btn-delete">Delete All Cookies</button>
    </form>
</div>
 

<div class="result-box">
    <h2>Current Cookie Status</h2>
 
    <?php
    $cookies = [
        'firstname'  => ['label' => 'First Name',   'expires' => '10 seconds', 'value' => $c_firstname],
        'middlename' => ['label' => 'Middle Name',   'expires' => '20 seconds', 'value' => $c_middlename],
        'lastname'   => ['label' => 'Last Name',     'expires' => '30 seconds', 'value' => $c_lastname],
    ];
 
    foreach ($cookies as $key => $info):
        $isSet    = $info['value'] !== null;
        $rowClass = $isSet ? 'status-active' : 'status-expired';
        $tagHtml  = $isSet
            ? '<span class="tag-active">Active</span>'
            : '<span class="tag-expired">Not set / Expired</span>';
    ?>
    <div class="cookie-row <?php echo $rowClass; ?>">
        <span class="c-label"><?php echo $info['label']; ?> <?php echo $tagHtml; ?></span>
        <span class="c-value"><?php echo $isSet ? $info['value'] : '—'; ?></span>
        <span class="c-expires"><?php echo $isSet ? 'Expires: ' . $info['expires'] . ' after set' : 'No cookie'; ?></span>
    </div>
    <?php endforeach; ?>
</div>
 
 
 
<?php if ($justSet): ?>
<script>

var refreshTimes = [11000, 21000, 31000];
var countdownEl = document.getElementById('countdown-box');
var start = Date.now();
 
function updateCountdown() {
    var elapsed = Math.floor((Date.now() - start) / 1000);
    var next = refreshTimes.find(function(t) { return t / 1000 > elapsed; });
    if (next !== undefined) {
        var remaining = Math.ceil(next / 1000 - elapsed);
        countdownEl.textContent = 'Auto-refresh in ' + remaining + 's to show cookie expiry...';
        setTimeout(updateCountdown, 500);
    } else {
        countdownEl.textContent = 'Done refreshing.';
    }
}
updateCountdown();
 

refreshTimes.forEach(function(delay) {
    setTimeout(function() { location.reload(); }, delay);
});
</script>
<?php endif; ?>
 
</body>
</html>
 