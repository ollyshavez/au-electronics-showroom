import { describe, expect, it } from 'vitest';
import { paginate, pageList } from '@/lib/paginate';
const list=Array.from({length:257},(_,i)=>i);
describe('shop paging',()=>{
 it('shows 12 products per page',()=>{const r=paginate(list,1);expect(r.items).toHaveLength(12);expect(r.pages).toBe(22);});
 it('last page holds the remainder',()=>{expect(paginate(list,22).items).toEqual([252,253,254,255,256]);});
 it('clamps out-of-range pages',()=>{expect(paginate(list,99).current).toBe(22);expect(paginate(list,0).current).toBe(1);});
 it('condenses page numbers',()=>{expect(pageList(5,22)).toEqual([1,'…',4,5,6,'…',22]);});
});
