'use client';

import { useState } from 'react';

interface UserSearchProps {
  onSearch: (term: string) => void;
  initialValue?: string;
}

export default function UserSearch({ onSearch, initialValue = '' }: UserSearchProps) {
  const [searchTerm, setSearchTerm] = useState(initialValue);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onSearch(searchTerm);
  };

  return (
    <div className="card">
      <div className="card-body">
        <h5 className="card-title">Search Users</h5>
        <form onSubmit={handleSubmit}>
          <div className="form-group">
            <label>Email or Username</label>
            <input
              type="text"
              className="form-control"
              placeholder="Enter email or username..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
            />
          </div>
          <button type="submit" className="btn btn-primary">
            Search
          </button>
        </form>
      </div>
    </div>
  );
}