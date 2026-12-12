import { createFileRoute } from '@tanstack/react-router';
import { InformationPage } from '@/components/information-page';
import { pageHead } from '@/lib/page-head';

export const Route = createFileRoute('/privacy')({
  head: () => pageHead('Privacy Policy — AU Electronics', 'Data protection and customer privacy commitments at AU Electronics Kigali, Rwanda.'),
  component: Privacy
});

function Privacy() {
  return (
    <InformationPage title="Privacy Policy">
      <p>
        At AU Electronics Ltd (Kigali, Rwanda), we are committed to protecting your personal data in accordance with Rwandan law and digital commerce best practices.
      </p>

      <h2>Information We Collect</h2>
      <p>
        When you place an order or contact our showroom, we collect only the necessary details to process your transaction: your name, telephone number (for MTN/Airtel MoMo notifications and delivery coordination), email address, and physical delivery address in Rwanda.
      </p>

      <h2>Payment Security</h2>
      <p>
        We do not store your Mobile Money PIN or financial credentials. All mobile payments (MTN Mobile Money, Airtel Money) are processed securely through certified operator gateways with USSD subscriber authorization.
      </p>

      <h2>Data Use & Confidentiality</h2>
      <p>
        Your contact details are strictly used to fulfill your hardware orders, coordinate motorcycle courier dispatch, and provide after-sales warranty support. We never sell, rent, or distribute customer information to external third parties.
      </p>

      <h2>Contact Our Privacy Officer</h2>
      <p>
        For inquiries regarding your personal data or to request account deletion, visit our showroom at KN 48 Street, Kigali, or call our hotline on <a href="tel:+250787485447">0787 485 447</a>.
      </p>
    </InformationPage>
  );
}
