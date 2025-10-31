<?php
require_once '../config/config.php';
checkUserType(['seller']);

$pageTitle = 'বিক্রয় যোগ করুন';
$userId = getUserId();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = sanitize($_POST['customer_name'] ?? '');
    $customer_phone = sanitize($_POST['customer_phone'] ?? '');
    $fish_type = sanitize($_POST['fish_type']);
    $fish_size = sanitize($_POST['fish_size'] ?? '');
    $quantity = sanitize($_POST['quantity']);
    $price_per_kg = sanitize($_POST['price_per_kg']);
    $sale_date = sanitize($_POST['sale_date']);
    $notes = sanitize($_POST['notes'] ?? '');
    
    $sale_price = $quantity * $price_per_kg;
    
    // Calculate profit (optional - would need purchase tracking)
    $profit = 0; // Simple implementation - can be enhanced
    
    if (empty($fish_type) || empty($quantity) || empty($price_per_kg) || empty($sale_date)) {
        $error = 'সব প্রয়োজনীয় তথ্য পূরণ করুন';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO seller_sales (seller_id, customer_name, customer_phone, fish_type, fish_size, quantity, sale_price, price_per_kg, profit, sale_date, notes) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$userId, $customer_name, $customer_phone, $fish_type, $fish_size, $quantity, $sale_price, $price_per_kg, $profit, $sale_date, $notes])) {
                redirect('transactions.php?success=1');
            } else {
                $error = 'বিক্রয় যোগ করতে সমস্যা হয়েছে।';
            }
        } catch (PDOException $e) {
            $error = 'বিক্রয় যোগ করতে সমস্যা হয়েছে।';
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
                <h4 class="mb-0"><i class="fas fa-dollar-sign"></i> বিক্রয় যোগ করুন</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ক্রেতার নাম</label>
                            <input type="text" name="customer_name" class="form-control" 
                                   placeholder="ক্রেতার নাম" value="<?php echo $_POST['customer_name'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">ফোন নম্বর</label>
                            <input type="text" name="customer_phone" class="form-control" 
                                   placeholder="০১৭xxxxxxxx" value="<?php echo $_POST['customer_phone'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">মাছের ধরন <span class="text-danger">*</span></label>
                            <select name="fish_type" class="form-select" required>
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($fishTypes as $type): ?>
                                    <option value="<?php echo $type; ?>"><?php echo $type; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">সাইজ</label>
                            <select name="fish_size" class="form-select">
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($fishSizes as $size): ?>
                                    <option value="<?php echo $size; ?>"><?php echo $size; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">পরিমাণ (কেজি) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="quantity" class="form-control" required 
                                   placeholder="কেজি" id="quantity" value="<?php echo $_POST['quantity'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">দর (প্রতি কেজি) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="price_per_kg" class="form-control" required 
                                   placeholder="৳" id="price_per_kg" value="<?php echo $_POST['price_per_kg'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">মোট টাকা</label>
                            <input type="text" class="form-control" readonly id="total_price" 
                                   placeholder="স্বয়ংক্রিয়ভাবে গণনা হবে">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">বিক্রয়ের তারিখ <span class="text-danger">*</span></label>
                        <input type="date" name="sale_date" class="form-control" required 
                               value="<?php echo $_POST['sale_date'] ?? date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">নোট</label>
                        <textarea name="notes" class="form-control" rows="2" 
                                  placeholder="অতিরিক্ত তথ্য"><?php echo $_POST['notes'] ?? ''; ?></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="transactions.php" class="btn btn-secondary">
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
// Calculate total price
function calculateTotal() {
    const quantity = parseFloat(document.getElementById('quantity').value) || 0;
    const pricePerKg = parseFloat(document.getElementById('price_per_kg').value) || 0;
    const total = quantity * pricePerKg;
    document.getElementById('total_price').value = total > 0 ? '৳ ' + total.toFixed(2) : '';
}

document.getElementById('quantity').addEventListener('input', calculateTotal);
document.getElementById('price_per_kg').addEventListener('input', calculateTotal);
</script>

<?php include '../includes/footer.php'; ?>
