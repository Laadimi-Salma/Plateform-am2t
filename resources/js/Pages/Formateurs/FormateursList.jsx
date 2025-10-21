import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function FormateursList({ formateurs }) {
  return (
    <div>
      <h1>Formateurs</h1>
      <Link href={route('formateurs.create')}>Créer</Link>
      <ul>
        {formateurs && formateurs.map(f => (
          <li key={f.id}>{f.nom} {f.prenom} - <Link href={route('formateurs.edit', f.id)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
