/**
 * FeedbackPro - Main JavaScript
 * Modern interactions and UI enhancements
 */

// ============= THEME MANAGEMENT =============
const ThemeManager = {
    init() {
        const savedTheme = localStorage.getItem('theme') || 'light';
        this.setTheme(savedTheme);
        this.createToggle();
    },

    setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        this.updateToggleIcon(theme);
    },

    toggle() {
        const current = document.documentElement.getAttribute('data-theme');
        const newTheme = current === 'dark' ? 'light' : 'dark';
        this.setTheme(newTheme);
    },

    createToggle() {
        const toggle = document.createElement('button');
        toggle.className = 'theme-toggle';
        toggle.innerHTML = '<i class="fas fa-moon"></i>';
        toggle.setAttribute('aria-label', 'Toggle theme');
        toggle.onclick = () => this.toggle();
        document.body.appendChild(toggle);
    },

    updateToggleIcon(theme) {
        const toggle = document.querySelector('.theme-toggle i');
        if (toggle) {
            toggle.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    }
};

// ============= MOBILE SIDEBAR =============
const SidebarManager = {
    init() {
        if (window.innerWidth <= 768) {
            this.createMenuButton();
        }
        window.addEventListener('resize', () => {
            if (window.innerWidth <= 768 && !document.querySelector('.menu-toggle')) {
                this.createMenuButton();
            }
        });
    },

    createMenuButton() {
        const topbar = document.querySelector('.topbar');
        if (!topbar) return;

        const button = document.createElement('button');
        button.className = 'menu-toggle btn btn-link';
        button.innerHTML = '<i class="fas fa-bars"></i>';
        button.style.cssText = 'font-size: 1.2rem; color: var(--text-primary); padding: 8px;';
        button.onclick = () => this.toggle();
        
        topbar.insertBefore(button, topbar.firstChild);
    },

    toggle() {
        const sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            sidebar.classList.toggle('active');
        }
    }
};

// ============= FORM VALIDATION =============
const FormValidator = {
    init() {
        const forms = document.querySelectorAll('form[data-validate]');
        forms.forEach(form => {
            form.addEventListener('submit', (e) => this.validate(e, form));
        });
    },

    validate(e, form) {
        let isValid = true;
        const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                this.showError(input, 'This field is required');
            } else {
                this.clearError(input);
            }
        });

        if (!isValid) {
            e.preventDefault();
        }
    },

    showError(input, message) {
        const existing = input.parentElement.querySelector('.error-message');
        if (existing) existing.remove();

        input.classList.add('is-invalid');
        const error = document.createElement('div');
        error.className = 'error-message text-danger mt-1';
        error.style.fontSize = '0.8rem';
        error.textContent = message;
        input.parentElement.appendChild(error);
    },

    clearError(input) {
        input.classList.remove('is-invalid');
        const error = input.parentElement.querySelector('.error-message');
        if (error) error.remove();
    }
};

// ============= LOADING OVERLAY =============
const LoadingManager = {
    show() {
        const overlay = document.createElement('div');
        overlay.className = 'spinner-overlay';
        overlay.id = 'loadingOverlay';
        overlay.innerHTML = '<div class="spinner"></div>';
        document.body.appendChild(overlay);
    },

    hide() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) overlay.remove();
    }
};

// ============= TOAST NOTIFICATIONS =============
const Toast = {
    show(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `toast-notification toast-${type}`;
        toast.style.cssText = `
            position: fixed;
            top: 90px;
            right: 30px;
            background: white;
            padding: 16px 20px;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            animation: slideIn 0.3s ease-out;
        `;

        const icons = {
            success: '<i class="fas fa-check-circle" style="color: #10b981; font-size: 20px;"></i>',
            error: '<i class="fas fa-times-circle" style="color: #ef4444; font-size: 20px;"></i>',
            warning: '<i class="fas fa-exclamation-triangle" style="color: #f59e0b; font-size: 20px;"></i>',
            info: '<i class="fas fa-info-circle" style="color: #0dcaf0; font-size: 20px;"></i>'
        };

        toast.innerHTML = `
            ${icons[type] || icons.info}
            <span style="flex: 1; color: #1e293b; font-size: 0.9rem;">${message}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 18px;">
                <i class="fas fa-times"></i>
            </button>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => toast.remove(), 300);
        }, duration);
    }
};

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
`;
document.head.appendChild(style);

// ============= CONFIRM DIALOGS =============
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// ============= DATA TABLE SEARCH =============
const TableSearch = {
    init(tableId, searchInputId) {
        const input = document.getElementById(searchInputId);
        const table = document.getElementById(tableId);
        
        if (!input || !table) return;

        input.addEventListener('keyup', function() {
            const value = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(value) ? '' : 'none';
            });
        });
    }
};

// ============= STAR RATING INPUT =============
const StarRating = {
    init(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const input = container.querySelector('input[type="hidden"]');
        const stars = container.querySelectorAll('.star');

        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const value = index + 1;
                input.value = value;
                this.updateStars(stars, value);
            });

            star.addEventListener('mouseenter', () => {
                this.highlightStars(stars, index + 1);
            });
        });

        container.addEventListener('mouseleave', () => {
            this.updateStars(stars, input.value || 0);
        });
    },

    highlightStars(stars, count) {
        stars.forEach((star, index) => {
            star.classList.toggle('active', index < count);
        });
    },

    updateStars(stars, value) {
        this.highlightStars(stars, value);
    }
};

// ============= AUTO-SAVE DRAFT =============
const DraftManager = {
    init(formId, key) {
        const form = document.getElementById(formId);
        if (!form) return;

        // Load saved draft
        this.loadDraft(form, key);

        // Auto-save every 30 seconds
        setInterval(() => this.saveDraft(form, key), 30000);

        // Save on form input
        form.addEventListener('input', () => {
            clearTimeout(this.timeout);
            this.timeout = setTimeout(() => this.saveDraft(form, key), 2000);
        });

        // Clear draft on submit
        form.addEventListener('submit', () => this.clearDraft(key));
    },

    saveDraft(form, key) {
        const data = new FormData(form);
        const draft = {};
        data.forEach((value, key) => draft[key] = value);
        localStorage.setItem(`draft_${key}`, JSON.stringify(draft));
        Toast.show('Draft saved', 'info', 1500);
    },

    loadDraft(form, key) {
        const draft = localStorage.getItem(`draft_${key}`);
        if (!draft) return;

        const data = JSON.parse(draft);
        Object.keys(data).forEach(name => {
            const input = form.querySelector(`[name="${name}"]`);
            if (input) input.value = data[name];
        });

        Toast.show('Draft loaded', 'info', 2000);
    },

    clearDraft(key) {
        localStorage.removeItem(`draft_${key}`);
    }
};

// ============= FILE UPLOAD PREVIEW =============
const FileUpload = {
    init(inputId, previewId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        
        if (!input || !preview) return;

        input.addEventListener('change', function() {
            preview.innerHTML = '';
            
            Array.from(this.files).forEach(file => {
                const item = document.createElement('div');
                item.className = 'file-preview-item';
                item.style.cssText = `
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                    padding: 8px 12px;
                    background: var(--bg-primary);
                    border: 1px solid var(--border-color);
                    border-radius: 8px;
                    margin: 4px;
                    font-size: 0.85rem;
                `;

                const icon = file.type.startsWith('image/') 
                    ? '<i class="fas fa-image text-primary"></i>'
                    : '<i class="fas fa-file text-secondary"></i>';

                item.innerHTML = `
                    ${icon}
                    <span>${file.name}</span>
                    <span style="color: var(--text-secondary);">(${(file.size / 1024).toFixed(1)} KB)</span>
                `;

                preview.appendChild(item);
            });
        });
    }
};

// ============= INITIALIZE ON DOM READY =============
document.addEventListener('DOMContentLoaded', function() {
    ThemeManager.init();
    SidebarManager.init();
    FormValidator.init();

    // Add fade-in animation to cards
    document.querySelectorAll('.card, .stat-card').forEach((el, index) => {
        el.style.animationDelay = `${index * 0.05}s`;
        el.classList.add('fade-in');
    });

    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'fadeOut 0.5s ease-out';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});

// ============= EXPORT UTILITIES =============
window.FeedbackPro = {
    Toast,
    LoadingManager,
    confirmAction,
    TableSearch,
    StarRating,
    DraftManager,
    FileUpload
};
