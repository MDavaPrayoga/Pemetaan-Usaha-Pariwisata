import './bootstrap';

// Mengimpor pustaka Leaflet dan menempelkannya ke objek global window agar dapat diakses di view
import L from 'leaflet';
window.L = L;

import './kepadatan-lokasi';

/**
 * Helper bersama untuk pencarian & filter tabel otomatis (AJAX tanpa reload halaman).
 */
window.initLiveTableFilter = function ({ formId, containerId, inputId = 'cari', dropdownIds = [], resetId = 'btn-reset-filter', baseUrl }) {
    const form = document.getElementById(formId);
    const container = document.getElementById(containerId);
    if (!form || !container) return;

    const searchInput = document.getElementById(inputId);
    const resetBtn = document.getElementById(resetId);
    const dropdowns = dropdownIds.map((id) => document.getElementById(id)).filter(Boolean);

    let debounceTimer = null;
    let activeController = null;

    function buildTargetUrl(customUrl = null) {
        if (customUrl) return customUrl;
        const url = new URL(baseUrl || form.getAttribute('action') || window.location.href, window.location.origin);
        if (searchInput && searchInput.value.trim() !== '') {
            url.searchParams.set(searchInput.name || 'cari', searchInput.value.trim());
        }
        for (const el of dropdowns) {
            if (el.value !== '') {
                url.searchParams.set(el.name || el.id, el.value);
            }
        }
        return url.toString();
    }

    async function fetchAndSwap(targetUrl) {
        if (activeController) activeController.abort();
        activeController = new AbortController();

        container.classList.add('opacity-60', 'transition-opacity');

        try {
            const response = await fetch(targetUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeController.signal,
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const html = await response.text();
            const parsedDoc = new DOMParser().parseFromString(html, 'text/html');
            const updatedContainer = parsedDoc.getElementById(containerId);

            if (updatedContainer) {
                container.innerHTML = updatedContainer.innerHTML;
                window.history.replaceState({}, '', targetUrl);
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('Gagal memuat filter tabel:', err);
            }
        } finally {
            container.classList.remove('opacity-60');
        }
    }

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        clearTimeout(debounceTimer);
        fetchAndSwap(buildTargetUrl());
    });

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetchAndSwap(buildTargetUrl());
            }, 300);
        });
    }

    for (const el of dropdowns) {
        el.addEventListener('change', () => {
            clearTimeout(debounceTimer);
            fetchAndSwap(buildTargetUrl());
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clearTimeout(debounceTimer);
            if (searchInput) searchInput.value = '';
            for (const el of dropdowns) el.value = '';
            fetchAndSwap(baseUrl || resetBtn.getAttribute('href') || window.location.pathname);
        });
    }

    container.addEventListener('click', (e) => {
        const pageLink = e.target.closest('nav a[href], a[data-live-reset="true"]');
        if (!pageLink) return;
        e.preventDefault();
        if (pageLink.dataset.liveReset === 'true') {
            if (searchInput) searchInput.value = '';
            for (const el of dropdowns) el.value = '';
        }
        fetchAndSwap(pageLink.href);
    });
};
