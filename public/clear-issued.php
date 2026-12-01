<?php
require_once dirname(__DIR__).'/app/bootstrap.php'; require_role('admin'); if($_SERVER['REQUEST_METHOD']==='POST') verify_csrf(); unset($_SESSION['issued_codes']); redirect('admin-products.php');
