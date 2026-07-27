<!-- Create Document Modal -->
<div class="modal-overlay" id="create-modal-overlay">
    <div class="modal-window">
        <header class="modal-header">
            <h3 class="modal-title">Create Document</h3>
            <button class="modal-close-btn" onclick="closeCreateModal()">
                <i data-lucide="x"></i>
            </button>
        </header>

        <!-- Step Indicator -->
        <div class="step-indicator-row">
            <div class="steps-container">
                <div class="step-circle active" id="create-step-1-circle">1</div>
                <div class="step-line" id="create-step-1-line"></div>
                <div class="step-circle" id="create-step-2-circle">2</div>
                <div class="step-line" id="create-step-2-line"></div>
                <div class="step-circle" id="create-step-3-circle">3</div>
            </div>
            <span class="step-label" id="create-step-label-text">Select Template</span>
        </div>

        <!-- Modal Content Areas -->
        <div class="modal-body-content">
            <!-- Step 1 View: Select Template Grid -->
            <div id="create-step-1" style="display: block;">
                <div class="template-grid-container">
                    <div class="template-card-option" id="tpl-card-manual" onclick="selectTemplate('Standard Manual Template')">
                        <div class="tpl-icon-container blue-theme">
                            <i data-lucide="book-open" class="tpl-icon"></i>
                        </div>
                        <div class="tpl-info">
                            <h4 class="tpl-name">Standard Manual Template</h4>
                            <p class="tpl-desc">Format for official operational and user manuals.</p>
                        </div>
                    </div>
                    <div class="template-card-option" id="tpl-card-procedure" onclick="selectTemplate('Work Procedure Template')">
                        <div class="tpl-icon-container orange-theme">
                            <i data-lucide="git-commit" class="tpl-icon"></i>
                        </div>
                        <div class="tpl-info">
                            <h4 class="tpl-name">Work Procedure Template</h4>
                            <p class="tpl-desc">Format detailing corporate work procedures and guidelines.</p>
                        </div>
                    </div>
                    <div class="template-card-option" id="tpl-card-instruction" onclick="selectTemplate('Work Instruction Template')">
                        <div class="tpl-icon-container green-theme">
                            <i data-lucide="list-checks" class="tpl-icon"></i>
                        </div>
                        <div class="tpl-info">
                            <h4 class="tpl-name">Work Instruction Template</h4>
                            <p class="tpl-desc">Step-by-step visual instruction checklists for production.</p>
                        </div>
                    </div>
                </div>
                <input type="hidden" id="selected-template-input" value="">
            </div>

            <!-- Step 2 View: Document Details Form -->
            <div id="create-step-2" style="display: none;">
                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-title">Document Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" id="doc-create-title" class="modal-input" placeholder="Enter a descriptive title...">
                </div>
                
                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-category">Category <span style="color: #ef4444;">*</span></label>
                    <select id="doc-create-category" class="modal-select">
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
                    <label class="modal-label" for="doc-create-number">Manual Document Number</label>
                    <input type="text" id="doc-create-number" class="modal-input" placeholder="e.g., WIP-0001">
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-desc">Description <span style="color: #ef4444;">*</span></label>
                    <textarea id="doc-create-desc" class="modal-textarea" placeholder="Brief description..."></textarea>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-date-created">Document Date Created</label>
                    <input type="date" id="doc-create-date-created" class="modal-input">
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-date-expiry">Document Expiry Date</label>
                    <input type="date" id="doc-create-date-expiry" class="modal-input">
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-type">Document Type <span style="color: #ef4444;">*</span></label>
                    <select id="doc-create-type" class="modal-select">
                        <option value="" disabled selected>Select document type</option>
                        <option value="Internal">Internal</option>
                        <option value="External">External</option>
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-access">Document Access Setting <span style="color: #ef4444;">*</span></label>
                    <select id="doc-create-access" class="modal-select">
                        <option value="" disabled selected>Select access setting</option>
                        <option value="Allow Download">Allow Download</option>
                        <option value="View-only">View-only</option>
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label" for="doc-create-keywords-input">Keywords (type and press Enter)</label>
                    <div class="tags-input-container" id="create-keywords-container">
                        <input type="text" id="doc-create-keywords-input" class="tags-input" placeholder="e.g. report, Q2, finance...">
                    </div>
                    <input type="hidden" id="doc-create-keywords">
                </div>

                <!-- Hidden/Internal destination fields needed by JS to place doc correctly -->
                <div class="modal-form-group" id="create-dept-form-group" style="display: none;">
                    <label class="modal-label" for="doc-create-dept">Department</label>
                    <select id="doc-create-dept" class="modal-select" onchange="updateCreateFolderOptions()">
                        <!-- Filled dynamically -->
                    </select>
                </div>

                <div class="modal-form-group" id="create-folder-form-group" style="display: none;">
                    <label class="modal-label" for="doc-create-folder">Folder</label>
                    <select id="doc-create-folder" class="modal-select">
                        <!-- Filled dynamically -->
                    </select>
                </div>

                <div class="modal-form-group">
                    <label class="modal-label">Security Level <span style="color: #ef4444;">*</span></label>
                    <div class="security-cards-group">
                        <div class="security-card-option" id="create-security-card-open" data-value="Open" onclick="selectCreateSecurityLevel('Open')">
                            <i data-lucide="shield-check" class="card-icon"></i>
                            Open
                        </div>
                        <div class="security-card-option" id="create-security-card-confidential" data-value="Confidential" onclick="selectCreateSecurityLevel('Confidential')">
                            <i data-lucide="shield-alert" class="card-icon"></i>
                            Confidential
                        </div>
                        <div class="security-card-option" id="create-security-card-topsecret" data-value="Top Secret" onclick="selectCreateSecurityLevel('Top Secret')">
                            <i data-lucide="shield" class="card-icon"></i>
                            Top Secret
                        </div>
                    </div>
                    <div id="create-security-helper-msg" class="security-helper-text">Accessible by all users in the department.</div>
                    <input type="hidden" id="doc-create-status" value="Open">
                </div>
            </div>

            <!-- Step 3 View: Confirmation & Submit -->
            <div id="create-step-3" style="display: none;">
                <div class="confirm-section">
                    <h5 class="confirm-section-title">SELECTED TEMPLATE</h5>
                    <div class="confirm-file-preview">
                        <div class="file-icon-large">
                            <i data-lucide="file-plus" class="text-blue-500"></i>
                            <span class="file-ext-badge" id="confirm-create-template-badge">TEMPLATE</span>
                        </div>
                        <div class="file-mock-lines">
                            <div class="mock-line" style="width: 100%;"></div>
                            <div class="mock-line" style="width: 80%;"></div>
                            <div class="mock-line" style="width: 60%;"></div>
                            <div class="mock-line" style="width: 40%;"></div>
                        </div>
                    </div>
                    <div class="confirm-file-item">
                        <i data-lucide="file-plus" class="file-icon-small"></i>
                        <div class="file-item-info">
                            <p class="file-item-name" id="confirm-create-template-name">Template Name</p>
                            <p class="file-item-desc">System Generated Document - Ready to create</p>
                        </div>
                        <span class="file-ext-pill" style="background: #dbeafe; color: #1e40af;">TXT</span>
                    </div>
                </div>

                <div class="confirm-section">
                    <h5 class="confirm-section-title">DOCUMENT DETAILS</h5>
                    <div class="confirm-details-card">
                        <div class="confirm-details-header">
                            <h4 id="confirm-create-title">Title</h4>
                            <p id="confirm-create-category-sub">Category</p>
                            <div class="confirm-badges">
                                <span class="badge-outline badge-blue"><i data-lucide="file-plus-2"></i> Created</span>
                                <span class="badge-outline badge-green" id="confirm-create-security-badge"><i data-lucide="shield-check"></i> <span id="confirm-create-security">Open</span></span>
                                <span class="badge-outline badge-gray" id="confirm-create-type">Internal</span>
                            </div>
                        </div>
                        <div class="confirm-details-grid">
                            <div class="detail-group">
                                <label>DEPARTMENT</label>
                                <p id="confirm-create-dept">IT</p>
                            </div>
                            <div class="detail-group">
                                <label>CATEGORY</label>
                                <p id="confirm-create-category">Manual</p>
                            </div>
                            <div class="detail-group">
                                <label>CREATOR</label>
                                <p id="confirm-create-creator">{{ auth()->user()->name ?? 'User' }}</p>
                            </div>
                            <div class="detail-group">
                                <label>MANUAL DOCUMENT NUMBER</label>
                                <p id="confirm-create-doc-number">-</p>
                            </div>
                            <div class="detail-group">
                                <label>DOCUMENT DATE CREATED</label>
                                <p id="confirm-create-date-created">-</p>
                            </div>
                            <div class="detail-group">
                                <label>DOCUMENT EXPIRY DATE</label>
                                <p id="confirm-create-date-expiry">-</p>
                            </div>
                            <div class="detail-group">
                                <label>DOCUMENT TYPE</label>
                                <p id="confirm-create-doc-type">-</p>
                            </div>
                            <div class="detail-group">
                                <label>ACCESS</label>
                                <p id="confirm-create-access">-</p>
                            </div>
                            <div class="detail-group full-width">
                                <label>DESCRIPTION</label>
                                <p id="confirm-create-desc">-</p>
                            </div>
                            <div class="detail-group full-width">
                                <div class="confirm-keywords" id="confirm-create-keywords-container">
                                    <!-- badges injected via js -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="confirm-section pin-section">
                    <h5 class="confirm-section-title">PIN VERIFICATION</h5>
                    <p class="pin-subtitle">Enter your 6-digit PIN to confirm your identity and create.</p>
                    <div class="pin-inputs" id="create-pin-inputs-container">
                        <input type="password" maxlength="1" class="pin-box create-pin-box">
                        <input type="password" maxlength="1" class="pin-box create-pin-box">
                        <input type="password" maxlength="1" class="pin-box create-pin-box">
                        <input type="password" maxlength="1" class="pin-box create-pin-box">
                        <input type="password" maxlength="1" class="pin-box create-pin-box">
                        <input type="password" maxlength="1" class="pin-box create-pin-box">
                    </div>
                </div>
            </div>

            <!-- Step 4 View: Loading & Success -->
            <div id="create-step-4" style="display: none;">
                <!-- Loading View -->
                <div id="create-loading-view" class="loading-success-state">
                    <div class="loading-spinner"></div>
                    <h4 class="success-title">Creating document...</h4>
                    <p class="success-subtitle">Please wait while we generate and secure your document.</p>
                </div>
                
                <!-- Success View -->
                <div id="create-success-view" class="loading-success-state" style="display: none;">
                    <div class="success-icon-wrapper" style="background-color: #dbeafe; color: #1e40af;">
                        <i data-lucide="check" style="width: 32px; height: 32px;"></i>
                    </div>
                    <h4 class="success-title">Document Created Successfully!</h4>
                    <p class="success-subtitle" id="create-success-msg">Your document has been added successfully.</p>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <footer class="modal-footer" id="create-modal-footer-btns">
            <button class="modal-btn modal-btn-secondary" id="create-modal-back-btn" onclick="goToPreviousStepCreate()" style="display: none;">Back</button>
            <button class="modal-btn modal-btn-primary" id="create-modal-next-btn" onclick="goToNextStepCreate()" disabled>Continue</button>
        </footer>
    </div>
</div>
