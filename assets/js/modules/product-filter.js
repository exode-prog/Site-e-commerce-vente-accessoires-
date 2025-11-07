// assets/js/modules/product-filter.js
class ProductFilter {
    constructor() {
        this.filters = {
            categories: [],
            brands: [],
            sizes: [],
            colors: [],
            priceRange: [0, 500],
            promotions: false
        };
    }
    
    applyFilters(products) {
        return products.filter(product => {
            return this.filterByCategory(product) &&
                   this.filterByBrand(product) &&
                   this.filterBySize(product) &&
                   this.filterByPrice(product);
        });
    }
    
    // Filtrage en temps réel
    realTimeFilter() {
        let timeout;
        document.querySelectorAll('.filter-input').forEach(input => {
            input.addEventListener('change', () => {
                clearTimeout(timeout);
                timeout = setTimeout(() => this.updateResults(), 300);
            });
        });
    }
}
