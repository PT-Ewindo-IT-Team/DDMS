<!-- Custom Alerts Component (HTML, CSS, JS) -->

<!-- CSS Styles for Custom Alert, Confirm, and Toast Dialogs -->
<style>
    /* Overlay for modal dialog */
    .custom-alert-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background-color: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.2s ease-in-out;
    }
    .custom-alert-overlay.show {
        opacity: 1;
        pointer-events: auto;
    }

    /* Custom alert box modal content */
    .custom-alert-box {
        background-color: #ffffff;
        border-radius: 12px;
        width: 100%;
        max-width: 420px;
        padding: 1.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border: 1px solid #e2e8f0;
        transform: scale(0.9);
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .custom-alert-overlay.show .custom-alert-box {
        transform: scale(1);
    }

    .custom-alert-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.875rem;
    }

    /* Icons containers depending on type */
    .custom-alert-icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .custom-alert-icon-wrapper.info {
        background-color: #eff6ff;
        color: #3b82f6;
    }
    .custom-alert-icon-wrapper.success {
        background-color: #ecfdf5;
        color: #10b981;
    }
    .custom-alert-icon-wrapper.warning {
        background-color: #fffbeb;
        color: #f59e0b;
    }
    .custom-alert-icon-wrapper.error {
        background-color: #fef2f2;
        color: #ef4444;
    }

    .custom-alert-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }

    .custom-alert-message {
        font-size: 0.9rem;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 1.5rem;
        word-break: break-word;
    }

    .custom-alert-actions {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    .custom-alert-btn {
        padding: 0.5rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        font-family: inherit;
    }
    
    .custom-alert-btn:focus {
        outline: none;
    }

    .custom-alert-btn.primary {
        background-color: #3b82f6;
        color: #ffffff;
    }
    .custom-alert-btn.primary:hover {
        background-color: #2563eb;
        box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.2);
    }
    .custom-alert-btn.primary.danger-btn {
        background-color: #ef4444;
    }
    .custom-alert-btn.primary.danger-btn:hover {
        background-color: #dc2626;
        box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);
    }

    .custom-alert-btn.secondary {
        background-color: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .custom-alert-btn.secondary:hover {
        background-color: #f1f5f9;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    /* Toast system styles */
    .toast-container {
        position: fixed;
        top: 1.5rem;
        right: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        z-index: 100000;
        max-width: 360px;
        width: calc(100% - 3rem);
        pointer-events: none;
    }

    .toast-card {
        background-color: #ffffff;
        border-left: 4px solid #3b82f6;
        border-radius: 8px;
        padding: 0.875rem 1rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
        border-top: 1px solid #f1f5f9;
        border-right: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        transform: translateY(-20px) scale(0.95);
        opacity: 0;
        pointer-events: auto;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .toast-card.show {
        transform: translateY(0) scale(1);
        opacity: 1;
    }
    .toast-card.success {
        border-left-color: #10b981;
    }
    .toast-card.warning {
        border-left-color: #f59e0b;
    }
    .toast-card.error {
        border-left-color: #ef4444;
    }
    .toast-card.info {
        border-left-color: #3b82f6;
    }

    .toast-icon-wrapper {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }
    .toast-icon-wrapper.success { color: #10b981; }
    .toast-icon-wrapper.info { color: #3b82f6; }
    .toast-icon-wrapper.warning { color: #f59e0b; }
    .toast-icon-wrapper.error { color: #ef4444; }

    .toast-content {
        flex-grow: 1;
    }
    .toast-title {
        font-size: 0.85rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 0.125rem 0;
    }
    .toast-msg {
        font-size: 0.8rem;
        color: #64748b;
        line-height: 1.4;
        margin: 0;
        word-break: break-word;
    }

    .toast-close-btn {
        background: none;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
        transition: color 0.2s;
    }
    .toast-close-btn:hover {
        color: #475569;
    }

    /* Access Restricted Modal Specific Styles */
    .restricted-box {
        text-align: center;
        max-width: 380px;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 2.25rem 1.75rem;
    }
    .restricted-icon-wrapper {
        color: #f59e0b;
        background-color: #fffbeb;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        border: 1.5px solid #fef3c7;
    }
    .restricted-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 0.5rem;
        margin-top: 0;
    }
    .restricted-subtitle {
        font-size: 0.875rem;
        color: #64748b;
        margin-bottom: 1.25rem;
        line-height: 1.5;
        margin-top: 0;
    }
    .restricted-badge-row {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
    }
    .restricted-doc-number {
        font-size: 0.875rem;
        font-weight: 600;
        color: #64748b;
    }
    
    .restricted-box .status-pill.conf-badge {
        background-color: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .restricted-box .status-pill.conf-badge i {
        display: inline-flex;
        align-items: center;
    }
    
    .restricted-footer-text {
        font-size: 0.8rem;
        color: #94a3b8;
        line-height: 1.5;
        margin-bottom: 1.75rem;
        margin-top: 0;
    }
    .restricted-btn {
        width: 100%;
        padding: 0.75rem;
        background-color: #eff6ff;
        color: #3b82f6;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
    }
    .restricted-btn:hover {
        background-color: #dbeafe;
        color: #2563eb;
    }
    .restricted-actions {
        width: 100%;
    }

    /* Top Secret badge inside restricted modal */
    .restricted-box .status-pill.ts-badge {
        background-color: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        padding: 0.25rem 0.625rem;
        font-size: 0.75rem;
        font-weight: 500;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    .restricted-box .status-pill.ts-badge i {
        display: inline-flex;
        align-items: center;
    }

    /* PIN Required Modal */
    .pin-card {
        background: #ffffff;
        border-radius: 16px;
        width: 380px;
        max-width: 95vw;
        overflow: hidden;
        box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.15), 0 8px 16px -4px rgba(0, 0, 0, 0.08);
        transform: scale(0.9);
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .custom-alert-overlay.show .pin-card {
        transform: scale(1);
    }
    .pin-card-header {
        background: #ffffff;
        padding: 2.25rem 1.5rem 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid #f1f5f9;
    }
    .pin-icon-ring {
        width: 68px;
        height: 68px;
        background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        border: 2px solid #fecaca;
    }
    .pin-card-body {
        padding: 1.75rem 1.75rem 1.75rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .pin-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 0.5rem 0;
    }
    .pin-subtitle {
        font-size: 0.875rem;
        color: #3b82f6;
        line-height: 1.6;
        margin: 0 0 1.5rem 0;
        font-weight: 500;
    }
    .pin-inputs-row {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        justify-content: center;
    }
    .pin-digit-input {
        width: 46px;
        height: 54px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background-color: #ffffff;
        text-align: center;
        font-size: 1.4rem;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s, background-color 0.15s;
        font-family: inherit;
        caret-color: transparent;
    }
    .pin-digit-input:focus {
        border-color: #3b82f6;
        background-color: #eff6ff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
    }
    .pin-error-msg {
        font-size: 0.8rem;
        color: #ef4444;
        margin: 0 0 0.25rem;
        font-weight: 500;
    }
    .pin-actions {
        display: flex;
        gap: 0.75rem;
        width: 100%;
        margin-top: 1rem;
    }
    .pin-btn-cancel {
        flex: 1;
        padding: 0.75rem 1rem;
        background-color: #f1f5f9;
        color: #475569;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
    }
    .pin-btn-cancel:hover {
        background-color: #e2e8f0;
        color: #334155;
    }
    .pin-btn-verify {
        flex: 1;
        padding: 0.75rem 1rem;
        background-color: #3b82f6;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s ease;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
    }
    .pin-btn-verify:hover {
        background-color: #2563eb;
    }
    @keyframes pinShake {
        0%, 100% { transform: translateX(0); }
        20%  { transform: translateX(-8px); }
        40%  { transform: translateX(8px); }
        60%  { transform: translateX(-5px); }
        80%  { transform: translateX(5px); }
    }
    .pin-inputs-row.shake {
        animation: pinShake 0.45s ease;
    }
</style>

<!-- HTML Structure for Custom Dialog Modal -->
<div id="custom-alert-modal" class="custom-alert-overlay">
    <div class="custom-alert-box">
        <div class="custom-alert-header">
            <div id="custom-alert-icon-container" class="custom-alert-icon-wrapper info">
                <!-- SVG Icon will be inserted by JS -->
            </div>
            <h3 id="custom-alert-title" class="custom-alert-title">System Notification</h3>
        </div>
        <div id="custom-alert-message" class="custom-alert-message">
            Something happened.
        </div>
        <div class="custom-alert-actions">
            <button id="custom-alert-cancel-btn" class="custom-alert-btn secondary" style="display: none;">Cancel</button>
            <button id="custom-alert-confirm-btn" class="custom-alert-btn primary">OK</button>
        </div>
    </div>
</div>

<!-- HTML Structure for Access Restricted Modal -->
<div id="restricted-alert-modal" class="custom-alert-overlay">
    <div class="custom-alert-box restricted-box">
        <div class="restricted-icon-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
        </div>
        <h3 class="restricted-title">Access Restricted</h3>
        <p class="restricted-subtitle">You do not have permission to view this document.</p>
        
        <div class="restricted-badge-row">
            <span id="restricted-doc-number" class="restricted-doc-number">IT-290626-0002</span>
            <span id="restricted-doc-badge" class="status-pill conf-badge">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                Confidential
            </span>
        </div>
        
        <p class="restricted-footer-text">Contact the document creator or an administrator to request access.</p>
        
        <div class="restricted-actions">
            <button id="restricted-close-btn" class="restricted-btn">Understood</button>
        </div>
    </div>
</div>

<!-- HTML Structure for PIN Required Modal -->
<div id="pin-modal" class="custom-alert-overlay">
    <div class="pin-card">
        <!-- Header banner with icon -->
        <div class="pin-card-header">
            <div class="pin-icon-ring">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
            </div>
        </div>
        <!-- Body -->
        <div class="pin-card-body">
            <h3 class="pin-title">PIN Required</h3>
            <p class="pin-subtitle">Enter your 6-digit PIN to access this Top Secret document</p>
            <div class="pin-inputs-row" id="pin-inputs-row">
                <input class="pin-digit-input" type="password" maxlength="1" inputmode="numeric" autocomplete="new-password">
                <input class="pin-digit-input" type="password" maxlength="1" inputmode="numeric" autocomplete="new-password">
                <input class="pin-digit-input" type="password" maxlength="1" inputmode="numeric" autocomplete="new-password">
                <input class="pin-digit-input" type="password" maxlength="1" inputmode="numeric" autocomplete="new-password">
                <input class="pin-digit-input" type="password" maxlength="1" inputmode="numeric" autocomplete="new-password">
                <input class="pin-digit-input" type="password" maxlength="1" inputmode="numeric" autocomplete="new-password">
            </div>
            <p id="pin-error-msg" class="pin-error-msg" style="display:none;">Incorrect PIN. Please try again.</p>
            <div class="pin-actions">
                <button id="pin-cancel-btn" class="pin-btn-cancel">Cancel</button>
                <button id="pin-verify-btn" class="pin-btn-verify">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <polyline points="9 11 12 14 22 4"></polyline>
                    </svg>
                    Verify
                </button>
            </div>
        </div>
    </div>
</div>

<!-- HTML Structure for Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- JavaScript Logic for Custom Alerts -->
<script>
    (function() {
        // Icon SVGs definitions
        const icons = {
            success: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`,
            info: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`,
            warning: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`,
            error: `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`
        };

        // DOM elements cache
        const modal = document.getElementById('custom-alert-modal');
        const iconContainer = document.getElementById('custom-alert-icon-container');
        const titleEl = document.getElementById('custom-alert-title');
        const messageEl = document.getElementById('custom-alert-message');
        const cancelBtn = document.getElementById('custom-alert-cancel-btn');
        const confirmBtn = document.getElementById('custom-alert-confirm-btn');
        const toastContainer = document.getElementById('toast-container');

        let currentConfirmCallback = null;
        let currentCancelCallback = null;

        // Reset modal styles and bindings
        function closeModal() {
            modal.classList.remove('show');
            setTimeout(() => {
                cancelBtn.style.display = 'none';
                confirmBtn.className = 'custom-alert-btn primary';
                confirmBtn.innerText = 'OK';
            }, 200);
        }

        // Setup Alert Dialog Modal
        window.showAlert = function(message, type = 'info', title = 'System Notification', callback = null) {
            // Set message and title
            messageEl.innerText = message;
            titleEl.innerText = title;

            // Set classes and Icon SVG based on type
            iconContainer.className = `custom-alert-icon-wrapper ${type}`;
            iconContainer.innerHTML = icons[type] || icons.info;

            cancelBtn.style.display = 'none';
            confirmBtn.className = `custom-alert-btn primary ${type === 'error' ? 'danger-btn' : ''}`;
            confirmBtn.innerText = 'OK';

            // Active modal
            modal.classList.add('show');
            confirmBtn.focus();

            // Bind click handler for OK
            confirmBtn.onclick = function() {
                closeModal();
                if (callback) callback();
            };
        };

        // Setup Confirm Dialog Modal
        window.showConfirm = function(message, onConfirm = null, onCancel = null) {
            messageEl.innerText = message;
            titleEl.innerText = 'Confirm Action';

            // Confirmation always uses warning symbol/theme
            iconContainer.className = 'custom-alert-icon-wrapper warning';
            iconContainer.innerHTML = icons.warning;

            cancelBtn.style.display = 'block';
            confirmBtn.className = 'custom-alert-btn primary danger-btn';
            confirmBtn.innerText = 'Yes, Proceed';

            modal.classList.add('show');
            confirmBtn.focus();

            confirmBtn.onclick = function() {
                closeModal();
                if (onConfirm) onConfirm();
            };

            cancelBtn.onclick = function() {
                closeModal();
                if (onCancel) onCancel();
            };
        };

        // Setup Toast Notification
        window.showToast = function(message, type = 'success', duration = 3500) {
            const toast = document.createElement('div');
            toast.className = `toast-card ${type}`;

            const title = type.charAt(0).toUpperCase() + type.slice(1);

            toast.innerHTML = `
                <div class="toast-icon-wrapper ${type}">
                    ${icons[type] || icons.info}
                </div>
                <div class="toast-content">
                    <h4 class="toast-title">${title}</h4>
                    <p class="toast-msg">${message}</p>
                </div>
                <button class="toast-close-btn" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            `;

            toastContainer.appendChild(toast);

            // Trigger animation
            setTimeout(() => {
                toast.classList.add('show');
            }, 10);

            // Auto dismiss setup
            let dismissTimeout = setTimeout(() => {
                dismissToast();
            }, duration);

            function dismissToast() {
                toast.classList.remove('show');
                toast.style.transform = 'translateY(-20px) scale(0.9)';
                toast.style.opacity = '0';
                setTimeout(() => {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 300);
            }

            // Close button click handler
            toast.querySelector('.toast-close-btn').onclick = function() {
                clearTimeout(dismissTimeout);
                dismissToast();
            };
        };

        // Override the native window.alert globally
        window.alert = function(message) {
            // Determine type of message for nicer titles
            let type = 'info';
            let title = 'System Notification';

            if (/fail|error|invalid|wrong/i.test(message)) {
                type = 'error';
                title = 'Error';
            } else if (/success|done|complete|created|saved/i.test(message)) {
                type = 'success';
                title = 'Success';
            } else if (/required|attention|warning|please fill/i.test(message)) {
                type = 'warning';
                title = 'Warning';
            }

            showAlert(message, type, title);
        };

        // Access Restricted Modal Controller
        const restrictedModal = document.getElementById('restricted-alert-modal');
        const restrictedDocNumber = document.getElementById('restricted-doc-number');
        const restrictedDocBadge = document.getElementById('restricted-doc-badge');
        const restrictedCloseBtn = document.getElementById('restricted-close-btn');

        window.showRestrictedAlert = function(docNumber, securityLevel = 'Confidential', onUnderstood = null) {
            restrictedDocNumber.innerText = docNumber;

            // Set badge class based on security level
            const badgeClass = securityLevel === 'Top Secret' ? 'status-pill ts-badge' : 'status-pill conf-badge';
            restrictedDocBadge.className = badgeClass;
            restrictedDocBadge.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; vertical-align: middle;"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                ${securityLevel}
            `;
            
            restrictedModal.classList.add('show');
            restrictedCloseBtn.focus();
            
            restrictedCloseBtn.onclick = function() {
                restrictedModal.classList.remove('show');
                if (typeof onUnderstood === 'function') {
                    setTimeout(onUnderstood, 200);
                }
            };
        };

        // ── PIN Required Modal Controller ──────────────────────────────────
        const pinModal      = document.getElementById('pin-modal');
        const pinDocCode    = document.getElementById('pin-doc-code');
        const pinInputsRow  = document.getElementById('pin-inputs-row');
        const pinDigitInputs = pinInputsRow
            ? Array.from(pinInputsRow.querySelectorAll('.pin-digit-input'))
            : [];
        const pinVerifyBtn  = document.getElementById('pin-verify-btn');
        const pinCancelBtn  = document.getElementById('pin-cancel-btn');
        const pinErrorMsg   = document.getElementById('pin-error-msg');
        const TOP_SECRET_PIN = '000000';
        let _pinCallback = null;

        function _closePinModal() {
            if (pinModal)     pinModal.classList.remove('show');
            if (pinInputsRow) pinInputsRow.classList.remove('shake');
            if (pinErrorMsg)  pinErrorMsg.style.display = 'none';
            pinDigitInputs.forEach(inp => { inp.value = ''; });
            _pinCallback = null;
        }

        pinDigitInputs.forEach((input, index) => {
            input.addEventListener('input', function () {
                // Allow digits only, one character
                this.value = this.value.replace(/[^0-9]/g, '').slice(-1);
                if (this.value && index < pinDigitInputs.length - 1) {
                    pinDigitInputs[index + 1].focus();
                }
                if (pinErrorMsg) pinErrorMsg.style.display = 'none';
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    pinDigitInputs[index - 1].value = '';
                    pinDigitInputs[index - 1].focus();
                }
                if (e.key === 'Enter' && pinVerifyBtn) {
                    pinVerifyBtn.click();
                }
            });
        });

        window.showPinModal = function (docCode, onSuccess) {
            if (!pinModal) return;
            if (pinDocCode) pinDocCode.innerText = docCode;
            _pinCallback = onSuccess || null;
            if (pinErrorMsg)  pinErrorMsg.style.display = 'none';
            if (pinInputsRow) pinInputsRow.classList.remove('shake');
            pinDigitInputs.forEach(inp => { inp.value = ''; });
            pinModal.classList.add('show');
            setTimeout(() => { if (pinDigitInputs[0]) pinDigitInputs[0].focus(); }, 250);
        };

        if (pinVerifyBtn) {
            pinVerifyBtn.addEventListener('click', function () {
                const entered = pinDigitInputs.map(inp => inp.value).join('');
                if (entered === TOP_SECRET_PIN) {
                    const cb = _pinCallback;
                    _closePinModal();
                    if (cb) setTimeout(cb, 120);
                } else {
                    // Wrong PIN — shake and clear
                    if (pinInputsRow) {
                        pinInputsRow.classList.add('shake');
                        setTimeout(() => pinInputsRow.classList.remove('shake'), 450);
                    }
                    if (pinErrorMsg) pinErrorMsg.style.display = 'block';
                    pinDigitInputs.forEach(inp => { inp.value = ''; });
                    if (pinDigitInputs[0]) pinDigitInputs[0].focus();
                }
            });
        }

        if (pinCancelBtn) {
            pinCancelBtn.addEventListener('click', _closePinModal);
        }
    })();
</script>
