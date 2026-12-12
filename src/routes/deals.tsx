import { createFileRoute } from '@tanstack/react-router';
import { Instagram, ArrowUpRight, Tag, Zap, Truck } from 'lucide-react';
import { InformationPage } from '@/components/information-page';
import { Button } from '@/components/ui/button';
import { pageHead } from '@/lib/page-head';

export const Route = createFileRoute('/deals')({
  head: () => pageHead('Deals & Offers — AU Electronics', 'Current promotions, discounts, coupon codes and special offers at AU Electronics Kigali.'),
  component: Deals
});

function Deals() {
  return (
    <InformationPage title="Current Promotions & Kigali Offers">
      <p>
        Enjoy exclusive showroom discounts and verified deals on flagship smartphones, high-performance laptops and studio sound systems in Kigali, Rwanda.
      </p>

      <div className="space-y-4 my-6">
        <div className="p-4 bg-muted/60 border border-border rounded-lg">
          <div className="flex items-center gap-2 text-primary font-bold text-sm">
            <Tag className="size-4" /> KIGALI2026 — 5% Off Storewide
          </div>
          <p className="text-xs text-muted-foreground mt-1">
            Use code <code className="bg-card px-1.5 py-0.5 rounded font-mono text-primary">KIGALI2026</code> during checkout to receive 5% off any smartphone, laptop or audio purchase.
          </p>
        </div>

        <div className="p-4 bg-muted/60 border border-border rounded-lg">
          <div className="flex items-center gap-2 text-primary font-bold text-sm">
            <Zap className="size-4" /> AUWELCOME — 15,000 RWF Voucher
          </div>
          <p className="text-xs text-muted-foreground mt-1">
            First-time online customer in Kigali? Enter code <code className="bg-card px-1.5 py-0.5 rounded font-mono text-primary">AUWELCOME</code> for an instant 15,000 RWF discount.
          </p>
        </div>

        <div className="p-4 bg-muted/60 border border-border rounded-lg">
          <div className="flex items-center gap-2 text-primary font-bold text-sm">
            <Truck className="size-4" /> Free Express Delivery in Kigali
          </div>
          <p className="text-xs text-muted-foreground mt-1">
            All orders over 100,000 RWF qualify for free express motorcycle courier delivery across Gasabo, Kicukiro, and Nyarugenge districts.
          </p>
        </div>
      </div>

      <h2>Follow AU Electronics</h2>
      <p>Stay tuned for new arrivals, flash deals and showroom unboxing videos directly from our KN 48 Street flagship store.</p>
      
      <div className="flex gap-3 mt-6">
        <Button asChild variant="outline">
          <a href="https://www.instagram.com/au_electronicis/" target="_blank" rel="noreferrer">
            <Instagram className="size-4 mr-2" /> Follow on Instagram <ArrowUpRight className="size-4 ml-1" />
          </a>
        </Button>
        <Button asChild variant="showroom">
          <a href="https://wa.me/250787485447" target="_blank" rel="noreferrer">
            WhatsApp Hotline <ArrowUpRight className="size-4 ml-1" />
          </a>
        </Button>
      </div>
    </InformationPage>
  );
}
