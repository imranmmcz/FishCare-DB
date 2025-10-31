<?php
// config.php ফাইলটি ইনক্লুড করুন। এটি BASE_URL ভ্যারিয়েবল ও সেশন নিয়ে আসবে।
include_once 'config.php';

// --- মাছের প্রজাতির ডেটা (চাষের পরামর্শ সহ সম্পূর্ণ ডেটাবেস - কোনো "Coming Soon" নেই) ---
$species_data = [
    
    // --- স্বাদু পানির মাছ ---
    'rui' => [
        'name' => 'রুই (Rui)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Rui+Fish',
        'scientific_name' => 'Labeo rohita',
        'farming_guide' => [
            'farming_method' => 'কার্প মিশ্র চাষ (Poly-culture) পদ্ধতির জন্য রুই মাছ অপরিহার্য। এটি পানির মধ্য স্তরে খাবার গ্রহণ করে। পুকুর প্রস্তুতির সময় প্রতি শতাংশে ১ কেজি চুন ও ১০ কেজি গোবর সার প্রয়োগ করতে হয়। পোনা ছাড়ার ৭-১০ দিন পর শতাংশ প্রতি ১০-১৫টি রুই মাছের পোনা (৩-৫ ইঞ্চি) ছাড়া যায়।',
            'disease_management' => 'রুই মাছের ক্ষত রোগ (Ulcer) ও লেজ পচা রোগ সাধারণ। প্রতিকার হিসেবে প্রতি শতাংশে ১ কেজি চুন ও ১ কেজি লবণ প্রয়োগ করতে হবে। আক্রান্ত মাছকে পটাশ (KMnO4) মেশানো পানিতে গোসল করিয়ে পুকুরে ছাড়তে হবে। বিস্তারিত জানতে আমাদের "রোগ ব্যবস্থাপনা" পেজ দেখুন।',
            'harvesting' => 'সাধারণত ৮-১০ মাস পর মাছের গড় ওজন ৭০০ গ্রাম থেকে ১ কেজি হলে বাজারজাত করা হয়। আহরণের জন্য বেড় জাল (Seine Net) ব্যবহার করা হয়। আংশিক আহরণ করলে পুকুরে মাছের ঘনত্ব ঠিক থাকে।',
            'marketing' => 'সারা বছরই বাজারে তাজা রুই মাছের ব্যাপক চাহিদা থাকে। সরাসরি পাইকারি বাজারে বা স্থানীয় আড়তে বিক্রি করা যায়। প্রক্রিয়াজাতকরণের চেয়ে তাজা মাছের মূল্য বেশি পাওয়া যায়।',
            'care_suggestions' => 'পানির অক্সিজেন ঠিক রাখতে মাঝে মাঝে প্যাডেল হুইল বা পাম্প চালানো যেতে পারে। নিয়মিত জাল টেনে মাছের স্বাস্থ্য পরীক্ষা করা উচিত। গ্রাস কার্প থাকলে কলাপাতা বা ঘাস সরবরাহ করতে হবে।'
        ]
    ],
    'katla' => [
        'name' => 'কাতলা (Katla)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Katla+Fish',
        'scientific_name' => 'Catla catla',
        'farming_guide' => [
            'farming_method' => 'এটিও কার্প মিশ্র চাষের মাছ। পানির উপরিভাগে খাবার খায়। রুই মাছের মতোই এর চাষ পদ্ধতি, তবে এটি রুইয়ের চেয়ে দ্রুত বাড়ে। শতাংশ প্রতি ১০-১২টি পোনা ছাড়া যায়।',
            'disease_management' => 'কাতলা মাছের ফুলকা পচা রোগ বেশি দেখা যায়। পানির গুণমান খারাপ হলে বা অ্যামোনিয়া বেড়ে গেলে এই রোগ হয়। নিয়মিত পানি পরিবর্তন বা জিওলাইট প্রয়োগ করতে হবে।',
            'harvesting' => 'এক বছরেই দেড় থেকে দুই কেজি ওজন হতে পারে। বড় সাইজের কাতলা মাছের বাজারমূল্য বেশি।',
            'marketing' => 'বড় আকারের কাতলা মাছ বিয়ে বা অন্যান্য অনুষ্ঠানে বেশি ব্যবহৃত হয়, তাই এর আলাদা বাজার চাহিদা আছে।',
            'care_suggestions' => 'যেহেতু এটি ওপরের স্তরের মাছ, তাই সিলভার কার্পের সাথে একটি নির্দিষ্ট অনুপাতে ছাড়তে হবে যেন খাদ্য প্রতিযোগিতা তৈরি না হয়।'
        ]
    ],
    'mrigel' => [
        'name' => 'মৃগেল (Mrigel)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Mrigel+Fish',
        'scientific_name' => 'Cirrhinus cirrhosus',
        'farming_guide' => [
            'farming_method' => 'কার্প মিশ্র চাষে পানির নিম্ন স্তরের (তলদেশের) মাছ হিসেবে মৃগেল চাষ করা হয়। শতাংশ প্রতি ১০-১৫টি পোনা ছাড়া যায়।',
            'disease_management' => 'তলদেশের মাছ হওয়ায় পরজীবী দ্বারা আক্রান্ত হওয়ার সম্ভাবনা বেশি থাকে। পুকুর প্রস্তুতির সময় ভালোভাবে শুকিয়ে ব্লিচিং পাউডার ছিটাতে হবে।',
            'harvesting' => 'বৃদ্ধির হার রুই বা কাতলার চেয়ে কিছুটা কম। এক বছরে ৫০০-৭০০ গ্রাম হতে পারে।',
            'marketing' => 'নিম্নবিত্ত ও মধ্যবিত্ত ক্রেতাদের কাছে এর চাহিদা ভালো।',
            'care_suggestions' => 'পুকুরের তলদেশে যেন অতিরিক্ত কাদা বা বর্জ্য না জমে সেদিকে খেয়াল রাখতে হবে।'
        ]
    ],
    'tilapia' => [
        'name' => 'মনোসেক্স তেলাপিয়া',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Tilapia+Fish',
        'scientific_name' => 'Oreochromis niloticus',
        'farming_guide' => [
            'farming_method' => 'মনোসেক্স তেলাপিয়া একক চাষ বা পাঙ্গাসের সাথে মিশ্র চাষে খুবই লাভজনক। এটি উচ্চ ঘনত্বে (High Density) চাষ করা যায়। প্রতি শতাংশে ১৫০-২০০ টি পোনা ছাড়া যায়।',
            'disease_management' => 'তেলাপিয়ার রোগ প্রতিরোধ ক্ষমতা অনেক বেশি। তবে শীতকালে ব্যাকটেরিয়াজনিত ইনফেকশন হতে পারে। পানি পরিষ্কার রাখা ও মানসম্মত ফিড প্রদান করা জরুরি।',
            'harvesting' => 'মাত্র ৪-৬ মাসের মধ্যে বাজারজাত করা যায়। আংশিক আহরণ (Partial Harvesting) পদ্ধতিতে বড় মাছগুলো ধরে বিক্রি করা যায়। এতে কম সময়ে বেশি লাভ করা সম্ভব।',
            'marketing' => 'স্থানীয় বাজারে এর চাহিদা অকল্পনীয়। রেস্তোরাঁ ও সাধারণ পরিবারে এটি খুবই জনপ্রিয়। দাম তুলনামূলক কম হওয়ায় এর ক্রেতা অনেক।',
            'care_suggestions' => 'অতিরিক্ত বংশবিস্তার রোধ করতে অবশ্যই মনোসেক্স পোনা (শুধুমাত্র পুরুষ পোনা) ছাড়তে হবে। শীতকালে গভীর পানি নিশ্চিত করতে হবে এবং ফিড দেওয়া কমিয়ে দিতে হবে।'
        ]
    ],
    'pangas' => [
        'name' => 'পাঙ্গাস (Pangas)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Pangas+Fish',
        'scientific_name' => 'Pangasianodon hypophthalmus',
        'farming_guide' => [
            'farming_method' => 'অত্যধিক ঘনত্বে (High Density) চাষের জন্য পাঙ্গাস সেরা। এটি বাতাস থেকে সরাসরি অক্সিজেন নিতে পারে। প্রতি শতাংশে ২৫০-৩০০টি পর্যন্ত পোনা ছাড়া যায়।',
            'disease_management' => 'পাঙ্গাসের গায়ে লাল দাগ (Red Spot) বা পচন রোগ দেখা দিতে পারে। এটি মূলত পানির অতিরিক্ত অ্যামোনিয়ার কারণে হয়। টিডিএস (TDS) ঠিক রাখা খুব জরুরি।',
            'harvesting' => '৮-১০ মাসে ১ কেজি থেকে ১.৫ কেজি ওজন হয়। সম্পূর্ণ আহরণ (Total Harvesting) করা হয়।',
            'marketing' => 'প্রাতিষ্ঠানিক ক্রেতা (যেমন- হোটেল, রেস্তোরাঁ, হাসপাতাল, ছাত্রাবাস) এই মাছের প্রধান ক্রেতা। ফিশ ফিলেট তৈরির জন্যও পাঙ্গাস ব্যবহৃত হয়।',
            'care_suggestions' => 'উচ্চ প্রোটিন সমৃদ্ধ (২৮-৩২%) বাণিজ্যিক ফিড অপরিহার্য। পানির গুণমান ঠিক রাখতে নিয়মিত জিওলাইট বা ভালো প্রোবায়োটিক ব্যবহার করতে হবে।'
        ]
    ],
    'shing' => [
        'name' => 'শিং (Shing)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Shing+Fish',
        'scientific_name' => 'Heteropneustes fossilis',
        'farming_guide' => [
            'farming_method' => 'দেশি শিং মাছের বাজারমূল্য অনেক। এটিও অধিক ঘনত্বে চাষ করা যায়। প্রতি শতাংশে ৩০০-৫০০ টি পোনা ছাড়া যায়। পুকুরের পাড়ে নেট দিয়ে ঘেরা দিতে হবে যেন মাছ বাইরে যেতে না পারে।',
            'disease_management' => 'শিং মাছের লেজ ও পাখনা পচা রোগ দেখা দেয়। পানি পরিষ্কার রাখা এবং নিয়মিত চুন প্রয়োগ করা জরুরি।',
            'harvesting' => '৬-৮ মাসে ৫০-৮০ গ্রাম (বাজারজাতযোগ্য) হয়। শিং মাছ ধরার জন্য বিশেষ সর্তকতা দরকার, কারণ এর কাঁটা বিষাক্ত।',
            'marketing' => 'হাসপাতালের রোগী এবং সাধারণ ক্রেতাদের কাছে এর ব্যাপক চাহিদা। জীবিত মাছ বিক্রি করতে পারলে মূল্য অনেক বেশি পাওয়া যায়।',
            'care_suggestions' => 'শিং মাছ নিশাচর, তাই সন্ধ্যার পর বা রাতে খাবার দিলে ভালো খায়। উচ্চ প্রোটিন (৩০-৩৫%) সমৃদ্ধ পাউডার বা দানাদার ফিড প্রয়োজন।'
        ]
    ],
    'magur' => [
        'name' => 'মাগুর (Magur)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Magur+Fish',
        'scientific_name' => 'Clarias batrachus',
        'farming_guide' => [
            'farming_method' => 'শিং মাছের মতোই চাষ পদ্ধতি। তবে এর বৃদ্ধির হার শিংয়ের চেয়ে কিছুটা বেশি।',
            'disease_management' => 'অন্যান্য ক্যাটফিশের মতোই এদের ক্ষত রোগ বা পরজীবী বাহিত রোগ হতে পারে।',
            'harvesting' => '৬-৮ মাসে ১০০-১৫০ গ্রাম হয়।',
            'marketing' => 'শিং মাছের মতোই এর বাজার চাহিদা।',
            'care_suggestions' => 'পুকুরের পাড় শক্ত ও উঁচু হতে হবে, কারণ মাগুর মাছ বৃষ্টির সময় বা পানি পেলে ডাঙায় উঠে আসে।'
        ]
    ],
    'koi' => [
        'name' => 'কৈ (Koi/Anabas)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Koi+Fish',
        'scientific_name' => 'Anabas testudineus',
        'farming_guide' => [
            'farming_method' => 'থাই কৈ মাছের বাণিজ্যিক চাষ খুবই লাভজনক। এটিও বাতাস থেকে শ্বাস নেয় এবং অধিক ঘনত্বে (শতাংশে ৩০০-৬০০টি) চাষ করা যায়।',
            'disease_management' => 'কৈ মাছের ক্ষত রোগ হতে পারে। অন্যান্য ক্যাটফিশের মতোই ব্যবস্থাপনা নিতে হয়।',
            'harvesting' => 'থাই কৈ ৪-৫ মাসে ১০০-১২৫ গ্রাম হয়।',
            'marketing' => 'জীবিত কৈ মাছের চাহিদা ও মূল্য অনেক বেশি।',
            'care_suggestions' => 'পুকুরের পাড়ে অবশ্যই নেট বা বেড়া দিতে হবে, কারণ এই মাছ লাফিয়ে বাইরে চলে যেতে পারে।'
        ]
    ],
    'pabda' => [
        'name' => 'পাবদা (Pabda)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Pabda+Fish',
        'scientific_name' => 'Ompok pabda',
        'farming_guide' => [
            'farming_method' => 'পাবদা মাছের বাণিজ্যিক চাষ দ্রুত জনপ্রিয় হচ্ছে। একক বা শিং-মাগুরের সাথে মিশ্র চাষ করা যায়।',
            'disease_management' => 'পানির গুণমান খারাপ হলে বা আঘাত পেলে এদের গায়ে ইনফেকশন দেখা দেয়।',
            'harvesting' => '৮-১০ মাসে ৫০-৬০ গ্রাম হয়।',
            'marketing' => 'অত্যন্ত উচ্চ বাজারমূল্যের একটি মাছ।',
            'care_suggestions' => 'পানির গুণমান খুব ভালো রাখতে হয় এবং উচ্চ প্রোটিন সমৃদ্ধ ফিড প্রয়োজন।'
        ]
    ],
    'boal' => [ 
        'name' => 'বোয়াল (Boal)', 
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Boal+Fish', 
        'scientific_name' => 'Wallago attu', 
        'farming_guide' => [
            'farming_method' => 'বোয়াল একটি রাক্ষুসে (Carnivorous) মাছ এবং এটি মিশ্র চাষের জন্য মোটেও উপযুক্ত নয়। এটি অন্য মাছ খেয়ে ফেলে। তবে, একক চাষ (Monoculture) সম্ভব, যদিও এটি খুব প্রচলিত নয়। এদেরকে ছোট মাছ বা উচ্চ প্রোটিনযুক্ত ফিড দিয়ে লালন করা হয়।',
            'disease_management' => 'অন্যান্য ক্যাটফিশের মতো এদেরও ক্ষত রোগ বা পরজীবী বাহিত রোগ হতে পারে।',
            'harvesting' => 'নদী বা বড় জলাশয় থেকে বড়শি বা জাল দিয়ে ধরা হয়। চাষের ক্ষেত্রে পুকুর শুকিয়ে ধরতে হয়।',
            'marketing' => 'এর মাংসের জন্য বাজারে উচ্চ চাহিদা রয়েছে। বড় মাছগুলো আস্ত বা পিস হিসেবে বিক্রি হয়।',
            'care_suggestions' => '**সতর্কতা:** কার্প বা অন্য লাভজনক মাছের সাথে বোয়াল মাছের পোনা ছাড়বেন না।'
        ] 
    ],
    'shoal' => [ 
        'name' => 'শোল (Shoal)', 
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Shoal+Fish', 
        'scientific_name' => 'Channa striata', 
        'farming_guide' => [
            'farming_method' => 'শোল একটি উচ্চমূল্যের, বাতাস থেকে শ্বাস নেওয়া (Air-breathing) শিকারী মাছ। এটি একক চাষের জন্য উপযুক্ত। শতাংশ প্রতি ৮০-১০০ টি পোনা ছাড়া যায়। এদেরকে ছোট মাছ, ব্যাঙ বা উচ্চ প্রোটিন (৩৫-৪০%) সমৃদ্ধ পেললেট ফিড দিয়ে চাষ করা হয়।',
            'disease_management' => 'এরা বেশ শক্ত প্রকৃতির, তবে পানি খুব দূষিত হলে ক্ষত রোগ (EUS) হতে পারে।',
            'harvesting' => '৮-১০ মাসে ৫০০-৮০০ গ্রাম ওজন হলে বাজারজাত করা যায়। পুকুর শুকিয়ে বা জাল টেনে ধরা হয়।',
            'marketing' => 'জীবিত শোল মাছের বাজারমূল্য সবচেয়ে বেশি। স্থানীয় বাজারে এর ব্যাপক চাহিদা।',
            'care_suggestions' => 'পুকুরের পাড়ে অবশ্যই ১-২ ফুট উঁচু নেট বা বেড়া দিতে হবে, কারণ এরা লাফিয়ে বা হেঁটে ডাঙায় উঠে যেতে পারে।'
        ] 
    ],
    'taki' => [ 
        'name' => 'টাকি (Taki)', 
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Taki+Fish', 
        'scientific_name' => 'Channa punctata', 
        'farming_guide' => [
            'farming_method' => 'টাকি মাছ সাধারণত বাণিজ্যিকভাবে চাষ করা হয় না, কারণ এদের বৃদ্ধির হার শোল বা কৈ মাছের চেয়ে কম। তবে এরা খুব সহনশীল এবং যেকোনো ছোট ডোবা বা অগভীর পুকুরেও টিকে থাকতে পারে।',
            'disease_management' => 'এরা অত্যন্ত সহনশীল (Hardy) মাছ, রোগবালাই প্রায় হয় না বললেই চলে।',
            'harvesting' => 'বড়শি, হাত জাল বা সেচ দিয়ে ধরা হয়।',
            'marketing' => 'প্রধানত "ভর্তা" হিসেবে খাওয়ার জন্য স্থানীয় বাজারে এর ব্যাপক চাহিদা।',
            'care_suggestions' => 'এটি অগভীর, অক্সিজেন-স্বল্প পানিতেও চাষ করা যায় যেখানে অন্য মাছ বাঁচে না।'
        ] 
    ],
        
    // --- সামুদ্রিক ও চিংড়ি ---
    'golda' => [
        'name' => 'গলদা চিংড়ি (Golda Chingri)',
        'image' => 'https://placehold.co/600x400/f0ad4e/black?text=Golda+Chingri',
        'scientific_name' => 'Macrobrachium rosenbergii',
        'farming_guide' => [
            'farming_method' => 'মিঠা পানিতে গলদা চিংড়ি চাষ একটি অত্যন্ত লাভজনক পদ্ধতি। এটি এককভাবে বা কার্প মাছের সাথে মিশ্রভাবে চাষ করা যায়। শতাংশ প্রতি ৪০-৬০টি পোনা ছাড়া যায়।',
            'disease_management' => 'গলদা চিংড়ির "মস্তক হলুদ" বা "Yellow Head" রোগ এবং "White Spot Syndrome Virus (WSSV)" খুব মারাত্মক। খামারে জৈব নিরাপত্তা (Bio-security) নিশ্চিত করা সবচেয়ে জরুরি।',
            'harvesting' => '৬-৮ মাসে ৫০-৮০ গ্রাম (রপ্তানিযোগ্য গ্রেড) হয়। আহরণের পর দ্রুত বরফজাত করতে হবে।',
            'marketing' => 'গলদা চিংড়ির প্রায় পুরোটাই বিদেশে রপ্তানি হয়। স্থানীয় বাজারেও উচ্চমূল্যে বিক্রি হয়। গ্রেডিং (সাইজ অনুযায়ী বাছাই) করা খুবই গুরুত্বপূর্ণ।',
            'care_suggestions' => 'চিংড়ি খোলস পাল্টায়। এই সময় এরা খুব দুর্বল থাকে। পুকুরে আশ্রয়স্থল (Shelter) হিসেবে গাছের ডাল বা প্লাস্টিক পাইপ দিতে হবে।'
        ]
    ],
    'bagda' => [
        'name' => 'বাগদা চিংড়ি (Bagda Chingri)',
        'image' => 'https://placehold.co/600x400/f0ad4e/black?text=Bagda+Chingri',
        'scientific_name' => 'Penaeus monodon',
        'farming_guide' => [
            'farming_method' => 'এটি লোনা পানিতে (ঘের) চাষযোগ্য প্রধান চিংড়ি প্রজাতি। "টাইগার শ্রিম্প" নামে পরিচিত। ঐতিহ্যবাহী ঘেরে প্রতি শতাংশে ২০-৩০টি বা আধা-নিবিড় পদ্ধতিতে আরও বেশি চাষ করা যায়।',
            'disease_management' => 'WSSV (White Spot) বাগদা চাষের প্রধান অন্তরায়। ভাইরাস মুক্ত পোনা (SPF) নিশ্চিত করা এবং পানির লবণাক্ততা (Salinity) ও ক্ষারত্ব (Alkalinity) ঠিক রাখা জরুরি।',
            'harvesting' => '৪-৫ মাসে ২৫-৩০ গ্রাম হয়।',
            'marketing' => 'গলদা চিংড়ির মতোই এটি প্রধানত রপ্তানিযোগ্য পণ্য।',
            'care_suggestions' => 'পানির লবণাক্ততা (১০ - ২৫ ppt) এবং তাপমাত্রা (২৮° - ৩২°C) ঠিক রাখা খুবই গুরুত্বপূর্ণ।'
        ]
    ],
    'ilish' => [
        'name' => 'ইলিশ (Ilish)',
        'image' => 'https://placehold.co/600x400/31708f/white?text=Ilish+Fish',
        'scientific_name' => 'Tenualosa ilisha',
        'farming_guide' => [
            'farming_method' => 'ইলিশ মাছ বাণিজ্যিকভাবে চাষ করা যায় না। এটি একটি সামুদ্রিক মাছ যা ডিম পাড়ার জন্য নদীতে আসে (Anadromous)।',
            'disease_management' => 'প্রযোজ্য নয়।',
            'harvesting' => 'নদী বা সাগর থেকে জেলেরা আহরণ করেন। জাটকা (ছোট ইলিশ) ধরা আইনত দণ্ডনীয়।',
            'marketing' => 'বাংলাদেশের জাতীয় মাছ হিসেবে এর চাহিদা ও মূল্য সর্বোচ্চ।',
            'care_suggestions' => 'প্রজনন মৌসুমে মা ইলিশ ধরা থেকে বিরত থাকা এবং জাটকা সংরক্ষণ করা আমাদের জাতীয় দায়িত্ব।'
        ]
    ],
    'rupchanda' => [ 
        'name' => 'রূপচাঁদা (Rupchanda)', 
        'image' => 'https://placehold.co/600x400/31708f/white?text=Rupchanda', 
        'scientific_name' => 'Pampus chinensis', 
        'farming_guide' => [
            'farming_method' => 'এটি একটি সামুদ্রিক মাছ (Marine Fish)। এটি স্বাদু পানিতে বা পুকুরে চাষ করা হয় না।',
            'disease_management' => 'প্রযোজ্য নয়।',
            'harvesting' => 'বঙ্গোপসাগর থেকে ট্রলার ও জালের মাধ্যমে জেলেরা এই মাছ আহরণ করেন।',
            'marketing' => 'অত্যন্ত উচ্চ মূল্যমানের একটি মাছ। রেস্তোরাঁ ও অভিজাত বাজারে এর ব্যাপক চাহিদা।',
            'care_suggestions' => 'এটি স্বাদু পানিতে চাষযোগ্য নয়।'
        ] 
    ],
    'loitta' => [ 
        'name' => 'লইট্টা (Loitta)', 
        'image' => 'https://placehold.co/600x400/31708f/white?text=Loitta+Fish', 
        'scientific_name' => 'Harpadon nehereus', 
        'farming_guide' => [
            'farming_method' => 'লইট্টা একটি সামুদ্রিক মাছ এবং এটি পুকুরে চাষ করা হয় না।',
            'disease_management' => 'প্রযোজ্য নয়।',
            'harvesting' => 'সাগর থেকে জালের মাধ্যমে আহরণ করা হয়।',
            'marketing' => 'তাজা মাছের পাশাপাশি শুঁটকি (Dried Fish) হিসেবে এর দেশব্যাপী ব্যাপক চাহিদা রয়েছে।',
            'care_suggestions' => 'এটি স্বাদু পানিতে চাষযোগ্য নয়।'
        ] 
    ],
];

?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মাছ চাষের বিস্তারিত পরামর্শ - Fish Care</title>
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
        
        /* সাইডবার নেভিগেশন */
        .sticky-sidebar {
            position: -webkit-sticky;
            position: sticky;
            top: 80px; /* হেডার বা ন্যাভবারের উচ্চতা অনুযায়ী অ্যাডজাস্ট করুন */
            max-height: 80vh;
            overflow-y: auto;
        }
        .nav-link.active {
            background-color: #0d6efd;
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
            background-color: #e7f1ff;
            color: #004a99;
        }
        
        /* অ্যাকর্ডিয়নের ভিতরের কন্টেন্ট */
        .accordion-body h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #004a99;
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
                        <a class="nav-link active" aria-current="page" href="<?php echo BASE_URL; ?>advice.php">পরামর্শ</a>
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
            <h1 class="page-header"><i class="fas fa-book-open"></i> মাছ চাষের বিস্তারিত পরামর্শ</h1>
            <p class="lead text-muted">প্রতিটি মাছের চাষ পদ্ধতি, রোগ ব্যবস্থাপনা, আহরণ ও বাজারজাতকরণ সম্পর্কে জানুন।</p>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-4">
                <div class="card sticky-sidebar shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list-ul"></i> দ্রুত নেভিগেশন</h5>
                    </div>
                    <div class="list-group list-group-flush" id="quickNav">
                        <?php foreach ($species_data as $key => $fish): ?>
                            <a class="list-group-item list-group-item-action" href="#nav-<?php echo $key; ?>">
                                <?php echo htmlspecialchars($fish['name']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                
                <div class="accordion" id="adviceAccordion">
                    
                    <?php 
                    $first_item = true; // প্রথম আইটেমটি ডিফল্টভাবে খোলা রাখার জন্য
                    foreach ($species_data as $key => $fish): 
                        $guide = $fish['farming_guide'];
                    ?>
                    
                    <div class="accordion-item shadow-sm mb-2" id="nav-<?php echo $key; ?>">
                        <h2 class="accordion-header" id="heading-<?php echo $key; ?>">
                            <button class="accordion-button <?php echo $first_item ? '' : 'collapsed'; ?>" 
                                    type="button" data-bs-toggle="collapse" 
                                    data-bs-target="#collapse-<?php echo $key; ?>" 
                                    aria-expanded="<?php echo $first_item ? 'true' : 'false'; ?>" 
                                    aria-controls="collapse-<?php echo $key; ?>">
                                
                                <img src="<?php echo htmlspecialchars($fish['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($fish['name']); ?>" 
                                     class="advice-img-icon">
                                     
                                <?php echo htmlspecialchars($fish['name']); ?> - বিস্তারিত পরামর্শ
                            </button>
                        </h2>
                        <div id="collapse-<?php echo $key; ?>" 
                             class="accordion-collapse collapse <?php echo $first_item ? 'show' : ''; ?>" 
                             aria-labelledby="heading-<?php echo $key; ?>" 
                             data-bs-parent="#adviceAccordion">
                            
                            <div class="accordion-body">
                                
                                <h3><i class="fas fa-seedling text-success"></i> চাষ পদ্ধতি (Farming Method)</h3>
                                <p><?php echo nl2br(htmlspecialchars($guide['farming_method'])); ?></p>
                                
                                <h3><i class="fas fa-first-aid text-danger"></i> রোগ ও ব্যবস্থাপনা (Disease Management)</h3>
                                <p><?php echo nl2br(htmlspecialchars($guide['disease_management'])); ?></p>
                                
                                <h3><i class="fas fa-fish text-info"></i> আহরণ (Harvesting)</h3>
                                <p><?php echo nl2br(htmlspecialchars($guide['harvesting'])); ?></p>
                                
                                <h3><i class="fas fa-chart-line text-primary"></i> বাজারজাতকরণ (Marketing)</h3>
                                <p><?php echo nl2br(htmlspecialchars($guide['marketing'])); ?></p>
                                
                                <h3><i class="fas fa-plus-circle text-warning"></i> বিশেষ পরামর্শ (Care Suggestions)</h3>
                                <p><?php echo nl2br(htmlspecialchars($guide['care_suggestions'])); ?></p>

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