'use strict';
const hero = document.querySelector('.hero');
const speed = document.getElementById('speed');
const speedVal = document.getElementById('speed-val');
const toggle = document.getElementById('toggle');

speed.addEventListener('input', () => {
    const v = (+speed.value).toFixed(1);
    hero.style.setProperty('--march-dur', v + 's');
    speedVal.textContent = v + ' с';
});
toggle.addEventListener('click', () => {
    hero.classList.toggle('paused');
    toggle.textContent = hero.classList.contains('paused') ? 'Играть' : 'Пауза';
});
