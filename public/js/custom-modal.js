/**
 * Custom Modal System - Universal untuk seluruh aplikasi
 * File: public/js/custom-modal.js
 */

// Inject CSS ke dalam document
const injectModalStyles = () => {
    if (document.getElementById('custom-modal-styles')) return;
    
    const style = document.createElement('style');
    style.id = 'custom-modal-styles';
    style.textContent = `
        .custom-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(2px);
        }

        .custom-modal {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            max-width: 500px;
            width: 90%;
            overflow: hidden;
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .custom-modal-header {
            padding: 24px 28px;
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .custom-modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #212529;
            margin: 0;
        }

        .custom-modal-body {
            padding: 28px;
        }

        .custom-modal-text {
            font-size: 0.95rem;
            color: #495057;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .custom-modal-details {
            background: #f8f9fa;
            border-left: 3px solid #0d6efd;
            padding: 16px 20px;
            border-radius: 6px;
            margin-top: 16px;
        }

        .custom-modal-details.success {
            border-left-color: #059669;
        }

        .custom-modal-details.danger {
            border-left-color: #dc3545;
        }

        .custom-modal-details.warning {
            border-left-color: #ffc107;
        }

        .custom-modal-detail-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 0.9rem;
        }

        .custom-modal-detail-label {
            color: #6c757d;
            font-weight: 500;
        }

        .custom-modal-detail-value {
            color: #212529;
            font-weight: 600;
        }

        .custom-modal-footer {
            padding: 20px 28px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .custom-modal-btn {
            padding: 10px 24px;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .custom-modal-btn-cancel {
            background: white;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }

        .custom-modal-btn-cancel:hover {
            background: #f8f9fa;
            border-color: #adb5bd;
        }

        .custom-modal-btn-confirm {
            background: #0d6efd;
            color: white;
        }

        .custom-modal-btn-confirm:hover {
            background: #0b5ed7;
        }

        .custom-modal-btn-confirm.success {
            background: #059669;
        }

        .custom-modal-btn-confirm.success:hover {
            background: #047857;
        }

        .custom-modal-btn-confirm.danger {
            background: #dc3545;
        }

        .custom-modal-btn-confirm.danger:hover {
            background: #bb2d3b;
        }

        .custom-modal-btn-confirm.warning {
            background: #ffc107;
            color: #000;
        }

        .custom-modal-btn-confirm.warning:hover {
            background: #ffca2c;
        }
    `;
    document.head.appendChild(style);
};

/**
 * Tampilkan modal konfirmasi dengan detail
 * @param {Object} options - Konfigurasi modal
 * @param {string} options.title - Judul modal
 * @param {string} options.message - Pesan utama
 * @param {Object} options.details - Detail data (key-value pairs)
 * @param {Function} options.onConfirm - Callback saat konfirmasi
 * @param {string} options.confirmText - Text tombol konfirmasi (default: "Konfirmasi")
 * @param {string} options.cancelText - Text tombol batal (default: "Batal")
 * @param {string} options.type - Tipe modal: 'primary', 'success', 'danger', 'warning' (default: 'primary')
 */
window.showModal = function(options) {
    injectModalStyles();
    
    const {
        title = 'Konfirmasi',
        message = '',
        details = null,
        onConfirm = () => {},
        confirmText = 'Konfirmasi',
        cancelText = 'Batal',
        type = 'primary'
    } = options;
    
    const overlay = document.createElement('div');
    overlay.className = 'custom-modal-overlay';
    overlay.style.display = 'flex';
    
    let detailsHtml = '';
    if (details) {
        const detailClass = type === 'primary' ? '' : type;
        detailsHtml = `<div class="custom-modal-details ${detailClass}">`;
        for (const [label, value] of Object.entries(details)) {
            detailsHtml += `
                <div class="custom-modal-detail-item">
                    <span class="custom-modal-detail-label">${label}</span>
                    <span class="custom-modal-detail-value">${value}</span>
                </div>
            `;
        }
        detailsHtml += '</div>';
    }
    
    const btnClass = type === 'primary' ? '' : type;
    
    overlay.innerHTML = `
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h5 class="custom-modal-title">${title}</h5>
            </div>
            <div class="custom-modal-body">
                <p class="custom-modal-text">${message}</p>
                ${detailsHtml}
            </div>
            <div class="custom-modal-footer">
                <button class="custom-modal-btn custom-modal-btn-cancel" data-action="cancel">
                    ${cancelText}
                </button>
                <button class="custom-modal-btn custom-modal-btn-confirm ${btnClass}" data-action="confirm">
                    ${confirmText}
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    // Handle button clicks
    overlay.querySelector('[data-action="confirm"]').addEventListener('click', function() {
        overlay.remove();
        onConfirm();
    });
    
    overlay.querySelector('[data-action="cancel"]').addEventListener('click', function() {
        overlay.remove();
    });
    
    // Close on overlay click
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.remove();
        }
    });
    
    // Close on ESC key
    const handleEsc = (e) => {
        if (e.key === 'Escape') {
            overlay.remove();
            document.removeEventListener('keydown', handleEsc);
        }
    };
    document.addEventListener('keydown', handleEsc);
};

/**
 * Tampilkan alert sederhana
 * @param {string|Object} options - Pesan atau konfigurasi alert
 * @param {string} options.message - Pesan alert
 * @param {string} options.title - Judul alert (default: "Perhatian")
 * @param {string} options.type - Tipe: 'primary', 'success', 'danger', 'warning' (default: 'primary')
 * @param {string} options.buttonText - Text tombol (default: "OK")
 */
window.showAlert = function(options) {
    injectModalStyles();
    
    // Jika parameter adalah string, convert ke object
    if (typeof options === 'string') {
        options = { message: options };
    }
    
    const {
        message = '',
        title = 'Perhatian',
        type = 'primary',
        buttonText = 'OK'
    } = options;
    
    const overlay = document.createElement('div');
    overlay.className = 'custom-modal-overlay';
    overlay.style.display = 'flex';
    
    const btnClass = type === 'primary' ? '' : type;
    
    overlay.innerHTML = `
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h5 class="custom-modal-title">${title}</h5>
            </div>
            <div class="custom-modal-body">
                <p class="custom-modal-text">${message}</p>
            </div>
            <div class="custom-modal-footer">
                <button class="custom-modal-btn custom-modal-btn-confirm ${btnClass}" data-action="ok">
                    ${buttonText}
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    overlay.querySelector('[data-action="ok"]').addEventListener('click', function() {
        overlay.remove();
    });
    
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            overlay.remove();
        }
    });
    
    // Close on ESC key
    const handleEsc = (e) => {
        if (e.key === 'Escape') {
            overlay.remove();
            document.removeEventListener('keydown', handleEsc);
        }
    };
    document.addEventListener('keydown', handleEsc);
};

/**
 * Tampilkan modal konfirmasi hapus
 * @param {Object} options - Konfigurasi
 * @param {string} options.itemName - Nama item yang akan dihapus
 * @param {Function} options.onConfirm - Callback saat konfirmasi
 */
window.confirmDelete = function(options) {
    const { itemName = 'data ini', onConfirm = () => {} } = options;
    
    showModal({
        title: 'Konfirmasi Hapus',
        message: `Apakah Anda yakin ingin menghapus ${itemName}? Tindakan ini tidak dapat dibatalkan.`,
        confirmText: 'Hapus',
        cancelText: 'Batal',
        type: 'danger',
        onConfirm: onConfirm
    });
};

// Initialize styles when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', injectModalStyles);
} else {
    injectModalStyles();
}