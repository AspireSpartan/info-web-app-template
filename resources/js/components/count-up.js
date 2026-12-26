/** Counts a number such as "1500+" up from zero. Other texts stay as they are. */
export default (text) => ({
    shown: text,

    init() {
        const parts = text.match(/^(\D*)(\d{1,9})(\D*)$/);

        if (!parts || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const [, before, digits, after] = parts;
        const end = Number(digits);
        const start = performance.now();
        const duration = 1200;

        const step = (now) => {
            const done = Math.min(Math.max((now - start) / duration, 0), 1);

            this.shown = done < 1 ? before + Math.floor(end * done) + after : text;

            if (done < 1) {
                requestAnimationFrame(step);
            }
        };

        requestAnimationFrame(step);
    },
});
