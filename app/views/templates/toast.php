<div id="toast" class="toast" style="display:none;position:fixed;bottom:30px;right:30px;min-width:250px;z-index:9999;background:#333;color:#fff;padding:16px 24px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.2);font-size:16px;">
    <span id="toast-message"></span>
</div>
<script>
function showToast(message, duration = 3500) {
    const toast = document.getElementById('toast');
    const msg = document.getElementById('toast-message');
    msg.textContent = message;
    toast.style.display = 'block';
    setTimeout(() => {
        toast.style.display = 'none';
    }, duration);
}
<?php if (isset($_SESSION['msg'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        showToast("<?= addslashes($_SESSION['msg']); ?>");
    });
<?php unset($_SESSION['msg']); endif; ?>
</script>