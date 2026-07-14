/* Front page interactions */
(function () {
	'use strict';

	function initMenu() {
		var toggle = document.querySelector('.menu-toggle');
		var nav = document.querySelector('.site-nav');
		if (!toggle || !nav) {
			return;
		}

		toggle.addEventListener('click', function () {
			var expanded = this.getAttribute('aria-expanded') === 'true';
			this.setAttribute('aria-expanded', String(!expanded));
			nav.classList.toggle('is-open');
			document.body.classList.toggle('menu-open');
		});
	}

	function initLocationTabs() {
		var buttons = document.querySelectorAll('.location-tab');
		if (!buttons.length) {
			return;
		}

		var data = {
			palmares: {
				city: 'Palmares',
				address: 'Av. Frei Caneca, 123 · Centro · Palmares - PE',
				hours: 'Segunda a sexta · 08:00 às 18:00',
				link: 'https://www.google.com/maps/search/?api=1&query=Av.+Frei+Caneca%2C+123%2C+Palmares%2C+PE'
			},
			catende: {
				city: 'Catende',
				address: 'Rua do Comércio, 45 · Centro · Catende - PE',
				hours: 'Segunda a sexta · 09:00 às 17:00',
				link: 'https://www.google.com/maps/search/?api=1&query=Rua+do+Com%C3%A9rcio%2C+45%2C+Catende%2C+PE'
			},
			caruaru: {
				city: 'Caruaru',
				address: 'Av. Agamenon Magalhães, 800 · Maurício de Nassau · Caruaru - PE',
				hours: 'Segunda a sábado · 08:30 às 19:00',
				link: 'https://www.google.com/maps/search/?api=1&query=Av.+Agamenon+Magalh%C3%A3es%2C+800%2C+Caruaru%2C+PE'
			}
		};

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var city = this.getAttribute('data-city');
				var info = data[city];
				if (!info) {
					return;
				}

				buttons.forEach(function (item) {
					item.classList.remove('is-active');
					item.setAttribute('aria-selected', 'false');
				});

				this.classList.add('is-active');
				this.setAttribute('aria-selected', 'true');

				var cityEl = document.getElementById('location-city');
				var addressEl = document.getElementById('location-address');
				var hoursEl = document.getElementById('location-hours');
				var linkEl = document.getElementById('location-link');

				if (cityEl) {
					cityEl.textContent = info.city;
				}
				if (addressEl) {
					addressEl.textContent = info.address;
				}
				if (hoursEl) {
					hoursEl.textContent = info.hours;
				}
				if (linkEl) {
					linkEl.setAttribute('href', info.link);
				}
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initMenu();
		initLocationTabs();
	});
})();
