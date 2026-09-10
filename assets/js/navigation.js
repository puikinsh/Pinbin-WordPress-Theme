/**
 * Pinbin navigation.
 *
 * Replaces 1.x's jQuery plugin that cloned the menu into a <select> element.
 * ~2kb, no dependencies, keyboard and screen-reader friendly.
 */
( function () {
	'use strict';

	/**
	 * Mobile menu panel.
	 */
	function initMobileNav() {
		var toggle = document.getElementById( 'nav-toggle' );
		var nav = document.getElementById( 'site-navigation' );

		if ( ! toggle || ! nav ) {
			return;
		}

		function setOpen( open ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			nav.classList.toggle( 'is-open', open );
		}

		toggle.addEventListener( 'click', function () {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		// Close on Escape and return focus to the button.
		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		// Close when focus or a click leaves the header.
		document.addEventListener( 'click', function ( event ) {
			if (
				toggle.getAttribute( 'aria-expanded' ) === 'true' &&
				! nav.contains( event.target ) &&
				! toggle.contains( event.target )
			) {
				setOpen( false );
			}
		} );

		// Reset state when the layout returns to desktop width.
		var desktop = window.matchMedia( '(min-width: 48em)' );
		var onChange = function ( event ) {
			if ( event.matches ) {
				setOpen( false );
			}
		};

		if ( desktop.addEventListener ) {
			desktop.addEventListener( 'change', onChange );
		} else if ( desktop.addListener ) {
			desktop.addListener( onChange );
		}
	}

	/**
	 * Submenus on touch devices.
	 *
	 * A parent link's first tap opens its submenu instead of navigating, so
	 * touch users can reach children of a linked parent item.
	 */
	function initTouchSubmenus() {
		if ( ! window.matchMedia( '(hover: none)' ).matches ) {
			return;
		}

		var parents = document.querySelectorAll(
			'.main-navigation .menu-item-has-children > a'
		);

		Array.prototype.forEach.call( parents, function ( link ) {
			link.addEventListener( 'click', function ( event ) {
				var item = link.parentNode;

				if ( ! item.classList.contains( 'is-expanded' ) ) {
					event.preventDefault();
					item.classList.add( 'is-expanded' );
				}
			} );
		} );
	}

	/**
	 * Keyboard access for horizontally scrolling code blocks.
	 */
	function initScrollableCodeBlocks() {
		var blocks = document.querySelectorAll( 'pre' );
		var label = ( window.pinbinL10n && window.pinbinL10n.codeBlock ) || 'Code block';

		function update() {
			Array.prototype.forEach.call( blocks, function ( pre ) {
				if ( pre.scrollWidth > pre.clientWidth ) {
					if ( ! pre.hasAttribute( 'tabindex' ) ) {
						pre.setAttribute( 'tabindex', '0' );
						pre.setAttribute( 'role', 'region' );
						pre.setAttribute( 'aria-label', label );
					}
				} else if ( '0' === pre.getAttribute( 'tabindex' ) ) {
					pre.removeAttribute( 'tabindex' );
					pre.removeAttribute( 'role' );
					pre.removeAttribute( 'aria-label' );
				}
			} );
		}

		update();

		var timer;
		window.addEventListener( 'resize', function () {
			window.clearTimeout( timer );
			timer = window.setTimeout( update, 150 );
		} );
	}

	function init() {
		initMobileNav();
		initTouchSubmenus();
		initScrollableCodeBlocks();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
