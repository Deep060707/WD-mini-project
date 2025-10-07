// Charusat Travel base interactions
document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.primary-nav');
    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }
    // Simple FAQ toggles
    document.querySelectorAll('[data-collapse]')?.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.getAttribute('data-collapse'));
            if (!target) return;
            const expanded = target.getAttribute('data-open') === 'true';
            target.setAttribute('data-open', String(!expanded));
            target.style.display = expanded ? 'none' : 'block';
        });
    });

    // Footer year
    const yearEl = document.getElementById('year');
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }

    // Register form validation - allow backend submit when action targets PHP
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const action = (registerForm.getAttribute('action') || '').toLowerCase();
        const postsToPhp = action.endsWith('.php') || action.includes('process_register.php');
        registerForm.addEventListener('submit', function(e) {
            const form = e.target;
            const password = form.password?.value || '';
            const confirm = form.confirm_password?.value || '';
            if (password !== confirm) {
                e.preventDefault();
                alert('Passwords do not match');
                return;
            }
            if (!postsToPhp) {
                e.preventDefault();
                alert('Form is in demo mode. Use register.php for backend.');
            }
        });
    }

    // Theme switcher
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    const savedTheme = localStorage.getItem('ct-theme');
    const currentTheme = savedTheme || 'royal';
    document.documentElement.setAttribute('data-theme', currentTheme);

    function setTheme(next) {
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('ct-theme', next);
        themeButton && (themeButton.textContent = `Theme: ${next}`);
    }

    const themeButton = document.createElement('button');
    themeButton.className = 'theme-toggle';
    themeButton.type = 'button';
    themeButton.textContent = `Theme: ${currentTheme}`;
    themeButton.addEventListener('click', () => {
        const order = ['royal', 'ocean', 'sunset', 'forest', 'midnight'];
        const idx = order.indexOf(document.documentElement.getAttribute('data-theme'));
        const next = order[(idx + 1) % order.length];
        setTheme(next);
    });
    const headerInner = document.querySelector('.header-inner');
    if (headerInner) headerInner.appendChild(themeButton);
});

