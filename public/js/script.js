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
        title.textContent += '  (uzávierka prebehla)';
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

document.addEventListener('DOMContentLoaded', initializeCountdown);