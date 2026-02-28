<?php
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/models/Course.php';

$courseModel = new Course();
$page = (int)($_GET['page'] ?? 1);
$result = $courseModel->getAll(['audience' => 'kid', 'is_published' => 1], $page, 9);
$courses = $result['courses'];
$totalPages = $result['totalPages'];
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Courses - LMS-GL Kids</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/kids-style.css">
</head>
<body class="kids-body">
    <nav class="navbar navbar-expand-lg kids-navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>LMS-GL Kids
            </a>
            <div class="d-flex gap-2">
                <?php if (isLoggedIn()): ?>
                    <a href="dashboard.php" class="btn btn-kids btn-kids-purple">My Dashboard</a>
                <?php else: ?>
                    <a href="../../login.html" class="btn btn-kids btn-kids-outline">Login</a>
                    <a href="../../register.html" class="btn btn-kids btn-kids-purple">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="kids-page-header">
        <div class="container">
            <h1 class="font-cairo fw-bold"><i class="fas fa-book-open me-2"></i>All Fun Courses!</h1>
            <p>Pick any course and start your coding adventure!</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $course): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="course-card-kids">
                                <div class="course-image">
                                    <img src="<?php echo $course['thumbnail'] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=250&fit=crop'; ?>" 
                                         alt="<?php echo htmlspecialchars($course['title']); ?>">
                                    <div class="course-badge"><i class="fas fa-star"></i> <?php echo $course['rating'] ?? '4.9'; ?></div>
                                </div>
                                <div class="course-content">
                                    <h5 class="font-cairo fw-bold"><?php echo htmlspecialchars($course['title']); ?></h5>
                                    <p class="text-muted small"><?php echo htmlspecialchars($course['short_description'] ?? ''); ?></p>
                                    <div class="course-meta">
                                        <span><i class="fas fa-clock"></i> <?php echo $course['duration_hours'] ?? 0; ?>h</span>
                                        <span><i class="fas fa-play-circle"></i> <?php echo $course['lessons_count'] ?? 0; ?></span>
                                    </div>
                                    <a href="course-details.php?id=<?php echo $course['id']; ?>" class="btn btn-kids btn-kids-primary w-100 mt-3">
                                        <i class="fas fa-play me-2"></i>Start Learning!
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-frown fa-3x mb-3 text-muted"></i>
                        <h3>No courses found</h3>
                        <p>Check back soon for new courses!</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($totalPages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </section>

    <footer class="kids-footer py-3">
        <div class="container text-center">
            <a href="index.php" class="text-white me-3">Home</a>
            <a href="../../index.html" class="text-white">Main Site</a>
            <p class="mt-2 mb-0">&copy; 2024 LMS-GL Kids</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
