<!-- Document Viewer Modal -->
<div class="modal-overlay" id="doc-detail-modal-overlay">
    <div class="modal-window doc-viewer-modal" style="max-width: 750px; width: 100%;">
        <header class="modal-header" style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
            <h3 class="modal-title" style="font-size: 1.1rem;">Document Viewer</h3>
            <button class="modal-close-btn" onclick="closeDocDetailModal()">
                <i data-lucide="x"></i>
            </button>
        </header>

        <div class="modal-body-content" style="padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; max-height: 70vh; overflow-y: auto;">
            <!-- Top Section -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.5rem;">
                <div>
                    <h2 id="viewer-title" style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.25rem;">Title</h2>
                    <p id="viewer-code" style="font-size: 0.85rem; color: #64748b; font-family: monospace;">DOC-CODE</p>
                </div>
                <div id="viewer-status-badge"></div>
            </div>

            <!-- Grid Cards Row 1 -->
            <div class="viewer-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;">
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Department</span>
                    <span class="viewer-value" id="viewer-dept" style="font-size: 0.9rem; font-weight: 500;"></span>
                </div>
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Category</span>
                    <span class="viewer-value" id="viewer-cat" style="font-size: 0.9rem; font-weight: 500;"></span>
                </div>
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Type</span>
                    <div id="viewer-type-container" style="display: flex; gap: 0.5rem;"></div>
                </div>
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Access</span>
                    <span class="viewer-value" id="viewer-access" style="font-size: 0.9rem; font-weight: 600; color: #10b981;"></span>
                </div>
            </div>

            <!-- Grid Cards Row 2 -->
            <div class="viewer-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Document Created</span>
                    <span class="viewer-value" id="viewer-created" style="font-size: 0.9rem; font-weight: 500;"></span>
                </div>
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Date Expired</span>
                    <span class="viewer-value" id="viewer-expired" style="font-size: 0.9rem; font-weight: 500;"></span>
                </div>
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Revision</span>
                    <span class="viewer-value" id="viewer-rev" style="font-size: 0.9rem; font-weight: 500;">0</span>
                </div>
            </div>

            <!-- Full Width Description -->
            <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px; width: 100%;">
                <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Description</span>
                <span class="viewer-value" id="viewer-desc" style="font-size: 0.9rem; font-weight: 500; white-space: pre-wrap;"></span>
            </div>

            <!-- Grid Cards Row 4 -->
            <div class="viewer-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Creator</span>
                    <span class="viewer-value" id="viewer-creator-name" style="font-size: 0.9rem; font-weight: 500;"></span>
                    <span class="viewer-subvalue" id="viewer-creator-date" style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem; display: block;"></span>
                </div>
                <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px;">
                    <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.25rem;">Last Seen</span>
                    <span class="viewer-value" id="viewer-seen-name" style="font-size: 0.9rem; font-weight: 500;"></span>
                    <span class="viewer-subvalue" id="viewer-seen-date" style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem; display: block;"></span>
                </div>
            </div>

            <!-- File Details Card -->
            <div class="viewer-card file-card" style="display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="background: #f1f5f9; padding: 0.75rem; border-radius: 8px;">
                        <i data-lucide="file-text" style="color: #64748b;"></i>
                    </div>
                    <div>
                        <span class="viewer-value" id="viewer-filename" style="font-weight: 500; font-size: 0.95rem; display: block;"></span>
                        <span class="viewer-subvalue" id="viewer-filemeta" style="font-size: 0.75rem; color: #64748b; display: block; margin-top: 0.25rem;"></span>
                    </div>
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button onclick="triggerSecurePdfView()" id="viewer-view-btn" class="modal-btn" style="background: #f0fdf4; color: #16a34a; display: inline-flex; align-items: center; gap: 0.5rem; border: 1px solid #bbf7d0; font-size: 0.85rem; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 500; transition: all 0.2s; cursor: pointer;" onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                        <i data-lucide="eye" style="width: 14px; height: 14px;"></i> View Document
                    </button>
                    <a href="#" id="viewer-download-btn" class="modal-btn" style="background: #eff6ff; color: #3b82f6; display: inline-flex; align-items: center; gap: 0.5rem; border: 1px solid #bfdbfe; font-size: 0.85rem; padding: 0.5rem 1rem; border-radius: 6px; text-decoration: none; font-weight: 500; transition: all 0.2s;" download>
                        <i data-lucide="download" style="width: 14px; height: 14px;"></i> Download
                    </a>
                </div>
            </div>

            <!-- Keywords -->
            <div class="viewer-card" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px; width: 100%; border: 1px solid #e2e8f0;">
                <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.5rem;">Keywords</span>
                <div id="viewer-keywords" style="display: flex; gap: 0.5rem; flex-wrap: wrap;"></div>
            </div>

            <!-- Authorized Users -->
            <div class="viewer-card" id="viewer-authorized-users-section" style="background: #f8fafc; padding: 0.75rem 1rem; border-radius: 8px; width: 100%; border: 1px solid #e2e8f0; display: none;">
                <span class="viewer-label" style="font-size: 0.75rem; color: #64748b; display: block; margin-bottom: 0.5rem;">Authorized Users</span>
                <div id="viewer-authorized-users" style="display: flex; gap: 0.5rem; flex-wrap: wrap; gap: 0.5rem;"></div>
            </div>
        </div>

        <footer class="modal-footer" style="padding: 1rem 1.5rem; justify-content: space-between; align-items: center; background: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
            <div onclick="openHistoryModal()" id="viewer-history-btn" style="display: flex; align-items: center; gap: 0.5rem; color: #64748b; font-size: 0.85rem; flex-grow: 1; cursor: pointer; transition: color 0.2s;" onmouseover="this.style.color='#3b82f6'" onmouseout="this.style.color='#64748b'">
                <i data-lucide="history" style="width: 16px; height: 16px;"></i>
                <span>History (<span id="viewer-history-count">0</span>)</span>
            </div>
            <button class="modal-btn modal-btn-secondary" onclick="closeDocDetailModal()" style="background: #e2e8f0; color: #475569; border: none; padding: 0.5rem 1.25rem;">Close</button>
        </footer>
    </div>
</div>

<!-- History Modal Overlay -->
<div class="modal-overlay" id="history-modal-overlay" style="z-index: 2000;">
    <div class="modal-window" style="max-width: 500px; width: 100%; padding: 0; overflow: hidden; background: white; border-radius: 12px; display: flex; flex-direction: column;">
        <!-- Header -->
        <header class="modal-header" style="padding: 1rem 1.5rem; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <h3 class="modal-title" style="font-size: 1.1rem; margin: 0; font-weight: 600;">History</h3>
            <button class="modal-close" onclick="closeHistoryModal()" style="background: none; border: none; cursor: pointer; color: #64748b; padding: 0; display: flex;">
                <i data-lucide="x" style="width: 20px; height: 20px;"></i>
            </button>
        </header>

        <!-- Body -->
        <div class="modal-body" style="padding: 1.5rem; background-color: #f8fafc; max-height: 70vh; overflow-y: auto;">
            
            <!-- Document Info Card -->
            <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                <div style="width: 40px; height: 40px; background: #f8fafc; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #64748b;">
                    <i data-lucide="file-text" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <div id="history-doc-title" style="font-weight: 600; font-size: 0.95rem; color: #0f172a;"></div>
                    <div id="history-doc-code" style="font-size: 0.8rem; color: #64748b; margin-top: 0.2rem;"></div>
                </div>
            </div>

            <!-- Timeline Container -->
            <div class="history-timeline" style="position: relative; padding-left: 1.5rem;">
                <!-- Vertical Line -->
                <div style="position: absolute; left: 7px; top: 8px; bottom: 8px; width: 2px; background: #e2e8f0; border-radius: 2px;"></div>
                
                <!-- Dynamic Content -->
                <div id="history-timeline-content"></div>
            </div>

        </div>
    </div>
</div>

<style>
.history-item {
    position: relative;
    padding-bottom: 1.5rem;
}
.history-item:last-child {
    padding-bottom: 0;
}
.history-dot {
    position: absolute;
    left: -1.5rem;
    top: 0.35rem;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #e2e8f0;
    border: 2px solid white;
    box-shadow: 0 0 0 1px #e2e8f0;
    z-index: 2;
}
.history-dot.green { background: #10b981; box-shadow: 0 0 0 1px #10b981; }
.history-dot.purple { background: #8b5cf6; box-shadow: 0 0 0 1px #8b5cf6; }
.history-dot.blue { background: #3b82f6; box-shadow: 0 0 0 1px #3b82f6; }

.history-title {
    font-size: 0.9rem;
    font-weight: 600;
}
.history-title.green-text { color: #10b981; }
.history-title.purple-text { color: #8b5cf6; }
.history-title.blue-text { color: #3b82f6; }

.history-subtitle {
    font-size: 0.8rem;
    color: #64748b;
    margin-top: 0.25rem;
}
</style>

<script>
function openHistoryModal() {
    const doc = window.currentDocDetailObject;
    if (!doc) return;
    
    document.getElementById('history-doc-title').textContent = doc.title;
    
    let fullCode = doc.document_code;
    if (doc.manual_document_number) fullCode += ' · ' + doc.manual_document_number;
    document.getElementById('history-doc-code').textContent = fullCode;
    
    const events = [];
    
    const parseDate = (val) => {
        if (!val) return null;
        const d = new Date(val);
        return isNaN(d.getTime()) ? null : d;
    };
    
    const formatDate = (dateObj) => {
        if (!dateObj) return '—';
        return dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + 
               ', ' + 
               dateObj.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
    };

    // 1. Upload Event
    const uploadTime = parseDate(doc.created_at || doc.date_created) || new Date();
    events.push({
        type: 'upload',
        title: 'Document Uploaded',
        user: doc.creator_name || (doc.creator ? doc.creator.name : 'System'),
        detail: doc.original_filename || (doc.title + '.pdf'),
        time: uploadTime,
        dotClass: 'blue',
        titleClass: 'blue-text'
    });
    
    // 2. Handover Confirmed Event(s)
    const currentUserId_ = typeof window.currentUserId !== 'undefined' ? window.currentUserId : null;
    const currentUserName_ = typeof window.currentUserName !== 'undefined' ? window.currentUserName : 'User';
    
    const handoverConfirmedBy = doc.handover_confirmed_by || [];
    const confirmedUsers = [...(doc.handover_confirmed_user_objects || [])];
    
    // Handle local updates
    handoverConfirmedBy.forEach(id => {
        if (!confirmedUsers.some(u => u.id === id)) {
            if (id === currentUserId_) {
                confirmedUsers.push({ id: currentUserId_, name: currentUserName_ });
            } else {
                confirmedUsers.push({ id: id, name: 'User #' + id });
            }
        }
    });

    confirmedUsers.forEach(user => {
        let handoverTime = parseDate(doc.first_accessed_at);
        if (!handoverTime) {
            handoverTime = parseDate(doc.last_seen_at) || new Date(uploadTime.getTime() + 60000);
        }
        events.push({
            type: 'handover',
            title: 'Handover Confirmed',
            user: user.name,
            detail: null,
            time: handoverTime,
            dotClass: 'purple',
            titleClass: 'purple-text'
        });
    });
    
    // 3. Document Viewed Event
    if (doc.last_seen_at) {
        const viewTime = parseDate(doc.last_seen_at) || new Date();
        events.push({
            type: 'view',
            title: 'Document Viewed',
            user: doc.last_seen_by_name || (doc.last_seen_by ? doc.last_seen_by.name : 'System'),
            detail: null,
            time: viewTime,
            dotClass: 'green',
            titleClass: 'green-text'
        });
    }
    
    // Sort events in descending order (latest first)
    events.sort((a, b) => b.time - a.time);
    
    // Build HTML
    let html = '';
    events.forEach(ev => {
        html += `
            <div class="history-item">
                <div class="history-dot ${ev.dotClass}"></div>
                <div class="history-title ${ev.titleClass}">${ev.title}</div>
                <div class="history-subtitle">${ev.user}</div>
                ${ev.detail ? `<div class="history-subtitle" style="color: #64748b; font-size: 0.8rem; margin-top: 0.1rem;">${ev.detail}</div>` : ''}
                <div class="history-subtitle" style="color: #94a3b8; font-size: 0.75rem;">${formatDate(ev.time)}</div>
            </div>
        `;
    });
    
    document.getElementById('history-timeline-content').innerHTML = html;
    document.getElementById('history-modal-overlay').classList.add('show');
}

function closeHistoryModal() {
    document.getElementById('history-modal-overlay').classList.remove('show');
}

(function() {
    let currentDetailDocId = null;
    let currentDetailDocTitle = null;

    window.triggerSecurePdfView = async function() {
        if (!currentDetailDocId) return;

        const securityLevel = (window.currentDocDetailObject && window.currentDocDetailObject.security_level) || 'Open';

        // Catat view SEKARANG — bukan waktu modal detail dibuka.
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch(`/documents/${currentDetailDocId}/view`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.success) {
                const doc = window.currentDocDetailObject;
                if (doc) {
                    doc.last_seen_by_name = data.last_seen_name;
                    doc.last_seen_at      = data.last_seen_at;
                }

                // Perbarui panel "Last Seen" di modal detail secara langsung
                const seenNameEl = document.getElementById('viewer-seen-name');
                const seenDateEl = document.getElementById('viewer-seen-date');
                if (seenNameEl) seenNameEl.textContent = data.last_seen_name || '—';
                if (seenDateEl && data.last_seen_at) {
                    const sDate = new Date(data.last_seen_at);
                    seenDateEl.textContent = sDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
                        + ', ' + sDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                }

                // Perbarui teks kartu daftar dokumen
                const metaEls = document.querySelectorAll(`.document-item[data-doc-id="${currentDetailDocId}"] .last-seen-meta`);
                metaEls.forEach(el => el.textContent = 'Last seen by: ' + data.last_seen_name);

                // Naikkan hitungan History (event "Viewed" sekarang benar-benar ada)
                const countEl = document.getElementById('viewer-history-count');
                if (countEl) {
                    const n = parseInt(countEl.textContent, 10);
                    if (!isNaN(n)) countEl.textContent = n + 1;
                }
            }
        } catch (e) {
            // Non-kritis — viewer tetap dibuka
        }

        openPdfViewerModal(currentDetailDocId, currentDetailDocTitle, securityLevel);
    };

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof window.openDocDetailModal === 'function') {
            const originalOpen = window.openDocDetailModal;
            window.openDocDetailModal = function(doc, badgeHTML, createdDate) {
                currentDetailDocId = doc.id;
                currentDetailDocTitle = doc.title;
                window.currentDocDetailObject = doc; // Store globally
                
                // Update History count in footer
                let eventCount = 1; // Always has upload event
                if (doc.handover_confirmed_by && doc.handover_confirmed_by.length > 0) {
                    eventCount += doc.handover_confirmed_by.length;
                }
                if (doc.last_seen_at) {
                    eventCount += 1;
                }
                const countEl = document.getElementById('viewer-history-count');
                if (countEl) countEl.textContent = eventCount;
                
                originalOpen(doc, badgeHTML, createdDate);
            };
        }
    });
})();
</script>

@include('components.pdf-viewer-modal')
