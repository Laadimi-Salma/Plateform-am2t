import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function PropositionsList({ propositions }) {
  return (
    <div>
      <h1>Propositions</h1>
      <Link href={route('propositions.create')}>Créer</Link>
      <ul>
        {propositions && propositions.map(p => (
          <li key={p.id_proposition}>{p.entite_cible} - <Link href={route('propositions.edit', p.id_proposition)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
