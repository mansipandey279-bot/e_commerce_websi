/**
 * AURA LUXE — Storefront Controller
 * Manages Catalog, Filters, Shopping Bag, Quick View & XAMPP DB Status
 */

const Store = {
  products: [],
  categories: [],
  currentCategory: 'all',
  searchQuery: '',
  currentSort: 'newest',
  cart: [],
  activeQuickViewProduct: null,
  _fetchSeq: 0,

  fallbackCategories: [
    { id: 1, name: 'Horology & Timepieces', slug: 'timepieces', description: 'Masterfully crafted automatic chronographs and minimalist wristwatches.' },
    { id: 2, name: 'Leather Goods & Bags', slug: 'leather-goods', description: 'Hand-stitched Tuscan leather weekenders, totes, and slender cardholders.' },
    { id: 3, name: 'Haute Fragrance', slug: 'fragrance', description: 'Artisanal perfumes blended with rare botanical essences and amber accords.' },
    { id: 4, name: 'Modern Living & Decor', slug: 'modern-living', description: 'Sculptural ceramics, ambient alabaster lamps, and organic linen accents.' },
    { id: 5, name: 'Fine Jewelry', slug: 'fine-jewelry', description: 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.' },
    { id: 6, name: 'Cashmere & Eyewear', slug: 'cashmere-eyewear', description: 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.' }
  ],

  fallbackProducts: [
    { id: 1, category_id: 1, category_name: 'Horology & Timepieces', category_slug: 'timepieces', category_description: 'Masterfully crafted automatic chronographs and minimalist wristwatches.', name: 'Kronos Minimalist Bauhaus Chronometer', tagline: 'Sapphire crystal with brushed 316L steel case and Italian calfskin strap.', description: 'The Kronos Chronometer honors mid-century modernist principles. Powered by a high-precision automatic movement, it features an anti-reflective double-domed sapphire crystal, date aperture at 6 oclock, and an interchangeable full-grain vegetable-tanned strap. Water resistant up to 50 meters.', price: 385, original_price: 450, stock: 18, rating: 4.9, reviews_count: 48, image_url: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80', badge: 'Bestseller' },
    { id: 2, category_id: 2, category_name: 'Leather Goods & Bags', category_slug: 'leather-goods', category_description: 'Hand-stitched Tuscan leather weekenders, totes, and slender cardholders.', name: 'Atelier No. 4 Full-Grain Leather Weekender', tagline: 'Handcrafted in Florence from vegetable-tanned heritage saddle leather.', description: 'An heirloom travel companion built to acquire a rich patina over decades of voyage. Features solid brass YKK Excella zippers, reinforced hand-rolled handles, a dedicated padded laptop sleeve, and an adjustable canvas shoulder harness.', price: 520, original_price: 595, stock: 12, rating: 5.0, reviews_count: 34, image_url: 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80', badge: 'Signature' },
    { id: 3, category_id: 3, category_name: 'Haute Fragrance', category_slug: 'fragrance', category_description: 'Artisanal perfumes blended with rare botanical essences and amber accords.', name: 'Ambre Sombre Eau De Parfum (100ml)', tagline: 'Notes of Moroccan cedarwood, smoky amber, cardamom, and tonka bean.', description: 'Ambre Sombre evokes dusk in an old library warmed by cedar hearths. A deeply intoxicating unisex fragrance composed with natural plant absolutes. Features an enduring sillage with subtle undertones of bergamot and dry vetiver.', price: 165, original_price: 195, stock: 40, rating: 4.8, reviews_count: 62, image_url: 'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80', badge: 'Staff Pick' },
    { id: 4, category_id: 4, category_name: 'Modern Living & Decor', category_slug: 'modern-living', category_description: 'Sculptural ceramics, ambient alabaster lamps, and organic linen accents.', name: 'Nordic Dune Sculptural Ceramic Vessel', tagline: 'Wheel-thrown stoneware vase with matte sand textured volcanic glaze.', description: 'Each Nordic Dune vessel is organically hand-shaped by Scandinavian potters. The tactile, volcanic texture catches natural daylight, creating an architectural centerpiece whether filled with dry botanical stems or displayed as a standalone art piece.', price: 95, original_price: 120, stock: 25, rating: 4.7, reviews_count: 19, image_url: 'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=900&q=80', badge: 'New Season' },
    { id: 5, category_id: 5, category_name: 'Fine Jewelry', category_slug: 'fine-jewelry', category_description: 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.', name: 'Solstice 18K Solid Gold Signet Ring', tagline: 'Subtle mirror-polished oval face cast from recycled 18-karat gold.', description: 'A modern interpretation of the classic heirloom signet ring. Designed with a weighted comfort-fit band and a luminous planar face that catches the light with subtle elegance. Tarnish-proof and hypoallergenic.', price: 310, original_price: 360, stock: 15, rating: 4.9, reviews_count: 27, image_url: 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=80', badge: 'Limited Edition' },
    { id: 6, category_id: 6, category_name: 'Cashmere & Eyewear', category_slug: 'cashmere-eyewear', category_description: 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.', name: 'Aura Brushed Titanium Aviator Sunglasses', tagline: 'Ultralight Japanese titanium frame with polarized Carl Zeiss lenses.', description: 'Engineered for seamless weightlessness (just 18 grams). Equipped with custom titanium nose pads, 100% UVA/UVB protection, and anti-reflective inner coating that delivers optical clarity in all lighting conditions.', price: 240, original_price: 280, stock: 30, rating: 4.9, reviews_count: 53, image_url: 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80', badge: 'Trending' },
    { id: 7, category_id: 2, category_name: 'Leather Goods & Bags', category_slug: 'leather-goods', category_description: 'Hand-stitched Tuscan leather weekenders, totes, and slender cardholders.', name: 'Palermo Slim Leather Card Case', tagline: 'Ultra-slim profile crafted from French box calf leather with hand-painted edges.', description: 'Featuring six dedicated credit card slots and a lined central cash compartment. Slips effortlessly into fitted tailored trousers without creating bulk. Embossed with subtle gold foil monogramming.', price: 78, original_price: 95, stock: 45, rating: 4.8, reviews_count: 41, image_url: 'https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=900&q=80', badge: 'Essential' },
    { id: 8, category_id: 4, category_name: 'Modern Living & Decor', category_slug: 'modern-living', category_description: 'Sculptural ceramics, ambient alabaster lamps, and organic linen accents.', name: 'Lumière Travertine & Frosted Glass Table Lamp', tagline: 'Raw Roman travertine marble pedestal paired with blown milk glass globe.', description: 'The Lumière lamp casts a serene, diffusion-softened ambient glow. Features an integrated rotary brass dimmer switch and a hand-knotted braided silk power cord. Designed to elevate bedside tables and executive desks alike.', price: 225, original_price: 270, stock: 14, rating: 4.9, reviews_count: 22, image_url: 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80', badge: 'Editor Choice' },
    { id: 9, category_id: 3, category_name: 'Haute Fragrance', category_slug: 'fragrance', category_description: 'Artisanal perfumes blended with rare botanical essences and amber accords.', name: 'Fleur Blanche Botanical Room & Body Mist', tagline: 'Distilled orange blossom, white jasmine, neroli, and sparkling green tea.', description: 'An uplifting fine mist crafted with distilled floral waters. Formulated without synthetic preservatives, designed to freshen delicate linens or be misted over the collarbones throughout warm afternoons.', price: 62, original_price: 75, stock: 60, rating: 4.6, reviews_count: 38, image_url: 'https://images.unsplash.com/photo-1616949755610-8c9bbc08f138?auto=format&fit=crop&w=900&q=80', badge: 'Eco Luxury' },
    { id: 10, category_id: 6, category_name: 'Cashmere & Eyewear', category_slug: 'cashmere-eyewear', category_description: 'Featherweight Mongolian cashmere knitwear and handcrafted titanium frames.', name: 'Pure Cashmere Mockneck Knit Sweater', tagline: '100% Grade-A Mongolian cashmere with ribbed cuffs in oatmeal cream.', description: 'Spun from exceptionally fine 15-micron cashmere fibres, yielding an extraordinarily soft hand feel that resists pilling. The relaxed mock-neck collar frames the jawline gracefully with tailored drape.', price: 295, original_price: 340, stock: 20, rating: 5.0, reviews_count: 19, image_url: 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=900&q=80', badge: 'New Arrival' },
    { id: 11, category_id: 1, category_name: 'Horology & Timepieces', category_slug: 'timepieces', category_description: 'Masterfully crafted automatic chronographs and minimalist wristwatches.', name: 'Eclipse Automatic Diver Watch 200M', tagline: 'Ceramic unidirectional bezel, luminous Swiss Super-LumiNova markers.', description: 'Built for uncompromising precision under oceanic depths or black-tie attire. Features a 41mm aerospace grade titanium case, helium escape valve, and 72-hour power reserve.', price: 460, original_price: 520, stock: 11, rating: 4.8, reviews_count: 17, image_url: 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80', badge: 'Diver Series' },
    { id: 12, category_id: 5, category_name: 'Fine Jewelry', category_slug: 'fine-jewelry', category_description: 'Subtle 18k solid gold bands, freshwater baroque pearls, and diamond pendants.', name: 'Lumi Freshwater Baroque Pearl Drop Earrings', tagline: 'Naturally irregular high-luster pearls suspended on 18K gold vermeil hoops.', description: 'No two baroque pearls are identical, lending every pair a completely singular silhouette. Their organic iridescent surface captures light from every angle with ethereal sophistication.', price: 145, original_price: 175, stock: 32, rating: 4.9, reviews_count: 29, image_url: 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=900&q=80', badge: 'Handmade' }
  ],

  normalizeText(str) {
    return (str || '').toString().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
  },

  filterClientFallback() {
    let list = [...this.fallbackProducts];

    if (this.currentCategory && this.currentCategory !== 'all') {
      list = list.filter(p => p.category_slug === this.currentCategory || p.category_id == this.currentCategory);
    }

    if (this.searchQuery) {
      const tokens = this.normalizeText(this.searchQuery).trim().split(/\s+/).filter(Boolean);
      list = list.filter(p => {
        const haystack = this.normalizeText(
          `${p.name} ${p.tagline} ${p.description} ${p.badge} ${p.category_name} ${p.category_description || ''}`
        );
        return tokens.every(token => haystack.includes(token));
      });
    }

    switch (this.currentSort) {
      case 'price_asc':
        list.sort((a, b) => a.price - b.price);
        break;
      case 'price_desc':
        list.sort((a, b) => b.price - a.price);
        break;
      case 'rating':
        list.sort((a, b) => b.rating - a.rating);
        break;
      case 'popular':
        list.sort((a, b) => b.reviews_count - a.reviews_count);
        break;
      case 'newest':
      default:
        list.sort((a, b) => b.id - a.id);
        break;
    }

    return list;
  },

  // Initialize Application
  async init() {
    this.loadCartFromStorage();
    this.updateCartBadge();
    this.renderCartItems();
    this.bindEvents();
    
    // Check XAMPP DB status
    this.checkDatabaseStatus();

    // Fetch initial data
    await this.fetchCategories();
    await this.fetchProducts();
  },

  // Database Connection Diagnostics
  async checkDatabaseStatus() {
    const pill = document.getElementById('dbStatusPill');
    if (!pill) return;

    try {
      const resp = await fetch('api/status.php');
      const data = await resp.json();

      if (data.status === 'connected') {
        pill.className = 'db-pill connected';
        pill.innerHTML = `<span class="dot"></span> <span>XAMPP MySQL Connected (${data.counts.products} items | ${data.counts.orders} orders)</span>`;
        this.syncPendingOrders();
      } else if (data.status === 'connected_no_tables' || data.needs_seeding) {
        pill.className = 'db-pill';
        pill.innerHTML = `<span class="dot"></span> <span>MySQL Connected. <button onclick="Store.runDbSetup()">Click to 1-Click Seed DB</button></span>`;
      } else {
        pill.className = 'db-pill';
        pill.innerHTML = `<span class="dot"></span> <span>XAMPP Demo Mode. <button onclick="Store.runDbSetup()">Initialize DB</button></span>`;
      }
    } catch (e) {
      pill.className = 'db-pill';
      pill.innerHTML = `<span class="dot"></span> <span>Running in Static Demo Mode</span>`;
    }
  },

  // Auto-sync any orders placed while XAMPP MySQL was offline
  async syncPendingOrders() {
    let pending = [];
    try {
      pending = JSON.parse(localStorage.getItem('aura_pending_orders') || '[]');
    } catch (e) {
      return;
    }
    if (!Array.isArray(pending) || pending.length === 0) return;

    const remaining = [];
    let syncedCount = 0;

    for (const order of pending) {
      try {
        const resp = await fetch('api/checkout.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(order)
        });
        const res = await resp.json();
        if (res.status === 'success' && res.source === 'mysql') {
          syncedCount++;
        } else {
          remaining.push(order);
        }
      } catch (e) {
        remaining.push(order);
      }
    }

    localStorage.setItem('aura_pending_orders', JSON.stringify(remaining));
    if (syncedCount > 0) {
      this.showToast(`Synced ${syncedCount} pending order${syncedCount > 1 ? 's' : ''} to XAMPP MySQL!`, 'success');
    }
  },

  // 1-Click Database Setup Invoker
  async runDbSetup() {
    this.showToast('Initializing XAMPP Database...', 'info');
    try {
      const resp = await fetch('api/setup_db.php');
      const res = await resp.json();
      if (res.status === 'success') {
        this.showToast('Database created & populated successfully!', 'success');
        this.checkDatabaseStatus();
        await this.fetchCategories();
        await this.fetchProducts();
      } else {
        this.showToast(res.message || 'Error configuring database', 'error');
      }
    } catch (e) {
      this.showToast('Make sure Apache & MySQL are running in XAMPP.', 'error');
    }
  },

  // Fetch Categories
  async fetchCategories() {
    try {
      const resp = await fetch('api/categories.php');
      if (!resp.ok) throw new Error('HTTP ' + resp.status);
      const res = await resp.json();
      if (res && res.data && res.data.length > 0) {
        this.categories = res.data;
        this.renderCategoryPills();
        return;
      }
    } catch (e) {
      console.warn('Using client fallback categories');
    }
    this.categories = this.fallbackCategories;
    this.renderCategoryPills();
  },

  // Fetch Products with filters
  async fetchProducts() {
    const seq = ++this._fetchSeq;
    const grid = document.getElementById('productsGrid');
    if (grid) {
      grid.innerHTML = `
        <div style="grid-column: 1/-1; text-align: center; padding: 40px;">
          <p style="color: var(--text-muted); font-size: 0.95rem;">Curating luxury collection...</p>
        </div>`;
    }

    try {
      let url = `api/products.php?sort=${encodeURIComponent(this.currentSort)}`;
      if (this.currentCategory !== 'all') {
        url += `&category=${encodeURIComponent(this.currentCategory)}`;
      }
      if (this.searchQuery) {
        url += `&search=${encodeURIComponent(this.searchQuery)}`;
      }

      const resp = await fetch(url);
      if (!resp.ok) throw new Error('HTTP ' + resp.status);
      const res = await resp.json();
      if (seq !== this._fetchSeq) return;

      if (res && Array.isArray(res.data)) {
        this.products = res.data;
        this.renderProducts();
        return;
      }
    } catch (e) {
      if (seq !== this._fetchSeq) return;
      console.warn('PHP endpoint unavailable, using client fallback catalog:', e);
    }

    this.products = this.filterClientFallback();
    this.renderProducts();
  },

  // Render Category Filter Pills
  renderCategoryPills() {
    const container = document.getElementById('categoryPills');
    if (!container) return;

    let html = `
      <button class="cat-pill ${this.currentCategory === 'all' ? 'active' : ''}" onclick="Store.filterCategory('all')">
        All Collections
      </button>
    `;

    this.categories.forEach(cat => {
      const isActive = this.currentCategory === cat.slug || this.currentCategory == cat.id;
      html += `
        <button class="cat-pill ${isActive ? 'active' : ''}" onclick="Store.filterCategory('${cat.slug}')">
          ${cat.name}
        </button>
      `;
    });

    container.innerHTML = html;
  },

  // Render Product Cards
  renderProducts() {
    const grid = document.getElementById('productsGrid');
    const counter = document.getElementById('catalogCounter');
    if (!grid) return;

    if (counter) {
      counter.textContent = `${this.products.length} luxury piece${this.products.length === 1 ? '' : 's'}`;
    }

    if (this.products.length === 0) {
      const hasCategory = this.currentCategory && this.currentCategory !== 'all';
      const searchHint = this.searchQuery
        ? ` matching "<strong>${this.searchQuery.replace(/</g, '&lt;')}</strong>"`
        : '';
      const catHint = hasCategory ? ` in the selected collection` : '';

      grid.innerHTML = `
        <div class="empty-state">
          <h3>No items found</h3>
          <p>We could not find any luxury items${searchHint}${catHint}.</p>
          <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            ${hasCategory && this.searchQuery ? `<button class="btn-secondary" onclick="Store.filterCategory('all')">Search All Collections</button>` : ''}
            <button class="btn-primary" onclick="Store.resetFilters()">Clear Filters</button>
          </div>
        </div>
      `;
      return;
    }

    grid.innerHTML = this.products.map(p => `
      <div class="product-card" data-id="${p.id}">
        <div class="card-media">
          <img src="${p.image_url}" alt="${p.name}" loading="lazy" />
          <div class="card-badges">
            ${p.badge ? `<span class="badge-tag gold">${p.badge}</span>` : ''}
          </div>
          <div class="card-actions-hover">
            <button class="btn-card-action" onclick="Store.openQuickView(${p.id})">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              Quick View
            </button>
            <button class="btn-card-action btn-quick-add" onclick="Store.addToCart(${p.id})">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
              Add
            </button>
          </div>
        </div>
        <div class="card-details">
          <span class="card-category">${p.category_name || 'Curated'}</span>
          <h3 class="card-title">${p.name}</h3>
          <p class="card-tagline">${p.tagline || p.description.slice(0, 75) + '...'}</p>
          <div class="card-meta-bottom">
            <div class="price-wrap">
              <span class="price-current">$${parseFloat(p.price).toFixed(2)}</span>
              ${p.original_price ? `<span class="price-original">$${parseFloat(p.original_price).toFixed(2)}</span>` : ''}
            </div>
            <div class="card-rating">
              <span class="star-icon">★</span>
              <span>${p.rating || '4.9'}</span>
            </div>
          </div>
        </div>
      </div>
    `).join('');
  },

  // Category Filtering
  filterCategory(slug) {
    this.currentCategory = slug;
    this.renderCategoryPills();
    this.fetchProducts();
  },

  // Search input handler with debounce
  handleSearch(val) {
    clearTimeout(this._searchDebounce);
    this._searchDebounce = setTimeout(() => {
      this.searchQuery = val.trim();
      this.fetchProducts();
    }, 280);
  },

  // Sort handler
  handleSort(sortVal) {
    this.currentSort = sortVal;
    this.fetchProducts();
  },

  resetFilters() {
    this.currentCategory = 'all';
    this.searchQuery = '';
    const searchInput = document.getElementById('storeSearchInput');
    if (searchInput) searchInput.value = '';
    this.renderCategoryPills();
    this.fetchProducts();
  },

  // Quick View Modal
  openQuickView(id) {
    const product = this.products.find(p => p.id == id);
    if (!product) return;

    this.activeQuickViewProduct = product;
    const modal = document.getElementById('quickViewModal');
    const container = document.getElementById('quickViewContent');

    container.innerHTML = `
      <div class="quickview-grid">
        <div class="quickview-img-wrap">
          <img src="${product.image_url}" alt="${product.name}" id="quickViewMainImg" />
        </div>
        <div class="quickview-details">
          <span class="quickview-category">${product.category_name || 'Luxury Essential'}</span>
          <h2 class="quickview-title">${product.name}</h2>
          <div class="quickview-pricing">
            <span class="quickview-price">$${parseFloat(product.price).toFixed(2)}</span>
            ${product.original_price ? `<span class="quickview-original">$${parseFloat(product.original_price).toFixed(2)}</span>` : ''}
          </div>
          <p class="quickview-desc">${product.description}</p>
          <div class="quickview-stock">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            In Stock — Ready for expedited delivery
          </div>
          <div class="quickview-actions">
            <button class="btn-primary" style="flex:1;" onclick="Store.addToCart(${product.id}); Store.closeModal('quickViewModal');">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
              Add to Shopping Bag
            </button>
            <button class="btn-secondary" onclick="Store.openImageSwapModal(${product.id})" title="Swap Image with Open Image API">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
              Open Image API
            </button>
          </div>
        </div>
      </div>
    `;

    modal.classList.add('open');
  },

  // Open Image API Explorer Modal
  async openImageSwapModal(productId = null) {
    const modal = document.getElementById('imageApiModal');
    modal.classList.add('open');
    this._swapTargetProductId = productId;
    
    // Default search based on active product or luxury
    const initialQuery = productId ? (this.activeQuickViewProduct?.name.split(' ')[0] || 'luxury') : 'luxury';
    const input = document.getElementById('imageApiSearchInput');
    if (input) input.value = initialQuery;
    this.searchOpenImageAPI(initialQuery);
  },

  async searchOpenImageAPI(query) {
    const grid = document.getElementById('imageApiGrid');
    if (!grid) return;

    grid.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 30px;">Querying Open Image API...</p>`;
    
    const results = await OpenImageAPI.search(query);
    if (!results || results.length === 0) {
      grid.innerHTML = `<p style="grid-column: 1/-1; text-align: center; color: var(--text-muted); padding: 30px;">No images found for "${query}". Try "watch", "perfume", "bag", "jewelry".</p>`;
      return;
    }

    grid.innerHTML = results.map(item => `
      <div class="api-image-thumb" onclick="Store.selectOpenImage('${item.url}')">
        <img src="${item.url}" alt="${item.title}" loading="lazy" />
        <div class="api-image-info">
          <span>${item.title}</span>
          <span style="color: var(--accent-gold); font-size: 0.65rem;">${item.source}</span>
        </div>
      </div>
    `).join('');
  },

  selectOpenImage(url) {
    if (this._swapTargetProductId) {
      const prod = this.products.find(p => p.id == this._swapTargetProductId);
      if (prod) {
        prod.image_url = url;
        this.renderProducts();
        const mainImg = document.getElementById('quickViewMainImg');
        if (mainImg) mainImg.src = url;
        this.showToast('Product visual updated with Open Image API!', 'success');
      }
    } else {
      navigator.clipboard.writeText(url);
      this.showToast('Image URL copied to clipboard!', 'info');
    }
    this.closeModal('imageApiModal');
  },

  closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('open');
  },

  // =========================================================================
  // Shopping Cart & LocalStorage
  // =========================================================================
  loadCartFromStorage() {
    try {
      const saved = localStorage.getItem('aura_cart');
      this.cart = saved ? JSON.parse(saved) : [];
    } catch (e) {
      this.cart = [];
    }
  },

  saveCartToStorage() {
    localStorage.setItem('aura_cart', JSON.stringify(this.cart));
    this.updateCartBadge();
    this.renderCartItems();
  },

  addToCart(productId, qty = 1) {
    const product = this.products.find(p => p.id == productId);
    if (!product) return;

    const existing = this.cart.find(item => item.id == productId);
    if (existing) {
      existing.quantity += qty;
    } else {
      this.cart.push({
        id: product.id,
        name: product.name,
        price: parseFloat(product.price),
        image_url: product.image_url,
        quantity: qty
      });
    }

    this.saveCartToStorage();
    this.showToast(`Added "${product.name}" to shopping bag`, 'success');
    this.openCart();
  },

  updateCartQty(productId, delta) {
    const item = this.cart.find(i => i.id == productId);
    if (!item) return;

    item.quantity += delta;
    if (item.quantity <= 0) {
      this.cart = this.cart.filter(i => i.id != productId);
    }
    this.saveCartToStorage();
  },

  removeFromCart(productId) {
    this.cart = this.cart.filter(i => i.id != productId);
    this.saveCartToStorage();
    this.showToast('Item removed from bag', 'info');
  },

  updateCartBadge() {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;

    const count = this.cart.reduce((acc, item) => acc + item.quantity, 0);
    badge.textContent = count;
    badge.classList.add('bump');
    setTimeout(() => badge.classList.remove('bump'), 400);
  },

  renderCartItems() {
    const container = document.getElementById('cartItemsContainer');
    const subtotalEl = document.getElementById('cartSubtotal');
    const totalEl = document.getElementById('cartTotal');
    const meterFill = document.getElementById('shippingMeterFill');
    const meterText = document.getElementById('shippingMeterText');
    if (!container) return;

    if (this.cart.length === 0) {
      container.innerHTML = `
        <div class="cart-empty">
          <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
          <h4>Your Bag is Empty</h4>
          <p>Explore our curated collections to select pieces.</p>
        </div>
      `;
      if (subtotalEl) subtotalEl.textContent = '$0.00';
      if (totalEl) totalEl.textContent = '$0.00';
      if (meterFill) meterFill.style.width = '0%';
      if (meterText) meterText.innerHTML = `Add <strong>$150.00</strong> more for complimentary shipping.`;
      return;
    }

    const subtotal = this.cart.reduce((acc, item) => acc + item.price * item.quantity, 0);

    // Free shipping threshold: $150
    const freeShippingTarget = 150.00;
    const progress = Math.min(100, Math.round((subtotal / freeShippingTarget) * 100));

    if (meterFill) meterFill.style.width = `${progress}%`;
    if (meterText) {
      if (subtotal >= freeShippingTarget) {
        meterText.innerHTML = `✨ <strong>Complimentary Worldwide Shipping</strong> unlocked!`;
      } else {
        const remaining = (freeShippingTarget - subtotal).toFixed(2);
        meterText.innerHTML = `Add <strong>$${remaining}</strong> more for complimentary shipping.`;
      }
    }

    container.innerHTML = this.cart.map(item => `
      <div class="cart-item">
        <div class="cart-item-img">
          <img src="${item.image_url}" alt="${item.name}" />
        </div>
        <div class="cart-item-info">
          <h4 class="cart-item-title">${item.name}</h4>
          <div class="cart-item-price">$${(item.price * item.quantity).toFixed(2)}</div>
          <div class="cart-item-controls">
            <div class="qty-stepper">
              <button class="qty-btn" onclick="Store.updateCartQty(${item.id}, -1)">−</button>
              <span class="qty-display">${item.quantity}</span>
              <button class="qty-btn" onclick="Store.updateCartQty(${item.id}, 1)">+</button>
            </div>
            <button class="btn-remove-item" onclick="Store.removeFromCart(${item.id})">Remove</button>
          </div>
        </div>
      </div>
    `).join('');

    if (subtotalEl) subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
    if (totalEl) totalEl.textContent = `$${subtotal.toFixed(2)}`;
  },

  openCart() {
    const drawer = document.getElementById('cartDrawer');
    const backdrop = document.getElementById('cartBackdrop');
    if (drawer && backdrop) {
      drawer.classList.add('open');
      backdrop.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  },

  closeCart() {
    const drawer = document.getElementById('cartDrawer');
    const backdrop = document.getElementById('cartBackdrop');
    if (drawer && backdrop) {
      drawer.classList.remove('open');
      backdrop.classList.remove('open');
      document.body.style.overflow = '';
    }
  },

  proceedToCheckout() {
    if (this.cart.length === 0) {
      this.showToast('Your bag is currently empty.', 'info');
      return;
    }
    window.location.href = 'checkout.html';
  },

  // Toast Notification System
  showToast(message, type = 'info') {
    let container = document.getElementById('toastContainer');
    if (!container) {
      container = document.createElement('div');
      container.id = 'toastContainer';
      container.className = 'toast-container';
      document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    let icon = 'ℹ️';
    if (type === 'success') icon = '✓';
    if (type === 'error') icon = '✕';

    toast.innerHTML = `<span>${icon}</span><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => toast.remove(), 350);
    }, 3800);
  },

  // Event Listeners
  bindEvents() {
    // Backdrop clicks to close modal/cart
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('modal-backdrop')) {
        e.target.classList.remove('open');
      }
      if (e.target.classList.contains('cart-backdrop')) {
        this.closeCart();
      }
    });

    // Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        this.closeCart();
        document.querySelectorAll('.modal-backdrop.open').forEach(m => m.classList.remove('open'));
      }
    });
  }
};

// Auto boot on DOM loaded
document.addEventListener('DOMContentLoaded', () => Store.init());
