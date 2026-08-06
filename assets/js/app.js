/**
 * ============================================
 *  D-OSIS - JavaScript Utama
 * ============================================
 */

(function () {
    'use strict';

    // ===== Toast Notification =====
    function dosisToast(type, message) {
        const map = {
            success: { icon: 'success', title: 'Berhasil!' },
            error: { icon: 'error', title: 'Gagal!' },
            info: { icon: 'info', title: 'Info' },
            warning: { icon: 'warning', title: 'Perhatian!' }
        };
        const cfg = map[type] || map.info;
        Swal.fire({
            icon: cfg.icon,
            title: cfg.title,
            text: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    }
    window.dosisToast = dosisToast;

    // ===== Sidebar Collapse =====
    const body = document.body;
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function applySidebarState(collapsed) {
        if (window.innerWidth >= 1024) {
            if (collapsed) {
                sidebar.classList.add('lg:-translate-x-[13.5rem]');
                sidebar.classList.remove('lg:translate-x-0');
                document.getElementById('mainContent').classList.add('lg:pl-0');
                const labels = document.querySelectorAll('.sidebar-label');
                labels.forEach(l => l.classList.add('lg:hidden'));
            } else {
                sidebar.classList.remove('lg:-translate-x-[13.5rem]');
                sidebar.classList.add('lg:translate-x-0');
                document.getElementById('mainContent').classList.remove('lg:pl-0');
                const labels = document.querySelectorAll('.sidebar-label');
                labels.forEach(l => l.classList.remove('lg:hidden'));
            }
        } else {
            sidebar.classList.remove('lg:translate-x-0');
        }
    }

    function toggleSidebar() {
        if (window.innerWidth >= 1024) {
            const collapsed = sidebar.classList.contains('lg:-translate-x-[13.5rem]');
            localStorage.setItem('dosis_sidebar', collapsed ? '0' : '1');
            applySidebarState(!collapsed);
        } else {
            const isOpen = !sidebar.classList.contains('lg:translate-x-0') && sidebar.classList.contains('-translate-x-full') === false;
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    }

    if (sidebar) {
        const saved = localStorage.getItem('dosis_sidebar');
        applySidebarState(saved === '1');
    }
    window.toggleSidebar = toggleSidebar;

    // ===== Dropdown =====
    function toggleDropdown(id) {
        const el = document.getElementById(id);
        if (el) {
            const isHidden = el.classList.contains('hidden');
            document.querySelectorAll('.dropdown-open').forEach(d => d.classList.add('hidden'));
            el.classList.remove('hidden');
            el.classList.add('dropdown-open');
            if (!isHidden) {
                el.classList.add('hidden');
                el.classList.remove('dropdown-open');
            }
        }
    }
    window.toggleDropdown = toggleDropdown;

    // Close dropdowns & mobile sidebar when clicking outside
    document.addEventListener('click', function (e) {
        document.querySelectorAll('.dropdown-open').forEach(d => {
            if (!d.contains(e.target) && !e.target.closest('[onclick*="toggleDropdown"]')) {
                d.classList.add('hidden');
                d.classList.remove('dropdown-open');
            }
        });
    });

    // ===== Konfirmasi Hapus (SweetAlert2) =====
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (form.dataset.confirm !== undefined) {
            e.preventDefault();
            const message = form.dataset.confirm || 'Data akan dihapus secara permanen. Lanjutkan?';
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.dataset.confirm = undefined;
                    form.submit();
                }
            });
        }
    });

    // ===== Mobile Sidebar Overlay =====
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });
    }

    // ===== Konfirmasi aksi generik (data-action-form) =====
    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-confirm-action]');
        if (trigger) {
            e.preventDefault();
            const target = document.querySelector(trigger.dataset.target);
            if (!target) return;
            Swal.fire({
                title: trigger.dataset.title || 'Konfirmasi',
                text: trigger.dataset.text || 'Lanjutkan aksi ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#DC2626',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) target.submit();
            });
        }
    });

    // ===== Autocomplete nomor surat otomatis =====
    window.generateSurat = function (inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const form = input.closest('form');
        const tanggalInput = form ? form.querySelector('input[name="tanggal"]') : null;
        const tanggal = tanggalInput && tanggalInput.value ? tanggalInput.value : new Date().toISOString().slice(0, 10);
        const params = new URLSearchParams({ tanggal });
        const jenisInput = form ? form.querySelector('select[name="jenis"]') : null;
        if (jenisInput && jenisInput.value) params.set('jenis', jenisInput.value);
        const sep = input.dataset.url.includes('?') ? '&' : '?';
        fetch(input.dataset.url + sep + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                if (data.success) input.value = data.nomor;
            })
            .catch(() => {});
    };

    // ===== Preview gambar sebelum upload =====
    window.previewImage = function (input, targetId) {
        const target = document.getElementById(targetId);
        if (!target || !input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            target.src = e.target.result;
            target.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    };

    // ===== Halaman aktif lucide (ikon dinamis) =====
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            // Re-render icons setelah konten dinamis
            const observer = new MutationObserver(() => window.lucide && window.lucide.createIcons());
            observer.observe(document.body, { childList: true, subtree: true });
        }
    });
})();
