( function( $, window ) {
	'use strict';

	if ( ! window.gsap || ! window.ScrollTrigger ) {
		return;
	}

	window.gsap.registerPlugin( window.ScrollTrigger );

	class CodexBentoCollageZoomHandler extends elementorModules.frontend.handlers.Base {
		onInit() {
			super.onInit();
			this.root = this.$element[ 0 ].querySelector( '.cbcz-widget' );
			this.destroyed = false;

			if ( ! this.root ) {
				return;
			}

			this.stage = this.root.querySelector( '.cbcz-stage' );
			this.items = Array.from( this.root.querySelectorAll( '.cbcz-item' ) );
			this.images = Array.from( this.root.querySelectorAll( '.cbcz-image' ) );
			this.overlay = this.root.querySelector( '.cbcz-overlay' );
			this.headline = this.root.querySelector( '.cbcz-headline' );
			this.settings = this.readSettings();
			this.resizeTimer = null;
			this.visibilityObserver = null;
			this.visibilityScrollHandler = null;
			this.visibilityFrame = null;
			this.nativeScrollHandler = null;
			this.nativeScrollFrame = null;
			this.nativeDistance = 0;
			this.nativeSmoothing = 0;
			this.progressTween = null;
			this.resizeHandler = this.onResize.bind( this );

			this.updateViewportWidth();
			window.addEventListener( 'resize', this.resizeHandler, { passive: true } );
			this.setup();

			this.waitForImages().then( () => {
				if ( ! this.destroyed ) {
					this.updateViewportWidth();
					this.setup();
				}
			} );
		}

		deferAnimationUntilStart() {
			const waitForStart = () => {
				if ( this.destroyed || ! this.root ) {
					return;
				}

				if ( this.visibilityFrame ) {
					window.cancelAnimationFrame( this.visibilityFrame );
				}

				this.visibilityFrame = window.requestAnimationFrame( () => {
					this.visibilityFrame = null;
					const bounds = this.root.getBoundingClientRect();

					if ( bounds.top <= 1 || bounds.bottom <= 0 ) {
						window.removeEventListener( 'scroll', this.visibilityScrollHandler );
						this.visibilityScrollHandler = null;
						this.buildAnimation();
					}
				} );
			};

			const bounds = this.root.getBoundingClientRect();
			if ( bounds.bottom > 0 && bounds.top < window.innerHeight ) {
				this.visibilityScrollHandler = waitForStart;
				window.addEventListener( 'scroll', this.visibilityScrollHandler, { passive: true } );
				waitForStart();
				return;
			}

			if ( typeof window.IntersectionObserver !== 'function' ) {
				this.buildAnimation();
				return;
			}

			this.visibilityObserver = new window.IntersectionObserver( ( entries ) => {
				if ( entries.some( ( entry ) => entry.isIntersecting ) ) {
					this.visibilityObserver.disconnect();
					this.visibilityObserver = null;
					this.visibilityScrollHandler = waitForStart;
					window.addEventListener( 'scroll', this.visibilityScrollHandler, { passive: true } );
					waitForStart();
				}
			}, { threshold: 0 } );
			this.visibilityObserver.observe( this.root );
		}

		readSettings() {
			try {
				return JSON.parse( this.root.getAttribute( 'data-cbcz-settings' ) || '{}' );
			} catch ( error ) {
				return {};
			}
		}

		updateViewportWidth() {
			const width = document.documentElement.clientWidth || window.innerWidth;
			this.root.style.setProperty( '--cbcz-viewport-width', `${ width }px` );
		}

		waitForImages() {
			return Promise.allSettled( this.images.map( ( image ) => {
				if ( image.complete ) {
					return image.decode ? image.decode().catch( () => undefined ) : Promise.resolve();
				}

				return new Promise( ( resolve ) => {
					image.addEventListener( 'load', resolve, { once: true } );
					image.addEventListener( 'error', resolve, { once: true } );
				} );
			} ) );
		}

		isEditor() {
			return document.body.classList.contains( 'elementor-editor-active' ) ||
				( window.elementorFrontend && typeof window.elementorFrontend.isEditMode === 'function' && window.elementorFrontend.isEditMode() );
		}

		layoutMetrics() {
			const styles = window.getComputedStyle( this.root );
			const documentWidth = document.documentElement.clientWidth || window.innerWidth;
			const width = Math.min( this.stage.clientWidth || documentWidth, documentWidth );
			const height = this.stage.clientHeight || window.innerHeight;
			const gap = Math.max( 0, parseFloat( styles.getPropertyValue( '--cbcz-gap' ) ) || 0 );
			const columnWidth = Math.max( 1, ( width - ( 2 * gap ) ) / 3 );
			const rowHeight = Math.max( 1, ( height - ( 3 * gap ) ) / 4 );
			const tallHeight = ( 2 * rowHeight ) + gap;
			const definitions = [
				{ column: 0, row: 0, rows: 2 },
				{ column: 1, row: 0, rows: 1 },
				{ column: 1, row: 1, rows: 2 },
				{ column: 2, row: 0, rows: 2 },
				{ column: 0, row: 2, rows: 1 },
				{ column: 2, row: 2, rows: 2 },
				{ column: 0, row: 3, rows: 1 },
				{ column: 1, row: 3, rows: 1 }
			];
			const initial = definitions.map( ( definition ) => ( {
				left: definition.column * ( columnWidth + gap ),
				top: definition.row * ( rowHeight + gap ),
				width: columnWidth,
				height: definition.rows === 2 ? tallHeight : rowHeight,
				rows: definition.rows
			} ) );
			const focus = initial[ 2 ];
			const focusCenter = {
				x: focus.left + ( focus.width / 2 ),
				y: focus.top + ( focus.height / 2 )
			};
			const finalTallHeight = height * ( Math.max( 100, Math.min( 140, Number( this.settings.finalHeight ) || 114 ) ) / 100 );
			const finalShortHeight = height * 0.495;
			const scaleX = width / focus.width;
			const scaleY = finalTallHeight / focus.height;
			const targets = initial.map( ( rectangle ) => {
				const centerX = rectangle.left + ( rectangle.width / 2 );
				const centerY = rectangle.top + ( rectangle.height / 2 );
				const targetCenterX = ( width / 2 ) + ( ( centerX - focusCenter.x ) * scaleX );
				const targetCenterY = ( height / 2 ) + ( ( centerY - focusCenter.y ) * scaleY );
				const targetHeight = rectangle.rows === 2 ? finalTallHeight : finalShortHeight;

				return {
					left: targetCenterX - ( width / 2 ),
					top: targetCenterY - ( targetHeight / 2 ),
					width,
					height: targetHeight
				};
			} );

			return { initial, targets };
		}

		setup() {
			this.cleanupAnimation();
			this.root.classList.remove( 'cbcz-widget--static', 'cbcz-widget--editor' );
			this.resetInlineStyles();

			if ( this.isEditor() ) {
				this.applyStaticState( true );
				return;
			}

			const mobileBehavior = this.settings.mobileBehavior || 'static';
			const minimumWidth = mobileBehavior === 'animate' ? 0 : 768;
			const animateQuery = minimumWidth > 0
				? `(min-width: ${ minimumWidth }px) and (prefers-reduced-motion: no-preference)`
				: '(prefers-reduced-motion: no-preference)';
			const staticQuery = minimumWidth > 0
				? `(max-width: ${ minimumWidth - 1 }px), (prefers-reduced-motion: reduce)`
				: '(prefers-reduced-motion: reduce)';

			this.media = window.gsap.matchMedia();
			this.media.add( animateQuery, () => {
				this.buildAnimation();
				return () => this.resetInlineStyles();
			} );
			this.media.add( staticQuery, () => {
				this.applyStaticState( false );
				return () => this.root.classList.remove( 'cbcz-widget--static' );
			} );
		}

		buildAnimation() {
			if ( ! this.stage || this.items.length !== 8 ) {
				return;
			}

			this.root.classList.remove( 'cbcz-widget--static', 'cbcz-widget--editor' );
			this.resetInlineStyles();

			const distance = Math.max( 200, Math.min( 600, Number( this.settings.scrollDistance ) || 300 ) );
			const headlineStart = Math.max( 0.4, Math.min( 0.9, Number( this.settings.headlineStart ) || 0.67 ) );
			const configuredSmoothing = Number( this.settings.continuity );
			const smoothing = Number.isFinite( configuredSmoothing ) && configuredSmoothing > 0
				? Math.max( 0.05, Math.min( 0.5, configuredSmoothing ) )
				: 0.18;
			const overlayStart = Math.max( 0, Math.min( 70, Number( this.settings.overlayStart ) || 0 ) ) / 100;
			const overlayEnd = Math.max( 0, Math.min( 70, Number( this.settings.overlayEnd ) || 18 ) ) / 100;
			const metrics = this.layoutMetrics();

			this.items.forEach( ( item, index ) => {
				window.gsap.set( item, {
					left: metrics.initial[ index ].left,
					top: metrics.initial[ index ].top,
					width: metrics.initial[ index ].width,
					height: metrics.initial[ index ].height,
					borderRadius: window.getComputedStyle( item ).borderRadius
				} );
			} );

			if ( this.overlay ) {
				window.gsap.set( this.overlay, { opacity: overlayStart } );
			}

			if ( this.headline ) {
				window.gsap.set( this.headline, { y: 72, scaleX: 1, scaleY: 1, opacity: 0 } );
			}

			this.timeline = window.gsap.timeline( { paused: true } );
			this.timeline.to(
				this.items,
				{
					left: ( index ) => metrics.targets[ index ].left,
					top: ( index ) => metrics.targets[ index ].top,
					width: ( index ) => metrics.targets[ index ].width,
					height: ( index ) => metrics.targets[ index ].height,
					borderRadius: 0,
					duration: 1,
					ease: 'none'
				},
				0
			);

			if ( this.overlay ) {
				this.timeline.to( this.overlay, { opacity: overlayEnd, duration: 1, ease: 'none' }, 0 );
			}

			if ( this.headline ) {
				this.timeline.to(
					this.headline,
					{
						y: 0,
						scaleX: 1,
						scaleY: 1,
						opacity: 1,
						duration: 1 - headlineStart,
						ease: 'none'
					},
					headlineStart
				);
			}

			this.timeline.pause( 0 );
			this.attachNativeScroll( distance, smoothing );
		}

		attachNativeScroll( distance, smoothing ) {
			this.nativeDistance = distance;
			this.nativeSmoothing = smoothing;
			this.nativeScrollHandler = () => {
				if ( this.nativeScrollFrame ) {
					return;
				}

				this.nativeScrollFrame = window.requestAnimationFrame( () => {
					this.nativeScrollFrame = null;
					this.updateNativeProgress();
				} );
			};

			window.addEventListener( 'scroll', this.nativeScrollHandler, { passive: true } );
			this.updateNativeProgress( true );
		}

		updateNativeProgress( immediate = false ) {
			if ( ! this.root || ! this.timeline || ! this.nativeDistance ) {
				return;
			}

			const scrollPosition = window.scrollY || window.pageYOffset || 0;
			const sectionTop = scrollPosition + this.root.getBoundingClientRect().top;
			const distancePixels = Math.max( 1, window.innerHeight * ( this.nativeDistance / 100 ) );
			const progress = Math.max( 0, Math.min( 1, ( scrollPosition - sectionTop ) / distancePixels ) );

			if ( this.progressTween ) {
				this.progressTween.kill();
				this.progressTween = null;
			}

			if ( ! immediate && this.nativeSmoothing > 0 ) {
				this.progressTween = window.gsap.to( this.timeline, {
					progress,
					duration: this.nativeSmoothing,
					ease: 'power2.out',
					overwrite: true,
					onUpdate: () => {
						this.root.dataset.cbczRendered = this.timeline.progress().toFixed( 4 );
					},
					onComplete: () => {
						this.progressTween = null;
					}
				} );
				return;
			}

			this.timeline.progress( progress ).pause();
			this.root.dataset.cbczRendered = progress.toFixed( 4 );
		}

		applyStaticState( editor ) {
			this.cleanupTimeline();
			this.resetInlineStyles();
			this.root.classList.add( editor ? 'cbcz-widget--editor' : 'cbcz-widget--static' );
			const metrics = this.layoutMetrics();

			this.items.forEach( ( item, index ) => {
				window.gsap.set( item, {
					left: metrics.targets[ index ].left,
					top: metrics.targets[ index ].top,
					width: metrics.targets[ index ].width,
					height: metrics.targets[ index ].height,
					borderRadius: 0
				} );
			} );

			if ( this.overlay ) {
				const overlayEnd = Math.max( 0, Math.min( 70, Number( this.settings.overlayEnd ) || 18 ) ) / 100;
				window.gsap.set( this.overlay, { opacity: overlayEnd } );
			}

			if ( this.headline ) {
				window.gsap.set( this.headline, { y: 0, scaleX: 1, scaleY: 1, opacity: 1 } );
			}
		}

		resetInlineStyles() {
			if ( this.items ) {
				this.items.forEach( ( item ) => window.gsap.set( item, { clearProps: 'left,top,width,height,borderRadius' } ) );
			}
			if ( this.overlay ) {
				window.gsap.set( this.overlay, { clearProps: 'opacity' } );
			}
			if ( this.headline ) {
				window.gsap.set( this.headline, { clearProps: 'transform,transformOrigin,opacity' } );
			}
		}

		cleanupTimeline() {
			if ( this.nativeScrollHandler ) {
				window.removeEventListener( 'scroll', this.nativeScrollHandler );
				this.nativeScrollHandler = null;
			}

			if ( this.nativeScrollFrame ) {
				window.cancelAnimationFrame( this.nativeScrollFrame );
				this.nativeScrollFrame = null;
			}

			this.nativeDistance = 0;

			if ( this.progressTween ) {
				this.progressTween.kill();
				this.progressTween = null;
			}

			if ( this.scrollTrigger ) {
				this.scrollTrigger.kill( true );
				this.scrollTrigger = null;
			}

			if ( this.timeline ) {
				this.timeline.kill();
				this.timeline = null;
			}
		}

		cleanupAnimation() {
			if ( this.visibilityObserver ) {
				this.visibilityObserver.disconnect();
				this.visibilityObserver = null;
			}
			if ( this.visibilityScrollHandler ) {
				window.removeEventListener( 'scroll', this.visibilityScrollHandler );
				this.visibilityScrollHandler = null;
			}
			if ( this.visibilityFrame ) {
				window.cancelAnimationFrame( this.visibilityFrame );
				this.visibilityFrame = null;
			}
			if ( this.media ) {
				this.media.revert();
				this.media = null;
			}
			this.cleanupTimeline();
		}

		onResize() {
			window.clearTimeout( this.resizeTimer );
			this.resizeTimer = window.setTimeout( () => {
				if ( ! this.destroyed ) {
					this.updateViewportWidth();
					this.setup();
				}
			}, 220 );
		}

		onDestroy() {
			this.destroyed = true;
			window.clearTimeout( this.resizeTimer );
			window.removeEventListener( 'resize', this.resizeHandler );
			this.cleanupAnimation();
			this.resetInlineStyles();
			if ( this.root ) {
				this.root.classList.remove( 'cbcz-widget--static', 'cbcz-widget--editor' );
			}
			super.onDestroy();
		}
	}

	window.CodexBentoCollageZoomHandler = CodexBentoCollageZoomHandler;

	$( window ).on( 'elementor/frontend/init', () => {
		const addHandler = ( $element ) => {
			elementorFrontend.elementsHandler.addHandler( CodexBentoCollageZoomHandler, { $element } );
		};

		elementorFrontend.hooks.addAction( 'frontend/element_ready/cbcz-bento-collage-zoom.default', addHandler );
	} );
}( jQuery, window ) );
