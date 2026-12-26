/** The public menu bar: hides while scrolling down, comes back on the way up. */
export default () => ({
    menuOpen: false,
    scrolled: false,
    hidden: false,
    lastY: 0,

    init() {
        this.lastY = window.scrollY;
        this.scrolled = this.lastY > 0;
    },

    onScroll() {
        const y = window.scrollY;

        this.hidden = y > this.lastY && y > 100;
        this.scrolled = y > 0;
        this.lastY = y;
    },
});
