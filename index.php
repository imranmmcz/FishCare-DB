<?php
require_once 'config/config.php';

// If logged in, redirect to dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$pageTitle = 'হোম';
include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card border-0 bg-gradient text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-center py-5">
                <h1 class="display-4 fw-bold mb-3">
                    <i class="fas fa-fish"></i> Fish Care
                </h1>
                <p class="lead mb-4">
                    মাছ চাষ ও ব্যবসায়ের সম্পূর্ণ ডিজিটাল সমাধান
                </p>
                <div>
                    <a href="register.php" class="btn btn-light btn-lg me-2">
                        <i class="fas fa-user-plus"></i> নিবন্ধন করুন
                    </a>
                    <a href="login.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-sign-in-alt"></i> লগইন করুন
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold">আমাদের সেবাসমূহ</h2>
        <p class="text-muted">তিন ধরনের ইউজারের জন্য বিশেষভাবে ডিজাইন করা</p>
    </div>
    
    <!-- Farmer Features -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-water fa-3x text-success"></i>
                </div>
                <h4 class="card-title">চাষীদের জন্য</h4>
                <ul class="list-unstyled text-start">
                    <li class="mb-2"><i class="fas fa-check text-success"></i> পুকুর ব্যবস্থাপনা</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> আয়-ব্যয় হিসাব</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> মজুদ ট্র্যাকিং</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> লাভ-ক্ষতি রিপোর্ট</li>
                    <li class="mb-2"><i class="fas fa-check text-success"></i> বাজার দর দেখুন</li>
                </ul>
                <a href="register.php" class="btn btn-success mt-3">শুরু করুন</a>
            </div>
        </div>
    </div>
    
    <!-- Seller Features -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-store fa-3x text-primary"></i>
                </div>
                <h4 class="card-title">বিক্রেতাদের জন্য</h4>
                <ul class="list-unstyled text-start">
                    <li class="mb-2"><i class="fas fa-check text-primary"></i> ক্রয়-বিক্রয় রেকর্ড</li>
                    <li class="mb-2"><i class="fas fa-check text-primary"></i> দৈনিক লেনদেন</li>
                    <li class="mb-2"><i class="fas fa-check text-primary"></i> মাসিক লাভ-ক্ষতি</li>
                    <li class="mb-2"><i class="fas fa-check text-primary"></i> গ্রাহক তথ্য</li>
                    <li class="mb-2"><i class="fas fa-check text-primary"></i> স্টক ম্যানেজমেন্ট</li>
                </ul>
                <a href="register.php" class="btn btn-primary mt-3">শুরু করুন</a>
            </div>
        </div>
    </div>
    
    <!-- Wholesaler Features -->
    <div class="col-md-4 mb-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <div class="mb-3">
                    <i class="fas fa-truck fa-3x text-warning"></i>
                </div>
                <h4 class="card-title">পাইকারদের জন্য</h4>
                <ul class="list-unstyled text-start">
                    <li class="mb-2"><i class="fas fa-check text-warning"></i> চালান তৈরি</li>
                    <li class="mb-2"><i class="fas fa-check text-warning"></i> ডেলিভারি ট্র্যাকিং</li>
                    <li class="mb-2"><i class="fas fa-check text-warning"></i> বিক্রয় হিসাব</li>
                    <li class="mb-2"><i class="fas fa-check text-warning"></i> অঞ্চলভিত্তিক তথ্য</li>
                    <li class="mb-2"><i class="fas fa-check text-warning"></i> দ্রুত রিপোর্ট</li>
                </ul>
                <a href="register.php" class="btn btn-warning mt-3">শুরু করুন</a>
            </div>
        </div>
    </div>
</div>

<!-- Market Info Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> বাজার তথ্য</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    সারাদেশের বিভাগ, জেলা ও উপজেলা অনুযায়ী মাছের বাজার দর এবং মজুদের তথ্য পান।
                    রিয়েল-টাইম আপডেট দেখুন এবং সঠিক সিদ্ধান্ত নিন।
                </p>
                <a href="market-prices.php" class="btn btn-primary">
                    <i class="fas fa-chart-line"></i> বাজার দর দেখুন
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row text-center mb-5">
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h2 class="text-primary mb-0">৮টি</h2>
                <p class="text-muted mb-0">বিভাগ</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h2 class="text-success mb-0">৬৪টি</h2>
                <p class="text-muted mb-0">জেলা</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h2 class="text-warning mb-0">১৪+</h2>
                <p class="text-muted mb-0">মাছের প্রকার</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <h2 class="text-info mb-0">২৪/৭</h2>
                <p class="text-muted mb-0">অনলাইন সেবা</p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
