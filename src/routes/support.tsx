import { createFileRoute } from '@tanstack/react-router';
import { Phone, MapPin, Truck, CreditCard, ShieldCheck, ArrowUpRight } from 'lucide-react';
import { InformationPage } from '@/components/information-page';
import { Button } from '@/components/ui/button';
import { pageHead } from '@/lib/page-head';

export const Route = createFileRoute('/support')({
  head: () => pageHead('Customer Support & Delivery — AU Electronics', 'Contact AU Electronics Kigali for customer support, MTN MoMo payments, order delivery, and warranty policies.'),
  component: Support
});

function Support() {
  return (
    <InformationPage title="Customer Care & Support">
      <p>
        We are here to assist you with order placements, delivery tracking, payment queries and hardware support across Rwanda.
      </p>

      <h2>Showroom & Direct Contact</h2>
      <div className="space-y-2 text-sm text-muted-foreground my-4">
        <div>📍 <strong>Location:</strong> AU Electronics Ltd, KN 48 Street, Kigali, Rwanda</div>
        <div>📞 <strong>Telephone Hotline:</strong> <a href="tel:+250787485447" className="text-primary font-bold">0787 485 447</a></div>
        <div>💬 <strong>WhatsApp Support:</strong> Available 7 days a week (8:00 AM – 8:00 PM CAT)</div>
      </div>

      <div className="flex gap-4 my-6">
        <Button asChild variant="showroom">
          <a href="tel:+250787485447">
            <Phone className="size-4 mr-2" /> Call 0787 485 447
          </a>
        </Button>
        <Button asChild variant="outline">
          <a href="https://wa.me/250787485447" target="_blank" rel="noreferrer">
            WhatsApp Live Chat <ArrowUpRight className="size-4 ml-1" />
          </a>
        </Button>
      </div>

      <h2>Payment Options in Rwanda</h2>
      <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 my-4">
        <div className="p-3 bg-muted/40 border border-border rounded-lg text-xs space-y-1">
          <div className="font-bold text-foreground">MTN Mobile Money</div>
          <p className="text-muted-foreground">Instant USSD push prompt (*182*...) or pay on delivery.</p>
        </div>
        <div className="p-3 bg-muted/40 border border-border rounded-lg text-xs space-y-1">
          <div className="font-bold text-foreground">Airtel Money</div>
          <p className="text-muted-foreground">Direct wallet transfer and instant verification.</p>
        </div>
        <div className="p-3 bg-muted/40 border border-border rounded-lg text-xs space-y-1">
          <div className="font-bold text-foreground">Cash on Delivery</div>
          <p className="text-muted-foreground">Available for all Kigali district addresses.</p>
        </div>
      </div>

      <h2>Delivery Coverage & Timelines</h2>
      <div className="space-y-2 text-xs text-muted-foreground my-4">
        <div>⚡ <strong>Express Kigali Courier:</strong> Within 3 hours across Gasabo, Kicukiro, and Nyarugenge (5,000 RWF).</div>
        <div>🚚 <strong>Standard Delivery:</strong> Next-day delivery (2,000 RWF or Free on orders over 100,000 RWF).</div>
        <div>📦 <strong>Upcountry Rwanda:</strong> 24–48 hours to Musanze, Huye, Rubavu, and Rwamagana (6,000 RWF).</div>
        <div>🏪 <strong>Showroom Pickup:</strong> Free immediate collection at KN 48 Street, Kigali.</div>
      </div>

      <h2>12-Month Hardware Guarantee</h2>
      <p>
        Every brand-new smartphone, laptop and audio unit purchased through AU Electronics includes our 12-Month Hardware Guarantee against manufacturer defects, backed by on-site technical inspection in Kigali.
      </p>
    </InformationPage>
  );
}
