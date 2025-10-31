<?php
require_once 'config/config.php';
checkAuth();

$pageTitle = 'ড্যাশবোর্ড';
$userType = getUserType();
$userId = getUserId();

// Get user statistics based on type
$stats = [];

if ($userType === 'farmer') {
    // Farmer stats
    $stmt = $db->prepare("SELECT COUNT(*) as total_ponds FROM ponds WHERE farmer_id = ? AND status = 'active'");
    $stmt->execute([$userId]);
    $stats['total_ponds'] = $stmt->fetch()['total_ponds'];
    
    $stmt = $db->prepare("SELECT SUM(amount) as total_income FROM pond_transactions pt 
                          JOIN ponds p ON pt.pond_id = p.id 
                          WHERE p.farmer_id = ? AND pt.transaction_type = 'income'");
    $stmt->execute([$userId]);
    $stats['total_income'] = $stmt->fetch()['total_income'] ?? 0;
    
    $stmt = $db->prepare("SELECT SUM(amount) as total_expense FROM pond_transactions pt 
                          JOIN ponds p ON pt.pond_id = p.id 
                          WHERE p.farmer_id = ? AND pt.transaction_type = 'expense'");
    $stmt->execute([$userId]);
    $stats['total_expense'] = $stmt->fetch()['total_expense'] ?? 0;
    
    $stats['net_profit'] = $stats['total_income'] - $stats['total_expense'];
    
} elseif ($userType === 'seller') {
    // Seller stats
    $stmt = $db->prepare("SELECT SUM(sale_price) as total_sales FROM seller_sales WHERE seller_id = ?");
    $stmt->execute([$userId]);
    $stats['total_sales'] = $stmt->fetch()['total_sales'] ?? 0;
    
    $stmt = $db->prepare("SELECT SUM(purchase_price) as total_purchases FROM seller_purchases WHERE seller_id = ?");
    $stmt->execute([$userId]);
    $stats['total_purchases'] = $stmt->fetch()['total_purchases'] ?? 0;
    
    $stmt = $db->prepare("SELECT SUM(profit) as total_profit FROM seller_sales WHERE seller_id = ?");
    $stmt->execute([$userId]);
    $stats['total_profit'] = $stmt->fetch()['total_profit'] ?? 0;
    
    // Today's sales
    $stmt = $db->prepare("SELECT SUM(sale_price) as today_sales FROM seller_sales 
                          WHERE seller_id = ? AND sale_date = CURDATE()");
    $stmt->execute([$userId]);
    $stats['today_sales'] = $stmt->fetch()['today_sales'] ?? 0;
    
} elseif ($userType === 'wholesaler') {
    // Wholesaler stats
    $stmt = $db->prepare("SELECT COUNT(*) as total_shipments FROM wholesaler_shipments WHERE wholesaler_id = ?");
    $stmt->execute([$userId]);
    $stats['total_shipments'] = $stmt->fetch()['total_shipments'];
    
    $stmt = $db->prepare("SELECT SUM(total_sale) as total_sales FROM wholesaler_shipments 
                          WHERE wholesaler_id = ? AND status = 'delivered'");
    $stmt->execute([$userId]);
    $stats['total_sales'] = $stmt->fetch()['total_sales'] ?? 0;
    
    $stmt = $db->prepare("SELECT SUM(profit) as total_profit FROM wholesaler_shipments 
                          WHERE wholesaler_id = ? AND status = 'delivered'");
    $stmt->execute([$userId]);
    $stats['total_profit'] = $stmt->fetch()['total_profit'] ?? 0;
    
    // Pending shipments
    $stmt = $db->prepare("SELECT COUNT(*) as pending_shipments FROM wholesaler_shipments 
                          WHERE wholesaler_id = ? AND status IN ('pending', 'in_transit')");
    $stmt->execute([$userId]);
    $stats['pending_shipments'] = $stmt->fetch()['pending_shipments'];
}

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-3">
            <i class="fas fa-tachometer-alt"></i> 
            স্বাগতম, <?php echo getUserName(); ?>!
        </h2>
        <p class="text-muted">
            আপনার অ্যাকাউন্ট টাইপ: 
            <?php if ($userType === 'farmer'): ?>
                <span class="badge badge-farmer">চাষী</span>
            <?php elseif ($userType === 'seller'): ?>
                <span class="badge badge-seller">বিক্রেতা</span>
            <?php elseif ($userType === 'wholesaler'): ?>
                <span class="badge badge-wholesaler">পাইকার</span>
            <?php endif; ?>
        </p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php if ($userType === 'farmer'): ?>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট পুকুর</h6>
                    <h3 class="mb-0"><?php echo $stats['total_ponds']; ?>টি</h3>
                    <small class="text-success"><i class="fas fa-water"></i> সক্রিয়</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট আয়</h6>
                    <h3 class="mb-0"><?php echo formatMoney($stats['total_income']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট ব্যয়</h6>
                    <h3 class="mb-0"><?php echo formatMoney($stats['total_expense']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">নিট লাভ</h6>
                    <h3 class="mb-0 <?php echo $stats['net_profit'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                        <?php echo formatMoney($stats['net_profit']); ?>
                    </h3>
                </div>
            </div>
        </div>
    <?php elseif ($userType === 'seller'): ?>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট বিক্রয়</h6>
                    <h3 class="mb-0"><?php echo formatMoney($stats['total_sales']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট ক্রয়</h6>
                    <h3 class="mb-0"><?php echo formatMoney($stats['total_purchases']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট লাভ</h6>
                    <h3 class="mb-0 text-success"><?php echo formatMoney($stats['total_profit']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">আজকের বিক্রয়</h6>
                    <h3 class="mb-0"><?php echo formatMoney($stats['today_sales']); ?></h3>
                    <small class="text-info"><i class="fas fa-calendar-day"></i> আজ</small>
                </div>
            </div>
        </div>
    <?php elseif ($userType === 'wholesaler'): ?>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট চালান</h6>
                    <h3 class="mb-0"><?php echo $stats['total_shipments']; ?>টি</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট বিক্রয়</h6>
                    <h3 class="mb-0"><?php echo formatMoney($stats['total_sales']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">মোট লাভ</h6>
                    <h3 class="mb-0 text-success"><?php echo formatMoney($stats['total_profit']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <h6 class="text-muted mb-2">পেন্ডিং চালান</h6>
                    <h3 class="mb-0"><?php echo $stats['pending_shipments']; ?>টি</h3>
                    <small class="text-warning"><i class="fas fa-clock"></i> অপেক্ষমাণ</small>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt"></i> দ্রুত অ্যাকশন</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if ($userType === 'farmer'): ?>
                        <div class="col-md-3 mb-3">
                            <a href="farmer/add-pond.php" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i> নতুন পুকুর যোগ করুন
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="farmer/add-transaction.php" class="btn btn-primary w-100">
                                <i class="fas fa-money-bill"></i> লেনদেন যোগ করুন
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="farmer/ponds.php" class="btn btn-info w-100">
                                <i class="fas fa-water"></i> আমার পুকুর দেখুন
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="farmer/reports.php" class="btn btn-warning w-100">
                                <i class="fas fa-chart-bar"></i> রিপোর্ট দেখুন
                            </a>
                        </div>
                    <?php elseif ($userType === 'seller'): ?>
                        <div class="col-md-3 mb-3">
                            <a href="seller/add-purchase.php" class="btn btn-success w-100">
                                <i class="fas fa-shopping-cart"></i> ক্রয় যোগ করুন
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="seller/add-sale.php" class="btn btn-primary w-100">
                                <i class="fas fa-dollar-sign"></i> বিক্রয় যোগ করুন
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="seller/transactions.php" class="btn btn-info w-100">
                                <i class="fas fa-list"></i> লেনদেন দেখুন
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="seller/reports.php" class="btn btn-warning w-100">
                                <i class="fas fa-chart-line"></i> রিপোর্ট দেখুন
                            </a>
                        </div>
                    <?php elseif ($userType === 'wholesaler'): ?>
                        <div class="col-md-4 mb-3">
                            <a href="wholesaler/add-shipment.php" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i> নতুন চালান তৈরি করুন
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="wholesaler/shipments.php" class="btn btn-primary w-100">
                                <i class="fas fa-truck"></i> সব চালান দেখুন
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="wholesaler/reports.php" class="btn btn-warning w-100">
                                <i class="fas fa-chart-pie"></i> রিপোর্ট দেখুন
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Market Prices -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> বাজার দর</h5>
            </div>
            <div class="card-body">
                <p class="mb-3">আপনার এলাকার সর্বশেষ বাজার দর দেখুন</p>
                <a href="market-prices.php" class="btn btn-primary">
                    <i class="fas fa-chart-line"></i> বাজার দর দেখুন
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
