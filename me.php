<?php
require __DIR__.'/config.php';
if(empty($_SESSION['user'])) respond(['ok'=>true,'user'=>null]);
respond(['ok'=>true,'user'=>$_SESSION['user']]);
