document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile Navigation Hamburger Toggle
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mainNav = document.getElementById('mainNav');
    if (hamburgerBtn && mainNav) {
        hamburgerBtn.addEventListener('click', function () {
            const isOpen = mainNav.classList.toggle('open');
            hamburgerBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // 2. Admin Mobile Sidebar Toggle
    const sidebarToggle = document.getElementById('mobileSidebarToggle');
    const sidebarNav = document.getElementById('adminSidebarNav');
    if (sidebarToggle && sidebarNav) {
        sidebarToggle.addEventListener('click', function () {
            sidebarNav.classList.toggle('open');
        });
    }

    // 3. Login Required Modal Popup
    const modal = document.getElementById('loginRequiredModal');
    const modalHeading = document.getElementById('modalHeading');
    const modalMessage = document.getElementById('modalMessage');
    const modalCloseBtn = document.getElementById('modalCloseBtn');
    const modalCloseX = document.getElementById('modalCloseX');
    const isLoggedIn = document.body.getAttribute('data-logged-in') === '1';

    function openLoginModal(headingText, messageText) {
        if (!modal) return;
        if (modalHeading && headingText) modalHeading.textContent = headingText;
        if (modalMessage && messageText) modalMessage.textContent = messageText;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeLoginModal() {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeLoginModal);
    if (modalCloseX) modalCloseX.addEventListener('click', closeLoginModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeLoginModal();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeLoginModal();
    });

    // Attach to any protected action element
    const protectedTriggers = document.querySelectorAll('.require-login-action');
    protectedTriggers.forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!isLoggedIn) {
                e.preventDefault();
                const customTitle = el.getAttribute('data-modal-title') || 'PLEASE LOGIN FIRST';
                const customMsg = el.getAttribute('data-modal-msg') || 'Please log in to your account to continue using this feature.';
                openLoginModal(customTitle, customMsg);
            }
        });
    });

    // 4. Home Page 4-Row Car Photo Sliders
    const sliders = document.querySelectorAll('.car-row-slider');
    sliders.forEach(function (slider) {
        const track = slider.querySelector('.slider-track');
        const slides = slider.querySelectorAll('.slider-slide');
        const prevBtn = slider.querySelector('.slider-btn.prev');
        const nextBtn = slider.querySelector('.slider-btn.next');
        const dots = slider.querySelectorAll('.slider-dot');

        if (!track || slides.length === 0) return;

        let currentIndex = 0;
        const total = slides.length;

        function goToSlide(index) {
            currentIndex = (index + total) % total;
            track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';
            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goToSlide(currentIndex - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goToSlide(currentIndex + 1);
            });
        }

        dots.forEach(function (dot, i) {
            dot.addEventListener('click', function () {
                goToSlide(i);
            });
        });

        // Automatic sliding every 4.5 seconds
        let timer = setInterval(function () {
            goToSlide(currentIndex + 1);
        }, 4500);

        slider.addEventListener('mouseenter', function () {
            clearInterval(timer);
        });
        slider.addEventListener('mouseleave', function () {
            timer = setInterval(function () {
                goToSlide(currentIndex + 1);
            }, 4500);
        });
    });

    // 5. Bootstrap Car Details Modal -> Select to Book -> Login Check
    const carDetailsModalEl = document.getElementById('carDetailsModal');
    const selectToBookBtn = document.getElementById('modalSelectToBookBtn');
    let selectedCarId = '';

    if (carDetailsModalEl) {
        carDetailsModalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            selectedCarId = btn.getAttribute('data-car-id') || '';
            document.getElementById('modalCarName').textContent = btn.getAttribute('data-car-name') || '';
            document.getElementById('modalCarBrand').textContent = btn.getAttribute('data-car-brand') || '';
            document.getElementById('modalCarModel').textContent = btn.getAttribute('data-car-model') || '';
            document.getElementById('modalCarCategory').textContent = btn.getAttribute('data-car-category') || '';
            document.getElementById('modalCarPrice').textContent = btn.getAttribute('data-car-price') || '';
            document.getElementById('modalCarStatus').textContent = btn.getAttribute('data-car-status') || '';
            document.getElementById('modalCarDesc').textContent = btn.getAttribute('data-car-desc') || '';
            document.getElementById('modalCarImage').src = btn.getAttribute('data-car-image') || '';
        });
    }

    if (selectToBookBtn) {
        selectToBookBtn.addEventListener('click', function () {
            const basePath = document.body.getAttribute('data-base-path') || '../';
            if (isLoggedIn) {
                window.location.href = basePath + 'pages/user.php?car_id=' + encodeURIComponent(selectedCarId) + '#book-car';
            } else {
                const bsModal = bootstrap.Modal.getInstance(carDetailsModalEl);
                if (bsModal) bsModal.hide();
                openLoginModal('PLEASE LOGIN FIRST', 'Please log in to your account to book this car.');
            }
        });
    }
});