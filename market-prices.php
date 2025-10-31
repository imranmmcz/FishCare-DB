<?php
require_once 'config/config.php';

$pageTitle = 'বাজার দর';

// Filter parameters
$division_filter = $_GET['division'] ?? '';
$district_filter = $_GET['district'] ?? '';
$fish_type_filter = $_GET['fish_type'] ?? '';

// Build query
$query = "SELECT mp.*, u.name as updated_by_name 
          FROM market_prices mp 
          LEFT JOIN users u ON mp.updated_by = u.id 
          WHERE 1=1";
$params = [];

if (!empty($division_filter)) {
    $query .= " AND mp.division = ?";
    $params[] = $division_filter;
}

if (!empty($district_filter)) {
    $query .= " AND mp.district = ?";
    $params[] = $district_filter;
}

if (!empty($fish_type_filter)) {
    $query .= " AND mp.fish_type = ?";
    $params[] = $fish_type_filter;
}

$query .= " ORDER BY mp.price_date DESC, mp.division, mp.district LIMIT 100";

$stmt = $db->prepare($query);
$stmt->execute($params);
$prices = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-chart-line"></i> বাজার দর</h2>
        <p class="text-muted">সারাদেশের মাছের বাজার দর ও মজুদ তথ্য</p>
    </div>
</div>

<!-- Filter Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-filter"></i> ফিল্টার করুন</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">বিভাগ</label>
                            <select name="division" class="form-select" id="filter_division">
                                <option value="">সব বিভাগ</option>
                                <?php foreach ($divisions as $div): ?>
                                    <option value="<?php echo $div; ?>" <?php echo $division_filter === $div ? 'selected' : ''; ?>>
                                        <?php echo $div; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">জেলা</label>
                            <select name="district" class="form-select" id="filter_district">
                                <option value="">সব জেলা</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">মাছের ধরন</label>
                            <select name="fish_type" class="form-select">
                                <option value="">সব ধরনের মাছ</option>
                                <?php foreach ($fishTypes as $type): ?>
                                    <option value="<?php echo $type; ?>" <?php echo $fish_type_filter === $type ? 'selected' : ''; ?>>
                                        <?php echo $type; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <a href="market-prices.php" class="btn btn-secondary">
                            <i class="fas fa-redo"></i> রিসেট
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> খুঁজুন
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if (isLoggedIn()): ?>
<!-- Add Price Button -->
<div class="row mb-3">
    <div class="col-12 text-end">
        <a href="add-market-price.php" class="btn btn-success">
            <i class="fas fa-plus"></i> নতুন দর যোগ করুন
        </a>
    </div>
</div>
<?php endif; ?>

<!-- Prices Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">বাজার দরের তালিকা</h5>
            </div>
            <div class="card-body">
                <?php if (count($prices) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>তারিখ</th>
                                    <th>মাছের ধরন</th>
                                    <th>সাইজ</th>
                                    <th>দর (প্রতি কেজি)</th>
                                    <th>মজুদ (কেজি)</th>
                                    <th>স্থান</th>
                                    <th>বাজার</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prices as $price): ?>
                                    <tr>
                                        <td><?php echo formatDate($price['price_date']); ?></td>
                                        <td><strong><?php echo $price['fish_type']; ?></strong></td>
                                        <td>
                                            <?php if ($price['fish_size']): ?>
                                                <span class="badge bg-info"><?php echo $price['fish_size']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                <?php echo formatMoney($price['price_per_kg']); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?php if ($price['stock_quantity']): ?>
                                                <?php echo number_format($price['stock_quantity'], 2); ?> কেজি
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo $price['division']; ?>, <?php echo $price['district']; ?>
                                            <?php if ($price['upazila']): ?>
                                                <br><small class="text-muted"><?php echo $price['upazila']; ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($price['market_name']): ?>
                                                <small><?php echo $price['market_name']; ?></small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> কোন বাজার দর পাওয়া যায়নি। ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন।
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// District dropdown based on division selection
const districts = <?php echo json_encode($districts); ?>;

document.getElementById('filter_division').addEventListener('change', function() {
    const division = this.value;
    const districtSelect = document.getElementById('filter_district');
    
    districtSelect.innerHTML = '<option value="">সব জেলা</option>';
    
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
<?php if (!empty($division_filter)): ?>
document.getElementById('filter_division').dispatchEvent(new Event('change'));
<?php if (!empty($district_filter)): ?>
document.getElementById('filter_district').value = '<?php echo $district_filter; ?>';
<?php endif; ?>
<?php endif; ?>
</script>

<?php include 'includes/footer.php'; ?>
