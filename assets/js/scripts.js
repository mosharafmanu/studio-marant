/**
 * Carousel and UI initialization
 *
 * Trip showcase, testimonials, why choose us, latest news, FAQ accordion,
 * and video autoplay behaviors
 *
 * @package Studio_Marant
 */

// Dynamic header offset calculation
jQuery(document).ready(function($) {

	function updateHeaderOffset() {
		const header = $('.site-header');
		if (header.length) {
			const headerHeight = header.outerHeight();
			document.documentElement.style.setProperty('--header-offset', headerHeight + 'px');
		}
	}

	// Update on load
	updateHeaderOffset();

	// Update on resize (header height might change)
	let headerResizeTimer;
	$(window).on('resize', function() {
		clearTimeout(headerResizeTimer);
		headerResizeTimer = setTimeout(updateHeaderOffset, 100);
	});

	// Update after fonts load (header height might change)
	$(window).on('load', function() {
		setTimeout(updateHeaderOffset, 200);
	});
});

// Header Scroll Class
jQuery(document).ready(function($) {
	const header = $('.site-header');

	// Only run if header exists
	if (!header.length) {
		return;
	}

	const scrollThreshold = 30; // Pixels to scroll before changing header

	function handleHeaderScroll() {
		const scrollTop = $(window).scrollTop();

		if (scrollTop > scrollThreshold) {
			header.addClass('is-scrolled');
		} else {
			header.removeClass('is-scrolled');
		}
	}

	// Check on load
	handleHeaderScroll();

	// Check on scroll
	$(window).on('scroll', function() {
		handleHeaderScroll();
	});
});


// Global stage padding right - Add classes to elements with class="js-stage-padding"
jQuery(document).ready(function($) {
	function toggleStagePaddingClasses() {
		const elements = $('.js-stage-padding');
		if ($(window).width() <= 767) {
			elements.addClass('stagePaddingRight itemMargin');
		} else {
			elements.removeClass('stagePaddingRight itemMargin');
		}
	}

	// Initial check
	toggleStagePaddingClasses();

	// Update on resize
	let stagePaddingTimer;
	$(window).on('resize', function() {
		clearTimeout(stagePaddingTimer);
		stagePaddingTimer = setTimeout(toggleStagePaddingClasses, 100);
	});
});


// Stage Padding Carousel (Mobile Only)
jQuery(document).ready(function($) {

	/**
	 * Set equal height for all cards in carousel
	 */
	function setEqualHeight() {
		if (window.innerWidth < 768) {
			$('.js-stage-padding').each(function() {
				const $carousel = $(this);
				let maxHeight = 0;

				// Find cards - supports both .card and .icon-card classes
				const $cards = $carousel.find('.card, .icon-card, .project-card');

				// Reset heights first
				$cards.css('height', '');

				// Calculate max height
				$cards.each(function() {
					maxHeight = Math.max(maxHeight, $(this).outerHeight());
				});

				// Apply equal height
				$cards.css('height', maxHeight + 'px');
			});
		} else {
			// Reset heights on desktop
			$('.js-stage-padding .card, .js-stage-padding .icon-card, .js-stage-padding .project-card').css('height', '');
		}
	}

	/**
	 * Initialize stage padding carousel
	 */
	function initStagePaddingCarousel() {
		// Exclude grids that have their own carousels
		const $carousel = $('.js-stage-padding').not('.latest-news-grid, .related-projects-grid, .logo-showcase-grid');

		if (!$carousel.length) {
			return;
		}

		if (window.innerWidth < 768) {
			if (!$carousel.hasClass('slick-initialized')) {
				$carousel.slick({
					dots: false,
					arrows: false,
					infinite: true,
					speed: 300,
					slidesToShow: 1,
					slidesToScroll: 1,
					adaptiveHeight: false,
					onSetPosition: function() {
						setEqualHeight();
					}
				});

				// Call setEqualHeight after initialization
				setTimeout(setEqualHeight, 100);
			}
		} else {
			if ($carousel.hasClass('slick-initialized')) {
				$carousel.slick('unslick');
				// Reset heights when unslicking
				$('.js-stage-padding .card, .js-stage-padding .icon-card, .js-stage-padding .project-card').css('height', '');
			}
		}
	}

	// Initialize on load with delay to ensure DOM is ready
	setTimeout(initStagePaddingCarousel, 100);

	// Re-initialize on resize
	let carouselResizeTimer;
	$(window).on('resize', function() {
		clearTimeout(carouselResizeTimer);
		carouselResizeTimer = setTimeout(initStagePaddingCarousel, 250);
	});
});


// Video autoplay on scroll
document.addEventListener('DOMContentLoaded', function () {
    const videoContainers = document.querySelectorAll('.autoplay-video');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const video = entry.target.querySelector('video');
                if (!video) {
                    return;
                }

                if (entry.isIntersecting) {
                    video.currentTime = 0;
                    video.play().catch((error) => {
                        console.error('Video autoplay failed:', error);
                    });
                } else {
                    video.pause();
                }
            });
        },
        {
            threshold: 0.5,
        }
    );

    videoContainers.forEach((container) => {
        observer.observe(container);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const carouselInstances = new WeakMap();

    const normalizeIndex = (index, total) => {
        if (!total) {
            return 0;
        }

        return ((index % total) + total) % total;
    };

    const createCenteredCarousel = (hero) => {
        const lists = Array.from(hero.querySelectorAll('.landing-hero__project-list'));
        const sourceItems = lists[0] ? Array.from(lists[0].querySelectorAll('.landing-hero__project-item')) : [];
        const items = Array.from(hero.querySelectorAll('.landing-hero__project-item'));
        const track = hero.querySelector('.landing-hero__project-track');

        if (!lists.length || !sourceItems.length || !items.length || !track) {
            return null;
        }

        const itemCount = sourceItems.length;
        const middleSetIndex = Math.max(0, Math.floor(lists.length / 2) - 1);
        const transition = 'transform 520ms cubic-bezier(0.76, 0, 0.24, 1)';
        const shouldAutoplay = hero.dataset.centeredCarouselAutoplay !== 'false';
        const allowClickNavigation = hero.dataset.centeredCarouselClick !== 'false';
        let activeIndex = itemCount * middleSetIndex;
        let autoplayTimer = null;
        let resizeFrame = null;

        const isMobileLayout = () => window.matchMedia('(max-width: 767px)').matches;

        const getNearestVisibleIndex = () => {
            const mobileLayout = isMobileLayout();
            const viewportCenter = mobileLayout ? window.innerHeight / 2 : window.innerWidth / 2;
            let nearestIndex = activeIndex;
            let nearestDistance = Number.POSITIVE_INFINITY;

            items.forEach((item, index) => {
                const rect = item.getBoundingClientRect();
                const itemCenter = mobileLayout ? rect.top + (rect.height / 2) : rect.left + (rect.width / 2);
                const distance = Math.abs(itemCenter - viewportCenter);

                if (distance < nearestDistance) {
                    nearestDistance = distance;
                    nearestIndex = index;
                }
            });

            return nearestIndex;
        };

        const getLoopedIndex = (index) => {
            const sourceIndex = normalizeIndex(index, itemCount);

            return (itemCount * middleSetIndex) + sourceIndex;
        };

        const centerIndex = (index, animate = true) => {
            activeIndex = index;

            items.forEach((item, index) => {
                item.classList.toggle('is-active', index === activeIndex);
                item.classList.toggle('is-prev', index === activeIndex - 1);
                item.classList.toggle('is-next', index === activeIndex + 1);
            });

            const heroRect = hero.getBoundingClientRect();
            const activeRect = items[activeIndex].getBoundingClientRect();
            const mobileLayout = isMobileLayout();
            const itemSize = mobileLayout ? activeRect.height || heroRect.height : activeRect.width || heroRect.width;
            const containerSize = mobileLayout ? heroRect.height : heroRect.width;
            const offset = (containerSize / 2) - (itemSize / 2) - (activeIndex * itemSize);

            track.style.transition = animate ? transition : 'none';
            track.style.transform = mobileLayout ? `translate3d(0, ${offset}px, 0)` : `translate3d(${offset}px, 0, 0)`;
        };

        const scheduleUpdate = () => {
            window.cancelAnimationFrame(resizeFrame);
            resizeFrame = window.requestAnimationFrame(() => centerIndex(activeIndex, false));
        };

        const normalizeLoopPosition = () => {
            const loopedIndex = getLoopedIndex(activeIndex);

            if (loopedIndex === activeIndex) {
                return;
            }

            centerIndex(loopedIndex, false);
        };

        const advance = () => {
            if (hero.closest('.is-preview-active')) {
                return;
            }

            const nextIndex = activeIndex + 1 >= items.length ? getLoopedIndex(activeIndex + 1) : activeIndex + 1;

            centerIndex(nextIndex);

            window.setTimeout(normalizeLoopPosition, 560);
        };

        const startAutoplay = () => {
            if (!shouldAutoplay) {
                return;
            }

            window.clearInterval(autoplayTimer);
            autoplayTimer = window.setInterval(advance, 5000);
        };

        items.forEach((item, index) => {
            item.addEventListener('click', (event) => {
                if (!hero.classList.contains('is-centered-carousel')) {
                    return;
                }

                if (index === activeIndex) {
                    return;
                }

                if (!allowClickNavigation) {
                    event.preventDefault();
                    event.stopPropagation();
                    return;
                }

                event.preventDefault();
                event.stopPropagation();
                centerIndex(index);
                window.setTimeout(normalizeLoopPosition, 560);
                startAutoplay();
            });
        });

        const activate = (preferredIndex) => {
            if (isMobileLayout() && hero.dataset.mobileNativeScroll === 'true') {
                return;
            }

            const centeredIndex = typeof preferredIndex === 'number' ? preferredIndex : getNearestVisibleIndex();

            hero.classList.add('is-centered-carousel');
            centerIndex(centeredIndex, false);
            window.setTimeout(normalizeLoopPosition, 20);
            startAutoplay();
            window.addEventListener('resize', scheduleUpdate);
        };

        const isActiveTrigger = (trigger) => {
            if (!hero.classList.contains('is-centered-carousel')) {
                return true;
            }

            const item = trigger.closest('.landing-hero__project-item');

            return item ? item.classList.contains('is-active') : true;
        };

        return {
            activate,
            isActiveTrigger,
        };
    };

    const getCarousel = (hero) => {
        if (!hero) {
            return null;
        }

        let instance = carouselInstances.get(hero);

        if (!instance) {
            instance = createCenteredCarousel(hero);

            if (instance) {
                carouselInstances.set(hero, instance);
            }
        }

        return instance;
    };

    window.studioMarantCenteredCarousel = {
        activate(hero, preferredIndex) {
            const instance = getCarousel(hero);

            if (instance) {
                instance.activate(preferredIndex);
            }
        },
        isActiveTrigger(trigger) {
            const hero = trigger.closest('[data-centered-carousel]');
            const instance = getCarousel(hero);

            return instance ? instance.isActiveTrigger(trigger) : true;
        },
    };

    document.querySelectorAll('[data-centered-carousel="always"]').forEach((hero) => {
        window.studioMarantCenteredCarousel.activate(hero);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const entry = document.querySelector('[data-studio-entry]');

    if (!entry) {
        return;
    }

    const revealLinks = entry.querySelectorAll('[data-entry-reveal]');
    const preview = entry.querySelector('[data-project-hover-preview]');
    const previewImage = preview ? preview.querySelector('.project-hover-preview__image') : null;
    const previewTitle = preview ? preview.querySelector('.project-hover-preview__title') : null;
    const mobileProjectPreview = entry.querySelector('[data-home-mobile-project-preview]');
    const mobileProjectPreviewImage = mobileProjectPreview ? mobileProjectPreview.querySelector('.home-mobile-project-preview__image') : null;
    const mobileProjectPreviewImageLink = mobileProjectPreview ? mobileProjectPreview.querySelector('[data-home-mobile-project-image-link]') : null;
    const mobileProjectPreviewTitle = mobileProjectPreview ? mobileProjectPreview.querySelector('.home-mobile-project-preview__title') : null;
    const mobileProjectPreviewLink = mobileProjectPreview ? mobileProjectPreview.querySelector('.home-mobile-project-preview__link') : null;
    const revealedCarousel = entry.querySelector('[data-centered-carousel="revealed"]');
    const mobileMenuToggle = entry.querySelector('[data-home-mobile-menu-toggle]');
    const mobileMenuLabel = entry.querySelector('[data-home-mobile-menu-label]');
    let previewHoverLocked = false;

    const hidePreview = () => {
        if (!preview) {
            return;
        }

        preview.classList.remove('is-active');
        entry.classList.remove('is-preview-active');
        preview.setAttribute('aria-hidden', 'true');
    };

    const isMobileHome = () => window.matchMedia('(max-width: 767px)').matches;

    const showMobileProjectPreview = (link) => {
        if (!mobileProjectPreview || !mobileProjectPreviewImage || !mobileProjectPreviewImageLink || !mobileProjectPreviewTitle || !mobileProjectPreviewLink) {
            return;
        }

        const previewSrc = link.dataset.previewImage || '';
        const previewSrcset = link.dataset.previewSrcset || '';
        const previewSizes = link.dataset.previewSizes || '';
        const title = link.dataset.previewTitle || '';

        if (!previewSrc) {
            return;
        }

        mobileProjectPreviewImage.src = previewSrc;
        mobileProjectPreviewImage.srcset = previewSrcset;
        mobileProjectPreviewImage.sizes = previewSizes;
        mobileProjectPreviewImage.alt = title;
        mobileProjectPreviewImageLink.href = link.href;
        mobileProjectPreviewTitle.textContent = title;
        mobileProjectPreviewLink.href = link.href;
        mobileProjectPreview.classList.add('is-active');
        entry.classList.add('is-mobile-project-preview-open');
        mobileProjectPreview.setAttribute('aria-hidden', 'false');
    };

    revealLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (entry.classList.contains('is-home-revealed')) {
                if (isMobileHome()) {
                    event.preventDefault();
                    entry.classList.remove('is-mobile-menu-open');

                    if (mobileMenuToggle) {
                        mobileMenuToggle.setAttribute('aria-expanded', 'false');
                    }

                    if (mobileMenuLabel) {
                        mobileMenuLabel.textContent = 'Menu';
                    }

                    showMobileProjectPreview(link);
                }

                return;
            }

            event.preventDefault();
            previewHoverLocked = true;
            entry.classList.add('is-home-revealed');
            hidePreview();

            if (window.studioMarantCenteredCarousel && revealedCarousel && !window.matchMedia('(max-width: 767px)').matches) {
                window.studioMarantCenteredCarousel.activate(revealedCarousel);
            }
        });

        link.addEventListener('mouseenter', () => {
            if (previewHoverLocked) {
                if (window.studioMarantCenteredCarousel && !window.studioMarantCenteredCarousel.isActiveTrigger(link)) {
                    previewHoverLocked = false;
                }

                return;
            }

            if (!entry.classList.contains('is-home-revealed') || !preview || !previewImage || !previewTitle) {
                return;
            }

            if (window.studioMarantCenteredCarousel && !window.studioMarantCenteredCarousel.isActiveTrigger(link)) {
                return;
            }

            const previewSrc = link.dataset.previewImage || '';
            const previewSrcset = link.dataset.previewSrcset || '';
            const previewSizes = link.dataset.previewSizes || '';
            const title = link.dataset.previewTitle || '';

            if (!previewSrc) {
                return;
            }

            previewImage.src = previewSrc;
            previewImage.srcset = previewSrcset;
            previewImage.sizes = previewSizes;
            previewImage.alt = title;
            previewTitle.textContent = title;
            preview.classList.add('is-active');
            entry.classList.add('is-preview-active');
            preview.setAttribute('aria-hidden', 'false');
        });

        link.addEventListener('mouseleave', () => {
            hidePreview();
        });
    });

    if (revealedCarousel) {
        revealedCarousel.addEventListener('mouseleave', () => {
            previewHoverLocked = false;
            hidePreview();
        });
    }

    if (preview) {
        preview.addEventListener('mouseenter', hidePreview);
    }

    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            const isOpen = entry.classList.toggle('is-mobile-menu-open');

            entry.classList.remove('is-mobile-project-preview-open');

            if (mobileProjectPreview) {
                mobileProjectPreview.classList.remove('is-active');
                mobileProjectPreview.setAttribute('aria-hidden', 'true');
            }

            mobileMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (mobileMenuLabel) {
                mobileMenuLabel.textContent = isOpen ? 'Close' : 'Menu';
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const project = document.querySelector('[data-single-project]');

    if (!project) {
        return;
    }

    const preview = project.querySelector('[data-single-project-preview]');
    const previewImage = preview ? preview.querySelector('.single-project-preview__image') : null;
    const previewImageWrap = preview ? preview.querySelector('.single-project-preview__image-wrap') : null;
    const triggers = project.querySelectorAll('[data-single-project-preview-trigger]');
    const galleryScroller = project.querySelector('.single-project-gallery .landing-hero__marquee');
    const gallerySourceList = project.querySelector('.single-project-gallery .landing-hero__project-list');
    const readMoreButton = project.querySelector('[data-single-project-read-more]');
    const closeButton = project.querySelector('[data-single-project-close]');
    const mobileMenu = project.querySelector('[data-single-project-mobile-menu]');
    const mobileMenuToggle = project.querySelector('[data-single-project-mobile-menu-toggle]');
    const mobileMenuLabel = project.querySelector('[data-single-project-mobile-menu-label]');
    const mobileHeader = project.querySelector('.single-project-mobile-header');
    const mobileActions = project.querySelector('.single-project-mobile-actions');
    let hidePreviewTimer = null;
    let lastMobileVisualStep = 'gallery';
    let mobileLayoutFrame = null;

    if (!preview || !previewImage || !previewImageWrap || !triggers.length) {
        return;
    }

    const isMobileProject = () => window.matchMedia('(max-width: 767px)').matches;
    let mobileGalleryTimer = null;

    const updateMobileLayoutVars = () => {
        if (!isMobileProject() || !mobileHeader || !mobileActions) {
            return;
        }

        const headerHeight = mobileHeader.getBoundingClientRect().height;
        const actionsHeight = mobileActions.getBoundingClientRect().height;

        project.style.setProperty('--single-mobile-header-height', `${headerHeight}px`);
        project.style.setProperty('--single-mobile-actions-height', `${actionsHeight}px`);
        project.style.setProperty('--single-mobile-visual-height', `calc(100svh - ${headerHeight}px - ${actionsHeight}px)`);
    };

    const scheduleMobileLayoutUpdate = () => {
        window.cancelAnimationFrame(mobileLayoutFrame);
        mobileLayoutFrame = window.requestAnimationFrame(updateMobileLayoutVars);
    };

    const stopMobileGalleryAutoplay = () => {
        window.clearInterval(mobileGalleryTimer);
        mobileGalleryTimer = null;
    };

    const startMobileGalleryAutoplay = () => {
        if (!isMobileProject() || !galleryScroller || !gallerySourceList || mobileGalleryTimer) {
            return;
        }

        const setWidth = gallerySourceList.scrollWidth;
        const firstItem = gallerySourceList.querySelector('.landing-hero__project-item');
        const itemWidth = firstItem ? firstItem.getBoundingClientRect().width : 0;

        if (!setWidth || !itemWidth) {
            return;
        }

        if (galleryScroller.scrollLeft < setWidth * 0.5) {
            galleryScroller.scrollLeft = setWidth;
        }

        mobileGalleryTimer = window.setInterval(() => {
            if (!project.classList.contains('is-mobile-gallery-step') || project.classList.contains('is-mobile-menu-open')) {
                return;
            }

            galleryScroller.scrollBy({ left: itemWidth, behavior: 'smooth' });

            window.setTimeout(() => {
                if (galleryScroller.scrollLeft >= setWidth * 2) {
                    galleryScroller.scrollLeft -= setWidth;
                }
            }, 700);
        }, 5000);
    };

    const setMobileStep = (step) => {
        project.classList.remove('is-mobile-gallery-step', 'is-mobile-image-step', 'is-mobile-details-step');
        project.classList.add(`is-mobile-${step}-step`);
        scheduleMobileLayoutUpdate();
        window.scrollTo({ top: 0, behavior: 'auto' });

        if ('gallery' === step) {
            startMobileGalleryAutoplay();
        } else {
            stopMobileGalleryAutoplay();
        }
    };

    const showPreview = (trigger) => {
        if (window.studioMarantCenteredCarousel && !window.studioMarantCenteredCarousel.isActiveTrigger(trigger)) {
            return;
        }

        const previewSrc = trigger.dataset.previewImage || '';
        const previewSrcset = trigger.dataset.previewSrcset || '';
        const previewSizes = trigger.dataset.previewSizes || '';
        const previewAlt = trigger.dataset.previewAlt || '';

        if (!previewSrc) {
            return;
        }

        window.clearTimeout(hidePreviewTimer);
        previewImage.src = previewSrc;
        previewImage.srcset = previewSrcset;
        previewImage.sizes = previewSizes;
        previewImage.alt = previewAlt;
        preview.classList.add('is-active');
        project.classList.add('is-preview-active');
        preview.setAttribute('aria-hidden', 'false');
    };

    const showMobileImage = (trigger) => {
        const previewSrc = trigger.dataset.previewImage || '';
        const previewSrcset = trigger.dataset.previewSrcset || '';
        const previewSizes = trigger.dataset.previewSizes || '';
        const previewAlt = trigger.dataset.previewAlt || '';

        if (!previewSrc) {
            return;
        }

        window.clearTimeout(hidePreviewTimer);
        previewImage.src = previewSrc;
        previewImage.srcset = previewSrcset;
        previewImage.sizes = previewSizes;
        previewImage.alt = previewAlt;
        preview.classList.add('is-active');
        project.classList.add('is-preview-active');
        preview.setAttribute('aria-hidden', 'false');
        lastMobileVisualStep = 'image';
        setMobileStep('image');
    };

    const hidePreview = () => {
        preview.classList.remove('is-active');
        project.classList.remove('is-preview-active');
        preview.setAttribute('aria-hidden', 'true');
    };

    const scheduleHidePreview = () => {
        window.clearTimeout(hidePreviewTimer);
        hidePreviewTimer = window.setTimeout(hidePreview, 180);
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            if (!isMobileProject()) {
                return;
            }

            event.preventDefault();
            showMobileImage(trigger);
        });

        trigger.addEventListener('mouseenter', () => {
            if (!isMobileProject()) {
                showPreview(trigger);
            }
        });

        trigger.addEventListener('focus', () => {
            if (!isMobileProject()) {
                showPreview(trigger);
            }
        });

        trigger.addEventListener('mouseleave', () => {
            if (!isMobileProject()) {
                scheduleHidePreview();
            }
        });

        trigger.addEventListener('blur', () => {
            if (!isMobileProject()) {
                hidePreview();
            }
        });
    });

    previewImageWrap.addEventListener('mouseenter', () => {
        window.clearTimeout(hidePreviewTimer);
    });

    previewImageWrap.addEventListener('mouseleave', hidePreview);

    if (readMoreButton) {
        readMoreButton.addEventListener('click', () => {
            lastMobileVisualStep = project.classList.contains('is-mobile-image-step') ? 'image' : 'gallery';
            hidePreview();
            setMobileStep('details');
        });
    }

    if (closeButton) {
        closeButton.addEventListener('click', () => {
            if ('image' === lastMobileVisualStep && previewImage.src) {
                preview.classList.add('is-active');
                project.classList.add('is-preview-active');
                preview.setAttribute('aria-hidden', 'false');
                setMobileStep('image');
                return;
            }

            hidePreview();
            setMobileStep(lastMobileVisualStep);
        });
    }

    if (mobileMenu && mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            const isOpen = project.classList.toggle('is-mobile-menu-open');

            mobileMenu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
            mobileMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (mobileMenuLabel) {
                mobileMenuLabel.textContent = isOpen ? 'Close' : 'Menu';
            }

            scheduleMobileLayoutUpdate();
        });
    }

    scheduleMobileLayoutUpdate();
    window.addEventListener('load', scheduleMobileLayoutUpdate);
    window.addEventListener('resize', scheduleMobileLayoutUpdate);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(scheduleMobileLayoutUpdate);
    }

    startMobileGalleryAutoplay();
});

document.addEventListener('DOMContentLoaded', function () {
    const aboutPage = document.querySelector('[data-about-page]');

    if (!aboutPage) {
        return;
    }

    let colors = [];

    try {
        colors = JSON.parse(aboutPage.dataset.aboutColors || '[]');
    } catch (error) {
        colors = [];
    }

    colors = colors.filter((color) => /^#[0-9a-f]{3,8}$/i.test(color));

    if (colors.length < 2) {
        return;
    }

    let colorIndex = 0;

    aboutPage.addEventListener('click', () => {
        colorIndex = (colorIndex + 1) % colors.length;
        aboutPage.style.setProperty('--about-bg', colors[colorIndex]);
    });
});
