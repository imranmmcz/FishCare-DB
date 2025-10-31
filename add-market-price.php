// ... পেজের উপরের অংশ ...

<?php if ($view_disease_key && isset($disease_data[$view_disease_key])): ?>
    
    <a href="<?php echo BASE_URL; ?>diseases.php" class="btn btn-outline-primary mb-3">
        <i class="fas fa-arrow-left"></i> ফিরে যান
    </a>
    
    <?php endif; ?>

<?php
require_once 'config/config.php';
checkAuth();

$pageTitle = 'বাজার দর যোগ করুন';
$userId = getUserId();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fish_type = sanitize($_POST['fish_type']);
    $fish_size = sanitize($_POST['fish_size'] ?? '');
    $price_per_kg = sanitize($_POST['price_per_kg']);
    $division = sanitize($_POST['division']);
    $district = sanitize($_POST['district']);
    $upazila = sanitize($_POST['upazila'] ?? '');
    $market_name = sanitize($_POST['market_name'] ?? '');
    $stock_quantity = sanitize($_POST['stock_quantity'] ?? '');
    $price_date = sanitize($_POST['price_date']);
    
    if (empty($fish_type) || empty($price_per_kg) || empty($division) || empty($district) || empty($price_date)) {
        $error = 'সব প্রয়োজনীয় তথ্য পূরণ করুন';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO market_prices (fish_type, fish_size, price_per_kg, division, district, upazila, market_name, stock_quantity, price_date, updated_by) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$fish_type, $fish_size, $price_per_kg, $division, $district, $upazila, $market_name, $stock_quantity, $price_date, $userId])) {
                redirect('market-prices.php?success=1');
            } else {
                $error = 'বাজার দর যোগ করতে সমস্যা হয়েছে।';
            }
        } catch (PDOException $e) {
            $error = 'বাজার দর যোগ করতে সমস্যা হয়েছে।';
            error_log($e->getMessage());
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-chart-line"></i> বাজার দর যোগ করুন</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">মাছের ধরন <span class="text-danger">*</span></label>
                            <select name="fish_type" class="form-select" required>
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($fishTypes as $type): ?>
                                    <option value="<?php echo $type; ?>" <?php echo ($_POST['fish_type'] ?? '') === $type ? 'selected' : ''; ?>>
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">মাছের সাইজ</label>
                            <select name="fish_size" class="form-select">
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($fishSizes as $size): ?>
                                    <option value="<?php echo $size; ?>" <?php echo ($_POST['fish_size'] ?? '') === $size ? 'selected' : ''; ?>>
                                        <?php echo $size; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">দর (প্রতি কেজি) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price_per_kg" class="form-control" required 
                                   placeholder="৳ প্রতি কেজি" value="<?php echo $_POST['price_per_kg'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">মজুদ পরিমাণ (কেজি)</label>
                            <input type="number" step="0.01" name="stock_quantity" class="form-control" 
                                   placeholder="যদি জানা থাকে" value="<?php echo $_POST['stock_quantity'] ?? ''; ?>">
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
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">উপজেলা</label>
                            <input type="text" name="upazila" class="form-control" 
                                   placeholder="উপজেলার নাম" value="<?php echo $_POST['upazila'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">বাজারের নাম</label>
                            <input type="text" name="market_name" class="form-control" 
                                   placeholder="যেমন: কারওয়ান বাজার" value="<?php echo $_POST['market_name'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">তারিখ <span class="text-danger">*</span></label>
                            <input type="date" name="price_date" class="form-control" required 
                                   value="<?php echo $_POST['price_date'] ?? date('Y-m-d'); ?>">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="market-prices.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> ফিরে যান
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> সংরক্ষণ করুন
                        </button>
                    </div>
                </form>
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

// Trigger change event if division is already selected
<?php if (!empty($_POST['division'])): ?>
document.getElementById('division').dispatchEvent(new Event('change'));
<?php if (!empty($_POST['district'])): ?>
document.getElementById('district').value = '<?php echo $_POST['district']; ?>';
<?php endif; ?>
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
