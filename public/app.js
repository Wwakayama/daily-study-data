'use strict';

const themeKey = 'daily-study.theme';
const root = document.documentElement;

// 最初の描画前にテーマを反映する。保存領域が使えない場合も画面内の切替は有効。
try {
    root.dataset.theme = localStorage.getItem(themeKey) === 'night' ? 'night' : 'light';
} catch {
    root.dataset.theme = 'light';
}

function setupTheme() {
    const toggle = document.querySelector('#night-mode');
    const notice = document.querySelector('#storage-notice');
    toggle.checked = root.dataset.theme === 'night';
    toggle.addEventListener('change', () => {
        root.dataset.theme = toggle.checked ? 'night' : 'light';
        try {
            localStorage.setItem(themeKey, root.dataset.theme);
            notice.hidden = true;
        } catch {
            notice.hidden = false;
        }
    });
}

function setupGoal() {
    const button = document.querySelector('.goal');
    const label = document.querySelector('#goal-label');
    const target = document.querySelector('#target');
    const remaining = document.querySelector('#days-left');
    const fill = document.querySelector('.meter span');
    let graduation = false;

    // 日数・進捗は画面確認用の表示例。
    button.addEventListener('click', () => {
        graduation = !graduation;
        label.textContent = graduation ? '初学者卒業まで' : '次の称号まで';
        target.textContent = graduation ? '365' : '10';
        remaining.textContent = graduation ? '358' : '3';
        fill.style.width = graduation ? '1.92%' : '70%';
    });
}

function setupNavigation() {
    const main = document.querySelector('main');
    const screens = Array.from(document.querySelectorAll('[data-screen]'));
    const tabs = Array.from(document.querySelectorAll('nav a'));
    const placeholder = document.querySelector('[data-screen="placeholder"]');
    const appName = document.title;

    // 画面上のリンクを遷移先の許可リストにする。URL の値は直接表示しない。
    const routes = new Map();
    for (const link of document.querySelectorAll('[data-screen="home"] a, .choices a, nav a')) {
        const key = link.hash.slice(1);
        if (link.dataset.count) {
            routes.set(key, { title: 'ランダム出題', count: Number(link.dataset.count) });
        } else {
            routes.set(key, { title: link.textContent.trim().replace(/\s+/g, ' ') });
        }
    }
    routes.set('status', { title: '起動確認' });

    function showScreen(moveFocus) {
        const key = location.hash.slice(1);
        const name = routes.has(key) ? key : 'home';
        const route = routes.get(name);
        const title = route.count ? route.title + ' ' + route.count + '問' : route.title;
        const screen = screens.find(item => item.dataset.screen === name) ?? placeholder;

        if (screen === placeholder) {
            placeholder.querySelector('h2').textContent = title;
        }
        for (const item of screens) {
            item.hidden = item !== screen;
        }
        const activeTab = tabs.find(tab => tab.hash === '#' + name);
        for (const tab of tabs) {
            tab.removeAttribute('aria-current');
        }
        (activeTab ?? tabs[0]).setAttribute('aria-current', activeTab ? 'page' : 'location');
        document.title = name === 'home' ? appName : title + ' | ' + appName;
        // 低い画面では main の代わりにページ全体がスクロールする。
        main.scrollTop = 0;
        window.scrollTo(0, 0);
        if (moveFocus) {
            const heading = screen.querySelector('h2[tabindex]') ?? document.querySelector('h1');
            heading.focus({ preventScroll: true });
        }
    }

    // 同じタブを再度押したときは hashchange が発生しない。
    for (const tab of tabs) {
        tab.addEventListener('click', () => {
            if (tab.hash === location.hash) {
                showScreen(true);
            }
        });
    }
    window.addEventListener('hashchange', () => showScreen(true));
    showScreen(false);
}

document.addEventListener('DOMContentLoaded', () => {
    setupTheme();
    setupGoal();
    setupNavigation();
});
