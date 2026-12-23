<?php
require_once __DIR__ . '/../includes/db.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('../index.php');
}
if (isAdmin()) {
    redirect('../admin/dashboard.php');
}

$user = getCurrentUser();
$success = $_SESSION['feedback_submitted'] ?? '';
unset($_SESSION['feedback_submitted']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $categoryId = filter_input(INPUT_POST, 'category', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
    $subject = is_string($_POST['subject'] ?? null) ? trim($_POST['subject']) : '';
    $message = is_string($_POST['message'] ?? null) ? trim($_POST['message']) : '';

    if (!$categoryId || !$rating || $subject === '' || $message === '') {
        $error = 'Choose a category, enter a subject and message, and select a rating from 1 to 5.';
    } elseif (!preg_match('/\A.{1,255}\z/us', $subject) || strlen($message) > 65535) {
        $error = 'Use at most 255 characters for the subject and 65,535 bytes for the message.';
    } else {
        $statement = $conn->prepare(
            "INSERT INTO feedback (user_id, category_id, subject, message, rating, status)
             SELECT ?, category_id, ?, ?, ?, 'pending' FROM categories WHERE category_id = ?"
        );
        $statement->bind_param('issii', $user['user_id'], $subject, $message, $rating, $categoryId);
        $statement->execute();

        if ($statement->affected_rows === 1) {
            $_SESSION['feedback_submitted'] = 'Thank you! Your feedback has been submitted successfully.';
            header('Location: submit_feedback.php', true, 303);
            exit();
        }

        $error = 'Choose an available category.';
    }

    http_response_code(422);
}

$categories = $conn->query('SELECT category_id, name FROM categories ORDER BY name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback - FeedbackHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/main.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .rating-input { display: flex; gap: 8px; margin-top: 8px; flex-direction: row-reverse; justify-content: flex-end; }
        .rating-input input[type="radio"] { display: none; }
        .rating-input label {
            font-size: 2rem;
            color: #d1d5db;
            cursor: pointer;
            transition: color 0.2s;
        }
        .rating-input input[type="radio"]:checked ~ label,
        .rating-input label:hover,
        .rating-input label:hover ~ label {
            color: #fbbf24;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="icon"><i class="fas fa-comments"></i></div>
        <h2>FeedbackHub</h2>
        <small>User Portal</small>
    </div>
    <div class="nav-section">
        <div class="nav-section-label">Menu</div>
        <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="submit_feedback.php" class="nav-link active"><i class="fas fa-plus-circle"></i> Submit Feedback</a>
        <a href="my_feedback.php" class="nav-link"><i class="fas fa-list"></i> My Feedback</a>
    </div>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                <div class="user-role">User</div>
            </div>
        </div>
        <form method="POST" action="../includes/logout.php"><?= csrfField() ?><button type="submit" class="nav-link mt-2" style="background:none;border:0;cursor:pointer"><i class="fas fa-sign-out-alt"></i> Logout</button></form>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <h5><i class="fas fa-plus-circle me-2 text-primary"></i>Submit New Feedback</h5>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm" style="border-radius:8px;"><i class="fas fa-arrow-left me-1"></i>Back</a>
    </div>
    <div class="page-body">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header p-3">
                        <h6 class="mb-0">Share Your Feedback</h6>
                    </div>
                    <div class="card-body">
                        <?php if ($success): ?>
                        <div class="alert alert-success" style="display:flex; margin-bottom: 1.5rem;">
                            <i class="fas fa-check-circle"></i>
                            <span><?= htmlspecialchars($success) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger" style="display:flex; margin-bottom: 1.5rem;">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?= htmlspecialchars($error) ?></span>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <?= csrfField() ?>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" required>
                                    <option value="">Select a category...</option>
                                    <?php
                                    mysqli_data_seek($categories, 0);
                                    while ($cat = mysqli_fetch_assoc($categories)):
                                    ?>
                                        <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" class="form-control" name="subject" maxlength="255" placeholder="Brief description of your feedback" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="rating-input">
                                    <input type="radio" name="rating" value="5" id="star5" required>
                                    <label for="star5">★</label>
                                    <input type="radio" name="rating" value="4" id="star4">
                                    <label for="star4">★</label>
                                    <input type="radio" name="rating" value="3" id="star3">
                                    <label for="star3">★</label>
                                    <input type="radio" name="rating" value="2" id="star2">
                                    <label for="star2">★</label>
                                    <input type="radio" name="rating" value="1" id="star1">
                                    <label for="star1">★</label>
                                </div>
                                <small class="text-muted">Rate your experience from 1 to 5 stars</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" name="message" rows="6" placeholder="Please describe your feedback in detail..." required></textarea>
                                <small class="text-muted">Be specific and provide as much detail as possible</small>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-1"></i>Submit Feedback
                                </button>
                                <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
