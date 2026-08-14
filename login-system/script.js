// ============================================
// FILE: script.js
// FUNGSI: Interaksi di sisi client
// ============================================

// Toggle password (lihat/sembunyikan)
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}

// Saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const btn = this.querySelector('.btn-login');
            const btnText = btn.querySelector('.btn-text');
            const btnLoader = btn.querySelector('.btn-loader');
            
            // Validasi username
            if (username.value.trim().length < 3) {
                e.preventDefault();
                alert('Username minimal 3 karakter!');
                username.focus();
                return false;
            }
            
            // Validasi password
            if (password.value.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                password.focus();
                return false;
            }
            
            // Loading state
            btnText.textContent = 'Memproses...';
            btnLoader.style.display = 'inline';
            btn.disabled = true;
        });
    }
    
    // Auto-hide error saat user mengetik
    document.querySelectorAll('.input-group input').forEach(input => {
        input.addEventListener('input', function() {
            const error = document.querySelector('.error-message');
            if (error) {
                error.classList.remove('show');
            }
        });
    });
});

// Support tombol Enter untuk submit
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const active = document.activeElement;
        if (active && active.closest('.input-group')) {
            const form = active.closest('form');
            if (form) {
                form.dispatchEvent(new Event('submit'));
            }
        }
    }
});