import { createFileRoute, Link } from '@tanstack/react-router';
import { useState } from 'react';
import { ProductGrid } from '@/components/product-grid';
import { Button } from '@/components/ui/button';
import { brandsFor, filterProducts } from '@/lib/catalog';
import { pageHead } from '@/lib/page-head';
import { paginate, pageList } from '@/lib/paginate';
import { ChevronLeft, ChevronRight } from 'lucide-react';

const names: Record<string, string> = {
  all: 'All Products',
  phones: 'Smartphones',
  laptops: 'Laptops & Workstations',
  audio: 'Studio Audio & Sound',
  gaming: 'Gaming & Consoles',
  accessories: 'Accessories & Fast Chargers',
  electronics: 'Smart Electronics'
};

export const Route = createFileRoute('/shop/$category')({
  validateSearch: (search: Record<string, unknown>): { brand?: string; page?: number } => {
    const b = search['brand'];
    const pg = Number(search['page']);
    return {
      ...(typeof b === 'string' && b ? { brand: b } : {}),
      ...(Number.isFinite(pg) && pg > 1 ? { page: Math.floor(pg) } : {})
    };
  },
  head: ({ params }) => pageHead(
    names[params.category] ?? 'AU Collection',
    'Browse verified smartphones, laptops, audio systems and accessories at AU Electronics Kigali.'
  ),
  component: Collection
});

function Collection() {
  const { category } = Route.useParams();
  const { brand, page } = Route.useSearch();
  const navigate = Route.useNavigate();
  const [query, setQueryRaw] = useState('');
  const [sort, setSortRaw] = useState(false);

  const setQuery = (q: string) => {
    setQueryRaw(q);
    if (page) navigate({ search: (p) => ({ ...(p.brand ? { brand: p.brand } : {}) }), replace: true });
  };

  const setSort = (v: boolean) => {
    setSortRaw(v);
    if (page) navigate({ search: (p) => ({ ...(p.brand ? { brand: p.brand } : {}) }), replace: true });
  };

  const activeBrand = brand ?? 'all';
  const brands = brandsFor(category);
  const items = filterProducts(category, query, activeBrand);
  const ordered = sort ? [...items].sort((a, b) => a.price - b.price) : items;
  const pg = paginate(ordered, page ?? 1);

  const go = (n: number) => {
    navigate({ search: (p) => ({ ...(p.brand ? { brand: p.brand } : {}), ...(n > 1 ? { page: n } : {}) }) });
    if (typeof window !== 'undefined') window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  return (
    <div className="container-au pb-16">
      <div className="page-title">
        <div className="section-kicker">AU Electronics / Showroom</div>
        <h1>{names[category] ?? 'Showroom Collection'}</h1>
        <p>Verified hardware in stock at KN 48 Street Kigali. Available for immediate pickup or same-day express delivery.</p>
      </div>

      <div className="catalog-controls">
        {Object.entries(names).map(([key, name]) => (
          <Button asChild key={key} variant={category === key ? 'showroom' : 'outline'} size="sm">
            <Link to="/shop/$category" params={{ category: key }} search={{}}>{name}</Link>
          </Button>
        ))}
        <input 
          aria-label="Filter products" 
          placeholder="Filter by name, specs or brand…" 
          value={query} 
          onChange={e => setQuery(e.target.value)} 
        />
        <Button variant="ghost" size="sm" onClick={() => setSort(!sort)}>
          {sort ? 'Price: Low to High' : 'Sort by Price'}
        </Button>
      </div>

      {brands.length > 1 && (
        <div className="catalog-controls" aria-label="Filter by brand">
          <Button variant={activeBrand === 'all' ? 'showroom' : 'outline'} size="sm" onClick={() => navigate({ search: {} })}>
            All Brands
          </Button>
          {brands.map(b => (
            <Button key={b} variant={activeBrand === b ? 'showroom' : 'outline'} size="sm" onClick={() => navigate({ search: { brand: b } })}>
              {b}
            </Button>
          ))}
        </div>
      )}

      {ordered.length > 0 ? (
        <>
          <p className="text-xs text-muted-foreground mb-4">Showing {pg.from}–{pg.to} of {ordered.length} verified products</p>
          <ProductGrid items={pg.items} />
          {pg.pages > 1 && (
            <nav className="pager" aria-label="Pages">
              <Button variant="outline" size="sm" disabled={pg.current === 1} onClick={() => go(pg.current - 1)}>
                <ChevronLeft /> Previous
              </Button>
              {pageList(pg.current, pg.pages).map((n, i) => (
                n === '…' ? (
                  <span key={'e' + i} className="px-2 text-muted-foreground">…</span>
                ) : (
                  <Button key={n} size="sm" variant={n === pg.current ? 'showroom' : 'outline'} aria-current={n === pg.current ? 'page' : undefined} onClick={() => go(n)}>
                    {n}
                  </Button>
                )
              ))}
              <Button variant="outline" size="sm" disabled={pg.current === pg.pages} onClick={() => go(pg.current + 1)}>
                Next <ChevronRight />
              </Button>
            </nav>
          )}
        </>
      ) : (
        <p className="py-16 text-muted-foreground">No matching products found. Try adjusting your search or brand selection.</p>
      )}
    </div>
  );
}
