<?php
// প্রথমে config.php ইনক্লুড করুন (সেশন চালু করতে এবং BASE_URL পেতে)
include_once 'config.php';

// ১. সেশনের সব ভ্যারিয়েবল আনসেট করুন
session_unset();

// ২. সেশন ধ্বংস করুন
session_destroy();

// ৩. লগআউট করার পর সরাসরি হোম পেজে (index.php) রিডাইরেক্ট করুন
// এটি আর কখনো Farmer ড্যাশবোর্ডে ফিরে যাওয়ার চেষ্টা করবে না, তাই কোনো হিরোর (Error) আসবে না।
header('Location: ' . BASE_URL . 'index.php');
exit(); // রিডাইরেক্টের পর exit() কল করা খুবই জরুরি
?>