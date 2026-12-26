/** Shows the tax while typing. The server works out the amount that counts. */
export default (rules, income) => ({
    income,

    get tax() {
        const earned = Math.max(0, Number.parseFloat(this.income) || 0);
        const additional = Math.floor(earned / rules.per) * rules.rate;

        return (rules.basic + Math.min(additional, rules.maximum_additional)).toLocaleString('en-PH', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
    },
});
