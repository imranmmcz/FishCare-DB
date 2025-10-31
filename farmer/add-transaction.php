<?php
require_once '../config/config.php';
checkUserType(['farmer']);

$pageTitle = 'লেনদেন যোগ করুন';
$userId = getUserId();
$error = '';

// Get pond_id from URL or all ponds
$pond_id = $_GET['pond_id'] ?? '';

// Get farmer's ponds
$stmt = $db->prepare("SELECT id, pond_name FROM ponds WHERE farmer_id = ? AND status = 'active' ORDER BY pond_name");
$stmt->execute([$userId]);
$ponds = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pond_id = sanitize($_POST['pond_id']);
    $transaction_type = sanitize($_POST['transaction_type']);
    $category = sanitize($_POST['category']);
    $amount = sanitize($_POST['amount']);
    $quantity = sanitize($_POST['quantity'] ?? '');
    $unit = sanitize($_POST['unit'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $transaction_date = sanitize($_POST['transaction_date']);
    
    if (empty($pond_id) || empty($transaction_type) || empty($category) || empty($amount) || empty($transaction_date)) {
        $error = 'সব প্রয়োজনীয় তথ্য পূরণ করুন';
    } else {
        try {
            $stmt = $db->prepare("INSERT INTO pond_transactions (pond_id, transaction_type, category, amount, quantity, unit, description, transaction_date) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$pond_id, $transaction_type, $category, $amount, $quantity, $unit, $description, $transaction_date])) {
                redirect('pond-details.php?id=' . $pond_id . '&success=1');
            } else {
                $error = 'লেনদেন যোগ করতে সমস্যা হয়েছে।';
            }
        } catch (PDOException $e) {
            $error = 'লেনদেন যোগ করতে সমস্যা হয়েছে।';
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
                <h4 class="mb-0"><i class="fas fa-money-bill"></i> লেনদেন যোগ করুন</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (count($ponds) === 0): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> প্রথমে একটি পুকুর যোগ করুন।
                        <a href="add-pond.php" class="alert-link">পুকুর যোগ করুন</a>
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">পুকুর নির্বাচন করুন <span class="text-danger">*</span></label>
                            <select name="pond_id" class="form-select" required>
                                <option value="">নির্বাচন করুন</option>
                                <?php foreach ($ponds as $p): ?>
                                    <option value="<?php echo $p['id']; ?>" <?php echo ($pond_id == $p['id']) ? 'selected' : ''; ?>>
                                        <?php echo $p['pond_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">লেনদেনের ধরন <span class="text-danger">*</span></label>
                                <select name="transaction_type" class="form-select" required id="transactionType">
                                    <option value="">নির্বাচন করুন</option>
                                    <option value="expense" <?php echo ($_POST['transaction_type'] ?? '') === 'expense' ? 'selected' : ''; ?>>ব্যয়</option>
                                    <option value="income" <?php echo ($_POST['transaction_type'] ?? '') === 'income' ? 'selected' : ''; ?>>আয়</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">বিভাগ <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required id="categorySelect">
                                    <option value="">প্রথমে ধরন নির্বাচন করুন</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">টাকার পরিমাণ <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="amount" class="form-control" required 
                                       placeholder="৳" value="<?php echo $_POST['amount'] ?? ''; ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">পরিমাণ</label>
                                <input type="number" step="0.01" name="quantity" class="form-control" 
                                       placeholder="যেমন: ১০০" value="<?php echo $_POST['quantity'] ?? ''; ?>">
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label">একক</label>
                                <select name="unit" class="form-select">
                                    <option value="">নির্বাচন করুন</option>
                                    <option value="kg">কেজি</option>
                                    <option value="quintal">কুইন্টাল</option>
                                    <option value="piece">পিস</option>
                                    <option value="liter">লিটার</option>
                                    <option value="bag">বস্তা</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">তারিখ <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" class="form-control" required 
                                   value="<?php echo $_POST['transaction_date'] ?? date('Y-m-d'); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">বিবরণ</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="অতিরিক্ত তথ্য"><?php echo $_POST['description'] ?? ''; ?></textarea>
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
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Category options based on transaction type
const categories = {
    'expense': ['মাছের খাবার', 'সার', 'ঔষধ', 'পোনা', 'শ্রমিক মজুরি', 'বিদ্যুৎ', 'অন্যান্য ব্যয়'],
    'income': ['মাছ বিক্রয়', 'পোনা বিক্রয়', 'অন্যান্য আয়']
};

document.getElementById('transactionType').addEventListener('change', function() {
    const type = this.value;
    const categorySelect = document.getElementById('categorySelect');
    
    categorySelect.innerHTML = '<option value="">নির্বাচন করুন</option>';
    
    if (type && categories[type]) {
        categories[type].forEach(function(cat) {
            const option = document.createElement('option');
            option.value = cat;
            option.textContent = cat;
            categorySelect.appendChild(option);
        });
    }
});

// Trigger if already selected
<?php if (!empty($_POST['transaction_type'])): ?>
document.getElementById('transactionType').dispatchEvent(new Event('change'));
<?php if (!empty($_POST['category'])): ?>
document.getElementById('categorySelect').value = '<?php echo $_POST['category']; ?>';
<?php endif; ?>
<?php endif; ?>
</script>

<?php include '../includes/footer.php'; ?>
