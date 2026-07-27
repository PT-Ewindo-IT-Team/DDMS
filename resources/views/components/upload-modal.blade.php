<!-- Modal Upload Dokumen -->
<div class="modal-overlay" id="upload-modal-overlay">
    <div class="modal-window">
        <header class="modal-header">
            <h3 class="modal-title">Upload Document</h3>
            <button class="modal-close-btn" onclick="closeUploadModal()">
                <i data-lucide="x"></i>
            </button>
        </header>

        <!-- Indikator Step -->
        <div class="step-indicator-row">
            <div class="steps-container">
                <div class="step-circle active" id="step-1-circle">1</div>
                <div class="step-line" id="step-1-line"></div>
                <div class="step-circle" id="step-2-circle">2</div>
                <div class="step-line" id="step-2-line"></div>
                <div class="step-circle" id="step-3-circle">3</div>
            </div>
            <span class="step-label" id="step-label-text">Select File</span>
        </div>

        <!-- Area Konten Modal -->
        <div class="modal-body-content">
            <!-- Step 1: Area Drag & Drop -->
            <div id="upload-step-1" style="display: block;">
                <div class="upload-drop-zone" id="drop-zone" onclick="triggerFileSelect()">
                    <i data-lucide="file-up" class="upload-zone-icon"></i>
                    <span class="upload-zone-title">Drag file here or click to select</span>
                    <span class="upload-zone-subtitle">PDF only, max 10 MB</span>
                </div>
                <input type="file" id="upload-file-input" style="display: none;" accept=".pdf" multiple>
                
                <!-- Pin Section (buat QMS/Manager yg upload status non-Open) -->
                <div id="selected-files-list" class="selected-files-list">
                    <!-- Diisi dinamis lewat JS -->
                </div>
            </div>

            <!-- Step 2: Form Info Dokumen -->
            <div id="upload-step-2" style="display: none;">
                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-title">Document Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="doc-upload-title" class="modal-input" placeholder="Enter a descriptive title...">
                </div>
                
                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-category">Category <span style="color: #ef4444;">*</span></label>
                    <select id="doc-upload-category" class="modal-select">
                        <option value="" disabled selected>Select category</option>
                        <option value="Manual">Manual</option>
                        <option value="Work Procedure">Work Procedure</option>
                        <option value="Work Instruction">Work Instruction</option>
                        <option value="Critical Check Point">Critical Check Point</option>
                        <option value="Visual Crimping Terminal">Visual Crimping Terminal</option>
                        <option value="Master Form">Master Form</option>
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-number">Manual Document Number</label>
                    <input type="text" id="doc-upload-number" class="modal-input" placeholder="e.g., WIP-0001">
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-desc">Description <span style="color: #ef4444;">*</span></label>
                    <textarea id="doc-upload-desc" class="modal-textarea" placeholder="Brief description..."></textarea>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-date-created">Document Date Created</label>
                    <input type="date" id="doc-upload-date-created" class="modal-input">
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-date-expiry">Document Expiry Date</label>
                    <input type="date" id="doc-upload-date-expiry" class="modal-input">
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-type">Document Type <span style="color: #ef4444;">*</span></label>
                    <select id="doc-upload-type" class="modal-select">
                        <option value="" disabled selected>Select document type</option>
                        <option value="Internal">Internal</option>
                        <option value="External">External</option>
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-access">Document Access Setting <span style="color: #ef4444;">*</span></label>
                    <select id="doc-upload-access" class="modal-select">
                        <option value="" disabled selected>Select access setting</option>
                        <option value="Allow Download">Allow Download</option>
                        <option value="View-only">View-only</option>
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-upload-keywords-input">Keywords (type and press Enter)</label>
                    <div class="tags-input-container" id="keywords-container">
                        <input type="text" id="doc-upload-keywords-input" class="tags-input" placeholder="e.g. report, Q2, finance...">
                    </div>
                    <input type="hidden" id="doc-upload-keywords">
                </div>

                <!-- Field hidden/internal buat JS nentuin lokasi dokumen -->
                <div class="modal-form-group" id="dept-form-group" style="display: none;">
                    <label class="modal-label" for="doc-upload-dept">Department</label>
                    <select id="doc-upload-dept" class="modal-select" onchange="updateFolderOptions()">
                        <!-- Diisi dinamis -->
                    </select>
                </div>

                <div class="modal-form-group" id="folder-form-group" style="display: none;">
                    <label class="modal-label" for="doc-upload-folder">Folder</label>
                    <select id="doc-upload-folder" class="modal-select">
                        <!-- Diisi dinamis -->
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label">Security Level <span style="color: #ef4444;">*</span></label>
                    <div class="security-cards-group">
                        <div class="security-card-option" id="security-card-open" data-value="Open" onclick="selectSecurityLevel('Open')">
                            <i data-lucide="shield-check" class="card-icon"></i>
                            Open
                        </div>
                        <div class="security-card-option" id="security-card-confidential" data-value="Confidential" onclick="selectSecurityLevel('Confidential')">
                            <i data-lucide="shield-alert" class="card-icon"></i>
                            Confidential
                        </div>
                        <div class="security-card-option" id="security-card-topsecret" data-value="Top Secret" onclick="selectSecurityLevel('Top Secret')">
                            <i data-lucide="shield" class="card-icon"></i>
                            Top Secret
                        </div>
                    </div>
                    <div id="security-helper-msg" class="security-helper-text">Accessible by all users in the IT department.</div>
                    <input type="hidden" id="doc-upload-status" value="Open">
                </div>

                <!-- Bagian User Khusus (ditampilin kalo Confidential / Top Secret) -->
                <div class="modal-form-group" id="authorized-users-section" style="display: none;">
                    <div class="authorized-users-header">
                        <span class="authorized-users-title">AUTHORIZED USERS</span>
                        <p class="authorized-users-subtitle">Search and select users from any department who may access this confidential document.</p>
                    </div>
                    <div class="authorized-users-search-wrap">
                        <input
                            type="text"
                            id="authorized-users-search"
                            class="authorized-users-search-input"
                            placeholder="Search by name, department, or role..."
                            autocomplete="off"
                        >
                        <div id="authorized-users-dropdown" class="authorized-users-dropdown" style="display: none;"></div>
                    </div>
                    <!-- Tag User Terpilih -->
                    <div id="authorized-users-tags" class="authorized-users-tags-wrap">
                        <!-- Tag diisi JS -->
                    </div>
                    <p class="authorized-users-count" id="authorized-users-count">No users selected</p>
                    <input type="hidden" id="doc-upload-authorized-users">
                </div>
            </div>

            <!-- Step 3: Konfirmasi & Submit -->
            <div id="upload-step-3" style="display: none;">
                
                <div class="confirm-section">
                    <h5 class="confirm-section-title">ATTACHED FILE</h5>
                    <div class="confirm-file-preview"
                         id="confirm-file-preview-box"
                         onclick="previewAttachedFile()"
                         title="Click to preview this document"
                         style="cursor: pointer;">
                        <div class="file-icon-large">
                            <i data-lucide="file-text" class="text-blue-500"></i>
                            <span class="file-ext-badge" id="confirm-file-ext-badge">PDF</span>
                        </div>
                        <div class="file-mock-lines">
                            <div class="mock-line" style="width: 100%;"></div>
                            <div class="mock-line" style="width: 80%;"></div>
                            <div class="mock-line" style="width: 60%;"></div>
                            <div class="mock-line" style="width: 40%;"></div>
                        </div>
                    </div>
                    <div class="confirm-file-item"
                         id="confirm-file-item"
                         onclick="previewAttachedFile()"
                         title="Click to preview this document"
                         style="cursor: pointer;">
                        <i data-lucide="file" class="file-icon-small"></i>
                        <div class="file-item-info">
                            <p class="file-item-name" id="confirm-filename">-</p>
                            <p class="file-item-desc" id="confirm-file-desc">Click to preview before uploading</p>
                        </div>
                        <i data-lucide="eye" style="width: 16px; height: 16px; color: #3b82f6; margin-right: 0.5rem;"></i>
                        <span class="file-ext-pill" id="confirm-file-ext-pill">PDF</span>
                    </div>
                </div>

                <div class="confirm-section">
                    <h5 class="confirm-section-title">DOCUMENT DETAILS</h5>
                    <div class="confirm-details-card">
                        <div class="confirm-details-header">
                            <h4 id="confirm-title">Example A</h4>
                            <p id="confirm-category-sub">Policy Documents</p>
                            <div class="confirm-badges">
                                <span class="badge-outline badge-purple"><i data-lucide="upload-cloud"></i> Uploaded</span>
                                <span class="badge-outline badge-green" id="confirm-security-badge"><i data-lucide="shield-check"></i> <span id="confirm-security">Open</span></span>
                                <span class="badge-outline badge-gray" id="confirm-type">Internal</span>
                            </div>
                        </div>
                        <div class="confirm-details-grid">
                            <div class="detail-group">
                                <label>DEPARTMENT</label>
                                <p id="confirm-dept">IT</p>
                            </div>
                            <div class="detail-group">
                                <label>CATEGORY</label>
                                <p id="confirm-category">Policy Documents</p>
                            </div>
                            <div class="detail-group">
                                <label>CREATOR</label>
                                <p id="confirm-creator">{{ auth()->user()->name ?? 'User' }}</p>
                            </div>
                            <div class="detail-group">
                                <label>MANUAL DOCUMENT NUMBER</label>
                                <p id="confirm-doc-number">-</p>
                            </div>
                            <div class="detail-group">
                                <label>DOCUMENT DATE CREATED</label>
                                <p id="confirm-date-created">-</p>
                            </div>
                            <div class="detail-group">
                                <label>DOCUMENT EXPIRY DATE</label>
                                <p id="confirm-date-expiry">-</p>
                            </div>
                            <div class="detail-group">
                                <label>DOCUMENT TYPE</label>
                                <p id="confirm-doc-type">-</p>
                            </div>
                            <div class="detail-group">
                                <label>ACCESS</label>
                                <p id="confirm-access">-</p>
                            </div>
                            <div class="detail-group full-width">
                                <label>DESCRIPTION</label>
                                <p id="confirm-desc">-</p>
                            </div>
                            <div class="detail-group full-width">
                                <div class="confirm-keywords" id="confirm-keywords-container">
                                    <!-- Tambahan detail (dept, type, exp) -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="confirm-section pin-section">
                    <h5 class="confirm-section-title">PIN VERIFICATION</h5>
                    <p class="pin-subtitle">Enter your 6-digit PIN to confirm your identity and upload.</p>
                    <div class="pin-inputs" id="pin-inputs-container">
                        <input type="password" maxlength="1" class="pin-box">
                        <input type="password" maxlength="1" class="pin-box">
                        <input type="password" maxlength="1" class="pin-box">
                        <input type="password" maxlength="1" class="pin-box">
                        <input type="password" maxlength="1" class="pin-box">
                        <input type="password" maxlength="1" class="pin-box">
                    </div>
                </div>

            </div>

            <!-- Step 4: Loading & Berhasil -->
            <div id="upload-step-4" style="display: none;">
                <!-- Tampilan Loading -->
                <div id="upload-loading-view" class="loading-success-state">
                    <div class="loading-spinner"></div>
                    <h4 class="success-title">Uploading document...</h4>
                    <p class="success-subtitle">Please wait, encrypting your file.</p>
                </div>
                
                <!-- Tampilan Berhasil -->
                <div id="upload-success-view" class="loading-success-state" style="display: none;">
                    <div class="success-icon-wrapper">
                        <i data-lucide="check" style="width: 32px; height: 32px;"></i>
                    </div>
                    <h4 class="success-title">Upload Successful!</h4>
                    <p class="success-subtitle" id="upload-success-msg">Your document has been added to the system.</p>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <footer class="modal-footer" id="modal-footer-btns">
            <button class="modal-btn modal-btn-primary" id="modal-next-btn" onclick="goToNextStep()" disabled>Continue</button>
        </footer>
    </div>
</div>
