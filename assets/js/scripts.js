function startCounter(targetElement, targetNumber, duration) {
    let startTime;
    const counterElement = document.getElementById(targetElement);
    if (!counterElement) return;

    function updateCounter(timestamp) {
        if (!startTime) startTime = timestamp;

        const progress = timestamp - startTime;
        const increment = (targetNumber / duration) * (progress / 1000);

        counterElement.innerText = Math.floor(Math.min(increment, targetNumber)) + '+';

        if (increment < targetNumber) {
            requestAnimationFrame(updateCounter);
        } else {
            counterElement.innerText = targetNumber + '+';
        }
    }

    requestAnimationFrame(updateCounter);
}

document.addEventListener('DOMContentLoaded', function () {
    const configs = [
        { element: 'counter1', targetNumber: 200, duration: 3 },
        { element: 'counter2', targetNumber: 2000, duration: 3 },
        { element: 'counter3', targetNumber: 30000, duration: 3 }
    ];

    configs.forEach(c => startCounter(c.element, c.targetNumber, c.duration));
});

