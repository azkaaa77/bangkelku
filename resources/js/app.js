const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function formatRupiah(value) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(value || 0));
}

function showToast(message, tone = 'default') {
    const host = document.getElementById('toast-host');
    if (!host) return;

    const toast = document.createElement('div');
    toast.setAttribute('role', 'status');
    toast.className =
        'pointer-events-auto flex items-center justify-between gap-4 rounded-[2px] border px-4 py-3 text-sm transition-all duration-200 ' +
        (tone === 'error'
            ? 'border-[#e60013] bg-[#141417] text-[#ffffff]'
            : 'border-[#951c21] bg-[#141417] text-[#ffffff]');

    const text = document.createElement('span');
    text.textContent = message;

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
    closeBtn.className = 'font-mono text-xs uppercase tracking-widest text-[#999999] hover:text-white px-2 py-1';
    closeBtn.textContent = 'Tutup';
    closeBtn.addEventListener('click', () => toast.remove());

    toast.append(text, closeBtn);
    host.appendChild(toast);

    setTimeout(() => {
        if (toast.isConnected) {
            toast.remove();
        }
    }, 4500);
}

function initStickyHeader() {
    const header = document.getElementById('site-header');
    if (!header) return;

    let lastY = window.scrollY;
    const onScroll = () => {
        const y = window.scrollY;
        if (y > 48) {
            header.classList.add('bg-[#0b0b0c]/90', 'backdrop-blur-md', 'border-b', 'border-[#222326]');
        } else {
            header.classList.remove('bg-[#0b0b0c]/90', 'backdrop-blur-md', 'border-b', 'border-[#222326]');
        }

        if (window.innerWidth < 768) {
            if (y > lastY && y > 120) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }
        } else {
            header.style.transform = 'translateY(0)';
        }
        lastY = y;
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initHeroParallax() {
    if (prefersReducedMotion()) return;
    const bg = document.getElementById('hero-bg-layer');
    const content = document.getElementById('hero-content-layer');
    if (!bg || !content) return;

    let ticking = false;
    const update = () => {
        const y = window.scrollY;
        const factor = window.innerWidth < 768 ? 0.5 : 1;
        if (y < window.innerHeight * 1.2) {
            bg.style.transform = `translate3d(0, ${Math.round(y * 0.14 * factor)}px, 0)`;
            content.style.transform = `translate3d(0, ${Math.round(y * -0.1 * factor)}px, 0)`;
        }
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        },
        { passive: true }
    );
}

function initRevealBlocks() {
    const blocks = document.querySelectorAll('.reveal-block');
    if (blocks.length === 0) return;

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        blocks.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );

    blocks.forEach((el) => observer.observe(el));
}

function initCarouselButtons() {
    document.querySelectorAll('[data-carousel-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-carousel-target');
            const dir = btn.getAttribute('data-carousel-dir') === 'prev' ? -1 : 1;
            const track = document.getElementById(targetId);
            if (!track) return;
            const step = Math.min(420, track.clientWidth * 0.8);
            track.scrollBy({ left: dir * step, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
        });
    });
}

function initModals() {
    const openers = document.querySelectorAll('[data-modal-open]');
    const closers = document.querySelectorAll('[data-modal-close]');
    let lastFocused = null;

    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        lastFocused = document.activeElement;
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');
        const focusTarget = modal.querySelector('input:not([type="hidden"]), select, textarea, button');
        if (focusTarget) focusTarget.focus();
    };

    const closeModal = (modal) => {
        if (!modal) return;
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('overflow-hidden');
        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
            lastFocused = null;
        }
    };

    openers.forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.getAttribute('data-modal-open')));
    });

    closers.forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.closest('[data-modal]')));
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        const openModals = document.querySelectorAll('[data-modal]:not(.hidden)');
        if (openModals.length === 0) return;

        if (e.key === 'Escape') {
            openModals.forEach((modal) => closeModal(modal));
            return;
        }

        if (e.key === 'Tab') {
            const activeModal = openModals[openModals.length - 1];
            const focusables = [...activeModal.querySelectorAll('a[href], button:not(:disabled), input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])')];
            if (focusables.length === 0) return;
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    window.__bengkelModal = { open: openModal, close: closeModal };
}

function initCart() {
    const cartPage = document.getElementById('cart-page');
    const itemsContainer = document.getElementById('cart-items-list');
    const totalEl = document.getElementById('cart-total-amount');
    const badgeEls = document.querySelectorAll('[data-cart-badge]');
    const checkoutForm = document.getElementById('cart-checkout-form');
    const guestNotice = document.getElementById('cart-guest-notice');

    const renderCart = (data) => {
        const items = data.items || [];
        badgeEls.forEach((el) => {
            el.textContent = String(data.count || 0);
            el.classList.toggle('hidden', (data.count || 0) === 0);
        });

        if (totalEl) {
            totalEl.textContent = formatRupiah(data.total || 0);
        }

        if (!itemsContainer) return;

        if (items.length === 0) {
            itemsContainer.innerHTML =
                '<div class="rounded-[2px] border border-[#222326] bg-[#111113] p-6 text-center text-sm text-[#9a9da1]">Keranjang Anda masih kosong. Pilih sparepart atau paket servis terlebih dahulu.</div>';
            if (checkoutForm) checkoutForm.classList.add('hidden');
            if (guestNotice) guestNotice.classList.add('hidden');
            return;
        }

        const isAuth = cartPage?.getAttribute('data-authenticated') === '1';
        if (checkoutForm) checkoutForm.classList.toggle('hidden', !isAuth);
        if (guestNotice) guestNotice.classList.toggle('hidden', isAuth);

        itemsContainer.innerHTML = items
            .map(
                (item) => `
            <div class="flex items-start justify-between gap-4 border-b border-[#222326] py-4">
                <div class="min-w-0 flex-1">
                    <p class="font-display text-lg uppercase tracking-wider text-[#ffffff] truncate">${escapeHtml(item.name)}</p>
                    <p class="font-mono text-[11px] uppercase tracking-wider text-[#9a9da1]">${escapeHtml(item.meta)}</p>
                    <p class="mt-1 font-mono text-sm tabular-nums text-[#d0d2d4]">${formatRupiah(item.subtotal)}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" data-cart-qty="${escapeHtml(item.key)}" data-qty="${item.quantity - 1}" aria-label="Kurangi jumlah" class="btn-icon-circle !w-9 !h-9 text-xs">-</button>
                    <span class="w-6 text-center font-mono text-xs tabular-nums text-white">${item.quantity}</span>
                    <button type="button" data-cart-qty="${escapeHtml(item.key)}" data-qty="${item.quantity + 1}" aria-label="Tambah jumlah" class="btn-icon-circle !w-9 !h-9 text-xs">+</button>
                </div>
            </div>
        `
            )
            .join('');

        itemsContainer.querySelectorAll('[data-cart-qty]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const key = btn.getAttribute('data-cart-qty');
                const qty = Number(btn.getAttribute('data-qty'));
                const res = await fetch('/cart/update', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: JSON.stringify({ key, quantity: qty }),
                });
                const payload = await res.json();
                if (!res.ok) {
                    showToast(payload.message || 'Gagal memperbarui keranjang.', 'error');
                    return;
                }
                renderCart(payload);
            });
        });
    };

    const loadCart = async () => {
        try {
            const res = await fetch('/cart', { headers: { Accept: 'application/json' } });
            if (res.ok) {
                renderCart(await res.json());
            }
        } catch {
            // Silent fallback
        }
    };

    document.addEventListener('click', async (e) => {
        const addBtn = e.target.closest('[data-add-cart]');
        if (!addBtn) return;

        const type = addBtn.getAttribute('data-item-type') || 'product';
        const id = Number(addBtn.getAttribute('data-item-id'));
        const originalText = addBtn.textContent;
        addBtn.disabled = true;

        try {
            const res = await fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify({ type, id, quantity: 1 }),
            });
            const payload = await res.json();
            if (!res.ok) {
                showToast(payload.message || 'Gagal menambahkan item.', 'error');
            } else {
                renderCart(payload);
                showToast(payload.message || 'Ditambahkan ke keranjang.');
            }
        } catch {
            showToast('Koneksi terganggu. Coba lagi.', 'error');
        } finally {
            addBtn.disabled = false;
            addBtn.textContent = originalText;
        }
    });

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = checkoutForm.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            const formData = new FormData(checkoutForm);
            try {
                const res = await fetch(checkoutForm.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                    },
                    body: formData,
                });
                const payload = await res.json();
                if (!res.ok) {
                    showToast(payload.message || 'Periksa kembali data pesanan Anda.', 'error');
                    if (submitBtn) submitBtn.disabled = false;
                    return;
                }
                window.location.href = payload.confirmation_url;
            } catch {
                showToast('Gagal memproses checkout.', 'error');
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    loadCart();
}

function initCatalogFilters() {
    const form = document.getElementById('catalog-filter-form');
    const grid = document.getElementById('catalog-grid-container');
    if (!form || !grid) return;

    const countEl = document.getElementById('catalog-total-count');
    const clearBtn = document.getElementById('catalog-clear-btn');
    const searchInput = form.querySelector('input[name="q"]');

    const fetchCatalog = async (pushHistory = true) => {
        const params = new URLSearchParams(new FormData(form));
        params.set('partial', '1');
        const cleanParams = new URLSearchParams(new FormData(form));
        for (const [k, v] of [...cleanParams.entries()]) {
            if (!v) cleanParams.delete(k);
        }

        const targetUrl = `${window.location.pathname}${cleanParams.toString() ? '?' + cleanParams.toString() : ''}`;
        if (pushHistory) {
            window.history.pushState({}, '', targetUrl);
        }

        if (clearBtn && searchInput) {
            clearBtn.classList.toggle('hidden', searchInput.value.trim() === '');
        }

        grid.classList.add('opacity-60');
        try {
            const res = await fetch(`${window.location.pathname}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (res.ok) {
                const payload = await res.json();
                grid.innerHTML = payload.html;
                if (countEl) countEl.textContent = String(payload.count ?? 0);
            }
        } catch {
            showToast('Gagal memuat katalog.', 'error');
        } finally {
            grid.classList.remove('opacity-60');
        }
    };

    let debounceTimer = null;
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fetchCatalog(true), 280);
        });
    }

    form.querySelectorAll('select').forEach((sel) => {
        sel.addEventListener('change', () => fetchCatalog(true));
    });

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchCatalog(true);
    });

    if (clearBtn && searchInput) {
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            fetchCatalog(true);
        });
    }

    window.addEventListener('popstate', () => {
        window.location.reload();
    });
}

function initProductQuickView() {
    const modal = document.getElementById('product-detail-modal');
    if (!modal) return;

    document.addEventListener('click', async (e) => {
        const trigger = e.target.closest('[data-product-detail]');
        if (!trigger) return;

        const slug = trigger.getAttribute('data-product-detail');
        if (!slug) return;

        try {
            const res = await fetch(`/products/${encodeURIComponent(slug)}`, {
                headers: { Accept: 'application/json' },
            });
            if (!res.ok) return;
            const p = await res.json();

            document.getElementById('pd-name').textContent = p.name;
            document.getElementById('pd-meta').textContent = [p.category, p.brand, p.sku].filter(Boolean).join(' · ');
            document.getElementById('pd-price').textContent = formatRupiah(p.price);
            document.getElementById('pd-stock').textContent = `Stok tersedia: ${p.stock} unit`;
            document.getElementById('pd-desc').textContent = p.description || 'Sparepart standar bengkel resmi dengan garansi keaslian.';

            const imgEl = document.getElementById('pd-image');
            const fallbackEl = document.getElementById('pd-image-fallback');
            if (p.image_url) {
                imgEl.src = p.image_url;
                imgEl.alt = p.name;
                imgEl.classList.remove('hidden');
                fallbackEl.classList.add('hidden');
            } else {
                imgEl.classList.add('hidden');
                fallbackEl.classList.remove('hidden');
            }

            const addBtn = document.getElementById('pd-add-btn');
            addBtn.setAttribute('data-item-id', String(p.id));
            addBtn.disabled = p.stock <= 0;

            window.__bengkelModal?.open('product-detail-modal');
        } catch {
            showToast('Gagal memuat detail produk.', 'error');
        }
    });
}

function initReviewForm() {
    const form = document.getElementById('review-submit-form');
    if (!form) return;
    const feedback = document.getElementById('review-form-feedback');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) btn.disabled = true;
        if (feedback) feedback.classList.add('hidden');

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: new FormData(form),
            });
            const payload = await res.json();
            if (!res.ok) {
                const msg = payload.message || 'Ulasan minimal 10 karakter.';
                if (feedback) {
                    feedback.textContent = msg;
                    feedback.classList.remove('hidden');
                }
                showToast(msg, 'error');
                if (btn) btn.disabled = false;
                return;
            }
            showToast(payload.message || 'Ulasan berhasil dikirim.');
            form.reset();
            window.__bengkelModal?.close(document.getElementById('review-modal'));
            setTimeout(() => window.location.reload(), 600);
        } catch {
            const msg = 'Gagal mengirim ulasan.';
            if (feedback) {
                feedback.textContent = msg;
                feedback.classList.remove('hidden');
            }
            showToast(msg, 'error');
            if (btn) btn.disabled = false;
        }
    });
}

function initCopyButtons() {
    document.querySelectorAll('[data-copy-target]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const target = document.getElementById(btn.getAttribute('data-copy-target'));
            if (!target) return;
            try {
                await navigator.clipboard.writeText(target.textContent || target.value || '');
                showToast('Teks disalin ke papan klip.');
            } catch {
                showToast('Gagal menyalin teks.', 'error');
            }
        });
    });
}

function initAdminDrawerAndModals() {
    const sidebar = document.getElementById('admin-mobile-sidebar');
    const openBtn = document.getElementById('admin-sidebar-open');
    const closeBtn = document.getElementById('admin-sidebar-close');

    if (sidebar && openBtn) {
        openBtn.addEventListener('click', () => {
            sidebar.classList.remove('hidden');
            openBtn.setAttribute('aria-expanded', 'true');
        });
    }
    if (sidebar && closeBtn) {
        closeBtn.addEventListener('click', () => {
            sidebar.classList.add('hidden');
            openBtn?.setAttribute('aria-expanded', 'false');
        });
    }

    document.querySelectorAll('[data-edit-trigger]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modalId = btn.getAttribute('data-edit-modal');
            const payload = JSON.parse(btn.getAttribute('data-edit-payload') || '{}');
            const modal = document.getElementById(modalId);
            if (!modal) return;

            const form = modal.querySelector('form');
            if (form && payload.action) {
                form.action = payload.action;
            }

            Object.entries(payload).forEach(([key, val]) => {
                if (key === 'action' || key === 'image_url' || key === 'photo_url') return;
                const field = modal.querySelector(`[name="${key}"]`);
                if (!field) return;
                if (field.type === 'checkbox') {
                    field.checked = Boolean(val);
                } else {
                    field.value = val ?? '';
                }
            });

            const preview = modal.querySelector('[data-current-image]');
            const previewWrap = modal.querySelector('[data-current-image-wrap]');
            const currentUrl = payload.image_url || payload.photo_url;
            if (preview && previewWrap) {
                if (currentUrl) {
                    preview.src = currentUrl;
                    previewWrap.classList.remove('hidden');
                } else {
                    previewWrap.classList.add('hidden');
                }
            }

            modal.querySelectorAll('[data-dropzone]').forEach((dz) => {
                const input = dz.querySelector('[data-dropzone-input]');
                const newPreviewWrap = dz.querySelector('[data-dropzone-preview-wrap]');
                const placeholder = dz.querySelector('[data-dropzone-placeholder]');
                const removeBox = dz.querySelector('[data-dropzone-remove]');
                if (input) input.value = '';
                if (removeBox) removeBox.checked = false;
                if (newPreviewWrap) newPreviewWrap.classList.add('hidden');
                if (placeholder) placeholder.classList.remove('hidden');
            });

            window.__bengkelModal?.open(modalId);
        });
    });

    document.querySelectorAll('[data-dropzone]').forEach((dz) => {
        const area = dz.querySelector('[data-dropzone-area]');
        const input = dz.querySelector('[data-dropzone-input]');
        const previewWrap = dz.querySelector('[data-dropzone-preview-wrap]');
        const previewImg = dz.querySelector('[data-dropzone-preview]');
        const filenameEl = dz.querySelector('[data-dropzone-filename]');
        const placeholder = dz.querySelector('[data-dropzone-placeholder]');
        const clearBtn = dz.querySelector('[data-dropzone-clear]');
        if (!area || !input) return;

        const showPreview = (file) => {
            if (!file) return;
            const url = URL.createObjectURL(file);
            if (previewImg) previewImg.src = url;
            if (filenameEl) filenameEl.textContent = file.name;
            if (previewWrap) previewWrap.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        };

        area.addEventListener('click', (e) => {
            if (e.target.closest('[data-dropzone-clear]')) return;
            input.click();
        });

        area.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                input.click();
            }
        });

        input.addEventListener('change', () => {
            if (input.files && input.files[0]) {
                showPreview(input.files[0]);
            }
        });

        area.addEventListener('dragover', (e) => {
            e.preventDefault();
            area.classList.add('border-primary', 'bg-dark-red/10');
        });

        area.addEventListener('dragleave', () => {
            area.classList.remove('border-primary', 'bg-dark-red/10');
        });

        area.addEventListener('drop', (e) => {
            e.preventDefault();
            area.classList.remove('border-primary', 'bg-dark-red/10');
            if (e.dataTransfer?.files?.length) {
                input.files = e.dataTransfer.files;
                showPreview(e.dataTransfer.files[0]);
            }
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                input.value = '';
                if (previewWrap) previewWrap.classList.add('hidden');
                if (placeholder) placeholder.classList.remove('hidden');
                input.click();
            });
        }
    });

    const confirmModal = document.getElementById('admin-confirm-modal');
    const confirmMsg = document.getElementById('admin-confirm-message');
    const confirmAccept = document.getElementById('admin-confirm-accept');
    let pendingConfirmForm = null;

    if (confirmAccept && confirmModal) {
        confirmAccept.addEventListener('click', () => {
            if (!pendingConfirmForm) return;
            const formToSubmit = pendingConfirmForm;
            pendingConfirmForm = null;
            window.__bengkelModal?.close(confirmModal);
            formToSubmit.submit();
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const msg = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
            if (confirmModal && confirmMsg) {
                e.preventDefault();
                pendingConfirmForm = form;
                confirmMsg.textContent = msg;
                window.__bengkelModal?.open('admin-confirm-modal');
                return;
            }
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });
}

function escapeHtml(str) {
    return String(str ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

document.addEventListener('DOMContentLoaded', () => {
    initStickyHeader();
    initHeroParallax();
    initRevealBlocks();
    initCarouselButtons();
    initModals();
    initCart();
    initCatalogFilters();
    initProductQuickView();
    initReviewForm();
    initCopyButtons();
    initAdminDrawerAndModals();
});
