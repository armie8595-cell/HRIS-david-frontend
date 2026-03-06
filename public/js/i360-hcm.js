/**
 * File: public/js/i360-hcm.js
 * i360 HCM — Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {

    // ============================================================
    // SIDEBAR TOGGLE
    // ============================================================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const body = document.body;
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        // Restore sidebar state from localStorage
        if (window.innerWidth > 992) {
            const sidebarState = localStorage.getItem('hcm_sidebar_collapsed');
            if (sidebarState === 'true') {
                body.classList.add('sidebar-collapsed');
            }
        }

        sidebarToggle.addEventListener('click', function () {
            if (window.innerWidth <= 992) {
                // Mobile: toggle open overlay sidebar
                body.classList.toggle('sidebar-open');
            } else {
                // Desktop: toggle collapsed state
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('hcm_sidebar_collapsed', body.classList.contains('sidebar-collapsed'));
            }
        });
    }

    // Close sidebar on overlay click (mobile)
    if (overlay) {
        overlay.addEventListener('click', function () {
            body.classList.remove('sidebar-open');
        });
    }

    // ============================================================
    // ACTIVE NAV LINK DETECTION
    // ============================================================
    const navItems = document.querySelectorAll('.nav-item');
    const currentPath = window.location.pathname;

    navItems.forEach(function (item) {
        if (!item.classList.contains('active')) {
            const href = item.getAttribute('href');
            if (href && href !== '#' && currentPath.startsWith(href) && href !== '/') {
                item.classList.add('active');
            }
        }
    });

    // ============================================================
    // AUTO-DISMISS FLASH MESSAGES
    // ============================================================
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function (msg) {
        setTimeout(function () {
            msg.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-8px)';
            setTimeout(() => msg.remove(), 400);
        }, 5000);
    });

    // ============================================================
    // CONFIRM DELETE DIALOG HELPER
    // ============================================================
    window.confirmDelete = function (formId, itemName) {
        const name = itemName || 'this item';
        if (confirm('Are you sure you want to delete ' + name + '? This action cannot be undone.')) {
            const form = document.getElementById(formId);
            if (form) form.submit();
        }
    };

    // Also handle data-confirm-delete attributes
    document.querySelectorAll('[data-confirm-delete]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const msg = el.getAttribute('data-confirm-delete') || 'Are you sure you want to delete this item?';
            if (confirm(msg)) {
                const form = el.closest('form') || document.querySelector(el.getAttribute('data-form'));
                if (form) {
                    form.submit();
                } else if (el.tagName === 'A') {
                    window.location.href = el.href;
                }
            }
        });
    });

    // ============================================================
    // TABS
    // ============================================================
    document.querySelectorAll('.hcm-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            const target = tab.getAttribute('data-tab');
            const parent = tab.closest('.hcm-tabs-container') || document;

            // Update tab active state
            parent.querySelectorAll('.hcm-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            // Show/hide pane
            parent.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
            const pane = parent.querySelector('#' + target);
            if (pane) pane.classList.add('active');
        });
    });

    // ============================================================
    // PASSWORD SHOW/HIDE TOGGLE
    // ============================================================
    document.querySelectorAll('.auth-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const input = btn.previousElementSibling || document.querySelector(btn.getAttribute('data-target'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').classList.toggle('fa-eye', !show);
            btn.querySelector('i').classList.toggle('fa-eye-slash', show);
        });
    });

    // ============================================================
    // KANBAN VIEW / TABLE VIEW TOGGLE
    // ============================================================
    const viewToggleBtns = document.querySelectorAll('[data-view-toggle]');
    viewToggleBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const view = btn.getAttribute('data-view-toggle');
            viewToggleBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('[data-view]').forEach(function (section) {
                section.style.display = section.getAttribute('data-view') === view ? '' : 'none';
            });
        });
    });

    // ============================================================
    // FILE DROP ZONE
    // ============================================================
    document.querySelectorAll('.file-drop-zone').forEach(function (zone) {
        const inputId = zone.getAttribute('data-input');
        const input = inputId ? document.getElementById(inputId) : zone.querySelector('input[type="file"]');

        zone.addEventListener('click', function () {
            if (input) input.click();
        });

        zone.addEventListener('dragover', function (e) {
            e.preventDefault();
            zone.classList.add('dragover');
        });

        zone.addEventListener('dragleave', function () {
            zone.classList.remove('dragover');
        });

        zone.addEventListener('drop', function (e) {
            e.preventDefault();
            zone.classList.remove('dragover');
            if (input && e.dataTransfer.files.length) {
                input.files = e.dataTransfer.files;
                const label = zone.querySelector('.file-drop-label');
                if (label) label.textContent = e.dataTransfer.files[0].name;
            }
        });

        if (input) {
            input.addEventListener('change', function () {
                const label = zone.querySelector('.file-drop-label');
                if (label && input.files.length) label.textContent = input.files[0].name;
            });
        }
    });

    // ============================================================
    // LIVE SCORE CALCULATOR (Performance Review)
    // ============================================================
    const scoreInputs = document.querySelectorAll('.criteria-score');
    if (scoreInputs.length) {
        function recalcScore() {
            let total = 0, count = 0;
            scoreInputs.forEach(function (inp) {
                const val = parseFloat(inp.value) || 0;
                total += val;
                count++;
            });
            const avg = count > 0 ? (total / count).toFixed(2) : 0;
            const totalEl = document.getElementById('totalScore');
            const labelEl = document.getElementById('ratingLabel');
            if (totalEl) totalEl.textContent = avg;
            if (labelEl) {
                let label = 'Unsatisfactory';
                if (avg >= 4.5) label = 'Outstanding';
                else if (avg >= 3.5) label = 'Very Satisfactory';
                else if (avg >= 2.5) label = 'Satisfactory';
                labelEl.textContent = label;
            }
        }
        scoreInputs.forEach(inp => inp.addEventListener('input', recalcScore));
        recalcScore();
    }

    // ============================================================
    // STATUS BADGE AJAX UPDATE
    // ============================================================
    document.querySelectorAll('[data-ajax-status]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const url = el.getAttribute('data-ajax-status');
            const status = el.getAttribute('data-status');
            const token = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status: status })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });

    // ============================================================
    // TOOLTIP INIT
    // ============================================================
    if (typeof bootstrap !== 'undefined') {
        const tooltipEls = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        tooltipEls.forEach(el => new bootstrap.Tooltip(el));
    }

});
