/** Arrows and a progress bar for a row that also scrolls by touch. */
export default () => ({
    atStart: true,
    atEnd: true,
    progress: 0,

    init() {
        this.update();
        this.observer = new ResizeObserver(() => this.update());
        this.observer.observe(this.$refs.track);
    },

    destroy() {
        this.observer.disconnect();
    },

    update() {
        const { scrollLeft, scrollWidth, clientWidth } = this.$refs.track;
        const distance = scrollWidth - clientWidth;

        this.atStart = scrollLeft <= 1;
        this.atEnd = scrollLeft >= distance - 1;
        this.progress = distance > 1 ? Math.round((scrollLeft / distance) * 100) : 100;
    },

    move(direction) {
        const track = this.$refs.track;

        track.scrollBy({ left: direction * track.clientWidth * 0.8, behavior: 'smooth' });
    },
});
