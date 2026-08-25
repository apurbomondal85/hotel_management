import './bootstrap';

const navigation = document.querySelector('.site-nav');

window.addEventListener('scroll', () => {
	navigation?.classList.toggle('scrolled', window.scrollY > 24);
}, { passive: true });

document.querySelectorAll('[data-scroll-to]').forEach((link) => {
	link.addEventListener('click', (event) => {
		const target = document.querySelector(link.dataset.scrollTo);
		if (!target) return;
		event.preventDefault();
		target.scrollIntoView({ behavior: 'smooth', block: 'start' });
	});
});

const bookingForm = document.querySelector('[data-booking-form]');
if (bookingForm) {
	const arrival = bookingForm.querySelector('[name="arrival"]');
	const departure = bookingForm.querySelector('[name="departure"]');
	const feedback = bookingForm.querySelector('.booking-feedback');
	const today = new Date();
	const formatDate = (date) => date.toISOString().split('T')[0];
	const defaultDeparture = new Date(today);
	defaultDeparture.setDate(today.getDate() + 3);
	arrival.min = formatDate(today);
	departure.min = formatDate(today);
	arrival.value ||= formatDate(today);
	departure.value ||= formatDate(defaultDeparture);

	arrival.addEventListener('change', () => {
		departure.min = arrival.value;
		if (departure.value && departure.value <= arrival.value) departure.value = '';
	});

	bookingForm.addEventListener('submit', (event) => {
		event.preventDefault();
		if (!arrival.value || !departure.value || departure.value <= arrival.value) {
			feedback.className = 'booking-feedback small text-danger';
			feedback.textContent = 'Please choose a check-out date after check-in.';
			return;
		}
		feedback.className = 'booking-feedback small text-success';
		feedback.textContent = 'Good news: rooms are available for these dates. Continue to select your room.';
	});
}

const contactForm = document.querySelector('[data-contact-form]');
contactForm?.addEventListener('submit', (event) => {
	event.preventDefault();
	const feedback = contactForm.querySelector('.contact-feedback');
	feedback.className = 'contact-feedback small mt-3 text-success';
	feedback.textContent = 'Thank you. Your message is ready for our reservations team.';
	contactForm.reset();
});
