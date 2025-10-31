<?php
require_once '../config/config.php';
checkUserType(['wholesaler']);

$pageTitle = 'চালান';
$userId = getUserId();

// Get all shipments
$stmt = $db->prepare("SELECT * FROM wholesaler_shipments WHERE wholesaler_id = ? ORDER BY shipment_date DESC");
$stmt->execute([$userId]);
$shipments = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-truck"></i> চালান</h2>
        <p class="text-muted">আপনার সব চালানের তালিকা</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="add-shipment.php" class="btn btn-success">
            <i class="fas fa-plus"></i> নতুন চালান তৈরি করুন
        </a>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> চালান সফলভাবে তৈরি/আপডেট করা হয়েছে!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">চালান তালিকা</h5>
            </div>
            <div class="card-body">
                <?php if (count($shipments) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>চালান নম্বর</th>
                                    <th>গন্তব্য</th>
                                    <th>পরিমাণ</th>
                                    <th>খরচ</th>
                                    <th>বিক্রয়</th>
                                    <th>লাভ</th>
                                    <th>তারিখ</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($shipments as $ship): ?>
                                    <tr>
                                        <td><strong><?php echo $ship['shipment_number']; ?></strong></td>
                                        <td>
                                            <?php echo $ship['destination']; ?>
                                            <br><small class="text-muted">
                                                <?php echo $ship['destination_district']; ?>
                                            </small>
                                        </td>
                                        <td><?php echo number_format($ship['total_quantity'], 2); ?> কেজি</td>
                                        <td><?php echo formatMoney($ship['total_cost']); ?></td>
                                        <td><?php echo $ship['total_sale'] ? formatMoney($ship['total_sale']) : '-'; ?></td>
                                        <td>
                                            <?php if ($ship['profit']): ?>
                                                <span class="text-success">
                                                    <?php echo formatMoney($ship['profit']); ?>
                                                </span>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo formatDate($ship['shipment_date']); ?></td>
                                        <td>
                                            <?php
                                            $status_class = [
                                                'pending' => 'warning',
                                                'in_transit' => 'info',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            $status_text = [
                                                'pending' => 'অপেক্ষমাণ',
                                                'in_transit' => 'পথে',
                                                'delivered' => 'ডেলিভার হয়েছে',
                                                'cancelled' => 'বাতিল'
                                            ];
                                            ?>
                                            <span class="badge bg-<?php echo $status_class[$ship['status']]; ?>">
                                                <?php echo $status_text[$ship['status']]; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="shipment-details.php?id=<?php echo $ship['id']; ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> কোন চালান নেই। 
                        <a href="add-shipment.php" class="alert-link">এখনই তৈরি করুন</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
