'use strict';

const hhEl = document.getElementById('hh');
const mmEl = document.getElementById('mm');
const ssEl = document.getElementById('ss');
const dateEl = document.getElementById('date');
const weekdayEl = document.getElementById('weekday');

const MONTHS = ['января','февраля','марта','апреля','мая','июня','июля','августа','сентября','октября','ноября','декабря'];
const WEEKDAYS = ['воскресенье','понедельник','вторник','среда','четверг','пятница','суббота'];

function pad(n) { return String(n).padStart(2, '0'); }

function tick() {
    const now = new Date();
    hhEl.textContent = pad(now.getHours());
    mmEl.textContent = pad(now.getMinutes());
    ssEl.textContent = pad(now.getSeconds());
    dateEl.textContent = `${now.getDate()} ${MONTHS[now.getMonth()]} ${now.getFullYear()}`;
    weekdayEl.textContent = WEEKDAYS[now.getDay()];
}

tick();
setInterval(tick, 1000);
