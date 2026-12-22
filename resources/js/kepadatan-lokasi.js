const EARTH_RADIUS_METERS = 6371000;

export function hitungJarakMeter(lat1, lng1, lat2, lng2) {
    const toRad = (deg) => (deg * Math.PI) / 180;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const rLat1 = toRad(lat1);
    const rLat2 = toRad(lat2);

    const a =
        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(rLat1) * Math.cos(rLat2) * Math.sin(dLng / 2) * Math.sin(dLng / 2);

    return EARTH_RADIUS_METERS * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
}

function formatJarak(meter) {
    if (meter < 1000) {
        return `${Math.round(meter)} m`;
    }
    return `${(meter / 1000).toFixed(2).replace('.', ',')} km`;
}

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function titikDalamPoligon(lat, lng, polygonPoints) {
    if (!Array.isArray(polygonPoints) || polygonPoints.length < 3) return false;
    let inside = false;
    for (let i = 0, j = polygonPoints.length - 1; i < polygonPoints.length; j = i++) {
        const xi = Number(polygonPoints[i][0]);
        const yi = Number(polygonPoints[i][1]);
        const xj = Number(polygonPoints[j][0]);
        const yj = Number(polygonPoints[j][1]);

        const intersect = yi > lng !== yj > lng && lat < ((xj - xi) * (lng - yi)) / (yj - yi) + xi;
        if (intersect) inside = !inside;
    }
    return inside;
}

function klasifikasiKepadatan(totalTitik, radiusMeter) {
    const radiusKm = Math.max(radiusMeter, 50) / 1000;
    const luasKm2 = Math.PI * radiusKm * radiusKm;
    const kepadatanPerKm2 = luasKm2 > 0 ? totalTitik / luasKm2 : 0;

    if (totalTitik === 0) {
        return {
            label: 'Kosong',
            badgeClass: 'bg-slate-100 text-slate-700 border-slate-300',
            perKm2: 0,
        };
    }
    if (kepadatanPerKm2 >= 38 || totalTitik >= 30) {
        return {
            label: 'Sangat Padat',
            badgeClass: 'bg-rose-50 text-rose-800 border-rose-200',
            perKm2: Math.round(kepadatanPerKm2),
        };
    }
    if (kepadatanPerKm2 >= 18 || totalTitik >= 15) {
        return {
            label: 'Padat',
            badgeClass: 'bg-amber-50 text-amber-800 border-amber-200',
            perKm2: Math.round(kepadatanPerKm2),
        };
    }
    if (kepadatanPerKm2 >= 6 || totalTitik >= 5) {
        return {
            label: 'Sedang',
            badgeClass: 'bg-sky-50 text-sky-800 border-sky-200',
            perKm2: Math.round(kepadatanPerKm2),
        };
    }
    return {
        label: 'Rendah',
        badgeClass: 'bg-emerald-50 text-emerald-800 border-emerald-200',
        perKm2: Math.round(kepadatanPerKm2),
    };
}

function dalamBatasPalembang(lat, lng) {
    return lat >= -3.15 && lat <= -2.85 && lng >= 104.60 && lng <= 104.92;
}

function buatIkonLokasiPengguna() {
    return window.L.divIcon({
        className: 'user-location-pin',
        html: `
            <div style="position:relative;width:22px;height:22px;display:flex;align-items:center;justify-content:center;">
                <span style="position:absolute;inset:0;border-radius:9999px;background:rgba(37,99,235,0.28);border:1.5px solid rgba(37,99,235,0.65);"></span>
                <span style="width:11px;height:11px;border-radius:9999px;background:#1d4ed8;border:2px solid #ffffff;box-shadow:0 1px 4px rgba(0,0,0,0.4);"></span>
            </div>
        `,
        iconSize: [22, 22],
        iconAnchor: [11, 11],
    });
}

function renderKerangkaPanel(panelEl, defaultRadius) {
    panelEl.innerHTML = `
        <div class="p-3 bg-white border-b border-slate-200 flex items-center justify-between gap-2 shrink-0">
            <div class="flex items-center space-x-2 min-w-0">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 shrink-0"></span>
                <div class="min-w-0">
                    <h3 class="text-xs font-bold text-slate-900 truncate">Kepadatan Lokasi Saat Ini</h3>
                    <p id="lokasi-status-sumber" class="text-[10px] text-slate-500 truncate">Menunggu penentuan lokasi...</p>
                </div>
            </div>
            <button type="button" id="lokasi-btn-tutup" title="Tutup & bersihkan titik"
                    class="p-1 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-3 space-y-2.5 overflow-y-auto custom-scrollbar text-xs">
            <div class="grid grid-cols-2 gap-1.5">
                <button type="button" id="lokasi-btn-gps"
                        class="inline-flex items-center justify-center space-x-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-blue-600 hover:bg-blue-700 text-white transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8a4 4 0 100 8 4 4 0 000-8zm0-5v2m0 14v2m9-9h-2M5 12H3" />
                    </svg>
                    <span>Deteksi GPS</span>
                </button>
                <button type="button" id="lokasi-btn-pilih-peta"
                        class="inline-flex items-center justify-center space-x-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 transition cursor-pointer">
                    <svg class="w-3.5 h-3.5 text-ampera-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Pilih di Peta</span>
                </button>
            </div>

            <div id="lokasi-peringatan" class="hidden p-2 rounded-lg bg-amber-50 border border-amber-200 text-[10.5px] text-amber-800 leading-snug"></div>

            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <label for="lokasi-input-radius" class="text-[11px] font-bold text-slate-700">Radius Pantau:</label>
                    <div class="flex items-center space-x-1">
                        <input id="lokasi-input-radius" type="number" min="50" max="5000" step="50" value="${defaultRadius}"
                               class="w-16 px-1.5 py-0.5 text-right font-mono font-bold text-xs text-ampera-800 bg-white border border-slate-300 rounded outline-none focus:border-ampera-800">
                        <span class="text-[10.5px] font-semibold text-slate-500">m</span>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" class="lokasi-preset-radius px-2 py-0.5 rounded text-[10px] font-mono font-semibold border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer" data-radius="250">250m</button>
                    <button type="button" class="lokasi-preset-radius px-2 py-0.5 rounded text-[10px] font-mono font-semibold border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer" data-radius="500">500m</button>
                    <button type="button" class="lokasi-preset-radius px-2 py-0.5 rounded text-[10px] font-mono font-semibold border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 cursor-pointer" data-radius="1000">1 km</button>
                </div>
            </div>

            <div id="lokasi-hasil-konten" class="space-y-2.5">
                <p class="text-[11px] text-slate-500 text-center py-2">
                    Klik <strong>Deteksi GPS</strong> atau pilih langsung titik di peta untuk melihat kepadatan usaha sekitar.
                </p>
            </div>
        </div>
    `;
}

export function createKepadatanLokasiController(options) {
    const {
        buttonId,
        panelId,
        getMap,
        getAllMaps,
        getPoints,
        getClusters,
        onSelectPoint,
        onBeforeOpen,
        defaultRadius = 500,
    } = options;

    const btnTrigger = document.getElementById(buttonId);
    const panelEl = document.getElementById(panelId);
    if (!btnTrigger || !panelEl) return null;

    renderKerangkaPanel(panelEl, defaultRadius);

    const statusSumberEl = panelEl.querySelector('#lokasi-status-sumber');
    const peringatanEl = panelEl.querySelector('#lokasi-peringatan');
    const hasilEl = panelEl.querySelector('#lokasi-hasil-konten');
    const inputRadiusEl = panelEl.querySelector('#lokasi-input-radius');
    const btnGps = panelEl.querySelector('#lokasi-btn-gps');
    const btnPilihPeta = panelEl.querySelector('#lokasi-btn-pilih-peta');
    const btnTutup = panelEl.querySelector('#lokasi-btn-tutup');

    let state = {
        lat: null,
        lng: null,
        radius: defaultRadius,
        modePilihPeta: false,
        sumberLabel: '',
        marker: null,
        circle: null,
        mapAttachedTo: null,
        boundClickMaps: new WeakSet(),
    };

    function getNormalizedRadius() {
        const raw = String(inputRadiusEl.value ?? '').trim();
        const parsed = raw === '' ? NaN : Math.round(Number(raw));
        const valid = Number.isFinite(parsed) ? Math.min(5000, Math.max(50, parsed)) : defaultRadius;
        inputRadiusEl.value = String(valid);
        state.radius = valid;
        updatePresetHighlight();
        return valid;
    }

    function updatePresetHighlight() {
        panelEl.querySelectorAll('.lokasi-preset-radius').forEach((btn) => {
            const val = Number(btn.dataset.radius);
            if (val === state.radius) {
                btn.classList.add('bg-ampera-50', 'border-ampera-200', 'text-ampera-800');
                btn.classList.remove('bg-white', 'border-slate-200', 'text-slate-700');
            } else {
                btn.classList.remove('bg-ampera-50', 'border-ampera-200', 'text-ampera-800');
                btn.classList.add('bg-white', 'border-slate-200', 'text-slate-700');
            }
        });
    }

    function setPeringatan(pesan) {
        if (!pesan) {
            peringatanEl.classList.add('hidden');
            peringatanEl.textContent = '';
            return;
        }
        peringatanEl.textContent = pesan;
        peringatanEl.classList.remove('hidden');
    }

    function setModePilihPeta(aktif) {
        state.modePilihPeta = aktif;
        if (aktif) {
            btnPilihPeta.classList.add('bg-ampera-800', 'text-white', 'border-ampera-800');
            btnPilihPeta.classList.remove('bg-white', 'text-slate-700', 'border-slate-300');
        } else {
            btnPilihPeta.classList.remove('bg-ampera-800', 'text-white', 'border-ampera-800');
            btnPilihPeta.classList.add('bg-white', 'text-slate-700', 'border-slate-300');
        }

        const maps = typeof getAllMaps === 'function' ? getAllMaps() : [getMap()];
        maps.forEach((m) => {
            if (!m) return;
            bindMapClick(m);
            const container = m.getContainer();
            if (container) {
                container.style.cursor = aktif ? 'crosshair' : '';
            }
        });
    }

    function bindMapClick(mapInstance) {
        if (!mapInstance || state.boundClickMaps.has(mapInstance)) return;
        state.boundClickMaps.add(mapInstance);
        mapInstance.on('click', (e) => {
            if (!state.modePilihPeta) return;
            setModePilihPeta(false);
            setPeringatan('');
            tetapkanLokasi(e.latlng.lat, e.latlng.lng, 'Titik dipilih manual di peta', false);
        });
    }

    function bersihkanLayer() {
        if (state.mapAttachedTo) {
            if (state.marker) state.mapAttachedTo.removeLayer(state.marker);
            if (state.circle) state.mapAttachedTo.removeLayer(state.circle);
        }
        state.marker = null;
        state.circle = null;
        state.mapAttachedTo = null;
    }

    function gambarOverlayDiPeta(fitMap) {
        const activeMap = typeof getMap === 'function' ? getMap() : null;
        if (!activeMap || state.lat === null || state.lng === null) return;

        bersihkanLayer();

        state.circle = window.L.circle([state.lat, state.lng], {
            radius: state.radius,
            color: '#1D4ED8',
            weight: 2,
            opacity: 0.85,
            fillColor: '#3B82F6',
            fillOpacity: 0.12,
            dashArray: '5, 5',
        }).addTo(activeMap);

        state.marker = window.L.marker([state.lat, state.lng], {
            icon: buatIkonLokasiPengguna(),
            draggable: true,
            zIndexOffset: 1500,
        }).addTo(activeMap);

        state.marker.bindTooltip('Posisi Anda (geser pin untuk pindah titik)', {
            direction: 'top',
            offset: [0, -10],
        });

        state.marker.on('dragend', (ev) => {
            const pos = ev.target.getLatLng();
            setPeringatan('');
            tetapkanLokasi(pos.lat, pos.lng, 'Pin digeser manual di peta', false);
        });

        state.mapAttachedTo = activeMap;

        if (fitMap && state.circle) {
            try {
                activeMap.fitBounds(state.circle.getBounds(), { padding: [40, 40], maxZoom: 16 });
            } catch {
                activeMap.flyTo([state.lat, state.lng], 15);
            }
        }
    }

    function cariSentraAktif(lat, lng, clusters) {
        if (!clusters) return null;
        const clusterList = Array.isArray(clusters) ? clusters : Object.values(clusters);
        for (const c of clusterList) {
            if (titikDalamPoligon(lat, lng, c.convex_hull)) {
                return c;
            }
        }
        return null;
    }

    function hitungDanRenderLaporan() {
        if (state.lat === null || state.lng === null) return;

        const points = typeof getPoints === 'function' ? getPoints() : [];
        const clusters = typeof getClusters === 'function' ? getClusters() : null;

        const dalamRadius = [];
        let terdekatKeseluruhan = null;

        for (const p of points) {
            const pLat = Number(p.latitude);
            const pLng = Number(p.longitude);
            if (!Number.isFinite(pLat) || !Number.isFinite(pLng)) continue;

            const jarak = hitungJarakMeter(state.lat, state.lng, pLat, pLng);
            if (!terdekatKeseluruhan || jarak < terdekatKeseluruhan.jarak) {
                terdekatKeseluruhan = { ...p, jarak };
            }
            if (jarak <= state.radius) {
                dalamRadius.push({ ...p, jarak });
            }
        }

        dalamRadius.sort((a, b) => a.jarak - b.jarak);

        const total = dalamRadius.length;
        const totalBuka = dalamRadius.filter((p) => (p.status_operasional || 'Buka') === 'Buka').length;
        const totalSementara = dalamRadius.filter((p) => p.status_operasional === 'Tutup Sementara').length;
        const totalPermanen = dalamRadius.filter((p) => p.status_operasional === 'Tutup Permanen').length;

        const sektorCounts = {};
        const kecCounts = {};
        for (const p of dalamRadius) {
            const sektor = p.judul_kbli || '-';
            const kec = p.nama_kecamatan || '-';
            sektorCounts[sektor] = (sektorCounts[sektor] || 0) + 1;
            if (kec !== '-') {
                kecCounts[kec] = (kecCounts[kec] || 0) + 1;
            }
        }

        const topSektor = Object.entries(sektorCounts)
            .sort((a, b) => b[1] - a[1])
            .slice(0, 3);
        const topKecamatan = Object.entries(kecCounts).sort((a, b) => b[1] - a[1])[0]?.[0]
            || (terdekatKeseluruhan?.nama_kecamatan && terdekatKeseluruhan.jarak <= 5000 ? terdekatKeseluruhan.nama_kecamatan : '-');

        const kepadatan = klasifikasiKepadatan(total, state.radius);
        const sentraTersentuh = cariSentraAktif(state.lat, state.lng, clusters);

        let sentraHtml = '';
        if (clusters) {
            sentraHtml = sentraTersentuh
                ? `<div class="p-2 rounded-lg bg-emerald-50 border border-emerald-200 text-[11px] text-emerald-900">
                        <span class="font-bold block">Berada di Kawasan Sentra #${escapeHtml(sentraTersentuh.cluster_id)}</span>
                        <span class="text-emerald-700">${escapeHtml(sentraTersentuh.nama_sentra || '-')}</span>
                   </div>`
                : `<div class="p-2 rounded-lg bg-slate-50 border border-slate-200 text-[11px] text-slate-600">
                        Posisi berada di <strong>luar poligon sentra</strong> pada parameter saat ini.
                   </div>`;
        }

        const sektorHtml = topSektor.length > 0
            ? topSektor.map(([nama, jml]) => `
                <div class="flex items-center justify-between text-[11px] py-0.5">
                    <span class="text-slate-600 truncate pr-2">${escapeHtml(nama)}</span>
                    <span class="font-mono font-bold text-slate-800 shrink-0">${jml}</span>
                </div>
            `).join('')
            : '<p class="text-[11px] text-slate-500 italic">Tidak ada usaha di dalam radius ini.</p>';

        const daftarTerdekat = dalamRadius.slice(0, 5);
        const terdekatHtml = daftarTerdekat.length > 0
            ? daftarTerdekat.map((u) => `
                <button type="button"
                        class="lokasi-item-usaha w-full text-left p-2 rounded-lg border border-slate-200 hover:border-ampera-800 hover:bg-ampera-50/40 transition flex items-center justify-between gap-2 cursor-pointer"
                        data-id-usaha="${escapeHtml(u.id_usaha)}"
                        data-lat="${u.latitude}"
                        data-lng="${u.longitude}">
                    <div class="min-w-0">
                        <strong class="block text-[11px] text-slate-900 truncate">${escapeHtml(u.nama_usaha)}</strong>
                        <span class="block text-[10px] text-slate-500 truncate">${escapeHtml(u.judul_kbli || '-')}</span>
                    </div>
                    <span class="font-mono text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200 px-1.5 py-0.5 rounded shrink-0">
                        ${formatJarak(u.jarak)}
                    </span>
                </button>
            `).join('')
            : (terdekatKeseluruhan
                ? `<p class="text-[11px] text-slate-500">Usaha terdekat berjarak <strong>${formatJarak(terdekatKeseluruhan.jarak)}</strong> (${escapeHtml(terdekatKeseluruhan.nama_usaha)}). Perbesar radius untuk menjangkaunya.</p>`
                : '<p class="text-[11px] text-slate-500">Belum ada data usaha pada filter saat ini.</p>');

        hasilEl.innerHTML = `
            <div class="p-2.5 rounded-xl border border-slate-200 bg-white space-y-2">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold border ${kepadatan.badgeClass}">
                        Kepadatan ${kepadatan.label}
                    </span>
                    <span class="font-mono text-[10.5px] text-slate-500">~${kepadatan.perKm2} usaha/km&sup2;</span>
                </div>
                <div class="flex items-baseline justify-between">
                    <div>
                        <strong class="text-lg font-extrabold font-mono text-slate-900">${total}</strong>
                        <span class="text-[11px] text-slate-600 ml-1">usaha dalam ${formatJarak(state.radius)}</span>
                    </div>
                    <span class="text-[10.5px] text-slate-500 font-medium">${escapeHtml(topKecamatan)}</span>
                </div>
                <div class="grid grid-cols-3 gap-1 pt-1.5 border-t border-slate-100 text-center text-[10px]">
                    <div class="p-1 rounded bg-emerald-50 text-emerald-800 font-semibold">Buka: <span class="font-mono">${totalBuka}</span></div>
                    <div class="p-1 rounded bg-amber-50 text-amber-800 font-semibold">Smt: <span class="font-mono">${totalSementara}</span></div>
                    <div class="p-1 rounded bg-rose-50 text-rose-800 font-semibold">Tutup: <span class="font-mono">${totalPermanen}</span></div>
                </div>
            </div>

            ${sentraHtml}

            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Sektor Terbanyak di Sekitar</span>
                ${sektorHtml}
            </div>

            <div class="space-y-1.5">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Usaha Terdekat (Maks. 5)</span>
                <div class="space-y-1">${terdekatHtml}</div>
            </div>
        `;

        hasilEl.querySelectorAll('.lokasi-item-usaha').forEach((btn) => {
            btn.addEventListener('click', () => {
                const lat = Number(btn.dataset.lat);
                const lng = Number(btn.dataset.lng);
                const idUsaha = btn.dataset.idUsaha;
                if (typeof onSelectPoint === 'function') {
                    onSelectPoint(idUsaha, lat, lng);
                } else {
                    const m = typeof getMap === 'function' ? getMap() : null;
                    if (m) m.flyTo([lat, lng], 17);
                }
            });
        });
    }

    function tetapkanLokasi(lat, lng, sumberLabel, fitMap = true) {
        state.lat = Number(lat);
        state.lng = Number(lng);
        state.sumberLabel = sumberLabel;

        statusSumberEl.textContent = `${sumberLabel} (${state.lat.toFixed(5)}, ${state.lng.toFixed(5)})`;

        if (!dalamBatasPalembang(state.lat, state.lng)) {
            setPeringatan('Titik berada di luar batas wilayah Kota Palembang. Klik "Pilih di Peta" untuk menunjuk lokasi survei di Palembang.');
        }

        gambarOverlayDiPeta(fitMap);
        hitungDanRenderLaporan();
    }

    function deteksiGpsOtomatis() {
        if (typeof onBeforeOpen === 'function') {
            onBeforeOpen();
        }
        setModePilihPeta(false);
        panelEl.classList.remove('hidden');
        panelEl.classList.add('flex');

        if (!navigator.geolocation) {
            setPeringatan('Browser Anda tidak mendukung deteksi GPS. Silakan klik "Pilih di Peta" lalu klik lokasi Anda.');
            setModePilihPeta(true);
            return;
        }

        statusSumberEl.textContent = 'Mengambil koordinat GPS perangkat...';
        setPeringatan('');

        const tanganiGagalAkhir = (err) => {
            statusSumberEl.textContent = 'Lokasi belum terdeteksi, pilih titik di peta';
            if (err && err.code === 1) {
                setPeringatan('Izin lokasi ditolak oleh browser. Aktifkan izin lokasi atau klik langsung posisi Anda di peta.');
            } else if (!window.isSecureContext) {
                setPeringatan('Browser membatasi GPS pada alamat non-HTTPS. Silakan klik langsung posisi Anda di peta.');
            } else {
                setPeringatan('Sinyal lokasi belum akurat di dalam ruangan. Silakan klik langsung posisi Anda di peta.');
            }
            setModePilihPeta(true);
        };

        // Percobaan 1: GPS akurasi tinggi (8 detik)
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                tetapkanLokasi(pos.coords.latitude, pos.coords.longitude, 'GPS perangkat aktif', true);
            },
            (err) => {
                // Jika izin ditolak pengguna, langsung arahkan ke pilih manual tanpa ulang
                if (err && err.code === 1) {
                    tanganiGagalAkhir(err);
                    return;
                }

                // Percobaan 2: Cadangan akurasi standar lewat Wi-Fi / jaringan seluler (10 detik)
                statusSumberEl.textContent = 'Mencoba deteksi lewat Wi-Fi / jaringan...';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        tetapkanLokasi(pos.coords.latitude, pos.coords.longitude, 'Lokasi jaringan aktif (perkiraan)', true);
                    },
                    tanganiGagalAkhir,
                    {
                        enableHighAccuracy: false,
                        timeout: 10000,
                        maximumAge: 300000,
                    }
                );
            },
            {
                enableHighAccuracy: true,
                timeout: 8000,
                maximumAge: 30000,
            }
        );
    }

    btnTrigger.addEventListener('click', () => {
        if (panelEl.classList.contains('hidden')) {
            deteksiGpsOtomatis();
        } else if (state.lat === null) {
            deteksiGpsOtomatis();
        } else {
            panelEl.classList.add('hidden');
            panelEl.classList.remove('flex');
            setModePilihPeta(false);
            bersihkanLayer();
        }
    });

    btnGps.addEventListener('click', deteksiGpsOtomatis);

    btnPilihPeta.addEventListener('click', () => {
        const aktifBaru = !state.modePilihPeta;
        setModePilihPeta(aktifBaru);
        if (aktifBaru) {
            statusSumberEl.textContent = 'Klik titik mana saja pada peta...';
            setPeringatan('');
        }
    });

    btnTutup.addEventListener('click', () => {
        panelEl.classList.add('hidden');
        panelEl.classList.remove('flex');
        setModePilihPeta(false);
        bersihkanLayer();
    });

    inputRadiusEl.addEventListener('change', () => {
        getNormalizedRadius();
        if (state.lat !== null && state.lng !== null) {
            gambarOverlayDiPeta(true);
            hitungDanRenderLaporan();
        }
    });

    inputRadiusEl.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            getNormalizedRadius();
            if (state.lat !== null && state.lng !== null) {
                gambarOverlayDiPeta(true);
                hitungDanRenderLaporan();
            }
        }
    });

    panelEl.querySelectorAll('.lokasi-preset-radius').forEach((btn) => {
        btn.addEventListener('click', () => {
            inputRadiusEl.value = btn.dataset.radius;
            getNormalizedRadius();
            if (state.lat !== null && state.lng !== null) {
                gambarOverlayDiPeta(true);
                hitungDanRenderLaporan();
            }
        });
    });

    updatePresetHighlight();

    return {
        refresh: () => {
            if (state.lat !== null && state.lng !== null && !panelEl.classList.contains('hidden')) {
                gambarOverlayDiPeta(false);
                hitungDanRenderLaporan();
            }
        },
        openGps: deteksiGpsOtomatis,
    };
}

window.createKepadatanLokasiController = createKepadatanLokasiController;
