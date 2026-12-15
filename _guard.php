<?php
require dirname(__DIR__) . '/bootstrap.php';
if (!CopyKuy\Auth::pengguna()) { http_response_code(401); exit('<div class="alert err">Sesi berakhir. <a href="login.php">Login lagi</a>.</div>'); }
