/** Shows the chosen picture before it is saved, and lets the choice be undone. */
export default (current, maxKilobytes) => ({
    current,
    chosen: null,
    removed: false,
    problem: '',

    get preview() {
        return this.chosen ?? (this.removed ? null : this.current);
    },

    choose(event) {
        const file = event.target.files[0];

        this.forget();

        if (!file) {
            return;
        }

        if (!file.type.startsWith('image/')) {
            this.problem = 'Please choose a picture.';
        } else if (file.size > maxKilobytes * 1024) {
            this.problem = `This picture is too large. The limit is ${Math.floor(maxKilobytes / 1024)} MB.`;
        }

        if (this.problem) {
            event.target.value = '';
            return;
        }

        this.chosen = URL.createObjectURL(file);
        this.removed = false;
    },

    clear() {
        if (this.chosen) {
            this.forget();
        } else {
            this.removed = true;
        }

        this.$refs.input.value = '';
    },

    forget() {
        if (this.chosen) {
            URL.revokeObjectURL(this.chosen);
        }

        this.chosen = null;
        this.problem = '';
    },
});
