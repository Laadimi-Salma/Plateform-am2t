import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function EtudiantsList({ etudiants }) {
  return (
    <div>
      <h1>Etudiants</h1>
      <Link href={route('etudiants.create')}>Créer</Link>
      <ul>
        {etudiants && etudiants.map(e => (
          <li key={e.id}>{e.nom} {e.prenom} - <Link href={route('etudiants.edit', e.id)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
