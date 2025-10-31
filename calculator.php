<?php
// config.php ফাইলটি ইনক্লুড করুন। এটি BASE_URL ভ্যারিয়েবল ও সেশন নিয়ে আসবে।
include_once 'config.php';
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মাছ চাষের আয়-ব্যয় ক্যালকুলেটর - Fish Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .page-header {
            color: #004a99;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 2rem;
            display: inline-block;
        }
        
        /* ট্যাব ডিজাইন */
        .nav-tabs .nav-link {
            font-weight: 600;
            color: #555;
            background-color: #eee;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            margin-right: 5px;
            font-size: 0.95rem; /* অনেক ট্যাব হলে ফন্ট ছোট করা */
            padding: 0.5rem 0.75rem;
        }
        .nav-tabs .nav-link.active {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .tab-content {
            border: 1px solid #dee2e6;
            border-top: none;
            padding: 2rem;
            background-color: #fff;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        
        /* ক্যালকুলেটর ইনপুট */
        .calculator-input {
            max-width: 400px;
            margin: auto;
            border: 2px dashed #0d6efd;
            padding: 1.5rem;
            border-radius: 10px;
            background-color: #f4f8ff;
        }
        
        /* ফলাফল বক্স */
        .result-box {
            display: none; /* ডিফল্টভাবে লুকানো */
            margin-top: 2rem;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #ddd;
        }
        .result-header {
            background-color: #0d6efd;
            color: white;
        }
        .profit {
            font-size: 1.5rem;
            font-weight: 700;
            color: #198754;
        }
        .loss {
            font-size: 1.5rem;
            font-weight: 700;
            color: #dc3545;
        }
        .summary-list .list-group-item {
            font-size: 1.1rem;
        }
        .summary-list .list-group-item strong {
            color: #004a99;
        }
        .special-note {
            background-color: #fff3cd;
            border-color: #ffe69c;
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
        
        <div class="text-center mb-4">
            <h1 class="page-header"><i class="fas fa-calculator"></i> মাছ চাষের আয়-ব্যয় ক্যালকুলেটর</h1>
            <p class="lead text-muted">আপনার পুকুরের আয়তন অনুযায়ী সম্ভাব্য আয়-ব্যয় ও লাভের হিসাব করুন।</p>
        </div>

        <ul class="nav nav-tabs" id="fishTabs" role="tablist">
            
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pabda-tab" data-bs-toggle="tab" data-bs-target="#pabda-content" type="button" role="tab" aria-controls="pabda" aria-selected="false">
                    <i class="fas fa-fish"></i> পাবদা
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link " id="koi-tab" data-bs-toggle="tab" data-bs-target="#koi-content" type="button" role="tab" aria-controls="koi" aria-selected="true">
                    <i class="fas fa-fish"></i> কৈ
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pangas-tab" data-bs-toggle="tab" data-bs-target="#pangas-content" type="button" role="tab" aria-controls="pangas" aria-selected="false">
                    <i class="fas fa-fish"></i> পাঙ্গাস
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tilapia-tab" data-bs-toggle="tab" data-bs-target="#tilapia-content" type="button" role="tab" aria-controls="tilapia" aria-selected="false">
                    <i class="fas fa-fish"></i> তেলাপিয়া
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="shing-tab" data-bs-toggle="tab" data-bs-target="#shing-content" type="button" role="tab" aria-controls="shing" aria-selected="false">
                    <i class="fas fa-fish"></i> শিং
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="carp-tab" data-bs-toggle="tab" data-bs-target="#carp-content" type="button" role="tab" aria-controls="carp" aria-selected="false">
                    <i class="fas fa-fish"></i> কার্প (মিশ্র)
                </button>
            </li>
        </ul>

        <div class="tab-content" id="fishTabsContent">
            
            <div class="tab-pane fade " id="koi-content" role="tabpanel" aria-labelledby="koi-tab">
                <h3 class="text-center text-primary">কৈ মাছ (থাই) চাষের ক্যালকুলেটর</h3>
                <p class="text-center text-muted">৪-৫ মাসের চাষের উপর ভিত্তি করে হিসাব।</p>
                
                <div class="calculator-input text-center">
                    <label for="pond-area-koi" class="form-label h5">পুকুরের আয়তন (শতাংশ)</label>
                    <input type="number" class="form-control form-control-lg text-center" id="pond-area-koi" placeholder="যেমন: 100" min="1">
                </div>
                
                <div class="result-box" id="result-koi">
                    <div class="result-header p-3 text-center">
                        <h4 class="mb-0">সম্ভাব্য ফলাফল</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">উৎপাদন সারাংশ</h5>
                                <ul class="list-group list-group-flush summary-list">
                                    <li class="list-group-item">মোট পোনা ছাড়ার সংখ্যা: <strong id="koi-fingerlings">০</strong> টি</li>
                                    <li class="list-group-item">বাঁচার হার (Survival Rate): <strong id="koi-survival">০</strong> %</li>
                                    <li class="list-group-item">মোট সম্ভাব্য উৎপাদন: <strong id="koi-production">০</strong> কেজি</li>
                                    <li class="list-group-item">মোট খাদ্যের প্রয়োজন (FCR: 1.6): <strong id="koi-feed">০</strong> কেজি</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">আয়-ব্যয় হিসাব (আনুমানিক)</h5>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="table-light">
                                            <th>বিবরণ</th>
                                            <th class="text-end">টাকা</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>মোট আয় (বিক্রয়)</td>
                                            <td class="text-end" id="koi-income">০</td>
                                        </tr>
                                        <tr>
                                            <td>পোনা ক্রয় (ব্যয়)</td>
                                            <td class="text-end" id="koi-cost-fingerling">০</td>
                                        </tr>
                                        <tr>
                                            <td>খাদ্য ক্রয় (ব্যয়)</td>
                                            <td class="text-end" id="koi-cost-feed">০</td>
                                        </tr>
                                        <tr>
                                            <td>ঔষধ ও অন্যান্য (ব্যয়)</td>
                                            <td class="text-end" id="koi-cost-misc">০</td>
                                        </tr>
                                        <tr class="table-light">
                                            <th class="h5">মোট ব্যয়</th>
                                            <th class="text-end h5" id="koi-cost-total">০</th>
                                        </tr>
                                        <tr>
                                            <th class="h4">সম্ভাব্য লাভ/ক্ষতি</th>
                                            <th class="text-end h4" id="koi-profit">০</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <div class="tab-pane fade show active" id="pabda-content" role="tabpanel" aria-labelledby="pabda-tab">
                <h3 class="text-center text-primary">পাবদা মাছ চাষের ক্যালকুলেটর</h3>
                <p class="text-center text-muted">৮-১০ মাসের চাষের উপর ভিত্তি করে হিসাব।</p>
                
                <div class="calculator-input text-center">
                    <label for="pond-area-pabda" class="form-label h5">পুকুরের আয়তন (শতাংশ)</label>
                    <input type="number" class="form-control form-control-lg text-center" id="pond-area-pabda" placeholder="যেমন: 100" min="1">
                </div>
                
                <div class="result-box" id="result-pabda">
                    <div class="result-header p-3 text-center"> <h4 class="mb-0">সম্ভাব্য ফলাফল</h4> </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">উৎপাদন সারাংশ</h5>
                                <ul class="list-group list-group-flush summary-list">
                                    <li class="list-group-item">মোট পোনা ছাড়ার সংখ্যা: <strong id="pabda-fingerlings">০</strong> টি</li>
                                    <li class="list-group-item">বাঁচার হার (Survival Rate): <strong id="pabda-survival">০</strong> %</li>
                                    <li class="list-group-item">মোট সম্ভাব্য উৎপাদন: <strong id="pabda-production">০</strong> কেজি</li>
                                    <li class="list-group-item">মোট খাদ্যের প্রয়োজন (FCR: 1.8): <strong id="pabda-feed">০</strong> কেজি</li>
                                    <li class="list-group-item special-note">
                                        <i class="fas fa-info-circle text-primary"></i> <strong>অতিরিক্ত আয়:</strong> পাবদার সাথে শতাংশ প্রতি ৫-৭ টি সিলভার কার্প/কাতলা মাছ চাষ করা যায়, যা অতিরিক্ত লাভ দেয় (এদের আলাদা খাবার লাগে না)।
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">আয়-ব্যয় হিসাব (আনুমানিক)</h5>
                                <table class="table table-bordered">
                                    <thead><tr class="table-light"><th>বিবরণ</th><th class="text-end">টাকা</th></tr></thead>
                                    <tbody>
                                        <tr><td>মোট আয় (বিক্রয়)</td><td class="text-end" id="pabda-income">০</td></tr>
                                        <tr><td>পোনা ক্রয় (ব্যয়)</td><td class="text-end" id="pabda-cost-fingerling">০</td></tr>
                                        <tr><td>খাদ্য ক্রয় (ব্যয়)</td><td class="text-end" id="pabda-cost-feed">০</td></tr>
                                        <tr><td>ঔষধ ও অন্যান্য (ব্যয়)</td><td class="text-end" id="pabda-cost-misc">০</td></tr>
                                        <tr class="table-light"><th class="h5">মোট ব্যয়</th><th class="text-end h5" id="pabda-cost-total">০</th></tr>
                                        <tr><th class="h4">সম্ভাব্য লাভ/ক্ষতি</th><th class="text-end h4" id="pabda-profit">০</th></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <div class="tab-pane fade" id="pangas-content" role="tabpanel" aria-labelledby="pangas-tab">
                <h3 class="text-center text-primary">পাঙ্গাস মাছ চাষের ক্যালকুলেটর</h3>
                <p class="text-center text-muted">৮-১০ মাসের চাষের উপর ভিত্তি করে হিসাব।</p>
                
                <div class="calculator-input text-center">
                    <label for="pond-area-pangas" class="form-label h5">পুকুরের আয়তন (শতাংশ)</label>
                    <input type="number" class="form-control form-control-lg text-center" id="pond-area-pangas" placeholder="যেমন: 100" min="1">
                </div>
                
                <div class="result-box" id="result-pangas">
                    <div class="result-header p-3 text-center"> <h4 class="mb-0">সম্ভাব্য ফলাফল</h4> </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">উৎপাদন সারাংশ</h5>
                                <ul class="list-group list-group-flush summary-list">
                                    <li class="list-group-item">মোট পোনা ছাড়ার সংখ্যা: <strong id="pangas-fingerlings">০</strong> টি</li>
                                    <li class="list-group-item">বাঁচার হার (Survival Rate): <strong id="pangas-survival">০</strong> %</li>
                                    <li class="list-group-item">মোট সম্ভাব্য উৎপাদন: <strong id="pangas-production">০</strong> কেজি</li>
                                    <li class="list-group-item">মোট খাদ্যের প্রয়োজন (FCR: 1.8): <strong id="pangas-feed">০</strong> কেজি</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">আয়-ব্যয় হিসাব (আনুমানিক)</h5>
                                <table class="table table-bordered">
                                    <thead><tr class="table-light"><th>বিবরণ</th><th class="text-end">টাকা</th></tr></thead>
                                    <tbody>
                                        <tr><td>মোট আয় (বিক্রয়)</td><td class="text-end" id="pangas-income">০</td></tr>
                                        <tr><td>পোনা ক্রয় (ব্যয়)</td><td class="text-end" id="pangas-cost-fingerling">০</td></tr>
                                        <tr><td>খাদ্য ক্রয় (ব্যয়)</td><td class="text-end" id="pangas-cost-feed">০</td></tr>
                                        <tr><td>ঔষধ ও অন্যান্য (ব্যয়)</td><td class="text-end" id="pangas-cost-misc">০</td></tr>
                                        <tr class="table-light"><th class="h5">মোট ব্যয়</th><th class="text-end h5" id="pangas-cost-total">০</th></tr>
                                        <tr><th class="h4">সম্ভাব্য লাভ/ক্ষতি</th><th class="text-end h4" id="pangas-profit">০</th></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <div class="tab-pane fade" id="tilapia-content" role="tabpanel" aria-labelledby="tilapia-tab">
                <h3 class="text-center text-primary">মনোসেক্স তেলাপিয়া চাষের ক্যালকুলেটর</h3>
                <p class="text-center text-muted">৪-৬ মাসের চাষের উপর ভিত্তি করে হিসাব।</p>
                
                <div class="calculator-input text-center">
                    <label for="pond-area-tilapia" class="form-label h5">পুকুরের আয়তন (শতাংশ)</label>
                    <input type="number" class="form-control form-control-lg text-center" id="pond-area-tilapia" placeholder="যেমন: 100" min="1">
                </div>
                
                <div class="result-box" id="result-tilapia">
                    <div class="result-header p-3 text-center"> <h4 class="mb-0">সম্ভাব্য ফলাফল</h4> </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">উৎপাদন সারাংশ</h5>
                                <ul class="list-group list-group-flush summary-list">
                                    <li class="list-group-item">মোট পোনা ছাড়ার সংখ্যা: <strong id="tilapia-fingerlings">০</strong> টি</li>
                                    <li class="list-group-item">বাঁচার হার (Survival Rate): <strong id="tilapia-survival">০</strong> %</li>
                                    <li class="list-group-item">মোট সম্ভাব্য উৎপাদন: <strong id="tilapia-production">০</strong> কেজি</li>
                                    <li class="list-group-item">মোট খাদ্যের প্রয়োজন (FCR: 1.5): <strong id="tilapia-feed">০</strong> কেজি</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">আয়-ব্যয় হিসাব (আনুমানিক)</h5>
                                <table class="table table-bordered">
                                    <thead><tr class="table-light"><th>বিবরণ</th><th class="text-end">টাকা</th></tr></thead>
                                    <tbody>
                                        <tr><td>মোট আয় (বিক্রয়)</td><td class="text-end" id="tilapia-income">০</td></tr>
                                        <tr><td>পোনা ক্রয় (ব্যয়)</td><td class="text-end" id="tilapia-cost-fingerling">০</td></tr>
                                        <tr><td>খাদ্য ক্রয় (ব্যয়)</td><td class="text-end" id="tilapia-cost-feed">০</td></tr>
                                        <tr><td>ঔষধ ও অন্যান্য (ব্যয়)</td><td class="text-end" id="tilapia-cost-misc">০</td></tr>
                                        <tr class="table-light"><th class="h5">মোট ব্যয়</th><th class="text-end h5" id="tilapia-cost-total">০</th></tr>
                                        <tr><th class="h4">সম্ভাব্য লাভ/ক্ষতি</th><th class="text-end h4" id="tilapia-profit">০</th></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <div class="tab-pane fade" id="shing-content" role="tabpanel" aria-labelledby="shing-tab">
                <h3 class="text-center text-primary">শিং মাছ চাষের ক্যালকুলেটর</h3>
                <p class="text-center text-muted">৬-৮ মাসের চাষের উপর ভিত্তি করে হিসাব।</p>
                
                <div class="calculator-input text-center">
                    <label for="pond-area-shing" class="form-label h5">পুকুরের আয়তন (শতাংশ)</label>
                    <input type="number" class="form-control form-control-lg text-center" id="pond-area-shing" placeholder="যেমন: 100" min="1">
                </div>
                
                <div class="result-box" id="result-shing">
                    <div class="result-header p-3 text-center"> <h4 class="mb-0">সম্ভাব্য ফলাফল</h4> </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">উৎপাদন সারাংশ</h5>
                                <ul class="list-group list-group-flush summary-list">
                                    <li class="list-group-item">মোট পোনা ছাড়ার সংখ্যা: <strong id="shing-fingerlings">০</strong> টি</li>
                                    <li class="list-group-item">বাঁচার হার (Survival Rate): <strong id="shing-survival">০</strong> %</li>
                                    <li class="list-group-item">মোট সম্ভাব্য উৎপাদন: <strong id="shing-production">০</strong> কেজি</li>
                                    <li class="list-group-item">মোট খাদ্যের প্রয়োজন (FCR: 2.0): <strong id="shing-feed">০</strong> কেজি</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">আয়-ব্যয় হিসাব (আনুমানিক)</h5>
                                <table class="table table-bordered">
                                    <thead><tr class="table-light"><th>বিবরণ</th><th class="text-end">টাকা</th></tr></thead>
                                    <tbody>
                                        <tr><td>মোট আয় (বিক্রয়)</td><td class="text-end" id="shing-income">০</td></tr>
                                        <tr><td>পোনা ক্রয় (ব্যয়)</td><td class="text-end" id="shing-cost-fingerling">০</td></tr>
                                        <tr><td>খাদ্য ক্রয় (ব্যয়)</td><td class="text-end" id="shing-cost-feed">০</td></tr>
                                        <tr><td>ঔষধ ও অন্যান্য (ব্যয়)</td><td class="text-end" id="shing-cost-misc">০</td></tr>
                                        <tr class="table-light"><th class="h5">মোট ব্যয়</th><th class="text-end h5" id="shing-cost-total">০</th></tr>
                                        <tr><th class="h4">সম্ভাব্য লাভ/ক্ষতি</th><th class="text-end h4" id="shing-profit">০</th></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <div class="tab-pane fade" id="carp-content" role="tabpanel" aria-labelledby="carp-tab">
                <h3 class="text-center text-primary">কার্প (মিশ্র) চাষের ক্যালকুলেটর</h3>
                <p class="text-center text-muted">১০-১২ মাসের চাষের উপর ভিত্তি করে হিসাব।</p>
                
                <div class="calculator-input text-center">
                    <label for="pond-area-carp" class="form-label h5">পুকুরের আয়তন (শতাংশ)</label>
                    <input type="number" class="form-control form-control-lg text-center" id="pond-area-carp" placeholder="যেমন: 100" min="1">
                </div>
                
                <div class="result-box" id="result-carp">
                    <div class="result-header p-3 text-center"> <h4 class="mb-0">সম্ভাব্য ফলাফল</h4> </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">উৎপাদন সারাংশ</h5>
                                <ul class="list-group list-group-flush summary-list">
                                    <li class="list-group-item">মোট পোনা ছাড়ার সংখ্যা (মিশ্র): <strong id="carp-fingerlings">০</strong> টি</li>
                                    <li class="list-group-item">বাঁচার হার (Survival Rate): <strong id="carp-survival">০</strong> %</li>
                                    <li class="list-group-item">মোট সম্ভাব্য উৎপাদন: <strong id="carp-production">০</strong> কেজি</li>
                                    <li class="list-group-item">মোট সম্পূরক খাদ্যের প্রয়োজন: <strong id="carp-feed">০</strong> কেজি</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary">আয়-ব্যয় হিসাব (আনুমানিক)</h5>
                                <table class="table table-bordered">
                                    <thead><tr class="table-light"><th>বিবরণ</th><th class="text-end">টাকা</th></tr></thead>
                                    <tbody>
                                        <tr><td>মোট আয় (বিক্রয়)</td><td class="text-end" id="carp-income">০</td></tr>
                                        <tr><td>পোনা ক্রয় (ব্যয়)</td><td class="text-end" id="carp-cost-fingerling">০</td></tr>
                                        <tr><td>খাদ্য ক্রয় (ব্যয়)</td><td class="text-end" id="carp-cost-feed">০</td></tr>
                                        <tr><td>সার, চুন ও অন্যান্য (ব্যয়)</td><td class="text-end" id="carp-cost-misc">০</td></tr>
                                        <tr class="table-light"><th class="h5">মোট ব্যয়</th><th class="text-end h5" id="carp-cost-total">০</th></tr>
                                        <tr><th class="h4">সম্ভাব্য লাভ/ক্ষতি</th><th class="text-end h4" id="carp-profit">০</th></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div> </div> <div class="alert alert-warning text-center mt-4">
            <i class="fas fa-exclamation-triangle"></i> <strong>বিশেষ দ্রষ্টব্য:</strong> এই হিসাবটি সম্পূর্ণ অনুমানভিত্তিক। মাছের পোনার গুণমান, খাদ্য ব্যবস্থাপনা, আবহাওয়া এবং বাজার দরের উপর ভিত্তি করে প্রকৃত লাভ-ক্ষতি পরিবর্তিত হতে পারে।
        </div>

    </div> <footer class="text-center p-4 bg-dark text-white mt-5">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Fish Care. সকল স্বত্ব সংরক্ষিত।</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script type="text/javascript">
    
        // --- প্রতিটি মাছের জন্য বেস মডেল (১ শতাংশের জন্য হিসাব) ---
        const farmingModels = {
            'koi': {
                baseArea: 1, // ১ শতাংশ
                fingerlings: 400, // প্রতি শতাংশে পোনা
                survivalRate: 0.85, // বাঁচার হার (৮৫%)
                avgWeightKg: 0.120, // গড় ওজন (১২০ গ্রাম)
                fcr: 1.6, // খাদ্য রূপান্তর হার
                pricePerKg: 280, // প্রতি কেজি বিক্রয় মূল্য
                costPerFingerling: 2.5, // প্রতি পোনার দাম
                costPerKgFeed: 70, // প্রতি কেজি খাদ্যের দাম
                costPerDecimalMisc: 500, // প্রতি শতাংশে অন্যান্য খরচ (ঔষধ, শ্রমিক)
            },
            // *** নতুন মডেল: পাবদা ***
            'pabda': {
                baseArea: 1,
                fingerlings: 900, // আপনার দেওয়া তথ্য (৮০০-১০০০ এর গড়)
                survivalRate: 0.80, // ৮০% (পাবদা কিছুটা সংবেদনশীল)
                avgWeightKg: 0.050, // ৫০ গ্রাম (১০ মাসে)
                fcr: 1.8,
                pricePerKg: 400, // পাবদার দাম বেশি
                costPerFingerling: 3.5, // পোনার দাম বেশি
                costPerKgFeed: 110, // আপনার দেওয়া তথ্য (১০০-১২০ এর গড়)
                costPerDecimalMisc: 1200, // উচ্চ ব্যবস্থাপনার খরচ
            },
            'pangas': {
                baseArea: 1,
                fingerlings: 250,
                survivalRate: 0.90, // ৯০%
                avgWeightKg: 1.0, // ১ কেজি
                fcr: 1.8,
                pricePerKg: 140,
                costPerFingerling: 5,
                costPerKgFeed: 55,
                costPerDecimalMisc: 800,
            },
            'tilapia': {
                baseArea: 1,
                fingerlings: 200,
                survivalRate: 0.90, // ৯০%
                avgWeightKg: 0.250, // ২৫০ গ্রাম
                fcr: 1.5,
                pricePerKg: 240,
                costPerFingerling: 1.5,
                costPerKgFeed: 65,
                costPerDecimalMisc: 400,
            },
            'shing': {
                baseArea: 1,
                fingerlings: 500,
                survivalRate: 0.80, // ৮০%
                avgWeightKg: 0.060, // ৬০ গ্রাম
                fcr: 2.0, // FCR বেশি কারণ এরা মাংসাশী
                pricePerKg: 500, // দাম বেশি
                costPerFingerling: 3,
                costPerKgFeed: 85, // প্রোটিন বেশি তাই খাদ্যের দাম বেশি
                costPerDecimalMisc: 1000,
            },
            'carp': {
                baseArea: 1,
                fingerlings: 35, // মিশ্র চাষে ঘনত্ব কম (রুই, কাতলা, মৃগেল ইত্যাদি)
                survivalRate: 0.90,
                avgWeightKg: 1.2, // গড় ওজন (সব মাছ মিলিয়ে)
                fcr: 1.2, // সম্পূরক খাদ্যের FCR (প্রাকৃতিক খাদ্যও খায়)
                pricePerKg: 300, // গড় বিক্রয় মূল্য
                costPerFingerling: 10, // গড় পোনার দাম
                costPerKgFeed: 50,
                costPerDecimalMisc: 600, // সার, চুন, ঔষধ ইত্যাদি
            }
        };

        // --- ফরম্যাটিং ফাংশন (সংখ্যাকে বাংলায় দেখানো) ---
        function formatCurrency(num) {
            return new Intl.NumberFormat('bn-BD', { 
                style: 'currency', 
                currency: 'BDT', 
                minimumFractionDigits: 0 
            }).format(num);
        }
        function formatNumber(num, unit = '') {
            return new Intl.NumberFormat('bn-BD').format(num) + ' ' + unit;
        }
        
        // --- মূল ক্যালকুলেশন ফাংশন ---
        function calculate(fishType) {
            const area = parseFloat(document.getElementById(`pond-area-${fishType}`).value) || 0;
            const model = farmingModels[fishType];
            
            if (area <= 0) {
                document.getElementById(`result-${fishType}`).style.display = 'none';
                return;
            }
            
            // হিসাব শুরু
            const totalFingerlings = model.fingerlings * area;
            const totalSurvivors = totalFingerlings * model.survivalRate;
            const totalProductionKg = totalSurvivors * model.avgWeightKg;
            const totalFeedKg = (totalProductionKg * model.fcr); // FCR অনুযায়ী মোট খাদ্য
            
            const totalIncome = totalProductionKg * model.pricePerKg;
            
            const costFingerlings = totalFingerlings * model.costPerFingerling;
            const costFeed = totalFeedKg * model.costPerKgFeed;
            const costMisc = model.costPerDecimalMisc * area;
            const totalCost = costFingerlings + costFeed + costMisc;
            
            const totalProfit = totalIncome - totalCost;
            
            // ফলাফল HTML এ প্রদর্শন
            document.getElementById(`result-${fishType}`).style.display = 'block';
            
            // সারাংশ
            document.getElementById(`${fishType}-fingerlings`).innerText = formatNumber(totalFingerlings, 'টি');
            document.getElementById(`${fishType}-survival`).innerText = formatNumber(model.survivalRate * 100, '%');
            document.getElementById(`${fishType}-production`).innerText = formatNumber(totalProductionKg.toFixed(0), 'কেজি');
            document.getElementById(`${fishType}-feed`).innerText = formatNumber(totalFeedKg.toFixed(0), 'কেজি');
            
            // আয়-ব্যয়
            document.getElementById(`${fishType}-income`).innerText = formatCurrency(totalIncome);
            document.getElementById(`${fishType}-cost-fingerling`).innerText = formatCurrency(costFingerlings);
            document.getElementById(`${fishType}-cost-feed`).innerText = formatCurrency(costFeed);
            document.getElementById(`${fishType}-cost-misc`).innerText = formatCurrency(costMisc);
            document.getElementById(`${fishType}-cost-total`).innerText = formatCurrency(totalCost);
            
            // লাভ/ক্ষতি
            const profitElement = document.getElementById(`${fishType}-profit`);
            profitElement.innerText = formatCurrency(totalProfit);
            if (totalProfit > 0) {
                profitElement.className = 'profit';
            } else {
                profitElement.className = 'loss';
            }
        }
        
        // --- প্রতিটি ইনপুট ফিল্ডে ইভেন্ট লিসেনার যুক্ত করা ---
        document.getElementById('pond-area-koi').addEventListener('input', () => calculate('koi'));
        document.getElementById('pond-area-pabda').addEventListener('input', () => calculate('pabda')); // নতুন ইভেন্ট লিসেনার
        document.getElementById('pond-area-pangas').addEventListener('input', () => calculate('pangas'));
        document.getElementById('pond-area-tilapia').addEventListener('input', () => calculate('tilapia'));
        document.getElementById('pond-area-shing').addEventListener('input', () => calculate('shing'));
        document.getElementById('pond-area-carp').addEventListener('input', () => calculate('carp'));

    </script>

</body>
</html>