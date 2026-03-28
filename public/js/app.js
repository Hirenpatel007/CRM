/**
 * ═══════════════════════════════════════════════════
 * CRM SYSTEM - Main JavaScript
 * ═══════════════════════════════════════════════════
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── SIDEBAR TOGGLE ──────────────────────────────
    const sidebar = document.getElementById('sidebar');
    const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn');
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarCollapseBtn) {
        sidebarCollapseBtn.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
        });
    }

    // Restore sidebar state
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
        sidebar.classList.add('collapsed');
    }

    // Mobile sidebar
    if (mobileSidebarToggle) {
        mobileSidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('mobile-open');
            sidebarOverlay.classList.toggle('show');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function () {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('show');
        });
    }

    // ─── DROPDOWN TOGGLES ────────────────────────────
    const dropdowns = document.querySelectorAll('.topbar-dropdown');

    dropdowns.forEach(function (dropdown) {
        const btn = dropdown.querySelector('.topbar-btn, .topbar-user-btn, #quickAddBtn, #notificationBtn, #userMenuBtn');
        const menu = dropdown.querySelector('.topbar-dropdown-menu');

        if (btn && menu) {
            btn.addEventListener('click', function (e) {
                e.stopPropagation();

                // Close all other dropdowns
                dropdowns.forEach(function (other) {
                    if (other !== dropdown) {
                        const otherMenu = other.querySelector('.topbar-dropdown-menu');
                        if (otherMenu) otherMenu.classList.remove('show');
                    }
                });

                menu.classList.toggle('show');
            });
        }
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        dropdowns.forEach(function (dropdown) {
            const menu = dropdown.querySelector('.topbar-dropdown-menu');
            if (menu && !dropdown.contains(e.target)) {
                menu.classList.remove('show');
            }
        });

        // Close search results
        const searchResults = document.getElementById('globalSearchResults');
        const searchInput = document.getElementById('globalSearchInput');
        if (searchResults && searchInput && !searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('show');
        }
    });

    // ─── GLOBAL SEARCH ───────────────────────────────
    const globalSearchInput = document.getElementById('globalSearchInput');
    const globalSearchResults = document.getElementById('globalSearchResults');
    let searchTimeout = null;

    if (globalSearchInput && globalSearchResults) {
        globalSearchInput.addEventListener('input', function () {
            const query = this.value.trim();

            if (searchTimeout) clearTimeout(searchTimeout);

            if (query.length < 2) {
                globalSearchResults.classList.remove('show');
                return;
            }

            searchTimeout = setTimeout(function () {
                fetch('/dashboard/search?q=' + encodeURIComponent(query), {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    if (data.results && data.results.length > 0) {
                        let html = '';
                        data.results.forEach(function (item) {
                            html += '<a href="' + item.url + '" class="search-result-item">';
                            html += '<span class="search-result-type type-' + item.type + '">' + item.type + '</span>';
                            html += '<div class="search-result-info">';
                            html += '<div class="search-result-title">' + escapeHtml(item.text) + '</div>';
                            if (item.sub) {
                                html += '<div class="search-result-sub">' + escapeHtml(item.sub) + '</div>';
                            }
                            html += '</div></a>';
                        });
                        globalSearchResults.innerHTML = html;
                        globalSearchResults.classList.add('show');
                    } else {
                        globalSearchResults.innerHTML = '<div class="search-result-item"><span class="text-secondary">No results found</span></div>';
                        globalSearchResults.classList.add('show');
                    }
                })
                .catch(function (error) {
                    console.error('Search error:', error);
                });
            }, 300);
        });

        // Focus on input
        globalSearchInput.addEventListener('focus', function () {
            if (this.value.trim().length >= 2 && globalSearchResults.innerHTML.trim()) {
                globalSearchResults.classList.add('show');
            }
        });
    }

    // Ctrl+K shortcut for search
    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            if (globalSearchInput) {
                globalSearchInput.focus();
                globalSearchInput.select();
            }
        }

        // Escape to close modals and search
        if (e.key === 'Escape') {
            // Close modals
            document.querySelectorAll('.modal-overlay.show').forEach(function (modal) {
                modal.classList.remove('show');
            });
            // Close search
            if (globalSearchResults) {
                globalSearchResults.classList.remove('show');
            }
            // Close dropdowns
            document.querySelectorAll('.topbar-dropdown-menu.show').forEach(function (menu) {
                menu.classList.remove('show');
            });
        }
    });

    // ─── FLASH MESSAGE AUTO-DISMISS ──────────────────
    const flashAlerts = document.querySelectorAll('#flashAlert');
    flashAlerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function () {
                alert.remove();
            }, 300);
        }, 5000);
    });

    // ─── CONFIRM DELETE ──────────────────────────────
    window.confirmDelete = function (url) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');

        if (modal && form) {
            form.action = url;
            modal.classList.add('show');
        }
    };

    window.closeDeleteModal = function () {
        const modal = document.getElementById('deleteModal');
        if (modal) {
            modal.classList.remove('show');
        }
    };

    // ─── MODAL CLOSE ON OVERLAY CLICK ────────────────
    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.remove('show');
            }
        });
    });

    // ─── TOOLTIP INITIALIZATION ──────────────────────
    // Simple tooltip via title attribute (no library needed)

    // ─── TABLE SELECT ALL ────────────────────────────
    window.toggleSelectAll = function (el) {
        document.querySelectorAll('.row-checkbox').forEach(function (cb) {
            cb.checked = el.checked;
        });
        if (typeof updateBulkBar === 'function') {
            updateBulkBar();
        }
    };

    // ─── FORM UNSAVED CHANGES WARNING ────────────────
    let formChanged = false;
    const forms = document.querySelectorAll('form:not(.filter-bar):not([data-no-warn])');

    forms.forEach(function (form) {
        form.addEventListener('change', function () {
            formChanged = true;
        });

        form.addEventListener('input', function () {
            formChanged = true;
        });

        form.addEventListener('submit', function () {
            formChanged = false;
        });
    });

    // ─── NUMBER FORMATTING ───────────────────────────
    window.formatNumber = function (num) {
        return new Intl.NumberFormat('en-US').format(num);
    };

    window.formatCurrency = function (amount, currency) {
        currency = currency || 'USD';
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: currency
        }).format(amount);
    };

    // ─── DATE FORMATTING ─────────────────────────────
    window.formatDate = function (dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric'
        });
    };

    window.timeAgo = function (dateStr) {
        const date = new Date(dateStr);
        const now = new Date();
        const seconds = Math.floor((now - date) / 1000);

        const intervals = [
            { label: 'year', seconds: 31536000 },
            { label: 'month', seconds: 2592000 },
            { label: 'week', seconds: 604800 },
            { label: 'day', seconds: 86400 },
            { label: 'hour', seconds: 3600 },
            { label: 'minute', seconds: 60 }
        ];

        for (var i = 0; i < intervals.length; i++) {
            var interval = intervals[i];
            var count = Math.floor(seconds / interval.seconds);
            if (count >= 1) {
                return count + ' ' + interval.label + (count > 1 ? 's' : '') + ' ago';
            }
        }

        return 'just now';
    };

    // ─── HELPER: ESCAPE HTML ─────────────────────────
    window.escapeHtml = function (text) {
        var div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    };

    // ─── HELPER: DEBOUNCE ────────────────────────────
    window.debounce = function (func, wait) {
        var timeout;
        return function () {
            var context = this;
            var args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                func.apply(context, args);
            }, wait);
        };
    };

    // ─── HELPER: AJAX REQUEST ────────────────────────
    window.crmFetch = function (url, options) {
        options = options || {};
        var defaults = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        };

        // Merge headers
        if (options.headers) {
            for (var key in options.headers) {
                defaults.headers[key] = options.headers[key];
            }
        }

        var mergedOptions = Object.assign({}, defaults, options);
        mergedOptions.headers = Object.assign({}, defaults.headers, options.headers || {});

        return fetch(url, mergedOptions)
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            });
    };

    // ─── HELPER: SHOW TOAST NOTIFICATION ─────────────
    window.showToast = function (message, type) {
        type = type || 'success';
        var toast = document.createElement('div');
        toast.className = 'toast-notification toast-' + type;

        var icons = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle',
            warning: 'fas fa-exclamation-triangle',
            info: 'fas fa-info-circle'
        };

        toast.innerHTML = '<i class="' + (icons[type] || icons.info) + '"></i><span>' + escapeHtml(message) + '</span>';

        var container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        container.appendChild(toast);

        // Animate in
        setTimeout(function () { toast.classList.add('show'); }, 10);

        // Auto remove
        setTimeout(function () {
            toast.classList.remove('show');
            setTimeout(function () { toast.remove(); }, 300);
        }, 4000);
    };

    // ─── HELPER: COPY TO CLIPBOARD ───────────────────
    window.copyToClipboard = function (text) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(function () {
                showToast('Copied to clipboard!', 'success');
            });
        } else {
            var textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
            showToast('Copied to clipboard!', 'success');
        }
    };

    // ─── HELPER: PRINT PAGE ──────────────────────────
    window.printPage = function () {
        window.print();
    };

    // ─── AUTO-RESIZE TEXTAREAS ───────────────────────
    document.querySelectorAll('textarea.auto-resize').forEach(function (textarea) {
        textarea.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });

    // ─── LOADING INDICATOR ───────────────────────────
    window.showLoading = function () {
        var overlay = document.createElement('div');
        overlay.id = 'loadingOverlay';
        overlay.className = 'loading-overlay';
        overlay.innerHTML = '<div class="loading-spinner"><div class="spinner"></div><span>Loading...</span></div>';
        document.body.appendChild(overlay);
    };

    window.hideLoading = function () {
        var overlay = document.getElementById('loadingOverlay');
        if (overlay) overlay.remove();
    };

    // ─── KEYBOARD SHORTCUTS ──────────────────────────
    document.addEventListener('keydown', function (e) {
        // Alt+N: New Contact
        if (e.altKey && e.key === 'n') {
            e.preventDefault();
            window.location.href = '/contacts/create';
        }
        // Alt+D: Dashboard
        if (e.altKey && e.key === 'd') {
            e.preventDefault();
            window.location.href = '/dashboard';
        }
        // Alt+T: Tasks
        if (e.altKey && e.key === 't') {
            e.preventDefault();
            window.location.href = '/tasks';
        }
    });

    // ─── SMOOTH SCROLL TO HASH ───────────────────────
    if (window.location.hash) {
        var target = document.querySelector(window.location.hash);
        if (target) {
            setTimeout(function () {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }

    // ─── LAZY LOAD IMAGES ────────────────────────────
    if ('IntersectionObserver' in window) {
        var imageObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(function (img) {
            imageObserver.observe(img);
        });
    }

    console.log('%c🚀 CRM System loaded successfully!', 'color: #4F46E5; font-size: 14px; font-weight: bold;');
});