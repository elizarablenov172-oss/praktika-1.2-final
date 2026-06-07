'use strict';

function isPalindrome(text) {
    if (typeof text !== 'string') return false;
    const cleaned = text
        .toLowerCase()
        .replace(/[^\p{L}\p{N}]/gu, '');
    if (cleaned.length === 0) return false;
    const reversed = [...cleaned].reverse().join('');
    return cleaned === reversed;
}

const inp = document.getElementById('inp');
const btn = document.getElementById('btn');
const ex = document.getElementById('ex');
const out = document.getElementById('out');

function check() {
    const value = inp.value.trim();
    if (!value) {
        out.textContent = 'Введите строку для проверки.';
        out.className = 'out';
        return;
    }
    const result = isPalindrome(value);
    if (result) {
        out.textContent = `✔ «${value}» — это палиндром.`;
        out.className = 'out ok';
    } else {
        out.textContent = `✘ «${value}» — не палиндром.`;
        out.className = 'out no';
    }
}

btn.addEventListener('click', check);
inp.addEventListener('keydown', (e) => { if (e.key === 'Enter') check(); });
ex.addEventListener('click', () => {
    const examples = [
        'А роза упала на лапу Азора',
        'Аргентина манит негра',
        'Лёша на полке клопа нашёл',
        'Привет, мир!',
        'level',
        'Не палиндром'
    ];
    inp.value = examples[Math.floor(Math.random() * examples.length)];
    check();
});
