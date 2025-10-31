# 🐟 Fish Care - মাছ চাষ ব্যবস্থাপনা SAAS Platform

একটি সম্পূর্ণ বাংলা ভাষায় তৈরি মাছ চাষ ও ব্যবসায়ের ডিজিটাল সমাধান। চাষী, বিক্রেতা এবং পাইকারদের জন্য বিশেষভাবে ডিজাইন করা।

## 🌟 বৈশিষ্ট্য

### ১. চাষীদের জন্য (Farmers)
- ✅ পুকুর ব্যবস্থাপনা
- ✅ আয়-ব্যয় হিসাব রাখা
- ✅ মজুদ ট্র্যাকিং
- ✅ লাভ-ক্ষতির রিপোর্ট
- ✅ মাছের ধরন অনুযায়ী হিসাব

### ২. বিক্রেতাদের জন্য (Sellers)
- ✅ ক্রয়-বিক্রয় রেকর্ড
- ✅ দৈনিক লেনদেন
- ✅ মাসিক লাভ-ক্ষতি হিসাব
- ✅ গ্রাহক তথ্য সংরক্ষণ
- ✅ স্টক ম্যানেজমেন্ট

### ৩. পাইকারদের জন্য (Wholesalers)
- ✅ চালান তৈরি
- ✅ ডেলিভারি ট্র্যাকিং
- ✅ বিক্রয় হিসাব
- ✅ অঞ্চলভিত্তিক তথ্য
- ✅ দ্রুত রিপোর্ট

### ৪. সাধারণ ফিচার
- ✅ বাজার দর দেখা (বিভাগ, জেলা, উপজেলা অনুযায়ী)
- ✅ মাছের মজুদ তথ্য
- ✅ সম্পূর্ণ বাংলা ইন্টারফেস
- ✅ রেসপন্সিভ ডিজাইন (মোবাইল ফ্রেন্ডলি)
- ✅ নিরাপদ লগইন সিস্টেম

## 🛠️ প্রযুক্তি Stack

- **Backend**: PHP 7.4+ with PDO
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: HTML5, CSS3, JavaScript
- **CSS Framework**: Bootstrap 5
- **Icons**: Font Awesome 6
- **Fonts**: Google Fonts (Noto Sans Bengali)

## 📋 সিস্টেম Requirements

- PHP 7.4 বা তার উপরে
- MySQL 5.7+ বা MariaDB 10.3+
- Apache/Nginx Web Server
- mod_rewrite enabled (Optional)

## 🚀 Installation গাইড

### ১. ফাইল আপলোড করুন

আপনার হোস্টিং এ সব ফাইল আপলোড করুন:

```
/public_html/fish-care/
├── config/
│   ├── config.php
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── farmer/
├── seller/
├── wholesaler/
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── market-prices.php
└── database.sql
```

### ২. Database তৈরি করুন

**cPanel/phpMyAdmin ব্যবহার করে:**

1. cPanel এ লগইন করুন
2. phpMyAdmin খুলুন
3. নতুন Database তৈরি করুন (নাম: `fish_care`)
4. `database.sql` ফাইলটি Import করুন

**অথবা SQL Query দিয়ে:**

```bash
mysql -u your_username -p < database.sql
```

### ৩. Database Configuration

`config/database.php` ফাইলটি খুলুন এবং আপনার Database তথ্য দিন:

```php
define('DB_HOST', 'localhost');        // আপনার DB Host
define('DB_USER', 'your_db_username'); // আপনার DB Username
define('DB_PASS', 'your_db_password'); // আপনার DB Password
define('DB_NAME', 'fish_care');        // Database Name
```

### ৪. Site URL Configuration

`config/config.php` ফাইলে আপনার site URL আপডেট করুন:

```php
define('SITE_URL', 'https://yourdomain.com/fish-care');
```

### ৫. Permissions সেট করুন

```bash
chmod 755 fish-care
chmod 644 fish-care/*.php
chmod 644 fish-care/config/*.php
```

## 🔐 ডেমো লগইন

Installation এর পর এই credentials দিয়ে লগইন করতে পারবেন:

- **Email**: admin@fishcare.com
- **Password**: password
- **User Type**: Admin

## 📱 ব্যবহার বিধি

### নতুন User Registration

1. **Register** পেজে যান
2. সব তথ্য পূরণ করুন:
   - নাম, ইমেইল, ফোন
   - User Type নির্বাচন করুন (চাষী/বিক্রেতা/পাইকার)
   - বিভাগ, জেলা নির্বাচন করুন
   - পাসওয়ার্ড দিন
3. **নিবন্ধন করুন** বাটনে ক্লিক করুন

### চাষীদের জন্য

1. **Dashboard** → **আমার পুকুর**
2. **নতুন পুকুর যোগ করুন**
3. পুকুরের তথ্য দিন (নাম, আকার, মাছের ধরন, ইত্যাদি)
4. **লেনদেন যোগ করুন** দিয়ে আয়-ব্যয় যোগ করুন
5. **বিস্তারিত** দেখে পুকুরের সম্পূর্ণ হিসাব দেখুন

### বিক্রেতাদের জন্য

1. **Dashboard** → **লেনদেন**
2. **ক্রয়** বাটনে ক্লিক করে ক্রয় যোগ করুন
3. **বিক্রয়** বাটনে ক্লিক করে বিক্রয় যোগ করুন
4. দৈনিক/মাসিক রিপোর্ট দেখুন

### পাইকারদের জন্য

1. **Dashboard** → **চালান**
2. **নতুন চালান তৈরি করুন**
3. চালানের তথ্য দিন (গন্তব্য, মাছের পরিমাণ, ইত্যাদি)
4. ডেলিভারি স্ট্যাটাস ট্র্যাক করুন

### বাজার দর দেখা

1. মেনু থেকে **বাজার দর** এ ক্লিক করুন
2. বিভাগ/জেলা/মাছের ধরন দিয়ে ফিল্টার করুন
3. লগইন করা থাকলে নতুন দর যোগ করতে পারবেন

## 📊 Database Structure

### Main Tables

1. **users** - সব ইউজারের তথ্য
2. **ponds** - চাষীদের পুকুর তথ্য
3. **pond_transactions** - পুকুরের আয়-ব্যয়
4. **market_prices** - বাজার দর
5. **seller_purchases** - বিক্রেতার ক্রয়
6. **seller_sales** - বিক্রেতার বিক্রয়
7. **wholesaler_shipments** - পাইকারের চালান
8. **shipment_items** - চালানের আইটেম

## 🎨 Customization

### রঙ পরিবর্তন করতে

`includes/header.php` ফাইলের `<style>` সেকশনে CSS পরিবর্তন করুন।

### লোগো যোগ করতে

`includes/header.php` এ navbar-brand সেকশনে আপনার লোগো যোগ করুন:

```html
<a class="navbar-brand" href="index.php">
    <img src="logo.png" alt="Logo" height="30"> Fish Care
</a>
```

### নতুন মাছের ধরন যোগ করতে

`config/config.php` ফাইলে `$fishTypes` array তে যোগ করুন:

```php
$fishTypes = [
    'রুই',
    'কাতলা',
    // আপনার নতুন মাছ যোগ করুন
];
```

## 🔒 Security Features

- ✅ Password Hashing (bcrypt)
- ✅ SQL Injection Protection (PDO Prepared Statements)
- ✅ XSS Protection (Input Sanitization)
- ✅ Session Management
- ✅ CSRF Protection Ready

## 📱 Browser Support

- ✅ Chrome/Edge (Latest)
- ✅ Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Mobile Browsers (iOS & Android)

## 🐛 Troubleshooting

### Database Connection Error

- Database credentials চেক করুন
- Database তৈরি হয়েছে কিনা দেখুন
- MySQL service চালু আছে কিনা চেক করুন

### Page Not Found (404)

- `.htaccess` ফাইল আছে কিনা দেখুন
- mod_rewrite enabled আছে কিনা চেক করুন
- File permissions ঠিক আছে কিনা দেখুন

### Session Not Working

- PHP session enabled আছে কিনা চেক করুন
- `/tmp` directory writable আছে কিনা দেখুন

## 📞 Support

কোন সমস্যা বা প্রশ্ন থাকলে:

- Email: admin@fishcare.com
- Documentation: এই README ফাইল

## 📝 License

এই software টি আপনার ব্যক্তিগত ও ব্যবসায়িক কাজে ব্যবহার করতে পারবেন।

## 🎯 Future Features (পরবর্তী আপডেট)

- 📊 উন্নত রিপোর্ট ও গ্রাফ
- 📱 Mobile App
- 💬 SMS Notification
- 🔔 আবহাওয়া সতর্কতা
- 📈 মার্কেট ট্রেন্ড বিশ্লেষণ
- 🤝 চাষী-বিক্রেতা সরাসরি সংযোগ

## 👨‍💻 Developer Notes

### File Structure

```
fish-care/
├── config/           # Configuration files
├── includes/         # Header, footer, common files
├── farmer/           # Farmer module
├── seller/           # Seller module
├── wholesaler/       # Wholesaler module
├── assets/           # CSS, JS, Images (if needed)
├── *.php             # Main pages
└── database.sql      # Database schema
```

### Adding New Features

1. Create new PHP file in appropriate folder
2. Include `config/config.php` at top
3. Use `checkAuth()` or `checkUserType()` for protection
4. Include header and footer
5. Follow existing code structure

## ✅ Completed Features

- ✅ User Authentication (Login, Register, Logout)
- ✅ Three User Types (Farmer, Seller, Wholesaler)
- ✅ Farmer Module (Ponds, Transactions)
- ✅ Seller Module (Purchases, Sales)
- ✅ Wholesaler Module (Shipments)
- ✅ Market Prices (Division, District, Upazila wise)
- ✅ Responsive Dashboard
- ✅ Bengali Language Support
- ✅ Location-based Filtering

---

**Made with ❤️ for Bangladesh Fish Farming Community**

🐟 **Fish Care** - মাছ চাষে ডিজিটাল বিপ্লব
