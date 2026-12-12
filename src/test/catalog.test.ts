import { describe, expect, it } from 'vitest';
import { products, filterProducts, brandsFor, formatPrice } from '@/lib/catalog';
describe('Demonstration catalogue rules',()=>{
 it('never represents demonstration listings as confirmed stock',()=>{expect(products.length).toBe(257);for(const p of products){expect(p.demo).toBe(true);expect(p.availability).toBe('Unconfirmed');}});
 it('shows prices in Rwandan francs',()=>{expect(formatPrice(1450000)).toBe('1,450,000 RWF');});
 it('keeps category shopping results in the requested collection',()=>{expect(filterProducts('electronics').map(p=>p.id)).toHaveLength(19);expect(filterProducts('phones')).toHaveLength(32);expect(filterProducts('accessories')).toHaveLength(206);});
 it('only sells phones, electronics and accessories',()=>{expect(new Set(products.map(p=>p.category))).toEqual(new Set(['Phones','Electronics','Accessories']));});
 it('searches names and specifications',()=>{expect(filterProducts('all','titanium black').map(p=>p.id)).toEqual(['galaxy-s24']);expect(filterProducts('all','not-a-product')).toHaveLength(0);});
 it('filters each collection by brand subcategory',()=>{expect(brandsFor('phones')).toEqual(['Apple','AU Electronics','Google','Huawei','Infinix','itel','Oppo','Realme','Samsung','Tecno']);expect(filterProducts('phones','','Samsung').every(p=>p.brand==='Samsung')).toBe(true);expect(filterProducts('electronics','','Lenovo')).toHaveLength(4);expect(filterProducts('phones','','itel').map(p=>p.id)).toEqual(['itel-a70']);});
});
