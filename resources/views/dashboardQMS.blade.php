<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DocArchive - Digital Document Management Solution</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <!-- Top Header -->
    <header class="app-header">
        <div class="header-container">
            <div class="logo-area">
                <!-- Custom DocArchive Box/Drawer SVG Logo -->
                <div class="logo-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 8H3a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1V9a1 1 0 0 0-1-1z" fill="#3b82f6" fill-opacity="0.1" stroke="#3b82f6" />
                        <path d="M6 8V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3" stroke="#3b82f6" />
                        <path d="M10 13h4" stroke="#3b82f6" />
                    </svg>
                </div>
                <div class="logo-text-wrapper">
                    <h1 class="logo-title">DocArchive</h1>
                    <p class="logo-subtitle">Digital Document Management Solution</p>
                </div>
            </div>
            <!-- User Profile & Logout -->
            <div class="user-profile">
                <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
                <span class="user-role-badge">{{ auth()->user()->role ?? 'QMS' }}</span>
                <a href="{{ route('profile.edit') }}" class="logout-btn">
                    <i data-lucide="user" class="logout-icon"></i>
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i data-lucide="log-out" class="logout-icon"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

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
            @foreach($departments as $dept)
            <div class="department-card {{ $dept['expanded'] ? 'expanded' : '' }}" data-id="{{ $dept['id'] }}">
                <!-- Card Header -->
                <header class="department-header" onclick="toggleDepartment('{{ $dept['id'] }}')">
                    <div class="department-meta">
                        <div class="dept-icon-box" style="background-color: {{ $dept['icon_bg'] }}; color: {{ $dept['icon_color'] }};">
                            @if($dept['id'] === 'it')
                                <i data-lucide="hard-drive"></i>
                            @elseif($dept['id'] === 'hr')
                                <i data-lucide="users"></i>
                            @elseif($dept['id'] === 'finance')
                                <i data-lucide="wallet"></i>
                            @else
                                <i data-lucide="check-square"></i>
                            @endif
                        </div>
                        <div class="dept-title-group">
                            <h3 class="dept-name">{{ $dept['name'] }}</h3>
                            <span class="dept-count">{{ $dept['count'] }} documents</span>
                        </div>
                    </div>
                    
                    <div class="dept-actions">
                        <!-- Badges -->
                        <div class="dept-badges-summary">
                            <span class="badge badge-open">{{ $dept['open'] }} open</span>
                            <span class="badge badge-conf">{{ $dept['conf'] }} conf.</span>
                            <span class="badge badge-ts">{{ $dept['ts'] }} ts</span>
                        </div>
                        <!-- Chevron icon -->
                        <i data-lucide="{{ $dept['expanded'] ? 'chevron-up' : 'chevron-down' }}" class="chevron-toggle"></i>
                    </div>
                </header>

                <!-- Card Body (Folders & Documents) -->
                <div class="department-body">
                    <div class="folders-container">
                        @foreach($dept['folders'] as $folder)
                        <div class="folder-block {{ $folder['expanded'] ? 'expanded' : '' }}" data-folder-id="{{ $folder['id'] }}">
                            <!-- Folder Header Row -->
                            <div class="folder-header" onclick="toggleFolder('{{ $folder['id'] }}')">
                                <div class="folder-title-left">
                                    <i data-lucide="folder" class="folder-icon"></i>
                                    <span class="folder-name">{{ $folder['name'] }}</span>
                                </div>
                                <div class="folder-title-right">
                                    <span class="folder-count-badge">{{ $folder['count'] }}</span>
                                    <i data-lucide="{{ $folder['expanded'] ? 'chevron-up' : 'chevron-right' }}" class="folder-chevron"></i>
                                </div>
                            </div>

                            <!-- Nested Documents inside Folder -->
                            <div class="folder-content-wrapper">
                                <div class="folder-vertical-line"></div>
                                <div class="documents-list">
                                    @foreach($folder['documents'] as $doc)
                                    <div class="document-item" id="doc-item-{{ $doc['id'] }}" data-status="{{ $doc['status'] }}">
                                        <div class="doc-left-area">
                                            <i data-lucide="file" class="doc-type-icon"></i>
                                            <div class="doc-details">
                                                <h4 class="doc-title">{{ $doc['title'] }}</h4>
                                                <span class="doc-code">{{ $doc['number'] }}</span>
                                                <div class="doc-metadata">
                                                    <span class="meta-item">
                                                        <i data-lucide="clock" class="meta-icon"></i>
                                                        Created: {{ $doc['created_at'] }}
                                                    </span>
                                                    <span class="meta-dot">&middot;</span>
                                                    <span class="meta-item">
                                                        <i data-lucide="eye" class="meta-icon"></i>
                                                        Last opened: {{ $doc['last_opened'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="doc-right-area">
                                            @if($doc['status'] === 'Open')
                                                <span class="status-pill open-badge">
                                                    <i data-lucide="shield-check" class="badge-icon"></i>
                                                    Open
                                                </span>
                                            @elseif($doc['status'] === 'Confidential')
                                                <span class="status-pill conf-badge">
                                                    <i data-lucide="shield-alert" class="badge-icon"></i>
                                                    Confidential
                                                </span>
                                            @else
                                                <span class="status-pill ts-badge">
                                                    <i data-lucide="shield" class="badge-icon"></i>
                                                    Top Secret
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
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
    </main>

    <!-- Upload Document Modal Component -->
    @include('components.upload-modal')
    @include('components.doc-detail-modal')
    @include('components.create-modal')
    @include('components.handover-modal')
    @include('components.pin-modal')

    <!-- Custom JavaScript -->
    <script>
        const currentUserName = "{{ auth()->user()->name ?? 'User' }}";
        const currentUserId = {{ $currentUserId ?? 'null' }};
        const currentUserHasPin = @json((bool) auth()->user()->pin);
        window.allDocuments = [];
        window.forMeDocuments = [];

        // Tab Switching Logic
        function switchTab(tabName, element) {
            if (element) {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                element.classList.add('active');
            }

            const statsGrid = document.querySelector('.stats-grid');
            const toggleRow = document.querySelector('.quick-toggle-row');
            const filtersBar = document.querySelector('.filters-bar');
            const emptyState = document.getElementById('empty-state');
            
            // Main content areas
            const foldersList = document.getElementById('folders-list');
            const deptsList = document.getElementById('departments-list');
            const myDocsSection = document.getElementById('my-documents-section');

            if (tabName === 'dashboard') {
                if (statsGrid) statsGrid.style.display = 'grid';
                if (toggleRow) toggleRow.style.display = 'flex';
                if (filtersBar) filtersBar.style.display = 'flex';
                if (myDocsSection) myDocsSection.style.display = 'none';
                
                if (foldersList) {
                    foldersList.style.display = 'flex';
                    filterDashboard();
                }
                if (deptsList) {
                    deptsList.style.display = 'flex';
                    filterDashboard();
                }
            } else if (tabName === 'my documents') {
                if (statsGrid) statsGrid.style.display = 'none';
                if (toggleRow) toggleRow.style.display = 'none';
                if (filtersBar) filtersBar.style.display = 'none';
                if (emptyState) emptyState.style.display = 'none';
                if (foldersList) foldersList.style.display = 'none';
                if (deptsList) deptsList.style.display = 'none';
                
                if (myDocsSection) {
                    myDocsSection.style.display = 'block';
                    renderMyDocumentsTable();
                }
            } else if (tabName === 'request') {
                alert('Request section is coming soon!');
            }
        }

        // View/Edit/Delete Document Helpers
        async function viewMyDoc(id) {
            const doc = window.allDocuments.find(d => d.id === id);
            if (!doc) return;
            
            // Record this view in the database (last_seen_by + last_seen_at)
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch(`/documents/${id}/view`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    doc.last_seen_by_name = data.last_seen_name;
                    doc.last_seen_at      = data.last_seen_at;
                    // Also update the list card metadata text live
                    const metaEls = document.querySelectorAll(`.document-item[data-doc-id="${id}"] .last-seen-meta`);
                    metaEls.forEach(el => el.textContent = 'Last seen by: ' + data.last_seen_name);
                }
            } catch (e) {
                // Non-critical – open modal anyway
            }

            let statusPillHTML = '';
            if (doc.security_level === 'Open') {
                statusPillHTML = `<span class="status-pill open-badge"><i data-lucide="shield-check" class="badge-icon"></i>Open</span>`;
            } else if (doc.security_level === 'Confidential') {
                statusPillHTML = `<span class="status-pill conf-badge"><i data-lucide="shield-alert" class="badge-icon"></i>Confidential</span>`;
            } else {
                statusPillHTML = `<span class="status-pill ts-badge"><i data-lucide="shield" class="badge-icon"></i>Top Secret</span>`;
            }
            
            const createdDateObj = new Date(doc.created_at || doc.date_created || Date.now());
            const todayStr = createdDateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            
            openDocDetailModal(doc, statusPillHTML, todayStr);
        }

        function editMyDoc(id) {
            alert('Edit feature is under development.');
        }

        async function deleteMyDoc(id) {
            showConfirm('Are you sure you want to delete this document? This action cannot be undone.', async () => {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                try {
                    const response = await fetch(`/documents/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });
                    
                    const result = await response.json();
                    if (result.success) {
                        window.allDocuments = window.allDocuments.filter(d => d.id !== id);
                        renderMyDocumentsTable();
                        
                        // Dynamically remove from folder view if exists
                        const docElement = document.getElementById('doc-item-' + id);
                        if (docElement) {
                            docElement.remove();
                        }
                    } else {
                        showAlert('Delete failed.', 'error');
                    }
                } catch (err) {
                    console.error(err);
                    showAlert('Error deleting document: ' + err.message, 'error');
                }
            });
        }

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

        function openCreateModal() {
            showAlert('Create Document feature is under development.', 'info');
        }

        function closeCreateModal() {
            const overlay = document.getElementById('create-modal-overlay');
            if (overlay) overlay.classList.remove('show');
        }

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

            const todayISO = new Date().toISOString().split('T')[0];
            document.getElementById('doc-create-date-created').value = todayISO;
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

        function selectTemplate(templateName) {
            selectedCreateTemplate = templateName;
            document.getElementById('selected-template-input').value = templateName;

            document.querySelectorAll('.template-card-option').forEach(c => c.classList.remove('active'));
            if (templateName === 'Standard Manual Template') {
                document.getElementById('tpl-card-manual').classList.add('active');
            } else if (templateName === 'Work Procedure Template') {
                document.getElementById('tpl-card-procedure').classList.add('active');
            } else if (templateName === 'Work Instruction Template') {
                document.getElementById('tpl-card-instruction').classList.add('active');
            }

            document.getElementById('create-modal-next-btn').disabled = false;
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

        function setupCreateModalDepartmentOptions() {
            const deptSelect = document.getElementById('doc-create-dept');
            if (!deptSelect) return;
            
            deptSelect.innerHTML = '';
            
            const isQms = !!document.getElementById('departments-list');
            
            if (isQms) {
                const depts = [
                    { id: 'it', name: 'IT Department' },
                    { id: 'hr', name: 'HR Department' },
                    { id: 'finance', name: 'Finance Department' },
                    { id: 'qa', name: 'QA Department' }
                ];
                depts.forEach(d => {
                    const opt = document.createElement('option');
                    opt.value = d.id;
                    opt.textContent = d.name;
                    deptSelect.appendChild(opt);
                });
                document.getElementById('create-dept-form-group').style.display = 'block';
                document.getElementById('create-folder-form-group').style.display = 'block';
            } else {
                let userDeptId = 'it';
                let userDeptName = 'IT Department';
                
                const opt = document.createElement('option');
                opt.value = userDeptId;
                opt.textContent = userDeptName;
                deptSelect.appendChild(opt);
                
                document.getElementById('create-dept-form-group').style.display = 'none';
                document.getElementById('create-folder-form-group').style.display = 'none';
            }
            updateCreateFolderOptions();
        }

        function updateCreateFolderOptions() {
            const deptSelect = document.getElementById('doc-create-dept');
            const folderSelect = document.getElementById('doc-create-folder');
            if (!deptSelect || !folderSelect) return;
            
            const deptId = deptSelect.value;
            folderSelect.innerHTML = '';
            
            const folders = [
                { value: deptId + '_manuals', text: 'Manuals' },
                { value: deptId + '_procedures', text: 'Work Procedures' },
                { value: deptId + '_instructions', text: 'Work Instructions' }
            ];
            
            folders.forEach(f => {
                const opt = document.createElement('option');
                opt.value = f.value;
                opt.textContent = f.text;
                folderSelect.appendChild(opt);
            });
        }

        function validateCreateStep2() {
            const title = document.getElementById('doc-create-title').value.trim();
            const category = document.getElementById('doc-create-category').value;
            const desc = document.getElementById('doc-create-desc').value.trim();
            const type = document.getElementById('doc-create-type').value;
            const access = document.getElementById('doc-create-access').value;

            return title !== '' && category !== '' && desc !== '' && type !== '' && access !== '';
        }

        function checkCreateStep2Validation() {
            const nextBtn = document.getElementById('create-modal-next-btn');
            if (nextBtn) {
                nextBtn.disabled = !validateCreateStep2();
            }
        }

        function goToNextStepCreate() {
            if (currentCreateStep === 1) {
                currentCreateStep = 2;
                document.getElementById('create-step-1').style.display = 'none';
                document.getElementById('create-step-2').style.display = 'block';
                
                document.getElementById('create-step-2-circle').className = 'step-circle active';
                document.getElementById('create-step-1-line').className = 'step-line active';
                document.getElementById('create-step-label-text').textContent = 'Document Details';
                
                document.getElementById('create-modal-back-btn').style.display = 'inline-flex';
                
                const fields = ['doc-create-title', 'doc-create-category', 'doc-create-desc', 'doc-create-type', 'doc-create-access'];
                fields.forEach(fid => {
                    const el = document.getElementById(fid);
                    if (el) {
                        el.addEventListener('input', checkCreateStep2Validation);
                        el.addEventListener('change', checkCreateStep2Validation);
                    }
                });
                
                checkCreateStep2Validation();
            } else if (currentCreateStep === 2) {
                if (!validateCreateStep2()) {
                    alert('Please fill out all required fields marked with *');
                    return;
                }
                currentCreateStep = 3;
                document.getElementById('create-step-2').style.display = 'none';
                document.getElementById('create-step-3').style.display = 'block';
                
                document.getElementById('create-step-3-circle').className = 'step-circle active';
                document.getElementById('create-step-2-line').className = 'step-line active';
                document.getElementById('create-step-label-text').textContent = 'Confirmation & PIN';
                
                document.getElementById('create-modal-next-btn').style.display = 'none';
                
                document.getElementById('confirm-create-template-badge').textContent = selectedCreateTemplate.split(' ').map(w => w[0]).join('');
                document.getElementById('confirm-create-template-name').textContent = selectedCreateTemplate;
                document.getElementById('confirm-create-title').textContent = document.getElementById('doc-create-title').value;
                document.getElementById('confirm-create-category-sub').textContent = document.getElementById('doc-create-category').value;
                document.getElementById('confirm-create-category').textContent = document.getElementById('doc-create-category').value;
                
                const deptSelect = document.getElementById('doc-create-dept');
                const deptName = deptSelect.options[deptSelect.selectedIndex]?.textContent || 'General';
                document.getElementById('confirm-create-dept').textContent = deptName;
                
                document.getElementById('confirm-create-doc-number').textContent = document.getElementById('doc-create-number').value || '-';
                document.getElementById('confirm-create-date-created').textContent = document.getElementById('doc-create-date-created').value || '-';
                document.getElementById('confirm-create-date-expiry').textContent = document.getElementById('doc-create-date-expiry').value || '-';
                document.getElementById('confirm-create-doc-type').textContent = document.getElementById('doc-create-type').value;
                document.getElementById('confirm-create-access').textContent = document.getElementById('doc-create-access').value;
                document.getElementById('confirm-create-desc').textContent = document.getElementById('doc-create-desc').value;
                
                const status = document.getElementById('doc-create-status').value;
                document.getElementById('confirm-create-security').textContent = status;
                const secBadge = document.getElementById('confirm-create-security-badge');
                secBadge.className = 'badge-outline';
                if (status === 'Open') {
                    secBadge.classList.add('badge-green');
                    secBadge.innerHTML = '<i data-lucide="shield-check"></i> <span>Open</span>';
                } else if (status === 'Confidential') {
                    secBadge.classList.add('badge-orange');
                    secBadge.innerHTML = '<i data-lucide="shield-alert"></i> <span>Confidential</span>';
                } else {
                    secBadge.classList.add('badge-red');
                    secBadge.innerHTML = '<i data-lucide="shield"></i> <span>Top Secret</span>';
                }
                
                document.getElementById('confirm-create-type').textContent = document.getElementById('doc-create-type').value;

                const confirmKwContainer = document.getElementById('confirm-create-keywords-container');
                confirmKwContainer.innerHTML = '';
                if (createKeywordTags.length > 0) {
                    createKeywordTags.forEach(tag => {
                        const span = document.createElement('span');
                        span.className = 'tag-badge';
                        span.textContent = tag;
                        confirmKwContainer.appendChild(span);
                    });
                } else {
                    confirmKwContainer.textContent = '-';
                }
                
                setupCreatePinBoxes();
                lucide.createIcons();
            }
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

        function setupCreatePinBoxes() {
            const boxes = document.querySelectorAll('.create-pin-box');
            boxes.forEach((box, index) => {
                box.value = '';
                
                box.oninput = function() {
                    if (this.value.length === 1 && index < 5) {
                        boxes[index + 1].focus();
                    }
                    checkCreatePinComplete();
                };
                
                box.onkeydown = function(e) {
                    if (e.key === 'Backspace' && this.value.length === 0 && index > 0) {
                        boxes[index - 1].focus();
                    }
                };
            });
        }

        async function checkCreatePinComplete() {
            const boxes = document.querySelectorAll('.create-pin-box');
            let pin = '';
            boxes.forEach(box => pin += box.value);

            if (pin.length !== 6) return;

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
                    showAlert('Terlalu banyak percobaan. Coba lagi satu menit lagi.', 'error', 'Terlalu Banyak Percobaan');
                    boxes.forEach(box => box.value = '');
                    return;
                }

                const data = await res.json();

                if (data.pin_not_set) {
                    showAlert(data.message, 'warning', 'PIN Belum Diatur',
                        function () { window.location.href = '/profile'; });
                    return;
                }

                if (data.valid) {
                    submitCreateDocument();
                } else {
                    showAlert(data.message || 'Invalid Security PIN. Please try again.', 'error', 'Verifikasi Gagal');
                    boxes.forEach(box => box.value = '');
                    boxes[0].focus();
                }
            } catch (e) {
                showAlert('Gagal menghubungi server. Coba lagi.', 'error', 'Error');
            }
        }

        async function submitCreateDocument() {
            currentCreateStep = 4;
            document.getElementById('create-step-3').style.display = 'none';
            document.getElementById('create-step-4').style.display = 'block';
            document.getElementById('create-modal-footer-btns').style.display = 'none';
            
            const formData = new FormData();
            formData.append('title', document.getElementById('doc-create-title').value);
            formData.append('category', document.getElementById('doc-create-category').value);
            formData.append('manual_document_number', document.getElementById('doc-create-number').value || '');
            formData.append('description', document.getElementById('doc-create-desc').value);
            formData.append('date_created', document.getElementById('doc-create-date-created').value);
            formData.append('date_expiry', document.getElementById('doc-create-date-expiry').value);
            formData.append('document_type', document.getElementById('doc-create-type').value);
            formData.append('access_setting', document.getElementById('doc-create-access').value);
            formData.append('department', document.getElementById('doc-create-dept').value || '');
            formData.append('folder', document.getElementById('doc-create-folder').value || '');
            formData.append('security_level', document.getElementById('doc-create-status').value);
            formData.append('keywords', document.getElementById('doc-create-keywords').value);
            formData.append('template', selectedCreateTemplate);
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            try {
                const response = await fetch('/documents/create', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const doc = result.document;
                    const deptSelect = document.getElementById('doc-create-dept');
                    const deptName = deptSelect.options[deptSelect.selectedIndex]?.textContent || doc.department || 'General';
                    const catWithSec = doc.category || 'Uncategorized';
                    
                    doc.creator_name = currentUserName;
                    
                    window.allDocuments.unshift(doc);
                    addDocumentToDOM(doc, deptName, catWithSec, true);
                    
                    document.getElementById('create-loading-view').style.display = 'none';
                    document.getElementById('create-success-view').style.display = 'flex';
                    document.getElementById('create-success-msg').textContent = `Your document has been successfully created under ${deptName} -> ${catWithSec}.`;
                    
                    const footer = document.getElementById('create-modal-footer-btns');
                    footer.innerHTML = '';
                    footer.style.display = 'flex';
                    
                    const doneBtn = document.createElement('button');
                    doneBtn.className = 'modal-btn modal-btn-primary';
                    doneBtn.textContent = 'Done';
                    doneBtn.style.marginLeft = 'auto';
                    doneBtn.onclick = function() {
                        closeCreateModal();
                        window.location.reload();
                    };
                    footer.appendChild(doneBtn);
                    lucide.createIcons();
                } else {
                    alert('Creation failed: ' + (result.message || 'Unknown error'));
                    closeCreateModal();
                }
            } catch (error) {
                console.error(error);
                alert('Creation error: ' + (error.message || error));
                closeCreateModal();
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
                    if (this.value.includes(' ') || this.value.includes(',')) {
                        const parts = this.value.split(/[\s,]+/);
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
            const toggleButtons = document.querySelectorAll('.toggle-btn');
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
                    if (this.value.includes(' ') || this.value.includes(',')) {
                        const parts = this.value.split(/[\s,]+/);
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

            document.querySelectorAll('.department-card').forEach(deptCard => {
                const deptId = deptCard.getAttribute('data-id');
                let deptHasMatch = false;

                // If filter is "my", we only show IT department (deptId === 'it')
                if (activeFilter === 'my' && deptId !== 'it') {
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
        }
        // Upload Modal Global Variables
        let currentUploadStep = 1;
        let selectedUploadFiles = [];
        let keywordTags = [];

        // Tag Input Helper Functions
        function renderTags() {
            const container = document.getElementById('keywords-container');
            if (!container) return;
            
            const existingTags = container.querySelectorAll('.tag-badge');
            existingTags.forEach(tag => tag.remove());
            
            const inputElement = document.getElementById('doc-upload-keywords-input');
            
            keywordTags.forEach((tag, index) => {
                const badge = document.createElement('div');
                badge.className = 'tag-badge';
                badge.innerHTML = `
                    ${tag}
                    <button type="button" class="tag-badge-remove-btn" onclick="removeTag(${index}, event)">
                        <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                    </button>
                `;
                container.insertBefore(badge, inputElement);
            });
            
            const hiddenInput = document.getElementById('doc-upload-keywords');
            if (hiddenInput) {
                hiddenInput.value = keywordTags.join(',');
            }
            
            lucide.createIcons();
        }
        
        function addTag(tagText) {
            const tag = tagText.trim().replace(/^,+|,+$/g, '');
            if (tag && !keywordTags.includes(tag)) {
                keywordTags.push(tag);
                renderTags();
            }
        }
        
        function removeTag(index, event) {
            if (event) event.stopPropagation();
            keywordTags.splice(index, 1);
            renderTags();
        }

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
            
            const downloadBtn = document.getElementById('viewer-download-btn');
            if (doc.access_setting === 'Allow Download') {
                downloadBtn.style.display = 'inline-flex';
                downloadBtn.href = "{{ url('/documents/download') }}/" + doc.id;
                downloadBtn.target = "_blank";
            } else {
                downloadBtn.style.display = 'none';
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

        function closeDocDetailModal() {
            const overlay = document.getElementById('doc-detail-modal-overlay');
            overlay.classList.remove('show');
        }

        // Open Upload Modal
        function openUploadModal() {
            const overlay = document.getElementById('upload-modal-overlay');
            overlay.classList.add('show');
            resetUploadModal();
            lucide.createIcons();
        }

        // Close Upload Modal
        function closeUploadModal() {
            const overlay = document.getElementById('upload-modal-overlay');
            overlay.classList.remove('show');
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

            const todayISO = new Date().toISOString().split('T')[0];
            const dateCreatedInput = document.getElementById('doc-upload-date-created');
            if (dateCreatedInput) dateCreatedInput.value = todayISO;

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

        // File Selection Handlers
        function triggerFileSelect() {
            document.getElementById('upload-file-input').click();
        }

        function handleFileSelection(files) {
            if (files instanceof File) {
                addFileToArray(files);
            } else {
                for (let i = 0; i < files.length; i++) {
                    addFileToArray(files[i]);
                }
            }
            renderSelectedFiles();
        }

        function addFileToArray(file) {
            const ext = file.name.substring(file.name.lastIndexOf('.') + 1).toLowerCase();
            const allowed = ['pdf'];
            if (!allowed.includes(ext)) {
                alert('Only PDF files are allowed.');
                return;
            }
            if (!selectedUploadFiles.some(f => f.name === file.name)) {
                selectedUploadFiles.push(file);
            }
        }

        function removeSelectedFile(index, event) {
            if (event) event.stopPropagation();
            selectedUploadFiles.splice(index, 1);
            renderSelectedFiles();
        }

        function getFileDescription(fileName) {
            const ext = fileName.substring(fileName.lastIndexOf('.') + 1).toLowerCase();
            if (ext === 'pdf') return 'PDF file selected';
            if (ext === 'xls') return 'Excel (XLS) file selected';
            if (ext === 'xlsx') return 'Excel (XLSX) file selected';
            if (ext === 'xlss') return 'Excel (XLSS) file selected';
            if (ext === 'csv') return 'CSV file selected';
            return 'File selected';
        }

        function renderSelectedFiles() {
            const listContainer = document.getElementById('selected-files-list');
            if (!listContainer) return;
            
            listContainer.innerHTML = '';

            selectedUploadFiles.forEach((file, index) => {
                const card = document.createElement('div');
                card.className = 'selected-file-card-green';
                
                const desc = getFileDescription(file.name);

                card.innerHTML = `
                    <i data-lucide="check-circle-2" class="file-card-icon"></i>
                    <div class="file-card-details">
                        <span class="file-card-name">${file.name}</span>
                        <span class="file-card-desc">${desc}</span>
                    </div>
                    <button class="file-card-remove-btn" onclick="removeSelectedFile(${index}, event)">
                        <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                    </button>
                `;
                listContainer.appendChild(card);
            });

            // Update title prefill of Step 2 with the first file title
            if (selectedUploadFiles.length > 0) {
                const firstFileName = selectedUploadFiles[0].name;
                const titleWithoutExtension = firstFileName.substring(0, firstFileName.lastIndexOf('.')) || firstFileName;
                document.getElementById('doc-upload-title').value = titleWithoutExtension;
                document.getElementById('modal-next-btn').disabled = false;
            } else {
                document.getElementById('doc-upload-title').value = '';
                document.getElementById('modal-next-btn').disabled = true;
            }

            lucide.createIcons();
        }

        // Setup Department & Folder Options dynamically based on page type
        function setupModalDepartmentOptions() {
            const deptSelect = document.getElementById('doc-upload-dept');
            if (!deptSelect) return;
            deptSelect.innerHTML = '';

            // Check if we are on QMS dashboard (which has multiple departments)
            const qmsDeptList = document.getElementById('departments-list');
            
            if (qmsDeptList) {
                // QMS View has multiple departments
                const depts = [
                    { id: 'it', name: 'IT Department' },
                    { id: 'hr', name: 'HR Department' },
                    { id: 'finance', name: 'Finance Department' },
                    { id: 'qa', name: 'QA Department' }
                ];
                depts.forEach(d => {
                    const opt = document.createElement('option');
                    opt.value = d.id;
                    opt.textContent = d.name;
                    deptSelect.appendChild(opt);
                });
                document.getElementById('dept-form-group').style.display = 'flex';
            } else {
                // Staff / Manager / PIC View only has IT Department (implied)
                const opt = document.createElement('option');
                opt.value = 'it';
                opt.textContent = 'IT Department';
                deptSelect.appendChild(opt);
                document.getElementById('dept-form-group').style.display = 'none';
            }
            updateFolderOptions();
        }

        function updateFolderOptions() {
            const deptSelect = document.getElementById('doc-upload-dept');
            const folderSelect = document.getElementById('doc-upload-folder');
            if (!deptSelect || !folderSelect) return;

            const selectedDept = deptSelect.value;
            folderSelect.innerHTML = '';

            let folders = [];
            if (selectedDept === 'it') {
                folders = [
                    { id: 'it_tech_reports', name: 'Technical Reports' },
                    { id: 'it_incident_reports', name: 'Incident Reports' },
                    { id: 'it_change_requests', name: 'Change Requests' }
                ];
            } else if (selectedDept === 'hr') {
                folders = [
                    { id: 'hr_perf_reviews', name: 'Performance Reviews' },
                    { id: 'hr_policies', name: 'HR Policies' }
                ];
            } else if (selectedDept === 'finance') {
                folders = [
                    { id: 'fin_budget', name: 'Budget Sheets' },
                    { id: 'fin_expenses', name: 'Expense Reports' }
                ];
            } else if (selectedDept === 'qa') {
                folders = [
                    { id: 'qa_test_logs', name: 'Test Logs' },
                    { id: 'qa_release', name: 'Release Guidelines' }
                ];
            }

            folders.forEach(f => {
                const opt = document.createElement('option');
                opt.value = f.id;
                opt.textContent = f.name;
                folderSelect.appendChild(opt);
            });
        }

        function selectSecurityLevel(level) {
            const card = document.querySelector(`.security-card-option[data-value="${level}"]`);
            if (card && card.classList.contains('disabled')) return;

            document.getElementById('doc-upload-status').value = level;
            
            document.querySelectorAll('.security-card-option').forEach(c => {
                c.classList.remove('selected');
            });
            if (card) card.classList.add('selected');

            // Update helper text msg
            const helper = document.getElementById('security-helper-msg');
            if (helper) {
                if (level === 'Open') {
                    helper.textContent = 'Accessible by all users in the IT department.';
                    helper.style.color = '#63768e';
                } else if (level === 'Confidential') {
                    helper.textContent = 'Requires selected authorized users to access.';
                    helper.style.color = '#b45309';
                } else if (level === 'Top Secret') {
                    helper.textContent = 'Requires authorized users + PIN verification before viewing.';
                    helper.style.color = '#b91c1c';
                }
            }

            // Show / hide Authorized Users section
            const authSection = document.getElementById('authorized-users-section');
            if (authSection) {
                if (level === 'Confidential' || level === 'Top Secret') {
                    authSection.style.display = 'block';
                } else {
                    authSection.style.display = 'none';
                    resetAuthorizedUsers();
                }
            }
        }

        /* ---- Authorized Users Picker ---- */
        let authorizedUsers = [];
        let authSearchTimeout = null;

        function getInitials(name) {
            return name.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
        }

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
        }

        function removeAuthorizedUser(userId) {
            authorizedUsers = authorizedUsers.filter(u => u.id !== userId);
            renderAuthorizedUserTags();
        }

        function resetAuthorizedUsers() {
            authorizedUsers = [];
            renderAuthorizedUserTags();
            const dropdown = document.getElementById('authorized-users-dropdown');
            if (dropdown) dropdown.style.display = 'none';
            const searchInput = document.getElementById('authorized-users-search');
            if (searchInput) searchInput.value = '';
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

        function addAuthorizedUser(user) {
            if (!authorizedUsers.find(u => u.id === user.id)) {
                authorizedUsers.push(user);
                renderAuthorizedUserTags();
            }
        }

        function validateStep2() {
            const title = document.getElementById('doc-upload-title').value.trim();
            const category = document.getElementById('doc-upload-category').value;
            const desc = document.getElementById('doc-upload-desc').value.trim();
            const type = document.getElementById('doc-upload-type').value;
            const access = document.getElementById('doc-upload-access').value;
            const status = document.getElementById('doc-upload-status').value;

            if (!title) {
                alert('Document Title is required.');
                return false;
            }
            if (!category) {
                alert('Category is required.');
                return false;
            }
            if (!desc) {
                alert('Description is required.');
                return false;
            }
            if (!type) {
                alert('Document Type is required.');
                return false;
            }
            if (!access) {
                alert('Document Access Setting is required.');
                return false;
            }
            if (!status) {
                alert('Security Level is required.');
                return false;
            }
            return true;
        }

        // Navigation Steps
        function populateConfirmationScreen() {
            // Fill file details (just taking the first file as primary for the preview)
            const baseTitle = document.getElementById('doc-upload-title').value || (selectedUploadFiles[0] ? selectedUploadFiles[0].name : 'Document');
            const fileDesc = document.getElementById('doc-upload-desc').value || '-';
            const category = document.getElementById('doc-upload-category').value || '-';
            const type = document.getElementById('doc-upload-type').value || '-';
            const access = document.getElementById('doc-upload-access').value || '-';
            const status = document.getElementById('doc-upload-status').value || 'Open';
            const docNumber = document.getElementById('doc-upload-number').value || '-';
            const dateCreated = document.getElementById('doc-upload-date-created').value || '-';
            const dateExpiry = document.getElementById('doc-upload-date-expiry').value || '-';
            
            const deptSelect = document.getElementById('doc-upload-dept');
            const deptName = deptSelect ? (deptSelect.options[deptSelect.selectedIndex]?.textContent || 'IT') : 'IT';

            // Populate text
            document.getElementById('confirm-title').textContent = baseTitle;
            document.getElementById('confirm-category-sub').textContent = category;
            
            document.getElementById('confirm-dept').textContent = deptName;
            document.getElementById('confirm-category').textContent = category;
            document.getElementById('confirm-doc-number').textContent = docNumber;
            document.getElementById('confirm-date-created').textContent = dateCreated;
            document.getElementById('confirm-date-expiry').textContent = dateExpiry;
            document.getElementById('confirm-doc-type').textContent = type;
            document.getElementById('confirm-access').textContent = access;
            document.getElementById('confirm-desc').textContent = fileDesc;

            // Security badge
            const secBadge = document.getElementById('confirm-security-badge');
            const secText = document.getElementById('confirm-security');
            secText.textContent = status;
            secBadge.className = 'badge-outline';
            if(status === 'Open') {
                secBadge.classList.add('badge-green');
                secBadge.innerHTML = '<i data-lucide="shield-check"></i> <span id="confirm-security">Open</span>';
            } else if(status === 'Confidential') {
                secBadge.classList.add('badge-orange');
                secBadge.innerHTML = '<i data-lucide="shield-alert"></i> <span id="confirm-security">Confidential</span>';
            } else {
                secBadge.classList.add('badge-red');
                secBadge.innerHTML = '<i data-lucide="shield"></i> <span id="confirm-security">Top Secret</span>';
            }
            document.getElementById('confirm-type').textContent = type;

            // Populate File Card
            if (selectedUploadFiles.length > 0) {
                const f = selectedUploadFiles[0];
                document.getElementById('confirm-filename').textContent = f.name;
                document.getElementById('confirm-file-desc').textContent = getFileDescription(f.name);
                const ext = f.name.substring(f.name.lastIndexOf('.') + 1).toUpperCase();
                document.getElementById('confirm-file-ext-pill').textContent = ext;
                document.getElementById('confirm-file-ext-badge').textContent = ext;
            }

            // Populate keywords
            const kwContainer = document.getElementById('confirm-keywords-container');
            kwContainer.innerHTML = '';
            if (typeof keywordTags !== 'undefined' && keywordTags.length > 0) {
                keywordTags.forEach(tag => {
                    const span = document.createElement('span');
                    span.className = 'tag-badge';
                    span.textContent = tag;
                    kwContainer.appendChild(span);
                });
            } else {
                kwContainer.textContent = '-';
            }

            lucide.createIcons();
        }

        // Setup PIN boxes auto-advance logic
        function setupPinBoxes() {
            const boxes = document.querySelectorAll('.pin-box');
            boxes.forEach((box, index) => {
                box.value = '';
                box.readOnly = false;
                
                box.addEventListener('input', function() {
                    if(this.value.length === 1 && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }
                });
                box.addEventListener('keydown', function(e) {
                    if(e.key === 'Backspace' && this.value === '' && index > 0) {
                        boxes[index - 1].focus();
                    }
                });
            });
        }

        function goToNextStep() {
            if (currentUploadStep === 1) {
                currentUploadStep = 2;
                document.getElementById('step-1-circle').className = 'step-circle completed';
                document.getElementById('step-1-line').className = 'step-line completed';
                document.getElementById('step-2-circle').className = 'step-circle active';
                document.getElementById('step-label-text').textContent = 'Document Info';
                
                document.getElementById('upload-step-1').style.display = 'none';
                document.getElementById('upload-step-2').style.display = 'block';
                document.getElementById('modal-back-btn').style.display = 'block';
                document.getElementById('modal-next-btn').textContent = 'Continue';
            } else if (currentUploadStep === 2) {
                if (!validateStep2()) return;

                currentUploadStep = 3;
                document.getElementById('step-2-circle').className = 'step-circle completed';
                document.getElementById('step-2-line').className = 'step-line completed';
                document.getElementById('step-3-circle').className = 'step-circle active';
                document.getElementById('step-label-text').textContent = 'Confirmation';
                
                populateConfirmationScreen();
                setupPinBoxes();
                
                document.getElementById('upload-step-2').style.display = 'none';
                document.getElementById('upload-step-3').style.display = 'block';
                document.getElementById('modal-back-btn').style.display = 'block';
                document.getElementById('modal-next-btn').textContent = 'Upload';
            } else if (currentUploadStep === 3) {
                currentUploadStep = 4;
                document.getElementById('step-3-circle').className = 'step-circle completed';
                document.getElementById('step-label-text').textContent = 'Success';
                
                document.getElementById('upload-step-3').style.display = 'none';
                document.getElementById('upload-step-4').style.display = 'block';
                document.getElementById('modal-back-btn').style.display = 'none';
                document.getElementById('modal-next-btn').style.display = 'none';
                
                // Simulate Uploading
                setTimeout(completeUploadSimulation, 1500);
            }
        }

        function goToPreviousStep() {
            if (currentUploadStep === 2) {
                currentUploadStep = 1;
                document.getElementById('step-1-circle').className = 'step-circle active';
                document.getElementById('step-1-line').className = 'step-line';
                document.getElementById('step-2-circle').className = 'step-circle';
                document.getElementById('step-label-text').textContent = 'Select File';
                
                document.getElementById('upload-step-2').style.display = 'none';
                document.getElementById('upload-step-1').style.display = 'block';
                document.getElementById('modal-back-btn').style.display = 'none';
                document.getElementById('modal-next-btn').textContent = 'Continue';
            } else if (currentUploadStep === 3) {
                currentUploadStep = 2;
                document.getElementById('step-2-circle').className = 'step-circle active';
                document.getElementById('step-2-line').className = 'step-line';
                document.getElementById('step-3-circle').className = 'step-circle';
                document.getElementById('step-label-text').textContent = 'Document Info';
                
                document.getElementById('upload-step-3').style.display = 'none';
                document.getElementById('upload-step-2').style.display = 'block';
                document.getElementById('modal-back-btn').style.display = 'block';
                document.getElementById('modal-next-btn').textContent = 'Continue';
            }
        }

        
        async function completeUploadSimulation() {
            const formData = new FormData();
            
            if (selectedUploadFiles.length > 0) {
                formData.append('file', selectedUploadFiles[0]);
            }
            
            const baseTitle = document.getElementById('doc-upload-title').value || (selectedUploadFiles[0] ? selectedUploadFiles[0].name : 'Document');
            
            formData.append('title', baseTitle);
            formData.append('category', document.getElementById('doc-upload-category').value);
            formData.append('manual_document_number', document.getElementById('doc-upload-number').value);
            formData.append('description', document.getElementById('doc-upload-desc').value);
            formData.append('date_created', document.getElementById('doc-upload-date-created').value);
            formData.append('date_expiry', document.getElementById('doc-upload-date-expiry').value);
            formData.append('document_type', document.getElementById('doc-upload-type').value);
            formData.append('access_setting', document.getElementById('doc-upload-access').value);
            formData.append('department', document.getElementById('doc-upload-dept').value || '');
            formData.append('folder', document.getElementById('doc-upload-folder').value || '');
            formData.append('security_level', document.getElementById('doc-upload-status').value);
            formData.append('keywords', document.getElementById('doc-upload-keywords').value);
            formData.append('authorized_users', document.getElementById('doc-upload-authorized-users').value || '[]');
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            try {
                const response = await fetch('/documents/upload', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    const doc = result.document;
                    const deptSelect = document.getElementById('doc-upload-dept');
                    const deptName = (deptSelect && deptSelect.options[deptSelect.selectedIndex]) ? deptSelect.options[deptSelect.selectedIndex].textContent : (doc.department || 'General');
                    
                    const catWithSec = (doc.category || 'Uncategorized');
                    
                    doc.creator_name = currentUserName; // Since they just uploaded it
                    addDocumentToDOM(doc, deptName, catWithSec, true);
                    
                    // Update Success view UI
                    document.getElementById('upload-loading-view').style.display = 'none';
                    document.getElementById('upload-success-view').style.display = 'flex';
                    document.getElementById('upload-success-msg').textContent = `Your document has been successfully uploaded to ${deptName} -> ${catWithSec}.`;
                    
                    const footer = document.getElementById('modal-footer-btns');
                    footer.innerHTML = '';
                    
                    const doneBtn = document.createElement('button');
                    doneBtn.className = 'modal-btn modal-btn-primary';
                    doneBtn.textContent = 'Done';
                    doneBtn.style.marginLeft = 'auto';
                    doneBtn.onclick = function() {
                        closeUploadModal();
                        window.location.reload();
                    };
                    footer.appendChild(doneBtn);
                    
                    lucide.createIcons();
                } else {
                    alert('Upload failed: ' + (result.message || 'Unknown error'));
                    closeUploadModal();
                }
            } catch (error) {
                console.error(error);
                alert('Upload error: ' + (error.message || error));
                closeUploadModal();
            }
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

            let statusPillHTML = '';
            if (status === 'Open') {
                statusPillHTML = `<span class="status-pill open-badge"><i data-lucide="shield-check" class="badge-icon"></i>Open</span>`;
            } else if (status === 'Confidential') {
                statusPillHTML = `<span class="status-pill conf-badge"><i data-lucide="shield-alert" class="badge-icon"></i>Confidential</span>`;
            } else {
                statusPillHTML = `<span class="status-pill ts-badge"><i data-lucide="shield" class="badge-icon"></i>Top Secret</span>`;
            }

            let titleHTML = `<h4 class="doc-title">${title}</h4>`;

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
                    <div class="doc-right-area">
                        ${statusPillHTML}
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
                const lastSeenLabel2 = doc.last_seen_by_name ? 'Last seen by: ' + doc.last_seen_by_name : '—';
                docItem.innerHTML = `
                    <div class="doc-left-area">
                        <i data-lucide="file" class="doc-type-icon"></i>
                        <div class="doc-details">
                            <h4 class="doc-title">${title}</h4>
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
                    <div class="doc-right-area">
                        ${statusPillHTML}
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
        async function fetchForMeDocuments() {
            try {
                const res = await fetch('/documents/for-me');
                const data = await res.json();
                window.forMeDocuments = data;
                updateForMeCounter();
                
                // If currently viewing "For Me", re-render the list
                const activeToggle = document.querySelector('.toggle-btn.active');
                if (activeToggle && activeToggle.getAttribute('data-filter') === 'for-me') {
                    renderForMeDocuments();
                }
            } catch (e) {
                console.error('Error fetching for-me documents', e);
            }
        }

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

        function renderForMeDocuments() {
            const container = document.getElementById('for-me-list-container');
            if (!container) return;
            container.innerHTML = '';

            const q = (document.getElementById('for-me-search-input')?.value || '').toLowerCase().trim();
            const filtered = window.forMeDocuments.filter(doc => {
                return doc.title.toLowerCase().includes(q) || doc.document_code.toLowerCase().includes(q);
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="for-me-empty">
                        <i data-lucide="inbox" class="for-me-empty-icon"></i>
                        <h4 class="for-me-empty-title">No documents for you</h4>
                        <p class="for-me-empty-text">Documents shared with you specifically will appear here.</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }

            filtered.forEach(doc => {
                const confirmed = doc.handover_confirmed_by || [];
                const isHandoverRequired = !confirmed.includes(currentUserId);
                const createdDate = new Date(doc.created_at || doc.date_created);
                const dateStr = createdDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

                const item = document.createElement('div');
                item.className = 'for-me-item';
                item.setAttribute('onclick', `handleForMeClick(${doc.id})`);
                
                const leftHTML = `
                    <div class="for-me-item-left">
                        <div class="for-me-item-title">${doc.title}</div>
                        <div class="for-me-item-meta-row">
                            <span class="for-me-dept-badge">
                                <span class="for-me-dept-dot"></span>
                                ${doc.department ? doc.department.toUpperCase() : 'IT'}
                            </span>
                            <span class="for-me-doc-numbers">${doc.document_code} &nbsp;&middot;&nbsp; ${doc.manual_document_number || '-'}</span>
                            <span class="for-me-shared-by">Shared by ${doc.creator?.name || 'Unknown'} on ${dateStr}</span>
                        </div>
                        <span class="for-me-view-only-link">
                            <i data-lucide="eye" style="width: 14px; height: 14px;"></i> View only
                        </span>
                    </div>
                `;

                const secBadgeClass = doc.security_level === 'Confidential' ? 'badge-orange' : 'badge-red';
                const secIcon = doc.security_level === 'Confidential' ? 'shield-alert' : 'shield';

                const rightHTML = `
                    <div class="for-me-item-right">
                        ${isHandoverRequired ? `
                            <span class="for-me-handover-badge">
                                <i data-lucide="alert-triangle" style="width: 12px; height: 12px;"></i>
                                Handover Required
                            </span>
                        ` : `
                            <span class="for-me-confirmed-badge">
                                <i data-lucide="check-circle-2" style="width: 12px; height: 12px;"></i>
                                Received
                            </span>
                        `}
                        <span class="badge-outline ${secBadgeClass}">
                            <i data-lucide="${secIcon}" style="width: 14px; height: 14px;"></i>
                            ${doc.security_level}
                        </span>
                    </div>
                `;

                item.innerHTML = leftHTML + rightHTML;
                container.appendChild(item);
            });

            lucide.createIcons();
        }

        function handleForMeClick(id) {
            const doc = window.forMeDocuments.find(d => d.id === id);
            if (!doc) return;
            
            const confirmed = doc.handover_confirmed_by || [];
            const isHandoverRequired = !confirmed.includes(currentUserId);
            
            if (isHandoverRequired) {
                openHandoverModal(id);
            } else {
                openDocDetailFromForMe(doc);
            }
        }

        let currentHandoverDoc = null;
        let pressHoldTimer = null;
        let pressHoldStart = 0;
        let pressHoldAnimFrame = null;

        function openHandoverModal(id) {
            const doc = window.forMeDocuments.find(d => d.id === id);
            if (!doc) return;
            if (doc.security_level === 'Top Secret') {
                openPinModal(doc.document_code, () => openHandoverModalInternal(id));
            } else {
                openHandoverModalInternal(id);
            }
        }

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

        function setupHwPinBoxes() {
            const boxes = document.querySelectorAll('.hw-pin-box');
            const pressHoldBtn = document.getElementById('press-hold-btn');
            if (boxes.length === 0 || !pressHoldBtn) return;

            // Remove existing event listeners by replacing inputs
            boxes.forEach((box, index) => {
                const newBox = box.cloneNode(true);
                box.parentNode.replaceChild(newBox, box);
            });

            // Re-select and attach listeners
            const newBoxes = document.querySelectorAll('.hw-pin-box');
            newBoxes.forEach((box, index) => {
                box.addEventListener('input', function() {
                    if (this.value.length === 1 && index < newBoxes.length - 1) {
                        newBoxes[index + 1].focus();
                    }
                    checkHwPinComplete();
                });
                box.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && this.value === '' && index > 0) {
                        newBoxes[index - 1].focus();
                    }
                    setTimeout(checkHwPinComplete, 50);
                });
            });

            function checkHwPinComplete() {
                const pin = Array.from(newBoxes).map(b => b.value).join('');
                if (pin.length === 6) {
                    pressHoldBtn.style.opacity = '1';
                    pressHoldBtn.style.pointerEvents = 'auto';
                } else {
                    pressHoldBtn.style.opacity = '0.5';
                    pressHoldBtn.style.pointerEvents = 'none';
                }
            }
        }

        function closeHandoverModal() {
            const overlay = document.getElementById('handover-modal-overlay');
            if (overlay) overlay.classList.remove('show');
            currentHandoverDoc = null;
            cancelPressHold();
        }

        function startPressHold(e) {
            e.preventDefault();
            if (!currentHandoverDoc) return;
            
            const confirmed = currentHandoverDoc.handover_confirmed_by || [];
            if (confirmed.includes(currentUserId)) return;

            const progress = document.getElementById('press-hold-progress');
            const label = document.getElementById('press-hold-label');
            
            pressHoldStart = Date.now();
            if (label) label.textContent = 'Confirming handover...';

            function animate() {
                const elapsed = Date.now() - pressHoldStart;
                const percent = Math.min(100, (elapsed / 3000) * 100);
                if (progress) progress.style.width = percent + '%';

                if (elapsed < 3000) {
                    pressHoldAnimFrame = requestAnimationFrame(animate);
                } else {
                    completeHandover();
                }
            }

            pressHoldAnimFrame = requestAnimationFrame(animate);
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

        function resetPressHoldBtn() {
            const label = document.getElementById('press-hold-label');
            if (label) label.textContent = 'Press & Hold to Confirm Handover';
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

        function openDocDetailFromForMe(doc) {
            let statusPillHTML = '';
            if (doc.security_level === 'Open') {
                statusPillHTML = `<span class="badge-outline badge-green"><i data-lucide="shield-check" style="width: 14px; height: 14px;"></i> Open</span>`;
            } else if (doc.security_level === 'Confidential') {
                statusPillHTML = `<span class="badge-outline badge-orange"><i data-lucide="shield-alert" style="width: 14px; height: 14px;"></i> Confidential</span>`;
            } else {
                statusPillHTML = `<span class="badge-outline badge-red"><i data-lucide="shield" style="width: 14px; height: 14px;"></i> Top Secret</span>`;
            }
            
            const createdDate = new Date(doc.created_at || doc.date_created);
            const dateStr = createdDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            
            openDocDetailModal(doc, statusPillHTML, dateStr);
        }

        function removeCreateTag(tag) {
            createKeywordTags = createKeywordTags.filter(t => t !== tag);
            document.getElementById('doc-create-keywords').value = createKeywordTags.join(',');
            
            const container = document.getElementById('create-keywords-container');
            if (container) {
                const badges = container.querySelectorAll('.tag-badge');
                badges.forEach(b => {
                    if (b.textContent.trim() === tag) {
                        b.remove();
                    }
                });
            }
        }
    </script>
    @include('components.custom-alerts')
</body>
</html>
