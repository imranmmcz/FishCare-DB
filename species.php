<?php
// config.php ফাইলটি ইনক্লুড করুন। এটি BASE_URL ভ্যারিয়েবল ও সেশন নিয়ে আসবে।
include_once 'config.php';

// --- মাছের প্রজাতির ডেটা বাজার দর সহ) ---
$species_data = [
    
    // --- স্বাদু পানির মাছ (Freshwater Fish) ---
    'rui' => [
        'name' => 'রুই (Rui)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Rui+Fish',
        'market-prices' => '৩৫০ - ৪৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Labeo rohita',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Cypriniformes','family' => 'Cyprinidae','genus' => 'Labeo','species' => 'L. rohita'],
        'overview' => 'বাংলাদেশের অন্যতম জনপ্রিয় ও বহুল চাষকৃত কার্প জাতীয় মাছ।',
        'growth_rate' => 'সঠিক ব্যবস্থাপনায় এক বছরে ১ কেজি থেকে ১.৫ কেজি পর্যন্ত হতে পারে।',
        'market_demand' => 'খুবই উচ্চ। সারা বছর চাহিদা থাকে।',
        'water_parameters' => [ 'pH (পিএইচ)' => '৭.০ - ৮.৫', 'Oxygen (অক্সিজেন)' => '> ৫ মি.গ্রা./লিটার', 'Temperature (তাপমাত্রা)' => '২৫° - ৩২° সেলসিয়াস'],
        'stocking_density' => 'কার্প মিশ্র চাষে প্রতি শতাংশে ২৫-৩০টি (অন্যান্য মাছের সাথে)।',
        'feeding_habits' => 'প্রাকৃতিকভাবে প্লাঙ্কটন খায়। সম্পূরক খাদ্য হিসেবে খৈল, কুঁড়া, ভুসি (৩০% প্রোটিন) প্রয়োজন।'
    ],
    'katla' => [
        'name' => 'কাতলা (Katla)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Katla+Fish',
        'market-prices' => '৪০০ - ৫০০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Catla catla',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Cypriniformes','family' => 'Cyprinidae','genus' => 'Catla','species' => 'C. catla'],
        'overview' => 'কার্প মিশ্র চাষের অন্যতম প্রধান মাছ। এটি পানির উপরিভাগের খাবার খায়।',
        'growth_rate' => 'দ্রুত বর্ধনশীল, এক বছরে ১.৫ - ২ কেজি হতে পারে।',
        'market_demand' => 'খুবই উচ্চ।',
        'water_parameters' => ['-' => 'রুই মাছের অনুরূপ।'],
        'stocking_density' => 'মিশ্র চাষে প্রতি শতাংশে ১০-১৫টি (পানির উপরিভাগের জন্য)।',
        'feeding_habits' => 'প্রধানত জুপ্লাঙ্কটন (প্রাণীকণা) ভোজী।'
    ],
    'mrigel' => [
        'name' => 'মৃগেল (Mrigel)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Mrigel+Fish',
        'market-prices' => '৩০০ - ৩৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Cirrhinus cirrhosus',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Cypriniformes','family' => 'Cyprinidae','genus' => 'Cirrhinus','species' => 'C. cirrhosus'],
        'overview' => 'কার্প মিশ্র চাষের জন্য গুরুত্বপূর্ণ। এটি পানির নিম্ন স্তরের (তলদেশের) খাবার খায়।',
        'growth_rate' => 'এক বছরে ৭০০ - ৯০০ গ্রাম হতে পারে।',
        'market_demand' => 'উচ্চ।',
        'water_parameters' => ['-' => 'রুই মাছের অনুরূপ।'],
        'stocking_density' => 'মিশ্র চাষে প্রতি শতাংশে ১০-১৫টি (পানির তলদেশের জন্য)।',
        'feeding_habits' => 'তলদেশের পচা জৈব পদার্থ, শৈবাল ও ক্ষুদ্র প্রাণী খায়।'
    ],
    'silver_carp' => [
        'name' => 'সিলভার কার্প (Silver Carp)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Silver+Carp',
        'market-prices' => '২০০ - ২৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Hypophthalmichthys molitrix',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Cypriniformes','family' => 'Cyprinidae','genus' => 'Hypophthalmichthys','species' => 'H. molitrix'],
        'overview' => 'একটি দ্রুত বর্ধনশীল বিদেশী কার্প। এটি ফাইটোপ্লাঙ্কটন (উদ্ভিদকণা) খায়।',
        'growth_rate' => 'খুব দ্রুত বাড়ে, এক বছরে ১.৫ - ২.৫ কেজি হতে পারে।',
        'market_demand' => 'মধ্যম (দেশি কার্পের চেয়ে কম)।',
        'water_parameters' => ['-' => 'রুই মাছের অনুরূপ।'],
        'stocking_density' => 'মিশ্র চাষে প্রতি শতাংশে ১০-১৫টি।',
        'feeding_habits' => 'প্রধানত ফাইটোপ্লাঙ্কটন (উদ্ভিদকণা) ভোজী।'
    ],
    'tilapia' => [
        'name' => 'মনোসেক্স তেলাপিয়া (Monosex Tilapia)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Tilapia+Fish',
        'market-prices' => '২২০ - ২৬০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Oreochromis niloticus',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Perciformes','family' => 'Cichlidae','genus' => 'Oreochromis','species' => 'O. niloticus'],
        'overview' => 'দ্রুত বর্ধনশীল, উচ্চ রোগ প্রতিরোধ ক্ষমতা সম্পন্ন এবং যেকোনো পরিবেশে খাপ খাওয়াতে পারে।',
        'growth_rate' => 'ভালো ব্যবস্থাপনায় ৪-৬ মাসে ২৫০ - ৪০০ গ্রাম পর্যন্ত হয়।',
        'market_demand' => 'খুবই উচ্চ, বিশেষ করে স্থানীয় বাজারে এর চাহিদা ব্যাপক।',
        'water_parameters' => [ 'pH (পিএইচ)' => '৬.৫ - ৯.০ (খুবই সহনশীল)', 'Oxygen (অক্সিজেন)' => '> ৩ মি.গ্রা./লিটার', 'Temperature (তাপমাত্রা)' => '২২° - ৩৫° সেলসিয়াস'],
        'stocking_density' => 'একক চাষে প্রতি শতাংশে ১৫০ - ২০০টি পোনা ছাড়া যায়।',
        'feeding_habits' => 'সর্বভুক। বাজারের ভাসমান ফিড (২৫-৩০% প্রোটিন) খুব ভালোভাবে খায়।'
    ],
    'pangas' => [
        'name' => 'পাঙ্গাস (Pangas)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Pangas+Fish',
        'market-prices' => '১৮০ - ২২০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Pangasianodon hypophthalmus',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Siluriformes','family' => 'Pangasiidae','genus' => 'Pangasianodon','species' => 'P. hypophthalmus'],
        'overview' => 'অত্যন্ত ঘনত্বে চাষ করা যায় এবং কম অক্সিজেনযুক্ত পানিতেও বাঁচতে পারে।',
        'growth_rate' => '৮-১০ মাসে ১ কেজি থেকে ১.৫ কেজি পর্যন্ত ওজন হয়।',
        'market_demand' => 'উচ্চ (বিশেষত রেস্তোরাঁ এবং প্রাতিষ্ঠানিক ক্রেতাদের কাছে)।',
        'water_parameters' => [ 'pH (পিএইচ)' => '৬.৫ - ৮.০', 'Oxygen (অক্সিজেন)' => 'কম অক্সিজেনেও বাঁচতে পারে', 'Temperature (তাপমাত্রা)' => '২৬° - ৩২° সেলসিয়াস'],
        'stocking_density' => 'অত্যধিক ঘনত্বে (High density) প্রতি শতাংশে ২৫০-৩০০টি পর্যন্ত চাষ করা যায়।',
        'feeding_habits' => 'উচ্চ প্রোটিন সমৃদ্ধ (২৮-৩২%) বাণিজ্যিক ফিডের প্রয়োজন হয়।'
    ],
    'shing' => [
        'name' => 'শিং (Shing)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Shing+Fish',
        'market-prices' => '৫৫০ - ৭০০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Heteropneustes fossilis',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Siluriformes','family' => 'Heteropneustidae','genus' => 'Heteropneustes','species' => 'H. fossilis'],
        'overview' => 'দেশি প্রজাতির এই মাছটির বাজারমূল্য অনেক বেশি। অধিক ঘনত্বে চাষ সম্ভব।',
        'growth_rate' => '৬-৮ মাসে ৫০-৮০ গ্রাম (বাজারজাতযোগ্য) হয়।',
        'market_demand' => 'অত্যন্ত উচ্চ।',
        'water_parameters' => [ 'pH (পিএইচ)' => '৬.৫ - ৮.০', 'Oxygen (অক্সিজেন)' => 'কম অক্সিজেনেও সহনশীল', 'Temperature (তাপমাত্রা)' => '২৫° - ৩৩° সেলসিয়াস'],
        'stocking_density' => 'একক চাষে প্রতি শতাংশে ৩০০ - ৫০০টি পোনা ছাড়া যায়।',
        'feeding_habits' => 'উচ্চ প্রোটিন (৩০-৩৫%) সমৃদ্ধ পাউডার বা দানাদার ফিড প্রয়োজন। এরা নিশাচর।'
    ],
    'magur' => [
        'name' => 'মাগুর (Magur)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Magur+Fish',
        'market-prices' => '৬০০ - ৭৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Clarias batrachus',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Siluriformes','family' => 'Clariidae','genus' => 'Clarias','species' => 'C. batrachus'],
        'overview' => 'শিং মাছের মতোই একটি জনপ্রিয় দেশি মাছ। বাতাস থেকে শ্বাস নিতে পারে।',
        'growth_rate' => '৬-৮ মাসে ১০০-১৫০ গ্রাম হয়।',
        'market_demand' => 'অত্যন্ত উচ্চ।',
        'water_parameters' => ['-' => 'শিং মাছের অনুরূপ।'],
        'stocking_density' => 'প্রতি শতাংশে ৩০০ - ৫০০টি পোনা ছাড়া যায়।',
        'feeding_habits' => 'উচ্চ প্রোটিন (৩০-৩৫%) সমৃদ্ধ ফিড প্রয়োজন।'
    ],
    'pabda' => [
        'name' => 'পাবদা (Pabda)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Pabda+Fish',
        'market-prices' => '৫০০ - ৬৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Ompok pabda',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Siluriformes','family' => 'Siluridae','genus' => 'Ompok','species' => 'O. pabda'],
        'overview' => 'অত্যন্ত সুস্বাদু এবং উচ্চ বাজারমূল্যের একটি মাছ। বর্তমানে এটিও বাণিজ্যিকভাবে চাষ হচ্ছে।',
        'growth_rate' => '৮-১০ মাসে ৫০-৬০ গ্রাম হয়।',
        'market_demand' => 'অত্যন্ত উচ্চ।',
        'water_parameters' => [ 'pH (পিএইচ)' => '৬.৫ - ৭.৫', 'Oxygen (অক্সিজেন)' => '> ৪ মি.গ্রা./লিটার', 'Temperature (তাপমাত্রা)' => '২৫° - ৩২° সেলসিয়াস'],
        'stocking_density' => 'প্রতি শতাংশে ১৫০ - ২০০টি।',
        'feeding_habits' => 'দানাদার ভাসমান ফিড (৩০-৩৫% প্রোটিন) খায়।'
    ],
    'koi' => [
        'name' => 'কৈ (Koi/Anabas)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Koi+Fish',
        'market-prices' => '৩৫০ - ৫০০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Anabas testudineus',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Anabantiformes','family' => 'Anabantidae','genus' => 'Anabas','species' => 'A. testudineus'],
        'overview' => 'দেশি কৈ অত্যন্ত সুস্বাদু। বর্তমানে থাই কৈ-এর বাণিজ্যিক চাষ বেশি লাভজনক।',
        'growth_rate' => 'থাই কৈ ৪-৫ মাসে ১০০-১২৫ গ্রাম হয়।',
        'market_demand' => 'খুবই উচ্চ।',
        'water_parameters' => ['-' => 'শিং/মাগুর মাছের অনুরূপ।'],
        'stocking_density' => 'অধিক ঘনত্বে প্রতি শতাংশে ৩০০ - ৬০০টি চাষ করা যায়।',
        'feeding_habits' => 'উচ্চ প্রোটিন (২৮-৩২%) সমৃদ্ধ ফিড প্রয়োজন।'
    ],
    'boal' => [
        'name' => 'বোয়াল (Boal)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Boal+Fish',
        'market-prices' => '৫৫০ - ৭০০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Wallago attu',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Siluriformes','family' => 'Siluridae','genus' => 'Wallago','species' => 'W. attu'],
        'overview' => 'একটি বৃহৎ, শিকারী স্বাদু পানির মাছ। এর মাংস বেশ জনপ্রিয়।',
        'growth_rate' => 'শীঘ্রই আসছে...',
        'market_demand' => 'উচ্চ।',
        'water_parameters' => ['-' => 'শীঘ্রই আসছে...'],
        'stocking_density' => 'শীঘ্রই আসছে...',
        'feeding_habits' => 'শিকারী, মাছ ও অন্যান্য জলজ প্রাণী খায়।'
    ],
    'shoal' => [
        'name' => 'শোল (Shoal)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Shoal+Fish',
        'market-prices' => '৫০০ - ৬৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Channa striata',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Anabantiformes','family' => 'Channidae','genus' => 'Channa','species' => 'C. striata'],
        'overview' => 'জনপ্রিয় দেশি শিকারী মাছ। বাতাস থেকে শ্বাস নিতে পারে।',
        'growth_rate' => 'শীঘ্রই আসছে...',
        'market_demand' => 'উচ্চ।',
        'water_parameters' => ['-' => 'শীঘ্রই আসছে...'],
        'stocking_density' => 'শীঘ্রই আসছে...',
        'feeding_habits' => 'শিকারী মাছ।'
    ],
    'taki' => [
        'name' => 'টাকি (Taki)',
        'image' => 'https://placehold.co/600x400/0d6efd/white?text=Taki+Fish',
        'market-prices' => '৩৫০ - ৪৫০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Channa punctata',
        'type' => 'freshwater',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Anabantiformes','family' => 'Channidae','genus' => 'Channa','species' => 'C. punctata'],
        'overview' => 'বহুল প্রাপ্ত একটি দেশি মাছ। ভর্তা হিসেবে খুব জনপ্রিয়।',
        'growth_rate' => 'শীঘ্রই আসছে...',
        'market_demand' => 'মধ্যম থেকে উচ্চ।',
        'water_parameters' => ['-' => 'শীঘ্রই আসছে...'],
        'stocking_density' => 'শীঘ্রই আসছে...',
        'feeding_habits' => 'ক্ষুদ্র মাছ, পোকা-মাকড় খায়।'
    ],

    // --- সামুদ্রিক ও লোনা পানির মাছ (Marine/Brackish) ---
    'ilish' => [
        'name' => 'ইলিশ (Ilish)',
        'image' => 'https://placehold.co/600x400/31708f/white?text=Ilish+Fish',
        'market-prices' => '১২০০ - ১৮০০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Tenualosa ilisha',
        'type' => 'marine',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Clupeiformes','family' => 'Clupeidae','genus' => 'Tenualosa','species' => 'T. ilisha'],
        'overview' => 'বাংলাদেশের জাতীয় মাছ। এটি একটি অ্যানাড্রোমাস মাছ, যা ডিম পাড়ার জন্য সাগর থেকে নদীতে আসে।',
        'growth_rate' => 'প্রাকৃতিকভাবে বৃদ্ধি পায়, বাণিজ্যিকভাবে চাষ করা হয় না।',
        'market_demand' => 'অত্যন্ত উচ্চ।',
        'water_parameters' => ['-' => 'N/A (চাষ হয় না)'],
        'stocking_density' => 'N/A (চাষ হয় না)',
        'feeding_habits' => 'মূলত প্লাঙ্কটনভোজী।'
    ],
    'rupchanda' => [
        'name' => 'রূপচাঁদা (Rupchanda / Pomfret)',
        'image' => 'https://placehold.co/600x400/31708f/white?text=Rupchanda',
        'market-prices' => '৮০০ - ১২০০ টাকা/কেজি', // <--দর
        'scientific_name' => 'Pampus chinensis / Pampus argenteus',
        'type' => 'marine',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Perciformes','family' => 'Stromateidae','genus' => 'Pampus','species' => 'P. chinensis / P. argenteus'],
        'overview' => 'জনপ্রিয় সামুদ্রিক মাছ। ফ্রাই হিসেবে এর কদর খুব বেশি।',
        'growth_rate' => 'N/A (সামুদ্রিক, চাষ হয় না)',
        'market_demand' => 'খুবই উচ্চ।',
        'water_parameters' => ['-' => 'N/A (চাষ হয় না)'],
        'stocking_density' => 'N/A (চাষ হয় না)',
        'feeding_habits' => 'শীঘ্রই আসছে...'
    ],
    'loitta' => [
        'name' => 'লইট্টা (Loitta / Bombay Duck)',
        'image' => 'https://placehold.co/600x400/31708f/white?text=Loitta+Fish',
        'market-prices' => '১৫০ - ২৫০ টাকা/কেজি (তাজা)', // <--দর
        'scientific_name' => 'Harpadon nehereus',
        'type' => 'marine',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Chordata','class' => 'Actinopterygii','order' => 'Aulopiformes','family' => 'Synodontidae','genus' => 'Harpadon','species' => 'H. nehereus'],
        'overview' => 'নরম কাঁটাযুক্ত এই মাছটি শুঁটকি হিসেবে বেশি জনপ্রিয়, তবে তাজা মাছও খাওয়া হয়।',
        'growth_rate' => 'N/A (সামুদ্রিক)',
        'market_demand' => 'উচ্চ (বিশেষত শুঁটকি)।',
        'water_parameters' => ['-' => 'N/A (চাষ হয় না)'],
        'stocking_density' => 'N/A (চাষ হয় না)',
        'feeding_habits' => 'শীঘ্রই আসছে...'
    ],

    // --- চিংড়ি (Shrimp & Prawn) ---
    'golda' => [
        'name' => 'গলদা চিংড়ি (Golda Chingri)',
        'image' => 'https://placehold.co/600x400/f0ad4e/black?text=Golda+Chingri',
        'market-prices' => '৭০০ - ১২০০ টাকা/কেজি (গ্রেড অনুযায়ী)', // <--দর
        'scientific_name' => 'Macrobrachium rosenbergii',
        'type' => 'crustacean',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Arthropoda','class' => 'Malacostraca','order' => 'Decapoda','family' => 'Palaemonidae','genus' => 'Macrobrachium','species' => 'M. rosenbergii'],
        'overview' => 'মিঠা পানিতে চাষযোগ্য একটি অত্যন্ত লাভজনক চিংড়ি প্রজাতি।',
        'growth_rate' => '৬-৮ মাসে ৫০-৮০ গ্রাম (রপ্তানিযোগ্য) হয়।',
        'market_demand' => 'অত্যন্ত উচ্চ (প্রধানত রপ্তানি হয়)।',
        'water_parameters' => [ 'pH (পিএইচ)' => '৭.০ - ৮.৫', 'Temperature (তাপমাত্রা)' => '২৮° - ৩২° সেলসিয়াস'],
        'stocking_density' => 'প্রতি শতাংশে ৪০ - ৬০টি পোনা।',
        'feeding_habits' => 'তলদেশের খাবার ও সম্পূরক ফিড খায়।'
    ],
    'bagda' => [
        'name' => 'বাগদা চিংড়ি (Bagda Chingri)',
        'image' => 'https://placehold.co/600x400/f0ad4e/black?text=Bagda+Chingri',
        'market-prices' => '৬৫০ - ১০০০ টাকা/কেজি (গ্রেড অনুযায়ী)', // <--দর
        'scientific_name' => 'Penaeus monodon',
        'type' => 'crustacean',
        'classification' => [ 'kingdom' => 'Animalia','phylum' => 'Arthropoda','class' => 'Malacostraca','order' => 'Decapoda','family' => 'Penaeidae','genus' => 'Penaeus','species' => 'P. monodon'],
        'overview' => 'লোনা পানিতে (ঘের) চাষযোগ্য প্রধান চিংড়ি প্রজাতি। এটি "টাইগার শ্রিম্প" নামে পরিচিত।',
        'growth_rate' => '৪-৫ মাসে ২৫-৩০ গ্রাম হয়।',
        'market_demand' => 'অত্যন্ত উচ্চ (প্রধানত রপ্তানি হয়)।',
        'water_parameters' => [ 'Salinity (লবণাক্ততা)' => '১০ - ২৫ ppt', 'pH (পিএইচ)' => '৭.৫ - ৮.৫'],
        'stocking_density' => 'ঐতিহ্যবাহী ঘেরে প্রতি শতাংশে ২০-৩০টি।',
        'feeding_habits' => 'সম্পূরক ফিড ও প্রাকৃতিক খাদ্য খায়।'
    ],
];

// বর্তমান পেজ ভিউ কোনটি তা নির্ধারণ করুন
$view_fish_key = isset($_GET['fish']) ? $_GET['fish'] : null;

?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>মাছের প্রজাতি তথ্যভান্ডার - Fish Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 960px; }
        .page-header {
            color: #004a99;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 2rem;
            display: inline-block;
        }
        
        .species-card-img {
            height: 200px;
            width: 100%;
            object-fit: cover; 
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .species-detail-img {
            width: 100%;
            max-width: 400px;
            height: auto;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 5px;
            background-color: #fff;
        }

        .species-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
        }
        .species-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }
        
        .detail-card {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .detail-card-header {
            background-color: #0d6efd;
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .detail-card-header h2 { margin-bottom: 0; }
        h3 {
            color: #004a99;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-top: 1.5rem;
        }
        .card-footer-buttons {
            border-top: 1px solid #eee;
            padding-top: 1rem;
            margin-top: auto; 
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

        <?php if ($view_fish_key && array_key_exists($view_fish_key, $species_data)): ?>
            <?php 
                // --- নির্দিষ্ট মাছের বিস্তারিত দেখুন ---
                $fish = $species_data[$view_fish_key];
            ?>
            
            <a href="<?php echo BASE_URL; ?>species.php" class="btn btn-outline-primary mb-3">
                <i class="fas fa-arrow-left"></i> সকল প্রজাতির তালিকায় ফিরে যান
            </a>
            
            <div class="card detail-card">
                <div class="card-header detail-card-header p-3">
                    <h2><?php echo htmlspecialchars($fish['name']); ?></h2>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-5 text-center">
                            
                            <img src="<?php echo htmlspecialchars($fish['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($fish['name']); ?>" 
                                 class="species-detail-img">
                                 
                            <p class="text-muted fst-italic mt-2">বৈজ্ঞানিক নাম: <em><?php echo htmlspecialchars($fish['scientific_name']); ?></em></p>
                        </div>
                        <div class="col-md-7">
                            <p class="lead"><?php echo htmlspecialchars($fish['overview']); ?></p>
                            
                            <table class="table table-striped table-bordered mt-3">
                                <tbody>
                                    <tr>
                                        <th scope="row" style="width: 40%;"><i class="fas fa-chart-line"></i> বৃদ্ধির হার</th>
                                        <td><?php echo htmlspecialchars($fish['growth_rate']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row"><i class="fas fa-layer-group"></i> মজুদ ঘনত্ব</th>
                                        <td><?php echo htmlspecialchars($fish['stocking_density']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row"><i class="fas fa-dollar-sign"></i> বাজার চাহিদা</th>
                                        <td><?php echo htmlspecialchars($fish['market_demand']); ?></td>
                                    </tr>
                                    <tr>
                                        <th scope="row"><i class="fas fa-tags"></i> সম্ভাব্য বাজার দর</th>
                                        <td class="fw-bold text-success">
                                            <?php echo htmlspecialchars($fish['market-prices']); ?>
                                            
                                            <a href="<?php echo BASE_URL; ?>market-prices.php" class="btn btn-sm btn-outline-success ms-2">
                                                <i class="fas fa-chart-line"></i> বর্তমান দর দেখুন
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <h3><i class="fas fa-tint"></i> আদর্শ পানির গুণমান</h3>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($fish['water_parameters'] as $key => $value): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <strong><?php echo htmlspecialchars($key); ?>:</strong>
                                        <span><?php echo htmlspecialchars($value); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="col-lg-6">
                            <h3><i class="fas fa-drumstick-bite"></i> খাদ্যাভ্যাস</h3>
                            <p><?php echo htmlspecialchars($fish['feeding_habits']); ?></p>
                        </div>
                        <div class="col-lg-12">
                            <h3><i class="fas fa-sitemap"></i> বৈজ্ঞানিক শ্রেণীবিন্যাস</h3>
                            <table class="table table-sm table-bordered table-striped">
                                <tbody>
                                    <?php foreach ($fish['classification'] as $key => $value): ?>
                                        <tr>
                                            <th style="width: 30%; text-transform: capitalize;"><?php echo htmlspecialchars($key); ?></th>
                                            <td><?php echo ($key == 'genus' || $key == 'species') ? '<em>' . htmlspecialchars($value) . '</em>' : htmlspecialchars($value); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        <?php else: ?>
            
            <div class="text-center mb-5">
                <h1 class="page-header"><i class="fas fa-fish"></i> মাছের প্রজাতি তথ্যভান্ডার</h1>
                <p class="lead text-muted">চাষযোগ্য ও জনপ্রিয় মাছের প্রজাতি সম্পর্কে বিস্তারিত তথ্য জানুন।</p>
            </div>
        
            <div class="row g-4">
                <?php foreach ($species_data as $key => $fish): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card species-card d-flex flex-column">
                            
                            <img src="<?php echo htmlspecialchars($fish['image']); ?>" 
                                 class="species-card-img" 
                                 alt="<?php echo htmlspecialchars($fish['name']); ?>">
                                 
                            <div class="card-body d-flex flex-column flex-grow-1">
                                <h5 class="card-title"><?php echo htmlspecialchars($fish['name']); ?></h5>
                                
                                <h6 class="card-subtitle mb-2 text-success fw-bold">
                                    <i class="fas fa-tags"></i>দর: <?php echo htmlspecialchars($fish['market-prices']); ?>
                                </h6>
                                
                                <?php // মাছের ধরন অনুযায়ী ব্যাজ
                                $badge_class = 'bg-primary'; // freshwater
                                $type_name = 'স্বাদু পানির';
                                if ($fish['type'] == 'marine') {
                                    $badge_class = 'bg-info';
                                    $type_name = 'সামুদ্রিক';
                                }
                                if ($fish['type'] == 'crustacean') {
                                    $badge_class = 'bg-warning text-dark';
                                    $type_name = 'চিংড়ি';
                                }
                                ?>
                                <span class="badge <?php echo $badge_class; ?> mb-2 align-self-start"><?php echo $type_name; ?></span>
                                
                                <p class="card-text text-muted fst-italic"><em><?php echo htmlspecialchars($fish['scientific_name']); ?></em></p>
                                <p class="card-text small flex-grow-1">
                                    <?php 
                                        echo mb_substr(htmlspecialchars($fish['overview']), 0, 100) . '...'; 
                                    ?>
                                </p>
                                
                                <div class="card-footer-buttons">
                                    <a href="<?php echo BASE_URL; ?>species.php?fish=<?php echo $key; ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-info-circle"></i> বিস্তারিত
                                    </a>
                                    
                                    <a href="<?php echo BASE_URL; ?>market-prices.php" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-chart-line"></i> বাজার দর
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
            </div> <?php endif; ?>
        
    </div> <footer class="text-center p-4 bg-dark text-white mt-5">
        <p class="mb-0">&copy; <?php echo date('Y'); ?> Fish Care. সকল স্বত্ব সংরক্ষিত।</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>