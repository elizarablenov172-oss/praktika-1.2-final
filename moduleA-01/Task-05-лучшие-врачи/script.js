'use strict';

const STORAGE_KEY = 'medika.task05.doctors';

const SAMPLE = [
    { name: 'Иванов И. С.',  times: '4:15 6:02 5:30 4:48 5:55 6:18 5:09' },
    { name: 'Петрова А. М.', times: '3:50 4:20 4:05 3:58 4:12 4:30 4:00' },
    { name: 'Сидоров К. В.', times: '6:30 7:10 6:55 7:25 7:00 6:48 7:05' },
    { name: 'Кузнецова Н. П.', times: '4:45 5:00 4:50 5:15 4:55 5:05 4:48' },
    { name: 'Орлов Д. Л.', times: '5:55 6:15 6:00 5:50 6:10 6:25 6:05' }
];

let doctors = loadDoctors();

function loadDoctors() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) return JSON.parse(raw);
    } catch (e) {}
    return [];
}
function saveDoctors() { localStorage.setItem(STORAGE_KEY, JSON.stringify(doctors)); }

function parseTimeToSeconds(s) {
    const m = String(s).trim().match(/^(\d+):(\d{1,2})$/);
    if (!m) return NaN;
    const sec = +m[2];
    if (sec >= 60) return NaN;
    return (+m[1]) * 60 + sec;
}
function formatSeconds(total) {
    const m = Math.floor(total / 60);
    const s = total % 60;
    return `${m}:${String(s).padStart(2, '0')}`;
}

function bestDoctors(doctorsList) {
    const parsed = doctorsList.map(d => {
        const times = d.times.trim().split(/\s+/);
        const seconds = times.map(parseTimeToSeconds);
        if (seconds.length !== 7 || seconds.some(Number.isNaN)) {
            return { name: d.name, total: null, invalid: true };
        }
        return { name: d.name, total: seconds.reduce((a, b) => a + b, 0), invalid: false };
    });

    const valid = parsed.filter(d => !d.invalid);
    if (valid.length === 0) return { winners: [], avg: 0, all: parsed };

    const avg = valid.reduce((a, b) => a + b.total, 0) / valid.length;
    const winners = valid
        .filter(d => d.total < avg)
        .sort((a, b) => a.total - b.total);

    return { winners, avg, all: parsed };
}

// === UI ===
const editor = document.getElementById('editor');
const winnersEl = document.getElementById('winners');
const stats = document.getElementById('stats');
const sTotal = document.getElementById('s-total');
const sAvg = document.getElementById('s-avg');
const sBest = document.getElementById('s-best');
const jsonEl = document.getElementById('json');

function renderEditor() {
    editor.innerHTML = '';
    if (doctors.length === 0) {
        editor.innerHTML = '<div class="err">Добавьте врачей или загрузите пример.</div>';
        return;
    }
    doctors.forEach((d, i) => {
        const row = document.createElement('div');
        row.className = 'doc-row';
        row.innerHTML = `
            <input class="name" type="text" placeholder="ФИО врача" value="${escapeAttr(d.name)}">
            <input class="times" type="text" placeholder="7 значений M:SS через пробел" value="${escapeAttr(d.times)}">
            <button class="rm" type="button" title="Удалить">×</button>
        `;
        const [nameInp, timesInp, rmBtn] = row.children;
        nameInp.addEventListener('input', e => { doctors[i].name = e.target.value; saveDoctors(); });
        timesInp.addEventListener('input', e => { doctors[i].times = e.target.value; saveDoctors(); });
        rmBtn.addEventListener('click', () => { doctors.splice(i, 1); saveDoctors(); renderEditor(); });
        editor.appendChild(row);
    });
}

function escapeAttr(s) {
    return String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
}

function calc() {
    const { winners, avg, all } = bestDoctors(doctors);
    const invalid = all.filter(d => d.invalid);

    stats.hidden = false;
    sTotal.textContent = all.length;
    sAvg.textContent = avg ? formatSeconds(Math.round(avg)) : '—';
    sBest.textContent = winners.length;

    winnersEl.innerHTML = '';
    if (winners.length === 0) {
        winnersEl.innerHTML = '<div class="err">Никто не быстрее среднего (или нет валидных данных).</div>';
    } else {
        winners.forEach(w => {
            const c = document.createElement('div');
            c.className = 'win-card';
            const delta = Math.round(avg - w.total);
            c.innerHTML = `<div class="name">${escapeAttr(w.name || '(без имени)')}</div>
                           <div class="total">${formatSeconds(w.total)}</div>
                           <div class="delta">на ${formatSeconds(delta)} быстрее среднего</div>`;
            winnersEl.appendChild(c);
        });
    }

    const result = winners.map(w => ({ name: w.name, total: formatSeconds(w.total), totalSec: w.total }));
    let txt = JSON.stringify(result, null, 2);
    if (invalid.length) txt += `\n\n// Невалидные строки (нужно 7 значений M:SS, SS<60):\n` +
        invalid.map(d => `// — ${d.name || '(без имени)'}`).join('\n');
    jsonEl.textContent = txt;
}

// buttons
document.getElementById('btn-calc').addEventListener('click', calc);
document.getElementById('btn-load').addEventListener('click', () => {
    doctors = JSON.parse(JSON.stringify(SAMPLE));
    saveDoctors(); renderEditor(); calc();
});
document.getElementById('btn-add').addEventListener('click', () => {
    doctors.push({ name: '', times: '' });
    saveDoctors(); renderEditor();
});
document.getElementById('btn-clear').addEventListener('click', () => {
    if (!confirm('Удалить всех врачей?')) return;
    doctors = []; saveDoctors(); renderEditor();
    winnersEl.innerHTML = ''; stats.hidden = true; jsonEl.textContent = '';
});

if (doctors.length === 0) doctors = JSON.parse(JSON.stringify(SAMPLE));
renderEditor();
calc();
