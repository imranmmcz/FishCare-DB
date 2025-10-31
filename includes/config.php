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