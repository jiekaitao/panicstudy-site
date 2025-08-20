'use client';

import { useState } from 'react';

interface UserHours {
  id: string;
  name: string;
  email: string;
  hours: number;
}

interface HoursTableProps {
  users: UserHours[];
  onSelectUser: (userId: string) => void;
  onRedeem: (userId: string, hours: number) => void;
}

export default function HoursTable({ users, onSelectUser, onRedeem }: HoursTableProps) {
  const [redeemingUser, setRedeemingUser] = useState<string | null>(null);
  const [redeemAmount, setRedeemAmount] = useState<{ [key: string]: string }>({});

  const handleRedeemClick = (userId: string) => {
    setRedeemingUser(userId);
    setRedeemAmount({ ...redeemAmount, [userId]: '' });
  };

  const handleRedeemSubmit = (userId: string) => {
    const hours = parseFloat(redeemAmount[userId]);
    if (isNaN(hours) || hours <= 0) {
      alert('Please enter a valid number of hours');
      return;
    }
    
    const user = users.find(u => u.id === userId);
    if (user && hours > user.hours) {
      alert('Cannot redeem more hours than available');
      return;
    }

    onRedeem(userId, hours);
    setRedeemingUser(null);
    setRedeemAmount({ ...redeemAmount, [userId]: '' });
  };

  return (
    <div className="overflow-x-auto max-h-[600px] overflow-y-auto">
      <table className="w-full">
        <thead className="sticky top-0 bg-gray-100">
          <tr className="border-b border-gray-300">
            <th className="text-left py-3 px-4 font-semibold">Name</th>
            <th className="text-left py-3 px-4 font-semibold">E-Mail</th>
            <th className="text-left py-3 px-4 font-semibold">Hours Tutored</th>
            <th className="text-left py-3 px-4 font-semibold">ID</th>
            <th className="text-left py-3 px-4 font-semibold">Action</th>
          </tr>
        </thead>
        <tbody>
          {users.length === 0 ? (
            <tr>
              <td colSpan={5} className="text-center py-8 text-gray-500">
                No users with hours found
              </td>
            </tr>
          ) : (
            users.map((user) => (
              <tr key={user.id} className="border-b border-gray-200 hover:bg-gray-50">
                <td className="py-3 px-4">
                  <button
                    onClick={() => onSelectUser(user.id)}
                    className="text-blue-600 hover:underline"
                  >
                    {user.name}
                  </button>
                </td>
                <td className="py-3 px-4">{user.email}</td>
                <td className="py-3 px-4">{user.hours.toFixed(2)}</td>
                <td className="py-3 px-4">{user.id}</td>
                <td className="py-3 px-4">
                  {redeemingUser === user.id ? (
                    <div className="flex items-center space-x-2">
                      <input
                        type="number"
                        step="0.01"
                        placeholder="Hours"
                        value={redeemAmount[user.id] || ''}
                        onChange={(e) => setRedeemAmount({ 
                          ...redeemAmount, 
                          [user.id]: e.target.value 
                        })}
                        className="w-20 px-2 py-1 border border-gray-300 rounded"
                      />
                      <button
                        onClick={() => handleRedeemSubmit(user.id)}
                        className="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700"
                      >
                        Submit
                      </button>
                      <button
                        onClick={() => setRedeemingUser(null)}
                        className="px-3 py-1 bg-gray-400 text-white rounded hover:bg-gray-500"
                      >
                        Cancel
                      </button>
                    </div>
                  ) : (
                    <button
                      onClick={() => handleRedeemClick(user.id)}
                      className="px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                    >
                      Redeem
                    </button>
                  )}
                </td>
              </tr>
            ))
          )}
        </tbody>
      </table>
    </div>
  );
}