<?php
require_once '../config/config.php';
checkUserType(['seller']);

$pageTitle = 'লেনদেন';
$userId = getUserId();

// Filter by date range
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Get purchases
$stmt = $db->prepare("SELECT * FROM seller_purchases WHERE seller_id = ? AND purchase_date BETWEEN ? AND ? ORDER BY purchase_date DESC");
$stmt->execute([$userId, $start_date, $end_date]);
$purchases = $stmt->fetchAll();

// Get sales
$stmt = $db->prepare("SELECT * FROM seller_sales WHERE seller_id = ? AND sale_date BETWEEN ? AND ? ORDER BY sale_date DESC");
$stmt->execute([$userId, $start_date, $end_date]);
$sales = $stmt->fetchAll();

// Calculate totals
$total_purchases = array_sum(array_column($purchases, 'purchase_price'));
$total_sales = array_sum(array_column($sales, 'sale_price'));
$total_profit = array_sum(array_column($sales, 'profit'));

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-exchange-alt"></i> লেনদেন</h2>
        <p class="text-muted">আপনার সব ক্রয়-বিক্রয় তথ্য</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="add-purchase.php" class="btn btn-success me-2">
            <i class="fas fa-shopping-cart"></i> ক্রয়
        </a>
        <a href="add-sale.php" class="btn btn-primary">
            <i class="fas fa-dollar-sign"></i> বিক্রয়
        </a>
    </div>
</div>

<!-- Filter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">শুরুর তারিখ</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">শেষ তারিখ</label>
                        <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> খুঁজুন
                        </button>
                        <a href="transactions.php" class="btn btn-secondary">রিসেট</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">মোট ক্রয়</h6>
                <h3 class="text-danger"><?php echo formatMoney($total_purchases); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">মোট বিক্রয়</h6>
                <h3 class="text-success"><?php echo formatMoney($total_sales); ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">মোট লাভ</h6>
                <h3 class="text-primary"><?php echo formatMoney($total_profit); ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Purchases Table -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> ক্রয় তালিকা</h5>
            </div>
            <div class="card-body">
                <?php if (count($purchases) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>তারিখ</th>
                                    <th>সরবরাহকারী</th>
                                    <th>মাছের ধরন</th>
                                    <th>পরিমাণ</th>
                                    <th>দর/কেজি</th>
                                    <th>মোট</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($purchases as $p): ?>
                                    <tr>
                                        <td><?php echo formatDate($p['purchase_date']); ?></td>
                                        <td><?php echo $p['supplier_name'] ?: '-'; ?></td>
                                        <td><?php echo $p['fish_type']; ?></td>
                                        <td><?php echo number_format($p['quantity'], 2); ?> কেজি</td>
                                        <td><?php echo formatMoney($p['price_per_kg']); ?></td>
                                        <td><strong><?php echo formatMoney($p['purchase_price']); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">কোন ক্রয় পাওয়া যায়নি।</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Sales Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-dollar-sign"></i> বিক্রয় তালিকা</h5>
            </div>
            <div class="card-body">
                <?php if (count($sales) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>তারিখ</th>
                                    <th>ক্রেতা</th>
                                    <th>মাছের ধরন</th>
                                    <th>পরিমাণ</th>
                                    <th>দর/কেজি</th>
                                    <th>মোট</th>
                                    <th>লাভ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sales as $s): ?>
                                    <tr>
                                        <td><?php echo formatDate($s['sale_date']); ?></td>
                                        <td><?php echo $s['customer_name'] ?: '-'; ?></td>
                                        <td><?php echo $s['fish_type']; ?></td>
                                        <td><?php echo number_format($s['quantity'], 2); ?> কেজি</td>
                                        <td><?php echo formatMoney($s['price_per_kg']); ?></td>
                                        <td><strong><?php echo formatMoney($s['sale_price']); ?></strong></td>
                                        <td class="text-success"><strong><?php echo formatMoney($s['profit'] ?? 0); ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">কোন বিক্রয় পাওয়া যায়নি।</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
