export class CarFilters {
    constructor() {
        this.filters = ['category', 'name', 'availability'];
        this.priceInputs = ['price-min', 'price-max'];
        this.initializeEventListeners();
    }

    initializeEventListeners() {
        this.filters.forEach(filter => {
            const element = document.getElementById(`${filter}-filter`);
            if (element) {
                element.addEventListener('change', () => this.applyFilters());
            }
        });

        this.priceInputs.forEach(input => {
            const element = document.getElementById(input);
            if (element) {
                element.addEventListener('input', () => this.applyFilters());
            }
        });
    }

    applyFilters() {
        let url = new URL(window.location.href);
        
        // Add select filters
        this.filters.forEach(filter => {
            const value = document.getElementById(`${filter}-filter`)?.value;
            if (value) {
                url.searchParams.set(filter, value);
            } else {
                url.searchParams.delete(filter);
            }
        });

        // Add price range
        const minPrice = document.getElementById('price-min')?.value;
        const maxPrice = document.getElementById('price-max')?.value;
        if (minPrice) url.searchParams.set('min_price', minPrice);
        if (maxPrice) url.searchParams.set('max_price', maxPrice);

        window.location.href = url.toString();
    }
} 