<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px; border-radius: 12px;">
        <h3 class="text-center mb-4 fw-bold text-primary">Login</h3>
        
        <form id="loginForm">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                <small style="float: right;"><a href="forgot_password.php">Forget Password</a></small>
            </div>
            <br>
            <button type="submit" class="btn btn-primary-custom w-100 py-2">Login</button>
            <div class="text-center mt-3">
                <small>Don't have an account? <a href="register.php">Register here</a></small>
            </div>
        </form>
    </div>
</div>

<!-- 1. Footer loads jQuery -->
<?php include 'includes/footer.php'; ?>

<!-- 2. Script runs AFTER jQuery -->
<script>
$('#loginForm').on('submit', function(e) {
    e.preventDefault();
    
    // UI Feedback
    let $btn = $(this).find('button[type="submit"]');
    let originalText = $btn.text();
    $btn.html('<span class="spinner-border spinner-border-sm"></span> Verifying...').prop('disabled', true);

    $.ajax({
        url: 'api/auth_login.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(resp) {
            if(resp.status === 'otp_sent') {
                // Success: Redirect to verify page
                window.location.href = 'verify_otp.php?email=' + encodeURIComponent(resp.email);
            } else {
                // Failed: Show error
                alert(resp.message);
                $btn.html(originalText).prop('disabled', false);
            }
        },
        error: function(xhr, status, error) {
            console.log(xhr.responseText); // Check console for detailed PHP errors
            alert("System Error. Check console for details.");
            $btn.html(originalText).prop('disabled', false);
        }
    });
});
</script>