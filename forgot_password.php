<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px; border-radius: 12px;">
        <div class="text-center mb-4">
            <i class="fas fa-lock text-primary" style="font-size: 3rem;"></i>
            <h3 class="fw-bold mt-2">Forgot Password?</h3>
            <p class="text-muted small">Enter your email and we'll send you a link to reset your password.</p>
        </div>
        
        <form id="forgotForm">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>
            
            <button type="submit" class="btn btn-primary-custom w-100 py-2">Send Reset Link</button>
            
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none text-muted small"><i class="fas fa-arrow-left me-1"></i> Back to Login</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$('#forgotForm').on('submit', function(e) {
    e.preventDefault();
    
    let $btn = $(this).find('button[type="submit"]');
    let originalText = $btn.text();
    $btn.html('<span class="spinner-border spinner-border-sm"></span> Sending...').prop('disabled', true);

    $.ajax({
        url: 'api/auth_forgot.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(resp) {
            if(resp.status === 'success') {
                alert('Reset link sent! Please check your email inbox (and spam folder).');
                window.location.href = 'login.php';
            } else {
                alert(resp.message);
                $btn.html(originalText).prop('disabled', false);
            }
        },
        error: function() {
            alert('System Error. Please try again.');
            $btn.html(originalText).prop('disabled', false);
        }
    });
});
</script>