import { ArrowUpRight, Plus, ShieldCheck } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { useStore } from '@/components/store-context';
import { formatPrice, type Product } from '@/lib/catalog';

export const imageTint = (p: Product) => p.category === 'Gaming' ? { filter: `hue-rotate(${hash(p.id) % 360}deg)` } : undefined;
const hash = (t: string) => [...t].reduce((a, c) => (a * 31 + c.charCodeAt(0)) >>> 0, 7);

export const shortName = (p: Product) => {
  let n = p.name.replace(/\s*[-–—:(|].*(playstation|xbox|nintendo|switch|ps5).*$/i, '').replace(/\s*\(.*$/, '');
  if (p.brand) n = n.replace(new RegExp('^' + p.brand.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\s+', 'i'), '');
  return n.split(/\s+/).slice(0, 5).join(' ');
};

export function ProductGrid({ items }: { items: Product[] }) {
  const { add, setSelected } = useStore();

  return (
    <div className="product-grid">
      {items.map(p => (
        <article key={p.id}>
          <div className="product-image">
            <Button variant="ghost" className="h-full w-full p-0" aria-label={`View ${p.name}`} onClick={() => setSelected(p)}>
              <img src={p.image} alt={p.name} loading="lazy" style={imageTint(p)} />
            </Button>
            <span className="demo-label bg-emerald-500/10 text-emerald-600 border-emerald-500/30">
              IN STOCK
            </span>
            <span className="model-tag">
              {p.brand && <small>{p.brand}</small>}
              {shortName(p)}
            </span>
          </div>

          <div className="product-copy">
            <span className="section-kicker">{p.brand ? `${p.brand} · ` : ''}{p.category}</span>
            <h3 onClick={() => setSelected(p)} className="cursor-pointer hover:text-primary transition-colors">{p.name}</h3>
            <p className="spec">{p.specs}</p>
            <p className="price text-primary">{formatPrice(p.price)}</p>
            <p className="availability text-emerald-600 font-medium">
              <ShieldCheck className="inline size-3 mr-1" />
              Verified Authentic · Kigali Showroom
            </p>
            <div className="product-actions">
              <Button variant="ghost" size="sm" className="text-link px-0" onClick={() => setSelected(p)}>
                View details <ArrowUpRight className="size-3" />
              </Button>
              <Button variant="outline" size="icon" aria-label={`Add ${p.name} to shopping bag`} title="Add to shopping bag" onClick={() => add(p)}>
                <Plus />
              </Button>
            </div>
          </div>
        </article>
      ))}
    </div>
  );
}
