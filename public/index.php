<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
if (current_user()) {
    redirect(current_user()['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
}
redirect('login.php');
