document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuButton = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function () {
            mobileMenu.classList.toggle('hidden');
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                mobileMenu.classList.add('hidden');
            });
        });
    }

    const adminSidebarOpenBtn = document.getElementById('admin-sidebar-open');
    const adminSidebarCloseBtn = document.getElementById('admin-sidebar-close');
    const adminMobileDrawer = document.getElementById('admin-mobile-drawer');

    if (adminSidebarOpenBtn && adminMobileDrawer) {
        adminSidebarOpenBtn.addEventListener('click', function () {
            adminMobileDrawer.classList.remove('hidden');
        });
    }

    if (adminSidebarCloseBtn && adminMobileDrawer) {
        adminSidebarCloseBtn.addEventListener('click', function () {
            adminMobileDrawer.classList.add('hidden');
        });
    }

    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const targetId = button.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) {
                return;
            }

            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');

            const showIcon = button.querySelector('[data-eye-open]');
            const hideIcon = button.querySelector('[data-eye-closed]');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', isPassword);
                hideIcon.classList.toggle('hidden', !isPassword);
            }
        });
    });

    document.querySelectorAll('[data-image-input]').forEach(function (input) {
        input.addEventListener('change', function () {
            const previewSelector = input.getAttribute('data-image-preview');
            const previewImg = previewSelector ? document.querySelector(previewSelector) : null;
            const file = input.files && input.files[0];

            if (!previewImg || !file || !file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                if (event.target && typeof event.target.result === 'string') {
                    previewImg.setAttribute('src', event.target.result);
                    previewImg.classList.remove('hidden');
                }
            };
            reader.readAsDataURL(file);
        });
    });

    document.querySelectorAll('[data-image-dropzone]').forEach(function (dropzone) {
        const inputId = dropzone.getAttribute('for');
        const input = inputId ? document.getElementById(inputId) : null;

        if (!input) {
            return;
        }

        dropzone.addEventListener('dragover', function (event) {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        });

        dropzone.addEventListener('dragleave', function () {
            dropzone.classList.remove('is-dragging');
        });

        dropzone.addEventListener('drop', function (event) {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');

            if (event.dataTransfer && event.dataTransfer.files.length > 0) {
                input.files = event.dataTransfer.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    document.querySelectorAll('[data-dismiss-alert]').forEach(function (button) {
        button.addEventListener('click', function () {
            const alert = button.closest('[data-alert]');
            if (alert) {
                alert.remove();
            }
        });
    });

    const deleteModal = document.getElementById('admin-delete-modal');
    const deleteMessage = document.getElementById('admin-delete-message');
    const deleteCancelBtn = document.getElementById('admin-delete-cancel');
    const deleteConfirmBtn = document.getElementById('admin-delete-confirm');
    let pendingDeleteForm = null;

    if (deleteModal && deleteMessage && deleteCancelBtn && deleteConfirmBtn) {
        document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                pendingDeleteForm = form;
                const label = form.getAttribute('data-confirm-delete') || 'data ini';
                deleteMessage.textContent = 'Apakah Anda yakin ingin menghapus ' + label + '? Tindakan ini tidak dapat dibatalkan.';
                deleteModal.classList.remove('hidden');
            });
        });

        deleteCancelBtn.addEventListener('click', function () {
            pendingDeleteForm = null;
            deleteModal.classList.add('hidden');
        });

        deleteConfirmBtn.addEventListener('click', function () {
            if (pendingDeleteForm) {
                const formToSubmit = pendingDeleteForm;
                pendingDeleteForm = null;
                deleteModal.classList.add('hidden');
                formToSubmit.submit();
            }
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (event) {
            const targetId = this.getAttribute('href');

            if (!targetId || targetId === '#') {
                return;
            }

            const target = document.querySelector(targetId);

            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
