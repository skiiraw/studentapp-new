<?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
<div id="toast" style="position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background: #4a443e; color: white; padding: 12px 24px; border-radius: 50px; font-size: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 9999; animation: slideUpFade 0.5s ease;">
    Data siswa berhasil dihapus
</div>

<style>
    @keyframes slideUpFade {
        from { opacity: 0; transform: translate(-50%, 20px); }
        to { opacity: 1; transform: translate(-50%, 0); }
    }
</style>

<script>
    // Auto-hide the toast after 3 seconds
    setTimeout(() => {
        const toast = document.getElementById('toast');
        toast.style.opacity = '0';
        toast.style.transition = '0.5s';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
</script>
<?php endif; ?>