<!-- New Request Modal -->
<div class="modal-overlay" id="new-request-modal-overlay" style="z-index: 2500;">
    <div class="modal-window" style="max-width: 600px; width: 100%; border-radius: 16px; background: white; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);">
        
        <!-- Header -->
        <header style="display: flex; justify-content: space-between; align-items: flex-start; padding: 1.5rem 1.5rem 1rem 1.5rem;">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 600; color: #0f172a; margin: 0; line-height: 1.4;">Submit Document Request</h3>
                <p style="font-size: 0.75rem; color: #64748b; margin: 0.25rem 0 0 0;">
                    {{ auth()->user()->name ?? 'User' }} &middot; {{ auth()->user()->role ?? 'PIC' }} {{ strtoupper(auth()->user()->department ?? 'IT') }}
                </p>
            </div>
            <button class="modal-close-btn" onclick="closeNewRequestModal()" style="background: none; border: none; cursor: pointer; color: #64748b; border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f1f5f9'" onmouseout="this.style.backgroundColor='transparent'">
                <i data-lucide="x" style="width: 18px; height: 18px;"></i>
            </button>
        </header>

        <!-- Body -->
        <div style="padding: 0 1.5rem 1.5rem 1.5rem; overflow-y: auto; flex: 1; display: flex; flex-direction: column; gap: 1.25rem;">
            
            <!-- Request Type -->
            <div>
                <label style="font-weight: 500; font-size: 0.875rem; color: #334155;">Request Type <span style="color: #ef4444;">*</span></label>
                <input type="hidden" id="request-type-input" value="Revision">
                <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem; width: 100%;">
                    <!-- Revision -->
                    <div class="request-type-card active" data-type="Revision" onclick="selectRequestType('Revision')" style="flex: 1; padding: 0.75rem 1rem; border-radius: 10px; cursor: pointer;">
                        <div class="card-title" style="font-weight: 600; font-size: 0.875rem; color: #0f172a; margin-bottom: 0.25rem; transition: color 0.2s;">Revision</div>
                        <div style="font-size: 0.75rem; color: #64748b; line-height: 1.25;">Update existing document</div>
                    </div>
                    <!-- Copy -->
                    <div class="request-type-card" data-type="Copy" onclick="selectRequestType('Copy')" style="flex: 1; padding: 0.75rem 1rem; border-radius: 10px; cursor: pointer;">
                        <div class="card-title" style="font-weight: 600; font-size: 0.875rem; color: #0f172a; margin-bottom: 0.25rem; transition: color 0.2s;">Copy</div>
                        <div style="font-size: 0.75rem; color: #64748b; line-height: 1.25;">Request a copy</div>
                    </div>
                    <!-- New Document -->
                    <div class="request-type-card" data-type="New Document" onclick="selectRequestType('New Document')" style="flex: 1; padding: 0.75rem 1rem; border-radius: 10px; cursor: pointer;">
                        <div class="card-title" style="font-weight: 600; font-size: 0.875rem; color: #0f172a; margin-bottom: 0.25rem; transition: color 0.2s;">New Document</div>
                        <div style="font-size: 0.75rem; color: #64748b; line-height: 1.25;">Request new creation</div>
                    </div>
                </div>
            </div>

            <!-- Document -->
            <div id="request-doc-group" class="modal-form-group" style="margin-bottom: 0;">
                <label class="modal-label" for="request-doc-select" style="font-weight: 500; font-size: 0.875rem; color: #334155; margin-bottom: 0.375rem;">Document</label>
                <select id="request-doc-select" class="modal-select" onchange="validateNewRequestForm()" style="width: 100%; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0.625rem 0.875rem; font-size: 0.875rem; background-color: #ffffff; color: #0f172a; outline: none; transition: border-color 0.2s;">
                    <option value="" disabled selected>Select a document...</option>
                </select>
            </div>

            <!-- Reason for Request -->
            <div class="modal-form-group" style="margin-bottom: 0;">
                <label class="modal-label" for="request-reason-textarea" style="font-weight: 500; font-size: 0.875rem; color: #334155; margin-bottom: 0.375rem;">Reason for Request <span style="color: #ef4444;">*</span></label>
                <textarea id="request-reason-textarea" class="modal-textarea" oninput="validateNewRequestForm()" placeholder="Explain why this request is needed..." style="width: 100%; min-height: 80px; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0.625rem 0.875rem; font-size: 0.875rem; outline: none; resize: vertical; transition: border-color 0.2s;"></textarea>
            </div>

            <!-- Additional Notes -->
            <div class="modal-form-group" style="margin-bottom: 0;">
                <label class="modal-label" for="request-notes-textarea" style="font-weight: 500; font-size: 0.875rem; color: #334155; margin-bottom: 0.375rem;">Additional Notes</label>
                <textarea id="request-notes-textarea" class="modal-textarea" placeholder="Any additional context or instructions..." style="width: 100%; min-height: 80px; border-radius: 8px; border: 1px solid #cbd5e1; padding: 0.625rem 0.875rem; font-size: 0.875rem; outline: none; resize: vertical; transition: border-color 0.2s;"></textarea>
            </div>

            <!-- Approval path -->
            <div style="background-color: #eff6ff; border: 1px solid #eff6ff; border-radius: 8px; padding: 0.75rem 1rem; display: flex; align-items: center;">
                <span style="font-size: 0.875rem; font-weight: 600; color: #1d4ed8; display: inline-flex; align-items: center; gap: 0.25rem;">
                    Approval path: <span style="font-weight: normal; margin-left: 0.25rem; color: #2563eb;">QMS &rarr; Manager</span>
                </span>
            </div>

            <!-- PIN Verification -->
            <div class="modal-form-group" style="margin-bottom: 0;">
                <label class="modal-label" style="font-weight: 500; font-size: 0.875rem; color: #334155; margin-bottom: 0.125rem;">PIN Verification <span style="color: #ef4444;">*</span></label>
                <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.75rem;">Enter your PIN to confirm and submit this request.</div>
                <div style="display: flex; gap: 0.5rem; justify-content: flex-start; width: 100%;">
                    <input type="password" maxlength="1" class="request-pin-box" data-index="0" style="width: 44px; height: 44px; font-size: 1.25rem; text-align: center; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; transition: all 0.2s;">
                    <input type="password" maxlength="1" class="request-pin-box" data-index="1" style="width: 44px; height: 44px; font-size: 1.25rem; text-align: center; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; transition: all 0.2s;">
                    <input type="password" maxlength="1" class="request-pin-box" data-index="2" style="width: 44px; height: 44px; font-size: 1.25rem; text-align: center; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; transition: all 0.2s;">
                    <input type="password" maxlength="1" class="request-pin-box" data-index="3" style="width: 44px; height: 44px; font-size: 1.25rem; text-align: center; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; transition: all 0.2s;">
                    <input type="password" maxlength="1" class="request-pin-box" data-index="4" style="width: 44px; height: 44px; font-size: 1.25rem; text-align: center; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; transition: all 0.2s;">
                    <input type="password" maxlength="1" class="request-pin-box" data-index="5" style="width: 44px; height: 44px; font-size: 1.25rem; text-align: center; border: 1.5px solid #cbd5e1; border-radius: 8px; background: #ffffff; color: #0f172a; outline: none; transition: all 0.2s;">
                </div>
            </div>

        </div>

        <!-- Footer -->
        <footer style="display: flex; justify-content: flex-end; gap: 0.75rem; padding: 1.25rem 1.5rem 1.5rem 1.5rem; border-top: 1px solid #f1f5f9; background: #ffffff;">
            <button onclick="closeNewRequestModal()" style="height: 38px; padding: 0 1.25rem; font-size: 0.85rem; font-weight: 500; border-radius: 8px; border: 1px solid #cbd5e1; background-color: #ffffff; color: #475569; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f8fafc'" onmouseout="this.style.backgroundColor='#ffffff'">Cancel</button>
            <button id="request-submit-btn" onclick="submitNewRequest()" disabled style="height: 38px; padding: 0 1.25rem; font-size: 0.85rem; font-weight: 600; border-radius: 8px; border: none; background-color: #93c5fd; color: #ffffff; cursor: not-allowed; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s;">
                <i data-lucide="send" style="width: 16px; height: 16px;"></i> Submit Request
            </button>
        </footer>

    </div>
</div>

<style>
.request-type-card {
    border: 1.5px solid #cbd5e1;
    background-color: #f8fafc;
    transition: all 0.2s ease;
}
.request-type-card:hover {
    border-color: #93c5fd;
    background-color: #f0f7ff;
}
.request-type-card.active {
    border-color: #3b82f6 !important;
    background-color: #eff6ff !important;
}
.request-type-card.active .card-title {
    color: #1d4ed8 !important;
}
.request-pin-box:focus {
    border-color: #3b82f6 !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
}
</style>

<script>
/**
 * Buka modal New Request
 */
function openNewRequestModalInternal() {
    resetNewRequestModal();
    populateRequestDocuments();
    
    const overlay = document.getElementById('new-request-modal-overlay');
    if (overlay) {
        overlay.classList.add('show');
    }
    
    if (window.lucide) {
        lucide.createIcons();
    }
    
    // Default select type
    selectRequestType('Revision');
}

/**
 * Tutup modal New Request
 */
function closeNewRequestModal() {
    const overlay = document.getElementById('new-request-modal-overlay');
    if (overlay) {
        overlay.classList.remove('show');
    }
}

/**
 * Reset form modal ke kondisi awal
 */
function resetNewRequestModal() {
    document.getElementById('request-type-input').value = 'Revision';
    document.getElementById('request-doc-select').value = '';
    document.getElementById('request-reason-textarea').value = '';
    document.getElementById('request-notes-textarea').value = '';
    
    const pinBoxes = document.querySelectorAll('.request-pin-box');
    pinBoxes.forEach(b => b.value = '');
    
    validateNewRequestForm();
}

/**
 * Pilih tipe request (Revision, Copy, New Document)
 */
function selectRequestType(type) {
    document.getElementById('request-type-input').value = type;
    
    // Update visual card
    document.querySelectorAll('.request-type-card').forEach(card => {
        if (card.getAttribute('data-type') === type) {
            card.classList.add('active');
        } else {
            card.classList.remove('active');
        }
    });
    
    // Tampilkan / Sembunyikan dropdown Document
    const docGroup = document.getElementById('request-doc-group');
    if (type === 'New Document') {
        docGroup.style.display = 'none';
    } else {
        docGroup.style.display = 'block';
    }
    
    validateNewRequestForm();
}

/**
 * Populate list dokumen ke dropdown select
 */
function populateRequestDocuments() {
    const select = document.getElementById('request-doc-select');
    if (!select) return;
    
    select.innerHTML = '<option value="" disabled selected>Select a document...</option>';
    
    const docs = window.allDocuments || [];
    docs.forEach(doc => {
        const opt = document.createElement('option');
        opt.value = doc.id;
        opt.textContent = `${doc.document_code} - ${doc.title}`;
        select.appendChild(opt);
    });
}

/**
 * Validasi form
 */
function validateNewRequestForm() {
    const type = document.getElementById('request-type-input').value;
    const docSelect = document.getElementById('request-doc-select');
    const reason = document.getElementById('request-reason-textarea').value.trim();
    
    // Check PIN boxes
    const pinBoxes = document.querySelectorAll('.request-pin-box');
    const pin = Array.from(pinBoxes).map(b => b.value).join('');
    
    let isValid = true;
    
    if (!type) isValid = false;
    
    if (type !== 'New Document') {
        if (!docSelect.value) isValid = false;
    }
    
    if (!reason) isValid = false;
    
    if (pin.length < 6) isValid = false;
    
    const submitBtn = document.getElementById('request-submit-btn');
    if (submitBtn) {
        if (isValid) {
            submitBtn.disabled = false;
            submitBtn.style.backgroundColor = '#3b82f6';
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
        } else {
            submitBtn.disabled = true;
            submitBtn.style.backgroundColor = '#93c5fd';
            submitBtn.style.opacity = '0.7';
            submitBtn.style.cursor = 'not-allowed';
        }
    }
}

/**
 * Submit request
 */
async function submitNewRequest() {
    const submitBtn = document.getElementById('request-submit-btn');
    if (submitBtn.disabled) return;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="loading-spinner" style="width:16px; height:16px; margin:0 8px 0 0; border-width:2px; border-top-color:#ffffff; display:inline-block; vertical-align:middle;"></span> Submitting...';
    
    const type = document.getElementById('request-type-input').value;
    const docSelect = document.getElementById('request-doc-select');
    const reason = document.getElementById('request-reason-textarea').value.trim();
    const notes = document.getElementById('request-notes-textarea').value.trim();
    const pinBoxes = document.querySelectorAll('.request-pin-box');
    const pin = Array.from(pinBoxes).map(b => b.value).join('');
    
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
            resetRequestPinBoxes();
            restoreSubmitButton();
            return;
        }
        
        const data = await res.json();
        
        if (data.pin_not_set) {
            closeNewRequestModal();
            showAlert(data.message, 'warning', 'PIN Not Set',
                function () { window.location.href = '/profile'; });
            return;
        }
        
        if (data.valid) {
            closeNewRequestModal();
            
            // Mock save ke window.requestData.my
            const docId = docSelect ? docSelect.value : '';
            const selectedDoc = (window.allDocuments || []).find(d => d.id == docId);
            const docCode = selectedDoc ? selectedDoc.document_code : (type === 'New Document' ? 'NEW-DOC' : '—');
            const docTitle = selectedDoc ? selectedDoc.title : (type === 'New Document' ? 'New Creation Request' : '—');
            
            if (!window.requestData.my) window.requestData.my = [];
            
            const requestCount = (window.requestData && window.requestData.my) ? window.requestData.my.length : 0;
            const newReq = {
                id: Date.now(),
                request_code: `REQ-${Math.floor(10000 + Math.random() * 90000)}-${String(requestCount + 1).padStart(3, '0')}`,
                request_subtitle: `REQ-${new Date().getFullYear()}-${String(requestCount + 1).padStart(4, '0')}`,
                type: type,
                document_code: docCode,
                document_title: docTitle,
                doc_version: '0',
                requested_by: typeof currentUserName !== 'undefined' ? currentUserName : 'User',
                requested_by_role: typeof currentUserRole !== 'undefined' ? currentUserRole : 'PIC',
                department: (window.DDMS && window.DDMS.currentUserDepartment) ? window.DDMS.currentUserDepartment.toUpperCase() : 'IT',
                reason: reason || '—',
                notes: notes || '-',
                status: 'Pending QMS Approval',
                created_at: new Date().toISOString()
            };
            
            window.requestData.my.unshift(newReq);
            
            if (typeof renderRequestSection === 'function') {
                renderRequestSection();
            }
            
            showAlert('Your document request has been submitted successfully for approval.', 'success', 'Request Submitted');
        } else {
            showAlert(data.message || 'Incorrect PIN', 'error', 'Verification Failed');
            resetRequestPinBoxes();
            restoreSubmitButton();
        }
    } catch (e) {
        showAlert('Failed to reach the server. Please try again.', 'error', 'Error');
        restoreSubmitButton();
    }
}

function restoreSubmitButton() {
    const submitBtn = document.getElementById('request-submit-btn');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.style.backgroundColor = '#3b82f6';
        submitBtn.innerHTML = '<i data-lucide="send" style="width: 16px; height: 16px;"></i> Submit Request';
        if (window.lucide) lucide.createIcons();
    }
}

function resetRequestPinBoxes() {
    const pinBoxes = document.querySelectorAll('.request-pin-box');
    pinBoxes.forEach(box => box.value = '');
    if (pinBoxes[0]) pinBoxes[0].focus();
    validateNewRequestForm();
}

// Auto-advance PIN inputs & validation
document.addEventListener('DOMContentLoaded', () => {
    const boxes = document.querySelectorAll('.request-pin-box');
    boxes.forEach((box, index) => {
        box.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            if (e.target.value.length === 1 && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }
            validateNewRequestForm();
        });
        box.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && e.target.value.length === 0 && index > 0) {
                boxes[index - 1].focus();
            }
        });
        box.addEventListener('paste', (e) => {
            const pasteData = e.clipboardData.getData('text').trim();
            if (/^\d{6}$/.test(pasteData)) {
                boxes.forEach((b, i) => {
                    b.value = pasteData[i];
                });
                boxes[5].focus();
                validateNewRequestForm();
                e.preventDefault();
            }
        });
    });
    
    // Bind to window so global dashboard-shared.js can invoke it
    window.openNewRequestModalInternal = openNewRequestModalInternal;
});
</script>
