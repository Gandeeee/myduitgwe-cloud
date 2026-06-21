document.addEventListener('DOMContentLoaded', function () {
    initScrollProgress();
    initTypewriter();
    initScrollReveal();
    initCountUp();
    initTilt();
    initRipple();
    initParticles();
    initNavbarScroll();
    initModals();
    initTabs();
    initCategoryManagement();
    initFlashMessage();
});

function initScrollProgress() {
    var bar = document.getElementById('scroll-progress');
    if (!bar) return;
    window.addEventListener('scroll', function () {
        var scrollTop = window.scrollY;
        var docHeight = document.documentElement.scrollHeight - window.innerHeight;
        var progress = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
        bar.style.width = progress + '%';
    });
}

function initTypewriter() {
    var el = document.getElementById('typewriter-text');
    if (!el) return;
    var text = el.textContent.trim();
    el.textContent = '';
    var i = 0;
    function type() {
        if (i < text.length) {
            el.textContent += text.charAt(i);
            i++;
            setTimeout(type, 70);
        }
    }
    setTimeout(type, 600);
}

function initTilt() {
    var cards = document.querySelectorAll('[data-tilt]');
    cards.forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            var rect = card.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            var centerX = rect.width / 2;
            var centerY = rect.height / 2;
            var rotateX = ((y - centerY) / centerY) * -8;
            var rotateY = ((x - centerX) / centerX) * 8;
            card.style.transform = 'perspective(800px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg)';
        });
    });
}

function initRipple() {
    var btns = document.querySelectorAll('.ripple-btn');
    btns.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var rect = btn.getBoundingClientRect();
            var ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            var size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            btn.appendChild(ripple);
            ripple.addEventListener('animationend', function () { ripple.remove(); });
        });
    });
}

function initParticles() {
    var container = document.getElementById('particles-container');
    if (!container) return;
    var colors = ['rgba(5, 150, 105, 0.15)', 'rgba(16, 185, 129, 0.12)', 'rgba(251, 191, 36, 0.1)', 'rgba(52, 211, 153, 0.1)'];
    for (var i = 0; i < 20; i++) {
        var p = document.createElement('div');
        p.className = 'particle';
        var size = 4 + Math.random() * 12;
        p.style.width = size + 'px';
        p.style.height = size + 'px';
        p.style.left = Math.random() * 100 + '%';
        p.style.background = colors[Math.floor(Math.random() * colors.length)];
        p.style.animationDuration = (15 + Math.random() * 25) + 's';
        p.style.animationDelay = (Math.random() * 20) + 's';
        container.appendChild(p);
    }
}

function initNavbarScroll() {
    var navbar = document.querySelector('[data-navbar]');
    if (!navbar) return;
    window.addEventListener('scroll', function () {
        if (window.scrollY > 60) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
}

function initScrollReveal() {
    var types = [
        { selector: '.reveal', cls: 'revealed' },
        { selector: '.reveal-left', cls: 'revealed' },
        { selector: '.reveal-right', cls: 'revealed' },
        { selector: '.reveal-scale', cls: 'revealed' },
        { selector: '.reveal-stagger', cls: 'revealed' }
    ];

    types.forEach(function (type) {
        var els = document.querySelectorAll(type.selector);
        if (els.length === 0) return;

        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add(type.cls);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

        els.forEach(function (el) { obs.observe(el); });
    });
}

function initCountUp() {
    var counters = document.querySelectorAll('[data-count-to]');
    if (counters.length === 0) return;

    counters.forEach(function (counter) {
        var target = parseInt(counter.getAttribute('data-count-to'), 10);
        if (isNaN(target) || target === 0) {
            counter.textContent = '0';
            return;
        }

        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCount(counter, target);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        obs.observe(counter);
    });
}

function animateCount(el, target) {
    var current = 0;
    var step = Math.max(1, Math.floor(target / 40));
    var duration = 1200;
    var interval = Math.floor(duration / (target / step));
    function tick() {
        current += step;
        if (current >= target) {
            el.textContent = formatNumber(target);
            return;
        }
        el.textContent = formatNumber(current);
        setTimeout(tick, interval);
    }
    tick();
}

function formatNumber(n) {
    return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function initModals() {
    document.querySelectorAll('[data-modal-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var modalId = this.getAttribute('data-modal-toggle');
            var modal = document.getElementById(modalId);
            if (modal) openModal(modal);
        });
    });
    document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var modal = this.closest('[role="dialog"]');
            if (modal) closeModal(modal);
        });
    });
    document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function () {
            closeModal(this.closest('[role="dialog"]'));
        });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[role="dialog"]').forEach(function (modal) {
                if (!modal.classList.contains('hidden')) {
                    closeModal(modal);
                }
            });
        }
    });
}

function openModal(modal) {
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    setTimeout(function () {
        modal.querySelector('.modal-content').classList.remove('scale-95', 'opacity-0');
        modal.querySelector('.modal-content').classList.add('scale-100', 'opacity-100');
        modal.querySelector('.modal-backdrop').classList.remove('opacity-0');
        modal.querySelector('.modal-backdrop').classList.add('opacity-100');
    }, 10);
}

function closeModal(modal) {
    modal.querySelector('.modal-content').classList.remove('scale-100', 'opacity-100');
    modal.querySelector('.modal-content').classList.add('scale-95', 'opacity-0');
    modal.querySelector('.modal-backdrop').classList.remove('opacity-100');
    modal.querySelector('.modal-backdrop').classList.add('opacity-0');
    document.body.style.overflow = '';
    setTimeout(function () {
        modal.classList.add('hidden');
    }, 200);
}

function initTabs() {
    document.querySelectorAll('[data-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            var tabGroup = this.closest('[data-tab-group]');
            if (!tabGroup) return;
            tabGroup.querySelectorAll('[data-tab]').forEach(function (t) {
                t.classList.remove('text-primary-600', 'border-primary-600');
                t.classList.add('text-stone-500', 'border-transparent');
            });
            this.classList.remove('text-stone-500', 'border-transparent');
            this.classList.add('text-primary-600', 'border-primary-600');
            var target = this.getAttribute('data-tab');
            tabGroup.parentElement.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
                panel.classList.add('hidden');
            });
            var targetPanel = document.getElementById(target);
            if (targetPanel) targetPanel.classList.remove('hidden');
        });
    });
}

function initCategoryManagement() {
    var categoryList = document.getElementById('categoryList');
    if (!categoryList) return;
    loadCategories();
    var form = document.getElementById('categoryForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            var name = formData.get('name');
            var icon = formData.get('icon') || '';
            fetch('/categories', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name: name, icon: icon })
            })
            .then(function (r) { return r.json(); })
            .then(function () {
                form.reset();
                closeModal(document.getElementById('addCategoryModal'));
                loadCategories();
            })
            .catch(function () { loadCategories(); });
        });
    }
}

function loadCategories() {
    var list = document.getElementById('categoryList');
    if (!list) return;
    fetch('/categories', {
        headers: { 'Accept': 'application/json' }
    })
    .then(function (r) { return r.json(); })
    .then(function (categories) {
        list.innerHTML = '';
        if (categories.length === 0) {
            list.innerHTML = '<p class="text-stone-400 text-sm py-8 text-center">Belum ada kategori.</p>';
            return;
        }
        categories.forEach(function (cat, i) {
            var div = document.createElement('div');
            div.className = 'flex items-center justify-between p-3 bg-white border border-stone-200 rounded-xl reveal reveal-delay-' + Math.min(i + 1, 4);
            div.innerHTML =
                '<div class="flex items-center gap-3">' +
                    '<span class="w-5 h-5 rounded ' + getCategoryColor(cat.icon) + '"></span>' +
                    '<span class="font-medium text-stone-700">' + escHtml(cat.name) + '</span>' +
                    '<span class="text-xs text-stone-400 bg-stone-100 px-2 py-0.5 rounded-full">' +
                        (cat.expenses_count || 0) + ' pengeluaran' +
                    '</span>' +
                '</div>' +
                '<button onclick="deleteCategory(' + cat.id + ')" class="text-stone-400 hover:text-red-500 transition-colors p-1 cursor-pointer">' +
                    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>' +
                    '</svg>' +
                '</button>';
            list.appendChild(div);
        });
        initScrollReveal();
    });
}

window.deleteCategory = function (id) {
    if (!confirm('Yakin hapus kategori ini?')) return;
    fetch('/categories/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(function () { loadCategories(); });
};

function initFlashMessage() {
    var msg = document.getElementById('flashMessage');
    if (!msg) return;
    setTimeout(function () {
        msg.style.transition = 'opacity 0.5s ease-out';
        msg.style.opacity = '0';
        setTimeout(function () { msg.remove(); }, 500);
    }, 3000);
}

function getCategoryColor(icon) {
    var map = {
        'blue': 'bg-blue-500',
        'purple': 'bg-purple-500',
        'amber': 'bg-amber-400',
        'rose': 'bg-rose-500'
    };
    return map[icon] || 'bg-primary-500';
}

function escHtml(str) {
    var div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
