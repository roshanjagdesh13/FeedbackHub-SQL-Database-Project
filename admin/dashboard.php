<?php
require_once __DIR__ . '/../includes/db.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../index.php');
}

redirect('all_feedback.php');
