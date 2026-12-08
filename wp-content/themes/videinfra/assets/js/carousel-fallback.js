(function () {
    function hasWorkingOriginalCarousel(element) {
        if (!window.jQuery) {
            return false;
        }

        var $element = window.jQuery(element);
        var $list = $element.find('.js-carousel-list');

        return (
            $element.hasClass('owl-loaded') ||
            $list.hasClass('owl-loaded') ||
            !!$list.data('owl.carousel')
        );
    }

    function getStep(list) {
        var item = list.querySelector('.js-carousel-item');

        return item ? item.getBoundingClientRect().width : list.clientWidth;
    }

    function updateButtons(carousel, list) {
        var previous = carousel.querySelector('.js-carousel-prev');
        var next = carousel.querySelector('.js-carousel-next');
        var max = list.scrollWidth - list.clientWidth - 2;

        if (previous) {
            previous.classList.toggle('is-disabled', list.scrollLeft <= 2);
        }

        if (next) {
            next.classList.toggle('is-disabled', list.scrollLeft >= max);
        }
    }

    function initCarousel(carousel) {
        if (carousel.dataset.fallbackCarouselReady || hasWorkingOriginalCarousel(carousel)) {
            return;
        }

        var list = carousel.querySelector('.js-carousel-list');
        var previous = carousel.querySelector('.js-carousel-prev');
        var next = carousel.querySelector('.js-carousel-next');

        if (!list) {
            return;
        }

        carousel.dataset.fallbackCarouselReady = 'true';
        carousel.classList.add('vi-carousel-fallback');
        carousel.classList.remove('carousel--not-ready');

        var isDown = false;
        var startX = 0;
        var startScrollLeft = 0;
        var moved = false;

        list.addEventListener('pointerdown', function (event) {
            isDown = true;
            moved = false;
            startX = event.clientX;
            startScrollLeft = list.scrollLeft;
            list.classList.add('is-dragging');
            list.setPointerCapture(event.pointerId);
        });

        list.addEventListener('pointermove', function (event) {
            if (!isDown) {
                return;
            }

            var delta = event.clientX - startX;

            if (Math.abs(delta) > 5) {
                moved = true;
            }

            list.scrollLeft = startScrollLeft - delta;
        });

        function stopDrag(event) {
            if (!isDown) {
                return;
            }

            isDown = false;
            list.classList.remove('is-dragging');

            if (event && list.hasPointerCapture(event.pointerId)) {
                list.releasePointerCapture(event.pointerId);
            }
        }

        list.addEventListener('pointerup', stopDrag);
        list.addEventListener('pointercancel', stopDrag);
        list.addEventListener('mouseleave', stopDrag);
        list.addEventListener('click', function (event) {
            if (moved) {
                event.preventDefault();
                event.stopPropagation();
            }
        }, true);
        list.addEventListener('scroll', function () {
            updateButtons(carousel, list);
        }, { passive: true });

        if (previous) {
            previous.addEventListener('click', function (event) {
                event.preventDefault();
                list.scrollBy({ left: -getStep(list), behavior: 'smooth' });
            });
        }

        if (next) {
            next.addEventListener('click', function (event) {
                event.preventDefault();
                list.scrollBy({ left: getStep(list), behavior: 'smooth' });
            });
        }

        window.addEventListener('resize', function () {
            updateButtons(carousel, list);
        });

        updateButtons(carousel, list);
    }

    function initCarousels() {
        document.querySelectorAll('.card-list--client[data-plugin~="carousel"]').forEach(function (carousel) {
            initCarousel(carousel);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            window.setTimeout(initCarousels, 800);
        });
    } else {
        window.setTimeout(initCarousels, 800);
    }

    window.addEventListener('load', function () {
        window.setTimeout(initCarousels, 800);
    });
}());
