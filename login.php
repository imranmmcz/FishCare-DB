<?php
require_once 'config/config.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'ইমেইল এবং পাসওয়ার্ড প্রয়োজন';
    } else {
        try {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['user_division'] = $user['division'];
                $_SESSION['user_district'] = $user['district'];
                
                redirect('dashboard.php');
            } else {
                $error = 'ভুল ইমেইল বা পাসওয়ার্ড';
            }
        } catch (PDOException $e) {
            $error = 'লগইন করতে সমস্যা হয়েছে। দয়া করে আবার চেষ্টা করুন।';
            error_log($e->getMessage());
        }
    }
}

$pageTitle = 'লগইন';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header text-center">
                <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> লগইন করুন</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> নিবন্ধন সফল হয়েছে! এখন লগইন করুন।
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">ইমেইল</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required 
                                   placeholder="আপনার ইমেইল লিখুন" value="<?php echo $_POST['email'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">পাসওয়ার্ড</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control" required 
                                   placeholder="পাসওয়ার্ড লিখুন">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt"></i> লগইন করুন
                    </button>
                </form>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-0">নতুন ইউজার?</p>
                    <a href="register.php" class="btn btn-outline-success">
                        <i class="fas fa-user-plus"></i> নিবন্ধন করুন
                    </a>
                </div>
                
                <!-- Demo Login Info -->
                <div class="mt-4 p-3 bg-light rounded">
                    <small class="text-muted">
                        <strong>ডেমো লগইন:</strong><br>
                        ইমেইল: admin@fishcare.com<br>
                        পাসওয়ার্ড: password
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
