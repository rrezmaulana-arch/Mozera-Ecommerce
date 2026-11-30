const stage = document.getElementById('open-runway-stage');

if (stage) {
    const models = [...stage.querySelectorAll('.runway-model-item')];
    let current = 0;
    let touchStart;
    let suppressClickUntil = 0;

    function expand(open) {
        stage.classList.toggle('angles-open', open);
        models[current].setAttribute('aria-expanded', String(open));
    }

    function select(index) {
        expand(false);
        current = (index + models.length) % models.length;
        models.forEach((model, i) => {
            let distance = (i - current + models.length) % models.length;
            if (distance > models.length / 2) distance -= models.length;
            const depth = Math.abs(distance);
            model.style.setProperty('--offset', distance);
            model.style.setProperty('--scale', depth === 0 ? 1 : Math.max(.68, .84 - depth * .06));
            model.style.opacity = [1, .42, .17][depth] ?? 0;
            model.style.zIndex = 10 - Math.min(depth, 9);
            model.inert = depth > 2;
            model.tabIndex = depth === 0 ? 0 : -1;
            model.classList.toggle('is-current', depth === 0);
        });

        const look = models[current].dataset;
        document.getElementById('runway-look-type').textContent = look.type;
        document.getElementById('runway-look-title').textContent = look.title;
        document.getElementById('runway-look-vibe').textContent = look.detail;
        document.getElementById('runway-look-btn').href = look.url;
    }

    stage.addEventListener('click', event => {
        if (performance.now() < suppressClickUntil) return;
        const arrow = event.target.closest('[data-look-step]');
        if (arrow) return select(current + Number(arrow.dataset.lookStep));
        const index = models.indexOf(event.target.closest('.runway-model-item'));
        if (index === current) expand(!stage.classList.contains('angles-open'));
        else if (index >= 0) select(index);
    });

    stage.addEventListener('keydown', event => {
        if (event.key === 'Escape') expand(false);
        if (event.key === 'ArrowRight' || event.key === 'ArrowLeft') {
            event.preventDefault();
            select(current + (event.key === 'ArrowRight' ? 1 : -1));
            models[current].focus({ preventScroll: true });
        }
        if (event.target === models[current] && ['Enter', ' '].includes(event.key)) {
            event.preventDefault();
            expand(!stage.classList.contains('angles-open'));
        }
    });

    stage.addEventListener('touchstart', event => {
        touchStart = event.touches.length === 1 ? event.touches[0] : null;
    }, { passive: true });
    stage.addEventListener('touchend', event => {
        if (!touchStart) return;
        const dx = event.changedTouches[0].clientX - touchStart.clientX;
        const dy = event.changedTouches[0].clientY - touchStart.clientY;
        touchStart = null;
        if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
            suppressClickUntil = performance.now() + 350;
            select(current + (dx < 0 ? 1 : -1));
        }
    }, { passive: true });
    select(0);
}
