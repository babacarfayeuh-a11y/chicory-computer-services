document.addEventListener('DOMContentLoaded', () => {
    // Menu mobile
    const mobileToggle = document.getElementById('mobileNavToggle');
    const navLinks = document.getElementById('mainNavLinks');
    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    // Menu déroulant notifications
    const notifToggle = document.getElementById('notifBellToggle');
    const notifDropdown = document.getElementById('notifDropdown');
    if (notifToggle && notifDropdown) {
        notifToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            notifDropdown.classList.toggle('open');
        });

        document.addEventListener('click', (e) => {
            if (!notifDropdown.contains(e.target) && !notifToggle.contains(e.target)) {
                notifDropdown.classList.remove('open');
            }
        });
    }

    // Commande produit : choix Adresse de livraison vs Récupérer sur place + calcul total
    const deliverySelect = document.getElementById('delivery_mode');
    const deliveryAddressWrap = document.getElementById('deliveryAddressWrap');
    const deliveryAddressInput = document.getElementById('delivery_address');

    function syncDeliveryVisibility() {
        if (!deliverySelect || !deliveryAddressWrap) return;
        const isHome = deliverySelect.value === 'livraison';
        deliveryAddressWrap.style.display = isHome ? 'block' : 'none';
        if (deliveryAddressInput) {
            deliveryAddressInput.required = isHome;
        }
    }

    if (deliverySelect) {
        syncDeliveryVisibility();
        deliverySelect.addEventListener('change', syncDeliveryVisibility);
    }

    const quantityInput = document.getElementById('order_quantity');
    const unitPriceEl = document.getElementById('orderUnitPrice');
    const totalPriceEl = document.getElementById('orderTotalDisplay');
    if (quantityInput && unitPriceEl && totalPriceEl) {
        const unitPrice = parseFloat(unitPriceEl.dataset.price || '0');
        const updateTotal = () => {
            const qty = Math.max(1, parseInt(quantityInput.value || '1', 10));
            const total = unitPrice * qty;
            totalPriceEl.textContent = new Intl.NumberFormat('fr-FR').format(total) + ' FCFA';
        };
        quantityInput.addEventListener('input', updateTotal);
        updateTotal();
    }

    // Prévisualisation photo de facture (réclamation garantie)
    const invoiceInput = document.getElementById('invoice_photo');
    const invoicePreview = document.getElementById('invoicePreview');
    if (invoiceInput && invoicePreview) {
        invoiceInput.addEventListener('change', () => {
            const file = invoiceInput.files?.[0];
            if (!file) {
                invoicePreview.innerHTML = '';
                return;
            }
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    invoicePreview.innerHTML = `<img src="${ev.target.result}" alt="Aperçu facture" style="max-height:220px;border-radius:10px;border:1px solid #cbd5e1;margin-top:10px;">`;
                };
                reader.readAsDataURL(file);
            } else {
                invoicePreview.innerHTML = `<div class="alert alert-info" style="margin-top:10px;">Fichier sélectionné : ${file.name}</div>`;
            }
        });
    }

    // Modales génériques (édition produit, aperçu facture)
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.modalOpen);
            if (target) target.classList.add('open');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.modal-backdrop');
            if (modal) modal.classList.remove('open');
        });
    });

    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) backdrop.classList.remove('open');
        });
    });

    // Enregistrement Service Worker PWA (Android & iOS)
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    }

    // Bannière d'installation Android & iOS
    const installBanner = document.getElementById('pwaInstallBanner');
    const installBtn = document.getElementById('pwaInstallBtn');
    const dismissBtn = document.getElementById('pwaDismissBtn');
    const installText = document.getElementById('pwaInstallText');
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);
    let deferredPrompt = null;

    if (!isStandalone && installBanner && !localStorage.getItem('ccs_pwa_dismissed')) {
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            installBanner.hidden = false;
        });

        if (isIos) {
            if (installText) {
                installText.textContent = 'Appuyez sur Partager (⬆️) puis « Sur l\'écran d\'accueil »';
            }
            if (installBtn) {
                installBtn.style.display = 'none';
            }
            installBanner.hidden = false;
        }
    }

    if (installBtn) {
        installBtn.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            if (installBanner) installBanner.hidden = true;
        });
    }

    if (dismissBtn && installBanner) {
        dismissBtn.addEventListener('click', () => {
            installBanner.hidden = true;
            localStorage.setItem('ccs_pwa_dismissed', '1');
        });
    }
});
