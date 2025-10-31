<?php
require_once '../config/config.php';
checkUserType(['farmer']);

$pageTitle = 'আমার পুকুর';
$userId = getUserId();

// Get all ponds
$stmt = $db->prepare("SELECT * FROM ponds WHERE farmer_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$ponds = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-water"></i> আমার পুকুর</h2>
        <p class="text-muted">আপনার সব পুকুরের তালিকা ও বিস্তারিত তথ্য</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="add-pond.php" class="btn btn-success">
            <i class="fas fa-plus"></i> নতুন পুকুর যোগ করুন
        </a>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> পুকুর সফলভাবে যোগ/আপডেট করা হয়েছে!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <i class="fas fa-trash"></i> পুকুর মুছে ফেলা হয়েছে।
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <?php if (count($ponds) > 0): ?>
        <?php foreach ($ponds as $pond): ?>
            <?php
            // Get pond statistics
            $stmt = $db->prepare("SELECT 
                                    SUM(CASE WHEN transaction_type = 'income' THEN amount ELSE 0 END) as total_income,
                                    SUM(CASE WHEN transaction_type = 'expense' THEN amount ELSE 0 END) as total_expense
                                  FROM pond_transactions WHERE pond_id = ?");
            $stmt->execute([$pond['id']]);
            $stats = $stmt->fetch();
            $net_profit = ($stats['total_income'] ?? 0) - ($stats['total_expense'] ?? 0);
            ?>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-water text-primary"></i> <?php echo $pond['pond_name']; ?>
                            </h5>
                            <span class="badge <?php echo $pond['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                <?php echo $pond['status'] === 'active' ? 'সক্রিয়' : ($pond['status'] === 'harvested' ? 'সংগ্রহ সম্পন্ন' : 'নিষ্ক্রিয়'); ?>
                            </span>
                        </div>
                        
                        <div class="mb-3">
                            <p class="mb-1"><strong>আকার:</strong> <?php echo $pond['pond_size']; ?> শতাংশ/বিঘা</p>
                            <p class="mb-1"><strong>মাছের ধরন:</strong> <?php echo $pond['fish_type']; ?></p>
                            <p class="mb-1"><strong>মজুদ তারিখ:</strong> <?php echo formatDate($pond['stocking_date']); ?></p>
                            <?php if ($pond['expected_harvest_date']): ?>
                                <p class="mb-1"><strong>সংগ্রহের তারিখ:</strong> <?php echo formatDate($pond['expected_harvest_date']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <hr>
                        
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <small class="text-muted">আয়</small>
                                <p class="mb-0 fw-bold text-success">
                                    <?php echo formatMoney($stats['total_income'] ?? 0); ?>
                                </p>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">ব্যয়</small>
                                <p class="mb-0 fw-bold text-danger">
                                    <?php echo formatMoney($stats['total_expense'] ?? 0); ?>
                                </p>
                            </div>
                            <div class="col-4">
                                <small class="text-muted">নিট</small>
                                <p class="mb-0 fw-bold <?php echo $net_profit >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo formatMoney($net_profit); ?>
                                </p>
                            </div>
                        </div>
                        
                        <div class="btn-group w-100" role="group">
                            <a href="pond-details.php?id=<?php echo $pond['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> বিস্তারিত
                            </a>
                            <a href="add-transaction.php?pond_id=<?php echo $pond['id']; ?>" class="btn btn-sm btn-success">
                                <i class="fas fa-plus"></i> লেনদেন
                            </a>
                            <a href="edit-pond.php?id=<?php echo $pond['id']; ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> সম্পাদনা
                            </a>
                            <a href="delete-pond.php?id=<?php echo $pond['id']; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirmDelete('আপনি কি এই পুকুরটি মুছে ফেলতে চান?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> আপনার কোন পুকুর নেই। 
                <a href="add-pond.php" class="alert-link">এখনই যোগ করুন</a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
