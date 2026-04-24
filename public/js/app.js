document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('review-form');
    const formFields = document.getElementById('form-fields');

    const stars = document.querySelectorAll('.star');
    const ratingInput = document.querySelector('#review-form [name$="[rating]"]');
    const messageBox = document.getElementById('form-message');

    if (!form || !stars.length || !ratingInput || !formFields) return;

    let selectedValue = 0;
    let formRevealed = false;

    // -----------------------------
    // STAR RENDER
    // -----------------------------
    function renderStars(value) {
        stars.forEach(star => {
            const v = Number(star.dataset.value);

            if (v <= value) {
                star.classList.add('active-star');
            } else {
                star.classList.remove('active-star');
            }
        });
    }

    // -----------------------------
    // SHOW FORM (ONCE)
    // -----------------------------
    function revealForm() {
        if (formRevealed) return;

        formRevealed = true;
        formFields.style.display = 'block';

        // smooth fade in
        formFields.style.opacity = 0;

        requestAnimationFrame(() => {
            formFields.style.transition = 'opacity 0.25s ease';
            formFields.style.opacity = 1;
        });
    }

    // -----------------------------
    // STAR EVENTS
    // -----------------------------
    stars.forEach(star => {

        const value = Number(star.dataset.value);

        // hover effect
        star.addEventListener('mouseenter', () => {
            renderStars(value);
        });

        // restore selected state
        star.addEventListener('mouseleave', () => {
            renderStars(selectedValue);
        });

        // click select rating
        star.addEventListener('click', () => {

            selectedValue = value;
            ratingInput.value = value;

            renderStars(value);
            revealForm();
        });
    });

    // init state
    renderStars(0);
    ratingInput.value = '';

    // -----------------------------
    // AJAX SUBMIT
    // -----------------------------
    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {

                messageBox.innerHTML = `
                    <div class="alert alert-success shadow-sm rounded-pill text-center">
                        ${data.message}
                    </div>
                `;
                // reset form
                form.reset();

                // reset stars
                selectedValue = 0;
                ratingInput.value = '';
                renderStars(0);

                // optional UX lock (soft disabled state)
                form.classList.add('form-disabled');
            } else {
                messageBox.innerHTML = `
                    <div class="alert alert-danger">
                        Hiba történt a beküldés során.
                    </div>
                `;
            }

        } catch (err) {
            console.error(err);

            messageBox.innerHTML = `
                <div class="alert alert-danger">
                    Hálózati hiba történt.
                </div>
            `;
        }
    });

});
