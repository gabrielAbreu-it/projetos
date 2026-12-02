<?php
require __DIR__ . '/includes/init.php';

redirecionar(usuario() ? 'dashboard.php' : 'login.php');
