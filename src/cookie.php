<?php
// MUST be at the top BEFORE any HTML output
$visits = 0;

// If cookie exists, read it
if (isset($_COOKIE['freq'])) {
    $visits = intval($_COOKIE['freq']);
}

// Increment
$visits++;

// Set updated cookie (30 days)
setcookie('freq', $visits, time() + 30*24*60*60);
?>
<html>
<body>
    <h2><?php echo $visits; ?></h2>
</body>
</html>