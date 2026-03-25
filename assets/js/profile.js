/**
 * Profile page interactions:
 * - tab switching
 * - upload photo modal + preview
 * - change password modal
 * - tab persistence via URL params
 */

function switchTab(tabName) {
    const tabs = document.querySelectorAll('[data-tab-switch]');
    const contents = document.querySelectorAll('.tab-content');

    contents.forEach((content) => {
        content.classList.add('hidden');
    });

    tabs.forEach((tab) => {
        tab.classList.remove('is-active');
        tab.setAttribute('aria-selected', 'false');
    });

    const selectedContent = document.getElementById('content-' + tabName);
    const activeTab = document.getElementById('tab-' + tabName);

    if (selectedContent) {
        selectedContent.classList.remove('hidden');
    }

    if (activeTab) {
        activeTab.classList.add('is-active');
        activeTab.setAttribute('aria-selected', 'true');
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const modalUploadFoto = document.getElementById('modalUploadFoto');
    const avatarContainer = document.getElementById('avatarContainer');
    const closeModalFoto = document.getElementById('closeModalFoto');
    const cancelUploadFoto = document.getElementById('cancelUploadFoto');
    const fotoProfilInput = document.getElementById('fotoProfil');
    let previewImage = document.getElementById('previewImage');
    const previewIcon = document.getElementById('previewIcon');
    const previewContainer = document.getElementById('previewContainer');

    const modalChangePassword = document.getElementById('modalChangePassword');
    const btnChangePassword = document.getElementById('btn-change-password');
    const closeModalChangePassword = document.getElementById('closeModalChangePassword');
    const cancelChangePassword = document.getElementById('cancelChangePassword');
    const formChangePassword = document.getElementById('formChangePassword');

    const setUploadModalOpen = (isOpen) => {
        if (!modalUploadFoto) {
            return;
        }

        modalUploadFoto.style.display = isOpen ? 'flex' : 'none';
    };

    const setChangePasswordModalOpen = (isOpen) => {
        if (!modalChangePassword) {
            return;
        }

        modalChangePassword.classList.toggle('hidden', !isOpen);
        modalChangePassword.classList.toggle('flex', isOpen);
    };

    const resetChangePasswordForm = () => {
        const oldPassword = document.getElementById('oldPassword');
        const newPassword = document.getElementById('newPasswordProfile');
        const confirmPassword = document.getElementById('confirmPasswordProfile');

        if (oldPassword) {
            oldPassword.value = '';
        }

        if (newPassword) {
            newPassword.value = '';
        }

        if (confirmPassword) {
            confirmPassword.value = '';
        }
    };

    document.querySelectorAll('[data-tab-switch]').forEach((button) => {
        button.addEventListener('click', () => {
            switchTab(button.getAttribute('data-tab-name'));
        });
    });

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('pg_history')) {
        switchTab('history');
    } else if (urlParams.has('pg_pelanggaran')) {
        switchTab('pelanggaran');
    } else {
        switchTab('booking');
    }

    if (avatarContainer) {
        avatarContainer.addEventListener('click', () => setUploadModalOpen(true));
    }

    if (closeModalFoto) {
        closeModalFoto.addEventListener('click', () => setUploadModalOpen(false));
    }

    if (cancelUploadFoto) {
        cancelUploadFoto.addEventListener('click', () => setUploadModalOpen(false));
    }

    if (modalUploadFoto) {
        modalUploadFoto.addEventListener('click', (event) => {
            if (event.target === modalUploadFoto) {
                setUploadModalOpen(false);
            }
        });
    }

    if (fotoProfilInput) {
        fotoProfilInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = (loadEvent) => {
                if (previewIcon) {
                    previewIcon.remove();
                }

                if (!previewImage) {
                    previewImage = document.createElement('img');
                    previewImage.id = 'previewImage';
                    previewImage.className = 'w-full h-full object-cover';
                    previewContainer.appendChild(previewImage);
                }

                previewImage.src = loadEvent.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    if (btnChangePassword) {
        btnChangePassword.addEventListener('click', () => {
            resetChangePasswordForm();
            setChangePasswordModalOpen(true);
        });
    }

    if (closeModalChangePassword) {
        closeModalChangePassword.addEventListener('click', () => setChangePasswordModalOpen(false));
    }

    if (cancelChangePassword) {
        cancelChangePassword.addEventListener('click', () => setChangePasswordModalOpen(false));
    }

    if (modalChangePassword) {
        modalChangePassword.addEventListener('click', (event) => {
            if (event.target === modalChangePassword) {
                setChangePasswordModalOpen(false);
            }
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        setUploadModalOpen(false);
        setChangePasswordModalOpen(false);
    });

    if (formChangePassword) {
        formChangePassword.addEventListener('submit', (event) => {
            const oldPassword = document.getElementById('oldPassword').value;
            const newPassword = document.getElementById('newPasswordProfile').value;
            const confirmPassword = document.getElementById('confirmPasswordProfile').value;

            if (newPassword.length < 8) {
                event.preventDefault();
                alert('Password baru minimal 8 karakter');
                return;
            }

            if (newPassword !== confirmPassword) {
                event.preventDefault();
                alert('Password baru dan konfirmasi password tidak cocok');
                return;
            }

            if (oldPassword === newPassword) {
                event.preventDefault();
                alert('Password baru tidak boleh sama dengan password lama');
            }
        });
    }
});
