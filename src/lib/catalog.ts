export type Product = {
  id: string;
  name: string;
  category: string;
  specs: string;
  price: number;
  image: string;
  description: string;
  brand?: string;
  stock: number;
  rating: number;
  reviews_count: number;
  featured?: boolean;
  availability: 'In Stock' | 'Low Stock' | 'Out of Stock';
};

export const products: Product[] = [
  {
    id: 'titanium-pro',
    name: 'Titanium Pro Flagship Smartphone',
    category: 'Phones',
    brand: 'AU Flagship',
    specs: '256 GB · Titanium Frame · Triple 50MP OIS · 120Hz LTPO',
    price: 1450000,
    stock: 14,
    image: 'public/assets/phone-titanium.svg',
    description: 'Flagship performance featuring an aerospace-grade titanium frame, ultra-bright 6.8″ 120Hz LTPO display, and studio-grade cinematic triple cameras. Engineered for seamless everyday luxury.',
    featured: true,
    rating: 4.9,
    reviews_count: 38,
    availability: 'In Stock'
  },
  {
    id: 'galaxy-s24-ultra',
    name: 'Samsung Galaxy S24 Ultra',
    category: 'Phones',
    brand: 'Samsung',
    specs: '512 GB · Titanium Black · Built-in S Pen · Galaxy AI',
    price: 1450000,
    stock: 9,
    image: 'public/assets/phone-ultra.svg',
    description: 'Experience the pinnacle of Galaxy technology. Integrated titanium body, built-in S Pen stylus for precision productivity, 200MP camera system, and intelligent Galaxy AI features.',
    featured: true,
    rating: 5.0,
    reviews_count: 52,
    availability: 'In Stock'
  },
  {
    id: 'iphone-15-pro',
    name: 'Apple iPhone 15 Pro',
    category: 'Phones',
    brand: 'Apple',
    specs: '128 GB · Natural Titanium · A17 Pro Chip · USB-C 3.0',
    price: 1500000,
    stock: 11,
    image: 'public/assets/phone-iphone.svg',
    description: 'Forged in lightweight titanium with the breakthrough A17 Pro processor, versatile Action button, 48MP main camera system, and high-speed USB-C connectivity.',
    featured: true,
    rating: 4.9,
    reviews_count: 64,
    availability: 'In Stock'
  },
  {
    id: 'galaxy-z-fold-8',
    name: 'Samsung Galaxy Z Fold 8 Ultra',
    category: 'Phones',
    brand: 'Samsung',
    specs: '512 GB · Phantom Black · Dual Dynamic AMOLED · Flex Mode',
    price: 2600000,
    stock: 5,
    image: 'public/assets/phone-fold.svg',
    description: 'Unfold an immersive tablet-sized 7.6″ workspace in your pocket. Seamless multitasking with up to 3 split apps, reinforced Armor Aluminum hinge, and flagship camera array.',
    featured: true,
    rating: 4.8,
    reviews_count: 19,
    availability: 'In Stock'
  },
  {
    id: 'tecno-camon-30-pro',
    name: 'Tecno Camon 30 Pro 5G',
    category: 'Phones',
    brand: 'Tecno',
    specs: '256 GB · 12 GB RAM + 12 GB Extended · 50MP Sony IMX890 OIS',
    price: 380000,
    stock: 22,
    image: 'public/assets/phone-camon.svg',
    description: 'Exceptional mobile photography with a flagship Sony IMX890 sensor, 50MP autofocus selfie camera, Dimensity 8200 Ultra processor, and ultra-smooth 144Hz AMOLED screen.',
    featured: false,
    rating: 4.7,
    reviews_count: 41,
    availability: 'In Stock'
  },
  {
    id: 'infinix-note-40-pro',
    name: 'Infinix Note 40 Pro 5G',
    category: 'Phones',
    brand: 'Infinix',
    specs: '256 GB · 8 GB RAM · 70W All-Round FastCharge + 20W Wireless',
    price: 320000,
    stock: 18,
    image: 'public/assets/phone-infinix.svg',
    description: 'Cutting-edge charging technology featuring 70W wired fast charge and 20W magnetic wireless charging. Curved 120Hz 3D AMOLED display with active halo lighting.',
    featured: false,
    rating: 4.6,
    reviews_count: 27,
    availability: 'In Stock'
  },
  {
    id: 'pixel-8-pro',
    name: 'Google Pixel 8 Pro',
    category: 'Phones',
    brand: 'Google',
    specs: '128 GB · Obsidian · Google Tensor G3 · Best Take AI',
    price: 1250000,
    stock: 7,
    image: 'public/assets/phone-pixel.svg',
    description: 'The purest Google smartphone experience. Powered by Tensor G3 AI, unmatched photography with Magic Editor and Audio Magic Eraser, and all-day intelligent battery.',
    featured: false,
    rating: 4.8,
    reviews_count: 33,
    availability: 'In Stock'
  },
  {
    id: 'galaxy-a15',
    name: 'Samsung Galaxy A15 LTE',
    category: 'Phones',
    brand: 'Samsung',
    specs: '128 GB · 6 GB RAM · 6.5″ Super AMOLED 90Hz · 5000 mAh',
    price: 260000,
    stock: 25,
    image: 'public/assets/phone-galaxy-a.svg',
    description: 'Reliable daily performance with a vibrant Super AMOLED screen, 50MP triple camera system, and dependable 5000 mAh battery with 25W super fast charging support.',
    featured: false,
    rating: 4.6,
    reviews_count: 58,
    availability: 'In Stock'
  },
  {
    id: 'itel-a70',
    name: 'itel A70 Dual SIM',
    category: 'Phones',
    brand: 'itel',
    specs: '128 GB · 4 GB + 4 GB Extended RAM · 5000 mAh · Dynamic Bar',
    price: 120000,
    stock: 30,
    image: 'public/assets/phone-itel.svg',
    description: 'Unbeatable everyday value. Generous 128 GB storage, 6.6″ screen with dynamic status notification bar, dual cameras, and long-lasting 5000 mAh power.',
    featured: false,
    rating: 4.5,
    reviews_count: 49,
    availability: 'In Stock'
  },
  {
    id: 'macbook-air-m2',
    name: 'Apple MacBook Air 13″ M2',
    category: 'Laptops',
    brand: 'Apple',
    specs: '16 GB Unified Memory · 512 GB SSD · Liquid Retina · Midnight',
    price: 1400000,
    stock: 8,
    image: 'public/assets/laptop-mac.svg',
    description: 'Impossibly thin aluminum unibody enclosure with silent fanless design. Incredible battery life up to 18 hours, 1080p FaceTime HD camera, and stunning Liquid Retina display.',
    featured: true,
    rating: 5.0,
    reviews_count: 44,
    availability: 'In Stock'
  },
  {
    id: 'hp-elitebook-840',
    name: 'HP EliteBook 840 G10 Business Laptop',
    category: 'Laptops',
    brand: 'HP',
    specs: 'Intel Core i7 13th Gen · 16 GB DDR5 · 512 GB NVMe SSD · Fingerprint',
    price: 900000,
    stock: 12,
    image: 'public/assets/laptop-elite.svg',
    description: 'Premium enterprise laptop engineered for high productivity, video conferences, and heavy multitasking. Precision aluminum chassis, Bang & Olufsen sound, and enterprise security.',
    featured: true,
    rating: 4.8,
    reviews_count: 29,
    availability: 'In Stock'
  },
  {
    id: 'dell-latitude-5440',
    name: 'Dell Latitude 5440 Professional Ultrabook',
    category: 'Laptops',
    brand: 'Dell',
    specs: 'Intel Core i5 13th Gen · 16 GB RAM · 512 GB SSD · FHD Anti-Glare',
    price: 1050000,
    stock: 10,
    image: 'public/assets/laptop-latitude.svg',
    description: 'Work from anywhere with durable military-grade reliability, comfortable backlit keyboard, ExpressCharge fast battery top-up, and comprehensive ports (Thunderbolt 4, HDMI, USB-A).',
    featured: false,
    rating: 4.7,
    reviews_count: 21,
    availability: 'In Stock'
  },
  {
    id: 'lenovo-thinkpad-e14',
    name: 'Lenovo ThinkPad E14 Gen 5',
    category: 'Laptops',
    brand: 'Lenovo',
    specs: 'Intel Core i7 · 16 GB RAM · 512 GB SSD · Legendary Keyboard',
    price: 980000,
    stock: 11,
    image: 'public/assets/laptop-thinkpad.svg',
    description: 'The gold standard in typing comfort and workstation durability. Features the iconic red TrackPoint, hardware privacy shutter, and robust dual-vent cooling.',
    featured: false,
    rating: 4.9,
    reviews_count: 35,
    availability: 'In Stock'
  },
  {
    id: 'lenovo-ideapad-slim-3',
    name: 'Lenovo IdeaPad Slim 3 Everyday Laptop',
    category: 'Laptops',
    brand: 'Lenovo',
    specs: 'AMD Ryzen 5 7000 Series · 8 GB RAM · 512 GB SSD · 15.6″ FHD',
    price: 620000,
    stock: 16,
    image: 'public/assets/laptop-ideapad.svg',
    description: 'Ideal for students, researchers, and home offices. Lightweight build, fast AMD Ryzen processor, full numeric keypad, and crisp anti-glare screen.',
    featured: false,
    rating: 4.6,
    reviews_count: 31,
    availability: 'In Stock'
  },
  {
    id: 'studio-wireless-headphones',
    name: 'AU Studio Pro Wireless Noise-Cancelling Headphones',
    category: 'Audio',
    brand: 'AU Acoustic',
    specs: 'Active Hybrid ANC · 40mm Beryllium Drivers · 45h Battery · USB-C',
    price: 285000,
    stock: 15,
    image: 'public/assets/audio-headphones.svg',
    description: 'AU signature audio acoustics featuring plush memory foam ear cushions, crystal-clear beamforming call microphones, multipoint Bluetooth 5.3 pairing, and immersive soundstage.',
    featured: true,
    rating: 4.9,
    reviews_count: 47,
    availability: 'In Stock'
  },
  {
    id: 'sony-wh-1000xm6',
    name: 'Sony WH-1000XM6 Wireless Headphones',
    category: 'Audio',
    brand: 'Sony',
    specs: 'Industry-Leading ANC · LDAC Hi-Res Wireless · 30h Battery · Speak-to-Chat',
    price: 642000,
    stock: 7,
    image: 'public/assets/audio-sony.svg',
    description: 'The absolute pinnacle of noise cancellation and acoustic purity. Custom carbon fiber dome drivers deliver unmatched musical clarity and deep, articulate bass.',
    featured: true,
    rating: 5.0,
    reviews_count: 36,
    availability: 'In Stock'
  },
  {
    id: 'jbl-tune-770nc',
    name: 'JBL Tune 770NC Over-Ear Wireless Headphones',
    category: 'Audio',
    brand: 'JBL',
    specs: 'Adaptive Noise Cancelling · JBL Pure Bass Sound · 70h Battery',
    price: 110000,
    stock: 24,
    image: 'public/assets/audio-jbl-tune.svg',
    description: 'Legendary JBL Pure Bass sound with up to 70 hours of non-stop battery life. Quick 5-minute charge delivers 3 additional hours of listening.',
    featured: false,
    rating: 4.7,
    reviews_count: 55,
    availability: 'In Stock'
  },
  {
    id: 'airpods-pro-2',
    name: 'Apple AirPods Pro (2nd Generation)',
    category: 'Audio',
    brand: 'Apple',
    specs: 'Active Noise Cancellation · Transparency Mode · MagSafe Case USB-C',
    price: 350000,
    stock: 14,
    image: 'public/assets/audio-airpods.svg',
    description: 'Powered by Apple H2 chip for up to 2x more noise cancellation, personalized Spatial Audio with dynamic head tracking, and sweat/water resistance.',
    featured: false,
    rating: 4.9,
    reviews_count: 68,
    availability: 'In Stock'
  },
  {
    id: 'ps5-slim',
    name: 'Sony PlayStation 5 Slim Console',
    category: 'Gaming',
    brand: 'Sony',
    specs: '1 TB Ultra-High Speed SSD · 4K 120Hz · Ray Tracing · DualSense Included',
    price: 780000,
    stock: 9,
    image: 'public/assets/gaming-ps5.svg',
    description: 'Next-generation console gaming with lightning-fast load times, hardware ray tracing, 3D audio, and the revolutionary DualSense wireless controller.',
    featured: true,
    rating: 5.0,
    reviews_count: 62,
    availability: 'In Stock'
  },
  {
    id: 'anker-powercore-20k',
    name: 'Anker PowerCore 20,000 mAh 65W Fast Power Bank',
    category: 'Accessories',
    brand: 'Anker',
    specs: '65W Power Delivery · Charges Laptops & Phones · 3 Ports · Digital Display',
    price: 65000,
    stock: 28,
    image: 'public/assets/acc-powerbank.svg',
    description: 'Ultra-high capacity power bank capable of charging an iPhone 15 Pro 4.5 times or providing a full recharge for MacBook and Windows laptops.',
    featured: true,
    rating: 4.9,
    reviews_count: 74,
    availability: 'In Stock'
  },
  {
    id: 'au-gan-65w-charger',
    name: 'AU GaN III 65W Triple-Port Fast Wall Charger',
    category: 'Accessories',
    brand: 'AU Select',
    specs: '2x USB-C + 1x USB-A · GaN Tech (Compact & Cool) · 2m Braided Cable',
    price: 35000,
    stock: 42,
    image: 'public/assets/acc-charger.svg',
    description: 'Replace three bulky power bricks with one miniature GaN charger. Fast-charges phones from 0 to 60% in 25 minutes, with intelligent safety surge protection.',
    featured: false,
    rating: 4.8,
    reviews_count: 60,
    availability: 'In Stock'
  },
  {
    id: 'tplink-archer-ax1200',
    name: 'TP-Link Archer AX1200 Dual-Band Gigabit Wi-Fi 6 Router',
    category: 'Electronics',
    brand: 'TP-Link',
    specs: 'Wi-Fi 6 · 1.5 GHz Triple-Core CPU · 4 High-Gain Antennas · Gigabit Ports',
    price: 45000,
    stock: 20,
    image: 'public/assets/tech-router.svg',
    description: 'Supercharge your home or office broadband. Next-gen Wi-Fi 6 speeds, lower latency for 4K streaming and zoom meetings, and wide whole-house coverage.',
    featured: false,
    rating: 4.8,
    reviews_count: 43,
    availability: 'In Stock'
  }
];

export const formatPrice = (p: number) => {
  return new Intl.NumberFormat('en-RW', {
    style: 'currency',
    currency: 'RWF',
    maximumFractionDigits: 0
  }).format(p).replace('RWF', '').trim() + ' RWF';
};

export const brandsFor = (category: string) => {
  const catItems = category === 'all' ? products : products.filter(p => p.category.toLowerCase() === category.toLowerCase());
  const bSet = new Set(catItems.map(p => p.brand).filter(Boolean));
  return Array.from(bSet) as string[];
};

export const filterProducts = (category: string, query: string, brand?: string) => {
  return products.filter(p => {
    const matchCat = category === 'all' || p.category.toLowerCase() === category.toLowerCase();
    const matchBrand = !brand || brand === 'all' || (p.brand && p.brand.toLowerCase() === brand.toLowerCase());
    const matchQuery = !query || p.name.toLowerCase().includes(query.toLowerCase()) || p.specs.toLowerCase().includes(query.toLowerCase());
    return matchCat && matchBrand && matchQuery;
  });
};
