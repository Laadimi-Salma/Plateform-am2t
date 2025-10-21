import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function PaymentsList({ payments }) {
  return (
    <div>
      <h1>Paiements</h1>
      <Link href={route('payments.create')}>Créer</Link>
      <ul>
        {payments && payments.map(p => (
          <li key={p.id_paiement}>{p.recu_numero} - <Link href={route('payments.edit', p.id_paiement)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
