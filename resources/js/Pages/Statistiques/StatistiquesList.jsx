import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function StatistiquesList({ statistiques }) {
  return (
    <div>
      <h1>Statistiques</h1>
      <Link href={route('statistiques.create')}>Générer</Link>
      <ul>
        {statistiques && statistiques.map(s => (
          <li key={s.id_rapport}>{s.type_rapport} - <Link href={route('statistiques.edit', s.id_rapport)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
