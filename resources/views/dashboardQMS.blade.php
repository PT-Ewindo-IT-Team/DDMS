<!DOCTYPE html>
<html lang="en">
<head>
    @include('components.dashboard-head-assets', ['title' => 'DocArchive - Digital Document Management Solution'])
</head>
<body>
    @include('components.dashboard-topbar', ['defaultRole' => 'QMS'])

    <!-- Main Workspace -->
    <main class="main-container">
        <!-- Navigation Tabs -->
        <div class="tabs-wrapper">
            <div class="tabs-container">
                <button class="tab-btn active" onclick="switchTab('dashboard', this)">Dashboard</button>
                <button class="tab-btn" onclick="switchTab('my documents', this)">My Documents</button>
                <button class="tab-btn" onclick="switchTab('request', this)">Request</button>
            </div>
        </div>

        <!-- Stats Cards Grid -->
        <section class="stats-grid">
            <!-- Total Documents -->
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">TOTAL DOCUMENTS</span>
                    <span class="stat-value">{{ $stats['total_documents'] }}</span>
                </div>
                <div class="stat-icon-wrapper blue-theme">
                    <i data-lucide="file-text" class="stat-icon"></i>
                </div>
            </div>

            <!-- Open -->
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">OPEN</span>
                    <span class="stat-value">{{ $stats['open'] }}</span>
                </div>
                <div class="stat-icon-wrapper green-theme">
                    <i data-lucide="shield-check" class="stat-icon"></i>
                </div>
            </div>

            <!-- Confidential -->
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">CONFIDENTIAL</span>
                    <span class="stat-value">{{ $stats['confidential'] }}</span>
                </div>
                <div class="stat-icon-wrapper yellow-theme">
                    <i data-lucide="shield-alert" class="stat-icon"></i>
                </div>
            </div>

            <!-- Top Secret -->
            <div class="stat-card">
                <div class="stat-info">
                    <span class="stat-label">TOP SECRET</span>
                    <span class="stat-value">{{ $stats['top_secret'] }}</span>
                </div>
                <div class="stat-icon-wrapper red-theme">
                    <i data-lucide="shield" class="stat-icon"></i>
                </div>
            </div>
        </section>

        <!-- Quick Actions Row -->
        <section class="quick-actions-row">
            <button class="action-card">
                <div class="action-icon-container">
                    <i data-lucide="file-plus-2" class="action-icon"></i>
                </div>
                <div class="action-details">
                    <span class="action-title">Create Document</span>
                    <span class="action-subtitle">Use a department template</span>
                </div>
            </button>

            <button class="action-card">
                <div class="action-icon-container">
                    <i data-lucide="file-up" class="action-icon"></i>
                </div>
                <div class="action-details">
                    <span class="action-title">Upload Document</span>
                    <span class="action-subtitle">PDF only</span>
                </div>
            </button>
        </section>

        <!-- Department Toggles -->
        <div class="quick-toggle-row">
            <div class="toggle-group">
                <button class="toggle-btn active" data-filter="all">
                    <i data-lucide="building" class="toggle-btn-icon"></i>
                    All Department
                </button>
                <button class="toggle-btn" data-filter="my">
                    My Department
                </button>
                <button class="toggle-btn" data-filter="for-me">
                    <i data-lucide="user" class="toggle-btn-icon"></i>
                    For Me <span class="for-me-count-badge" id="for-me-counter" style="display: none;">0</span>
                </button>
            </div>
        </div>

        <!-- Filters & Action Bar -->
        <section class="filters-bar">
            <div class="search-box-wrapper">
                <i data-lucide="search" class="search-icon"></i>
                <input type="text" id="search-input" placeholder="Search by title or document number..." autocomplete="off">
            </div>
            <div class="filter-dropdown-wrapper">
                <select id="status-filter">
                    <option value="">All Statuses</option>
                    <option value="Open">Open</option>
                    <option value="Confidential">Confidential</option>
                    <option value="Top Secret">Top Secret</option>
                </select>
            </div>
            <div class="expand-collapse-buttons">
                <button id="btn-expand-all" class="outline-btn">Expand all</button>
                <button id="btn-collapse-all" class="outline-btn">Collapse</button>
            </div>
        </section>

        <!-- Empty State Card -->
        <div class="empty-state-card" id="empty-state">
            <div class="empty-state-content">
                <i data-lucide="inbox" class="empty-state-icon"></i>
                <h4 class="empty-state-title">No shared documents</h4>
                <p class="empty-state-text">Documents shared with you from other departments will appear here.</p>
            </div>
        </div>

        <!-- Department List Accordion -->
        <section class="departments-accordion-list" id="departments-list">
        </section>

        <!-- For Me Section -->
        <section id="for-me-section" style="display: none; margin-top: 1rem;">
            <!-- Search & Filters Row -->
            <div class="for-me-search-bar" style="margin-bottom: 1.5rem; display: flex; gap: 1rem; align-items: center;">
                <div class="search-box-wrapper" style="flex: 1;">
                    <i data-lucide="search" class="search-icon"></i>
                    <input type="text" id="for-me-search-input" placeholder="Search title or document number..." autocomplete="off">
                </div>
            </div>

            <!-- Documents List Container -->
            <div class="for-me-list" id="for-me-list-container">
                <!-- Filled dynamically via JS -->
            </div>
        </section>

        <!-- My Documents Section -->
        <section id="my-documents-section" style="display: none; margin-top: 1rem;">
            <!-- Search & Filters Row -->
            <div class="filters-bar" style="margin-bottom: 1.5rem; display: flex; gap: 1rem; align-items: center;">
                <div class="search-box-wrapper" style="flex: 1;">
                    <i data-lucide="search" class="search-icon"></i>
                    <input type="text" id="my-search-input" placeholder="Search by title or document number..." autocomplete="off">
                </div>
                <div class="filter-dropdown-wrapper">
                    <select id="my-category-filter">
                        <option value="">All Categories</option>
                        <option value="Manual">Manual</option>
                        <option value="Work Procedure">Work Procedure</option>
                        <option value="Work Instruction">Work Instruction</option>
                        <option value="Critical Check Point">Critical Check Point</option>
                        <option value="Visual Crimping Terminal">Visual Crimping Terminal</option>
                        <option value="Master Form">Master Form</option>
                    </select>
                </div>
                <div class="filter-dropdown-wrapper">
                    <select id="my-type-filter">
                        <option value="">All Types</option>
                        <option value="Created">Created</option>
                        <option value="Uploaded">Uploaded</option>
                    </select>
                </div>
                <div class="filter-dropdown-wrapper">
                    <select id="my-security-filter">
                        <option value="">All Security</option>
                        <option value="Open">Open</option>
                        <option value="Confidential">Confidential</option>
                        <option value="Top Secret">Top Secret</option>
                    </select>
                </div>
            </div>

            <!-- Documents Table -->
            <div class="my-documents-table-wrapper">
                <table class="my-documents-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Category</th>
                            <th>Security</th>
                            <th>Type</th>
                            <th>Last Seen</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="my-documents-tbody">
                        <!-- Filled dynamically -->
                    </tbody>
                </table>
                <div class="my-documents-footer">
                    <span id="my-documents-count">0 documents</span>
                </div>
            </div>
        </section>

        <!-- Request Section -->
        <section id="request-section" style="display: none; margin-top: 1rem;">
            <!-- Sub Tabs + New Request Button -->
            <div class="request-toolbar">
                <div class="toggle-group" id="request-subtabs">
                    <button class="toggle-btn" data-request-view="my" onclick="switchRequestSubtab('my', this)">
                        <i data-lucide="clipboard-list" class="toggle-btn-icon"></i>
                        My Requests
                    </button>
                    <button class="toggle-btn active" data-request-view="pending" onclick="switchRequestSubtab('pending', this)">
                        <i data-lucide="check-square" class="toggle-btn-icon"></i>
                        Pending Approval
                        <span class="request-count-badge" id="request-pending-badge" style="display: none;">0</span>
                    </button>
                    <button class="toggle-btn" data-request-view="updated" onclick="switchRequestSubtab('updated', this)">
                        <i data-lucide="file-text" class="toggle-btn-icon"></i>
                        Updated Documents
                    </button>
                </div>

                <button class="new-request-btn" onclick="openNewRequestModal()">
                    <i data-lucide="send" class="btn-icon"></i>
                    New Request
                </button>
            </div>

            <!-- My Requests View -->
            <div id="request-my-view" style="display: none; flex-direction: column; width: 100%;">
                <div id="request-my-filters" class="request-filters-bar" style="display: none; gap: 1.5rem; margin-bottom: 1.5rem; align-items: flex-end;">
                    <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                        <label for="request-my-type-filter" style="font-size: 0.85rem; font-weight: 600; color: #475569;">Request Type</label>
                        <div class="filter-dropdown-wrapper">
                            <select id="request-my-type-filter" style="min-width: 180px;" onchange="renderMyRequestsTable()">
                                <option value="">All Types</option>
                                <option value="New Document">New Document</option>
                                <option value="Revision">Revision</option>
                                <option value="Copy Document">Copy Document</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 0.35rem;">
                        <label for="request-my-month-filter" style="font-size: 0.85rem; font-weight: 600; color: #475569;">Month</label>
                        <div class="filter-dropdown-wrapper">
                            <select id="request-my-month-filter" style="min-width: 180px;" onchange="renderMyRequestsTable()">
                                <option value="">All Months</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="request-my-table-wrapper" class="my-documents-table-wrapper" style="display: none;">
                    <table class="my-documents-table">
                        <thead>
                            <tr>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Request Date</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Document Name</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Request Type</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent; text-align: center;">Approval Chain</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Status</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent; text-align: center; width: 80px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="request-my-tbody">
                            <!-- Dynamically populated -->
                        </tbody>
                    </table>
                </div>

                <div class="empty-state-card" id="request-my-empty" style="display: flex; width: 100%;">
                    <div class="empty-state-content">
                        <i data-lucide="inbox" class="empty-state-icon"></i>
                        <h4 class="empty-state-title">No requests yet</h4>
                        <p class="empty-state-text">Requests you submit will appear here.</p>
                    </div>
                </div>
            </div>

            <!-- Pending Approval View -->
            <div id="request-pending-view" style="display: none; flex-direction: column; width: 100%;">
                <div id="request-pending-table-wrapper" class="my-documents-table-wrapper" style="display: none;">
                    <table class="my-documents-table">
                        <thead>
                            <tr>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Request Date</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Requested By</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Document Name</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent;">Request Type</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent; text-align: center;">Approval Chain</th>
                                <th style="text-transform: none; font-weight: 600; color: #475569; background-color: transparent; text-align: center; width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="request-pending-tbody">
                            <!-- Dynamically populated -->
                        </tbody>
                    </table>
                </div>
                <div class="empty-state-card" id="request-pending-empty" style="display: flex; width: 100%;">
                    <div class="empty-state-content">
                        <i data-lucide="square-check" class="empty-state-icon"></i>
                        <h4 class="empty-state-title">All clear</h4>
                        <p class="empty-state-text">No requests awaiting action</p>
                    </div>
                </div>
            </div>

            <!-- Updated Documents View -->
            <div class="empty-state-card" id="request-updated-view">
                <div class="empty-state-content">
                    <i data-lucide="file-clock" class="empty-state-icon"></i>
                    <h4 class="empty-state-title">No updated documents</h4>
                    <p class="empty-state-text">Documents updated through approved requests will appear here.</p>
                </div>
            </div>
        </section>
    </main>

    @include('components.dashboard-modals')

    <!-- Custom JavaScript -->
    <script>
        const currentUserName = "{{ auth()->user()->name ?? 'User' }}";
        const currentUserId = {{ $currentUserId ?? 'null' }};
        const currentUserRole = "{{ auth()->user()->role ?? 'QMS' }}";
        const currentUserHasPin = @json((bool) auth()->user()->pin);
        window.DDMS = {
            currentUserDepartment: @json($currentUserDepartment),
            departments: @json($departments),
        };
        window.allDocuments = [];
        window.forMeDocuments = [];

        // View/Edit/Delete Document Helpers
        // viewMyDoc() ada di public/js/dashboard-shared.js — sama untuk semua dashboard.

        function renderMyDocumentsTable() {
            const tbody = document.getElementById('my-documents-tbody');
            if (!tbody) return;
            
            tbody.innerHTML = '';
            
            const query = document.getElementById('my-search-input').value.toLowerCase().trim();
            const category = document.getElementById('my-category-filter').value;
            const security = document.getElementById('my-security-filter').value;
            const type = document.getElementById('my-type-filter').value;
            
            const filteredDocs = window.allDocuments.filter(doc => {
                const matchesQuery = doc.title.toLowerCase().includes(query) || 
                                     doc.document_code.toLowerCase().includes(query);
                                     
                const matchesCategory = !category || doc.category === category;
                const matchesSecurity = !security || doc.security_level === security;
                const matchesType = !type || (doc.source_type || 'Uploaded') === type;
                
                return matchesQuery && matchesCategory && matchesSecurity && matchesType;
            });
            
            if (filteredDocs.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                            No documents found matching filters.
                        </td>
                    </tr>
                `;
            } else {
                filteredDocs.forEach(doc => {
                    const tr = document.createElement('tr');
                    
                    const docCell = `
                        <div class="doc-cell">
                            <span class="doc-title-text downloadable-title" onclick="viewMyDoc(${doc.id})">${doc.title}</span>
                            <span class="doc-subtitle-code">${doc.document_code}</span>
                        </div>
                    `;
                    
                    let securityBadge = '';
                    if (doc.security_level === 'Open') {
                        securityBadge = `<span class="badge-outline badge-green"><i data-lucide="shield-check" style="width: 14px; height: 14px;"></i> Open</span>`;
                    } else if (doc.security_level === 'Confidential') {
                        securityBadge = `<span class="badge-outline badge-orange"><i data-lucide="shield-alert" style="width: 14px; height: 14px;"></i> Confidential</span>`;
                    } else {
                        securityBadge = `<span class="badge-outline badge-red"><i data-lucide="shield" style="width: 14px; height: 14px;"></i> Top Secret</span>`;
                    }
                    
                    let typeBadge = '';
                    if ((doc.source_type || 'Uploaded') === 'Created') {
                        typeBadge = `<span class="badge-outline badge-blue"><i data-lucide="file-plus-2" style="width: 14px; height: 14px;"></i> Created</span>`;
                    } else {
                        typeBadge = `<span class="badge-outline badge-purple"><i data-lucide="upload-cloud" style="width: 14px; height: 14px;"></i> Uploaded</span>`;
                    }
                    
                    let lastSeen = '—';
                    if (doc.updated_at) {
                        const dateObj = new Date(doc.updated_at);
                        lastSeen = dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                    }
                    
                    const deleteBtnHTML = doc.can_delete
                        ? `<button class="action-icon-btn delete-btn-action" onclick="deleteMyDoc(${doc.id})" title="Delete Document">
                               <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                           </button>`
                        : '';

                    const actionsCell = `
                        <div class="action-cell">
                            <button class="action-icon-btn" onclick="viewMyDoc(${doc.id})" title="View Details">
                                <i data-lucide="eye" style="width: 16px; height: 16px;"></i>
                            </button>
                            <button class="action-icon-btn" onclick="editMyDoc(${doc.id})" title="Edit Document">
                                <i data-lucide="edit-3" style="width: 16px; height: 16px;"></i>
                            </button>
                            ${deleteBtnHTML}
                        </div>
                    `;
                    
                    tr.innerHTML = `
                        <td>${docCell}</td>
                        <td>${doc.category || 'N/A'}</td>
                        <td>${securityBadge}</td>
                        <td>${typeBadge}</td>
                        <td style="color: #64748b; font-size: 0.85rem;">${lastSeen}</td>
                        <td>${actionsCell}</td>
                    `;
                    tbody.appendChild(tr);
                });
            }
            
            document.getElementById('my-documents-count').textContent = `${filteredDocs.length} documents`;
            lucide.createIcons();
        }

        // Create Modal helper methods
        let currentCreateStep = 1;
        let selectedCreateTemplate = '';
        let createKeywordTags = [];

        function resetCreateModal() {
            currentCreateStep = 1;
            selectedCreateTemplate = '';
            createKeywordTags = [];
            
            // Reset circles & lines
            document.getElementById('create-step-1-circle').className = 'step-circle active';
            document.getElementById('create-step-2-circle').className = 'step-circle';
            document.getElementById('create-step-3-circle').className = 'step-circle';
            document.getElementById('create-step-1-line').className = 'step-line';
            document.getElementById('create-step-2-line').className = 'step-line';
            
            document.getElementById('create-step-label-text').textContent = 'Select Template';
            
            // Views
            document.getElementById('create-step-1').style.display = 'block';
            document.getElementById('create-step-2').style.display = 'none';
            document.getElementById('create-step-3').style.display = 'none';
            document.getElementById('create-step-4').style.display = 'none';
            document.getElementById('create-loading-view').style.display = 'block';
            document.getElementById('create-success-view').style.display = 'none';

            // Reset template cards
            document.querySelectorAll('.template-card-option').forEach(c => c.classList.remove('active'));
            document.getElementById('selected-template-input').value = '';

            // Reset inputs
            document.getElementById('doc-create-title').value = '';
            document.getElementById('doc-create-category').value = '';
            document.getElementById('doc-create-number').value = '';
            document.getElementById('doc-create-desc').value = '';
            document.getElementById('doc-create-type').value = '';
            document.getElementById('doc-create-access').value = '';
            document.getElementById('doc-create-keywords').value = '';
            document.getElementById('doc-create-keywords-input').value = '';
            
            const kwContainer = document.getElementById('create-keywords-container');
            if (kwContainer) {
                const tags = kwContainer.querySelectorAll('.tag-badge');
                tags.forEach(t => t.remove());
            }

            // Sengaja dikosongkan — ini tanggal dokumen aslinya dibuat,
            // bukan tanggal upload. User yang isi manual.
            document.getElementById('doc-create-date-created').value = '';
            document.getElementById('doc-create-date-expiry').value = '';

            // Reset footer button HTML
            const footer = document.getElementById('create-modal-footer-btns');
            footer.innerHTML = `
                <button class="modal-btn modal-btn-secondary" id="create-modal-back-btn" onclick="goToPreviousStepCreate()" style="display: none;">Back</button>
                <button class="modal-btn modal-btn-primary" id="create-modal-next-btn" onclick="goToNextStepCreate()" disabled>Continue</button>
            `;
            
            setupCreateModalDepartmentOptions();

            const openCard = document.getElementById('create-security-card-open');
            if (openCard) openCard.classList.remove('disabled');
            selectCreateSecurityLevel('Open');
        }

        function selectCreateSecurityLevel(level) {

            document.querySelectorAll('#create-step-2 .security-card-option').forEach(c => c.classList.remove('active'));
            
            let activeCard = null;
            let helperText = '';
            
            if (level === 'Open') {
                activeCard = document.getElementById('create-security-card-open');
                helperText = 'Accessible by all users in the department.';
            } else if (level === 'Confidential') {
                activeCard = document.getElementById('create-security-card-confidential');
                helperText = 'Accessible by PIC, Managers, and QMS users.';
            } else if (level === 'Top Secret') {
                activeCard = document.getElementById('create-security-card-topsecret');
                helperText = 'Accessible only by Managers and QMS users.';
            }

            if (activeCard) activeCard.classList.add('active');
            document.getElementById('create-security-helper-msg').textContent = helperText;
            document.getElementById('doc-create-status').value = level;
        }

        function goToPreviousStepCreate() {
            if (currentCreateStep === 2) {
                currentCreateStep = 1;
                document.getElementById('create-step-2').style.display = 'none';
                document.getElementById('create-step-1').style.display = 'block';
                
                document.getElementById('create-step-2-circle').className = 'step-circle';
                document.getElementById('create-step-1-line').className = 'step-line';
                document.getElementById('create-step-label-text').textContent = 'Select Template';
                
                document.getElementById('create-modal-back-btn').style.display = 'none';
                document.getElementById('create-modal-next-btn').disabled = false;
            } else if (currentCreateStep === 3) {
                currentCreateStep = 2;
                document.getElementById('create-step-3').style.display = 'none';
                document.getElementById('create-step-2').style.display = 'block';
                
                document.getElementById('create-step-3-circle').className = 'step-circle';
                document.getElementById('create-step-2-line').className = 'step-line';
                document.getElementById('create-step-label-text').textContent = 'Document Details';
                
                document.getElementById('create-modal-next-btn').style.display = 'inline-flex';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            lucide.createIcons();
            
            window.allDocuments = [];
            // Render existing documents from DB
            @foreach($documents as $doc)
                const docData_{{ $doc->id }} = @json($doc);
                const creatorName_{{ $doc->id }} = "{{ $doc->creator->name ?? 'System' }}";
                docData_{{ $doc->id }}.creator_name = creatorName_{{ $doc->id }};
                const lastSeenName_{{ $doc->id }} = "{{ $doc->lastSeenBy->name ?? '' }}";
                docData_{{ $doc->id }}.last_seen_by_name = lastSeenName_{{ $doc->id }};
                
                const deptName_{{ $doc->id }} = "{{ $doc->department ?? 'General' }}";
                const catWithSec_{{ $doc->id }} = "{{ $doc->category ?? 'Uncategorized' }}";

                addDocumentToDOM(docData_{{ $doc->id }}, deptName_{{ $doc->id }}, catWithSec_{{ $doc->id }}, false);
                window.allDocuments.push(docData_{{ $doc->id }});
            @endforeach

            // Initial fetch of For Me documents to show count badge
            fetchForMeDocuments();

            // Bind input event to For Me search box
            const forMeSearchInput = document.getElementById('for-me-search-input');
            if (forMeSearchInput) {
                forMeSearchInput.addEventListener('input', renderForMeDocuments);
            }

            // Setup Search and Filter Handlers
            const searchInput = document.getElementById('search-input');
            const statusFilter = document.getElementById('status-filter');
            
            if (searchInput) searchInput.addEventListener('input', filterDashboard);
            if (statusFilter) statusFilter.addEventListener('change', filterDashboard);

            // Setup My Documents search/filter listeners
            const mySearch = document.getElementById('my-search-input');
            const myCategory = document.getElementById('my-category-filter');
            const mySecurity = document.getElementById('my-security-filter');
            const myType = document.getElementById('my-type-filter');
            
            if (mySearch) mySearch.addEventListener('input', renderMyDocumentsTable);
            if (myCategory) myCategory.addEventListener('change', renderMyDocumentsTable);
            if (mySecurity) mySecurity.addEventListener('change', renderMyDocumentsTable);
            if (myType) myType.addEventListener('change', renderMyDocumentsTable);

            // Create Keywords Tag Input Logic
            const createKeywordsInput = document.getElementById('doc-create-keywords-input');
            const createKeywordsContainer = document.getElementById('create-keywords-container');
            
            if (createKeywordsInput) {
                createKeywordsInput.addEventListener('input', function(e) {
                    if (this.value.includes(',')) {
                        const parts = this.value.split(/,+/);
                        for (let i = 0; i < parts.length - 1; i++) {
                            const tag = parts[i].trim();
                            if (tag && !createKeywordTags.includes(tag)) {
                                createKeywordTags.push(tag);
                                const span = document.createElement('span');
                                span.className = 'tag-badge';
                                span.innerHTML = `${tag} <i data-lucide="x" class="tag-remove" onclick="removeCreateTag('${tag}')"></i>`;
                                createKeywordsContainer.insertBefore(span, createKeywordsInput);
                                lucide.createIcons();
                            }
                        }
                        this.value = parts[parts.length - 1];
                        document.getElementById('doc-create-keywords').value = createKeywordTags.join(',');
                    }
                });

                createKeywordsInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const tag = this.value.trim();
                        if (tag && !createKeywordTags.includes(tag)) {
                            createKeywordTags.push(tag);
                            const span = document.createElement('span');
                            span.className = 'tag-badge';
                            span.innerHTML = `${tag} <i data-lucide="x" class="tag-remove" onclick="removeCreateTag('${tag}')"></i>`;
                            createKeywordsContainer.insertBefore(span, createKeywordsInput);
                            this.value = '';
                            document.getElementById('doc-create-keywords').value = createKeywordTags.join(',');
                            lucide.createIcons();
                        }
                    }
                });
            }

            // Bind click to existing Action cards
            document.querySelectorAll('.action-card').forEach(card => {
                const titleText = card.querySelector('.action-title');
                if (titleText && titleText.textContent.trim() === 'Upload Document') {
                    card.addEventListener('click', openUploadModal);
                } else if (titleText && titleText.textContent.trim() === 'Create Document') {
                    card.addEventListener('click', openCreateModal);
                }
            });

            // Setup drag & drop dropzone
            const dropZone = document.getElementById('drop-zone');
            if (dropZone) {
                dropZone.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.classList.add('dragover');
                });

                dropZone.addEventListener('dragleave', function() {
                    this.classList.remove('dragover');
                });

                dropZone.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.classList.remove('dragover');
                    if (e.dataTransfer.files.length > 0) {
                        handleFileSelection(e.dataTransfer.files[0]);
                    }
                });
            }

            const fileInput = document.getElementById('upload-file-input');
            if (fileInput) {
                fileInput.addEventListener('change', function(e) {
                    if (e.target.files.length > 0) {
                        handleFileSelection(e.target.files[0]);
                    }
                });
            }

            // Setup Toggle Tab Handlers
            const toggleButtons = document.querySelectorAll('.quick-toggle-row .toggle-btn');
            toggleButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    toggleButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    
                    const isForMe = this.getAttribute('data-filter') === 'for-me';
                    const filtersBar = document.querySelector('.filters-bar');
                    const deptsList = document.getElementById('departments-list');
                    const emptyState = document.getElementById('empty-state');
                    const forMeSection = document.getElementById('for-me-section');
                    
                    if (isForMe) {
                        if (filtersBar) filtersBar.style.display = 'none';
                        if (deptsList) deptsList.style.display = 'none';
                        if (emptyState) emptyState.style.display = 'none';
                        if (forMeSection) forMeSection.style.display = 'block';
                        renderForMeDocuments();
                    } else {
                        if (filtersBar) filtersBar.style.display = 'flex';
                        if (deptsList) deptsList.style.display = 'block';
                        if (emptyState) emptyState.style.display = 'none';
                        if (forMeSection) forMeSection.style.display = 'none';
                        filterDashboard();
                    }
                });
            });

            // Expand / Collapse All buttons
            document.getElementById('btn-expand-all').addEventListener('click', expandAll);
            document.getElementById('btn-collapse-all').addEventListener('click', collapseAll);

            // Keywords Tag Input Logic Initialization
            const keywordsInput = document.getElementById('doc-upload-keywords-input');
            const keywordsContainer = document.getElementById('keywords-container');
            
            if (keywordsInput) {
                keywordsInput.addEventListener('input', function(e) {
                    if (this.value.includes(',')) {
                        const parts = this.value.split(/,+/);
                        for (let i = 0; i < parts.length - 1; i++) {
                            addTag(parts[i]);
                        }
                        this.value = parts[parts.length - 1];
                    }
                });

                keywordsInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        addTag(this.value);
                        this.value = '';
                    } else if (e.key === 'Backspace' && this.value === '' && keywordTags.length > 0) {
                        keywordTags.pop();
                        renderTags();
                    }
                });
                
                if (keywordsContainer) {
                    keywordsContainer.addEventListener('click', function() {
                        keywordsInput.focus();
                    });
                }
            }
        });

        // Toggle Department Expand/Collapse
        function toggleDepartment(deptId) {
            const card = document.querySelector(`.department-card[data-id="${deptId}"]`);
            if (!card) return;

            const isExpanded = card.classList.toggle('expanded');
            
            // Toggle Chevron Icon
            const chevron = card.querySelector('.department-header .chevron-toggle');
            if (chevron) {
                chevron.setAttribute('data-lucide', isExpanded ? 'chevron-up' : 'chevron-down');
            }
            
            // Re-render Lucide Icons in the header
            lucide.createIcons({
                attrs: {
                    class: 'chevron-toggle'
                },
                nameList: ['chevron-up', 'chevron-down']
            });
        }

        // Toggle Folder Expand/Collapse
        function toggleFolder(folderId) {
            const folderBlock = document.querySelector(`.folder-block[data-folder-id="${folderId}"]`);
            if (!folderBlock) return;

            const isExpanded = folderBlock.classList.toggle('expanded');
            
            // Toggle Folder Chevron
            const chevron = folderBlock.querySelector('.folder-chevron');
            if (chevron) {
                chevron.setAttribute('data-lucide', isExpanded ? 'chevron-up' : 'chevron-right');
            }

            // Re-render Lucide Icons for folder chevron
            lucide.createIcons({
                attrs: {
                    class: 'folder-chevron'
                },
                nameList: ['chevron-up', 'chevron-right']
            });
        }

        // Expand All Departments and Folders
        function expandAll() {
            document.querySelectorAll('.department-card').forEach(card => {
                card.classList.add('expanded');
                const chevron = card.querySelector('.department-header .chevron-toggle');
                if (chevron) chevron.setAttribute('data-lucide', 'chevron-up');
            });

            document.querySelectorAll('.folder-block').forEach(folder => {
                folder.classList.add('expanded');
                const chevron = folder.querySelector('.folder-chevron');
                if (chevron) chevron.setAttribute('data-lucide', 'chevron-up');
            });

            lucide.createIcons();
        }

        // Collapse All Departments and Folders
        function collapseAll() {
            document.querySelectorAll('.department-card').forEach(card => {
                card.classList.remove('expanded');
                const chevron = card.querySelector('.department-header .chevron-toggle');
                if (chevron) chevron.setAttribute('data-lucide', 'chevron-down');
            });

            document.querySelectorAll('.folder-block').forEach(folder => {
                folder.classList.remove('expanded');
                const chevron = folder.querySelector('.folder-chevron');
                if (chevron) chevron.setAttribute('data-lucide', 'chevron-right');
            });

            lucide.createIcons();
        }

        // Search & Filter Logic
        function filterDashboard() {
            const query = document.getElementById('search-input').value.toLowerCase().trim();
            const selectedStatus = document.getElementById('status-filter').value;
            const activeFilter = document.querySelector('.toggle-btn.active').getAttribute('data-filter');
            
            const filtersBar = document.querySelector('.filters-bar');
            const deptList = document.getElementById('departments-list');
            const emptyState = document.getElementById('empty-state');

            if (activeFilter === 'for-me') {
                if (filtersBar) filtersBar.style.display = 'none';
                if (deptList) deptList.style.display = 'none';
                if (emptyState) emptyState.style.display = 'flex';
                return;
            }

            if (filtersBar) filtersBar.style.display = 'flex';
            if (deptList) deptList.style.display = 'flex';
            if (emptyState) emptyState.style.display = 'none';

            const myDept = (window.DDMS && window.DDMS.currentUserDepartment) || null;

            document.querySelectorAll('.department-card').forEach(deptCard => {
                const deptId = deptCard.getAttribute('data-id');
                let deptHasMatch = false;

                // "My Department" = department milik user yang sedang login, bukan hardcode 'it'
                if (activeFilter === 'my' && deptId !== myDept) {
                    deptCard.style.display = 'none';
                    return;
                }

                deptCard.querySelectorAll('.folder-block').forEach(folderBlock => {
                    let folderHasMatch = false;

                    folderBlock.querySelectorAll('.document-item').forEach(docItem => {
                        const title = docItem.querySelector('.doc-title').textContent.toLowerCase();
                        const code = docItem.querySelector('.doc-code').textContent.toLowerCase();
                        const status = docItem.getAttribute('data-status');

                        const matchesQuery = !query || title.includes(query) || code.includes(query);
                        const matchesStatus = !selectedStatus || status === selectedStatus;

                        if (matchesQuery && matchesStatus) {
                            docItem.style.display = 'flex';
                            folderHasMatch = true;
                            deptHasMatch = true;
                        } else {
                            docItem.style.display = 'none';
                        }
                    });

                    // Hide or show folder based on matching documents
                    if (folderHasMatch) {
                        folderBlock.style.display = 'block';
                    } else {
                        folderBlock.style.display = 'none';
                    }
                });

                // Hide or show department based on matching documents
                if (deptHasMatch) {
                    deptCard.style.display = 'block';
                } else {
                    deptCard.style.display = 'none';
                }
            });

            // Kalau user memang tidak punya department, jelaskan; jangan diam saja.
            const emptyStateTitle = emptyState ? emptyState.querySelector('.empty-state-title') : null;
            const emptyStateText = emptyState ? emptyState.querySelector('.empty-state-text') : null;

            if (activeFilter === 'my' && !myDept) {
                if (emptyStateTitle) emptyStateTitle.textContent = 'No department assigned';
                if (emptyStateText) emptyStateText.textContent = 'Your account is not assigned to any department yet. Contact the administrator.';
                if (emptyState) emptyState.style.display = 'flex';
            } else {
                if (emptyStateTitle) emptyStateTitle.textContent = 'No shared documents';
                if (emptyStateText) emptyStateText.textContent = 'Documents shared with you from other departments will appear here.';
            }
        }
        // Upload Modal Global Variables
        let currentUploadStep = 1;
        let selectedUploadFiles = [];
        let keywordTags = [];

        // Open Document Detail Modal
        function openDocDetailModal(doc, badgeHTML, createdDate) {
            document.getElementById('viewer-title').textContent = doc.title;
            
            // Format Code and Manual Number
            let fullCode = doc.document_code;
            if (doc.manual_document_number) fullCode += ' · ' + doc.manual_document_number;
            document.getElementById('viewer-code').textContent = fullCode;
            
            document.getElementById('viewer-status-badge').innerHTML = badgeHTML;
            
            // Grid 1
            document.getElementById('viewer-dept').innerHTML = '<span style="color: #3b82f6; margin-right: 4px;">•</span> ' + (doc.department || 'N/A');
            document.getElementById('viewer-cat').textContent = doc.category || 'N/A';
            
            const typeContainer = document.getElementById('viewer-type-container');
            typeContainer.innerHTML = '';
            const t0 = document.createElement('span');
            t0.className = 'badge';
            t0.style.cssText = 'background: #e9d5ff; color: #7e22ce; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem;';
            t0.textContent = 'Uploaded';
            typeContainer.appendChild(t0);

            const t1 = document.createElement('span');
            t1.className = 'badge';
            t1.style.cssText = 'background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; border: 1px solid #cbd5e1;';
            t1.textContent = doc.document_type || 'Internal';
            typeContainer.appendChild(t1);
            
            document.getElementById('viewer-access').textContent = doc.access_setting;
            
            // Grid 2
            document.getElementById('viewer-created').textContent = createdDate;
            document.getElementById('viewer-expired').textContent = doc.date_expiry || '-';
            document.getElementById('viewer-rev').textContent = doc.revision || '0';
            
            // Description
            document.getElementById('viewer-desc').textContent = doc.description || '-';
            
            // Creator & Last Seen
            const creatorName = doc.creator_name || 'System';
            document.getElementById('viewer-creator-name').textContent = creatorName;
            
            const cDate = new Date(doc.created_at || Date.now());
            const cDateStr = cDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + ', ' + cDate.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            document.getElementById('viewer-creator-date').textContent = cDateStr;
            
            // Last Seen: use the recorded viewer from DB (set by viewMyDoc → recordView API)
            document.getElementById('viewer-seen-name').textContent = doc.last_seen_by_name || '—';
            
            if (doc.last_seen_at) {
                const sDate = new Date(doc.last_seen_at);
                const sDateStr = sDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + ', ' + sDate.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                document.getElementById('viewer-seen-date').textContent = sDateStr;
            } else {
                document.getElementById('viewer-seen-date').textContent = '—';
            }
            
            // File Details
            document.getElementById('viewer-filename').textContent = doc.original_filename || (doc.title + '.pdf');
            
            const ext = doc.original_filename ? doc.original_filename.split('.').pop().toUpperCase() : 'PDF';
            document.getElementById('viewer-filemeta').textContent = ext + ' · Uploaded ' + createdDate;
            
            // Tampilkan SALAH SATU tombol saja, ikut access_setting dokumen.
            const downloadBtn = document.getElementById('viewer-download-btn');
            const viewBtn = document.getElementById('viewer-view-btn');
            const allowDownload = (doc.access_setting === 'Allow Download');

            if (allowDownload) {
                downloadBtn.style.display = 'inline-flex';
                downloadBtn.href = "{{ url('/documents/download') }}/" + doc.id;
                downloadBtn.target = "_blank";
                downloadBtn.onclick = function () {
                    // Catat dulu, biarkan browser tetap lanjut ke href (jangan preventDefault)
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    fetch(`/documents/${doc.id}/view`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    }).catch(() => {});
                };
                if (viewBtn) viewBtn.style.display = 'none';
            } else {
                downloadBtn.style.display = 'none';
                downloadBtn.removeAttribute('href');
                if (viewBtn) viewBtn.style.display = 'inline-flex';
            }
            
            // Keywords
            const kwContainer = document.getElementById('viewer-keywords');
            kwContainer.innerHTML = '';
            if (doc.keywords) {
                const kws = doc.keywords.split(',');
                kws.forEach(kw => {
                    const k = kw.trim();
                    if (k) {
                        const s = document.createElement('span');
                        s.style.cssText = 'background: #eff6ff; color: #3b82f6; border: 1px solid #bfdbfe; padding: 2px 8px; border-radius: 12px; font-size: 0.75rem;';
                        s.textContent = k;
                        kwContainer.appendChild(s);
                    }
                });
            } else {
                kwContainer.innerHTML = '<span style="color: #94a3b8; font-size: 0.8rem;">No keywords</span>';
            }

            // Authorized Users
            const authUsersSection = document.getElementById('viewer-authorized-users-section');
            const authUsersContainer = document.getElementById('viewer-authorized-users');
            
            if (authUsersSection && authUsersContainer) {
                authUsersContainer.innerHTML = '';
                const isConfidentialOrTs = doc.security_level === 'Confidential' || doc.security_level === 'Top Secret';
                const users = doc.authorized_user_objects || [];
                
                if (isConfidentialOrTs && users.length > 0) {
                    authUsersSection.style.display = 'block';
                    users.forEach(user => {
                        const pill = document.createElement('span');
                        pill.className = 'user-tag-pill';
                        pill.style.cssText = 'pointer-events: none; margin-right: 0.5rem; margin-bottom: 0.5rem; display: inline-flex; align-items: center;';
                        pill.innerHTML = `
                            <span class="user-avatar-sm" style="display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: #eff6ff; color: #3b82f6; font-size: 0.7rem; font-weight: 600; margin-right: 0.5rem;">${getInitials(user.name)}</span>
                            <span class="user-tag-name" style="font-size: 0.85rem; font-weight: 500; color: #334155;">${user.name}</span>
                        `;
                        authUsersContainer.appendChild(pill);
                    });
                } else {
                    authUsersSection.style.display = 'none';
                }
            }

            const overlay = document.getElementById('doc-detail-modal-overlay');
            overlay.classList.add('show');
            lucide.createIcons();
        }

        // Reset Modal to Step 1
        function resetUploadModal() {
            currentUploadStep = 1;
            selectedUploadFiles = [];
            document.getElementById('upload-file-input').value = '';
            
            const listContainer = document.getElementById('selected-files-list');
            if (listContainer) listContainer.innerHTML = '';
            
            document.getElementById('drop-zone').style.display = 'flex';
            
            // Circles & Lines
            document.getElementById('step-1-circle').className = 'step-circle active';
            document.getElementById('step-2-circle').className = 'step-circle';
            document.getElementById('step-3-circle').className = 'step-circle';
            document.getElementById('step-1-line').className = 'step-line';
            document.getElementById('step-2-line').className = 'step-line';
            
            document.getElementById('step-label-text').textContent = 'Select File';
            
            // Views
            document.getElementById('upload-step-1').style.display = 'block';
            document.getElementById('upload-step-2').style.display = 'none';
            document.getElementById('upload-step-3').style.display = 'none';
            if (document.getElementById('upload-step-4')) {
                document.getElementById('upload-step-4').style.display = 'none';
            }
            document.getElementById('upload-loading-view').style.display = 'block';
            document.getElementById('upload-success-view').style.display = 'none';
            
            // Reset fields
            document.getElementById('doc-upload-category').value = '';
            document.getElementById('doc-upload-number').value = '';
            document.getElementById('doc-upload-desc').value = '';
            document.getElementById('doc-upload-type').value = '';
            document.getElementById('doc-upload-access').value = '';
            document.getElementById('doc-upload-keywords').value = '';
            if (document.getElementById('doc-upload-keywords-input')) {
                document.getElementById('doc-upload-keywords-input').value = '';
                keywordTags = [];
                renderTags();
            }
            document.getElementById('doc-upload-date-expiry').value = '';

            // Reset authorized users
            resetAuthorizedUsers();
            const authSection = document.getElementById('authorized-users-section');
            if (authSection) authSection.style.display = 'none';

            // Sengaja dikosongkan — ini tanggal dokumen aslinya dibuat,
            // bukan tanggal upload. User yang isi manual.
            const dateCreatedInput = document.getElementById('doc-upload-date-created');
            if (dateCreatedInput) dateCreatedInput.value = '';

            // Reset footer button HTML
            const footer = document.getElementById('modal-footer-btns');
            footer.innerHTML = `
                <button class="modal-btn modal-btn-secondary" id="modal-back-btn" onclick="goToPreviousStep()" style="display: none;">Back</button>
                <button class="modal-btn modal-btn-primary" id="modal-next-btn" onclick="goToNextStep()" disabled>Continue</button>
            `;
            
            // Setup Dropdown Options for Step 2
            setupModalDepartmentOptions();

            // Setup security cards active state and hide/disable Open card for QMS
            const openCard = document.getElementById('security-card-open');
            if (openCard) openCard.classList.remove('disabled');
            selectSecurityLevel('Open');

            // Init authorized users search
            setupAuthorizedUsersSearch();
        }

        /* ---- Authorized Users Picker ---- */
        let authorizedUsers = [];
        let authSearchTimeout = null;

        function renderAuthorizedUserTags() {
            const wrap = document.getElementById('authorized-users-tags');
            const countEl = document.getElementById('authorized-users-count');
            const hiddenInput = document.getElementById('doc-upload-authorized-users');
            if (!wrap) return;
            wrap.innerHTML = '';
            authorizedUsers.forEach(user => {
                const pill = document.createElement('span');
                pill.className = 'user-tag-pill';
                pill.innerHTML = `
                    <span class="user-avatar-sm">${getInitials(user.name)}</span>
                    <span class="user-tag-name">${user.name}</span>
                    <span class="user-tag-dept">&middot; ${user.role || 'User'}</span>
                    <button type="button" class="user-tag-remove" onclick="removeAuthorizedUser(${user.id})" title="Remove">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                `;
                wrap.appendChild(pill);
            });
            if (countEl) {
                countEl.textContent = authorizedUsers.length === 0
                    ? 'No users selected'
                    : `${authorizedUsers.length} user${authorizedUsers.length > 1 ? 's' : ''} selected`;
            }
            if (hiddenInput) hiddenInput.value = JSON.stringify(authorizedUsers.map(u => u.id));
            refreshStep2ContinueState();
        }

        function setupAuthorizedUsersSearch() {
            const searchInput = document.getElementById('authorized-users-search');
            const dropdown = document.getElementById('authorized-users-dropdown');
            if (!searchInput || !dropdown || searchInput._authSetup) return;
            searchInput._authSetup = true;
            searchInput.addEventListener('input', function() {
                clearTimeout(authSearchTimeout);
                const q = this.value.trim();
                if (q.length === 0) { dropdown.style.display = 'none'; dropdown.innerHTML = ''; return; }
                authSearchTimeout = setTimeout(() => fetchAuthorizedUsers(q), 250);
            });
            searchInput.addEventListener('focus', function() {
                const q = this.value.trim();
                if (q.length > 0) fetchAuthorizedUsers(q);
            });
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) dropdown.style.display = 'none';
            });
        }

        async function fetchAuthorizedUsers(q) {
            const dropdown = document.getElementById('authorized-users-dropdown');
            if (!dropdown) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            try {
                const res = await fetch(`/users/search?q=${encodeURIComponent(q)}`, { headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken } });
                renderUserDropdown(await res.json(), dropdown);
            } catch (e) { console.error('User search error', e); }
        }

        function renderUserDropdown(users, dropdown) {
            dropdown.innerHTML = '';
            const filtered = users.filter(u => !authorizedUsers.find(a => a.id === u.id));
            if (filtered.length === 0) {
                dropdown.innerHTML = '<div class="authorized-users-dropdown-item no-results">No users found</div>';
                dropdown.style.display = 'block'; return;
            }
            filtered.forEach(user => {
                const item = document.createElement('div');
                item.className = 'authorized-users-dropdown-item';
                item.innerHTML = `<span class="user-avatar">${getInitials(user.name)}</span><div class="user-dropdown-info"><span class="user-dropdown-name">${user.name}</span><span class="user-dropdown-role">${user.role || 'User'}</span></div>`;
                item.addEventListener('click', function() {
                    addAuthorizedUser(user);
                    dropdown.style.display = 'none';
                    document.getElementById('authorized-users-search').value = '';
                });
                dropdown.appendChild(item);
            });
            dropdown.style.display = 'block';
        }

        function addDocumentToDOM(doc, deptName, folderName, isNewUpload = false) {
            const qmsDeptList = document.getElementById('departments-list');
            
            // Format created date
            const createdDateObj = new Date(doc.created_at || doc.date_created || Date.now());
            const todayStr = createdDateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            
            const docCode = doc.document_code;
            const title = doc.title;
            const status = doc.security_level;
            const deptId = doc.department || 'General';
            const folderId = doc.category || 'Uncategorized';
            const accessSetting = doc.access_setting;
            const docId = doc.id;

            // Badge nempel di kanan judul, bukan di ujung baris.
            const badgesHTML = buildDocBadges(doc);
            const titleHTML = `<div class="doc-title-row"><h4 class="doc-title">${title}</h4>${badgesHTML}</div>`;

            if (qmsDeptList) {
                let deptCard = document.querySelector(`.department-card[data-id="${deptId}"]`);
                if (!deptCard) {
                    const emptyState = document.getElementById('empty-state');
                    if (emptyState) emptyState.style.display = 'none';

                    deptCard = document.createElement('div');
                    deptCard.className = 'department-card expanded';
                    deptCard.setAttribute('data-id', deptId);
                    deptCard.innerHTML = `
                        <header class="department-header" onclick="toggleDepartment('${deptId}')">
                            <div class="dept-title-left">
                                <div class="dept-icon-wrapper">
                                    <i data-lucide="building-2" class="dept-icon"></i>
                                </div>
                                <div class="dept-title-text">
                                    <h3 class="dept-name">${deptName}</h3>
                                    <span class="dept-count">0 documents</span>
                                </div>
                            </div>
                            <div class="dept-title-right">
                                <span class="badge badge-open" style="display:none">0 open</span>
                                <span class="badge badge-conf" style="display:none">0 conf.</span>
                                <span class="badge badge-ts" style="display:none">0 ts</span>
                                <i data-lucide="chevron-up" class="dept-chevron"></i>
                            </div>
                        </header>
                        <div class="department-body">
                            <div class="folders-grid"></div>
                        </div>
                    `;
                    qmsDeptList.appendChild(deptCard);
                }

                let folderBlock = deptCard.querySelector(`.folder-block[data-folder-id="${folderId}"]`);
                if (!folderBlock) {
                    const foldersGrid = deptCard.querySelector('.folders-grid');
                    folderBlock = document.createElement('div');
                    folderBlock.className = 'folder-block expanded';
                    folderBlock.setAttribute('data-folder-id', folderId);
                    folderBlock.innerHTML = `
                        <header class="folder-header" onclick="toggleFolder(this)">
                            <div class="folder-title-left">
                                <i data-lucide="folder" class="folder-icon"></i>
                                <span class="folder-name">${folderName}</span>
                                <span class="badge folder-count-badge">0</span>
                            </div>
                            <i data-lucide="chevron-up" class="folder-chevron"></i>
                        </header>
                        <div class="folder-body">
                            <div class="documents-list"></div>
                        </div>
                    `;
                    foldersGrid.appendChild(folderBlock);
                }

                const docList = folderBlock.querySelector('.documents-list');
                if (!docList) return;

                const docItem = document.createElement('div');
                docItem.className = 'document-item';
                docItem.style.cursor = 'pointer';
                docItem.setAttribute('data-doc-id', docId);
                docItem.onclick = function() {
                    viewMyDoc(docId);
                };
                docItem.setAttribute('data-status', status);
                if (doc.can_open === false) {
                    docItem.classList.add('doc-restricted');
                    docItem.setAttribute('title', 'You are not authorized to open this document');
                }
                const lastSeenLabel1 = doc.last_seen_by_name ? 'Last seen by: ' + doc.last_seen_by_name : '—';
                docItem.innerHTML = `
                    <div class="doc-left-area">
                        <i data-lucide="file" class="doc-type-icon"></i>
                        <div class="doc-details">
                            ${titleHTML}
                            <span class="doc-code">${docCode}</span>
                            <div class="doc-metadata">
                                <span class="meta-item">
                                    <i data-lucide="clock" class="meta-icon"></i>
                                    Created: ${todayStr}
                                </span>
                                <span class="meta-dot">&middot;</span>
                                <span class="meta-item">
                                    <i data-lucide="eye" class="meta-icon"></i>
                                    <span class="last-seen-meta">${lastSeenLabel1}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                `;
                
                docList.insertBefore(docItem, docList.firstChild);
                deptCard.classList.add('expanded');
                folderBlock.classList.add('expanded');
                
                const deptCountSpan = deptCard.querySelector('.dept-count');
                if (deptCountSpan) {
                    const currentCount = parseInt(deptCountSpan.textContent) || 0;
                    deptCountSpan.textContent = `${currentCount + 1} documents`;
                }

                const folderCountSpan = folderBlock.querySelector('.folder-count-badge');
                if (folderCountSpan) {
                    const currentCount = parseInt(folderCountSpan.textContent) || 0;
                    folderCountSpan.textContent = currentCount + 1;
                }

                if (status === 'Open') {
                    const badge = deptCard.querySelector('.badge-open');
                    if (badge) {
                        badge.style.display = 'inline-block';
                        badge.textContent = `${parseInt(badge.textContent) + 1} open`;
                    }
                } else if (status === 'Confidential') {
                    const badge = deptCard.querySelector('.badge-conf');
                    if (badge) {
                        badge.style.display = 'inline-block';
                        badge.textContent = `${parseInt(badge.textContent) + 1} conf.`;
                    }
                } else if (status === 'Top Secret') {
                    const badge = deptCard.querySelector('.badge-ts');
                    if (badge) {
                        badge.style.display = 'inline-block';
                        badge.textContent = `${parseInt(badge.textContent) + 1} ts`;
                    }
                }
            } else {
                const mappedFolderId = folderId.replace('it_', '').replace('hr_', '').replace('finance_', '').replace('qa_', '');
                let targetFolderBlock = document.querySelector(`.folder-card-block[data-folder-id="${mappedFolderId}"]`);
                
                if (!targetFolderBlock) {
                    const emptyState = document.getElementById('empty-state');
                    if (emptyState) emptyState.style.display = 'none';

                    const foldersList = document.getElementById('folders-list');
                    if (foldersList) {
                        targetFolderBlock = document.createElement('div');
                        targetFolderBlock.className = 'folder-card-block expanded';
                        targetFolderBlock.setAttribute('data-folder-id', mappedFolderId);
                        
                        targetFolderBlock.innerHTML = `
                            <header class="folder-card-header" onclick="toggleFolder('${mappedFolderId}')">
                                <div class="folder-title-left">
                                    <i data-lucide="folder" class="folder-icon"></i>
                                    <span class="folder-name">${folderName}</span>
                                    <span class="folder-badge-count folder-count-badge">0</span>
                                </div>
                                <div class="folder-title-right">
                                    <span class="badge badge-open" style="display:none">0 open</span>
                                    <span class="badge badge-conf" style="display:none">0 conf.</span>
                                    <span class="badge badge-ts" style="display:none">0 ts</span>
                                    <i data-lucide="chevron-up" class="folder-chevron"></i>
                                </div>
                            </header>
                            <div class="folder-card-body">
                                <div class="folder-content-wrapper">
                                    <div class="folder-vertical-line"></div>
                                    <div class="documents-list"></div>
                                </div>
                            </div>
                        `;
                        foldersList.appendChild(targetFolderBlock);
                    }
                }
                
                if (!targetFolderBlock) return;

                const docList = targetFolderBlock.querySelector('.documents-list');
                if (!docList) return;

                const docItem = document.createElement('div');
                docItem.className = 'document-item';
                docItem.style.cursor = 'pointer';
                docItem.setAttribute('data-doc-id', docId);
                docItem.onclick = function() {
                    viewMyDoc(docId);
                };
                docItem.setAttribute('data-status', status);
                if (doc.can_open === false) {
                    docItem.classList.add('doc-restricted');
                    docItem.setAttribute('title', 'You are not authorized to open this document');
                }
                const lastSeenLabel2 = doc.last_seen_by_name ? 'Last seen by: ' + doc.last_seen_by_name : '—';
                docItem.innerHTML = `
                    <div class="doc-left-area">
                        <i data-lucide="file" class="doc-type-icon"></i>
                        <div class="doc-details">
                            ${titleHTML}
                            <span class="doc-code">${docCode}</span>
                            <div class="doc-metadata">
                                <span class="meta-item">
                                    <i data-lucide="clock" class="meta-icon"></i>
                                    Created: ${todayStr}
                                </span>
                                <span class="meta-dot">&middot;</span>
                                <span class="meta-item">
                                    <i data-lucide="eye" class="meta-icon"></i>
                                    <span class="last-seen-meta">${lastSeenLabel2}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                `;
                
                docList.insertBefore(docItem, docList.firstChild);
                targetFolderBlock.classList.add('expanded');
                
                const folderCountSpan = targetFolderBlock.querySelector('.folder-count-badge');
                if (folderCountSpan) {
                    const currentCount = parseInt(folderCountSpan.textContent) || 0;
                    folderCountSpan.textContent = currentCount + 1;
                }

                if (status === 'Open') {
                    const badge = targetFolderBlock.querySelector('.badge-open');
                    if (badge) {
                        badge.style.display = 'inline-block';
                        badge.textContent = `${parseInt(badge.textContent) + 1} open`;
                    }
                } else if (status === 'Confidential') {
                    const badge = targetFolderBlock.querySelector('.badge-conf');
                    if (badge) {
                        badge.style.display = 'inline-block';
                        badge.textContent = `${parseInt(badge.textContent) + 1} conf.`;
                    }
                } else if (status === 'Top Secret') {
                    const badge = targetFolderBlock.querySelector('.badge-ts');
                    if (badge) {
                        badge.style.display = 'inline-block';
                        badge.textContent = `${parseInt(badge.textContent) + 1} ts`;
                    }
                }
            }

            if (isNewUpload) {
                document.querySelectorAll('.stat-card').forEach(card => {
                const label = card.querySelector('.stat-label').textContent.trim();
                const valueSpan = card.querySelector('.stat-value');
                if (!valueSpan) return;
                
                const currentVal = parseInt(valueSpan.textContent) || 0;
                
                if (label === 'TOTAL DOCUMENTS') {
                    valueSpan.textContent = currentVal + 1;
                } else if (label === 'OPEN' && status === 'Open') {
                    valueSpan.textContent = currentVal + 1;
                } else if (label === 'CONFIDENTIAL' && status === 'Confidential') {
                    valueSpan.textContent = currentVal + 1;
                } else if (label === 'TOP SECRET' && status === 'Top Secret') {
                    valueSpan.textContent = currentVal + 1;
                }
            });
            }
            lucide.createIcons();
        }

        /* ============================================================ */
        /* For Me & Handover Confirmation Logics                        */
        /* ============================================================ */
        function updateForMeCounter() {
            const counter = document.getElementById('for-me-counter');
            if (!counter) return;
            const unconfirmedCount = window.forMeDocuments.filter(doc => {
                const confirmed = doc.handover_confirmed_by || [];
                return !confirmed.includes(currentUserId);
            }).length;

            if (unconfirmedCount > 0) {
                counter.textContent = unconfirmedCount;
                counter.style.display = 'inline-flex';
            } else {
                counter.style.display = 'none';
            }
        }

        let currentHandoverDoc = null;
        let pressHoldTimer = null;
        let pressHoldStart = 0;
        let pressHoldAnimFrame = null;

        function openHandoverModalInternal(id) {
            const doc = window.forMeDocuments.find(d => d.id === id);
            if (!doc) return;
            currentHandoverDoc = doc;

            document.getElementById('hw-archive-no').textContent = doc.document_code;
            document.getElementById('hw-manual-no').textContent = doc.manual_document_number || '—';
            document.getElementById('hw-title').textContent = doc.title;
            document.getElementById('hw-department').textContent = doc.department ? (doc.department.toUpperCase() + ' Department') : 'IT Department';
            document.getElementById('hw-category').textContent = doc.category || '—';
            document.getElementById('hw-doc-type').textContent = doc.document_type || '—';

            const secLevel = doc.security_level || 'Confidential';
            const secBadge = document.getElementById('hw-security');
            secBadge.textContent = secLevel;
            secBadge.className = 'hw-security-badge ' + (secLevel === 'Top Secret' ? 'ts' : (secLevel === 'Open' ? 'open' : 'conf'));

            document.getElementById('hw-shared-by').textContent = doc.creator?.name || 'System';
            document.getElementById('hw-recipient').textContent = currentUserName;
            document.getElementById('hw-recipient-dept').textContent = '{{ auth()->user()->role ?? "User" }}';

            const createdDate = new Date(doc.created_at || doc.date_created);
            const dateStr = createdDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + 
                            ', ' + createdDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
            document.getElementById('hw-shared-date').textContent = dateStr;

            const firstAcc = document.getElementById('hw-first-access');
            if (doc.first_accessed_at) {
                const accDate = new Date(doc.first_accessed_at);
                firstAcc.textContent = accDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + 
                                       ', ' + accDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) + ' (Auto)';
            } else {
                firstAcc.textContent = 'Not accessed yet';
            }

            const actionArea = document.getElementById('handover-action-area');
            const confirmedArea = document.getElementById('handover-confirmed-area');
            const progress = document.getElementById('press-hold-progress');

            if (progress) progress.style.width = '0%';
            resetPressHoldBtn();

            if (doc.handover_confirmed_by?.includes(currentUserId)) {
                actionArea.style.display = 'none';
                confirmedArea.style.display = 'flex';
            } else {
                actionArea.style.display = 'flex';
                confirmedArea.style.display = 'none';
            }

            const pressHoldBtn = document.getElementById('press-hold-btn');
            
            if (pressHoldBtn) {
                pressHoldBtn.style.opacity = '1';
                pressHoldBtn.style.pointerEvents = 'auto';
            }

            const overlay = document.getElementById('handover-modal-overlay');
            overlay.classList.add('show');
            lucide.createIcons();
        }

        function cancelPressHold() {
            if (pressHoldAnimFrame) {
                cancelAnimationFrame(pressHoldAnimFrame);
                pressHoldAnimFrame = null;
            }
            const progress = document.getElementById('press-hold-progress');
            if (progress) {
                progress.style.transition = 'width 0.2s ease-out';
                progress.style.width = '0%';
                setTimeout(() => { progress.style.transition = 'none'; }, 200);
            }
            resetPressHoldBtn();
        }

        async function completeHandover() {
            if (!currentHandoverDoc) return;
            const docId = currentHandoverDoc.id;
            cancelPressHold();

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            try {
                const res = await fetch(`/documents/${docId}/confirm-handover`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                const result = await res.json();
                if (result.success) {
                    currentHandoverDoc.handover_confirmed_by = currentHandoverDoc.handover_confirmed_by || [];
                    if (!currentHandoverDoc.handover_confirmed_by.includes(currentUserId)) {
                        currentHandoverDoc.handover_confirmed_by.push(currentUserId);
                    }
                    currentHandoverDoc.first_accessed_at = result.first_accessed_at;

                    document.getElementById('handover-action-area').style.display = 'none';
                    document.getElementById('handover-confirmed-area').style.display = 'flex';
                    if (result.first_accessed_at) {
                        const accDate = new Date(result.first_accessed_at);
                        document.getElementById('hw-first-access').textContent = 
                            accDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) + 
                            ', ' + accDate.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) + ' (Auto)';
                    }
                    fetchForMeDocuments();

                    // Close handover modal
                    closeHandoverModal();

                    // Open Document Detail Viewer directly
                    openDocDetailFromForMe(result.document || currentHandoverDoc);
                } else {
                    alert('Handover confirmation failed: ' + (result.message || 'Unknown error'));
                }
            } catch (e) {
                console.error(e);
                alert('Handover confirmation error.');
            }
        }

    </script>
    @include('components.custom-alerts')
</body>
</html>
