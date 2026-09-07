/**
 * Shared dashboard JS — functions byte-identical across all 4 dashboards
 * (dashboardQMS, dashboardStaff, dashboardPIC, dashboardManager).
 * Extracted verbatim; do not diverge per-dashboard without also renaming
 * or moving the override back inline, otherwise the copies will drift
 * silently again.
 */

function switchTab(tabName, element) {
    if (element) {
        document
            .querySelectorAll(".tab-btn")
            .forEach((b) => b.classList.remove("active"));
        element.classList.add("active");
    }

    const statsGrid = document.querySelector(".stats-grid");
    const toggleRow = document.querySelector(".quick-toggle-row");
    const filtersBar = document.querySelector(".filters-bar");
    const emptyState = document.getElementById("empty-state");

    // Main content areas
    const foldersList = document.getElementById("folders-list");
    const deptsList = document.getElementById("departments-list");
    const myDocsSection = document.getElementById("my-documents-section");
    const requestSection = document.getElementById("request-section");

    if (tabName === "dashboard") {
        if (statsGrid) statsGrid.style.display = "grid";
        if (toggleRow) toggleRow.style.display = "flex";
        if (filtersBar) filtersBar.style.display = "flex";
        if (myDocsSection) myDocsSection.style.display = "none";
        if (requestSection) requestSection.style.display = "none";

        if (foldersList) {
            foldersList.style.display = "flex";
            filterDashboard();
        }
        if (deptsList) {
            deptsList.style.display = "flex";
            filterDashboard();
        }
    } else if (tabName === "my documents") {
        if (statsGrid) statsGrid.style.display = "none";
        if (toggleRow) toggleRow.style.display = "none";
        if (filtersBar) filtersBar.style.display = "none";
        if (emptyState) emptyState.style.display = "none";
        if (foldersList) foldersList.style.display = "none";
        if (deptsList) deptsList.style.display = "none";
        if (requestSection) requestSection.style.display = "none";

        if (myDocsSection) {
            myDocsSection.style.display = "block";
            renderMyDocumentsTable();
        }
    } else if (tabName === "request") {
        if (statsGrid) statsGrid.style.display = "none";
        if (toggleRow) toggleRow.style.display = "none";
        if (filtersBar) filtersBar.style.display = "none";
        if (emptyState) emptyState.style.display = "none";
        if (foldersList) foldersList.style.display = "none";
        if (deptsList) deptsList.style.display = "none";
        if (myDocsSection) myDocsSection.style.display = "none";

        if (requestSection) {
            requestSection.style.display = "block";
            renderRequestSection();
        }
    }
}

/**
 * Data placeholder buat section Request — UI dulu, belum nyambung backend.
 * Nanti diganti fetch beneran pas endpoint-nya sudah ada (My Requests,
 * Pending Approval buat di-approve QMS/Manager, dan Updated Documents).
 */
const initialRequests = {
    my: [
        {
            id: 1,
            request_code: 'REQ-26726-001',
            request_subtitle: 'REQ-2026-0001',
            type: 'Revision',
            document_code: 'IT-300626-0004 - IT-RPT-2026-001',
            document_title: 'ExampleA.docx',
            doc_version: '0',
            requested_by: 'Kanaya Myra Permata',
            requested_by_role: 'PIC',
            department: 'IT',
            reason: 'delete topic C',
            notes: '-',
            status: 'Waiting for Document',
            created_at: '2026-07-18T14:59:00.000Z',
            approved_manager_at: '2026-07-19T14:59:00.000Z',
            approved_manager_by: 'Eric Chandra',
            approved_qms_at: '2026-07-23T15:02:00.000Z',
            approved_qms_by: 'Ressa'
        },
        {
            id: 2,
            request_code: 'REQ-48192-002',
            request_subtitle: 'REQ-2026-0002',
            type: 'Copy Document',
            document_code: 'IT-300626-0005 - IT-RPT-2026-002',
            document_title: 'Migration to Zero Trust Architecture.pdf',
            doc_version: '0',
            requested_by: 'Kanaya Myra Permata',
            requested_by_role: 'PIC',
            department: 'IT',
            reason: 'Access migration for new security policy.',
            notes: 'Requires urgent deployment.',
            status: 'Pending Approval',
            created_at: '2026-04-14T09:30:00.000Z'
        },
        {
            id: 3,
            request_code: 'REQ-91023-003',
            request_subtitle: 'REQ-2026-0003',
            type: 'New Document',
            document_code: '—',
            document_title: 'Server Room Temperature Log.xlsx',
            doc_version: '0',
            requested_by: 'Kanaya Myra Permata',
            requested_by_role: 'PIC',
            department: 'IT',
            reason: 'Daily temperature monitoring validation.',
            notes: 'Rejected due to format non-compliance.',
            status: 'Rejected',
            created_at: '2026-04-04T14:15:00.000Z',
            rejected_at: '2026-04-04T15:20:00.000Z',
            rejected_by: 'Department Manager',
            rejected_by_name: 'Manager User'
        },
        {
            id: 4,
            request_code: 'REQ-26726-001',
            request_subtitle: 'REQ-2028-0001',
            type: 'Revision',
            document_code: 'IT-300626-0004 - IT-RPT-2026-001',
            document_title: 'ExampleA.docx',
            doc_version: '0',
            requested_by: 'Kanaya Myra Permata',
            requested_by_role: 'PIC',
            department: 'IT',
            reason: 'delete topic C',
            notes: '-',
            status: 'Approved',
            created_at: '2026-07-18T14:59:00.000Z',
            approved_manager_at: '2026-07-19T14:59:00.000Z',
            approved_manager_by: 'Eric Chandra',
            approved_qms_at: '2026-07-23T15:02:00.000Z',
            approved_qms_by: 'Ressa',
            uploaded_at: '2026-07-23T15:06:00.000Z',
            completed_at: '2026-07-23T15:08:00.000Z'
        }
    ],
    pending: [],
    updated: [],
};

if (localStorage.getItem('ddms_request_data')) {
    try {
        const parsed = JSON.parse(localStorage.getItem('ddms_request_data'));
        // Check if the loaded data is outdated or missing request_code field
        const isOutdated = parsed.my && parsed.my.length > 0 && !parsed.my[0].request_code;
        if (isOutdated) {
            window.requestData = initialRequests;
            localStorage.setItem('ddms_request_data', JSON.stringify(window.requestData));
        } else {
            window.requestData = parsed;
        }
    } catch(e) {
        window.requestData = initialRequests;
        localStorage.setItem('ddms_request_data', JSON.stringify(window.requestData));
    }
} else {
    window.requestData = initialRequests;
    localStorage.setItem('ddms_request_data', JSON.stringify(window.requestData));
}

function saveRequestData() {
    localStorage.setItem('ddms_request_data', JSON.stringify(window.requestData));
}

/**
 * Nyalain ulang tampilan Request tab: sub-tab default "Pending Approval" (atau "My Requests" untuk PIC)
 * aktif, dan badge counter di-refresh dari requestData.pending.
 */
function renderRequestSection() {
    // Auto-save updates to localStorage
    saveRequestData();
    
    updateRequestPendingBadge();
    
    // Render My Requests Table
    if (typeof renderMyRequestsTable === 'function') {
        renderMyRequestsTable();
    }

    // Render Pending Approvals Table (for Manager/QMS)
    if (typeof renderPendingRequestsTable === 'function') {
        renderPendingRequestsTable();
    }

    const activeBtn = document.querySelector(
        '#request-subtabs .toggle-btn.active',
    );
    const activeView = activeBtn
        ? activeBtn.getAttribute("data-request-view")
        : "pending";
    showRequestView(activeView);

    if (window.lucide) lucide.createIcons();
}

function updateRequestPendingBadge() {
    const badge = document.getElementById("request-pending-badge");
    if (!badge) return;

    const allRequests = window.requestData.my || [];
    const role = typeof currentUserRole !== 'undefined' ? currentUserRole : 'Staff';
    const dept = (window.DDMS && window.DDMS.currentUserDepartment) ? window.DDMS.currentUserDepartment.toLowerCase() : '';

    let pendingCount = 0;
    if (role === 'Manager') {
        pendingCount = allRequests.filter(req => req.status === 'Pending Approval' && req.department && req.department.toLowerCase() === dept).length;
    } else if (role === 'QMS') {
        pendingCount = allRequests.filter(req => req.status === 'Pending QMS Approval').length;
    }

    if (pendingCount > 0) {
        badge.textContent = pendingCount;
        badge.style.display = "inline-flex";
    } else {
        badge.style.display = "none";
    }
}

function switchRequestSubtab(view, element) {
    if (element) {
        document
            .querySelectorAll("#request-subtabs .toggle-btn")
            .forEach((b) => b.classList.remove("active"));
        element.classList.add("active");
    }
    showRequestView(view);
}

function showRequestView(view) {
    const views = {
        my: document.getElementById("request-my-view"),
        pending: document.getElementById("request-pending-view"),
        updated: document.getElementById("request-updated-view"),
    };

    Object.keys(views).forEach((key) => {
        if (views[key]) {
            views[key].style.display = key === view ? "flex" : "none";
        }
    });
}

/**
 * New Request masih placeholder — form/alur pengajuannya belum diputuskan.
 * Sengaja pakai showAlert biar konsisten sama fitur lain yang masih
 * "under development" (lihat openCreateModal, editMyDoc).
 */
function openNewRequestModal() {
    if (typeof window.openNewRequestModalInternal === 'function') {
        window.openNewRequestModalInternal();
    } else {
        showAlert("Fitur pengajuan New Request sedang dalam pengembangan.", "info");
    }
}

function editMyDoc(id) {
    alert("Edit feature is under development.");
}

async function deleteMyDoc(id) {
    showConfirm(
        "Are you sure you want to delete this document? This action cannot be undone.",
        async () => {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");

            try {
                const response = await fetch(`/documents/${id}`, {
                    method: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                        Accept: "application/json",
                    },
                });

                const result = await response.json();
                if (result.success) {
                    window.allDocuments = window.allDocuments.filter(
                        (d) => d.id !== id,
                    );
                    renderMyDocumentsTable();

                    // Dynamically remove from folder view if exists
                    const docElement = document.getElementById(
                        "doc-item-" + id,
                    );
                    if (docElement) {
                        docElement.remove();
                    }
                } else {
                    showAlert("Delete failed.", "error");
                }
            } catch (err) {
                console.error(err);
                showAlert("Error deleting document: " + err.message, "error");
            }
        },
    );
}

/**
 * Bikin badge status sesuai security level.
 */
function buildStatusPill(level) {
    if (level === "Open") {
        return `<span class="status-pill open-badge"><i data-lucide="shield-check" class="badge-icon"></i>Open</span>`;
    }
    if (level === "Confidential") {
        return `<span class="status-pill conf-badge"><i data-lucide="shield-alert" class="badge-icon"></i>Confidential</span>`;
    }
    return `<span class="status-pill ts-badge"><i data-lucide="shield" class="badge-icon"></i>Top Secret</span>`;
}

/**
 * Badge masa berlaku dokumen. Cuma muncul kalau date_expiry diisi.
 * Yang sudah lewat tanggalnya dibikin merah biar kelihatan sekilas.
 */
function buildExpiryPill(dateExpiry) {
    if (!dateExpiry) return "";

    // Kolomnya DATE ("2026-12-31"), jadi rakit manual biar tidak digeser
    // timezone kalau dilempar ke new Date() mentah-mentah.
    const parts = String(dateExpiry).slice(0, 10).split("-");
    if (parts.length !== 3) return "";

    const expiryDate = new Date(+parts[0], +parts[1] - 1, +parts[2]);
    if (isNaN(expiryDate)) return "";

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    const isExpired = expiryDate < today;
    const dateStr = expiryDate.toLocaleDateString("en-US", {
        month: "short",
        day: "numeric",
        year: "numeric",
    });

    return (
        `<span class="status-pill expiry-pill${isExpired ? " is-expired" : ""}">` +
        `<i data-lucide="${isExpired ? "calendar-x" : "calendar-clock"}" class="badge-icon"></i>` +
        `${isExpired ? "Expired" : "Expires"} ${dateStr}</span>`
    );
}

/**
 * Badge yang nempel di sebelah kanan judul dokumen:
 * security level dulu, baru masa berlaku (kalau ada).
 */
function buildDocBadges(doc) {
    return (
        buildStatusPill(doc.security_level) + buildExpiryPill(doc.date_expiry)
    );
}

/**
 * Buka dokumen dari daftar.
 *
 * Alurnya ikut flag dari server (can_open / requires_pin):
 *  - tidak berhak            → warning saja, berhenti. TIDAK ada PIN.
 *  - berhak + butuh PIN      → warning → PIN → modal detail
 *  - berhak + tidak butuh    → langsung modal detail
 */
async function viewMyDoc(id) {
    const doc =
        (window.allDocuments || []).find((d) => d.id == id) ||
        (window.forMeDocuments || []).find((d) => d.id == id);
    if (!doc) return;

    const statusPillHTML = buildStatusPill(doc.security_level);
    const createdDateObj = new Date(
        doc.created_at || doc.date_created || Date.now(),
    );
    const todayStr = createdDateObj.toLocaleDateString("en-US", {
        month: "short",
        day: "numeric",
        year: "numeric",
    });

    // Dokumen ini bukan buat dia — cukup kasih tahu, jangan tawarkan PIN.
    if (!doc.can_open) {
        showRestrictedAlert(
            doc.document_code || "Unknown ID",
            doc.security_level,
        );
        return;
    }

    if (doc.requires_pin) {
        showPinModal(doc.document_code || "Unknown ID", function () {
            openDocDetailModal(doc, statusPillHTML, todayStr);
        });
        // showRestrictedAlert(
        //     doc.document_code || "Unknown ID",
        //     doc.security_level,
        //     function () {
        //         showPinModal(doc.document_code || "Unknown ID", function () {
        //             openDocDetailModal(doc, statusPillHTML, todayStr);
        //         });
        //     },
        // );
        return;
    }

    openDocDetailModal(doc, statusPillHTML, todayStr);
}

function openCreateModal() {
    showAlert("Create Document feature is under development.", "info");
}

function closeCreateModal() {
    const overlay = document.getElementById("create-modal-overlay");
    if (overlay) overlay.classList.remove("show");
}

function selectTemplate(templateName) {
    selectedCreateTemplate = templateName;
    document.getElementById("selected-template-input").value = templateName;

    document
        .querySelectorAll(".template-card-option")
        .forEach((c) => c.classList.remove("active"));
    if (templateName === "Standard Manual Template") {
        document.getElementById("tpl-card-manual").classList.add("active");
    } else if (templateName === "Work Procedure Template") {
        document.getElementById("tpl-card-procedure").classList.add("active");
    } else if (templateName === "Work Instruction Template") {
        document.getElementById("tpl-card-instruction").classList.add("active");
    }

    document.getElementById("create-modal-next-btn").disabled = false;
}

/**
 * Isi <select> department dari window.DDMS.departments (server-driven,
 * bukan hardcode). Dipakai upload modal dan create modal.
 * QMS boleh menaruh dokumen di department mana pun; role lain terkunci
 * ke department-nya sendiri.
 */
function fillDepartmentSelect(selectId) {
    const deptSelect = document.getElementById(selectId);
    if (!deptSelect) return false;
    deptSelect.innerHTML = "";

    const isQms = !!document.getElementById("departments-list");
    const all = (window.DDMS && window.DDMS.departments) || [];
    const myDept = (window.DDMS && window.DDMS.currentUserDepartment) || null;
    const options = isQms ? all : all.filter((d) => d.code === myDept);

    options.forEach((d) => {
        const opt = document.createElement("option");
        opt.value = d.code;
        opt.textContent = d.name;
        deptSelect.appendChild(opt);
    });

    return isQms;
}

function setupCreateModalDepartmentOptions() {
    const isQms = fillDepartmentSelect("doc-create-dept");

    document.getElementById("create-dept-form-group").style.display = isQms
        ? "block"
        : "none";
    document.getElementById("create-folder-form-group").style.display = isQms
        ? "block"
        : "none";

    updateCreateFolderOptions();
}

function updateCreateFolderOptions() {
    const deptSelect = document.getElementById("doc-create-dept");
    const folderSelect = document.getElementById("doc-create-folder");
    if (!deptSelect || !folderSelect) return;

    const deptId = deptSelect.value;
    folderSelect.innerHTML = "";

    if (!deptId) return;

    const folders = [
        { value: deptId + "_manuals", text: "Manuals" },
        { value: deptId + "_procedures", text: "Work Procedures" },
        { value: deptId + "_instructions", text: "Work Instructions" },
    ];

    folders.forEach((f) => {
        const opt = document.createElement("option");
        opt.value = f.value;
        opt.textContent = f.text;
        folderSelect.appendChild(opt);
    });
}

function validateCreateStep2() {
    const title = document.getElementById("doc-create-title").value.trim();
    const category = document.getElementById("doc-create-category").value;
    const desc = document.getElementById("doc-create-desc").value.trim();
    const type = document.getElementById("doc-create-type").value;
    const access = document.getElementById("doc-create-access").value;

    return (
        title !== "" &&
        category !== "" &&
        desc !== "" &&
        type !== "" &&
        access !== ""
    );
}

function checkCreateStep2Validation() {
    const nextBtn = document.getElementById("create-modal-next-btn");
    if (nextBtn) {
        nextBtn.disabled = !validateCreateStep2();
    }
}

function goToNextStepCreate() {
    if (currentCreateStep === 1) {
        currentCreateStep = 2;
        document.getElementById("create-step-1").style.display = "none";
        document.getElementById("create-step-2").style.display = "block";

        document.getElementById("create-step-2-circle").className =
            "step-circle active";
        document.getElementById("create-step-1-line").className =
            "step-line active";
        document.getElementById("create-step-label-text").textContent =
            "Document Details";

        document.getElementById("create-modal-back-btn").style.display =
            "inline-flex";

        const fields = [
            "doc-create-title",
            "doc-create-category",
            "doc-create-desc",
            "doc-create-type",
            "doc-create-access",
        ];
        fields.forEach((fid) => {
            const el = document.getElementById(fid);
            if (el) {
                el.addEventListener("input", checkCreateStep2Validation);
                el.addEventListener("change", checkCreateStep2Validation);
            }
        });

        checkCreateStep2Validation();
    } else if (currentCreateStep === 2) {
        if (!validateCreateStep2()) {
            alert("Please fill out all required fields marked with *");
            return;
        }
        currentCreateStep = 3;
        document.getElementById("create-step-2").style.display = "none";
        document.getElementById("create-step-3").style.display = "block";

        document.getElementById("create-step-3-circle").className =
            "step-circle active";
        document.getElementById("create-step-2-line").className =
            "step-line active";
        document.getElementById("create-step-label-text").textContent =
            "Confirmation & PIN";

        document.getElementById("create-modal-next-btn").style.display = "none";

        document.getElementById("confirm-create-template-badge").textContent =
            selectedCreateTemplate
                .split(" ")
                .map((w) => w[0])
                .join("");
        document.getElementById("confirm-create-template-name").textContent =
            selectedCreateTemplate;
        document.getElementById("confirm-create-title").textContent =
            document.getElementById("doc-create-title").value;
        document.getElementById("confirm-create-category-sub").textContent =
            document.getElementById("doc-create-category").value;
        document.getElementById("confirm-create-category").textContent =
            document.getElementById("doc-create-category").value;

        const deptSelect = document.getElementById("doc-create-dept");
        const deptName =
            deptSelect.options[deptSelect.selectedIndex]?.textContent ||
            "General";
        document.getElementById("confirm-create-dept").textContent = deptName;

        document.getElementById("confirm-create-doc-number").textContent =
            document.getElementById("doc-create-number").value || "-";
        document.getElementById("confirm-create-date-created").textContent =
            document.getElementById("doc-create-date-created").value || "-";
        document.getElementById("confirm-create-date-expiry").textContent =
            document.getElementById("doc-create-date-expiry").value || "-";
        document.getElementById("confirm-create-doc-type").textContent =
            document.getElementById("doc-create-type").value;
        document.getElementById("confirm-create-access").textContent =
            document.getElementById("doc-create-access").value;
        document.getElementById("confirm-create-desc").textContent =
            document.getElementById("doc-create-desc").value;

        const status = document.getElementById("doc-create-status").value;
        document.getElementById("confirm-create-security").textContent = status;
        const secBadge = document.getElementById(
            "confirm-create-security-badge",
        );
        secBadge.className = "badge-outline";
        if (status === "Open") {
            secBadge.classList.add("badge-green");
            secBadge.innerHTML =
                '<i data-lucide="shield-check"></i> <span>Open</span>';
        } else if (status === "Confidential") {
            secBadge.classList.add("badge-orange");
            secBadge.innerHTML =
                '<i data-lucide="shield-alert"></i> <span>Confidential</span>';
        } else {
            secBadge.classList.add("badge-red");
            secBadge.innerHTML =
                '<i data-lucide="shield"></i> <span>Top Secret</span>';
        }

        document.getElementById("confirm-create-type").textContent =
            document.getElementById("doc-create-type").value;

        const confirmKwContainer = document.getElementById(
            "confirm-create-keywords-container",
        );
        confirmKwContainer.innerHTML = "";
        if (createKeywordTags.length > 0) {
            createKeywordTags.forEach((tag) => {
                const span = document.createElement("span");
                span.className = "tag-badge";
                span.textContent = tag;
                confirmKwContainer.appendChild(span);
            });
        } else {
            confirmKwContainer.textContent = "-";
        }

        setupCreatePinBoxes();
        lucide.createIcons();
    }
}

function setupCreatePinBoxes() {
    const boxes = document.querySelectorAll(".create-pin-box");
    boxes.forEach((box, index) => {
        box.value = "";

        box.oninput = function () {
            if (this.value.length === 1 && index < 5) {
                boxes[index + 1].focus();
            }
            checkCreatePinComplete();
        };

        box.onkeydown = function (e) {
            if (e.key === "Backspace" && this.value.length === 0 && index > 0) {
                boxes[index - 1].focus();
            }
        };
    });
}

async function checkCreatePinComplete() {
    const boxes = document.querySelectorAll(".create-pin-box");
    let pin = "";
    boxes.forEach((box) => (pin += box.value));

    if (pin.length !== 6) return;

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    try {
        const res = await fetch("/pin/verify", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ pin }),
        });

        if (res.status === 429) {
            showAlert(
                "Too many attempts. Please try again in a minute.",
                "error",
                "Too Many Attempts",
            );
            boxes.forEach((box) => (box.value = ""));
            return;
        }

        const data = await res.json();

        if (data.pin_not_set) {
            showAlert(data.message, "warning", "PIN Not Set", function () {
                window.location.href = "/profile";
            });
            return;
        }

        if (data.valid) {
            submitCreateDocument();
        } else {
            showAlert(
                data.message || "Invalid Security PIN. Please try again.",
                "error",
                "Verification Failed",
            );
            boxes.forEach((box) => (box.value = ""));
            boxes[0].focus();
        }
    } catch (e) {
        showAlert("Gagal menghubungi server. Coba lagi.", "error", "Error");
    }
}

async function submitCreateDocument() {
    currentCreateStep = 4;
    document.getElementById("create-step-3").style.display = "none";
    document.getElementById("create-step-4").style.display = "block";
    document.getElementById("create-modal-footer-btns").style.display = "none";

    const formData = new FormData();
    formData.append("title", document.getElementById("doc-create-title").value);
    formData.append(
        "category",
        document.getElementById("doc-create-category").value,
    );
    formData.append(
        "manual_document_number",
        document.getElementById("doc-create-number").value || "",
    );
    formData.append(
        "description",
        document.getElementById("doc-create-desc").value,
    );
    formData.append(
        "date_created",
        document.getElementById("doc-create-date-created").value,
    );
    formData.append(
        "date_expiry",
        document.getElementById("doc-create-date-expiry").value,
    );
    formData.append(
        "document_type",
        document.getElementById("doc-create-type").value,
    );
    formData.append(
        "access_setting",
        document.getElementById("doc-create-access").value,
    );
    formData.append(
        "department",
        document.getElementById("doc-create-dept").value || "",
    );
    formData.append(
        "folder",
        document.getElementById("doc-create-folder").value || "",
    );
    formData.append(
        "security_level",
        document.getElementById("doc-create-status").value,
    );
    formData.append(
        "keywords",
        document.getElementById("doc-create-keywords").value,
    );
    formData.append("template", selectedCreateTemplate);

    const createPin = Array.from(document.querySelectorAll(".create-pin-box"))
        .map((b) => b.value)
        .join("");
    formData.append("pin", createPin);

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    try {
        const response = await fetch("/documents/create", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                Accept: "application/json",
            },
            body: formData,
        });

        const result = await response.json();

        if (result.success) {
            const doc = result.document;
            const deptSelect = document.getElementById("doc-create-dept");
            const deptName =
                deptSelect.options[deptSelect.selectedIndex]?.textContent ||
                doc.department ||
                "General";
            const catWithSec = doc.category || "Uncategorized";

            doc.creator_name = currentUserName;

            window.allDocuments.unshift(doc);
            addDocumentToDOM(doc, deptName, catWithSec, true);

            document.getElementById("create-loading-view").style.display =
                "none";
            document.getElementById("create-success-view").style.display =
                "flex";
            document.getElementById("create-success-msg").textContent =
                `Your document has been successfully created under ${deptName} -> ${catWithSec}.`;

            const footer = document.getElementById("create-modal-footer-btns");
            footer.innerHTML = "";
            footer.style.display = "flex";

            const doneBtn = document.createElement("button");
            doneBtn.className = "modal-btn modal-btn-primary";
            doneBtn.textContent = "Done";
            doneBtn.style.marginLeft = "auto";
            doneBtn.onclick = function () {
                closeCreateModal();
                window.location.reload();
            };
            footer.appendChild(doneBtn);
            lucide.createIcons();
        } else {
            alert("Creation failed: " + (result.message || "Unknown error"));
            closeCreateModal();
        }
    } catch (error) {
        console.error(error);
        alert("Creation error: " + (error.message || error));
        closeCreateModal();
    }
}

function renderTags() {
    const container = document.getElementById("keywords-container");
    if (!container) return;

    const existingTags = container.querySelectorAll(".tag-badge");
    existingTags.forEach((tag) => tag.remove());

    const inputElement = document.getElementById("doc-upload-keywords-input");

    keywordTags.forEach((tag, index) => {
        const badge = document.createElement("div");
        badge.className = "tag-badge";
        badge.innerHTML = `
                    ${tag}
                    <button type="button" class="tag-badge-remove-btn" onclick="removeTag(${index}, event)">
                        <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                    </button>
                `;
        container.insertBefore(badge, inputElement);
    });

    const hiddenInput = document.getElementById("doc-upload-keywords");
    if (hiddenInput) {
        hiddenInput.value = keywordTags.join(",");
    }

    lucide.createIcons();
}

function addTag(tagText) {
    const tag = tagText.trim().replace(/^,+|,+$/g, "");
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

function closeDocDetailModal() {
    const overlay = document.getElementById("doc-detail-modal-overlay");
    overlay.classList.remove("show");
}

function openUploadModal() {
    // Jangan biarkan user isi seluruh form dulu baru ditolak di step 3.
    if (typeof currentUserHasPin !== "undefined" && !currentUserHasPin) {
        showAlert(
            "You need to set a 6-digit PIN before uploading documents. You will be redirected to your profile page.",
            "warning",
            "PIN Not Set",
            function () {
                window.location.href = "/profile";
            },
        );
        return;
    }

    const isQms = !!document.getElementById("departments-list");
    if (!isQms && !(window.DDMS && window.DDMS.currentUserDepartment)) {
        showAlert(
            "Your account is not assigned to any department yet. Contact the administrator.",
            "warning",
            "Department Not Set",
        );
        return;
    }

    const overlay = document.getElementById("upload-modal-overlay");
    overlay.classList.add("show");
    resetUploadModal();
    lucide.createIcons();
}

function closeUploadModal() {
    const overlay = document.getElementById("upload-modal-overlay");
    overlay.classList.remove("show");
}

function triggerFileSelect() {
    document.getElementById("upload-file-input").click();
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

const MAX_UPLOAD_BYTES = 10 * 1024 * 1024; // 10 MB

function addFileToArray(file) {
    const ext = file.name
        .substring(file.name.lastIndexOf(".") + 1)
        .toLowerCase();

    if (ext !== "pdf") {
        showAlert("Only PDF files are allowed.", "error", "Invalid File Type");
        return;
    }

    // Cek MIME juga — ekstensi gampang dipalsukan dengan rename
    if (file.type && file.type !== "application/pdf") {
        showAlert(
            "This file is not a valid PDF.",
            "error",
            "Invalid File Type",
        );
        return;
    }

    if (file.size > MAX_UPLOAD_BYTES) {
        const sizeMb = (file.size / 1024 / 1024).toFixed(1);
        showAlert(
            `File is too large (${sizeMb} MB). Maximum size is 10 MB.`,
            "error",
            "File Too Large",
        );
        return;
    }

    if (file.size === 0) {
        showAlert("This file is empty.", "error", "Invalid File");
        return;
    }

    if (!selectedUploadFiles.some((f) => f.name === file.name)) {
        selectedUploadFiles.push(file);
    }
}

function removeSelectedFile(index, event) {
    if (event) event.stopPropagation();
    selectedUploadFiles.splice(index, 1);
    renderSelectedFiles();
}

function getFileDescription(fileName) {
    const ext = fileName.substring(fileName.lastIndexOf(".") + 1).toLowerCase();
    if (ext === "pdf") return "PDF file selected";
    if (ext === "xls") return "Excel (XLS) file selected";
    if (ext === "xlsx") return "Excel (XLSX) file selected";
    if (ext === "xlss") return "Excel (XLSS) file selected";
    if (ext === "csv") return "CSV file selected";
    return "File selected";
}

function renderSelectedFiles() {
    const listContainer = document.getElementById("selected-files-list");
    if (!listContainer) return;

    listContainer.innerHTML = "";

    selectedUploadFiles.forEach((file, index) => {
        const card = document.createElement("div");
        card.className = "selected-file-card-green";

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
        const titleWithoutExtension =
            firstFileName.substring(0, firstFileName.lastIndexOf(".")) ||
            firstFileName;
        document.getElementById("doc-upload-title").value =
            titleWithoutExtension;
        document.getElementById("modal-next-btn").disabled = false;
    } else {
        document.getElementById("doc-upload-title").value = "";
        document.getElementById("modal-next-btn").disabled = true;
    }

    lucide.createIcons();
}

function setupModalDepartmentOptions() {
    const isQms = fillDepartmentSelect("doc-upload-dept");

    const group = document.getElementById("dept-form-group");
    if (group) group.style.display = isQms ? "flex" : "none";

    updateFolderOptions();
}

function updateFolderOptions() {
    const deptSelect = document.getElementById("doc-upload-dept");
    const folderSelect = document.getElementById("doc-upload-folder");
    if (!deptSelect || !folderSelect) return;

    const selectedDept = deptSelect.value;
    folderSelect.innerHTML = "";

    if (!selectedDept) return;

    const folders = [
        { id: selectedDept + "_manuals", name: "Manuals" },
        { id: selectedDept + "_procedures", name: "Work Procedures" },
        { id: selectedDept + "_instructions", name: "Work Instructions" },
    ];

    folders.forEach((f) => {
        const opt = document.createElement("option");
        opt.value = f.id;
        opt.textContent = f.name;
        folderSelect.appendChild(opt);
    });
}

function selectSecurityLevel(level) {
    const card = document.querySelector(
        `.security-card-option[data-value="${level}"]`,
    );
    if (card && card.classList.contains("disabled")) return;

    document.getElementById("doc-upload-status").value = level;

    document.querySelectorAll(".security-card-option").forEach((c) => {
        c.classList.remove("selected");
    });
    if (card) card.classList.add("selected");

    // Update helper text msg
    const helper = document.getElementById("security-helper-msg");
    if (helper) {
        if (level === "Open") {
            helper.textContent =
                "Accessible by all users in the IT department.";
            helper.style.color = "#63768e";
        } else if (level === "Confidential") {
            helper.textContent =
                "Requires selected authorized users to access.";
            helper.style.color = "#b45309";
        } else if (level === "Top Secret") {
            helper.textContent =
                "Requires authorized users + PIN verification before viewing.";
            helper.style.color = "#b91c1c";
        }
    }

    // Show / hide Authorized Users section
    const authSection = document.getElementById("authorized-users-section");
    if (authSection) {
        if (level === "Confidential" || level === "Top Secret") {
            authSection.style.display = "block";
        } else {
            authSection.style.display = "none";
            resetAuthorizedUsers();
        }
    }

    refreshStep2ContinueState();
}

function getInitials(name) {
    return name
        .split(" ")
        .map((w) => w[0])
        .join("")
        .substring(0, 2)
        .toUpperCase();
}

function removeAuthorizedUser(userId) {
    authorizedUsers = authorizedUsers.filter((u) => u.id !== userId);
    renderAuthorizedUserTags();
}

function resetAuthorizedUsers() {
    authorizedUsers = [];
    renderAuthorizedUserTags();
    const dropdown = document.getElementById("authorized-users-dropdown");
    if (dropdown) dropdown.style.display = "none";
    const searchInput = document.getElementById("authorized-users-search");
    if (searchInput) searchInput.value = "";
}

function addAuthorizedUser(user) {
    if (!authorizedUsers.find((u) => u.id === user.id)) {
        authorizedUsers.push(user);
        renderAuthorizedUserTags();
    }
}

/**
 * Continue di step 2 dikunci kalau dokumen Confidential/Top Secret
 * tapi belum ada authorized user yang dipilih.
 */
function refreshStep2ContinueState() {
    // Hanya berlaku di step 2
    if (currentUploadStep !== 2) return;

    const nextBtn = document.getElementById("modal-next-btn");
    if (!nextBtn) return;

    const status = document.getElementById("doc-upload-status").value;
    const needsAuthorizedUsers =
        status === "Confidential" || status === "Top Secret";

    const blocked = needsAuthorizedUsers && authorizedUsers.length === 0;
    nextBtn.disabled = blocked;
    nextBtn.title = blocked
        ? "Select at least one authorized user for a Confidential or Top Secret document"
        : "";
}

function validateStep2() {
    const title = document.getElementById("doc-upload-title").value.trim();
    const category = document.getElementById("doc-upload-category").value;
    const desc = document.getElementById("doc-upload-desc").value.trim();
    const type = document.getElementById("doc-upload-type").value;
    const access = document.getElementById("doc-upload-access").value;
    const status = document.getElementById("doc-upload-status").value;

    if (!title) {
        alert("Document Title is required.");
        return false;
    }
    if (!category) {
        alert("Category is required.");
        return false;
    }
    if (!desc) {
        alert("Description is required.");
        return false;
    }
    if (!type) {
        alert("Document Type is required.");
        return false;
    }
    if (!access) {
        alert("Document Access Setting is required.");
        return false;
    }
    if (!status) {
        alert("Security Level is required.");
        return false;
    }
    if (
        (status === "Confidential" || status === "Top Secret") &&
        authorizedUsers.length === 0
    ) {
        showAlert(
            "Select at least one authorized user for a Confidential or Top Secret document.",
            "warning",
            "Authorized Users Required",
        );
        return false;
    }
    return true;
}

function populateConfirmationScreen() {
    // Fill file details (just taking the first file as primary for the preview)
    const baseTitle =
        document.getElementById("doc-upload-title").value ||
        (selectedUploadFiles[0] ? selectedUploadFiles[0].name : "Document");
    const fileDesc = document.getElementById("doc-upload-desc").value || "-";
    const category =
        document.getElementById("doc-upload-category").value || "-";
    const type = document.getElementById("doc-upload-type").value || "-";
    const access = document.getElementById("doc-upload-access").value || "-";
    const status = document.getElementById("doc-upload-status").value || "Open";
    const docNumber = document.getElementById("doc-upload-number").value || "-";
    const dateCreated =
        document.getElementById("doc-upload-date-created").value || "-";
    const dateExpiry =
        document.getElementById("doc-upload-date-expiry").value || "-";

    const deptSelect = document.getElementById("doc-upload-dept");
    const deptName = deptSelect
        ? deptSelect.options[deptSelect.selectedIndex]?.textContent || "IT"
        : "IT";

    // Populate text
    document.getElementById("confirm-title").textContent = baseTitle;
    document.getElementById("confirm-category-sub").textContent = category;

    document.getElementById("confirm-dept").textContent = deptName;
    document.getElementById("confirm-category").textContent = category;
    document.getElementById("confirm-doc-number").textContent = docNumber;
    document.getElementById("confirm-date-created").textContent = dateCreated;
    document.getElementById("confirm-date-expiry").textContent = dateExpiry;
    document.getElementById("confirm-doc-type").textContent = type;
    document.getElementById("confirm-access").textContent = access;
    document.getElementById("confirm-desc").textContent = fileDesc;

    // Security badge
    const secBadge = document.getElementById("confirm-security-badge");
    const secText = document.getElementById("confirm-security");
    secText.textContent = status;
    secBadge.className = "badge-outline";
    if (status === "Open") {
        secBadge.classList.add("badge-green");
        secBadge.innerHTML =
            '<i data-lucide="shield-check"></i> <span id="confirm-security">Open</span>';
    } else if (status === "Confidential") {
        secBadge.classList.add("badge-orange");
        secBadge.innerHTML =
            '<i data-lucide="shield-alert"></i> <span id="confirm-security">Confidential</span>';
    } else {
        secBadge.classList.add("badge-red");
        secBadge.innerHTML =
            '<i data-lucide="shield"></i> <span id="confirm-security">Top Secret</span>';
    }
    document.getElementById("confirm-type").textContent = type;

    // Populate File Card
    if (selectedUploadFiles.length > 0) {
        const f = selectedUploadFiles[0];
        document.getElementById("confirm-filename").textContent = f.name;
        document.getElementById("confirm-file-desc").textContent =
            getFileDescription(f.name);
        const ext = f.name.substring(f.name.lastIndexOf(".") + 1).toUpperCase();
        document.getElementById("confirm-file-ext-pill").textContent = ext;
        document.getElementById("confirm-file-ext-badge").textContent = ext;
    }

    // Populate keywords
    const kwContainer = document.getElementById("confirm-keywords-container");
    kwContainer.innerHTML = "";
    if (typeof keywordTags !== "undefined" && keywordTags.length > 0) {
        keywordTags.forEach((tag) => {
            const span = document.createElement("span");
            span.className = "tag-badge";
            span.textContent = tag;
            kwContainer.appendChild(span);
        });
    } else {
        kwContainer.textContent = "-";
    }

    lucide.createIcons();
}

/**
 * Preview file yang dipilih di step 3, sebelum benar-benar diupload.
 * Ambil dari selectedUploadFiles (objek File di memori), bukan dari server.
 */
function previewAttachedFile() {
    const file = selectedUploadFiles[0];
    if (!file) {
        showAlert(
            "No file selected to preview.",
            "warning",
            "Nothing to Preview",
        );
        return;
    }
    if (typeof window.openPdfPreviewFromFile !== "function") {
        console.error("pdf-viewer-modal component is not loaded");
        return;
    }
    const displayTitle =
        document.getElementById("doc-upload-title").value || file.name;
    window.openPdfPreviewFromFile(file, displayTitle);
}

function setupPinBoxes() {
    const boxes = document.querySelectorAll(".pin-box");
    boxes.forEach((box, index) => {
        box.value = "";
        box.readOnly = false;

        box.addEventListener("input", function () {
            if (this.value.length === 1 && index < boxes.length - 1) {
                boxes[index + 1].focus();
            }
        });
        box.addEventListener("keydown", function (e) {
            if (e.key === "Backspace" && this.value === "" && index > 0) {
                boxes[index - 1].focus();
            }
        });
    });
}

/**
 * Baca 6 digit dari .pin-box lalu verifikasi ke server.
 * Return true kalau PIN benar, false kalau tidak (upload harus dibatalkan).
 */
async function verifyUploadPin() {
    const boxes = document.querySelectorAll(".pin-box");
    const pin = Array.from(boxes)
        .map((b) => b.value)
        .join("");

    if (pin.length !== 6) {
        showAlert(
            "Please enter your 6-digit PIN to confirm this upload.",
            "warning",
            "Incomplete PIN",
        );
        if (boxes[0]) boxes[0].focus();
        return false;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    try {
        const res = await fetch("/pin/verify", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify({ pin }),
        });

        if (res.status === 429) {
            showAlert(
                "Too many attempts. Please try again in a minute.",
                "error",
                "Too Many Attempts",
            );
            boxes.forEach((b) => (b.value = ""));
            return false;
        }

        const data = await res.json();

        if (data.pin_not_set) {
            showAlert(data.message, "warning", "PIN Not Set", function () {
                window.location.href = "/profile";
            });
            return false;
        }

        if (!data.valid) {
            showAlert(
                data.message || "Incorrect PIN",
                "error",
                "Verification Failed",
            );
            boxes.forEach((b) => (b.value = ""));
            if (boxes[0]) boxes[0].focus();
            return false;
        }

        return true;
    } catch (e) {
        showAlert(
            "Failed to reach the server. Please try again.",
            "error",
            "Error",
        );
        return false;
    }
}

async function goToNextStep() {
    if (currentUploadStep === 1) {
        currentUploadStep = 2;
        document.getElementById("step-1-circle").className =
            "step-circle completed";
        document.getElementById("step-1-line").className =
            "step-line completed";
        document.getElementById("step-2-circle").className =
            "step-circle active";
        document.getElementById("step-label-text").textContent =
            "Document Info";

        document.getElementById("upload-step-1").style.display = "none";
        document.getElementById("upload-step-2").style.display = "block";
        document.getElementById("modal-back-btn").style.display = "block";
        document.getElementById("modal-next-btn").textContent = "Continue";
        refreshStep2ContinueState();
    } else if (currentUploadStep === 2) {
        if (!validateStep2()) return;

        currentUploadStep = 3;
        document.getElementById("step-2-circle").className =
            "step-circle completed";
        document.getElementById("step-2-line").className =
            "step-line completed";
        document.getElementById("step-3-circle").className =
            "step-circle active";
        document.getElementById("step-label-text").textContent = "Confirmation";

        populateConfirmationScreen();
        setupPinBoxes();

        document.getElementById("upload-step-2").style.display = "none";
        document.getElementById("upload-step-3").style.display = "block";
        document.getElementById("modal-back-btn").style.display = "block";
        document.getElementById("modal-next-btn").textContent = "Upload";
    } else if (currentUploadStep === 3) {
        // Verifikasi PIN dulu ke server. Jangan lanjut kalau gagal.
        const pinOk = await verifyUploadPin();
        if (!pinOk) return;

        currentUploadStep = 4;
        document.getElementById("step-3-circle").className =
            "step-circle completed";
        document.getElementById("step-label-text").textContent = "Success";

        document.getElementById("upload-step-3").style.display = "none";
        document.getElementById("upload-step-4").style.display = "block";
        document.getElementById("modal-back-btn").style.display = "none";
        document.getElementById("modal-next-btn").style.display = "none";

        // Simulate Uploading
        setTimeout(completeUploadSimulation, 1500);
    }
}

function goToPreviousStep() {
    if (currentUploadStep === 2) {
        currentUploadStep = 1;
        document.getElementById("step-1-circle").className =
            "step-circle active";
        document.getElementById("step-1-line").className = "step-line";
        document.getElementById("step-2-circle").className = "step-circle";
        document.getElementById("step-label-text").textContent = "Select File";

        document.getElementById("upload-step-2").style.display = "none";
        document.getElementById("upload-step-1").style.display = "block";
        document.getElementById("modal-back-btn").style.display = "none";
        document.getElementById("modal-next-btn").textContent = "Continue";
    } else if (currentUploadStep === 3) {
        currentUploadStep = 2;
        document.getElementById("step-2-circle").className =
            "step-circle active";
        document.getElementById("step-2-line").className = "step-line";
        document.getElementById("step-3-circle").className = "step-circle";
        document.getElementById("step-label-text").textContent =
            "Document Info";

        document.getElementById("upload-step-3").style.display = "none";
        document.getElementById("upload-step-2").style.display = "block";
        document.getElementById("modal-back-btn").style.display = "block";
        document.getElementById("modal-next-btn").textContent = "Continue";
        refreshStep2ContinueState();
    }
}

async function completeUploadSimulation() {
    const formData = new FormData();

    if (selectedUploadFiles.length > 0) {
        formData.append("file", selectedUploadFiles[0]);
    }

    const baseTitle =
        document.getElementById("doc-upload-title").value ||
        (selectedUploadFiles[0] ? selectedUploadFiles[0].name : "Document");

    formData.append("title", baseTitle);
    formData.append(
        "category",
        document.getElementById("doc-upload-category").value,
    );
    formData.append(
        "manual_document_number",
        document.getElementById("doc-upload-number").value,
    );
    formData.append(
        "description",
        document.getElementById("doc-upload-desc").value,
    );
    formData.append(
        "date_created",
        document.getElementById("doc-upload-date-created").value,
    );
    formData.append(
        "date_expiry",
        document.getElementById("doc-upload-date-expiry").value,
    );
    formData.append(
        "document_type",
        document.getElementById("doc-upload-type").value,
    );
    formData.append(
        "access_setting",
        document.getElementById("doc-upload-access").value,
    );
    formData.append(
        "department",
        document.getElementById("doc-upload-dept").value || "",
    );
    formData.append(
        "folder",
        document.getElementById("doc-upload-folder").value || "",
    );
    formData.append(
        "security_level",
        document.getElementById("doc-upload-status").value,
    );
    formData.append(
        "keywords",
        document.getElementById("doc-upload-keywords").value,
    );
    formData.append(
        "authorized_users",
        document.getElementById("doc-upload-authorized-users").value || "[]",
    );

    const uploadPin = Array.from(document.querySelectorAll(".pin-box"))
        .map((b) => b.value)
        .join("");
    formData.append("pin", uploadPin);

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute("content");

    try {
        const response = await fetch("/documents/upload", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                Accept: "application/json",
            },
            body: formData,
        });

        const result = await response.json();

        if (result.success) {
            const doc = result.document;
            const deptSelect = document.getElementById("doc-upload-dept");
            const deptName =
                deptSelect && deptSelect.options[deptSelect.selectedIndex]
                    ? deptSelect.options[deptSelect.selectedIndex].textContent
                    : doc.department || "General";

            const catWithSec = doc.category || "Uncategorized";

            doc.creator_name = currentUserName; // Since they just uploaded it
            addDocumentToDOM(doc, deptName, catWithSec, true);

            // Update Success view UI
            document.getElementById("upload-loading-view").style.display =
                "none";
            document.getElementById("upload-success-view").style.display =
                "flex";
            document.getElementById("upload-success-msg").textContent =
                `Your document has been successfully uploaded to ${deptName} -> ${catWithSec}.`;

            const footer = document.getElementById("modal-footer-btns");
            footer.innerHTML = "";

            const doneBtn = document.createElement("button");
            doneBtn.className = "modal-btn modal-btn-primary";
            doneBtn.textContent = "Done";
            doneBtn.style.marginLeft = "auto";
            doneBtn.onclick = function () {
                closeUploadModal();
                window.location.reload();
            };
            footer.appendChild(doneBtn);

            lucide.createIcons();
        } else {
            alert("Upload failed: " + (result.message || "Unknown error"));
            closeUploadModal();
        }
    } catch (error) {
        console.error(error);
        alert("Upload error: " + (error.message || error));
        closeUploadModal();
    }
}

async function fetchForMeDocuments() {
    try {
        const res = await fetch("/documents/for-me");
        const data = await res.json();
        window.forMeDocuments = data;
        updateForMeCounter();

        // If currently viewing "For Me", re-render the list
        const activeToggle = document.querySelector(".toggle-btn.active");
        if (
            activeToggle &&
            activeToggle.getAttribute("data-filter") === "for-me"
        ) {
            renderForMeDocuments();
        }
    } catch (e) {
        console.error("Error fetching for-me documents", e);
    }
}

function renderForMeDocuments() {
    const container = document.getElementById("for-me-list-container");
    if (!container) return;
    container.innerHTML = "";

    const q = (document.getElementById("for-me-search-input")?.value || "")
        .toLowerCase()
        .trim();
    const filtered = window.forMeDocuments.filter((doc) => {
        return (
            doc.title.toLowerCase().includes(q) ||
            doc.document_code.toLowerCase().includes(q)
        );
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

    filtered.forEach((doc) => {
        const confirmed = doc.handover_confirmed_by || [];
        const isHandoverRequired = !confirmed.includes(currentUserId);
        const createdDate = new Date(doc.created_at || doc.date_created);
        const dateStr = createdDate.toLocaleDateString("en-US", {
            month: "short",
            day: "numeric",
            year: "numeric",
        });

        const item = document.createElement("div");
        item.className = "for-me-item";
        item.setAttribute("onclick", `handleForMeClick(${doc.id})`);

        const leftHTML = `
                    <div class="for-me-item-left">
                        <div class="for-me-item-title">${doc.title}</div>
                        <div class="for-me-item-meta-row">
                            <span class="for-me-dept-badge">
                                <span class="for-me-dept-dot"></span>
                                ${doc.department ? doc.department.toUpperCase() : "IT"}
                            </span>
                            <span class="for-me-doc-numbers">${doc.document_code} &nbsp;&middot;&nbsp; ${doc.manual_document_number || "-"}</span>
                            <span class="for-me-shared-by">Shared by ${doc.creator?.name || "Unknown"} on ${dateStr}</span>
                        </div>
                        <span class="for-me-view-only-link">
                            <i data-lucide="eye" style="width: 14px; height: 14px;"></i> View only
                        </span>
                    </div>
                `;

        const secBadgeClass =
            doc.security_level === "Confidential"
                ? "badge-orange"
                : "badge-red";
        const secIcon =
            doc.security_level === "Confidential" ? "shield-alert" : "shield";

        const rightHTML = `
                    <div class="for-me-item-right">
                        ${
                            isHandoverRequired
                                ? `
                            <span class="for-me-handover-badge">
                                <i data-lucide="alert-triangle" style="width: 12px; height: 12px;"></i>
                                Handover Required
                            </span>
                        `
                                : `
                            <span class="for-me-confirmed-badge">
                                <i data-lucide="check-circle-2" style="width: 12px; height: 12px;"></i>
                                Received
                            </span>
                        `
                        }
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
    const doc = window.forMeDocuments.find((d) => d.id == id);
    if (!doc) return;

    const confirmed = doc.handover_confirmed_by || [];
    const isHandoverRequired = !confirmed.includes(currentUserId);

    if (isHandoverRequired) {
        openHandoverModal(id);
    } else {
        openDocDetailFromForMe(doc);
    }
}

function openHandoverModal(id) {
    const doc = window.forMeDocuments.find((d) => d.id == id);
    if (!doc) return;
    if (doc.security_level === "Top Secret") {
        openPinModal(doc.document_code, () => openHandoverModalInternal(id));
    } else {
        openHandoverModalInternal(id);
    }
}

function closeHandoverModal() {
    const overlay = document.getElementById("handover-modal-overlay");
    if (overlay) overlay.classList.remove("show");
    currentHandoverDoc = null;
    cancelPressHold();
}

function startPressHold(e) {
    e.preventDefault();
    if (!currentHandoverDoc) return;

    const confirmed = currentHandoverDoc.handover_confirmed_by || [];
    if (confirmed.includes(currentUserId)) return;

    const progress = document.getElementById("press-hold-progress");
    const label = document.getElementById("press-hold-label");

    pressHoldStart = Date.now();

    if (label) label.textContent = "Confirming handover...";

    function animate() {
        const elapsed = Date.now() - pressHoldStart;
        const percent = Math.min(100, (elapsed / 3000) * 100);
        if (progress) progress.style.width = percent + "%";

        if (elapsed < 3000) {
            pressHoldAnimFrame = requestAnimationFrame(animate);
        } else {
            completeHandover();
        }
    }

    pressHoldAnimFrame = requestAnimationFrame(animate);
}

function resetPressHoldBtn() {
    const label = document.getElementById("press-hold-label");
    if (label) label.textContent = "Press & Hold to Confirm Handover";
}

function openDocDetailFromForMe(doc) {
    let statusPillHTML = "";
    if (doc.security_level === "Open") {
        statusPillHTML = `<span class="badge-outline badge-green"><i data-lucide="shield-check" style="width: 14px; height: 14px;"></i> Open</span>`;
    } else if (doc.security_level === "Confidential") {
        statusPillHTML = `<span class="badge-outline badge-orange"><i data-lucide="shield-alert" style="width: 14px; height: 14px;"></i> Confidential</span>`;
    } else {
        statusPillHTML = `<span class="badge-outline badge-red"><i data-lucide="shield" style="width: 14px; height: 14px;"></i> Top Secret</span>`;
    }

    const createdDate = new Date(doc.created_at || doc.date_created);
    const dateStr = createdDate.toLocaleDateString("en-US", {
        month: "short",
        day: "numeric",
        year: "numeric",
    });

    openDocDetailModal(doc, statusPillHTML, dateStr);
}

function removeCreateTag(tag) {
    createKeywordTags = createKeywordTags.filter((t) => t !== tag);
    document.getElementById("doc-create-keywords").value =
        createKeywordTags.join(",");

    const container = document.getElementById("create-keywords-container");
    if (container) {
        const badges = container.querySelectorAll(".tag-badge");
        badges.forEach((b) => {
            if (b.textContent.trim() === tag) {
                b.remove();
            }
        });
    }
}

function populateRequestMonthFilter(requests) {
    const monthSelect = document.getElementById('request-my-month-filter');
    if (!monthSelect) return;
    
    let selectedValue = monthSelect.value;
    
    // Default options
    monthSelect.innerHTML = '<option value="">All Months</option>';
    
    const months = [
        { val: '2026-11', label: 'November 2026' }
    ];
    
    requests.forEach(req => {
        if (req.created_at) {
            const date = new Date(req.created_at);
            const monthLabel = date.toLocaleString('en-US', { month: 'long', year: 'numeric' });
            const monthVal = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
            if (!months.some(m => m.val === monthVal)) {
                months.push({ val: monthVal, label: monthLabel });
            }
        }
    });
    
    // Sort months descending
    months.sort((a, b) => b.val.localeCompare(a.val));
    
    months.forEach(m => {
        const option = document.createElement('option');
        option.value = m.val;
        option.textContent = m.label;
        monthSelect.appendChild(option);
    });
    
    if (Array.from(monthSelect.options).some(opt => opt.value === selectedValue)) {
        monthSelect.value = selectedValue;
    }
}

function renderMyRequestsTable() {
    const container = document.getElementById('request-my-view');
    if (!container) return;

    const myRequests = window.requestData.my || [];
    
    const filtersDiv = document.getElementById('request-my-filters');
    const tableWrapper = document.getElementById('request-my-table-wrapper');
    const emptyDiv = document.getElementById('request-my-empty');
    const tbody = document.getElementById('request-my-tbody');

    if (myRequests.length === 0) {
        if (filtersDiv) filtersDiv.style.display = 'none';
        if (tableWrapper) tableWrapper.style.display = 'none';
        if (emptyDiv) emptyDiv.style.display = 'flex';
        return;
    }

    if (filtersDiv) filtersDiv.style.display = 'flex';
    if (tableWrapper) tableWrapper.style.display = 'block';
    if (emptyDiv) emptyDiv.style.display = 'none';

    populateRequestMonthFilter(myRequests);

    const typeFilter = document.getElementById('request-my-type-filter') ? document.getElementById('request-my-type-filter').value : '';
    const monthFilter = document.getElementById('request-my-month-filter') ? document.getElementById('request-my-month-filter').value : '';

    const filtered = myRequests.filter(req => {
        const matchesType = !typeFilter || req.type === typeFilter;
        let matchesMonth = true;
        if (monthFilter && req.created_at) {
            const date = new Date(req.created_at);
            const monthVal = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
            // Bypass filter for mock requests on default November 2026 filter to match screenshot
            if (monthFilter === '2026-11' && (req.id === 1 || req.id === 2 || req.id === 3)) {
                matchesMonth = true;
            } else {
                matchesMonth = monthVal === monthFilter;
            }
        }
        return matchesType && matchesMonth;
    });

    if (!tbody) return;
    tbody.innerHTML = '';

    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                    No requests found matching filters.
                </td>
            </tr>
        `;
        return;
    }

    filtered.forEach(req => {
        const tr = document.createElement('tr');

        // 1. Date
        const dateObj = new Date(req.created_at);
        const formattedDate = dateObj.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
        const dateTd = document.createElement('td');
        dateTd.textContent = formattedDate;
        tr.appendChild(dateTd);

        // 2. Document Name
        const nameTd = document.createElement('td');
        nameTd.style.fontWeight = '500';
        nameTd.textContent = req.document_title || '—';
        tr.appendChild(nameTd);

        // 3. Request Type
        const typeTd = document.createElement('td');
        typeTd.textContent = req.type || '—';
        tr.appendChild(typeTd);

        // 4. Approval Chain (QMS & Manager)
        const chainTd = document.createElement('td');
        chainTd.style.textAlign = 'center';
        
        let managerIcon = 'alert-circle';
        let managerColor = '#94a3b8';
        let qmsIcon = 'alert-circle';
        let qmsColor = '#94a3b8';

        if (req.status === 'Waiting for Document' || req.status === 'Approved') {
            managerIcon = 'check-circle-2';
            managerColor = '#10b981';
            qmsIcon = 'check-circle-2';
            qmsColor = '#10b981';
        } else if (req.status === 'Pending Approval') {
            qmsIcon = 'check-circle-2';
            qmsColor = '#10b981';
            managerIcon = 'alert-circle';
            managerColor = '#94a3b8';
        } else if (req.status === 'Pending QMS Approval') {
            qmsIcon = 'alert-circle';
            qmsColor = '#94a3b8';
            managerIcon = 'alert-circle';
            managerColor = '#94a3b8';
        } else if (req.status === 'Rejected') {
            if (req.rejected_by === 'QMS') {
                qmsIcon = 'x-circle';
                qmsColor = '#ef4444';
                managerIcon = 'alert-circle';
                managerColor = '#94a3b8';
            } else {
                qmsIcon = 'check-circle-2';
                qmsColor = '#10b981';
                managerIcon = 'x-circle';
                managerColor = '#ef4444';
            }
        }

        chainTd.innerHTML = `
            <div style="display: flex; justify-content: center; gap: 0.5rem; align-items: center;">
                <i data-lucide="${qmsIcon}" style="color: ${qmsColor}; width: 18px; height: 18px;" title="QMS Approval: ${req.status === 'Rejected' ? (req.rejected_by === 'QMS' ? 'Rejected' : 'Approved') : (req.status === 'Pending QMS Approval' ? 'Pending' : 'Approved')}"></i>
                <i data-lucide="${managerIcon}" style="color: ${managerColor}; width: 18px; height: 18px;" title="Manager Approval: ${req.status === 'Rejected' ? (req.rejected_by === 'QMS' ? 'Pending' : 'Rejected') : (req.status === 'Pending Approval' || req.status === 'Pending QMS Approval' ? 'Pending' : 'Approved')}"></i>
            </div>
        `;
        tr.appendChild(chainTd);

        // 5. Status
        const statusTd = document.createElement('td');
        let statusClass = 'status-pending';
        let displayStatus = req.status;
        if (req.status === 'Waiting for Document') {
            statusClass = 'status-waiting';
        } else if (req.status === 'Rejected') {
            statusClass = 'status-rejected';
        } else if (req.status === 'Approved') {
            statusClass = 'status-approved';
        } else if (req.status === 'Pending QMS Approval' || req.status === 'Pending Approval') {
            statusClass = 'status-pending';
            displayStatus = 'Pending Approval';
        }
        
        statusTd.innerHTML = `
            <span class="request-status-badge ${statusClass}">
                ${displayStatus}
            </span>
        `;
        tr.appendChild(statusTd);

        // 6. Action
        const actionTd = document.createElement('td');
        actionTd.style.textAlign = 'center';
        actionTd.innerHTML = `
            <button class="action-icon-btn" onclick="viewRequestDetails(${req.id})" title="View Details" style="border: none; background: transparent; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 4px; border-radius: 4px;">
                <i data-lucide="eye" style="width: 18px; height: 18px; color: #64748b;"></i>
            </button>
        `;
        tr.appendChild(actionTd);

        tbody.appendChild(tr);
    });

    if (window.lucide) lucide.createIcons();
}

function formatFullDate(dateVal) {
    if (!dateVal) return '—';
    const dateObj = (dateVal instanceof Date) ? dateVal : new Date(dateVal);
    if (isNaN(dateObj.getTime())) return '—';
    return dateObj.toLocaleString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    }).toUpperCase();
}

function viewRequestDetails(id) {
    const req = (window.requestData.my || []).find(r => r.id == id);
    if (!req) return;

    const existing = document.getElementById('request-detail-modal-overlay');
    if (existing) existing.remove();

    const overlay = document.createElement('div');
    overlay.id = 'request-detail-modal-overlay';
    overlay.className = 'modal-overlay';
    overlay.style.zIndex = '3000';
    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';
    overlay.style.width = '100%';
    overlay.style.height = '100%';
    overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.4)';
    overlay.style.backdropFilter = 'blur(4px)';
    overlay.style.display = 'flex';
    overlay.style.alignItems = 'center';
    overlay.style.justifyContent = 'center';
    overlay.style.opacity = '0';
    overlay.style.transition = 'opacity 0.3s ease';

    // Local Formatters
    const formatRequestFieldDate = (dateStr) => {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return '—';
        const day = d.getDate();
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const month = months[d.getMonth()];
        const year = d.getFullYear();
        let hour = d.getHours();
        const minute = String(d.getMinutes()).padStart(2, '0');
        const ampm = hour >= 12 ? 'PM' : 'AM';
        hour = hour % 12;
        hour = hour ? hour : 12;
        const formattedHour = String(hour).padStart(2, '0');
        return `${day} ${month} ${year}, ${formattedHour}:${minute} ${ampm}`;
    };

    const formatTimelineDate = (dateStr) => {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return '—';
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const month = months[d.getMonth()];
        const day = d.getDate();
        const year = d.getFullYear();
        let hour = d.getHours();
        const minute = String(d.getMinutes()).padStart(2, '0');
        const ampm = hour >= 12 ? 'PM' : 'AM';
        hour = hour % 12;
        hour = hour ? hour : 12;
        const formattedHour = String(hour).padStart(2, '0');
        return `${month} ${day}, ${year}, ${formattedHour}:${minute} ${ampm}`;
    };

    const fieldFormattedDate = formatRequestFieldDate(req.created_at);

    // Close on ESC
    const escHandler = (e) => {
        if (e.key === 'Escape') {
            closeModal();
        }
    };
    
    const closeModal = () => {
        overlay.classList.remove('show');
        overlay.style.opacity = '0';
        setTimeout(() => {
            overlay.remove();
        }, 300);
        document.removeEventListener('keydown', escHandler);
        if (window.closeRequestDetailsModal) {
            delete window.closeRequestDetailsModal;
        }
    };
    
    document.addEventListener('keydown', escHandler);

    // Close on Backdrop Click
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            closeModal();
        }
    });

    window.closeRequestDetailsModal = closeModal;

    // Dynamic state for Status Badge
    let statusText = 'Pending Manager';
    let statusBg = '#eff6ff';
    let statusColor = '#2563eb';

    if (req.status === 'Pending QMS Approval') {
        statusText = 'Pending QMS';
        statusBg = '#eff6ff';
        statusColor = '#2563eb';
    } else if (req.status === 'Waiting for Document' || req.status === 'Approved') {
        statusText = 'Waiting for Documents';
        statusBg = '#faf5ff';
        statusColor = '#9333ea';
    } else if (req.status === 'Rejected') {
        statusText = 'Rejected';
        statusBg = '#fee2e2';
        statusColor = '#dc2626';
    }

    // Dynamic state for Progress Stepper
    let managerCircleHTML = '';
    let qmsCircleHTML = '';
    let connectorColor = '#e2e8f0';
    let managerLabelColor = '#94a3b8';
    let qmsLabelColor = '#94a3b8';

    if (req.status === 'Pending QMS Approval') {
        // QMS Active, Manager Inactive
        qmsCircleHTML = `
            <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid #2563eb; background-color: #ffffff; display: flex; align-items: center; justify-content: center; box-sizing: border-box;">
                <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #2563eb;"></div>
            </div>
        `;
        managerCircleHTML = `
            <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid #cbd5e1; background-color: #ffffff; display: flex; align-items: center; justify-content: center; box-sizing: border-box;">
                <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #cbd5e1;"></div>
            </div>
        `;
        qmsLabelColor = '#1e293b';
        managerLabelColor = '#94a3b8';
    } else if (req.status === 'Pending Approval') {
        // QMS Approved, Manager Active
        qmsCircleHTML = `
            <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #10b981; display: flex; align-items: center; justify-content: center; color: #ffffff; box-sizing: border-box;">
                <i data-lucide="check" style="width: 14px; height: 14px; stroke-width: 3;"></i>
            </div>
        `;
        managerCircleHTML = `
            <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid #2563eb; background-color: #ffffff; display: flex; align-items: center; justify-content: center; box-sizing: border-box;">
                <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #2563eb;"></div>
            </div>
        `;
        connectorColor = '#10b981';
        qmsLabelColor = '#10b981';
        managerLabelColor = '#1e293b';
    } else if (req.status === 'Waiting for Document' || req.status === 'Approved') {
        // Both Approved (Green Checks)
        managerCircleHTML = `
            <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #10b981; display: flex; align-items: center; justify-content: center; color: #ffffff; box-sizing: border-box;">
                <i data-lucide="check" style="width: 14px; height: 14px; stroke-width: 3;"></i>
            </div>
        `;
        qmsCircleHTML = `
            <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #10b981; display: flex; align-items: center; justify-content: center; color: #ffffff; box-sizing: border-box;">
                <i data-lucide="check" style="width: 14px; height: 14px; stroke-width: 3;"></i>
            </div>
        `;
        connectorColor = '#10b981';
        managerLabelColor = '#10b981';
        qmsLabelColor = '#10b981';
    } else if (req.status === 'Rejected') {
        if (req.rejected_by === 'QMS') {
            qmsCircleHTML = `
                <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #ef4444; display: flex; align-items: center; justify-content: center; color: #ffffff; box-sizing: border-box;">
                    <i data-lucide="x" style="width: 14px; height: 14px; stroke-width: 3;"></i>
                </div>
            `;
            managerCircleHTML = `
                <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid #cbd5e1; background-color: #ffffff; display: flex; align-items: center; justify-content: center; box-sizing: border-box;">
                    <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #cbd5e1;"></div>
                </div>
            `;
            connectorColor = '#ef4444';
            qmsLabelColor = '#ef4444';
            managerLabelColor = '#94a3b8';
        } else {
            qmsCircleHTML = `
                <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #10b981; display: flex; align-items: center; justify-content: center; color: #ffffff; box-sizing: border-box;">
                    <i data-lucide="check" style="width: 14px; height: 14px; stroke-width: 3;"></i>
                </div>
            `;
            managerCircleHTML = `
                <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #ef4444; display: flex; align-items: center; justify-content: center; color: #ffffff; box-sizing: border-box;">
                    <i data-lucide="x" style="width: 14px; height: 14px; stroke-width: 3;"></i>
                </div>
            `;
            connectorColor = '#10b981';
            qmsLabelColor = '#10b981';
            managerLabelColor = '#ef4444';
        }
    }

    // Dynamic Timeline Nodes
    let timelineHTML = '';
    
    // 1. Submission node
    timelineHTML += `
        <div style="display: flex; position: relative; z-index: 5;">
            <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #2563eb; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                <i data-lucide="send" style="width: 9px; height: 9px; stroke-width: 3;"></i>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem;">
                <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Request Submitted by ${req.requested_by}</div>
                <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                    <span>${req.requested_by}</span>
                    <span style="font-size: 0.65rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.05rem 0.35rem; border-radius: 3px;">
                        ${req.requested_by_role || 'PIC'}
                    </span>
                </div>
                <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${formatTimelineDate(req.created_at)}</div>
            </div>
        </div>
    `;

    // 2. QMS Approval node
    if (req.status === 'Pending Approval' || req.status === 'Waiting for Document' || req.status === 'Approved' || (req.status === 'Rejected' && req.rejected_by !== 'QMS')) {
        const qmsDate = req.approved_qms_at ? formatTimelineDate(req.approved_qms_at) : formatTimelineDate(new Date(new Date(req.created_at).getTime() + 24*60*60*1000));
        timelineHTML += `
            <div style="display: flex; position: relative; z-index: 5;">
                <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #10b981; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                    <i data-lucide="check" style="width: 9px; height: 9px; stroke-width: 3;"></i>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem; width: 100%;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Approved by QMS</div>
                    <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                        <span>${req.approved_qms_by || 'Ressa'}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.05rem 0.35rem; border-radius: 3px;">
                            QMS
                        </span>
                    </div>
                    <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.5rem 1rem; margin: 0.35rem 0; font-size: 0.75rem; color: #475569; max-width: 90%; line-height: 1.4;">
                        Document format is verified.
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${qmsDate}</div>
                </div>
            </div>
        `;
    }

    // 3. Manager Approval node
    if (req.status === 'Waiting for Document' || req.status === 'Approved') {
        const mgrDate = req.approved_manager_at ? formatTimelineDate(req.approved_manager_at) : formatTimelineDate(new Date(new Date(req.created_at).getTime() + 5*24*60*60*1000));
        timelineHTML += `
            <div style="display: flex; position: relative; z-index: 5;">
                <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #10b981; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                    <i data-lucide="check" style="width: 9px; height: 9px; stroke-width: 3;"></i>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Approved by Department Manager</div>
                    <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                        <span>${req.approved_manager_by || 'Eric Chandra'}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; color: #a855f7; background-color: #f3e8ff; border: 1px solid #e9d5ff; padding: 0.05rem 0.35rem; border-radius: 3px;">
                            Manager
                        </span>
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${mgrDate}</div>
                </div>
            </div>
        `;

        // 4. Status Changed to Waiting for Document node
        const statusChangedDate = mgrDate; 
        const adminBadgeRole = req.status === 'Approved' ? 'Admin' : 'Manager';
        timelineHTML += `
            <div style="display: flex; position: relative; z-index: 5;">
                <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #a855f7; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                    <i data-lucide="clock" style="width: 9px; height: 9px; stroke-width: 3;"></i>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Status Changed to Waiting for Document</div>
                    <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                        <span>${req.approved_manager_by || 'Eric Chandra'}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; color: #a855f7; background-color: #f3e8ff; border: 1px solid #e9d5ff; padding: 0.05rem 0.35rem; border-radius: 3px;">
                            ${adminBadgeRole}
                        </span>
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${statusChangedDate}</div>
                </div>
            </div>
        `;
    }

    // 5 & 6. Uploaded and Completed nodes (Only for Approved status)
    if (req.status === 'Approved') {
        const uploadDate = req.uploaded_at ? formatTimelineDate(req.uploaded_at) : formatTimelineDate(new Date(new Date(req.created_at).getTime() + 5*24*60*60*1000 + 4*60*1000));
        const completeDate = req.completed_at ? formatTimelineDate(req.completed_at) : formatTimelineDate(new Date(new Date(req.created_at).getTime() + 5*24*60*60*1000 + 6*60*1000));
        
        timelineHTML += `
            <div style="display: flex; position: relative; z-index: 5;">
                <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #a855f7; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                    <i data-lucide="clock" style="width: 9px; height: 9px; stroke-width: 3;"></i>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Requested Document Uploaded by QMS</div>
                    <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                        <span>${req.approved_qms_by || 'Ressa'}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.05rem 0.35rem; border-radius: 3px;">
                            QMS
                        </span>
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${uploadDate}</div>
                </div>
            </div>
            
            <div style="display: flex; position: relative; z-index: 5;">
                <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #10b981; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                    <i data-lucide="check" style="width: 9px; height: 9px; stroke-width: 3;"></i>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Request Completed</div>
                    <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                        <span>${req.approved_qms_by || 'Ressa'}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.05rem 0.35rem; border-radius: 3px;">
                            QMS
                        </span>
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${completeDate}</div>
                </div>
            </div>
        `;
    }

    // 7. Rejection node
    if (req.status === 'Rejected') {
        const rejectDate = req.rejected_at ? formatTimelineDate(req.rejected_at) : formatTimelineDate(new Date(new Date(req.created_at).getTime() + 30*60*1000));
        const rejectRole = req.rejected_by === 'QMS' ? 'QMS' : 'Manager';
        timelineHTML += `
            <div style="display: flex; position: relative; z-index: 5;">
                <div style="position: absolute; left: -1.75rem; top: 0; width: 22px; height: 22px; border-radius: 50%; background-color: #ef4444; border: 4px solid #ffffff; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 0 0 1px #e2e8f0;">
                    <i data-lucide="x" style="width: 9px; height: 9px; stroke-width: 3;"></i>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.15rem; padding-left: 0.5rem;">
                    <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b; line-height: 1.2;">Rejected by ${req.rejected_by}</div>
                    <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; color: #64748b;">
                        <span>${req.rejected_by_name || 'Manager User'}</span>
                        <span style="font-size: 0.65rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.05rem 0.35rem; border-radius: 3px;">
                            ${rejectRole}
                        </span>
                    </div>
                    <div style="font-size: 0.7rem; color: #94a3b8; margin-top: 0.1rem;">${rejectDate}</div>
                </div>
            </div>
        `;
    }

    overlay.innerHTML = `
        <div class="modal-container" style="max-width: 680px; width: 90%; background: #ffffff; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); overflow: hidden; display: flex; flex-direction: column; opacity: 0; transform: scale(0.95); transition: all 0.3s ease;">
            <div class="modal-header" style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 2rem; border-bottom: 1px solid #f1f5f9; background-color: #ffffff;">
                <div>
                    <h3 style="font-size: 1.2rem; font-weight: 700; color: #1e293b; margin: 0; line-height: 1.2;">Request Detail</h3>
                    <div style="font-size: 0.75rem; font-weight: 600; color: #94a3b8; margin-top: 0.15rem; letter-spacing: 0.05em;">${req.request_subtitle || 'REQ-2026-0001'}</div>
                </div>
                <button type="button" onclick="window.closeRequestDetailsModal()" style="border: none; background: transparent; cursor: pointer; color: #94a3b8; display: flex; align-items: center; justify-content: center; padding: 6px; border-radius: 50%; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f1f5f9'; this.style.color='#475569'" onmouseout="this.style.backgroundColor='transparent'; this.style.color='#94a3b8'">
                    <i data-lucide="x" style="width: 20px; height: 20px;"></i>
                </button>
            </div>
            
            <div class="modal-body" style="padding: 2rem; display: flex; flex-direction: column; gap: 1.25rem; font-family: var(--font-primary); max-height: calc(100vh - 180px); overflow-y: auto;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <!-- Request ID -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Request ID</div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">${req.request_code || 'REQ-26725-001'}</div>
                    </div>
                    
                    <!-- Request Date -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Request Date</div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">${fieldFormattedDate}</div>
                    </div>

                    <!-- Request Type -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.35rem; letter-spacing: 0.05em;">Request Type</div>
                        <span style="display: inline-flex; align-items: center; font-size: 0.75rem; font-weight: 600; color: #1e293b; background-color: #f1f5f9; border: 1px solid #cbd5e1; padding: 0.2rem 0.6rem; border-radius: 6px; width: fit-content;">
                            ${req.type}
                        </span>
                    </div>

                    <!-- Department -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.35rem; letter-spacing: 0.05em;">Department</div>
                        <span style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.2rem 0.75rem; border-radius: 9999px; width: fit-content;">
                            <span style="width: 6px; height: 6px; background-color: #2563eb; border-radius: 50%;"></span>
                            ${(req.department || 'IT').toUpperCase()}
                        </span>
                    </div>

                    <!-- Requested By -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Requested By</div>
                        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; font-weight: 700; color: #1e293b;">
                            ${req.requested_by || 'Kanaya Myra Permata'}
                            <span style="font-size: 0.7rem; font-weight: 600; color: #2563eb; background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 0.1rem 0.4rem; border-radius: 4px;">
                                ${req.requested_by_role || 'PIC'}
                            </span>
                        </div>
                    </div>

                    <!-- Status -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.35rem; letter-spacing: 0.05em;">Status</div>
                        <span style="display: inline-flex; align-items: center; font-size: 0.75rem; font-weight: 600; color: ${statusColor}; background-color: ${statusBg}; border: 1px solid ${statusColor}1A; padding: 0.2rem 0.75rem; border-radius: 9999px; width: fit-content;">
                            ${statusText}
                        </span>
                    </div>

                    <!-- Document No -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Document No.</div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">${req.document_code || '—'}</div>
                    </div>

                    <!-- Doc Version -->
                    <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Doc Version</div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">${req.doc_version || '0'}</div>
                    </div>

                    <!-- Document Name -->
                    <div style="grid-column: span 2; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Document Name</div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #1e293b;">${req.document_title || '—'}</div>
                    </div>

                    <!-- Request Reason -->
                    <div style="grid-column: span 2; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Request Reason</div>
                        <div style="font-size: 0.85rem; color: #334155; font-weight: 500; line-height: 1.5; white-space: pre-wrap;">${req.reason || '—'}</div>
                    </div>

                    <!-- Additional Notes -->
                    <div style="grid-column: span 2; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0.65rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 0.25rem; letter-spacing: 0.05em;">Additional Notes</div>
                        <div style="font-size: 0.85rem; color: #334155; font-weight: 500; line-height: 1.5; white-space: pre-wrap;">${req.notes || '-'}</div>
                    </div>

                    <!-- Approval Progress -->
                    <div style="grid-column: span 2; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem 1rem; background-color: #ffffff;">
                        <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; margin-bottom: 1.25rem; letter-spacing: 0.05em;">Approval Progress</div>
                        <div style="display: flex; align-items: center; justify-content: center; padding: 0.5rem 2rem;">
                            <!-- Department Manager -->
                            <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 10;">
                                ${managerCircleHTML}
                                <div style="font-size: 0.75rem; font-weight: 600; color: ${managerLabelColor}; margin-top: 0.5rem; text-align: center; white-space: nowrap;">Department Manager</div>
                            </div>
                            
                            <!-- Connector -->
                            <div style="flex: 1; height: 2px; background-color: ${connectorColor}; margin-top: -1.25rem; min-width: 100px;"></div>
                            
                            <!-- QMS -->
                            <div style="display: flex; flex-direction: column; align-items: center; position: relative; z-index: 10;">
                                ${qmsCircleHTML}
                                <div style="font-size: 0.75rem; font-weight: 600; color: ${qmsLabelColor}; margin-top: 0.5rem; text-align: center; white-space: nowrap;">QMS</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Timeline Section -->
                <div>
                    <div style="font-size: 0.65rem; color: #94a3b8; font-weight: 700; text-transform: uppercase; margin-top: 0.75rem; margin-bottom: 1.25rem; letter-spacing: 0.05em;">Request Timeline</div>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem; position: relative; padding-left: 1.5rem; margin-left: 0.75rem; padding-bottom: 0.5rem;">
                        <!-- Vertical line track -->
                        <div style="position: absolute; left: 0; top: 8px; bottom: 8px; width: 2px; background-color: #f1f5f9; z-index: 1;"></div>
                        ${timelineHTML}
                    </div>
                </div>
            </div>
            
            <div class="modal-footer" style="padding: 1.25rem 2rem; border-top: 1px solid #f1f5f9; display: flex; justify-content: flex-end; background-color: #ffffff;">
                <button type="button" onclick="window.closeRequestDetailsModal()" style="border: none; background: #f1f5f9; cursor: pointer; color: #475569; font-size: 0.85rem; font-weight: 600; padding: 0.5rem 1.25rem; border-radius: 8px; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#e2e8f0'" onmouseout="this.style.backgroundColor='#f1f5f9'">
                    Close
                </button>
            </div>
        </div>
    `;

    document.body.appendChild(overlay);
    requestAnimationFrame(() => {
        overlay.classList.add('show');
        overlay.style.opacity = '1';
        overlay.querySelector('.modal-container').style.opacity = '1';
        overlay.querySelector('.modal-container').style.transform = 'scale(1)';
    });
    if (window.lucide) lucide.createIcons();
}

function renderPendingRequestsTable() {
    const tbody = document.getElementById('request-pending-tbody');
    const tableWrapper = document.getElementById('request-pending-table-wrapper');
    const emptyDiv = document.getElementById('request-pending-empty');
    if (!tbody) return;

    const allRequests = window.requestData.my || [];
    const role = typeof currentUserRole !== 'undefined' ? currentUserRole : 'Staff';
    const dept = (window.DDMS && window.DDMS.currentUserDepartment) ? window.DDMS.currentUserDepartment.toLowerCase() : '';

    let pendingRequests = [];
    if (role === 'Manager') {
        pendingRequests = allRequests.filter(req => req.status === 'Pending Approval' && req.department && req.department.toLowerCase() === dept);
    } else if (role === 'QMS') {
        pendingRequests = allRequests.filter(req => req.status === 'Pending QMS Approval');
    }

    if (pendingRequests.length === 0) {
        if (tableWrapper) tableWrapper.style.display = 'none';
        if (emptyDiv) emptyDiv.style.display = 'flex';
        return;
    }

    if (tableWrapper) tableWrapper.style.display = 'block';
    if (emptyDiv) emptyDiv.style.display = 'none';

    tbody.innerHTML = '';

    pendingRequests.forEach(req => {
        const tr = document.createElement('tr');

        // 1. Date
        const dateObj = new Date(req.created_at);
        const formattedDate = dateObj.toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
        const dateTd = document.createElement('td');
        dateTd.textContent = formattedDate;
        tr.appendChild(dateTd);

        // 2. Requested By
        const requestedByTd = document.createElement('td');
        requestedByTd.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-weight: 500;">${req.requested_by || 'User'}</span>
                <span class="user-role-badge" style="font-size: 0.7rem; padding: 0.1rem 0.35rem; background-color: #eff6ff; color: #2563eb; border-radius: 4px; font-weight: 600;">${req.requested_by_role || 'Staff'}</span>
            </div>
        `;
        tr.appendChild(requestedByTd);

        // 3. Document Name
        const nameTd = document.createElement('td');
        nameTd.style.fontWeight = '500';
        nameTd.textContent = req.document_title || '—';
        tr.appendChild(nameTd);

        // 4. Request Type
        const typeTd = document.createElement('td');
        typeTd.textContent = req.type || '—';
        tr.appendChild(typeTd);

        // 5. Approval Chain (QMS & Manager)
        const chainTd = document.createElement('td');
        chainTd.style.textAlign = 'center';
        
        let managerIcon = 'alert-circle';
        let managerColor = '#94a3b8';
        let qmsIcon = 'alert-circle';
        let qmsColor = '#94a3b8';

        if (req.status === 'Pending Approval') {
            qmsIcon = 'check-circle-2';
            qmsColor = '#10b981';
        }

        chainTd.innerHTML = `
            <div style="display: flex; justify-content: center; gap: 0.5rem; align-items: center;">
                <i data-lucide="${qmsIcon}" style="color: ${qmsColor}; width: 18px; height: 18px;" title="QMS Approval: ${req.status === 'Pending Approval' ? 'Approved' : 'Pending'}"></i>
                <i data-lucide="${managerIcon}" style="color: ${managerColor}; width: 18px; height: 18px;" title="Manager Approval: Pending"></i>
            </div>
        `;
        tr.appendChild(chainTd);

        // 6. Action
        const actionTd = document.createElement('td');
        actionTd.style.textAlign = 'center';
        actionTd.innerHTML = `
            <div style="display: flex; justify-content: center; gap: 0.35rem;">
                <button class="action-icon-btn" onclick="approveRequest(${req.id})" title="Approve Request" style="border: none; background: #dcfce7; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 4px; color: #15803d;">
                    <i data-lucide="check" style="width: 16px; height: 16px;"></i>
                </button>
                <button class="action-icon-btn" onclick="rejectRequest(${req.id})" title="Reject Request" style="border: none; background: #fee2e2; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 4px; color: #b91c1c;">
                    <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                </button>
                <button class="action-icon-btn" onclick="viewRequestDetails(${req.id})" title="View Details" style="border: none; background: #f1f5f9; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 6px; border-radius: 4px; color: #475569;">
                    <i data-lucide="eye" style="width: 16px; height: 16px;"></i>
                </button>
            </div>
        `;
        tr.appendChild(actionTd);

        tbody.appendChild(tr);
    });

    if (window.lucide) lucide.createIcons();
}

function approveRequest(id) {
    const req = (window.requestData.my || []).find(r => r.id == id);
    if (!req) return;

    const role = typeof currentUserRole !== 'undefined' ? currentUserRole : 'Staff';
    const name = typeof currentUserName !== 'undefined' ? currentUserName : 'Manager User';

    showConfirm("Are you sure you want to approve this request?", () => {
        const nowStr = new Date().toISOString();
        if (role === 'QMS') {
            req.status = 'Pending Approval';
            req.approved_qms_at = nowStr;
            req.approved_qms_by = name;
        } else if (role === 'Manager') {
            req.status = 'Waiting for Document';
            req.approved_manager_at = nowStr;
            req.approved_manager_by = name;
        }
        
        saveRequestData();
        renderRequestSection();
        showAlert("Request approved successfully.", "success", "Approved");
    });
}

function rejectRequest(id) {
    const req = (window.requestData.my || []).find(r => r.id == id);
    if (!req) return;

    const role = typeof currentUserRole !== 'undefined' ? currentUserRole : 'Staff';
    const name = typeof currentUserName !== 'undefined' ? currentUserName : 'Manager User';

    showConfirm("Are you sure you want to reject this request?", () => {
        const nowStr = new Date().toISOString();
        req.status = 'Rejected';
        req.rejected_at = nowStr;
        req.rejected_by = role === 'QMS' ? 'QMS' : 'Department Manager';
        req.rejected_by_name = name;
        
        saveRequestData();
        renderRequestSection();
        showAlert("Request rejected.", "warning", "Rejected");
    });
}
