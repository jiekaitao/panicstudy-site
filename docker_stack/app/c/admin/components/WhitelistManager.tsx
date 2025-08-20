'use client';

import { useState } from 'react';

interface WhitelistedUser {
  id: string;
  name: string;
  email: string;
}

interface WhitelistManagerProps {
  users: WhitelistedUser[];
  domain: string;
  onAdd: (email: string) => Promise<void>;
  onRemove: (userId: string) => Promise<void>;
}

export default function WhitelistManager({ users, domain, onAdd, onRemove }: WhitelistManagerProps) {
  const [searchTerm, setSearchTerm] = useState('');
  const [showAddModal, setShowAddModal] = useState(false);
  const [newEmail, setNewEmail] = useState('');
  const [adding, setAdding] = useState(false);
  const [removing, setRemoving] = useState<string | null>(null);

  const filteredUsers = users.filter(user =>
    user.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    user.email.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const handleAdd = async () => {
    if (!newEmail.trim()) return;
    
    setAdding(true);
    try {
      await onAdd(newEmail);
      setNewEmail('');
      setShowAddModal(false);
    } finally {
      setAdding(false);
    }
  };

  const handleRemove = async (userId: string) => {
    if (!confirm('Are you sure you want to remove this tutor from the whitelist?')) return;
    
    setRemoving(userId);
    try {
      await onRemove(userId);
    } finally {
      setRemoving(null);
    }
  };

  return (
    <div>
      {/* Search Bar */}
      <div className="mb-6">
        <input
          type="text"
          className="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Search for names..."
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
          style={{
            backgroundImage: "url('https://www.w3schools.com/css/searchicon.png')",
            backgroundPosition: '10px 12px',
            backgroundRepeat: 'no-repeat',
            backgroundSize: '20px'
          }}
        />
      </div>

      {/* Users Table */}
      <div className="bg-white rounded-lg shadow-sm overflow-hidden mb-4">
        <table className="w-full">
          <thead>
            <tr className="bg-gray-100 border-b border-gray-300">
              <th className="text-left py-3 px-4 font-semibold w-2/5">Name</th>
              <th className="text-left py-3 px-4 font-semibold w-2/5">E-Mail</th>
              <th className="text-center py-3 px-4 font-semibold w-1/5">Action</th>
            </tr>
          </thead>
          <tbody>
            {filteredUsers.length === 0 ? (
              <tr>
                <td colSpan={3} className="text-center py-8 text-gray-500">
                  No Tutors Whitelisted
                </td>
              </tr>
            ) : (
              filteredUsers.map((user) => (
                <tr key={user.id} className="border-b border-gray-200 hover:bg-gray-50">
                  <td className="py-3 px-4">{user.name}</td>
                  <td className="py-3 px-4">{user.email}</td>
                  <td className="py-3 px-4 text-center">
                    <button
                      onClick={() => handleRemove(user.id)}
                      disabled={removing === user.id}
                      className="px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      {removing === user.id ? 'Removing...' : 'REMOVE'}
                    </button>
                  </td>
                </tr>
              ))
            )}
          </tbody>
        </table>
      </div>

      {/* Add Button */}
      <button
        onClick={() => setShowAddModal(true)}
        className="w-full py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 font-medium"
      >
        ADD ( <span className="text-lg">+</span> )
      </button>

      {/* Add Modal */}
      {showAddModal && (
        <div className="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50">
          <div className="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 className="text-xl font-bold text-center mb-6">Add a Tutor</h3>
            
            <div className="mb-6">
              <label htmlFor="email" className="block mb-2">
                New Tutor&apos;s School Email <span className="text-red-500">*</span>
              </label>
              <input
                type="email"
                id="email"
                value={newEmail}
                onChange={(e) => setNewEmail(e.target.value)}
                placeholder={`example@${domain}`}
                className="w-full px-3 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                required
              />
            </div>

            <hr className="my-4" />

            <div className="flex justify-center space-x-4">
              <button
                onClick={handleAdd}
                disabled={adding || !newEmail.trim()}
                className="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {adding ? 'ADDING...' : 'ADD TUTOR'}
              </button>
              <button
                onClick={() => {
                  setShowAddModal(false);
                  setNewEmail('');
                }}
                className="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500"
              >
                CANCEL
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}