// Delete Confirmation Modal System
class DeleteModal {
    constructor() {
        this.modal = null;
        this.overlay = null;
        this.deleteUrl = '';
        this.itemName = '';
        this.itemType = '';
        this.init();
    }

    init() {
        // Create modal HTML
        this.createModal();
        // Add event listeners
        this.addEventListeners();
        // Replace all delete links
        this.replaceDeleteLinks();
    }

    createModal() {
        const modalHTML = `
            <div class="delete-modal-overlay" id="deleteModal">
                <div class="delete-modal">
                    <div class="delete-modal-header">
                        <div class="delete-modal-icon">
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <h3 class="delete-modal-title">Delete Confirmation</h3>
                    </div>
                    <div class="delete-modal-body">
                        <p class="delete-modal-message">
                            Are you sure you want to delete this <span class="delete-modal-item-type"></span>? This action cannot be undone.
                        </p>
                        <div class="delete-modal-item-info">
                            <strong>Item to delete:</strong> 
                            <span class="delete-modal-item-name"></span>
                        </div>
                    </div>
                    <div class="delete-modal-footer">
                        <button type="button" class="delete-modal-btn delete-modal-btn-cancel">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="button" class="delete-modal-btn delete-modal-btn-confirm">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHTML);
        this.overlay = document.getElementById('deleteModal');
        this.modal = this.overlay.querySelector('.delete-modal');
    }

    addEventListeners() {
        // Close modal on cancel button click
        this.modal.querySelector('.delete-modal-btn-cancel').addEventListener('click', () => {
            this.close();
        });

        // Close modal on overlay click
        this.overlay.addEventListener('click', (e) => {
            if (e.target === this.overlay) {
                this.close();
            }
        });

        // Confirm deletion
        this.modal.querySelector('.delete-modal-btn-confirm').addEventListener('click', () => {
            this.confirmDelete();
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.overlay.classList.contains('active')) {
                this.close();
            }
        });
    }

    replaceDeleteLinks() {
        // Find all delete links with onclick confirm
        const deleteLinks = document.querySelectorAll('a[onclick*="confirm"]');
        
        deleteLinks.forEach(link => {
            const onclickText = link.getAttribute('onclick');
            if (onclickText && onclickText.includes('delete')) {
                // Remove onclick and add click event
                link.removeAttribute('onclick');
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.show(link.href, this.getItemName(link), this.getItemType(link));
                });
                
                // Add visual indicator
                link.classList.add('delete-link');
                if (!link.querySelector('i')) {
                    link.innerHTML = '<i class="fas fa-trash"></i> ' + link.textContent;
                }
            }
        });

        // Also find links with delete in href
        const deleteHrefLinks = document.querySelectorAll('a[href*="action=delete"]');
        deleteHrefLinks.forEach(link => {
            if (!link.classList.contains('delete-link')) {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.show(link.href, this.getItemName(link), this.getItemType(link));
                });
                link.classList.add('delete-link');
                if (!link.querySelector('i')) {
                    link.innerHTML = '<i class="fas fa-trash"></i> ' + link.textContent;
                }
            }
        });
    }

    getItemName(link) {
        // Try to get item name from nearby elements
        const row = link.closest('tr');
        if (row) {
            const nameCell = row.querySelector('td:first-child, .product-name, .category-name, .promotion-name');
            if (nameCell) {
                return nameCell.textContent.trim();
            }
        }

        // Try to get from promotion card
        const card = link.closest('.promotion-item');
        if (card) {
            const nameElement = card.querySelector('.promotion-name, h3, h4');
            if (nameElement) {
                return nameElement.textContent.trim();
            }
        }

        // Fallback to generic name
        return 'this item';
    }

    getItemType(link) {
        const href = link.href;
        if (href.includes('page=products')) return 'product';
        if (href.includes('page=categories')) return 'category';
        if (href.includes('page=promotions')) return 'promotion';
        return 'item';
    }

    show(deleteUrl, itemName, itemType) {
        this.deleteUrl = deleteUrl;
        this.itemName = itemName;
        this.itemType = itemType;

        // Update modal content
        this.modal.querySelector('.delete-modal-item-type').textContent = itemType;
        this.modal.querySelector('.delete-modal-item-name').textContent = itemName;

        // Show modal
        this.overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    close() {
        this.overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    confirmDelete() {
        // Add loading state to confirm button
        const confirmBtn = this.modal.querySelector('.delete-modal-btn-confirm');
        const originalText = confirmBtn.innerHTML;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
        confirmBtn.disabled = true;

        // Redirect to delete URL
        setTimeout(() => {
            window.location.href = this.deleteUrl;
        }, 500);
    }
}

// Initialize the modal system when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Load CSS
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = '../assets/css/delete-modal.css';
    document.head.appendChild(link);

    // Initialize modal
    window.deleteModal = new DeleteModal();
});

// Auto-initialize for dynamic content
window.initDeleteModal = function() {
    if (window.deleteModal) {
        window.deleteModal.replaceDeleteLinks();
    }
};
