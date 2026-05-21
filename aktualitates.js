// ── Constants ─────────────────────────────────────────────────────
const PER_PAGE = 12;

// ── State ─────────────────────────────────────────────────────────
// allArticles ir nodots no PHP kā globāls mainīgais blog.php failā
let filtered = [...allArticles];
let page     = 1;

// ── Helpers ───────────────────────────────────────────────────────
function fmtDate(str) {
    if (!str || str === '0000-00-00 00:00:00') return null;
    const d = new Date(str);
    return d.toLocaleDateString('lv-LV', { day: '2-digit', month: '2-digit', year: 'numeric' })
           + ' ' + d.toLocaleTimeString('lv-LV', { hour: '2-digit', minute: '2-digit' });
}

function escHtml(str) {
    if (!str) return '';
    return str
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

// ── Render grid ───────────────────────────────────────────────────
function renderGrid() {
    const grid  = document.getElementById('blogGrid');
    const start = (page - 1) * PER_PAGE;
    const slice = filtered.slice(start, start + PER_PAGE);

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="no-results">
                <i class="fa-regular fa-face-sad-tear"></i>
                Neviens raksts neatbilst meklētajam. Mēģiniet citu atslēgvārdu.
            </div>`;
        renderPagination();
        return;
    }

    grid.innerHTML = slice.map(a => `
        <div class="blog-card-item" onclick="openArticle(${a.id})">
            <img src="${escHtml(a.attels)}" alt="${escHtml(a.virsraksts)}" loading="lazy" onerror="this.src='image/placeholder.jpg'">
            <div class="blog-card-body">
                <h3>${escHtml(a.virsraksts)}</h3>
                <p class="excerpt">${escHtml(a.iss_apraksts)}</p>
                <p class="blog-card-meta">
                    <i class="fa-regular fa-user" style="color:#f7921f;margin-right:.3rem;"></i>${escHtml(a.autors)}
                    &nbsp;·&nbsp;
                    <i class="fa-regular fa-calendar" style="color:#f7921f;margin-right:.3rem;"></i>${fmtDate(a.publicets)}
                </p>
            </div>
            <div class="blog-card-footer">
                <button class="btn-read-more" onclick="event.stopPropagation(); openArticle(${a.id})">
                    Lasīt vairāk <i class="fa fa-arrow-right" style="font-size:.75rem;margin-left:.3rem;"></i>
                </button>
            </div>
        </div>
    `).join('');

    renderPagination();
}

// ── Pagination ────────────────────────────────────────────────────
function renderPagination() {
    const total = Math.ceil(filtered.length / PER_PAGE);
    const pag   = document.getElementById('pagination');

    if (total <= 1) { pag.innerHTML = ''; return; }

    let html = `<button class="page-btn" onclick="goPage(${page - 1})" ${page === 1 ? 'disabled' : ''}><i class="fa fa-chevron-left"></i></button>`;

    for (let i = 1; i <= total; i++) {
        if (total > 7 && Math.abs(i - page) > 2 && i !== 1 && i !== total) {
            if (i === 2 || i === total - 1) {
                html += `<span class="page-btn" style="border:none;cursor:default">…</span>`;
            }
            continue;
        }
        html += `<button class="page-btn ${i === page ? 'active' : ''}" onclick="goPage(${i})">${i}</button>`;
    }

    html += `<button class="page-btn" onclick="goPage(${page + 1})" ${page === total ? 'disabled' : ''}><i class="fa fa-chevron-right"></i></button>`;
    pag.innerHTML = html;
}

function goPage(n) {
    const total = Math.ceil(filtered.length / PER_PAGE);
    if (n < 1 || n > total) return;
    page = n;
    renderGrid();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Search ────────────────────────────────────────────────────────
function applySearch() {
    const q = document.getElementById('searchInput').value.trim().toLowerCase();
    filtered = q
        ? allArticles.filter(a =>
            a.virsraksts.toLowerCase().includes(q) ||
            a.iss_apraksts.toLowerCase().includes(q) ||
            a.saturs.toLowerCase().includes(q))
        : [...allArticles];
    page = 1;
    renderGrid();
}

// ── Article modal ─────────────────────────────────────────────────
function openArticle(id) {
    const a = allArticles.find(x => x.id === id);
    if (!a) return;

    document.getElementById('articleHero').src            = a.attels;
    document.getElementById('articleHero').alt            = a.virsraksts;
    document.getElementById('articleTitle').textContent   = a.virsraksts;
    document.getElementById('articleContent').textContent = a.saturs;

    let meta = `
        <span><i class="fa-regular fa-user"></i> ${escHtml(a.autors)}</span>
        <span><i class="fa-regular fa-calendar"></i> Publicēts: ${fmtDate(a.publicets)}</span>`;

    if (a.mainits && a.mainits !== '0000-00-00 00:00:00') {
        meta += `<span><i class="fa-regular fa-pen-to-square"></i> Rediģēts: ${fmtDate(a.mainits)}</span>`;
    }

    document.getElementById('articleMeta').innerHTML = meta;
    document.getElementById('modal-article').classList.add('modal-active');
    document.querySelector('#modal-article .modal-box').scrollTop = 0;
}

// ── Init ──────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    renderGrid();

    document.getElementById('searchInput').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') applySearch();
    });
});