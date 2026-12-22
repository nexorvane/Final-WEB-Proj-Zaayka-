/* ==========================================================
   ZAAYKA DESI KITCHEN — front-end interactions
   ========================================================== */
(function () {
    'use strict';

    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ---------- Preloader ----------
    function hidePreloader() {
        var p = $('#preloader');
        if (p && !p.classList.contains('done')) {
            p.classList.add('done');
            setTimeout(function () { if (p.parentNode) p.remove(); }, 500);
        }
    }
    document.addEventListener('DOMContentLoaded', function () { setTimeout(hidePreloader, 150); });
    window.addEventListener('load', hidePreloader);
    setTimeout(hidePreloader, 900); // fast safety net on slow connections

    // ---------- Toasts ----------
    function toast(message, type) {
        var wrap = $('#toastWrap');
        if (!wrap) return;
        var t = document.createElement('div');
        t.className = 'toast toast-' + (type || 'success');
        var iconPath = type === 'error'
            ? '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>'
            : '<polyline points="20 6 9 17 4 12"/>';
        t.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + iconPath + '</svg><span></span>';
        t.querySelector('span').textContent = message;
        wrap.appendChild(t);
        requestAnimationFrame(function () { t.classList.add('show'); });
        setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 500); }, 4200);
    }
    window.zToast = toast;

    document.addEventListener('DOMContentLoaded', function () {

        // Auto-hide server flash toasts
        $$('.toast.show').forEach(function (t) {
            setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 500); }, 5000);
        });

        // ---------- Sticky header + back-to-top ----------
        var header = $('#siteHeader');
        var backTop = $('#backTop');
        function onScroll() {
            var y = window.scrollY;
            if (header) header.classList.toggle('scrolled', y > 40);
            if (backTop) backTop.classList.toggle('show', y > 600);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        if (backTop) backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });

        // ---------- Mobile navigation ----------
        var toggle = $('.nav-toggle');
        var nav = $('#mainNav');
        if (toggle && nav) {
            var backdrop = document.createElement('div');
            backdrop.className = 'nav-backdrop';
            document.body.appendChild(backdrop);
            var setOpen = function (open) {
                nav.classList.toggle('open', open);
                backdrop.classList.toggle('show', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                document.body.classList.toggle('no-scroll', open);
            };
            toggle.addEventListener('click', function () { setOpen(!nav.classList.contains('open')); });
            backdrop.addEventListener('click', function () { setOpen(false); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
        }

        // ---------- Scroll reveal ----------
        var revealEls = $$('.reveal, .reveal-left, .reveal-right, .reveal-zoom');
        $$('.grid, .grid-3, .grid-4, .stats, .gallery-grid, .steps').forEach(function (group) {
            Array.prototype.forEach.call(group.children, function (child, i) {
                child.style.transitionDelay = Math.min(i * 0.09, 0.6) + 's';
            });
        });
        if ('IntersectionObserver' in window && !reduceMotion) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            revealEls.forEach(function (el) { io.observe(el); });
        } else {
            revealEls.forEach(function (el) { el.classList.add('visible'); });
        }
        // Remove the stagger delay after the element appears, so hover effects are instant
        revealEls.forEach(function (el) {
            el.addEventListener('transitionend', function handler(e) {
                if (e.propertyName === 'opacity' && el.classList.contains('visible')) {
                    el.style.transitionDelay = '';
                    el.removeEventListener('transitionend', handler);
                }
            });
        });

        // ---------- Animated counters ----------
        var counters = $$('[data-count]');
        function runCounter(el) {
            var target = parseInt(el.getAttribute('data-count'), 10) || 0;
            var suffix = el.getAttribute('data-suffix') || '';
            if (reduceMotion) { el.textContent = target.toLocaleString() + suffix; return; }
            var start = null, dur = 1800;
            function step(ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / dur, 1);
                var eased = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.floor(eased * target).toLocaleString() + suffix;
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }
        if ('IntersectionObserver' in window) {
            var cio = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { runCounter(en.target); cio.unobserve(en.target); }
                });
            }, { threshold: 0.5 });
            counters.forEach(function (c) { cio.observe(c); });
        } else {
            counters.forEach(runCounter);
        }

        // ---------- Hero parallax ----------
        var heroBg = $('.hero-bg');
        if (heroBg && !reduceMotion) {
            window.addEventListener('scroll', function () {
                var y = window.scrollY;
                if (y < window.innerHeight) heroBg.style.transform = 'translateY(' + (y * 0.3) + 'px)';
            }, { passive: true });
        }

        // ---------- Testimonials slider ----------
        $$('[data-slider]').forEach(function (slider) {
            var slides = $$('.t-slide', slider);
            var dots = $$('.t-dots button', slider);
            if (slides.length < 2) return;
            var idx = 0, timer;
            function go(n) {
                slides[idx].classList.remove('active'); dots[idx].classList.remove('active');
                idx = (n + slides.length) % slides.length;
                slides[idx].classList.add('active'); dots[idx].classList.add('active');
            }
            function auto() { clearInterval(timer); timer = setInterval(function () { go(idx + 1); }, 5500); }
            dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); auto(); }); });
            slider.addEventListener('mouseenter', function () { clearInterval(timer); });
            slider.addEventListener('mouseleave', auto);
            auto();
        });

        // ---------- AJAX add to cart ----------
        var cartCount = $('#cartCount');
        function updateCount(n) {
            if (!cartCount) return;
            cartCount.textContent = n;
            cartCount.classList.toggle('is-empty', !n);
            cartCount.classList.remove('bump'); void cartCount.offsetWidth; cartCount.classList.add('bump');
        }
        function flyToCart(img) {
            var cart = $('.cart-btn');
            if (!img || !cart || reduceMotion) return;
            var r1 = img.getBoundingClientRect(), r2 = cart.getBoundingClientRect();
            var clone = img.cloneNode();
            clone.style.cssText = 'position:fixed;z-index:3000;border-radius:50%;object-fit:cover;pointer-events:none;' +
                'left:' + (r1.left + r1.width / 2 - 40) + 'px;top:' + (r1.top + r1.height / 2 - 40) + 'px;width:80px;height:80px;' +
                'transition:all .8s cubic-bezier(.5,-0.3,.7,1);box-shadow:0 10px 30px rgba(0,0,0,.5)';
            document.body.appendChild(clone);
            requestAnimationFrame(function () {
                clone.style.left = (r2.left + r2.width / 2 - 10) + 'px';
                clone.style.top = (r2.top + r2.height / 2 - 10) + 'px';
                clone.style.width = '20px'; clone.style.height = '20px'; clone.style.opacity = '.4';
            });
            setTimeout(function () { clone.remove(); }, 850);
        }
        $$('.add-cart-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (!window.fetch || !window.FormData) return; // normal submit fallback
                e.preventDefault();
                if (navigator.onLine === false) {
                    toast('You appear to be offline. Please check your connection.', 'error');
                    return;
                }
                var btn = form.querySelector('button');
                var label = btn.querySelector('span');
                var fd = new FormData(form);
                fd.append('ajax', '1');
                btn.classList.add('loading');
                var ctrl = window.AbortController ? new AbortController() : null;
                var timer = ctrl ? setTimeout(function () { ctrl.abort(); }, 12000) : null;
                fetch(form.getAttribute('action'), {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    signal: ctrl ? ctrl.signal : undefined
                })
                    .then(function (r) {
                        if (timer) clearTimeout(timer);
                        if (!r.ok) throw new Error('HTTP ' + r.status);
                        return r.json();
                    })
                    .then(function (data) {
                        btn.classList.remove('loading');
                        if (data.ok) {
                            var card = form.closest('.food-card');
                            flyToCart(card ? card.querySelector('.food-img img') : null);
                            setTimeout(function () { updateCount(data.count); }, 700);
                            btn.classList.add('added');
                            if (label) label.textContent = 'Added';
                            setTimeout(function () { btn.classList.remove('added'); if (label) label.textContent = 'Add'; }, 1600);
                            toast(data.message, 'success');
                        } else {
                            toast(data.message || 'Could not add this item.', 'error');
                        }
                    })
                    .catch(function (err) {
                        if (timer) clearTimeout(timer);
                        btn.classList.remove('loading');
                        if (err && err.name === 'AbortError') {
                            toast('Connection is slow. Please try again.', 'error');
                        } else {
                            form.submit();
                        }
                    });
            });
        });

        // ---------- Cart page quantity buttons ----------
        $$('[data-qty-form]').forEach(function (form) {
            var input = form.querySelector('input[name="qty"]');
            form.querySelectorAll('[data-step]').forEach(function (b) {
                b.addEventListener('click', function () {
                    input.value = Math.max(0, Math.min(20, parseInt(input.value, 10) + parseInt(b.getAttribute('data-step'), 10)));
                    form.submit();
                });
            });
        });

        // ---------- Menu filters, search and category links ----------
        $$('[data-filter-group]').forEach(function (bar) {
            var buttons = $$('.filter-btn', bar);
            var targets = $$(bar.getAttribute('data-filter-group'));
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    buttons.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    var f = btn.getAttribute('data-filter');
                    targets.forEach(function (t) {
                        var show = f === 'all' || t.getAttribute('data-category') === f;
                        t.classList.toggle('is-hidden', !show);
                        if (show) $$('.reveal, .reveal-zoom', t).concat([t]).forEach(function (x) { x.classList.add('visible'); });
                    });
                    btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                });
            });
            // Open a category from the URL hash (e.g. menu.php#karahi)
            if (location.hash) {
                var pre = bar.querySelector('[data-filter="' + location.hash.slice(1) + '"]');
                if (pre) pre.click();
            }
        });

        var search = $('#menuSearch');
        if (search) {
            search.addEventListener('input', function () {
                var q = search.value.trim().toLowerCase();
                var any = false;
                $$('.menu-section').forEach(function (sec) {
                    var visible = 0;
                    $$('.food-card', sec).forEach(function (card) {
                        var match = !q || card.getAttribute('data-name').indexOf(q) !== -1 || card.textContent.toLowerCase().indexOf(q) !== -1;
                        card.classList.toggle('is-hidden', !match);
                        if (match) { visible++; card.classList.add('visible'); }
                    });
                    sec.classList.toggle('is-hidden', q !== '' && visible === 0);
                    if (visible) any = true;
                });
                if (q) {
                    $$('.filter-btn').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-filter') === 'all'); });
                    $$('.menu-section').forEach(function (s) { if (!s.classList.contains('is-hidden')) s.classList.remove('is-hidden'); });
                }
                var nr = $('#noResults');
                if (nr) nr.style.display = any ? 'none' : 'block';
            });
        }

        // ---------- Gallery lightbox ----------
        var items = $$('.gallery-item');
        if (items.length) {
            var lb = document.createElement('div');
            lb.className = 'lightbox';
            lb.innerHTML = '<button class="lightbox-close" aria-label="Close">&times;</button><button class="lightbox-nav prev" aria-label="Previous">&#8249;</button><img alt=""><button class="lightbox-nav next" aria-label="Next">&#8250;</button><div class="lightbox-cap"></div>';
            document.body.appendChild(lb);
            var lbImg = lb.querySelector('img'), lbCap = lb.querySelector('.lightbox-cap'), cur = 0;
            var visibleItems = function () { return items.filter(function (i) { return !i.classList.contains('is-hidden'); }); };
            function show(i) {
                var list = visibleItems();
                cur = (i + list.length) % list.length;
                var it = list[cur];
                lbImg.src = it.getAttribute('href');
                lbCap.textContent = it.getAttribute('data-title') || '';
            }
            items.forEach(function (it) {
                it.addEventListener('click', function (e) {
                    e.preventDefault();
                    show(visibleItems().indexOf(it));
                    lb.classList.add('open'); document.body.classList.add('no-scroll');
                });
            });
            function close() { lb.classList.remove('open'); document.body.classList.remove('no-scroll'); }
            lb.querySelector('.lightbox-close').addEventListener('click', close);
            lb.querySelector('.prev').addEventListener('click', function () { show(cur - 1); });
            lb.querySelector('.next').addEventListener('click', function () { show(cur + 1); });
            lb.addEventListener('click', function (e) { if (e.target === lb) close(); });
            document.addEventListener('keydown', function (e) {
                if (!lb.classList.contains('open')) return;
                if (e.key === 'Escape') close();
                if (e.key === 'ArrowLeft') show(cur - 1);
                if (e.key === 'ArrowRight') show(cur + 1);
            });
        }

        // ---------- Order tracker progress bar ----------
        var bar = $('.tracker .bar');
        if (bar) setTimeout(function () { bar.style.width = bar.getAttribute('data-width'); }, 300);
        $$('.progress span[data-width]').forEach(function (p) { setTimeout(function () { p.style.width = p.getAttribute('data-width'); }, 300); });

        // ---------- Checkout: payment wallet field + GPS ----------
        var walletRow = $('#walletRow');
        if (walletRow) {
            var sync = function () {
                var sel = $('input[name="payment"]:checked');
                walletRow.style.display = sel && sel.value !== 'cod' ? '' : 'none';
            };
            $$('input[name="payment"]').forEach(function (r) { r.addEventListener('change', sync); });
            sync();
        }
        var detectBtn = $('#detectLocation');
        if (detectBtn) {
            detectBtn.addEventListener('click', function () {
                var status = $('#locationStatus');
                if (!navigator.geolocation) { status.textContent = 'Your browser cannot detect location. Please type your address.'; return; }
                status.textContent = 'Detecting your location...';
                navigator.geolocation.getCurrentPosition(function (pos) {
                    $('#latitude').value = pos.coords.latitude.toFixed(7);
                    $('#longitude').value = pos.coords.longitude.toFixed(7);
                    status.textContent = '✓ Location captured. Our rider will see it on the map.';
                }, function () {
                    status.textContent = 'Could not get your location. Please allow location access, or type your address.';
                }, { enableHighAccuracy: true, timeout: 10000 });
            });
        }

        // ---------- Loading state on normal form submit ----------
        $$('form').forEach(function (form) {
            if (form.classList.contains('add-cart-form') || form.hasAttribute('data-qty-form')) return;
            form.addEventListener('submit', function () {
                var btn = form.querySelector('button[type="submit"]:not([name])');
                if (btn) setTimeout(function () { btn.disabled = true; btn.classList.add('loading'); }, 0);
            });
        });

        // ---------- Confirm dangerous actions ----------
        $$('[data-confirm]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
            });
        });
    });
})();
