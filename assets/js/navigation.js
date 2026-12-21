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
		var desktop = window.matchMedia( '(min-width: 62em)' );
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
	 * In the desktop bar a parent link's first tap opens its submenu instead
	 * of navigating, so touch users can reach children of a linked parent
	 * item. Opening one closes the others, and a tap outside the menu or
	 * Escape closes them all.
	 *
	 * The mobile panel lists every submenu already, so there a tap on a
	 * parent link navigates straight away.
	 */
	function initTouchSubmenus() {
		if ( ! window.matchMedia( '(hover: none)' ).matches ) {
			return;
		}

		var nav = document.getElementById( 'site-navigation' );
		if ( ! nav ) {
			return;
		}

		var desktop = window.matchMedia( '(min-width: 62em)' );

		function closeAll( except ) {
			Array.prototype.forEach.call( nav.querySelectorAll( '.is-expanded' ), function ( item ) {
				if ( ! except || ! item.contains( except ) ) {
					item.classList.remove( 'is-expanded' );
				}
			} );
		}

		Array.prototype.forEach.call( nav.querySelectorAll( '.menu-item-has-children > a' ), function ( link ) {
			link.addEventListener( 'click', function ( event ) {
				var item = link.parentNode;

				if ( ! desktop.matches || item.classList.contains( 'is-expanded' ) ) {
					return;
				}

				event.preventDefault();
				closeAll( item );
				item.classList.add( 'is-expanded' );
			} );
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! nav.contains( event.target ) ) {
				closeAll();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				closeAll();
			}
		} );
	}

	/**
	 * Keep desktop submenus inside the window.
	 *
	 * Each nested level opens beside its parent, so a deep menu near the
	 * trailing edge ran off the screen and gave every page a horizontal
	 * scrollbar while it was open. When a submenu would overflow, it opens
	 * towards the other side instead.
	 */
	function initSubmenuEdges() {
		var nav = document.getElementById( 'site-navigation' );
		if ( ! nav ) {
			return;
		}

		var desktop = window.matchMedia( '(min-width: 62em)' );
		var rtl = 'rtl' === document.documentElement.dir;

		function place( event ) {
			var item = event.target.closest ? event.target.closest( '.menu-item-has-children' ) : null;
			if ( ! item || ! desktop.matches ) {
				return;
			}

			var submenu = item.querySelector( ':scope > .sub-menu' );
			if ( ! submenu ) {
				return;
			}

			item.classList.remove( 'submenu-flip' );
			var rect = submenu.getBoundingClientRect();
			var overflows = rtl ? rect.left < 0 : rect.right > document.documentElement.clientWidth;

			if ( rect.width && overflows ) {
				item.classList.add( 'submenu-flip' );
			}
		}

		nav.addEventListener( 'mouseover', place );
		nav.addEventListener( 'focusin', place );
		nav.addEventListener( 'click', place );
	}

	/**
	 * Keyboard access for regions that scroll.
	 *
	 * A code block that is wider than its column, and an overlaid gallery
	 * caption longer than core lets it grow, both scroll -- and a scrolling
	 * region nobody can focus cannot be read from the keyboard. Each one that
	 * actually overflows is made focusable (code blocks are also named as a
	 * region); the rest are left alone.
	 */
	function initScrollableRegions() {
		var l10n = window.pinbinL10n || {};
		var groups = [
			{
				nodes: document.querySelectorAll( 'pre' ),
				label: l10n.codeBlock || 'Code block',
			},
			{
				// A figcaption may not take a region role, and a label would
				// replace the caption text it should read out. Focus is enough.
				nodes: document.querySelectorAll( '.wp-block-gallery figure figcaption' ),
				label: null,
			},
		];

		function update() {
			groups.forEach( function ( group ) {
				Array.prototype.forEach.call( group.nodes, function ( node ) {
					var overflows = node.scrollWidth > node.clientWidth || node.scrollHeight > node.clientHeight;

					if ( overflows ) {
						if ( ! node.hasAttribute( 'tabindex' ) ) {
							node.setAttribute( 'tabindex', '0' );
							if ( group.label ) {
								node.setAttribute( 'role', 'region' );
								node.setAttribute( 'aria-label', group.label );
							}
						}
					} else if ( '0' === node.getAttribute( 'tabindex' ) ) {
						node.removeAttribute( 'tabindex' );
						if ( group.label ) {
							node.removeAttribute( 'role' );
							node.removeAttribute( 'aria-label' );
						}
					}
				} );
			} );
		}

		update();

		// Images load after DOMContentLoaded and change how much room captions have.
		window.addEventListener( 'load', update );

		var timer;
		window.addEventListener( 'resize', function () {
			window.clearTimeout( timer );
			timer = window.setTimeout( update, 150 );
		} );
	}

	function init() {
		initMobileNav();
		initTouchSubmenus();
		initSubmenuEdges();
		initScrollableRegions();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
