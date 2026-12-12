import { createFileRoute, Link } from '@tanstack/react-router';
import { ArrowRight, MapPin, Phone, ShieldCheck } from 'lucide-react';
import { InformationPage } from '@/components/information-page';
import { Button } from '@/components/ui/button';
import { pageHead } from '@/lib/page-head';

export const Route = createFileRoute('/about')({
  head: () => pageHead('About Us — AU Electronics', 'Meet AU Electronics, Kigali’s leading consumer electronics showroom on KN 48 Street, Kigali, Rwanda.'),
  component: About
});

function About() {
  return (
    <InformationPage title="AU Electronics — Beyond the Best">
      <p className="text-base leading-relaxed">
        AU Electronics is a premier consumer electronics retail brand based in Kigali, Rwanda, dedicated to delivering extraordinary technology and reliable hardware for the way you live and work.
      </p>

      <h2>Our Mission & Standards</h2>
      <p>
        In an evolving electronics market, customers deserve guaranteed product authenticity, transparent pricing in Rwandan Francs, and convenient shopping without repeated manual inquiries. AU Electronics provides a centralized platform bringing together the finest smartphones, business laptops, studio sound equipment and accessories.
      </p>

      <h2>The Kigali Flagship Experience</h2>
      <p>
        Located at <strong>KN 48 Street, Kigali</strong>, our showroom invites customers to test hardware in person, verify specifications, and receive expert recommendations from our dedicated team.
      </p>

      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 my-6">
        <div className="p-4 bg-muted/50 border border-border rounded-lg space-y-1">
          <div className="font-bold text-sm text-foreground flex items-center gap-2">
            <ShieldCheck className="size-4 text-primary" /> Verified Original
          </div>
          <p className="text-xs text-muted-foreground">
            All devices are 100% genuine with official manufacturer warranty and AU hardware guarantee.
          </p>
        </div>
        <div className="p-4 bg-muted/50 border border-border rounded-lg space-y-1">
          <div className="font-bold text-sm text-foreground flex items-center gap-2">
            <MapPin className="size-4 text-primary" /> KN 48 Street, Kigali
          </div>
          <p className="text-xs text-muted-foreground">
            Visit our physical showroom or order online for same-day express delivery across Kigali.
          </p>
        </div>
      </div>

      <h2>Direct Contact</h2>
      <p>
        Have questions about stock or need a technical recommendation? Our team is available 7 days a week.
      </p>

      <div className="flex flex-wrap gap-4 mt-6">
        <Button asChild variant="showroom">
          <Link to="/shop/$category" params={{ category: 'all' }}>
            Explore Catalogue <ArrowRight className="ml-1 size-4" />
          </Link>
        </Button>
        <Button asChild variant="outline">
          <a href="tel:+250787485447">
            <Phone className="size-4 mr-2" /> Call 0787 485 447
          </a>
        </Button>
      </div>
    </InformationPage>
  );
}
