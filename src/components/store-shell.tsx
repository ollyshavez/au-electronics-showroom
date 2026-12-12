import { imageTint } from '@/components/product-grid';
import { useState, type ReactNode } from 'react';
import { Link } from '@tanstack/react-router';
import { Search, UserRound, ShoppingBag, Menu, ArrowUpRight, Instagram, Minus, Plus, Trash2, MapPin, CheckCircle2, ShieldCheck, Phone } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogTitle, DialogDescription } from '@/components/ui/dialog';
import { useStore } from '@/components/store-context';
import { filterProducts, formatPrice } from '@/lib/catalog';

const categories = ['Phones', 'Laptops', 'Audio', 'Accessories', 'Electronics'];

export function StoreShell({ children }: { children: ReactNode }) {
  const [menu, setMenu] = useState(false);
  const [search, setSearch] = useState(false);
  const [query, setQuery] = useState('');
  const [account, setAccount] = useState(false);
  const [checkoutModal, setCheckoutModal] = useState(false);
  const [orderDone, setOrderDone] = useState(false);
  const [orderRef, setOrderRef] = useState('');
  const [custName, setCustName] = useState('');
  const [custPhone, setCustPhone] = useState('');
  const [custDistrict, setCustDistrict] = useState('Gasabo');

  const { cart, add, change, cartOpen, setCartOpen, selected, setSelected, clearCart } = useStore();
  const count = cart.reduce((n, i) => n + i.quantity, 0);
  const subtotal = cart.reduce((sum, i) => sum + i.product.price * i.quantity, 0);

  const handleCheckout = () => {
    if (!custName || !custPhone) {
      alert('Please enter your full name and Rwandan phone number.');
      return;
    }
    const ref = 'AU-2026-' + Math.floor(1000 + Math.random() * 9000);
    setOrderRef(ref);
    setOrderDone(true);
    setCheckoutModal(false);
    clearCart();
  };

  return (
    <>
      <div className="announcement">
        AU ELECTRONICS — BEYOND THE BEST <span className="mx-3 text-primary">•</span> Flagship Showroom: KN 48 Street, Kigali, Rwanda <span className="mx-3 text-primary">•</span> Tel: 0787 485 447
      </div>
      
      <header className="site-header">
        <div className="container-au header-inner">
          <Link to="/" aria-label="AU Electronics home" className="flex items-center gap-3">
            <img className="brand-logo" src="public/assets/logo.svg" alt="AU Electronics — Beyond the Best" />
          </Link>
          <nav className="main-nav" aria-label="Main navigation">
            <Link to="/" activeOptions={{ exact: true }}>Home</Link>
            {categories.map(c => (
              <Link key={c} to="/shop/$category" params={{ category: c.toLowerCase() }}>{c}</Link>
            ))}
            <Link to="/deals">Deals & Offers</Link>
            <Link to="/about">About Us</Link>
          </nav>
          <div className="header-tools">
            <Button variant="ghost" size="icon" aria-label="Search products" title="Search products" onClick={() => setSearch(true)}>
              <Search className="size-[18px]" />
            </Button>
            <Button variant="ghost" size="icon" aria-label="Account" title="Account" onClick={() => setAccount(true)}>
              <UserRound className="size-[18px]" />
            </Button>
            <Button variant="ghost" size="icon" className="relative" aria-label={`Shopping bag, ${count} items`} title="Shopping bag" onClick={() => setCartOpen(true)}>
              <ShoppingBag className="size-[18px]" />
              {count > 0 && (
                <span className="absolute right-0 top-0 rounded-full bg-primary text-primary-foreground text-[8px] min-w-4 h-4 flex items-center justify-center font-bold">
                  {count}
                </span>
              )}
            </Button>
            <Button variant="ghost" size="icon" className="md:hidden" aria-label="Open navigation" onClick={() => setMenu(true)}>
              <Menu />
            </Button>
          </div>
        </div>
      </header>

      <main>{children}</main>

      <footer>
        <div className="container-au">
          <div className="footer-grid">
            <div className="footer-brand">
              <img src="public/assets/logo.svg" alt="AU Electronics" className="w-48 h-auto" />
              <p className="mt-3 text-xs leading-relaxed">
                Beyond the Best.<br />
                Flagship Technology Showroom.<br />
                KN 48 Street, Kigali, Rwanda.
              </p>
            </div>
            <div>
              <h3>Explore Catalog</h3>
              {categories.map(c => (
                <Link key={c} to="/shop/$category" params={{ category: c.toLowerCase() }}>{c}</Link>
              ))}
              <Link to="/deals">Special Offers</Link>
            </div>
            <div>
              <h3>Customer Care</h3>
              <Link to="/about">About AU Electronics</Link>
              <Link to="/support">Kigali Express Delivery</Link>
              <Link to="/support">MTN & Airtel MoMo Payment</Link>
              <Link to="/support">12-Month Hardware Warranty</Link>
            </div>
            <div>
              <h3>Direct Contact</h3>
              <a href="tel:+250787485447">📞 +250 787 485 447</a>
              <a href="https://wa.me/250787485447" target="_blank" rel="noreferrer">💬 WhatsApp Direct ↗</a>
              <a href="https://www.instagram.com/au_electronicis/" target="_blank" rel="noreferrer">📷 Instagram ↗</a>
              <a href="https://www.tiktok.com/@au_electronics" target="_blank" rel="noreferrer">🎵 TikTok ↗</a>
              <span className="contact-line">KN 48 Street, Kigali</span>
            </div>
          </div>
          <div className="footer-bottom">
            <span>© 2026 AU Electronics Ltd. All rights reserved. Kigali, Rwanda.</span>
            <div className="flex gap-6">
              <Link to="/privacy">Privacy Policy</Link>
              <Link to="/terms">Terms & Conditions</Link>
              <span className="flex items-center gap-1"><MapPin className="size-3" /> Kigali, Rwanda</span>
            </div>
          </div>
        </div>
      </footer>

      {/* Mobile Menu */}
      <Dialog open={menu} onOpenChange={setMenu}>
        <DialogContent>
          <DialogTitle>AU Electronics Showroom</DialogTitle>
          <DialogDescription>Beyond the Best · Kigali, Rwanda</DialogDescription>
          <nav className="flex flex-col gap-4 py-4">
            <Link to="/" onClick={() => setMenu(false)}>Home</Link>
            {categories.map(c => (
              <Link key={c} to="/shop/$category" params={{ category: c.toLowerCase() }} onClick={() => setMenu(false)}>{c}</Link>
            ))}
            <Link to="/deals" onClick={() => setMenu(false)}>Deals & Offers</Link>
            <Link to="/about" onClick={() => setMenu(false)}>About AU</Link>
          </nav>
        </DialogContent>
      </Dialog>

      {/* Search Modal */}
      <Dialog open={search} onOpenChange={setSearch}>
        <DialogContent>
          <DialogTitle>Search AU Electronics Catalog</DialogTitle>
          <DialogDescription>Find smartphones, laptops, audio systems and accessories.</DialogDescription>
          <input 
            autoFocus 
            className="search-input" 
            aria-label="Search catalogue" 
            placeholder="Search phones, laptops, JBL, Sony..." 
            value={query} 
            onChange={e => setQuery(e.target.value)} 
          />
          <div className="max-h-[50vh] overflow-auto mt-2">
            {filterProducts('all', query).map(p => (
              <Button key={p.id} variant="ghost" className="w-full h-auto justify-start py-3" onClick={() => { setSearch(false); setSelected(p); }}>
                <img src={p.image} style={imageTint(p)} alt="" className="size-14 object-contain" />
                <span className="text-left ml-3">
                  <span className="block text-sm font-semibold">{p.name}</span>
                  <span className="block text-xs text-primary font-bold mt-0.5">{formatPrice(p.price)}</span>
                  <span className="block text-[10px] text-muted-foreground">{p.specs}</span>
                </span>
                <ArrowUpRight className="ml-auto" />
              </Button>
            ))}
            {filterProducts('all', query).length === 0 && (
              <p className="py-5 text-sm text-muted-foreground">No products match “{query}”.</p>
            )}
          </div>
        </DialogContent>
      </Dialog>

      {/* Account / Support Modal */}
      <Dialog open={account} onOpenChange={setAccount}>
        <DialogContent>
          <DialogTitle>AU Electronics Customer Care</DialogTitle>
          <DialogDescription>Visit our flagship showroom or contact our team directly in Kigali.</DialogDescription>
          <div className="space-y-3 py-2 text-xs text-muted-foreground">
            <div>📍 <strong>Location:</strong> KN 48 Street, Kigali, Rwanda</div>
            <div>⚡ <strong>Delivery:</strong> Same-day delivery across Gasabo, Kicukiro & Nyarugenge</div>
            <div>💳 <strong>Payment:</strong> MTN Mobile Money, Airtel Money, or Cash on Delivery</div>
          </div>
          <div className="flex gap-2 pt-2">
            <Button asChild variant="showroom" className="flex-1">
              <a href="tel:+250787485447"><Phone className="size-4 mr-1" /> Call 0787 485 447</a>
            </Button>
            <Button asChild variant="outline" className="flex-1">
              <a href="https://wa.me/250787485447" target="_blank" rel="noreferrer">WhatsApp Us <ArrowUpRight className="size-4 ml-1" /></a>
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* Shopping Bag Dialog */}
      <Dialog open={cartOpen} onOpenChange={setCartOpen}>
        <DialogContent>
          <DialogTitle>Your Shopping Bag <span className="text-muted-foreground">({count})</span></DialogTitle>
          <DialogDescription>Official AU Electronics products with verified warranty in Kigali.</DialogDescription>
          <div className="max-h-[45vh] overflow-auto">
            {cart.length === 0 ? (
              <p className="py-10 text-sm text-muted-foreground text-center">Your shopping bag is empty.</p>
            ) : (
              cart.map(i => (
                <div key={i.product.id} className="cart-row">
                  <img src={i.product.image} style={imageTint(i.product)} alt={i.product.name} />
                  <div className="flex-1">
                    <h3>{i.product.name}</h3>
                    <p className="font-bold text-primary">{formatPrice(i.product.price)}</p>
                    <div className="flex items-center gap-2 mt-2">
                      <Button size="icon" variant="outline" aria-label={`Decrease ${i.product.name} quantity`} onClick={() => change(i.product.id, -1)}>
                        <Minus />
                      </Button>
                      <span className="text-xs w-4 text-center">{i.quantity}</span>
                      <Button size="icon" variant="outline" aria-label={`Increase ${i.product.name} quantity`} onClick={() => change(i.product.id, 1)}>
                        <Plus />
                      </Button>
                    </div>
                  </div>
                  <Button size="icon" variant="ghost" aria-label={`Remove ${i.product.name}`} onClick={() => change(i.product.id, -i.quantity)}>
                    <Trash2 />
                  </Button>
                </div>
              ))
            )}
          </div>
          {cart.length > 0 && (
            <div className="flex justify-between text-sm font-bold py-3 border-t border-border">
              <span>Subtotal</span>
              <span className="text-primary">{formatPrice(subtotal)}</span>
            </div>
          )}
          {cart.length > 0 && (
            <Button variant="showroom" onClick={() => { setCartOpen(false); setCheckoutModal(true); }}>
              Proceed to Checkout <ArrowUpRight />
            </Button>
          )}
        </DialogContent>
      </Dialog>

      {/* Quick Checkout Dialog */}
      <Dialog open={checkoutModal} onOpenChange={setCheckoutModal}>
        <DialogContent>
          <DialogTitle>Express Checkout (Kigali, Rwanda)</DialogTitle>
          <DialogDescription>Confirm delivery details and pay via MTN MoMo, Airtel Money, or Cash on Delivery.</DialogDescription>
          <div className="space-y-3 py-2 text-xs">
            <div>
              <label className="block font-semibold mb-1">Your Full Name</label>
              <input 
                type="text" 
                placeholder="e.g. Jean-Claude" 
                value={custName} 
                onChange={e => setCustName(e.target.value)} 
                className="w-full bg-card border border-border rounded p-2 text-xs" 
              />
            </div>
            <div>
              <label className="block font-semibold mb-1">Phone Number (MTN / Airtel)</label>
              <input 
                type="tel" 
                placeholder="078... / 079... / 072..." 
                value={custPhone} 
                onChange={e => setCustPhone(e.target.value)} 
                className="w-full bg-card border border-border rounded p-2 text-xs" 
              />
            </div>
            <div>
              <label className="block font-semibold mb-1">Kigali District</label>
              <select 
                value={custDistrict} 
                onChange={e => setCustDistrict(e.target.value)} 
                className="w-full bg-card border border-border rounded p-2 text-xs"
              >
                <option value="Gasabo">Gasabo (Kacyiru, Remera, Kimihurura)</option>
                <option value="Kicukiro">Kicukiro (Niboye, Kanombe)</option>
                <option value="Nyarugenge">Nyarugenge (Downtown, Kiyovu)</option>
              </select>
            </div>
            <div className="p-3 bg-muted rounded text-[11px]">
              <div><strong>Subtotal:</strong> {formatPrice(subtotal)}</div>
              <div><strong>Kigali Courier:</strong> 2,000 RWF</div>
              <div className="font-bold text-sm text-primary mt-1">Total: {formatPrice(subtotal + 2000)}</div>
            </div>
            <Button variant="showroom" className="w-full" onClick={handleCheckout}>
              Confirm & Place Order
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* Order Confirmed Dialog */}
      <Dialog open={orderDone} onOpenChange={setOrderDone}>
        <DialogContent>
          <div className="text-center py-4 space-y-3">
            <CheckCircle2 className="size-12 text-green-500 mx-auto" />
            <DialogTitle>Order Successfully Placed!</DialogTitle>
            <DialogDescription>
              Reference: <strong className="text-primary">{orderRef}</strong>
            </DialogDescription>
            <p className="text-xs text-muted-foreground">
              Our Kigali delivery team will contact you on <strong>{custPhone}</strong>. You can also message us directly on WhatsApp to expedite dispatch.
            </p>
            <Button asChild variant="showroom">
              <a href={`https://wa.me/250787485447?text=Hello%20AU%20Electronics%2C%20I%20have%20placed%20order%20${orderRef}.`} target="_blank" rel="noreferrer">
                WhatsApp Dispatch Team
              </a>
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* Product Detail Quick View */}
      <Dialog open={selected !== null} onOpenChange={open => { if (!open) setSelected(null); }}>
        <DialogContent>
          {selected && (
            <>
              <DialogTitle>{selected.name}</DialogTitle>
              <DialogDescription>{selected.brand ? `${selected.brand} • ` : ''}{selected.category}</DialogDescription>
              <img src={selected.image} style={imageTint(selected)} alt={selected.name} className="w-full h-56 object-contain bg-card rounded-md p-4" />
              <p className="text-xs text-muted-foreground font-semibold">{selected.specs}</p>
              <p className="text-sm leading-relaxed">{selected.description}</p>
              <p className="font-extrabold text-base text-primary">{formatPrice(selected.price)}</p>
              <p className="text-xs text-green-600 font-semibold flex items-center gap-1">
                <ShieldCheck className="size-3.5" /> In Stock at KN 48 Street Kigali Showroom · 12-Month AU Warranty
              </p>
              <Button variant="showroom" onClick={() => add(selected)}>
                <Plus /> Add to Shopping Bag
              </Button>
            </>
          )}
        </DialogContent>
      </Dialog>
    </>
  );
}
