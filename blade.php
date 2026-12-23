<?php
require __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$views = __DIR__ . '/views';
$cache = __DIR__ . '/cache';

$blade = new BladeOne($views, $cache, BladeOne::MODE_AUTO);

// Share login info with every view (used by header partial)
$blade->share('isLoggedIn', isset($_SESSION['user_id']));
$blade->share('currentUsername', $_SESSION['username'] ?? '');