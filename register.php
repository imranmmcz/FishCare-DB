<?php
require_once 'config/config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = sanitize($_POST['user_type']);
    $division = sanitize($_POST['division']);
    $district = sanitize($_POST['district']);
    $upazila = sanitize($_POST['upazila'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($user_type)) {
        $error = 'সব প্রয়োজনীয় তথ্য পূরণ করুন';
    } elseif ($password !== $confirm_password) {
        $error = 'পাসওয়ার্ড মিলছে না';
    } elseif (strlen($password) < 6) {
        $error = 'পাসওয়ার্ড কমপক্ষে ৬ অক্ষরের হতে হবে';
    } else {
        try {
            // Check if email or phone already exists
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
            $stmt->execute([$email, $phone]);
            
            if ($stmt->fetch()) {
                $error = 'এই ইমেইল বা ফোন নম্বর ইতিমধ্যে ব্যবহৃত হয়েছে';
            } else {
                // Insert new user
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO users (name, email, phone, password, user_type, division, district, upazila, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$name, $email, $phone, $hashedPassword, $user_type, $division, $district, $upazila, $address])) {
                    redirect('login.php?registered=1');
                } else {
                    $error = 'নিবন্ধন করতে সমস্যা হয়েছে। দয়া করে আবার চেষ্টা করুন।';
                }
            }
        } catch (PDOException $e) {
            $error = 'নিবন্ধন করতে সমস্যা হয়েছে। দয়া করে আবার চেষ্টা করুন।';
            error_log($e->getMessage());
        }
    }
}

$pageTitle = 'নিবন্ধন';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center">
                <h4 class="mb-0"><i class="fas fa-user-plus"></i> নতুন অ্যাকাউন্ট তৈরি করুন</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required 
                                   placeholder="আপনার পূর্ণ নাম" value="<?php echo $_POST['name'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ইমেইল <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required 
                                   placeholder="example@email.com" value="<?php echo $_POST['email'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ফোন নম্বর <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required 
                                   placeholder="০১৭xxxxxxxx" value="<?php echo $_POST['phone'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ইউজার টাইপ <span class="text-danger">*</span></label>
                            <select name="user_type" class="form-select" required>
                                <option value="">নির্বাচন করুন</option>
                                <option value="farmer" <?php echo ($_POST['user_type'] ?? '') === 'farmer' ? 'selected' : ''; ?>>
                                    চাষী (Farmer)
                                </option>
                                <option value="seller" <?php echo ($_POST['user_type'] ?? '') === 'seller' ? 'selected' : ''; ?>>
                                    বিক্রেতা (Seller)
                                </option>
                                <option value="wholesaler" <?php echo ($_POST['user_type'] ?? '') === 'wholesaler' ? 'selected' : ''; ?>>
                                    পাইকার (Wholesaler)
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">বিভাগ <span class="text-danger">*</span></label>
                            <select name="division" class="form-select" id="division" required>
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($divisions as $div): ?>
                                    <option value="<?php echo $div; ?>" <?php echo ($_POST['division'] ?? '') === $div ? 'selected' : ''; ?>>
                                        <?php echo $div; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">জেলা <span class="text-danger">*</span></label>
                            <select name="district" class="form-select" id="district" required>
                                <option value="">প্রথমে বিভাগ নির্বাচন করুন</option>
                                <?php foreach ($districts as $dis): ?>
                                    <option value="<?php echo $dis; ?>" <?php echo ($_POST['district'] ?? '') === $dis ? 'selected' : ''; ?>>
                                        <?php echo $dis; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                       <!-- <div class="col-md-4 mb-3">
                            <label class="form-label">জেলা <span class="text-danger">*</span></label>
                            <select name="district" class="form-select" id="district" required>
                                <option value="">প্রথমে বিভাগ নির্বাচন করুন</option>
                            </select>
                        </div>-->

                        <div class="col-md-4 mb-3">
                            <label class="form-label">উপজেলা<span class="text-danger">*</span></label>
                            <select name="upazila" class="form-select" id="upazila" >
                                <option value="">প্রথমে জেলা নির্বাচন করুন</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">উপজেলা</label>
                            <input type="text" name="upazila" class="form-control" 
                                   placeholder="উপজেলার নাম" value="<?php echo $_POST['upazila'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ঠিকানা</label>
                        <textarea name="address" class="form-control" rows="2" 
                                  placeholder="বিস্তারিত ঠিকানা"><?php echo $_POST['address'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">পাসওয়ার্ড <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required 
                                   placeholder="কমপক্ষে ৬ অক্ষর" minlength="6">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন <span class="text-danger">*</span></label>
                            <input type="password" name="confirm_password" class="form-control" required 
                                   placeholder="পাসওয়ার্ড আবার লিখুন">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-user-plus"></i> নিবন্ধন করুন
                    </button>
                </form>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0">ইতিমধ্যে অ্যাকাউন্ট আছে?</p>
                    <a href="login.php" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt"></i> লগইন করুন
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// District dropdown based on division selection
const districts = <?php echo json_encode($districts); ?>;

document.getElementById('division').addEventListener('change', function() {
    const division = this.value;
    const districtSelect = document.getElementById('district');
    
    districtSelect.innerHTML = '<option value="">নির্বাচন করুন</option>';
    
    if (division && districts[division]) {
        districts[division].forEach(function(district) {
            const option = document.createElement('option');
            option.value = district;
            option.textContent = district;
            districtSelect.appendChild(option);
        });
    }
});

// Trigger change event if division is already selected (for form resubmit)
<?php if (!empty($_POST['division'])): ?>
document.getElementById('division').dispatchEvent(new Event('change'));
<?php if (!empty($_POST['district'])): ?>
document.getElementById('district').value = '<?php echo $_POST['district']; ?>';
<?php endif; ?>
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
