/**
 * PME Inner Pages: review carousel, filters, lightbox and reveal animations.
 * The header, menu and footer behaviour comes from the PME Homepage plugin.
 */
(function () {
	'use strict';

	var doc = document;
	doc.documentElement.classList.add('pmi-js');

	var $ = function (sel, ctx) { return (ctx || doc).querySelector(sel); };
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); };

	/* ---------- Review carousels ---------- */
	$$('[data-carousel]').forEach(function (c) {
		var track = $('[data-track]', c);
		var prev = $('[data-prev]', c);
		var next = $('[data-next]', c);
		var bar = $('[data-progress]', c);
		if (!track) { return; }
		var step = function () {
			var slide = track.firstElementChild;
			return slide ? slide.getBoundingClientRect().width + 20 : track.clientWidth;
		};
		var update = function () {
			var max = track.scrollWidth - track.clientWidth;
			var pct = max > 0 ? track.scrollLeft / max : 1;
			var vis = track.scrollWidth ? track.clientWidth / track.scrollWidth : 1;
			if (bar) {
				bar.style.width = Math.max(vis * 100, 12) + '%';
				bar.style.transform = 'translateX(' + (pct * (1 / Math.max(vis, .01) - 1) * 100) + '%)';
			}
			if (prev) { prev.disabled = track.scrollLeft <= 4; }
			if (next) { next.disabled = track.scrollLeft >= max - 4; }
		};
		prev && prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
		next && next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
		track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); track.scrollBy({ left: step(), behavior: 'smooth' }); }
			if (e.key === 'ArrowLeft') { e.preventDefault(); track.scrollBy({ left: -step(), behavior: 'smooth' }); }
		});
		window.addEventListener('resize', update);
		update();
	});

	/* ---------- Spotlight review slider (auto-advances, arrows, dots, photo thumbnails) ---------- */
	$$('[data-spot]').forEach(function (spot) {
		var slides = $$('[data-slide]', spot);
		var dots = $$('[data-spot-dot]', spot);
		if (slides.length < 2) { $('.pmi-spot__controls', spot) && ($('.pmi-spot__controls', spot).hidden = true); return; }
		var cur = 0, timer = null, hold = 0;
		var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var go = function (i) {
			cur = (i + slides.length) % slides.length;
			slides.forEach(function (s, k) {
				var on = k === cur;
				s.classList.toggle('is-active', on);
				if (on) { s.removeAttribute('aria-hidden'); } else { s.setAttribute('aria-hidden', 'true'); }
				s.inert = !on;
			});
			dots.forEach(function (d, k) { d.classList.toggle('is-on', k === cur); d.setAttribute('aria-current', k === cur ? 'true' : 'false'); });
		};
		var stop = function () { clearInterval(timer); timer = null; };
		var start = function () {
			stop();
			if (still || hold > 0) { return; }
			timer = setInterval(function () {
				if (doc.hidden || $('.is-open', slides[cur])) { return; }
				go(cur + 1);
			}, 6500);
		};
		var pause = function () { hold++; stop(); };
		var resume = function () { hold = Math.max(0, hold - 1); start(); };
		$('[data-spot-prev]', spot).addEventListener('click', function () { go(cur - 1); start(); });
		$('[data-spot-next]', spot).addEventListener('click', function () { go(cur + 1); start(); });
		dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.getAttribute('data-spot-dot')); start(); }); });
		spot.addEventListener('mouseenter', pause);
		spot.addEventListener('mouseleave', resume);
		spot.addEventListener('focusin', pause);
		spot.addEventListener('focusout', function (e) { if (!spot.contains(e.relatedTarget)) { resume(); } });
		spot.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { go(cur + 1); }
			if (e.key === 'ArrowLeft') { go(cur - 1); }
		});
		// Swipe on touch screens.
		var x0 = null;
		spot.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
		spot.addEventListener('touchend', function (e) {
			if (x0 === null) { return; }
			var dx = e.changedTouches[0].clientX - x0; x0 = null;
			if (Math.abs(dx) > 50) { go(cur + (dx < 0 ? 1 : -1)); start(); }
		}, { passive: true });
		// Photo thumbnails swap the big photo.
		$$('[data-spot-thumb]', spot).forEach(function (t) {
			t.addEventListener('click', function () {
				var slide = t.closest('[data-slide]');
				var main = $('[data-spot-main]', slide);
				var im = $('img', main);
				im.removeAttribute('srcset');
				im.src = t.getAttribute('data-spot-thumb');
				main.setAttribute('data-lb-src', t.getAttribute('data-spot-thumb'));
				$$('[data-spot-thumb]', slide).forEach(function (o) { o.classList.toggle('is-on', o === t); });
			});
		});
		// Only run while the slider is on screen.
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (en) { if (en[0].isIntersecting) { start(); } else { stop(); } }, { threshold: 0.3 }).observe(spot);
		} else { start(); }
		go(0);
	});

	/* ---------- "Read more" on clamped reviews ---------- */
	var addReadMore = function () {
		$$('.pmi-review__text.is-clamped').forEach(function (q) {
			var p = $('p', q);
			if (!p || q.dataset.checked) { return; }
			q.dataset.checked = '1';
			if (p.scrollHeight - p.clientHeight > 4) {
				var b = doc.createElement('button');
				b.type = 'button';
				b.className = 'pmi-review__more';
				b.textContent = 'Read more';
				b.setAttribute('aria-expanded', 'false');
				b.addEventListener('click', function () {
					var open = q.classList.toggle('is-open');
					b.textContent = open ? 'Show less' : 'Read more';
					b.setAttribute('aria-expanded', String(open));
				});
				q.insertAdjacentElement('afterend', b);
			}
		});
	};
	if (doc.fonts && doc.fonts.ready) { doc.fonts.ready.then(addReadMore); } else { window.addEventListener('load', addReadMore); }

	/* ---------- Filters (galleries and review grid) ---------- */
	var setupFilter = function (bar, items) {
		$$('button', bar).forEach(function (btn) {
			btn.addEventListener('click', function () {
				var f = btn.getAttribute('data-filter');
				$$('button', bar).forEach(function (b) {
					var on = b === btn;
					b.classList.toggle('is-active', on);
					b.setAttribute('aria-pressed', String(on));
				});
				items().forEach(function (el) {
					var cats = (el.getAttribute('data-cat') || '').split(' ');
					el.classList.toggle('is-hidden', f !== 'all' && cats.indexOf(f) === -1);
				});
			});
		});
	};
	$$('[data-gallery]').forEach(function (g) {
		var bar = $('.pmi-filter', g);
		if (bar) { setupFilter(bar, function () { return $$('.pmi-gallery__item', g); }); }
	});
	var rf = $('[data-review-filter]');
	var rg = $('[data-review-grid]');
	if (rf && rg) { setupFilter(rf, function () { return $$('.pmi-review', rg); }); }

	$$('[data-jump-filter]').forEach(function (a) {
		a.addEventListener('click', function () {
			var b = $('#projects .pmi-filter [data-filter="' + a.getAttribute('data-jump-filter') + '"]');
			b && b.click();
		});
	});

	/* ---------- Lightbox ---------- */
	var lb = $('[data-lightbox]');
	if (lb) {
		var img = $('[data-lb-img]', lb);
		var cap = $('[data-lb-caption]', lb);
		var list = [];
		var idx = 0;
		var last = null;
		var show = function (i) {
			idx = (i + list.length) % list.length;
			var el = list[idx];
			img.src = el.getAttribute('data-lb-src');
			img.alt = el.getAttribute('data-lb-caption') || '';
			cap.textContent = el.getAttribute('data-lb-caption') || '';
		};
		var openLb = function (el) {
			var review = el.closest('.pmi-review, .pmi-spot__slide');
			var scope = (review && review.querySelectorAll('[data-lb-src]').length > 1) ? review : (el.closest('[data-gallery]') || doc);
			list = $$('[data-lb-src]', scope).filter(function (x) { return !x.closest('.is-hidden'); });
			last = el;
			show(list.indexOf(el));
			lb.hidden = false;
			doc.body.classList.add('pmi-lock');
			$('[data-lb-close]', lb).focus();
		};
		var closeLb = function () {
			lb.hidden = true;
			doc.body.classList.remove('pmi-lock');
			img.src = 'data:image/gif;base64,R0lGODlhAQABAAAAACw=';
			last && last.focus();
		};
		doc.addEventListener('click', function (e) {
			var t = e.target.closest('[data-lb-src]');
			if (t) { e.preventDefault(); openLb(t); }
		});
		$('[data-lb-close]', lb).addEventListener('click', closeLb);
		$('[data-lb-prev]', lb).addEventListener('click', function () { show(idx - 1); });
		$('[data-lb-next]', lb).addEventListener('click', function () { show(idx + 1); });
		lb.addEventListener('click', function (e) { if (e.target === lb) { closeLb(); } });
		doc.addEventListener('keydown', function (e) {
			if (lb.hidden) { return; }
			if (e.key === 'Escape') { closeLb(); }
			if (e.key === 'ArrowLeft') { show(idx - 1); }
			if (e.key === 'ArrowRight') { show(idx + 1); }
			if (e.key === 'Tab') {
				var f = $$('button', lb);
				if (e.shiftKey && doc.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
				else if (!e.shiftKey && doc.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
			}
		});
	}

	/* ---------- Reveal on scroll + counters ---------- */
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var countUp = function (el) {
		var end = parseInt(el.getAttribute('data-count'), 10);
		if (reduce || !end) { return; }
		var t0 = null;
		var fmt = new Intl.NumberFormat('en-AU');
		var tick = function (t) {
			if (!t0) { t0 = t; }
			var p = Math.min((t - t0) / 1400, 1);
			el.textContent = fmt.format(Math.round(end * (1 - Math.pow(1 - p, 3))));
			if (p < 1) { window.requestAnimationFrame(tick); }
		};
		window.requestAnimationFrame(tick);
	};
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting) {
					en.target.classList.add('is-in');
					$$('[data-count]', en.target).forEach(countUp);
					io.unobserve(en.target);
				}
			});
		}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
		$$('.pmi-reveal').forEach(function (el) { io.observe(el); });
	} else {
		$$('.pmi-reveal').forEach(function (el) { el.classList.add('is-in'); });
	}
})();
