<?php
// config.php ফাইলটি ইনক্লুড করুন। এটি BASE_URL ভ্যারিয়েবল ও সেশন নিয়ে আসবে।
include_once 'config.php';

// --- পূর্ণাঙ্গ ডেমো ডেটাবেস (৮ বিভাগ, ৬৪ জেলা, স্যাম্পল উপজেলা) ---
// দ্রষ্টব্য: এখানে কর্মকর্তাদের নাম ও যোগাযোগ কাল্পনিক। আসল তথ্য দিয়ে পূরণ করতে হবে।
$officer_data = [
    // 1. ঢাকা বিভাগ
    'dhaka' => [
        'name' => 'ঢাকা বিভাগ',
        'officer' => ['name' => 'জনাব আবুল কালাম', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'dhaka.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'dhaka_dist' => [
                'name' => 'ঢাকা জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, ঢাকা', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'dhaka.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'savar' => ['name' => 'সাভার', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, সাভার', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                    'dhamrai' => ['name' => 'ধামরাই', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, ধামরাই', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            'gazipur_dist' => [
                'name' => 'গাজীপুর জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, গাজীপুর', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'gazipur.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'kaliakair' => ['name' => 'কালিয়াকৈর', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, কালিয়াকৈর', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                    'sreepur' => ['name' => 'শ্রীপুর', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, শ্রীপুর', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ঢাকার অন্যান্য জেলা... (একই কাঠামো অনুসরণ করুন)
            'narayanganj_dist' => [
                'name' => 'নারায়ণগঞ্জ জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, নারায়ণগঞ্জ', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'narayanganj.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'araihazar' => ['name' => 'আড়াইহাজার', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, আড়াইহাজার', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... ফরিদপুর, কিশোরগঞ্জ, মানিকগঞ্জ, মুন্সিগঞ্জ, নরসিংদী, রাজবাড়ী, শরীয়তপুর, মাদারীপুর, টাঙ্গাইল, গোপালগঞ্জ ...
        ]
    ],
    // 2. চট্টগ্রাম বিভাগ
    'chattogram' => [
        'name' => 'চট্টগ্রাম বিভাগ',
        'officer' => ['name' => 'জনাব মোঃ রফিক', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'chattogram.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'chattogram_dist' => [
                'name' => 'চট্টগ্রাম জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, চট্টগ্রাম', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'chattogram.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'mirsharai' => ['name' => 'মীরসরাই', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, মীরসরাই', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                    'sitakunda' => ['name' => 'সীতাকুণ্ড', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, সীতাকুণ্ড', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            'coxsbazar_dist' => [
                'name' => 'কক্সবাজার জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, কক্সবাজার', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'coxsbazar.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'teknaf' => ['name' => 'টেকনাফ', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, টেকনাফ', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... কুমিল্লা, ফেনী, ব্রাহ্মণবাড়িয়া, রাঙ্গামাটি, নোয়াখালী, চাঁদপুর, লক্ষ্মীপুর, বান্দরবান, খাগড়াছড়ি ...
        ]
    ],
    // 3. খুলনা বিভাগ
    'khulna' => [
        'name' => 'খুলনা বিভাগ',
        'officer' => ['name' => 'জনাব আলমগীর হোসেন', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'khulna.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'khulna_dist' => [
                'name' => 'খুলনা জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, খুলনা', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'khulna.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'dumuria' => ['name' => 'ডুমুরিয়া', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, ডুমুরিয়া', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            'jessore_dist' => [
                'name' => 'যশোর জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, যশোর', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'jessore.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'jhikargacha' => ['name' => 'ঝিকরগাছা', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, ঝিকরগাছা', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                    'sharsha' => ['name' => 'শার্শা', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, শার্শা', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            'bagerhat_dist' => [
                'name' => 'বাগেরহাট জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, বাগেরহাট', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'bagerhat.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'fakirhat' => ['name' => 'ফকিরহাট', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, ফকিরহাট', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... সাতক্ষীরা, ঝিনাইদহ, কুষ্টিয়া, চুয়াডাঙ্গা, মাগুরা, মেহেরপুর, নড়াইল ...
        ]
    ],
    // 4. রাজশাহী বিভাগ
    'rajshahi' => [
        'name' => 'রাজশাহী বিভাগ',
        'officer' => ['name' => 'জনাব আব্দুল ওয়াহাব', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'rajshahi.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'rajshahi_dist' => [
                'name' => 'রাজশাহী জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, রাজশাহী', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'rajshahi.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'paba' => ['name' => 'পবা', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, পবা', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            'bogra_dist' => [
                'name' => 'বগুড়া জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, বগুড়া', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'bogra.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'shibganj' => ['name' => 'শিবগঞ্জ', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, শিবগঞ্জ', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... পাবনা, সিরাজগঞ্জ, নওগাঁ, নাটোর, চাঁপাইনবাবগঞ্জ, জয়পুরহাট ...
        ]
    ],
    // 5. বরিশাল বিভাগ
    'barishal' => [
        'name' => 'বরিশাল বিভাগ',
        'officer' => ['name' => 'জনাব মোঃ সাইদুর রহমান', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'barishal.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'barishal_dist' => [
                'name' => 'বরিশাল জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, বরিশাল', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'barishal.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'bakerganj' => ['name' => 'বাকেরগঞ্জ', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, বাকেরগঞ্জ', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... পটুয়াখালী, ভোলা, পিরোজপুর, বরগুনা, ঝালকাঠি ...
        ]
    ],
    // 6. সিলেট বিভাগ
    'sylhet' => [
        'name' => 'সিলেট বিভাগ',
        'officer' => ['name' => 'জনাব মোঃ আনোয়ার হোসেন', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'sylhet.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'sylhet_dist' => [
                'name' => 'সিলেট জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, সিলেট', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'sylhet.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'sadar' => ['name' => 'সিলেট সদর', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, সিলেট সদর', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... হবিগঞ্জ, মৌলভীবাজার, সুনামগঞ্জ ...
        ]
    ],
    // 7. রংপুর বিভাগ
    'rangpur' => [
        'name' => 'রংপুর বিভাগ',
        'officer' => ['name' => 'জনাব মোঃ আশরাফুল', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'rangpur.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'rangpur_dist' => [
                'name' => 'রংপুর জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, রংপুর', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'rangpur.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'sadar' => ['name' => 'রংপুর সদর', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, রংপুর সদর', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... দিনাজপুর, গাইবান্ধা, কুড়িগ্রাম, নীলফামারী, পঞ্চগড়, ঠাকুরগাঁও, লালমনিরহাট ...
        ]
    ],
    // 8. ময়মনসিংহ বিভাগ
    'mymensingh' => [
        'name' => 'ময়মনসিংহ বিভাগ',
        'officer' => ['name' => 'জনাব মোঃ আব্দুল্লাহ', 'title' => 'বিভাগীয় উপপরিচালক', 'contact' => 'mymensingh.div@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
        'districts' => [
            'mymensingh_dist' => [
                'name' => 'ময়মনসিংহ জেলা',
                'officer' => ['name' => 'জেলা মৎস্য কর্মকর্তা, ময়মনসিংহ', 'title' => 'জেলা মৎস্য কর্মকর্তা', 'contact' => 'mymensingh.dist@fisheries.gov.bd', 'hours' => 'সকাল ৯টা - বিকাল ৫টা'],
                'upazilas' => [
                    'sadar' => ['name' => 'ময়মনসিংহ সদর', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, ময়মনসিংহ সদর', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                    'fulbaria' => ['name' => 'ফুলবাড়িয়া', 'officer' => ['name' => 'উপজেলা মৎস্য কর্মকর্তা, ফুলবাড়িয়া', 'title' => 'উপজেলা মৎস্য কর্মকর্তা', 'contact' => '০১xxxxxxxxx', 'hours' => 'সকাল ৯টা - বিকাল ৫টা']],
                ]
            ],
            // ... জামালপুর, নেত্রকোনা, শেরপুর ...
        ]
    ],
];

?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মৎস্য কর্মকর্তা তথ্যভান্ডার - Fish Care</title>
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
        .form-select:disabled {
            background-color: #e9ecef;
        }
        #officer-info-card {
            display: none; /* ডিফল্টভাবে লুকানো থাকবে */
        }
        .officer-card-title {
            color: #0d6efd;
            font-weight: 600;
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
                        <a class="nav-link" href="<?php echo BASE_URL; ?>tools_dashboard.php">টুলস ও সেবা</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>advice.php">পরামর্শ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>diseases.php">রোগ ব্যবস্থাপনা</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php echo BASE_URL; ?>forum.php">কর্মকর্তা তথ্য</a>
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
            <h1 class="page-header"><i class="fas fa-users"></i> মৎস্য কর্মকর্তা তথ্যভান্ডার</h1>
            <p class="lead text-muted">আপনার এলাকার মৎস্য কর্মকর্তার সাথে যোগাযোগের তথ্য খুঁজুন।</p>
            <p class="text-info"><i class="fas fa-info-circle"></i> দ্রষ্টব্য: সকল তথ্য কাল্পনিক। তবে অফিসিয়াল মেইল প্রদশিত। পুরো আসল তথ্যের জন্য <a href="http://www.fisheries.gov.bd/" target="_blank">মৎস্য অধিদপ্তর</a>-এর ওয়েবসাইটে যোগাযোগ করুন।</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="select-division" class="form-label fw-bold">বিভাগ নির্বাচন করুন:</label>
                                <select class="form-select" id="select-division">
                                    <option value="" selected>--- বিভাগ ---</option>
                                    <?php 
                                        // PHP অ্যারে থেকে বিভাগ লোড করা
                                        foreach ($officer_data as $div_key => $div_value) {
                                            echo "<option value=\"$div_key\">{$div_value['name']}</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="select-district" class="form-label fw-bold">জেলা নির্বাচন করুন:</label>
                                <select class="form-select" id="select-district" disabled>
                                    <option value="">--- প্রথমে বিভাগ বাছুন ---</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="select-upazila" class="form-label fw-bold">উপজেলা নির্বাচন করুন:</label>
                                <select class="form-select" id="select-upazila" disabled>
                                    <option value="">--- প্রথমে জেলা বাছুন ---</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div id="officer-info-card" class="card shadow-sm bg-light border-0">
                            <div class="card-body">
                                <h4 class="officer-card-title mb-3" id="officer-area"></h4>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-tie fa-3x text-muted me-3"></i>
                                    <div>
                                        <h5 class="mb-0" id="officer-name"></h5>
                                        <p class="mb-1 text-muted" id="officer-title"></p>
                                        <p class="mb-1">
                                            <i class="fas fa-phone-alt" title="যোগাযোগ"></i> 
                                            <span id="officer-contact"></span>
                                        </p>
                                        <p class="mb-0">
                                            <i class="fas fa-clock" title="অফিসের সময়"></i> 
                                            <span id="officer-hours"></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div id="officer-info-placeholder" class="text-center text-muted p-4">
                            <p class="mb-0">অনুগ্রহ করে তালিকা থেকে বিভাগ, জেলা বা উপজেলা নির্বাচন করুন।</p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> <footer class="text-center p-4 bg-dark text-white mt-5">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Fish Care. সকল স্বত্ব সংরক্ষিত।</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script type="text/javascript">
        // PHP অ্যারে-কে JavaScript অবজেক্টে রূপান্তর
        const officerData = <?php echo json_encode($officer_data, JSON_UNESCAPED_UNICODE); ?>;
        
        // HTML এলিমেন্টগুলো সিলেক্ট করা
        const divSelect = document.getElementById('select-division');
        const distSelect = document.getElementById('select-district');
        const upaSelect = document.getElementById('select-upazila');
        
        const infoCard = document.getElementById('officer-info-card');
        const infoPlaceholder = document.getElementById('officer-info-placeholder');
        
        // --- ইভেন্ট লিসেনার ---

        // ১. বিভাগ পরিবর্তন হলে
        divSelect.addEventListener('change', function() {
            const divKey = this.value;
            
            // জেলা ও উপজেলা রিসেট করুন
            resetDistricts();
            resetUpazilas();
            
            if (divKey) {
                // জেলা ড্রপডাউন এনাবল করুন ও তথ্য লোড করুন
                distSelect.disabled = false;
                distSelect.innerHTML = '<option value="" selected>--- জেলা বাছুন ---</option>';
                
                const districts = officerData[divKey].districts;
                for (const distKey in districts) {
                    distSelect.innerHTML += `<option value="${distKey}">${districts[distKey].name}</option>`;
                }
                
                // বিভাগীয় কর্মকর্তার তথ্য দেখান
                displayOfficerInfo(officerData[divKey]);
            } else {
                // কোনো বিভাগ সিলেক্ট না থাকলে রিসেট করুন
                resetDistricts();
                resetUpazilas();
                hideOfficerInfo();
            }
        });
        
        // ২. জেলা পরিবর্তন হলে
        distSelect.addEventListener('change', function() {
            const divKey = divSelect.value;
            const distKey = this.value;
            
            // উপজেলা রিসেট করুন
            resetUpazilas();
            
            if (distKey) {
                // উপজেলা ড্রপডাউন এনাবল করুন ও তথ্য লোড করুন
                upaSelect.disabled = false;
                upaSelect.innerHTML = '<option value="" selected>--- উপজেলা বাছুন ---</option>';
                
                // জেলার অধীনে উপজেলা আছে কিনা চেক করুন
                if (officerData[divKey].districts[distKey].hasOwnProperty('upazilas')) {
                    const upazilas = officerData[divKey].districts[distKey].upazilas;
                    for (const upaKey in upazilas) {
                        upaSelect.innerHTML += `<option value="${upaKey}">${upazilas[upaKey].name}</option>`;
                    }
                } else {
                    upaSelect.innerHTML = '<option value="">--- কোনো উপজেলা নেই ---</option>';
                }

                
                // জেলা কর্মকর্তার তথ্য দেখান
                displayOfficerInfo(officerData[divKey].districts[distKey]);
            } else {
                // কোনো জেলা সিলেক্ট না থাকলে বিভাগীয় তথ্য দেখান
                displayOfficerInfo(officerData[divKey]);
            }
        });
        
        // ৩. উপজেলা পরিবর্তন হলে
        upaSelect.addEventListener('change', function() {
            const divKey = divSelect.value;
            const distKey = distSelect.value;
            const upaKey = this.value;
            
            if (upaKey) {
                // উপজেলা কর্মকর্তার তথ্য দেখান
                displayOfficerInfo(officerData[divKey].districts[distKey].upazilas[upaKey]);
            } else {
                // কোনো উপজেলা সিলেক্ট না থাকলে জেলা তথ্য দেখান
                displayOfficerInfo(officerData[divKey].districts[distKey]);
            }
        });
        
        // --- হেলপার ফাংশন ---

        function displayOfficerInfo(data) {
            infoPlaceholder.style.display = 'none';
            infoCard.style.display = 'block';
            
            document.getElementById('officer-area').innerText = data.name + " কার্যালয়";
            document.getElementById('officer-name').innerText = data.officer.name;
            document.getElementById('officer-title').innerText = data.officer.title;
            document.getElementById('officer-contact').innerText = data.officer.contact;
            document.getElementById('officer-hours').innerText = data.officer.hours;
        }

        function hideOfficerInfo() {
            infoPlaceholder.style.display = 'block';
            infoCard.style.display = 'none';
        }

        function resetDistricts() {
            distSelect.disabled = true;
            distSelect.innerHTML = '<option value="">--- প্রথমে বিভাগ বাছুন ---</option>';
        }

        function resetUpazilas() {
            upaSelect.disabled = true;
            upaSelect.innerHTML = '<option value="">--- প্রথমে জেলা বাছুন ---</option>';
        }
    </script>

</body>
</html>