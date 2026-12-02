document.addEventListener('DOMContentLoaded', () => {
    // 1. Desktop Sidebar Collapse Toggle (persisted)
    const collapseBtn = document.getElementById('admin-sidebar-collapse');
    if (collapseBtn) {
        if (localStorage.getItem('ramprince_admin_collapsed') === '1') {
            document.body.classList.add('sidebar-collapsed');
        }
        collapseBtn.addEventListener('click', () => {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('ramprince_admin_collapsed', collapsed ? '1' : '0');
            collapseBtn.setAttribute('aria-expanded', String(!collapsed));
        });
    }

    // 2. Mobile Sidebar Drawer
    const mobileOpenBtn = document.getElementById('admin-mobile-open');
    const mobileCloseBtn = document.getElementById('admin-mobile-close');
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('admin-sidebar-backdrop');

    function openMobileSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeMobileSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    if (mobileOpenBtn) mobileOpenBtn.addEventListener('click', openMobileSidebar);
    if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', closeMobileSidebar);
    if (backdrop) backdrop.addEventListener('click', closeMobileSidebar);

    // 3. Profile Dropdown in Top Navbar
    const profileBtn = document.getElementById('admin-profile-btn');
    const profileMenu = document.getElementById('admin-profile-menu');
    const profileWrapper = document.getElementById('admin-profile-wrapper');

    if (profileBtn && profileMenu && profileWrapper) {
        profileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = profileMenu.classList.toggle('hidden');
            profileBtn.setAttribute('aria-expanded', String(!isHidden));
        });

        document.addEventListener('click', (e) => {
            if (!profileWrapper.contains(e.target)) {
                profileMenu.classList.add('hidden');
                profileBtn.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !profileMenu.classList.contains('hidden')) {
                profileMenu.classList.add('hidden');
                profileBtn.setAttribute('aria-expanded', 'false');
                profileBtn.focus();
            }
        });
    }

    // 4. Confirmation Modal for Moderation Actions
    const modal = document.getElementById('admin-confirm-modal');
    const modalTitle = document.getElementById('confirm-modal-title');
    const modalMessage = document.getElementById('confirm-modal-message');
    const modalConfirmBtn = document.getElementById('confirm-modal-submit');
    const modalCancelBtn = document.getElementById('confirm-modal-cancel');
    let pendingForm = null;

    function closeModal() {
        if (!modal) return;
        modal.classList.add('hidden');
        pendingForm = null;
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!modal) return;
            e.preventDefault();
            pendingForm = form;
            if (modalTitle) modalTitle.textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
            if (modalMessage) modalMessage.textContent = form.dataset.confirm || 'Apakah Anda yakin ingin melanjutkan?';
            if (modalConfirmBtn) {
                modalConfirmBtn.textContent = form.dataset.confirmAction || 'Ya, Lanjutkan';
                const tone = form.dataset.confirmTone || 'dark';
                modalConfirmBtn.className =
                    tone === 'danger'
                        ? 'admin-btn px-4 py-2.5 rounded-xl text-sm font-semibold bg-red-600 text-white hover:bg-red-700'
                        : 'admin-btn px-4 py-2.5 rounded-xl text-sm font-semibold bg-[#191A23] text-white hover:bg-gray-800';
            }
            modal.classList.remove('hidden');
        });
    });

    if (modalConfirmBtn) {
        modalConfirmBtn.addEventListener('click', () => {
            if (pendingForm) {
                const formToSubmit = pendingForm;
                pendingForm = null;
                formToSubmit.submit();
            }
        });
    }
    if (modalCancelBtn) modalCancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    }

    // 5. Auto-dismiss Toast Notification
    const toast = document.getElementById('admin-toast');
    const toastClose = document.getElementById('admin-toast-close');
    if (toast) {
        const hideToast = () => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 250);
        };
        if (toastClose) toastClose.addEventListener('click', hideToast);
        setTimeout(hideToast, 4500);
    }

    // 6. Login Page: Show/Hide Password & Loading State
    const togglePwdBtn = document.getElementById('toggle-password-btn');
    const pwdInput = document.getElementById('admin-password');
    if (togglePwdBtn && pwdInput) {
        togglePwdBtn.addEventListener('click', () => {
            const isHidden = pwdInput.type === 'password';
            pwdInput.type = isHidden ? 'text' : 'password';
            togglePwdBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    }

    const loginForm = document.getElementById('admin-login-form');
    const loginBtn = document.getElementById('admin-login-btn');
    const loginSpinner = document.getElementById('admin-login-spinner');
    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', () => {
            loginBtn.disabled = true;
            if (loginSpinner) loginSpinner.classList.remove('hidden');
        });
    }
});
