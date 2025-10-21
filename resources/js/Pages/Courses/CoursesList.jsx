import React from 'react';
import { Link } from '@inertiajs/inertia-react';

export default function CoursesList({ courses }) {
  return (
    <div>
      <h1>Courses</h1>
      <Link href={route('courses.create')}>Créer</Link>
      <ul>
        {courses && courses.map(c => (
          <li key={c.id}>{c.titre} - <Link href={route('courses.edit', c.id)}>Éditer</Link></li>
        ))}
      </ul>
    </div>
  );
}
