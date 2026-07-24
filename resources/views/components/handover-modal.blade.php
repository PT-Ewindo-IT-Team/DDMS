{{-- Document Handover Confirmation Modal --}}
<div id="handover-modal-overlay" class="handover-modal-overlay">
    <div class="handover-modal-card" role="dialog" aria-modal="true" aria-labelledby="handover-modal-title">

        {{-- Header --}}
        <div class="handover-modal-header">
            <div class="handover-modal-icon-wrap">
                <i data-lucide="file-text" class="handover-modal-icon"></i>
            </div>
            <div class="handover-modal-header-text">
                <h2 class="handover-modal-title" id="handover-modal-title">Document Handover Confirmation</h2>
                <p class="handover-modal-subtitle">Official acknowledgment of document receipt</p>
            </div>
        </div>

        {{-- Info Grid --}}
        <div class="handover-info-grid">
            <div class="handover-info-cell">
                <span class="handover-info-label">ARCHIVE DOC NO.</span>
                <span class="handover-info-value" id="hw-archive-no">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">MANUAL DOC NO.</span>
                <span class="handover-info-value" id="hw-manual-no">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">DOCUMENT TITLE</span>
                <span class="handover-info-value" id="hw-title">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">DEPARTMENT</span>
                <span class="handover-info-value" id="hw-department">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">CATEGORY</span>
                <span class="handover-info-value" id="hw-category">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">DOCUMENT TYPE</span>
                <span class="handover-info-value" id="hw-doc-type">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">SECURITY LEVEL</span>
                <span class="handover-info-value" id="hw-security">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">SHARED BY</span>
                <span class="handover-info-value" id="hw-shared-by">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">RECIPIENT</span>
                <span class="handover-info-value" id="hw-recipient">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">RECIPIENT DEPT</span>
                <span class="handover-info-value" id="hw-recipient-dept">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">SHARED DATE</span>
                <span class="handover-info-value" id="hw-shared-date">—</span>
            </div>
            <div class="handover-info-cell">
                <span class="handover-info-label">FIRST ACCESS</span>
                <span class="handover-info-value" id="hw-first-access">—</span>
            </div>
        </div>

        {{-- Confirmation Statement --}}
        <div class="handover-statement-box">
            <p class="handover-statement-text">
                <strong>Confirmation Statement:</strong> By confirming this handover, you acknowledge
                receipt of the above document. All future activities — including viewing,
                downloading, and sharing — will be recorded in the Audit History with your
                identity and timestamp.
            </p>
        </div>


        {{-- Press & Hold Button --}}
        <div class="handover-action-area" id="handover-action-area">
            <button
                id="press-hold-btn"
                class="press-hold-btn"
                onmousedown="startPressHold(event)"
                onmouseup="cancelPressHold(event)"
                onmouseleave="cancelPressHold(event)"
                ontouchstart="startPressHold(event)"
                ontouchend="cancelPressHold(event)"
                ontouchcancel="cancelPressHold(event)"
            >
                <div class="press-hold-progress" id="press-hold-progress"></div>
                <div class="press-hold-content">
                    <i data-lucide="lock" class="press-hold-icon"></i>
                    <span id="press-hold-label">Press &amp; Hold to Confirm Handover</span>
                </div>
            </button>
            <p class="press-hold-hint">Press and hold for 3 seconds &nbsp;&bull;&nbsp; Releasing cancels the process</p>
        </div>

        {{-- Already Confirmed State --}}
        <div class="handover-confirmed-area" id="handover-confirmed-area" style="display:none;">
            <div class="handover-confirmed-badge">
                <i data-lucide="check-circle-2" class="confirmed-icon"></i>
                <span>Handover Received</span>
            </div>
            <p class="handover-confirmed-note">You have acknowledged receipt of this document.</p>
        </div>

        {{-- Footer --}}
        <div class="handover-modal-footer">
            <button class="handover-cancel-btn" id="handover-cancel-btn" onclick="closeHandoverModal()">Cancel</button>
        </div>

    </div>
</div>
