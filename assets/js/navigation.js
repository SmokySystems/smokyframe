(function () {
	var button = document.getElementById('st-nav-toggle');
	var nav = document.getElementById('st-primary-nav');

	if (!button || !nav) {
		return;
	}

	function setOpen(open) {
		button.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	}

	button.addEventListener('click', function () {
		setOpen(button.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			if (button.getAttribute('aria-expanded') === 'true') {
				setOpen(false);
				button.focus();
			}

			closeDropdowns(null);
		}
	});

	// Dropdowns that open on a click: the whole menu item, or a small arrow next to it.
	var type = nav.getAttribute('data-dropdown');

	function closeDropdowns(except) {
		nav.querySelectorAll('li.is-open').forEach(function (item) {
			if (!except || !item.contains(except)) {
				item.classList.remove('is-open');
				var toggle = item.querySelector(':scope > .dropdown-toggle');
				if (toggle) {
					toggle.setAttribute('aria-expanded', 'false');
				}
			}
		});
	}

	function toggleItem(item) {
		var open = !item.classList.contains('is-open');
		closeDropdowns(item);
		item.classList.toggle('is-open', open);
		var toggle = item.querySelector(':scope > .dropdown-toggle');
		if (toggle) {
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
	}

	if (type === 'click' || type === 'click-arrow') {
		nav.querySelectorAll('li.menu-item-has-children').forEach(function (item) {
			var link = item.querySelector(':scope > a');

			if (type === 'click-arrow') {
				var arrow = document.createElement('button');
				arrow.type = 'button';
				arrow.className = 'dropdown-toggle';
				arrow.setAttribute('aria-expanded', 'false');
				arrow.setAttribute('aria-label', link ? link.textContent.trim() : '');
				link.after(arrow);
				arrow.addEventListener('click', function () {
					toggleItem(item);
				});
			} else if (link) {
				link.addEventListener('click', function (event) {
					if (!button.offsetParent) {
						event.preventDefault();
						toggleItem(item);
					}
				});
			}
		});

		document.addEventListener('click', function (event) {
			if (!nav.contains(event.target)) {
				closeDropdowns(null);
			}
		});
	}
})();
