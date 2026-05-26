/* ================================================
   register.js  —  Perpustakaan Register Page
   ================================================ */

document.addEventListener('DOMContentLoaded', function () {

    /* --------------------------------------------------
       1. Toggle Password Visibility
    -------------------------------------------------- */
    const toggleBtns = document.querySelectorAll('.toggle-password');

    toggleBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input    = document.getElementById(targetId);

            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';

            // Swap icon between eye-open and eye-off
            const svg = this.querySelector('svg');
            if (isHidden) {
                svg.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8
                             a18.45 18.45 0 0 1 5.06-5.94"/>
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8
                             a18.5 18.5 0 0 1-2.16 3.19"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                `;
            } else {
                svg.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        });
    });


    /* --------------------------------------------------
       2. Live Input Validation (on blur)
    -------------------------------------------------- */
    const nameInput    = document.getElementById('name');
    const emailInput   = document.getElementById('email');
    const passInput    = document.getElementById('password');
    const addressInput = document.getElementById('address');

    function showError(input, message) {
        clearError(input);
        const group = input.closest('.input-group');
        input.style.borderBottomColor = '#b91c1c';
        const msg = document.createElement('span');
        msg.className = 'field-error';
        msg.style.cssText = 'display:block;font-size:11px;color:#b91c1c;margin-top:4px;padding-left:4px;';
        msg.textContent = message;
        group.appendChild(msg);
    }

    function clearError(input) {
        const group = input.closest('.input-group');
        const existing = group.querySelector('.field-error');
        if (existing) existing.remove();
        input.style.borderBottomColor = '';
    }

    function showSuccess(input) {
        clearError(input);
        input.style.borderBottomColor = '#3a7d44';
    }

    if (nameInput) {
        nameInput.addEventListener('blur', function () {
            if (this.value.trim().length < 3) {
                showError(this, 'Nama lengkap minimal 3 karakter.');
            } else {
                showSuccess(this);
            }
        });
        nameInput.addEventListener('input', function () { clearError(this); });
    }

    if (emailInput) {
        emailInput.addEventListener('blur', function () {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!re.test(this.value.trim())) {
                showError(this, 'Masukkan alamat email yang valid.');
            } else {
                showSuccess(this);
            }
        });
        emailInput.addEventListener('input', function () { clearError(this); });
    }

    if (passInput) {
        passInput.addEventListener('blur', function () {
            if (this.value.length < 8) {
                showError(this, 'Password minimal 8 karakter.');
            } else {
                showSuccess(this);
            }
        });
        passInput.addEventListener('input', function () { clearError(this); });
    }

    if (addressInput) {
        addressInput.addEventListener('blur', function () {
            if (this.value.trim().length < 5) {
                showError(this, 'Alamat terlalu pendek.');
            } else {
                showSuccess(this);
            }
        });
        addressInput.addEventListener('input', function () { clearError(this); });
    }


    /* --------------------------------------------------
       3. Submit — Loading State
    -------------------------------------------------- */
    const form      = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    const btnText   = submitBtn ? submitBtn.querySelector('.btn-text')   : null;
    const btnLoader = submitBtn ? submitBtn.querySelector('.btn-loader') : null;

    if (form) {
        form.addEventListener('submit', function (e) {
            // Basic client-side guard before letting Laravel handle it
            let hasError = false;

            [nameInput, emailInput, passInput, addressInput].forEach(function (input) {
                if (input && !input.value.trim()) {
                    showError(input, 'Field ini wajib diisi.');
                    hasError = true;
                }
            });

            if (hasError) {
                e.preventDefault();
                return;
            }

            // Show loading state
            if (submitBtn && btnText && btnLoader) {
                submitBtn.disabled      = true;
                btnText.style.display   = 'none';
                btnLoader.style.display = 'flex';
            }
        });
    }


    /* --------------------------------------------------
       4. Auto-dismiss server-side alert after 5 s
    -------------------------------------------------- */
    const alertBox = document.querySelector('.alert-error');
    if (alertBox) {
        setTimeout(function () {
            alertBox.style.transition = 'opacity 0.4s ease';
            alertBox.style.opacity    = '0';
            setTimeout(function () { alertBox.remove(); }, 400);
        }, 5000);
    }


    /* --------------------------------------------------
       5. Input focus — subtle background tint
    -------------------------------------------------- */
    const allInputs = document.querySelectorAll('.input-group input');

    allInputs.forEach(function (input) {
        input.addEventListener('focus', function () {
            this.closest('.input-group').style.transition = 'background 0.2s';
        });
    });

});