/** Search and category buttons. The cards are already in the page. */
export default (items) => ({
    search: '',
    category: '',
    open: null,

    matches(id) {
        const item = items.find((item) => item.id === id);
        const words = this.search.trim().toLowerCase();

        return (this.category === '' || item.category === this.category) && item.text.includes(words);
    },

    count(isNew = null) {
        return items.filter((item) => (isNew === null || item.isNew === isNew) && this.matches(item.id)).length;
    },
});
