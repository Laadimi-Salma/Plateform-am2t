import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function FormationsList({ formations }) {
  return (
    <div>
      <h1>Formations</h1>
      <Link href={route('formations.create')}>Créer</Link>
      <ul>
        {formations && formations.map(f => (
          <li key={f.id_formation}>{f.nomFormation} - <Link href={route('formations.edit', f.id_formation)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
