<?php
/**
 * Application Configuration
 * Fish Care SAAS Platform
 */

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site Configuration
define('SITE_NAME', 'Fish Care');
define('SITE_URL', 'http://localhost/fish-care'); // আপনার ডোমেইন দিয়ে পরিবর্তন করুন
define('ADMIN_EMAIL', 'admin@fishcare.com');

// Timezone
date_default_timezone_set('Asia/Dhaka');

// Include database connection
require_once __DIR__ . '/database.php';

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getUserName() {
    return $_SESSION['user_name'] ?? null;
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatDate($date) {
    return date('d/m/Y', strtotime($date));
}

function formatMoney($amount) {
    return number_format($amount, 2) . ' ৳';
}

function checkAuth() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function checkUserType($allowedTypes) {
    checkAuth();
    $userType = getUserType();
    if (!in_array($userType, $allowedTypes)) {
        redirect('dashboard.php');
    }
}

// Bangladesh Location Data
$divisions = [
    'ঢাকা', 'চট্টগ্রাম', 'রাজশাহী', 'খুলনা', 'বরিশাল', 'সিলেট', 'রংপুর', 'ময়মনসিংহ'
];

$districts = [
    'ঢাকা' => ['ঢাকা', 'গাজীপুর', 'নারায়ণগঞ্জ', 'মানিকগঞ্জ', 'মুন্সিগঞ্জ', 'কিশোরগঞ্জ', 'টাঙ্গাইল', 'নরসিংদী', 'ফরিদপুর', 'মাদারীপুর', 'রাজবাড়ী', 'শরীয়তপুর', 'গোপালগঞ্জ'],
    'চট্টগ্রাম' => ['চট্টগ্রাম', 'কক্সবাজার', 'কুমিল্লা', 'চাঁদপুর', 'ব্রাহ্মণবাড়িয়া', 'নোয়াখালী', 'ফেনী', 'লক্ষ্মীপুর', 'রাঙ্গামাটি', 'বান্দরবান', 'খাগড়াছড়ি'],
    'রাজশাহী' => ['রাজশাহী', 'বগুড়া', 'পাবনা', 'নাটোর', 'সিরাজগঞ্জ', 'চাঁপাইনবাবগঞ্জ', 'নওগাঁ', 'জয়পুরহাট'],
    'খুলনা' => ['খুলনা', 'যশোর', 'সাতক্ষীরা', 'বাগেরহাট', 'ঝিনাইদহ', 'মাগুরা', 'নড়াইল', 'কুষ্টিয়া', 'চুয়াডাঙ্গা', 'মেহেরপুর'],
    'বরিশাল' => ['বরিশাল', 'পটুয়াখালী', 'ভোলা', 'বরগুনা', 'ঝালকাঠি', 'পিরোজপুর'],
    'সিলেট' => ['সিলেট', 'মৌলভীবাজার', 'হবিগঞ্জ', 'সুনামগঞ্জ'],
    'রংপুর' => ['রংপুর', 'দিনাজপুর', 'ঠাকুরগাঁও', 'পঞ্চগড়', 'নীলফামারী', 'লালমনিরহাট', 'কুড়িগ্রাম', 'গাইবান্ধা'],
    'ময়মনসিংহ' => ['ময়মনসিংহ', 'জামালপুর', 'নেত্রকোণা', 'শেরপুর']
];

// Fish Types
$fishTypes = [
    'রুই',
    'কাতলা',
    'মৃগেল',
    'সিলভার কার্প',
    'গ্রাস কার্প',
    'তেলাপিয়া',
    'পাঙ্গাশ',
    'শিং',
    'মাগুর',
    'চিংড়ি',
    'ইলিশ',
    'বোয়াল',
    'আইড়',
    'পুঁটি'
];

// Fish Sizes
$fishSizes = [
    'ছোট (০.৫ কেজি পর্যন্ত)',
    'মাঝারি (০.৫-১ কেজি)',
    'বড় (১-২ কেজি)',
    'অতি বড় (২ কেজির উপরে)'
];
?>
