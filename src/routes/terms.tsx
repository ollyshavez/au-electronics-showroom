import { createFileRoute } from '@tanstack/react-router';
import { InformationPage } from '@/components/information-page';
import { pageHead } from '@/lib/page-head';

export const Route = createFileRoute('/terms')({
  head: () => pageHead('Terms & Conditions — AU Electronics', 'Terms of sale, warranty, and delivery policies for AU Electronics Kigali, Rwanda.'),
  component: Terms
});

function Terms() {
  return (
    <InformationPage title="Terms & Conditions of Sale">
      <p>
        These terms govern online orders and showroom purchases made with AU Electronics Ltd, based at KN 48 Street, Kigali, Rwanda.
      </p>

      <h2>Product Authenticity & Pricing</h2>
      <p>
        All products displayed in our catalog are brand-new, original hardware. Prices are quoted in Rwandan Francs (RWF) inclusive of applicable taxes. In the event of a typographical error, we reserve the right to correct prices prior to order dispatch.
      </p>

      <h2>Orders & Mobile Payment</h2>
      <p>
        Orders may be placed via our website or direct WhatsApp/telephone contact. Payments are accepted via MTN Mobile Money, Airtel Money, Card, or Cash on Delivery for Kigali addresses.
      </p>

      <h2>Delivery Policies</h2>
      <p>
        Express Kigali courier delivery is typically completed within 3 hours during showroom operating hours. Standard delivery across Rwanda is completed within 24–48 hours. Risk of loss passes to the customer upon verified physical handover.
      </p>

      <h2>12-Month Hardware Warranty</h2>
      <p>
        Hardware is covered by a 12-month manufacturer warranty against manufacturing defects. The warranty does not cover accidental physical damage, liquid ingress, or unauthorized third-party modifications.
      </p>
    </InformationPage>
  );
}
