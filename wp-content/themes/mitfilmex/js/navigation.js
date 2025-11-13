/* global mitFilmexScreenReaderText */
/**
 * Theme navigation file.
 *
 */

(function ($) {
		let bodyElement, masthead, menuToggle, siteNavContain, siteMobileNavContain, siteNavigation;

		function initMainNavigation(container) {

			const dropDownToggleIconOff = '<i class="angle-arrow down dropdown-symbol"></i>';

			const dropdownToggle = $('<button />', {'class': 'dropdown-toggle', 'aria-expanded': false})
				.append(dropDownToggleIconOff)
				.append($('<span />', {'class': 'screen-reader-text', text: mitFilmexScreenReaderText.expand}));

			container.find('.menu-item-has-children > a, .page_item_has_children > a').after(dropdownToggle);

			// Set the active submenu dropdown toggle button initial state.
			container.find('.current-menu-ancestor > button')
				.addClass('toggled-on')
				.attr('aria-expanded', 'true')
				.find('.screen-reader-text')
				.text(mitFilmexScreenReaderText.collapse);
			// Set the active submenu initial state.
			//container.find( '.current-menu-ancestor > .sub-menu' ).addClass( 'toggled-on' );

			container.find('.dropdown-toggle').click(function (e) {
				let _this = $(this),
					screenReaderSpan = _this.find('.screen-reader-text');

				e.preventDefault();
				_this.toggleClass('toggled-on');
				bodyElement.toggleClass('mobile-menu-out');
				console.log(_this);
				_this.next('.children, .sub-menu').toggleClass('toggled-on');
				_this.attr('aria-expanded', _this.attr('aria-expanded') === 'false' ? 'true' : 'false');

				screenReaderSpan.text(screenReaderSpan.text() === mitFilmexScreenReaderText.expand ? mitFilmexScreenReaderText.collapse : mitFilmexScreenReaderText.expand);

				const dropdownSymbol = _this.find('.dropdown-symbol');

				const arrowToggle = (dropdownSymbol.hasClass('angle-arrow') && dropdownSymbol.hasClass('down')) ? "up" : "down";
				const arrowToggleHtml = '<i class="angle-arrow ' + arrowToggle + ' dropdown-symbol"></i>';

				_this.html(arrowToggleHtml);

				const allOtherToggleButtons = $('.dropdown-toggle').not($(this));

				allOtherToggleButtons.each(function () {

					if (!(_this.parent().parent().hasClass('sub-menu'))) {
						$(this).find('.dropdown-symbol').removeClass('up');
						$(this).find('.dropdown-symbol').addClass('down');
						$(this).removeClass('toggled-on');
						$(this).next('.sub-menu').removeClass('toggled-on');
					}

				});

				//_this.toggleClass( 'toggled-on' );
				//_this.next( '.sub-menu' ).toggleClass('toggled-on');
			});
		}

		initMainNavigation($('.main-navigation, .mobile-toggle-menu'));

		masthead = $('#masthead');
		menuToggle = masthead.find('.menu-toggle-button');
		siteNavContain = masthead.find('.main-navigation');
		siteNavigation = masthead.find('.main-navigation > div > ul');
		siteMobileNavContain = masthead.find('.mobile-toggle-menu');

		const mobileMenuCloseBtn = siteMobileNavContain.find('#mobile-toggle-menu-close-btn');


		// Return early if menuToggle is missing.
		if (!menuToggle.length) {
			return;
		}

		// Add an initial value for the attribute.
		menuToggle.attr('aria-expanded', 'false');
		bodyElement = $('body');

		$('#mobile-toggle-menu-close-btn, .menu-toggle-button').on('click.mitFilmex', function () {
			siteNavContain.toggleClass('toggled-on');
			siteMobileNavContain.toggleClass('toggled-on');
			bodyElement.toggleClass('nav-menu-active');

			mobileMenuCloseBtn.attr('aria-expanded', siteNavContain.hasClass('toggled-on'));
			$(this).attr('aria-expanded', siteNavContain.hasClass('toggled-on'));
			$(this).attr('aria-expanded', siteMobileNavContain.hasClass('toggled-on'));
		});

		// Return early if menuToggle is missing.
		if (!menuToggle.length) {
			return;
		}

		// Fix sub-menus for touch devices and better focus for hidden submenu items for accessibility.
		if (!siteNavigation.length || !siteNavigation.children().length) {
			return;
		}

		// Toggle `focus` class to allow submenu access on tablets.
		function toggleFocusClassTouchScreen() {
			if ('none' === $('.menu-toggle-button').css('display')) {

				$(document.body).on('touchstart.mitFilmex', function (e) {
					if (!$(e.target).closest('.mobile-toggle-menu li').length) {
						$('.mobile-toggle-menu li').removeClass('focus');
					}
				});

				siteNavigation.find('.menu-item-has-children > a, .page_item_has_children > a')
					.on('touchstart.mitFilmex', function (e) {
						var el = $(this).parent('li');

						if (!el.hasClass('focus')) {
							e.preventDefault();
							el.toggleClass('focus');
							el.siblings('.focus').removeClass('focus');
						}
					});

			} else {
				siteNavigation.find('.menu-item-has-children > a, .page_item_has_children > a').unbind('touchstart.mitFilmex');
			}
		}

		if ('ontouchstart' in window) {
			$(window).on('resize.mitFilmex', toggleFocusClassTouchScreen);
			toggleFocusClassTouchScreen();
		}

		siteNavigation.find('a').on('focus.mitFilmex blur.mitFilmex', function () {
			$(this).parents('.menu-item, .page_item').toggleClass('focus');
		});
	}
)
(jQuery);

