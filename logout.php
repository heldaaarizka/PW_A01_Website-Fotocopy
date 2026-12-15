<?php
require __DIR__ . '/bootstrap.php';
CopyKuy\Auth::logout();
header('Location: login.php');
