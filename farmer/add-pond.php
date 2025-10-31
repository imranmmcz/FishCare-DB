<?php
require_once '../config/config.php';
checkUserType(['farmer']);

$pageTitle = 'নতুন পুকুর যোগ করুন';
$userId = getUserId();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pond_name = sanitize($_POST['pond_name']);
    $pond_size = sanitize($_POST['pond_size']);
    $location = sanitize($_POST['location']);
    $fish_type = sanitize($_POST['fish_type']);
    $stocking_date = sanitize($_POST['stocking_date']);
    $expected_harvest_date = sanitize($_POST['expected_harvest_date'] ?? '');
    
    if (empty($pond_name) || empty($pond_size) || empty($fish_type) || empty($stocking_date)) {
        $error = 'সব প্রয়োজনীয় তথ্য পূরণ করুন';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO ponds (farmer_id, pond_name, pond_size, location, fish_type, stocking_date, expected_harvest_date) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$userId, $pond_name, $pond_size, $location, $fish_type, $stocking_date, $expected_harvest_date])) {
                redirect('ponds.php?success=1');
            } else {
                $error = 'পুকুর যোগ করতে সমস্যা হয়েছে।';
            }
        } catch (PDOException $e) {
            $error = 'পুকুর যোগ করতে সমস্যা হয়েছে।';
            error_log($e->getMessage());
        }
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-water"></i> নতুন পুকুর যোগ করুন</h4>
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
                            <label class="form-label">পুকুরের নাম <span class="text-danger">*</span></label>
                            <input type="text" name="pond_name" class="form-control" required 
                                   placeholder="যেমন: পুকুর ১, বড় পুকুর" value="<?php echo $_POST['pond_name'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">পুকুরের আকার <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="pond_size" class="form-control" required 
                                   placeholder="শতাংশ/বিঘা" value="<?php echo $_POST['pond_size'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">অবস্থান</label>
                        <textarea name="location" class="form-control" rows="2" 
                                  placeholder="পুকুরের অবস্থান"><?php echo $_POST['location'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">মাছের ধরন <span class="text-danger">*</span></label>
                        <select name="fish_type" class="form-select" required>
                            <option value="">নির্বাচন করুন</option>
                            <?php foreach ($fishTypes as $type): ?>
                                <option value="<?php echo $type; ?>" <?php echo ($_POST['fish_type'] ?? '') === $type ? 'selected' : ''; ?>>
                                    <?php echo $type; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">একাধিক হলে কমা দিয়ে আলাদা করুন (যেমন: রুই, কাতলা)</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">মজুদ তারিখ <span class="text-danger">*</span></label>
                            <input type="date" name="stocking_date" class="form-control" required 
                                   value="<?php echo $_POST['stocking_date'] ?? date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">প্রত্যাশিত সংগ্রহ তারিখ</label>
                            <input type="date" name="expected_harvest_date" class="form-control" 
                                   value="<?php echo $_POST['expected_harvest_date'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="ponds.php" class="btn btn-secondary">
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

<?php include '../includes/footer.php'; ?>
