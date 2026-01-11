<?php 
include 'includes/header.php'; 

$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';

if (empty($token) || empty($email)) {
    die("<div class='container py-5 text-center'><h3>Invalid Link</h3><p>Missing token or email.</p><a href='login.php'>Go Home</a></div>");
}
?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px; border-radius: 12px;">
        <h3 class="text-center mb-4 fw-bold text-primary">Set New Password</h3>
        
        <form id="resetForm">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min 8 chars" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Re-type password" required>
            </div>
            
            <button type="submit" class="btn btn-success w-100 py-2">Update Password</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
$('#resetForm').on('submit', function(e) {
    e.preventDefault();
    
    // Simple Client validation
    let p1 = $('input[name="password"]').val();
    let p2 = $('input[name="confirm_password"]').val();

    if(p1.length < 8) {
        alert("Password must be at least 8 characters.");
        return;
    }
    if(p1 !== p2) {
        alert("Passwords do not match.");
        return;
    }

    let $btn = $(this).find('button[type="submit"]');
    $btn.html('Updating...').prop('disabled', true);

    $.ajax({
        url: 'api/auth_reset.php',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(resp) {
            if(resp.status === 'success') {
                alert('Password updated successfully! You can now login.');
                window.location.href = 'login.php';
            } else {
                alert(resp.message);
                $btn.html('Update Password').prop('disabled', false);
            }
        },
        error: function() {
            alert('System Error.');
            $btn.html('Update Password').prop('disabled', false);
        }
    });
});
</script>