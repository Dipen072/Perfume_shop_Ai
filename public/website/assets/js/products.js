/* 
 * Aroma Essence - Mock Database System 
 */

const defaultCategories = [
  { id: 1, name: "Oud & Woody", slug: "oud-woody", image: "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80", description: "Deep, rich, and exotic woody scents.", status: "active" },
  { id: 2, name: "Floral & Sweet", slug: "floral-sweet", image: "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80", description: "Freshly cut blooms and sweet nectar.", status: "active" },
  { id: 3, name: "Fresh & Citrus", slug: "fresh-citrus", image: "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80", description: "Crisp ocean breezes and zesty citrus.", status: "active" },
  { id: 4, name: "Oriental & Spicy", slug: "oriental-spicy", image: "https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=600&q=80", description: "Warm, sensual spices and amber notes.", status: "active" }
];

const defaultBrands = [
  { id: 1, name: "Aroma Essence", slug: "aroma-essence", image: "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=150&q=80", status: "active" },
  { id: 2, name: "Chanel", slug: "chanel", image: "https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=150&q=80", status: "active" },
  { id: 3, name: "Dior", slug: "dior", image: "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=150&q=80", status: "active" },
  { id: 4, name: "Creed", slug: "creed", image: "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=150&q=80", status: "active" },
  { id: 5, name: "Tom Ford", slug: "tom-ford", image: "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=150&q=80", status: "active" }
];

const defaultProducts = [
  {
    id: 1,
    name: "Oud Noir Royal",
    category: "Oud & Woody",
    brand: "Aroma Essence",
    sku: "AE-OUD-001",
    price: 150.00,
    salePrice: 129.99,
    stock: 25,
    rating: 4.8,
    reviewsCount: 38,
    images: [
      "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80"
    ],
    description: "An intense, premium blend of pure Cambodian Oud, warm incense, and dark chocolate notes. Perfect for evening wear.",
    notes: {
      top: "Saffron, Nutmeg",
      heart: "Cambodian Oud, Patchouli",
      base: "Sandalwood, Incense, Amber"
    },
    tags: ["Oud", "Premium", "Winter", "Evening"],
    status: "active",
    featured: true,
    newArrival: false,
    bestSeller: true
  },
  {
    id: 2,
    name: "Bleu Intense",
    category: "Fresh & Citrus",
    brand: "Chanel",
    sku: "CH-BLE-002",
    price: 120.00,
    salePrice: null,
    stock: 45,
    rating: 4.7,
    reviewsCount: 124,
    images: [
      "https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80"
    ],
    description: "A fresh woody fragrance that contrasts crisp citrus accents with dry cedar notes for a clean, seductive finish.",
    notes: {
      top: "Grapefruit, Lemon, Mint",
      heart: "Ginger, Jasmine, Nutmeg",
      base: "Incense, Vetiver, Cedar"
    },
    tags: ["Fresh", "Citrus", "Daywear"],
    status: "active",
    featured: true,
    newArrival: false,
    bestSeller: true
  },
  {
    id: 3,
    name: "Sauvage Elixir",
    category: "Oriental & Spicy",
    brand: "Dior",
    sku: "DI-SAU-003",
    price: 180.00,
    salePrice: 159.00,
    stock: 12,
    rating: 4.9,
    reviewsCount: 89,
    images: [
      "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80"
    ],
    description: "An extraordinarily concentrated fragrance steeped in the iconic freshness of Sauvage with an intoxicating heart of Spices.",
    notes: {
      top: "Cinnamon, Nutmeg, Cardamom",
      heart: "Lavender",
      base: "Licorice, Sandalwood, Patchouli"
    },
    tags: ["Spicy", "Concentrated", "Sensual"],
    status: "active",
    featured: false,
    newArrival: true,
    bestSeller: true
  },
  {
    id: 4,
    name: "Aventus Luxury",
    category: "Fresh & Citrus",
    brand: "Creed",
    sku: "CR-AVE-004",
    price: 320.00,
    salePrice: null,
    stock: 8,
    rating: 4.9,
    reviewsCount: 215,
    images: [
      "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=600&q=80"
    ],
    description: "The exceptional Aventus features premium ingredients reflecting power, success, and romance.",
    notes: {
      top: "Pineapple, Bergamot, Apple",
      heart: "Birch, Patchouli, Jasmine",
      base: "Musk, Oakmoss, Ambergris"
    },
    tags: ["Premium", "Pineapple", "Legendary"],
    status: "active",
    featured: true,
    newArrival: true,
    bestSeller: true
  },
  {
    id: 5,
    name: "Lost Cherry",
    category: "Floral & Sweet",
    brand: "Tom Ford",
    sku: "TF-LOS-005",
    price: 290.00,
    salePrice: 249.99,
    stock: 18,
    rating: 4.6,
    reviewsCount: 52,
    images: [
      "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80"
    ],
    description: "Lost Cherry's candy-like gleam of exotic black cherry and liqueur touched with teasing almond.",
    notes: {
      top: "Sour Cherry, Bitter Almond",
      heart: "Plum, Turkish Rose, Jasmine",
      base: "Tonka Bean, Vanilla, Benzoin"
    },
    tags: ["Sweet", "Fruity", "Unisex"],
    status: "active",
    featured: false,
    newArrival: true,
    bestSeller: false
  },
  {
    id: 6,
    name: "Rose de Minuit",
    category: "Floral & Sweet",
    brand: "Aroma Essence",
    sku: "AE-ROS-006",
    price: 95.00,
    salePrice: 79.99,
    stock: 50,
    rating: 4.5,
    reviewsCount: 22,
    images: [
      "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=600&q=80"
    ],
    description: "A dark, mysterious rose that blooms at midnight, enveloped in incense and vanilla orchid.",
    notes: {
      top: "Pink Pepper, Raspberry",
      heart: "Damask Rose, Peony",
      base: "Patchouli, Vanilla, Cedar"
    },
    tags: ["Rose", "Floral", "Sweet", "New"],
    status: "active",
    featured: false,
    newArrival: true,
    bestSeller: false
  },
  {
    id: 7,
    name: "Golden Sandalwood",
    category: "Oud & Woody",
    brand: "Aroma Essence",
    sku: "AE-SAN-007",
    price: 110.00,
    salePrice: null,
    stock: 30,
    rating: 4.6,
    reviewsCount: 15,
    images: [
      "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80",
      "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80"
    ],
    description: "Pure Indian Sandalwood oil enriched with golden amber and light spices for a smooth velvet finish.",
    notes: {
      top: "Cardamom, Cypress",
      heart: "Sandalwood, Cedarwood",
      base: "Amber, Musk, Cashmere"
    },
    tags: ["Sandalwood", "Woody", "Classic"],
    status: "active",
    featured: true,
    newArrival: false,
    bestSeller: false
  }
];

const defaultCoupons = [
  { id: 1, code: "WELCOME10", discountType: "percentage", value: 10, minPurchase: 50.00, expiryDate: "2026-12-31", status: "active", usedCount: 15 },
  { id: 2, code: "AROMAGOLD25", discountType: "fixed", value: 25, minPurchase: 100.00, expiryDate: "2026-12-31", status: "active", usedCount: 5 },
  { id: 3, code: "FREESHIP", discountType: "percentage", value: 0, minPurchase: 30.00, expiryDate: "2026-06-30", status: "active", usedCount: 42 }
];

const defaultReviews = [
  { id: 1, productId: 1, productName: "Oud Noir Royal", customerName: "Sarah K.", customerEmail: "sarah@example.com", rating: 5, comment: "Absolutely rich and magical! Lasts all day long. Highly recommended.", status: "approved", date: "2026-05-15", reply: "Thank you Sarah! We are thrilled you love the Royal Oud blend." },
  { id: 2, productId: 3, productName: "Sauvage Elixir", customerName: "Alex M.", customerEmail: "alex@example.com", rating: 5, comment: "Incredibly strong and projection is beast mode. Worth every penny.", status: "approved", date: "2026-05-20", reply: "" },
  { id: 3, productId: 2, productName: "Bleu Intense", customerName: "David P.", customerEmail: "david@example.com", rating: 4, comment: "Great fresh smell, though I wish it lasted slightly longer on my skin.", status: "approved", date: "2026-05-22", reply: "" },
  { id: 4, productId: 1, productName: "Oud Noir Royal", customerName: "Elena R.", customerEmail: "elena@example.com", rating: 5, comment: "The base note is beautiful. Best perfume in my collection.", status: "pending", date: "2026-05-29", reply: "" }
];

const defaultOrders = [
  {
    id: "AE-2026-001",
    customer: {
      name: "John Doe",
      email: "john@example.com",
      phone: "+1 234 567 890",
      address: "123 luxury Ave, Suite 10, New York, NY 10001"
    },
    items: [
      { id: 1, name: "Oud Noir Royal", qty: 1, price: 129.99 },
      { id: 2, name: "Bleu Intense", qty: 1, price: 120.00 }
    ],
    subtotal: 249.99,
    discount: 24.99,
    tax: 12.50,
    total: 237.50,
    paymentMethod: "Credit Card",
    status: "Delivered",
    date: "2026-05-20"
  },
  {
    id: "AE-2026-002",
    customer: {
      name: "Sophia Martinez",
      email: "sophia@example.com",
      phone: "+1 987 654 321",
      address: "742 Evergreen Terrace, Springfield, IL 62704"
    },
    items: [
      { id: 3, name: "Sauvage Elixir", qty: 1, price: 159.00 }
    ],
    subtotal: 159.00,
    discount: 0,
    tax: 7.95,
    total: 166.95,
    paymentMethod: "PayPal",
    status: "Processing",
    date: "2026-05-28"
  },
  {
    id: "AE-2026-003",
    customer: {
      name: "Marcus Aurelius",
      email: "marcus@example.com",
      phone: "+1 555 123 4567",
      address: "Rome Palatine Hill, Villa 4, Rome, Italy"
    },
    items: [
      { id: 4, name: "Aventus Luxury", qty: 1, price: 320.00 }
    ],
    subtotal: 320.00,
    discount: 25.00,
    tax: 14.75,
    total: 309.75,
    paymentMethod: "Credit Card",
    status: "Pending",
    date: "2026-05-30"
  }
];

const defaultBlogs = [
  {
    id: 1,
    title: "How to Choose Your Signature Fragrance: The Ultimate Guide",
    slug: "choose-signature-fragrance",
    category: "Fragrance Guide",
    author: "Elena Vance",
    date: "2026-05-10",
    image: "https://images.unsplash.com/photo-1547887537-6158d64c35b3?auto=format&fit=crop&w=600&q=80",
    summary: "Discovering your personal scent profile doesn't have to be overwhelming. Let us walk you through notes, concentrations, and seasons.",
    content: "<p>Choosing a signature fragrance is a deeply personal journey. Your scent communicates elements of your personality and creates lasting memories. Fragrances are structured in olfactory pyramids: Top notes are the first impression, Heart notes define the core character, and Base notes are the long-lasting anchor.</p><p>When selecting your scent, first identify your favorite fragrance family: woody, floral, fresh, or oriental. Spray on warm pulse points, let it settle for 30 minutes, and notice how the base notes develop on your skin.</p>"
  },
  {
    id: 2,
    title: "Understanding Fragrance Concentrations: Cologne vs. EDP vs. Parfum",
    slug: "understanding-fragrance-concentrations",
    category: "Education",
    author: "Marc Dupont",
    date: "2026-05-18",
    image: "https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=600&q=80",
    summary: "Ever wondered why some perfume bottles cost more and last longer? It is all about the oil concentration. Here is what you need to know.",
    content: "<p>The key difference between perfume types is the concentration of essential perfume oils in the alcohol base. EDC (Eau de Cologne) contains 2-4% oils and lasts 2 hours. EDT (Eau de Toilette) contains 5-15% oils and lasts 3-4 hours. EDP (Eau de Parfum) contains 15-20% and offers 5-8 hours. Pure Parfum features 20-30% oil concentration and can linger for up to 24 hours.</p>"
  }
];

const defaultSubscribers = [
  { id: 1, email: "news@example.com", date: "2026-05-10" },
  { id: 2, email: "deals@example.com", date: "2026-05-24" }
];

const defaultUsers = [
  { id: 1, name: "Admin Aroma", email: "admin@aroma.com", role: "Administrator", avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80", status: "active", date: "2026-01-01" },
  { id: 2, name: "Staff Member", email: "staff@aroma.com", role: "Manager", avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=150&q=80", status: "active", date: "2026-02-15" }
];

const defaultNotifications = [
  { id: 1, message: "New Order received from Marcus Aurelius", time: "5 mins ago", read: false, type: "order" },
  { id: 2, message: "New product review submitted for Oud Noir Royal", time: "1 hour ago", read: false, type: "review" },
  { id: 3, message: "System backup completed successfully", time: "1 day ago", read: true, type: "system" }
];

// Database Engine Initialization
function initMockDatabase() {
  if (!localStorage.getItem("aroma_products")) {
    localStorage.setItem("aroma_products", JSON.stringify(defaultProducts));
  }
  if (!localStorage.getItem("aroma_categories")) {
    localStorage.setItem("aroma_categories", JSON.stringify(defaultCategories));
  }
  if (!localStorage.getItem("aroma_brands")) {
    localStorage.setItem("aroma_brands", JSON.stringify(defaultBrands));
  }
  if (!localStorage.getItem("aroma_coupons")) {
    localStorage.setItem("aroma_coupons", JSON.stringify(defaultCoupons));
  }
  if (!localStorage.getItem("aroma_reviews")) {
    localStorage.setItem("aroma_reviews", JSON.stringify(defaultReviews));
  }
  if (!localStorage.getItem("aroma_orders")) {
    localStorage.setItem("aroma_orders", JSON.stringify(defaultOrders));
  }
  if (!localStorage.getItem("aroma_blogs")) {
    localStorage.setItem("aroma_blogs", JSON.stringify(defaultBlogs));
  }
  if (!localStorage.getItem("aroma_subscribers")) {
    localStorage.setItem("aroma_subscribers", JSON.stringify(defaultSubscribers));
  }
  if (!localStorage.getItem("aroma_users")) {
    localStorage.setItem("aroma_users", JSON.stringify(defaultUsers));
  }
  if (!localStorage.getItem("aroma_notifications")) {
    localStorage.setItem("aroma_notifications", JSON.stringify(defaultNotifications));
  }
}

// Execute database checks
initMockDatabase();

// Exporting helpers
function getFromDB(key) {
  return JSON.parse(localStorage.getItem(key));
}

function saveToDB(key, data) {
  localStorage.setItem(key, JSON.stringify(data));
}
