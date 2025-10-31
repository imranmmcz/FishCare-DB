// ... পেজের উপরের অংশ ...

<?php if ($view_disease_key && isset($disease_data[$view_disease_key])): ?>
    
    <a href="<?php echo BASE_URL; ?>diseases.php" class="btn btn-outline-primary mb-3">
        <i class="fas fa-arrow-left"></i> ফিরে যান
    </a>
    
    <?php endif; ?>


<?php
require_once 'config/config.php';
checkAuth();

$pageTitle = 'প্রোফাইল';
$userId = getUserId();
$error = '';
$success = '';

// Get user data
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $division = sanitize($_POST['division']);
    $district = sanitize($_POST['district']);
    $upazila = sanitize($_POST['upazila'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    
    if (empty($name) || empty($phone)) {
        $error = 'নাম এবং ফোন নম্বর প্রয়োজন';
    } else {
        try {
            // Update basic info
            $stmt = $db->prepare("UPDATE users SET name = ?, phone = ?, division = ?, district = ?, upazila = ?, address = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $division, $district, $upazila, $address, $userId]);
            
            // Update password if provided
            if (!empty($new_password)) {
                if (empty($current_password)) {
                    $error = 'বর্তমান পাসওয়ার্ড দিন';
                } elseif (!password_verify($current_password, $user['password'])) {
                    $error = 'বর্তমান পাসওয়ার্ড ভুল';
                } else {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $stmt->execute([$hashed_password, $userId]);
                    $success = 'প্রোফাইল এবং পাসওয়ার্ড আপডেট হয়েছে!';
                }
            } else {
                $success = 'প্রোফাইল আপডেট হয়েছে!';
            }
            
            // Update session data
            $_SESSION['user_name'] = $name;
            $_SESSION['user_division'] = $division;
            $_SESSION['user_district'] = $district;
            
            // Refresh user data
            $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
        } catch (PDOException $e) {
            $error = 'প্রোফাইল আপডেট করতে সমস্যা হয়েছে।';
            error_log($e->getMessage());
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mb-4"><i class="fas fa-user"></i> আমার প্রোফাইল</h2>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">ব্যক্তিগত তথ্য</h5>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required 
                                   value="<?php echo $user['name']; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ইমেইল</label>
                            <input type="email" class="form-control" readonly 
                                   value="<?php echo $user['email']; ?>">
                            <small class="text-muted">ইমেইল পরিবর্তন করা যাবে না</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ফোন নম্বর <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" required 
                                   value="<?php echo $user['phone']; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ইউজার টাইপ</label>
                            <input type="text" class="form-control" readonly 
                                   value="<?php 
                                       echo $user['user_type'] === 'farmer' ? 'চাষী' : 
                                            ($user['user_type'] === 'seller' ? 'বিক্রেতা' : 
                                            ($user['user_type'] === 'wholesaler' ? 'পাইকার' : 'অ্যাডমিন')); 
                                   ?>">
                            <small class="text-muted">ইউজার টাইপ পরিবর্তন করা যাবে না</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">বিভাগ</label>
                            <select name="division" class="form-select" id="division">
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($divisions as $div): ?>
                                    <option value="<?php echo $div; ?>" <?php echo $user['division'] === $div ? 'selected' : ''; ?>>
                                        <?php echo $div; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">জেলা</label>
                            <select name="district" class="form-select" id="district">
                                <option value="">প্রথমে বিভাগ নির্বাচন করুন</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">উপজেলা</label>
                            <input type="text" name="upazila" class="form-control" 
                                   value="<?php echo $user['upazila']; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ঠিকানা</label>
                        <textarea name="address" class="form-control" rows="2"><?php echo $user['address']; ?></textarea>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6 class="mb-3">পাসওয়ার্ড পরিবর্তন (ঐচ্ছিক)</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">বর্তমান পাসওয়ার্ড</label>
                            <input type="password" name="current_password" class="form-control" 
                                   placeholder="বর্তমান পাসওয়ার্ড">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">নতুন পাসওয়ার্ড</label>
                            <input type="password" name="new_password" class="form-control" 
                                   placeholder="নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)" minlength="6">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> ফিরে যান
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> আপডেট করুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Account Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">অ্যাকাউন্ট তথ্য</h5>
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>যোগদানের তারিখ:</strong> <?php echo formatDate($user['created_at']); ?></p>
                <p class="mb-2"><strong>শেষ আপডেট:</strong> <?php echo formatDate($user['updated_at']); ?></p>
                <p class="mb-0"><strong>অ্যাকাউন্ট স্ট্যাটাস:</strong> 
                    <span class="badge bg-success"><?php echo $user['status'] === 'active' ? 'সক্রিয়' : 'নিষ্ক্রিয়'; ?></span>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// District dropdown based on division selection
const districts = <?php echo json_encode($districts); ?>;
const currentDistrict = '<?php echo $user['district']; ?>';

document.getElementById('division').addEventListener('change', function() {
    const division = this.value;
    const districtSelect = document.getElementById('district');
    
    districtSelect.innerHTML = '<option value="">নির্বাচন করুন</option>';
    
    if (division && districts[division]) {
        districts[division].forEach(function(district) {
            const option = document.createElement('option');
            option.value = district;
            option.textContent = district;
            if (district === currentDistrict) {
                option.selected = true;
            }
            districtSelect.appendChild(option);
        });
    }
});

// Trigger on page load
if (document.getElementById('division').value) {
    document.getElementById('division').dispatchEvent(new Event('change'));
}
</script>

<?php include 'includes/footer.php'; ?>
