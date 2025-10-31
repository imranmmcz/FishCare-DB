

<?php
// config.php ফাইলটি ইনক্লুড করুন। এটি BASE_URL ভ্যারিয়েবল ও সেশন নিয়ে আসবে।
include_once 'config.php';

// --- মাছের রোগের ডেটাবেস ---
// বাস্তব অ্যাপ্লিকেশনে, এই তথ্যগুলো আপনার MySQL ডেটাবেস থেকে আসতে পারে।

$disease_data = [
    'ulcer_syndrome' => [
        'name' => 'ক্ষত রোগ (Epizootic Ulcerative Syndrome - EUS)',
        'image' => 'https://placehold.co/600x400/dc3545/white?text=EUS+(Ulcer)',
        'affected_fish' => 'রুই, কাতলা, মৃগেল, পুঁটি, শোল, টাকি, পাঙ্গাস সহ প্রায় সব স্বাদু পানির মাছ।',
        'symptoms' => [
            'প্রথমে মাছের গায়ে লালচে দাগ দেখা দেয়।',
            'পরে সেই দাগ গভীর ক্ষতে পরিণত হয়, কখনো কখনো ভেতরের মাংস বা কাঁটা দেখা যায়।',
            'মাছ ভারসাম্যহীনভাবে সাঁতার কাটে, খাওয়া-দাওয়া ছেড়ে দেয়।',
            'এই রোগটি মূলত শীতকালে (নভেম্বর-ফেব্রুয়ারি) বেশি দেখা যায়, যখন তাপমাত্রা কমে যায়।'
        ],
        'prevention' => [
            'শীতের শুরুতে (অক্টোবর-নভেম্বর) পুকুরে শতাংশ প্রতি ১ কেজি হারে চুন প্রয়োগ করা।',
            'পুকুর প্রস্তুতির সময় ভালোভাবে শুকিয়ে জীবাণুমুক্ত করা।',
            'বাইরের দূষিত পানি যেন পুকুরে প্রবেশ না করে সেদিকে খেয়াল রাখা।',
            'মাছের ঘনত্ব ঠিক রাখা।'
        ],
        'treatment' => [
            'আক্রান্ত পুকুরে শতাংশ প্রতি ১ কেজি চুন ও ১ কেজি লবণ (একত্রে) ৭ দিন পর পর ২-৩ বার প্রয়োগ করতে হবে।',
            'ক্ষত বেশি হলে, শতাংশ প্রতি ২৫ গ্রাম হারে পটাশিয়াম পারম্যাঙ্গানেট (KMnO4) বা ৫০ গ্রাম ব্লিচিং পাউডার ব্যবহার করা যেতে পারে।'
        ],
        'medicines' => [
            // প্রতিটি ঔষধের লিঙ্ক আপনার দেওয়া ওয়েবসাইট
            ['name' => 'KMnO4 (পটাশ)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Timsen (জীবাণুনাশক)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Geotox (গ্যাস নিরাময়ক)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Lime (চুন)', 'link' => 'https://fishcare.com.bd/shop/']
        ]
    ],
    'white_spot_ich' => [
        'name' => 'সাদা দাগ রোগ (White Spot / Ich)',
        'image' => 'https://placehold.co/600x400/dc3545/white?text=White+Spot',
        'affected_fish' => 'রুই, কাতলা, পাঙ্গাস, শিং, মাগুর, কৈ (বিশেষত পোনা ও ছোট মাছে)।',
        'symptoms' => [
            'মাছের সারা শরীরে, পাখনায় ও ফুলকায় লবণের দানার মতো ছোট ছোট সাদা দাগ দেখা যায়।',
            'মাছ অস্বস্তি বোধ করে এবং পুকুরের পাড়ে বা শক্ত বস্তুর সাথে গা ঘষতে থাকে।',
            'খাবার গ্রহণে অনীহা দেখা দেয়।',
            'হঠাৎ তাপমাত্রা কমে গেলে বা আবহাওয়া পরিবর্তনে এই রোগ (পরজীবী) দেখা দেয়।'
        ],
        'prevention' => [
            'পুকুরে নতুন মাছ ছাড়ার আগে লবণ পানিতে (Salt Dip) বা ফরমালিন দ্রবণে গোসল করানো।',
            'পানির তাপমাত্রা যেন হঠাৎ খুব বেশি ওঠানামা না করে সেদিকে খেয়াল রাখা।'
        ],
        'treatment' => [
            'শতাংশ প্রতি ১ কেজি হারে লবণ (NaCl) ৩-৫ দিন প্রয়োগ করা।',
            'তাপমাত্রা বাড়ানো সম্ভব হলে (যেমন হ্যাচারিতে) তাপমাত্রা ৩০°C এ ৩-৫ দিন রাখা।',
            'প্রতি লিটার পানিতে ০.২ মিলিগ্রাম মেথিলিন ব্লু ব্যবহার করা যেতে পারে।'
        ],
        'medicines' => [
            ['name' => 'Malachite Green (সতর্কতার সাথে)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Formalin', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Ich-Cure', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Salt (লবণ)', 'link' => 'https://fishcare.com.bd/shop/']
        ]
    ],
    'fin_rot' => [
        'name' => 'লেজ ও পাখনা পচা রোগ (Fin & Tail Rot)',
        'image' => 'https://placehold.co/600x400/dc3545/white?text=Fin+Rot',
        'affected_fish' => 'শিং, মাগুর, পাঙ্গাস, তেলাপিয়া, কৈ (অধিক ঘনত্বে চাষে)।',
        'symptoms' => [
            'মাছের পাখনা ও লেজের প্রান্ত থেকে ক্ষয় হতে শুরু করে।',
            'আক্রান্ত স্থান প্রথমে ফ্যাকাশে বা সাদাটে দেখায়, পরে পচে গিয়ে খসে পড়ে।',
            'মাছ ভারসাম্যহীনভাবে সাঁতার কাটে।',
            'এটি মূলত ব্যাকটেরিয়াজনিত রোগ, যা পানির গুণমান খারাপ হলে হয়।'
        ],
        'prevention' => [
            'পানির গুণমান ঠিক রাখা, অতিরিক্ত অ্যামোনিয়া যেন না বাড়ে।',
            'মাছের ঘনত্ব (Stocking Density) সঠিক রাখা।',
            'মাছ যেন আঘাত না পায় বা একে অপরকে আক্রমণ না করে সেদিকে খেয়াল রাখা।'
        ],
        'treatment' => [
            'আক্রান্ত মাছকে আলাদা করে পটাশ (KMnO4) বা কপার সালফেট দ্রবণে গোসল করানো।',
            'খাবারের সাথে অ্যান্টিবায়োটিক (যেমন Oxytetracycline) মিশিয়ে খাওয়ানো (বিশেষজ্ঞের পরামর্শে)।'
        ],
        'medicines' => [
            ['name' => 'Oxytetracycline (অ্যান্টিবায়োটিক)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'KMnO4 (পটাশ)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Acriflavine', 'link' => 'https://fishcare.com.bd/shop/']
        ]
    ],
    'wssv_shrimp' => [
        'name' => 'চিংড়ির সাদা দাগ রোগ (White Spot Syndrome Virus - WSSV)',
        'image' => 'https://placehold.co/600x400/dc3545/white?text=WSSV+(Shrimp)',
        'affected_fish' => 'বাগদা চিংড়ি (Penaeus monodon), গলদা চিংড়ি (M. rosenbergii)।',
        'symptoms' => [
            'চিংড়ির খোলসের নিচে সাদাটে চুনের মতো দাগ দেখা যায়।',
            'চিংড়ি খাওয়া-দাওয়া পুরোপুরি বন্ধ করে দেয় এবং নিস্তেজ হয়ে কিনারে চলে আসে।',
            'খামারে ব্যাপক মড়ক দেখা দেয় (৭২-৯৬ ঘণ্টার মধ্যে)।'
        ],
        'prevention' => [
            'এটি ভাইরাসজনিত রোগ, এর কোনো চিকিৎসা নেই। প্রতিরোধই একমাত্র উপায়।',
            'অবশ্যই ভাইরাস মুক্ত পোনা (SPF - Specific Pathogen Free) সংগ্রহ করা।',
            'খামারে কঠোর জৈব নিরাপত্তা (Bio-security) মেনে চলা (পাখি, কাঁকড়া, মানুষ প্রবেশে কড়াকড়ি)।',
            'পানির গুণমান, বিশেষ করে ক্ষারত্ব (Alkalinity) ও pH ঠিক রাখা।'
        ],
        'treatment' => [
            '**এর কোনো কার্যকরী চিকিৎসা নেই।**',
            'আক্রান্ত ঘের শনাক্ত হলে দ্রুত ক্লোরিন বা ব্লিচিং পাউডার দিয়ে সকল চিংড়ি মেরে ফেলা এবং পরবর্তী চাষের জন্য ঘেরকে সম্পূর্ণভাবে জীবাণুমুক্ত করা।'
        ],
        'medicines' => [
            ['name' => 'Virkon S (জীবাণুনাশক)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Bleaching Powder (জীবাণুনাশক)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Chlorine', 'link' => 'https://fishcare.com.bd/shop/']
        ]
    ],
    'dropsy' => [
        'name' => 'ড্রপসি বা পেট ফোলা রোগ (Dropsy)',
        'image' => 'https://placehold.co/600x400/dc3545/white?text=Dropsy',
        'affected_fish' => 'রুই, কাতলা, তেলাপিয়া, কৈ এবং বিভিন্ন শোভাবর্ধক মাছ।',
        'symptoms' => [
            'মাছের পেট অস্বাভাবিকভাবে ফুলে যায়, কারণ ভেতরে পানি জমে যায়।',
            'মাছের আঁশগুলো খাড়া হয়ে যায় (দেখতে পাইন ফলের মতো)।',
            'চোখ বড় হয়ে কোটর থেকে বের হয়ে আসে (Pop-eye)।',
            'মাছ নিস্তেজ হয়ে পড়ে এবং সাঁতার কাটতে পারে না।'
        ],
        'prevention' => [
            'পানির গুণমান সর্বোচ্চ পর্যায়ে রাখা এবং মাছকে পুষ্টিকর ও তাজা খাদ্য দেওয়া।',
            'পুকুরে অতিরিক্ত বর্জ্য বা কাদা জমতে না দেওয়া।'
        ],
        'treatment' => [
            'এই রোগ দেখা দিলে চিকিৎসা কঠিন, কারণ এটি কিডনির অকার্যকারিতার লক্ষণ।',
            'আক্রান্ত মাছকে দ্রুত সরিয়ে ফেলা।',
            'অ্যান্টিবায়োটিক যুক্ত খাবার এবং পানিতে লবণ (Epsom Salt) ব্যবহার করে কিছু উপকার পাওয়া যেতে পারে।'
        ],
        'medicines' => [
            ['name' => 'Epsom Salt (ম্যাগনেসিয়াম সালফেট)', 'link' => 'https://fishcare.com.bd/shop/'],
            ['name' => 'Fish-Cycline (অ্যান্টিবায়োটিক)', 'link' => 'https://fishcare.com.bd/shop/']
        ]
    ],
];

?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মাছের রোগ ব্যবস্থাপনা - Fish Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .page-header {
            color: #d9534f; /* লাল রঙ রোগের জন্য */
            border-bottom: 3px solid #dc3545;
            padding-bottom: 10px;
            margin-bottom: 2rem;
            display: inline-block;
        }
        
        /* সাইডবার নেভিগেশন */
        .sticky-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 80px; 
            max-height: 80vh;
            overflow-y: auto;
        }
        .nav-link.active {
            background-color: #dc3545;
            color: white !important;
        }
        .nav-link {
            font-weight: 500;
        }
        
        /* অ্যাকর্ডিয়ন বাটন স্টাইল */
        .accordion-button {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
        }
        .accordion-button:not(.collapsed) {
            background-color: #fdf2f2;
            color: #d9534f;
        }
        
        /* অ্যাকর্ডিয়নের ভিতরের কন্টেন্ট */
        .accordion-body h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #d9534f; /* লাল হেডিং */
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-top: 1.5rem;
        }
        .accordion-body h3:first-child {
            margin-top: 0;
        }
        .accordion-body h3 i {
            width: 30px;
            text-align: center;
        }
        
        /* অ্যাকর্ডিয়ন বাটনের ছোট ছবি */
        .advice-img-icon {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
            margin-right: 15px;
            border: 2px solid #ddd;
        }
        
        /* বিশেষ সতর্কতা বক্স */
        .disclaimer-box {
            border-left: 5px solid #f0ad4e; /* Warning color */
            background-color: #fcf8e3;
            padding: 15px;
            border-radius: 5px;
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
                        <a class="nav-link active" aria-current="page" href="<?php echo BASE_URL; ?>diseases.php">রোগ ব্যবস্থাপনা</a>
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
            <h1 class="page-header"><i class="fas fa-first-aid"></i> মাছের রোগ ব্যবস্থাপনা</h1>
            <p class="lead text-muted">মাছের সাধারণ রোগ, লক্ষণ, প্রতিরোধ এবং প্রতিকার সম্পর্কে বিস্তারিত জানুন।</p>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-4">
                <div class="card sticky-sidebar shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-list-ul"></i> রোগের তালিকা</h5>
                    </div>
                    <div class="list-group list-group-flush" id="quickNav">
                        <?php foreach ($disease_data as $key => $disease): ?>
                            <a class="list-group-item list-group-item-action" href="#nav-<?php echo $key; ?>">
                                <?php echo htmlspecialchars($disease['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                
                <div class="accordion" id="diseaseAccordion">
                    
                    <?php 
                    $first_item = true; // প্রথম আইটেমটি ডিফল্টভাবে খোলা রাখার জন্য
                    foreach ($disease_data as $key => $disease): 
                    ?>
                    
                    <div class="accordion-item shadow-sm mb-2" id="nav-<?php echo $key; ?>">
                        <h2 class="accordion-header" id="heading-<?php echo $key; ?>">
                            <button class="accordion-button <?php echo $first_item ? '' : 'collapsed'; ?>" 
                                    type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-<?php echo $key; ?>" 
                                    aria-expanded="<?php echo $first_item ? 'true' : 'false'; ?>" 
                                    aria-controls="collapse-<?php echo $key; ?>">
                                
                                <img src="<?php echo htmlspecialchars($disease['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($disease['name']); ?>" 
                                     class="advice-img-icon">
                                     
                                <?php echo htmlspecialchars($disease['name']); ?>
                            </button>
                        </h2>
                        <div id="collapse-<?php echo $key; ?>" 
                             class="accordion-collapse collapse <?php echo $first_item ? 'show' : ''; ?>" 
                             aria-labelledby="heading-<?php echo $key; ?>" 
                             data-bs-parent="#diseaseAccordion">
                            
                            <div class="accordion-body">
                                
                                <h3><i class="fas fa-fish text-secondary"></i> আক্রান্ত মাছ</h3>
                                <p><?php echo htmlspecialchars($disease['affected_fish']); ?></p>

                                <h3><i class="fas fa-eye text-warning"></i> লক্ষণ ও সময় (Symptoms)</h3>
                                <ul>
                                    <?php foreach ($disease['symptoms'] as $symptom): ?>
                                        <li><?php echo htmlspecialchars($symptom); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <h3><i class="fas fa-shield-alt text-success"></i> প্রতিরোধে করণীয় (Prevention)</h3>
                                <ul>
                                    <?php foreach ($disease['prevention'] as $item): ?>
                                        <li><?php echo htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <h3><i class="fas fa-medkit text-info"></i> প্রতিকার ও চিকিৎসা (Treatment)</h3>
                                <ul>
                                    <?php foreach ($disease['treatment'] as $item): ?>
                                        <li><?php echo htmlspecialchars($item); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                
                                <h3><i class="fas fa-pills text-primary"></i> প্রয়োজনীয় ঔষধ</h3>
                                <p>এই রোগের চিকিৎসায় সাধারণত নিম্নলিখিত ঔষধ বা রাসায়নিক ব্যবহৃত হয়।</p>
                                
                                <div class="list-group">
                                    <?php foreach ($disease['medicines'] as $med): ?>
                                        <a href="<?php echo htmlspecialchars($med['link']); ?>" 
                                           target="_blank" 
                                           class="list-group-item list-group-item-action list-group-item-primary d-flex justify-content-between align-items-center">
                                            
                                            <strong><i class="fas fa-capsules"></i> <?php echo htmlspecialchars($med['name']); ?></strong>
                                            
                                            <span class="badge bg-primary rounded-pill">
                                                <i class="fas fa-external-link-alt"></i> ঔষধের তথ্যের জন্য ক্লিক করুন
                                            </span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>

                                <div class="disclaimer-box mt-3">
                                    <strong><i class="fas fa-exclamation-triangle"></i> বিশেষ সতর্কতা:</strong> যেকোনো ঔষধ বা রাসায়নিক প্রয়োগের আগে অবশ্যই একজন মৎস্য বিশেষজ্ঞের সাথে পরামর্শ করুন। ঔষধে ক্লিক করলে তা প্রাপ্যতার জন্য <strong><a href="https://fishcare.com.bd/shop/" target="_blank">fishcare.com.bd</a></strong> ওয়েবসাইটে নিয়ে যাবে।
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php 
                        $first_item = false; // শুধুমাত্র প্রথম আইটেমটি খোলা থাকবে
                    endforeach; 
                    ?>
                    
                </div> </div> </div> </div> <footer class="text-center p-4 bg-dark text-white mt-5">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Fish Care. সকল স্বত্ব সংরক্ষিত।</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>