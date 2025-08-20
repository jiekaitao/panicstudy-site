'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';

export default function AdminActions() {
  const router = useRouter();
  const [searchEmail, setSearchEmail] = useState('');

  const handleUserSearch = (e: React.FormEvent) => {
    e.preventDefault();
    if (searchEmail) {
      router.push(`/c/admin/users?search=${encodeURIComponent(searchEmail)}`);
    }
  };

  return (
    <div className="card">
      <div className="card-body">
        <h5 className="card-title mb-4">Quick User Search</h5>
        <form onSubmit={handleUserSearch}>
          <div className="form-group">
            <input
              type="email"
              className="form-control"
              placeholder="Enter user email..."
              value={searchEmail}
              onChange={(e) => setSearchEmail(e.target.value)}
            />
          </div>
          <button type="submit" className="btn btn-primary">
            Search User
          </button>
        </form>
      </div>
    </div>
  );
}