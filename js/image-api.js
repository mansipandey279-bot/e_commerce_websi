/**
 * Open Image Library API Integration
 * Supports querying Unsplash Open CDN, DummyJSON Products API, and Local Curated Image Bank
 */

const OpenImageAPI = {
  // Curated fallback bank of ultra-clean luxury imagery
  curatedKeywords: {
    watch: [
      'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=900&q=80'
    ],
    bag: [
      'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=80'
    ],
    perfume: [
      'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1616949755610-8c9bbc08f138?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=900&q=80'
    ],
    jewelry: [
      'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=900&q=80'
    ],
    decor: [
      'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1578749556568-bc2c40e68b61?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?auto=format&fit=crop&w=900&q=80'
    ],
    cashmere: [
      'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?auto=format&fit=crop&w=900&q=80',
      'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80'
    ]
  },

  /**
   * Search open image libraries
   * @param {string} query Search keyword
   * @returns {Promise<Array>} List of image objects {url, title, source}
   */
  async search(query = 'luxury') {
    const term = query.toLowerCase().trim();

    // 1. Try PHP API Image Search proxy first
    try {
      const response = await fetch(`api/image_search.php?q=${encodeURIComponent(term)}&limit=12`);
      if (response.ok) {
        const data = await response.json();
        if (data && data.data && data.data.length > 0) {
          return data.data;
        }
      }
    } catch (e) {
      // Continue to client-side fallback
    }

    // 2. Try DummyJSON open product image API
    try {
      const djResp = await fetch(`https://dummyjson.com/products/search?q=${encodeURIComponent(term)}&limit=8`);
      if (djResp.ok) {
        const djData = await djResp.json();
        if (djData.products && djData.products.length > 0) {
          return djData.products.map(p => ({
            id: 'dj-' + p.id,
            title: p.title,
            url: p.thumbnail || p.images[0],
            source: 'DummyJSON Open Library',
            photographer: p.brand || 'Open Source'
          }));
        }
      }
    } catch (e) {
      // Fall through
    }

    // 3. Fallback to curated Unsplash CDN set
    const results = [];
    for (const [key, list] of Object.entries(this.curatedKeywords)) {
      if (term.includes(key) || key.includes(term)) {
        list.forEach((url, i) => {
          results.push({
            id: `${key}-${i}`,
            title: `${key.toUpperCase()} Collection - Aesthetic ${i + 1}`,
            url: url,
            source: 'Unsplash Open CDN',
            photographer: 'Open Community'
          });
        });
      }
    }

    if (results.length === 0) {
      // Return general curated items
      Object.entries(this.curatedKeywords).forEach(([key, list]) => {
        results.push({
          id: `${key}-0`,
          title: `Premium ${key}`,
          url: list[0],
          source: 'Unsplash Open CDN',
          photographer: 'Curated'
        });
      });
    }

    return results;
  }
};
