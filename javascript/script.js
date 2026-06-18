/**
 * Front-end JavaScript
 */

const initMobileNav = () => {
	const toggle = document.querySelector('.vgs-nav-toggle');
	const menu = document.querySelector('#primary-menu');

	if (!toggle || !menu) {
		return;
	}

	toggle.addEventListener('click', () => {
		const isOpen = menu.classList.toggle('hidden') === false;
		toggle.setAttribute('aria-expanded', String(isOpen));
	});
};

const initHeroSlider = () => {
	const slider = document.querySelector('.vgs-hero-slider');

	if (!slider) {
		return;
	}

	const slides = Array.from(slider.querySelectorAll('.vgs-hero-slide'));
	const dots = Array.from(slider.querySelectorAll('.vgs-hero-slider__dot'));
	const prev = slider.querySelector('.vgs-hero-slider__prev');
	const next = slider.querySelector('.vgs-hero-slider__next');

	if (slides.length <= 1) {
		return;
	}

	let current = 0;
	let timerId = null;

	const showSlide = (index) => {
		current = (index + slides.length) % slides.length;

		slides.forEach((slide, slideIndex) => {
			const isActive = slideIndex === current;
			slide.classList.toggle('is-active', isActive);
			slide.hidden = !isActive;
		});

		dots.forEach((dot, dotIndex) => {
			dot.classList.toggle('is-active', dotIndex === current);
			dot.classList.toggle('bg-white', dotIndex === current);
			dot.classList.toggle('bg-white/50', dotIndex !== current);
		});
	};

	const nextSlide = () => showSlide(current + 1);
	const prevSlide = () => showSlide(current - 1);

	const restartAutoplay = () => {
		if (timerId) {
			window.clearInterval(timerId);
		}

		timerId = window.setInterval(nextSlide, 6000);
	};

	prev?.addEventListener('click', () => {
		prevSlide();
		restartAutoplay();
	});

	next?.addEventListener('click', () => {
		nextSlide();
		restartAutoplay();
	});

	dots.forEach((dot) => {
		dot.addEventListener('click', () => {
			const target = Number(dot.dataset.slideTo);
			showSlide(target);
			restartAutoplay();
		});
	});

	restartAutoplay();
};

document.addEventListener('DOMContentLoaded', () => {
	initMobileNav();
	initHeroSlider();
});
