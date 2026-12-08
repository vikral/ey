(function () {
    function hasOriginalAccordion(element) {
        return window.jQuery && window.jQuery(element).data('accordion');
    }

    function closeItem(container, heading, content) {
        heading.classList.remove('is-active');
        heading.setAttribute('aria-expanded', 'false');
        content.setAttribute('aria-hidden', 'true');
        content.style.height = '';
    }

    function openItem(container, heading, content) {
        if (container.getAttribute('data-accordion-only-one') === 'true') {
            container.querySelectorAll('[data-accordion-heading-id]').forEach(function (otherHeading) {
                var otherId = otherHeading.getAttribute('data-accordion-heading-id');
                var otherContent = container.querySelector('[data-accordion-content-id="' + otherId + '"]');

                if (otherHeading !== heading && otherContent) {
                    closeItem(container, otherHeading, otherContent);
                }
            });
        }

        heading.classList.add('is-active');
        heading.setAttribute('aria-expanded', 'true');
        content.setAttribute('aria-hidden', 'false');
        content.style.height = '';
    }

    function initAccordion(container) {
        if (container.dataset.fallbackAccordionReady || hasOriginalAccordion(container)) {
            return;
        }

        container.dataset.fallbackAccordionReady = 'true';

        container.querySelectorAll('[data-accordion-heading-id]').forEach(function (heading) {
            var id = heading.getAttribute('data-accordion-heading-id');
            var content = container.querySelector('[data-accordion-content-id="' + id + '"]');

            if (!content) {
                return;
            }

            heading.addEventListener('click', function (event) {
                event.preventDefault();

                if (heading.getAttribute('aria-expanded') === 'true') {
                    closeItem(container, heading, content);
                } else {
                    openItem(container, heading, content);
                }
            });

            heading.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    heading.click();
                }
            });
        });
    }

    function initAccordions() {
        document.querySelectorAll('[data-plugin~="accordion"]').forEach(initAccordion);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            window.setTimeout(initAccordions, 600);
        });
    } else {
        window.setTimeout(initAccordions, 600);
    }

    window.addEventListener('load', function () {
        window.setTimeout(initAccordions, 600);
    });
}());
