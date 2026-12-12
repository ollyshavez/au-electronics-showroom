import { createContext, useContext, useState, type ReactNode } from 'react';
import type { Product } from '@/lib/catalog';

type CartItem = { product: Product; quantity: number };
type Store = { 
  cart: CartItem[]; 
  add: (p: Product) => void; 
  change: (id: string, delta: number) => void; 
  clearCart: () => void;
  cartOpen: boolean; 
  setCartOpen: (open: boolean) => void; 
  selected: Product | null; 
  setSelected: (p: Product | null) => void 
};

const StoreContext = createContext<Store | null>(null);

export function StoreProvider({ children }: { children: ReactNode }) {
  const [cart, setCart] = useState<CartItem[]>([]);
  const [cartOpen, setCartOpen] = useState(false);
  const [selected, setSelected] = useState<Product | null>(null);

  const add = (product: Product) => {
    setCart(items => {
      const existing = items.find(i => i.product.id === product.id);
      return existing ? items.map(i => i.product.id === product.id ? { ...i, quantity: i.quantity + 1 } : i) : [...items, { product, quantity: 1 }];
    });
    setSelected(null);
    setCartOpen(true);
  };

  const change = (id: string, delta: number) =>
    setCart(items => items.map(i => i.product.id === id ? { ...i, quantity: Math.max(0, i.quantity + delta) } : i).filter(i => i.quantity > 0));

  const clearCart = () => setCart([]);

  return (
    <StoreContext.Provider value={{ cart, add, change, clearCart, cartOpen, setCartOpen, selected, setSelected }}>
      {children}
    </StoreContext.Provider>
  );
}

export function useStore() {
  const value = useContext(StoreContext);
  if (!value) throw new Error('Store provider is required');
  return value;
}
