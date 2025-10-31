<?php
// ১. সেশন শুরু করুন (এই ফাইলটি সব পেজের শুরুতে থাকবে)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// ২. আপনার সাইটের মূল ঠিকানা ডিফাইন করুন
// (যদি লোকাল কম্পিউটারে চালান)
define('BASE_URL', 'http://localhost/fish-care/'); 

// (যদি আসল ডোমেইনে চালান)
// define('BASE_URL', 'https://fishcare.com.bd/');

// ৩. ডেটাবেস কানেকশনও এখানে রাখতে পারেন
// include_once 'includes/db_connect.php'; 
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সকল টুলস ও সেবা - Fish Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa; /* হালকা ধূসর ব্যাকগ্রাউন্ড */
        }
        .container {
            max-width: 1140px;
        }
        .page-header {
            color: #004a99;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 2rem;
            display: inline-block;
        }
        
        /* কার্ড ডিজাইন */
        .feature-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease; /* ট্রানজিশন ইফেক্ট */
            background-color: #ffffff;
            height: 100%; /* সব কার্ড একই উচ্চতায় থাকবে */
            display: flex;
            flex-direction: column;
        }
        
        .feature-card:hover {
            transform: translateY(-8px); /* হোভার করলে কার্ডটি উপরে উঠবে */
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }
        
        .card-body {
            flex-grow: 1; /* কার্ডের বডিকে প্রসারিত করে */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* আইকন ডিজাইন */
        .feature-icon {
            font-size: 3.5rem; /* আইকন বড় করা */
            color: #0d6efd; /* বুটস্ট্র্যাপ প্রাইমারি রঙ */
            margin-bottom: 1.5rem;
        }
        
        .card-title {
            color: #333;
            font-weight: 600; /* সেমি-বোল্ড */
        }
        
        .card-text {
            color: #555;
            font-size: 0.95rem;
            flex-grow: 1; /* বর্ণনাকে স্থান দেয় */
        }
        
        /* বাটন */
        .btn-custom {
            font-weight: 500;
            margin-top: 1rem; /* বর্ণনার থেকে বাটনকে আলাদা করে */
        }

    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>index.php">
                <i class="fas fa-fish"></i> Fish Care
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>index.php">হোম</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo BASE_URL; ?>tools_dashboard.php">টুলস ও সেবা</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>advice.php">পরামর্শ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>diseases.php">রোগ ব্যবস্থাপনা</a>
                    </li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>dashboard.php">ড্যাশবোর্ড</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>logout.php">লগ আউট</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>login.php">লগইন</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        
        <div class="text-center mb-5">
            <h1 class="page-header"><i class="fas fa-tools"></i> আমাদের টুলস ও সেবাসমূহ</h1>
            <p class="lead text-muted">আপনার মাছ চাষকে সহজ ও লাভজনক করার জন্য প্রয়োজনীয় সকল উপকরণ।</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4">
                    <i class="fas fa-chart-line feature-icon"></i>
                    <div class="card-body">
                        <div>
                            <h5 class="card-title mb-3">দৈনিক বাজার দর</h5>
                            <p class="card-text">সারা দেশের প্রধান বাজারগুলো থেকে মাছের পাইকারি মূল্যের সর্বশেষ আপডেট দেখুন।</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>market_price.php" class="btn btn-primary btn-custom stretched-link">দর দেখুন</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4">
                    <i class="fas fa-calculator feature-icon"></i>
                    <div class="card-body">
                        <div>
                            <h5 class="card-title mb-3">পুকুর ব্যবস্থাপনা ক্যালকুলেটর</h5>
                            <p class="card-text">পোনা মজুদের ঘনত্ব, চুন, সার ও দৈনিক খাদ্যের পরিমাণ নিমিষেই গণনা করুন।</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>calculator.php" class="btn btn-primary btn-custom stretched-link">গণনা করুন</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4">
                    <i class="fas fa-first-aid feature-icon"></i>
                    <div class="card-body">
                        <div>
                            <h5 class="card-title mb-3">মাছের রোগ নির্ণয় টুল</h5>
                            <p class="card-text">মাছের লক্ষণ নির্বাচন করে সম্ভাব্য রোগ এবং তার কার্যকরী প্রতিকার সম্পর্কে জানুন।</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>diseases.php" class="btn btn-primary btn-custom stretched-link">রোগ নির্ণয় করুন</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4">
                    <i class="fas fa-book-open feature-icon"></i>
                    <div class="card-body">
                        <div>
                            <h5 class="card-title mb-3">মাছ চাষ পরামর্শ</h5>
                            <p class="card-text">কার্প, পাঙ্গাস, চিংড়ি ও অন্যান্য মাছ চাষের আধুনিক ও লাভজনক পদ্ধতি সম্পর্কে জানুন।</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>advice.php" class="btn btn-primary btn-custom stretched-link">পড়তে যান</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4">
                    <i class="fas fa-fish feature-icon"></i>
                    <div class="card-body">
                        <div>
                            <h5 class="card-title mb-3">মাছের প্রজাতি তথ্যভান্ডার</h5>
                            <p class="card-text">রুই, কাতলা, পাবদা, তেলাপিয়া ইত্যাদি মাছের বৃদ্ধি, খাদ্য ও বাজার চাহিদা জানুন।</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>species.php" class="btn btn-primary btn-custom stretched-link">তথ্য দেখুন</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card text-center p-4">
                    <i class="fas fa-comments feature-icon"></i>
                    <div class="card-body">
                        <div>
                            <h5 class="card-title mb-3">বিশেষজ্ঞের জিজ্ঞাসা</h5>
                            <p class="card-text">আপনার প্রশ্নগুলো সরাসরি আমাদের মৎস্য বিশেষজ্ঞদের করুন এবং দ্রুত সমাধান পান।</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>forum.php" class="btn btn-primary btn-custom stretched-link">প্রশ্ন করুন</a>
                    </div>
                </div>
            </div>

        </div> </div> <footer class="text-center p-4 bg-dark text-white mt-5">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Fish Care. সকল স্বত্ব সংরক্ষিত।</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>