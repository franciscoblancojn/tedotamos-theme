/**
 * TeDotamos V1: slides del hero de la portada (TeDotamos_Template_V1::render_hero_home()).
 *
 * Cada slide = un fondo (.tdt-hero__slides > .tdt-hero__slide) y un texto (.tdt-hero__panels >
 * .tdt-hero__panel) con el mismo índice; se alternan a la vez con un fundido (la transición está en
 * css/templates/v1.css) cada data-interval segundos. Los puntos permiten elegir un slide. Los textos
 * ocultos llevan aria-hidden + inert para que no se lean ni reciban foco. Se pausa con la pestaña
 * oculta o con el ratón/foco encima, y no avanza solo si el usuario pidió reducir el movimiento.
 */
(function () {
	'use strict';

	function init(hero) {
		var wrap = hero.querySelector('.tdt-hero__slides');
		var slides = wrap ? wrap.querySelectorAll('.tdt-hero__slide') : [];
		var panels = hero.querySelectorAll('.tdt-hero__panel');
		var dots = hero.querySelectorAll('.tdt-hero__dot');
		if (slides.length < 2) {
			return;
		}

		var delay = Math.max(3, parseInt(wrap.getAttribute('data-interval'), 10) || 6) * 1000;
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var current = 0;
		var timer = null;
		var hover = false;

		function load(slide) {
			var img = slide && slide.querySelector('img');
			if (img) {
				img.removeAttribute('loading');
			}
		}

		function show(index) {
			current = (index + slides.length) % slides.length;
			for (var i = 0; i < slides.length; i++) {
				var active = i === current;
				slides[i].classList.toggle('is-active', active);
				if (panels[i]) {
					panels[i].classList.toggle('is-active', active);
					if (active) {
						panels[i].removeAttribute('aria-hidden');
						panels[i].removeAttribute('inert');
						panels[i].inert = false;
					} else {
						panels[i].setAttribute('aria-hidden', 'true');
						panels[i].setAttribute('inert', '');
						panels[i].inert = true;
					}
				}
				if (dots[i]) {
					dots[i].classList.toggle('is-active', active);
					if (active) {
						dots[i].setAttribute('aria-current', 'true');
					} else {
						dots[i].removeAttribute('aria-current');
					}
				}
			}
			load(slides[current]);
			// Precarga la siguiente para que el fundido no muestre una imagen a medio cargar.
			load(slides[(current + 1) % slides.length]);
		}

		function stop() {
			if (timer) {
				clearInterval(timer);
				timer = null;
			}
		}

		function start() {
			stop();
			if (!reduce && !document.hidden && !hover) {
				timer = setInterval(function () {
					show(current + 1);
				}, delay);
			}
		}

		for (var d = 0; d < dots.length; d++) {
			dots[d].addEventListener('click', (function (index) {
				return function () {
					show(index);
					start();
				};
			})(d));
		}

		// Pausa mientras se lee o se va a pulsar un botón.
		var content = hero.querySelector('.tdt-hero__panels');
		if (content) {
			content.addEventListener('mouseenter', function () {
				hover = true;
				stop();
			});
			content.addEventListener('mouseleave', function () {
				hover = false;
				start();
			});
			content.addEventListener('focusin', function () {
				hover = true;
				stop();
			});
			content.addEventListener('focusout', function () {
				hover = false;
				start();
			});
		}

		document.addEventListener('visibilitychange', function () {
			if (document.hidden) {
				stop();
			} else {
				start();
			}
		});

		show(0);
		start();
	}

	function boot() {
		var heroes = document.querySelectorAll('.tdt-hero--home');
		for (var i = 0; i < heroes.length; i++) {
			init(heroes[i]);
		}
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
