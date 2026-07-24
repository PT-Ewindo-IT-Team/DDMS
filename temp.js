
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize Lucide Icons
            
            lucide.createIcons();
            
            // Render existing documents from DB
            //($documents as $doc)
                addDocumentToDOM(
                    '{{ $doc->document_code }}',
                    '{{ $doc->title }}',
                    '{{ $doc->department ?? "General" }}',
                    '{{ $doc->category ?? "Uncategorized" }} - {{ $doc->security_level }}',
                    '{{ $doc->security_level }}',
                    '{{ $doc->department ?? "General" }}',
                    '{{ $doc->category ?? "Uncategorized" }} - {{ $doc->security_level }}',
                    '{{ $doc->access_setting }}',
                    '{{ $doc->id }}'
                );
            //


            // Setup Search and Filter Handlers
            const searchInput = document.getElementById('search-input');
            const statusFilter = document.getElementById('status-filter');
            
            if (searchInput) searchInput.addEventListener('input', filterDashboard);
            if (statusFilter) statusFilter.addEventListener('change', filterDashboard);

            // Bind click to existing Upload Document card
            document.querySelectorAll('.action-card').forEach(card => {
                const titleText = card.querySelector('.action-title');
                if (titleText && titleText.textContent.trim() === 'Upload Document') {
                    card.addEventListener('click', openUploadModal);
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
                    const foldersList = document.getElementById('folders-list');
                    const emptyState = document.getElementById('empty-state');
                    
                    if (isForMe) {
                        if (filtersBar) filtersBar.style.display = 'none';
                        if (foldersList) foldersList.style.display = 'none';
                        if (emptyState) emptyState.style.display = 'flex';
                    } else {
                        if (filtersBar) filtersBar.style.display = 'flex';
                        if (foldersList) foldersList.style.display = 'flex';
                        if (emptyState) emptyState.style.display = 'none';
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

        // Toggle Folder Expand/Collapse
        function toggleFolder(folderId) {
            const folderCard = document.querySelector(`.folder-card-block[data-folder-id="${folderId}"]`);
            if (!folderCard) return;

            const isExpanded = folderCard.classList.toggle('expanded');
            
            // Toggle Folder Chevron
            const chevron = folderCard.querySelector('.folder-chevron');
            if (chevron) {
                chevron.setAttribute('data-lucide', isExpanded ? 'chevron-up' : 'chevron-down');
            }

            // Re-render Lucide Icons for folder chevron
            lucide.createIcons({
                attrs: {
                    class: 'folder-chevron'
                },
                nameList: ['chevron-up', 'chevron-down']
            });
        }

        // Expand All Folders
        function expandAll() {
            document.querySelectorAll('.folder-card-block').forEach(folder => {
                folder.classList.add('expanded');
                const chevron = folder.querySelector('.folder-chevron');
                if (chevron) chevron.setAttribute('data-lucide', 'chevron-up');
            });

            lucide.createIcons();
        }

        // Collapse All Folders
        function collapseAll() {
            document.querySelectorAll('.folder-card-block').forEach(folder => {
                folder.classList.remove('expanded');
                const chevron = folder.querySelector('.folder-chevron');
                if (chevron) chevron.setAttribute('data-lucide', 'chevron-down');
            });

            lucide.createIcons();
        }

        // Search & Filter Logic
        function filterDashboard() {
            const query = document.getElementById('search-input').value.toLowerCase().trim();
            const selectedStatus = document.getElementById('status-filter').value;

            document.querySelectorAll('.folder-card-block').forEach(folderBlock => {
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
                    } else {
                        docItem.style.display = 'none';
                    }
                });

                // Hide or show folder based on matching documents
                if (folderHasMatch || (!query && !selectedStatus)) {
                    folderBlock.style.display = 'block';
                } else {
                    folderBlock.style.display = 'none';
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
            const isQms = !!document.getElementById('departments-list');
            const openCard = document.getElementById('security-card-open');
            if (isQms) {
                if (openCard) openCard.classList.add('disabled');
                selectSecurityLevel('Confidential');
            } else {
                if (openCard) openCard.classList.remove('disabled');
                selectSecurityLevel('Open');
            }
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

        // DOM Event Listeners for File Selection
        function addFileToArray(file) {
            const ext = file.name.substring(file.name.lastIndexOf('.') + 1).toLowerCase();
            const allowed = ['pdf', 'xls', 'xlsx', 'xlss', 'csv'];
            if (!allowed.includes(ext)) {
                alert('Only PDF, XLS, XLSX, XLSS, and CSV files are allowed.');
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
                    
                    const catWithSec = (doc.category || 'Uncategorized') + ' - ' + doc.security_level;
                    addDocumentToDOM(doc.document_code, doc.title, doc.department || 'General', catWithSec, doc.security_level, deptName, catWithSec, doc.access_setting, doc.id);
                    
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

        function addDocumentToDOM(docCode, title, deptId, folderId, status, deptName, folderName, accessSetting, docId) {
            const qmsDeptList = document.getElementById('departments-list');
            const todayStr = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            
            let statusPillHTML = '';
            if (status === 'Open') {
                statusPillHTML = `<span class="status-pill open-badge"><i data-lucide="shield-check" class="badge-icon"></i>Open</span>`;
            } else if (status === 'Confidential') {
                statusPillHTML = `<span class="status-pill conf-badge"><i data-lucide="shield-alert" class="badge-icon"></i>Confidential</span>`;
            } else {
                statusPillHTML = `<span class="status-pill ts-badge"><i data-lucide="shield" class="badge-icon"></i>Top Secret</span>`;
            }

            let titleHTML = `<h4 class="doc-title">${title}</h4>`;
            if (accessSetting === 'Allow Download') {
                titleHTML = `<a href="/documents/download/${docId}" class="doc-title downloadable-title" target="_blank">${title}</a>`;
            }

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
                docItem.setAttribute('data-status', status);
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
                                    Last opened: Just now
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
                docItem.setAttribute('data-status', status);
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
                                    Last opened: Just now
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

            lucide.createIcons();
        }
    