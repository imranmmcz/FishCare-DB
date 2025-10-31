<?php
require_once '../config/config.php';
checkUserType(['wholesaler']);

$pageTitle = 'নতুন চালান';
$userId = getUserId();
$errors = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $destination = $_POST['destination'] ?? null;
    $destination_district = $_POST['destination_district'] ?? null;
    $total_quantity = $_POST['total_quantity'] ?? null;
    $total_cost = $_POST['total_cost'] ?? null;
    $shipment_date = $_POST['shipment_date'] ?? null;

    // --- Basic Validation ---
    if (empty($destination)) $errors[] = "গন্তব্য (স্থান) আবশ্যক।";
    if (empty($destination_district)) $errors[] = "গন্তব্য (জেলা) আবশ্যক।";
    if (empty($total_quantity) || !is_numeric($total_quantity) || $total_quantity <= 0) $errors[] = "সঠিক পরিমাণ (কেজি) লিখুন।";
    if (empty($total_cost) || !is_numeric($total_cost) || $total_cost <= 0) $errors[] = "সঠিক মোট খরচ (টাকা) লিখুন।";
    if (empty($shipment_date)) $errors[] = "চালানের তারিখ আবশ্যক।";

    // --- If no errors, insert into database ---
    if (empty($errors)) {
        // Generate a unique shipment number
        $shipment_number = 'SHIP-' . time(); 
        $status = 'pending'; // Default status for new shipments

        try {
            $stmt = $db->prepare("INSERT INTO wholesaler_shipments 
                (wholesaler_id, shipment_number, destination, destination_district, total_quantity, total_cost, shipment_date, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([
                $userId,
                $shipment_number,
                $destination,
                $destination_district,
                $total_quantity,
                $total_cost,
                $shipment_date,
                $status
            ]);

            // Redirect to the list page with a success message
            header("Location: shipments.php?success=1");
            exit;

        } catch (PDOException $e) {
            // Handle database error
            $errors[] = "ডাটাবেস ত্রুটি: " . $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-plus-circle"></i> নতুন চালান তৈরি করুন</h2>
        <p class="text-muted">আপনার নতুন চালানের বিবরণ নিচে লিখুন।</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="shipments.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> চালানের তালিকায় ফিরে যান
        </a>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>ত্রুটি!</strong> অনুগ্রহ করে নিচের সমস্যাগুলো সমাধান করুন:
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">চালানের ফর্ম</h5>
            </div>
            <div class="card-body">
                <form action="add-shipment.php" method="POST">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="destination" class="form-label">গন্তব্য (স্থান)</label>
                            <input type="text" class="form-control" id="destination" name="destination" 
                                   value="<?php echo $_POST['destination'] ?? ''; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="destination_district" class="form-label">গন্তব্য (জেলা)</label>
                            <input type="text" class="form-control" id="destination_district" name="destination_district"
                                   value="<?php echo $_POST['destination_district'] ?? ''; ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="shipment_date" class="form-label">চালানের তারিখ</label>
                            <input type="date" class="form-control" id="shipment_date" name="shipment_date"
                                   value="<?php echo $_POST['shipment_date'] ?? date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="total_quantity" class="form-label">মোট পরিমাণ (কেজি)</label>
                            <input type="number" step="0.01" class="form-control" id="total_quantity" name="total_quantity" 
                                   placeholder="যেমন: 500.50" value="<?php echo $_POST['total_quantity'] ?? ''; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="total_cost" class="form-label">মোট খরচ (টাকা)</label>
                        <input type="number" step="0.01" class="form-control" id="total_cost" name="total_cost" 
                               placeholder="যেমন: 25000" value="<?php echo $_POST['total_cost'] ?? ''; ?>" required>
                    </div>
                    
                    <hr>
                    
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> চালান সংরক্ষণ করুন
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
         <div class="card bg-light">
             <div class="card-body">
                 <h5 class="card-title"><i class="fas fa-info-circle"></i> তথ্যের নোট</h5>
                 <p class="card-text">এই ফর্মে আপনি একটি নতুন চালানের প্রাথমিক তথ্য যোগ করছেন।</p>
                 <ul>
                     <li><strong>চালান নম্বর</strong> স্বয়ংক্রিয়ভাবে তৈরি হবে।</li>
                     <li><strong>স্ট্যাটাস</strong> ডিফল্ট হিসেবে 'অপেক্ষমাণ' সেট হবে।</li>
                     <li><strong>বিক্রয় ও লাভ</strong> চালানটি ডেলিভারি হওয়ার পর আপনি বিস্তারিত পাতায় গিয়ে আপডেট করতে পারবেন।</li>
                 </ul>
             </div>
         </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>