class Countdown {
    constructor(parts, onExpire) {
        this.parts = parts;
        this.onExpire = onExpire;
        this.timer = null;
        this.deadline = null;
    }

    start(deadlineText) {
        this.stop();
        this.deadline = new Date(deadlineText);
        if(isNaN(this.deadline)) {
            this.renderEmpty();
            return;
        }
        this.tick();
        this.timer = setInterval(() => this.tick(), 1000);
    }

    stop() {
        clearInterval(this.timer);
        this.timer = null;
    }

    tick() {
        const diff = this.deadline - Date.now();
        if (diff <= 0) {
            this.stop();
            this.render(0, 0, 0, 0);
            this.onExpire();
            return;
        }
        const total = Math.floor(diff / 1000);

        this.render(
            Math.floor(total / 86400), // days
            Math.floor((total / 3600) % 24), // hours
            Math.floor((total / 60) % 60), // minutes
            total % 60 // seconds
        );
    }

    render(days, hours, minutes, seconds) {
        this.parts.days.textContent = Countdown.pad(days);
        this.parts.hours.textContent = Countdown.pad(hours);
        this.parts.minutes.textContent = Countdown.pad(minutes);
        this.parts.seconds.textContent = Countdown.pad(seconds);
    }

    renderEmpty() {
        Object.values(this.parts).forEach(el => el.textContent = '--');
    }

    static pad(num) {
        return String(num).padStart(2, '0');
    }
}
function initializeCountdown() {
    const selectedRace = document.getElementById('race-selected');
    if(!selectedRace) return;

    const title = document.getElementById('race-title');
    const editButton = document.getElementById('edit-button');

    const countdown = new Countdown({
        days: document.getElementById('countdown-days'),
        hours: document.getElementById('countdown-hours'),
        minutes: document.getElementById('countdown-minutes'),
        seconds: document.getElementById('countdown-seconds')
    }, () => {
        editButton.disabled = true;
    });

    const update = () => {
        const option = selectedRace.selectedOptions[0];
        if (!option) {
            countdown.renderEmpty();
            return;
        }
        title.textContent = option.textContent;
        editButton.disabled = false;
        countdown.start(option.dataset.deadline);
    }
    selectedRace.addEventListener('change', update);
    update();
}

class PodiumPicker {
    constructor(selects, onChange) {
        this.selects = selects;
        this.onChange = onChange;

        this.selects.forEach(select => {
            select.addEventListener('change', () => this.refresh());
        });
    }

    getSelectedIds() {
        return this.selects.filter(select => select.value !== '').map(select => select.value);
    }

    getSelectedOptions() {
        return this.selects.map(select => select.selectedOptions[0]);
    }
    refresh() {
        const selectedIds = this.getSelectedIds();
        this.selects.forEach(select => {
            Array.from(select.options).forEach(option => {
                if (option.value === '') return;
                option.disabled = selectedIds.includes(option.value) && select.value !== option.value;
            });
        });
        this.onChange(this.getSelectedOptions());
    }
}

class PodiumPreview {
    constructor(container) {
        this.container = container;
    }

    createRow(position, option) {
        const row = document.createElement('div');
        if (!option || option.value === '') {
            row.textContent = `P${position}: Nepredpovedané`;
        } else {
            row.textContent = `P${position}: ${option.textContent.trim()} (${option.dataset.team || 'bez tímu'})`;
        }
        return row;
    }

    render(options) {
        this.container.replaceChildren();
        options.forEach((option, index) => {
            const row = this.createRow(index + 1, option);
            this.container.appendChild(row);
        });
    }
}
function initializePodiumPicker() {
   const predictedP1 = document.getElementById('p1-select');
   const predictedP2 = document.getElementById('p2-select');
   const predictedP3 = document.getElementById('p3-select');
   const selects = [predictedP1, predictedP2, predictedP3];

   if (selects.some(select => select === null)) return;

   const preview = new PodiumPreview(document.getElementById('selected-podium'));
   const picker = new PodiumPicker(selects, options => preview.render(options));

   picker.refresh();
}


function initializePasswordMatch() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    if (!password || !confirmPassword) {
        return;
    }

    const check = () => {
        confirmPassword.setCustomValidity(
            password.value === confirmPassword.value ? '' : 'Heslá sa nezhodujú.'
        );
    };

    password.addEventListener('input', check);
    confirmPassword.addEventListener('input', check);
}

function initializeAvatarCheck() {
    const input = document.getElementById('avatar');
    if (!input) return;
    const sizeLimit = 2 * 1024 * 1024; // 2 MB

    input.addEventListener('change', () => {
        const file = input.files[0];
        let message = '';
        if (file && file.type !== 'image/jpeg' && file.type !== 'image/png') {
            message = 'Nepodporovaný formát súboru. Povolené sú len JPEG a PNG obrázky.';
        }
        if (file && file.size > sizeLimit) {
            message = 'Veľkosť súboru presahuje maximálnu povolenú veľkosť 2 MB.';
        }

        input.setCustomValidity(message);
        input.reportValidity();
    });
}

//AJAX function to toggle favorite driver
async function toggleFavorite(button) {
    button.disabled = true;
    try {
        const response = await fetch('?c=drivers&a=toggleFavorite', {
            method: 'POST',
            headers: {Accept: 'application/json'},
            body: new URLSearchParams({driverId: button.dataset.driverId})
        });

        if (response.redirected) {
            window.location.href = response.url;
            return;
        }
        if (!response.ok) {
            throw new Error(`Chyba servera`);
        }

        const data = await response.json();
        button.classList.toggle('favorite', data.favorite);
        button.setAttribute('aria-label', data.favorite ? 'Odobrať z obľúbených' : 'Označiť ako obľúbeného');
    } catch (error) {
        alert(`Nepodarilo sa zmeniť obľúbeného jazdca`);
    } finally {
        button.disabled = false;
    }
}

function initializeFavoriteButtons() {
    document.querySelectorAll(('.star-btn')).forEach(button => {
        button.addEventListener('click', () => toggleFavorite(button));
    });
}


function initializeRaceFilter() {
    const form = document.querySelector('.race-filter');
    const rows = document.querySelector('.race-rows');
    if (!form || !rows) return;

    async function updateRows() {
        const params = new URLSearchParams(new FormData(form));
        params.set('a','filter');
        try {
            const response = await fetch('?'+ params);
            if(!response.ok) throw new Error('Chyba servera');
            rows.innerHTML = await response.text();
        } catch (error) {
            alert('Nepodarilo sa načítať preteky');
        }
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        updateRows();
    });

    form.elements.status.addEventListener('change', updateRows);
}

// Initialize all features when the DOM is fully loaded

document.addEventListener('DOMContentLoaded', initializeCountdown);
document.addEventListener('DOMContentLoaded', initializePodiumPicker);
document.addEventListener('DOMContentLoaded', initializePasswordMatch);
document.addEventListener('DOMContentLoaded', initializeAvatarCheck);
document.addEventListener('DOMContentLoaded', initializeFavoriteButtons);
document.addEventListener('DOMContentLoaded', initializeRaceFilter);