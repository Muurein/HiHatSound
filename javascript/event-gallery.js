document.addEventListener('DOMContentLoaded', function () {

    const galleries = document.querySelectorAll('[data-event-gallery]');

    galleries.forEach(function (gallery) {

        const track = gallery.querySelector('.event-gallery__track');
        const prevButton = gallery.querySelector('.event-gallery__button--prev');
        const nextButton = gallery.querySelector('.event-gallery__button--next');

        if (!track || !prevButton || !nextButton) {
            return;
        }

        // Calculate how far the gallery should move
        function getScrollDistance() {

            const firstSlide = track.querySelector('.event-gallery__slide');

            if (!firstSlide) {
                return track.clientWidth;
            }

            const slideWidth = firstSlide.getBoundingClientRect().width;
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;

            return slideWidth + gap;
        }


        // Update arrow buttons depending on the scroll position
        function updateButtons() {

            const maxScroll = track.scrollWidth - track.clientWidth;

            prevButton.disabled = track.scrollLeft <= 2;
            nextButton.disabled = maxScroll <= 2 ||
                track.scrollLeft >= maxScroll - 2;
        }


        // Move one image at a time
        function scrollGallery(direction) {

            const distance = getScrollDistance();

            const behavior = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches ? 'auto' : 'smooth';

            track.scrollBy({
                left: direction * distance,
                behavior: behavior
            });
        }


        // Arrow button events
        prevButton.addEventListener('click', function () {
            scrollGallery(-1);
        });

        nextButton.addEventListener('click', function () {
           scrollGallery(1);
        });


        // Update buttons when scrolling
        track.addEventListener('scroll', function () {
            window.requestAnimationFrame(updateButtons);
        }, { passive: true });


        // Update after resizing the window
        window.addEventListener('resize', updateButtons);


        // Initial button state
        updateButtons();

    });

});