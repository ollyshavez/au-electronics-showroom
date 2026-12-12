import { createFileRoute, Link } from '@tanstack/react-router';
import { ArrowRight, ArrowUpRight, Instagram, ShieldCheck, CreditCard, Truck, Headphones, ArrowDown, Sparkles } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { ProductGrid } from '@/components/product-grid';
import { products } from '@/lib/catalog';
import { pageHead } from '@/lib/page-head';

export const Route = createFileRoute('/')({
  head: () => pageHead('AU Electronics — Beyond the Best', 'Discover Kigali’s premium technology showroom for flagship smartphones, laptops, audio systems and electronic accessories.'),
  component: Index
});

const categories = [
  { name: 'Phones', line: 'Flagship & everyday smartphones.', image: 'public/assets/phone-titanium.svg' },
  { name: 'Laptops', line: 'MacBook, Dell, HP & Lenovo.', image: 'public/assets/laptop-mac.svg' },
  { name: 'Audio', line: 'Studio headphones & party sound.', image: 'public/assets/audio-headphones.svg' }
];

function Index() {
  return (
    <>
      <section className="hero">
        <img className="hero-image" src="public/assets/phone-titanium.svg" alt="AU Electronics Titanium Showroom" fetchPriority="high" />
        <div className="container-au hero-inner">
          <div className="hero-copy">
            <div className="eyebrow text-primary">The Next Chapter of Technology</div>
            <h1>AU Electronics.<br /><span>Beyond the Best.</span></h1>
            <p>
              Kigali’s premier technology destination.<br />
              Smartphones, laptops, studio audio and accessories<br className="hidden md:block" /> with official hardware warranty and same-day delivery.
            </p>
            <div className="hero-actions">
              <Button asChild variant="showroom" size="lg" className="h-11 px-6 text-xs">
                <Link to="/shop/$category" params={{ category: 'all' }}>Explore Collection <ArrowRight className="ml-1 size-4" /></Link>
              </Button>
              <Button asChild variant="cinema" className="text-xs">
                <Link to="/about">About Showroom <ArrowUpRight className="ml-1 size-4" /></Link>
              </Button>
            </div>
          </div>
          <div className="hero-bottom">
            <span />KN 48 Street, Kigali, Rwanda <ArrowDown className="ml-3 size-3" />
          </div>
        </div>
        <span className="hero-caption">Flagship Technology Showroom · Kigali, Rwanda</span>
      </section>

      <section className="section container-au">
        <div className="section-heading">
          <div>
            <div className="section-kicker">Curated Collections</div>
            <h2>Your world. Upgraded.</h2>
          </div>
          <Link className="text-link" to="/shop/$category" params={{ category: 'all' }}>
            Explore all categories <ArrowUpRight className="size-4" />
          </Link>
        </div>
        <div className="category-grid">
          {categories.map(c => (
            <Link key={c.name} className="category-item" to="/shop/$category" params={{ category: c.name.toLowerCase() }}>
              <img src={c.image} alt={c.name} loading="lazy" />
              <div className="category-copy">
                <small>{c.line}</small>
                <h3>{c.name}</h3>
              </div>
              <span className="category-arrow"><ArrowUpRight className="size-4" /></span>
            </Link>
          ))}
        </div>
      </section>

      <section className="section products-section">
        <div className="container-au">
          <div className="section-heading">
            <div>
              <div className="section-kicker">In-Store Highlights</div>
              <h2>Standout Technology.</h2>
              <p>Verified hardware available for immediate pickup or same-day delivery across Rwanda.</p>
            </div>
            <Link className="text-link" to="/shop/$category" params={{ category: 'all' }}>
              View all products <ArrowUpRight className="size-4" />
            </Link>
          </div>
          <ProductGrid items={products.slice(0, 8)} />
        </div>
      </section>

      <section className="showcase">
        <img src="public/assets/laptop-mac.svg" alt="AU Electronics Laptop Studio" loading="lazy" />
        <div className="container-au">
          <div className="showcase-copy">
            <div className="eyebrow text-primary">High-Performance Workstations</div>
            <h2>Engineered to go further.</h2>
            <p>
              From intensive software development to everyday study.<br />
              Discover lightweight aluminum unibody laptops<br className="hidden md:block" /> with all-day battery life.
            </p>
            <Button asChild variant="showroom" size="lg" className="text-xs h-11 px-6">
              <Link to="/shop/$category" params={{ category: 'laptops' }}>Explore Laptops <ArrowRight className="ml-1 size-4" /></Link>
            </Button>
          </div>
        </div>
        <span className="hero-caption">AU Electronics Workstation Range</span>
      </section>

      <div className="container-au campaign">
        <div>
          <div className="section-kicker">Rwanda Express Services</div>
          <h2>Need urgent delivery in Kigali?</h2>
          <p>Motorcycle express courier reaches your location in Gasabo, Kicukiro or Nyarugenge within 3 hours.</p>
        </div>
        <Button asChild variant="outline" className="text-xs">
          <a href="https://wa.me/250787485447" target="_blank" rel="noreferrer">
            WhatsApp Dispatch Team <ArrowUpRight className="ml-1 size-4" />
          </a>
        </Button>
      </div>

      <section className="section container-au">
        <div className="section-kicker">The AU Electronics Promise</div>
        <h2 className="trust-title">Great technology. A personal touch.</h2>
        <div className="trust-grid">
          {[
            { icon: ShieldCheck, title: 'Verified Authentic', copy: 'Every smartphone, laptop and accessory is genuine with official manufacturer and AU warranty.' },
            { icon: CreditCard, title: 'Mobile Payments', copy: 'Pay securely with MTN Mobile Money (MoMo), Airtel Money, or cash upon arrival.' },
            { icon: Truck, title: 'Across Rwanda', copy: 'Same-day express delivery in Kigali, and reliable regional shipping to all provinces.' },
            { icon: Headphones, title: 'Dedicated Support', copy: 'Visit our flagship store at KN 48 Street or call 0787 485 447 for technical guidance.' }
          ].map(t => (
            <div className="trust-item" key={t.title}>
              <t.icon />
              <h3>{t.title}</h3>
              <p>{t.copy}</p>
            </div>
          ))}
        </div>
      </section>

      <section className="social-section">
        <div className="container-au social-inner">
          <div>
            <div className="section-kicker">Follow AU Electronics</div>
            <h2>Join our Kigali community.</h2>
            <p>New arrivals, unboxing clips, and technology tips on social media.</p>
          </div>
          <div className="social-links">
            <a className="social-link" href="https://www.instagram.com/au_electronicis/" target="_blank" rel="noreferrer">
              <Instagram className="size-5" />Instagram<ArrowUpRight className="size-4" />
            </a>
            <a className="social-link" href="https://www.tiktok.com/@au_electronics" target="_blank" rel="noreferrer">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.7" className="size-5" aria-hidden="true">
                <path d="M14 3v12a4 4 0 1 1-4-4M14 3c0 4 3 6 6 6" />
              </svg>
              TikTok<ArrowUpRight className="size-4" />
            </a>
          </div>
        </div>
      </section>
    </>
  );
}
