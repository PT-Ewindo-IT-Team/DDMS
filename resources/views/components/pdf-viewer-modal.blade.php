<!-- Secure PDF Viewer Modal -->
<div class="modal-overlay" id="pdf-viewer-modal-overlay" style="z-index: 4000; background: rgba(15, 23, 42, 0.9); backdrop-filter: blur(4px); align-items: center; justify-content: center; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;">
    <div class="modal-window" style="max-width: 95vw; width: 1100px; height: 90vh; background: #0f172a; border-radius: 16px; border: 1px solid #334155; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); position: relative;">
        
        <!-- Viewer Header -->
        <header style="padding: 1rem 1.5rem; border-bottom: 1px solid #1e293b; background: #0f172a; display: flex; justify-content: space-between; align-items: center; color: white;">
            <div>
                <h3 id="pdf-viewer-title" style="font-size: 1.1rem; font-weight: 600; margin: 0; color: #f8fafc;">Document Viewer</h3>
                <p id="pdf-viewer-subtitle" style="font-size: 0.8rem; color: #94a3b8; margin: 0; margin-top: 0.2rem; font-family: monospace;">Secure Mode (View-Only)</p>
            </div>
            
            <div style="display: flex; align-items: center; gap: 1rem;">
                <!-- Page Navigation -->
                <div style="display: flex; align-items: center; gap: 0.5rem; background: #1e293b; border-radius: 6px; padding: 0.25rem 0.5rem;">
                    <button onclick="pdfPrevPage()" id="pdf-prev-btn" style="background: none; border: none; color: #cbd5e1; cursor: pointer; display: flex; align-items: center;" title="Previous Page">
                        <i data-lucide="chevron-left" style="width: 18px; height: 18px;"></i>
                    </button>
                    <span style="font-size: 0.85rem; color: #94a3b8; user-select: none;">
                        Page <span id="pdf-page-num" style="color: white; font-weight: 600;">1</span> of <span id="pdf-page-count" style="color: white; font-weight: 600;">1</span>
                    </span>
                    <button onclick="pdfNextPage()" id="pdf-next-btn" style="background: none; border: none; color: #cbd5e1; cursor: pointer; display: flex; align-items: center;" title="Next Page">
                        <i data-lucide="chevron-right" style="width: 18px; height: 18px;"></i>
                    </button>
                </div>

                <button class="modal-close-btn" onclick="closePdfViewerModal()" style="background: #1e293b; border: none; color: #94a3b8; width: 32px; height: 32px; border-radius: 50%; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#334155'; this.style.color='white';" onmouseout="this.style.background='#1e293b'; this.style.color='#94a3b8';">
                    <i data-lucide="x" style="width: 18px; height: 18px;"></i>
                </button>
            </div>
        </header>

        <!-- Viewer Toolbar -->
        <div style="padding: 0.75rem 1.5rem; background: #1e293b; border-bottom: 1px solid #334155; display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
            <!-- Zoom Controls -->
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <button onclick="pdfZoomOut()" style="background: #0f172a; border: 1px solid #475569; color: #e2e8f0; width: 32px; height: 32px; border-radius: 6px; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: all 0.2s;" title="Zoom Out">
                    <i data-lucide="zoom-out" style="width: 16px; height: 16px;"></i>
                </button>
                <span id="pdf-zoom-percent" style="font-size: 0.85rem; color: #cbd5e1; font-weight: 500; min-width: 50px; text-align: center; user-select: none;">100%</span>
                <button onclick="pdfZoomIn()" style="background: #0f172a; border: 1px solid #475569; color: #e2e8f0; width: 32px; height: 32px; border-radius: 6px; display: flex; justify-content: center; align-items: center; cursor: pointer; transition: all 0.2s;" title="Zoom In">
                    <i data-lucide="zoom-in" style="width: 16px; height: 16px;"></i>
                </button>
                <button onclick="pdfZoomFit()" style="background: #0f172a; border: 1px solid #475569; color: #e2e8f0; padding: 0 0.75rem; height: 32px; border-radius: 6px; font-size: 0.8rem; font-weight: 500; display: flex; align-items: center; gap: 0.35rem; cursor: pointer; transition: all 0.2s;" title="Fit Width">
                    <i data-lucide="maximize-2" style="width: 14px; height: 14px;"></i> Fit Width
                </button>
            </div>

            <!-- Security Message -->
            <div style="display: flex; align-items: center; gap: 0.5rem; color: #ef4444; font-size: 0.8rem; font-weight: 500; user-select: none;">
                <i data-lucide="shield-alert" style="width: 16px; height: 16px;"></i> Screenshot Protected Mode
            </div>
        </div>

        <!-- Viewer Body (Canvas Container) -->
        <div id="pdf-scroll-container" style="flex: 1; overflow: auto; padding: 2rem; background: #020617; display: flex; justify-content: center; align-items: flex-start; position: relative; user-select: none; -webkit-user-select: none;">
            
            <!-- Loading Indicator -->
            <div id="pdf-loading-spinner" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); display: flex; flex-direction: column; align-items: center; gap: 1rem; color: white;">
                <div style="width: 40px; height: 40px; border: 3px solid #1e293b; border-top-color: #3b82f6; border-radius: 50%; animation: pdf-spin 1s linear infinite;"></div>
                <span style="font-size: 0.9rem; color: #94a3b8;">Loading Secure Viewer...</span>
            </div>

            <!-- Secure Canvas Wrapper with Watermark Overlay -->
            <div id="pdf-canvas-wrapper" style="position: relative; display: none; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.7); pointer-events: none; user-select: none;">
                <!-- Main PDF Canvas -->
                <canvas id="pdf-render-canvas" style="display: block; background: white;"></canvas>
                

            </div>

        </div>

    </div>
</div>

<style>
@keyframes pdf-spin {
    to { transform: rotate(360deg); }
}
/* Style modifications to prevent styling manipulation */
#pdf-scroll-container::-webkit-scrollbar {
    width: 10px;
    height: 10px;
}
#pdf-scroll-container::-webkit-scrollbar-track {
    background: #020617;
}
#pdf-scroll-container::-webkit-scrollbar-thumb {
    background: #1e293b;
    border-radius: 5px;
}
#pdf-scroll-container::-webkit-scrollbar-thumb:hover {
    background: #334155;
}

</style>

<!-- Load PDF.js CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
<script>
    // Point to PDF.js worker
    const pdfjsLib = window['pdfjs-dist/build/pdf'];
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

    // Viewer State Variables
    let pdfDoc = null;
    let pdfPageNum = 1;
    let pdfPageRendering = false;
    let pdfPageNumPending = null;
    let pdfScale = 1.0;
    let pdfDocId = null;
    let pdfSecurityLevel = 'Open'; // Tracks security level of current document

    const watermarkUser = @json(Auth::user()->name ?? 'Authorized User');
    const watermarkRole = @json(Auth::user()->role ?? 'Staff');

    // Function to render a specific page
    function renderPdfPage(num) {
        pdfPageRendering = true;
        
        // Show spinner, hide canvas
        document.getElementById('pdf-loading-spinner').style.display = 'flex';
        
        pdfDoc.getPage(num).then(function(page) {
            const canvas = document.getElementById('pdf-render-canvas');
            const ctx = canvas.getContext('2d');
            
            // Adjust viewport based on scale
            const viewport = page.getViewport({ scale: pdfScale });
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            // Render PDF page into canvas context
            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };
            
            const renderTask = page.render(renderContext);

            // Wait for rendering to finish
            renderTask.promise.then(function() {
                pdfPageRendering = false;
                
                // Render Canvas Watermark (Baked into Pixels)
                drawCanvasWatermark(canvas, ctx);


                // Hide spinner, show canvas wrapper
                document.getElementById('pdf-loading-spinner').style.display = 'none';
                document.getElementById('pdf-canvas-wrapper').style.display = 'block';

                if (pdfPageNumPending !== null) {
                    // New page rendering is pending
                    renderPdfPage(pdfPageNumPending);
                    pdfPageNumPending = null;
                }
            });
        });

        // Update navigation UI
        document.getElementById('pdf-page-num').textContent = num;
        document.getElementById('pdf-prev-btn').disabled = (num <= 1);
        document.getElementById('pdf-next-btn').disabled = (num >= pdfDoc.numPages);
        document.getElementById('pdf-zoom-percent').textContent = Math.round(pdfScale * 100) + '%';
    }

    // Function to bake watermark directly onto canvas pixels (perfectly centered)
    function drawCanvasWatermark(canvas, ctx) {
        // Only show watermark for sensitive documents
        if (pdfSecurityLevel === 'Open') return;

        const watermarkText = pdfSecurityLevel === 'Top Secret' ? 'TOP SECRET' : 'CONFIDENTIAL';

        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillStyle = pdfSecurityLevel === 'Top Secret'
            ? 'rgba(220, 38, 38, 0.13)'
            : 'rgba(100, 116, 139, 0.15)';

        // Auto-scale font size so text fits within 85% of canvas width
        let fontSize = Math.min(canvas.width / 4, 130);
        ctx.font = `bold ${fontSize}px sans-serif`;
        const measured = ctx.measureText(watermarkText).width;
        if (measured > canvas.width * 0.85) {
            fontSize = fontSize * (canvas.width * 0.85 / measured);
            ctx.font = `bold ${fontSize}px sans-serif`;
        }

        ctx.fillText(watermarkText, canvas.width / 2, canvas.height / 2);
        ctx.restore();
    }


    // Queue page rendering
    function queueRenderPage(num) {
        if (pdfPageRendering) {
            pdfPageNumPending = num;
        } else {
            renderPdfPage(num);
        }
    }

    // Navigation Controls
    function pdfPrevPage() {
        if (pdfPageNum <= 1) return;
        pdfPageNum--;
        queueRenderPage(pdfPageNum);
    }

    function pdfNextPage() {
        if (pdfPageNum >= pdfDoc.numPages) return;
        pdfPageNum++;
        queueRenderPage(pdfPageNum);
    }

    // Zoom Controls
    function pdfZoomIn() {
        if (pdfScale >= 3.0) return;
        pdfScale += 0.2;
        queueRenderPage(pdfPageNum);
    }

    function pdfZoomOut() {
        if (pdfScale <= 0.4) return;
        pdfScale -= 0.2;
        queueRenderPage(pdfPageNum);
    }

    // Zoom Fit Width
    function pdfZoomFit() {
        const container = document.getElementById('pdf-scroll-container');
        const containerWidth = container.clientWidth - 80; // margins
        
        pdfDoc.getPage(pdfPageNum).then(function(page) {
            const viewport = page.getViewport({ scale: 1.0 });
            pdfScale = containerWidth / viewport.width;
            queueRenderPage(pdfPageNum);
        });
    }

    // Open/Close Modal
    function openPdfViewerModal(docId, docTitle, securityLevel) {
        pdfDocId = docId;
        pdfPageNum = 1;
        pdfScale = 1.0;
        pdfSecurityLevel = securityLevel || 'Open';
        
        document.getElementById('pdf-viewer-title').textContent = docTitle || 'Document Viewer';
        document.getElementById('pdf-loading-spinner').style.display = 'flex';
        document.getElementById('pdf-canvas-wrapper').style.display = 'none';
        
        const overlay = document.getElementById('pdf-viewer-modal-overlay');
        overlay.classList.add('show');
        
        // Fetch PDF file as arrayBuffer/blob to secure it from direct browser caching URLs
        fetch(`/documents/view-file/${docId}`)
            .then(res => {
                if (!res.ok) throw new Error('Failed to load secure PDF stream.');
                return res.arrayBuffer();
            })
            .then(arrayBuffer => {
                // Initialize PDFJS with loaded buffer
                return pdfjsLib.getDocument({ data: arrayBuffer }).promise;
            })
            .then(function(pdfDoc_) {
                pdfDoc = pdfDoc_;
                document.getElementById('pdf-page-count').textContent = pdfDoc.numPages;
                
                // Render first page and fit width by default
                setTimeout(() => {
                    pdfZoomFit();
                }, 100);
            })
            .catch(err => {
                console.error(err);
                alert('Secure PDF Viewer error: ' + err.message);
                closePdfViewerModal();
            });

        // Initialize Lucide icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    /**
     * Render PDF dari arrayBuffer apa pun (dari server ATAU dari File lokal).
     * Dipisah dari openPdfViewerModal supaya bisa dipakai buat preview pra-upload.
     */
    function renderPdfFromBuffer(arrayBuffer, title, securityLevel) {
        pdfPageNum = 1;
        pdfScale = 1.0;
        pdfSecurityLevel = securityLevel || 'Open';
        pdfDocId = null;

        document.getElementById('pdf-viewer-title').textContent = title || 'Document Preview';
        document.getElementById('pdf-loading-spinner').style.display = 'flex';
        document.getElementById('pdf-canvas-wrapper').style.display = 'none';
        document.getElementById('pdf-viewer-modal-overlay').classList.add('show');

        return pdfjsLib.getDocument({ data: arrayBuffer }).promise
            .then(function (pdfDoc_) {
                pdfDoc = pdfDoc_;
                document.getElementById('pdf-page-count').textContent = pdfDoc.numPages;
                setTimeout(() => { pdfZoomFit(); }, 100);
            });
    }

    /**
     * Preview file PDF lokal yang BELUM diupload.
     * @param {File}   file  Objek File dari <input type="file">
     * @param {string} title Judul yang ditampilkan di header viewer
     */
    window.openPdfPreviewFromFile = function (file, title) {
        if (!file) return;

        file.arrayBuffer()
            .then(buf => renderPdfFromBuffer(buf, title || file.name, 'Open'))
            .catch(err => {
                console.error(err);
                if (window.showAlert) {
                    showAlert('Failed to preview this file. It may be corrupted or not a valid PDF.',
                              'error', 'Preview Failed');
                } else {
                    alert('Failed to preview this file.');
                }
                closePdfViewerModal();
            });
    };

    function closePdfViewerModal() {
        document.getElementById('pdf-viewer-modal-overlay').classList.remove('show');
        pdfDoc = null;
        pdfDocId = null;
        
        // Clear canvas
        const canvas = document.getElementById('pdf-render-canvas');
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    // Security Blockers
    (function initSecurityBlockers() {
        const overlay = document.getElementById('pdf-viewer-modal-overlay');
        
        // 1. Right Click Blocker
        overlay.addEventListener('contextmenu', e => {
            e.preventDefault();
            e.stopPropagation();
            return false;
        });

        // 2. Drag & Selection Blockers
        overlay.addEventListener('selectstart', e => {
            e.preventDefault();
            return false;
        });

        // 3. Keyboard Shortcut Blocker
        window.addEventListener('keydown', e => {
            if (overlay.classList.contains('show')) {
                if (
                    e.ctrlKey && (e.key === 's' || e.key === 'p' || e.key === 'c' || e.key === 'u' || e.key === 'S' || e.key === 'P' || e.key === 'C' || e.key === 'U') ||
                    e.key === 'F12' || e.key === 'PrintScreen' ||
                    (e.ctrlKey && e.shiftKey && (e.key === 'i' || e.key === 'I' || e.key === 'c' || e.key === 'C'))
                ) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (window.showAlert) {
                        showAlert('Actions such as copy, save, screenshot, or print are disabled in Secure Mode.', 'error', 'Security Warning');
                    } else {
                        alert('Actions such as copy, save, screenshot, or print are disabled in Secure Mode.');
                    }
                    return false;
                }
            }
        }, true);
        
        // 4. Clipboard Clear on PrintScreen
        window.addEventListener('keyup', e => {
            if (overlay.classList.contains('show') && e.key === 'PrintScreen') {
                navigator.clipboard.writeText('');
                if (window.showAlert) showAlert('Screenshots are prohibited. Clipboard cleared.', 'error', 'Security Alert');
            }
        });
    })();
</script>
