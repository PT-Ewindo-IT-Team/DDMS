<div class="modal-overlay" id="pin-modal-overlay" style="z-index: 3000;">
    <div class="modal-window" style="max-width: 450px; width: 100%; text-align: center; padding: 2rem; border-radius: 12px; background: white; display: flex; flex-direction: column; align-items: center; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);">
        
        <div style="width: 64px; height: 64px; border-radius: 50%; background: #fff5f5; border: 1px solid #fecaca; display: flex; justify-content: center; align-items: center; margin-bottom: 1.5rem;">
            <i data-lucide="shield" style="color: #ef4444; width: 28px; height: 28px;"></i>
        </div>
        
        <h2 style="font-size: 1.25rem; font-weight: 600; color: #0f172a; margin-bottom: 0.5rem; margin-top: 0;">PIN Required</h2>
        <p style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem; line-height: 1.4;">Enter your 6-digit PIN to access this Top Secret document</p>
        <p id="pin-modal-doc-code" style="font-size: 0.875rem; font-family: monospace; color: #94a3b8; letter-spacing: 1px; margin-bottom: 1.5rem;">DOC-CODE</p>
        
        <div style="display: flex; gap: 0.5rem; justify-content: center; margin-bottom: 2rem; width: 100%;">
            <input type="password" maxlength="1" class="pin-modal-box" style="width: 48px; height: 56px; font-size: 1.5rem; text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #0f172a; outline: none; transition: all 0.2s;">
            <input type="password" maxlength="1" class="pin-modal-box" style="width: 48px; height: 56px; font-size: 1.5rem; text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #0f172a; outline: none; transition: all 0.2s;">
            <input type="password" maxlength="1" class="pin-modal-box" style="width: 48px; height: 56px; font-size: 1.5rem; text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #0f172a; outline: none; transition: all 0.2s;">
            <input type="password" maxlength="1" class="pin-modal-box" style="width: 48px; height: 56px; font-size: 1.5rem; text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #0f172a; outline: none; transition: all 0.2s;">
            <input type="password" maxlength="1" class="pin-modal-box" style="width: 48px; height: 56px; font-size: 1.5rem; text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #0f172a; outline: none; transition: all 0.2s;">
            <input type="password" maxlength="1" class="pin-modal-box" style="width: 48px; height: 56px; font-size: 1.5rem; text-align: center; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; color: #0f172a; outline: none; transition: all 0.2s;">
        </div>
        
        <div style="display: flex; gap: 1rem; width: 100%;">
            <button onclick="closePinModal()" style="flex: 1; padding: 0.75rem; border: none; border-radius: 8px; background: #f1f5f9; color: #475569; font-weight: 500; font-size: 0.95rem; cursor: pointer; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">Cancel</button>
            <button onclick="verifyPinAndProceed()" style="flex: 1; padding: 0.75rem; border: none; border-radius: 8px; background: #bfdbfe; color: #1e40af; font-weight: 600; font-size: 0.95rem; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 0.5rem; transition: background 0.2s;" onmouseover="this.style.background='#93c5fd'" onmouseout="this.style.background='#bfdbfe'">
                <i data-lucide="key" style="width: 16px; height: 16px;"></i> Verify
            </button>
        </div>
    </div>
</div>

<style>
.pin-modal-box:focus {
    border-color: #3b82f6 !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
}
</style>

<script>
let _pinOnSuccess = null;

/**
 * Buka modal PIN.
 * @param {string}   docCode   Kode dokumen buat ditampilkan di modal
 * @param {Function} onSuccess Dipanggil kalau PIN terverifikasi server
 */
function openPinModal(docCode, onSuccess) {
    // Edge case: user belum set PIN → jangan buka modal, arahkan ke profil
    if (typeof currentUserHasPin !== 'undefined' && !currentUserHasPin) {
        showAlert(
            'You have not set a PIN yet. Please set your PIN on the profile page.',
            'warning',
            'PIN Not Set',
            function () { window.location.href = '/profile'; }
        );
        return;
    }

    _pinOnSuccess = onSuccess || null;
    document.getElementById('pin-modal-doc-code').textContent = docCode || '—';

    const boxes = document.querySelectorAll('.pin-modal-box');
    boxes.forEach(box => box.value = '');

    const overlay = document.getElementById('pin-modal-overlay');
    overlay.classList.add('show');

    // Ensure Lucide icons are rendered in this modal if dynamically added
    if (window.lucide) {
        lucide.createIcons();
    }

    // Focus first input after slight delay to ensure modal is visible
    setTimeout(() => {
        if(boxes[0]) boxes[0].focus();
    }, 100);
}

function closePinModal() {
    document.getElementById('pin-modal-overlay').classList.remove('show');
    _pinOnSuccess = null;
}

async function verifyPinAndProceed() {
    const boxes = document.querySelectorAll('.pin-modal-box');
    const pin = Array.from(boxes).map(b => b.value).join('');

    if (pin.length < 6) {
        if (window.showAlert) showAlert('Please enter a 6-digit PIN', 'warning', 'Incomplete PIN');
        else alert('Please enter a 6-digit PIN');
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    try {
        const res = await fetch('/pin/verify', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ pin }),
        });

        if (res.status === 429) {
            showAlert('Too many attempts. Please try again in a minute.', 'error', 'Too Many Attempts');
            boxes.forEach(box => box.value = '');
            return;
        }

        const data = await res.json();

        if (data.pin_not_set) {
            closePinModal();
            showAlert(data.message, 'warning', 'PIN Not Set',
                function () { window.location.href = '/profile'; });
            return;
        }

        if (data.valid) {
            const cb = _pinOnSuccess;
            closePinModal();
            if (typeof cb === 'function') setTimeout(cb, 120);
        } else {
            showAlert(data.message || 'Incorrect PIN', 'error', 'Verification Failed');
            boxes.forEach(box => box.value = '');
            if (boxes[0]) boxes[0].focus();
        }
    } catch (e) {
        showAlert('Failed to reach the server. Please try again.', 'error', 'Error');
    }
}

// Auto-advance PIN inputs
document.addEventListener('DOMContentLoaded', () => {
    const boxes = document.querySelectorAll('.pin-modal-box');
    boxes.forEach((box, index) => {
        box.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }
        });
        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
                boxes[index - 1].focus();
            }
        });
    });
});
</script>
