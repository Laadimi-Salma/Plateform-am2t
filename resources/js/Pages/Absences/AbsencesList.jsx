import React from 'react';
import { Inertia } from '@inertiajs/inertia';
import { Link } from '@inertiajs/inertia-react';

export default function AbsencesList({ absences }) {
  return (
    <div>
      <h1>Absences</h1>
      <Link href={route('absences.create')}>Créer</Link>
      <ul>
        {absences && absences.map(a => (
          <li key={a.id}>{a.date} - <Link href={route('absences.edit', a.id)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
