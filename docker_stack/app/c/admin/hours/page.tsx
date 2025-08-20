'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import HoursTable from '../components/HoursTable';
import Loading from '@/components/Loading';
import { useToast } from '@/hooks/useToast';

interface UserHours {
  id: string;
  name: string;
  email: string;
  hours: number;
}

interface HoursData {
  users: UserHours[];
  totalHours: number;
  totalSessions: number;
}

export default function CheckHoursPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [hoursData, setHoursData] = useState<HoursData | null>(null);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedUser, setSelectedUser] = useState<string | null>(null);

  useEffect(() => {
    if (status === 'loading') return;
    if (!session?.user || session.user.status !== 'admin') {
      router.push('/portal');
      return;
    }
    fetchHoursData();
  }, [session, status, router]);

  const fetchHoursData = async () => {
    try {
      const response = await fetch('/api/admin/hours');
      if (!response.ok) throw new Error('Failed to fetch hours data');
      const data = await response.json();
      setHoursData(data);
    } catch (error) {
      showToast('Failed to load hours data', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleRedeem = async (userId: string, hours: number) => {
    try {
      const response = await fetch('/api/admin/hours/redeem', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ userId, hours })
      });

      if (!response.ok) throw new Error('Failed to redeem hours');
      
      const result = await response.json();
      showToast(result.message, 'success');
      fetchHoursData(); // Refresh data
    } catch (error) {
      showToast('Failed to redeem hours', 'error');
    }
  };

  const filteredUsers = hoursData?.users.filter(user =>
    user.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    user.email.toLowerCase().includes(searchTerm.toLowerCase())
  ) || [];

  if (loading) return <Loading />;

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <section className="relative bg-gray-900 text-white py-20 rounded-b-[120px]">
        <div className="container mx-auto px-4">
          <div className="max-w-3xl">
            <h1 className="text-4xl font-bold mb-4">Check Club Hours</h1>
            <div className="flex items-center space-x-2 text-gray-300">
              <a href="/" className="hover:text-white">Portal</a>
              <span>/</span>
              <a href="/portal" className="hover:text-white">Admin</a>
              <span>/</span>
              <span className="text-white">Check Hours</span>
            </div>
          </div>
        </div>
      </section>

      {/* Content Section */}
      <section className="py-12">
        <div className="container mx-auto px-4">
          <div className="max-w-6xl mx-auto">
            <h2 className="text-2xl font-bold mb-4">Study Club Hours</h2>
            <p className="text-gray-600 mb-6">
              Listed below are the email-verified students enrolled in your study club. 
              Click on names to find detailed information about their tutoring sessions.
            </p>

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

            {/* Hours Table */}
            <div className="bg-white rounded-lg shadow-sm overflow-hidden">
              <HoursTable 
                users={filteredUsers}
                onSelectUser={setSelectedUser}
                onRedeem={handleRedeem}
              />
            </div>

            {/* Total Statistics */}
            <div className="mt-8 bg-white rounded-lg shadow-sm p-6">
              <h3 className="text-xl font-bold mb-4">Total Club Statistics</h3>
              <p className="text-gray-600 mb-4">
                Listed below is the overall tutoring engagement for your club.
              </p>
              <div className="overflow-x-auto">
                <table className="w-full border-collapse">
                  <thead>
                    <tr className="bg-gray-100 border border-gray-300">
                      <th className="text-left py-3 px-4 font-semibold">Total Club Hours</th>
                      <th className="text-left py-3 px-4 font-semibold">Total Tutoring Sessions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr className="border border-gray-300">
                      <td className="py-3 px-4">{hoursData?.totalHours.toFixed(2) || 0}</td>
                      <td className="py-3 px-4">{hoursData?.totalSessions || 0}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* User Details Modal */}
      {selectedUser && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
          <div className="bg-white rounded-lg p-6 max-w-4xl w-full max-h-[80vh] overflow-y-auto">
            <div className="flex justify-between items-center mb-4">
              <h3 className="text-xl font-bold">User Details</h3>
              <button
                onClick={() => setSelectedUser(null)}
                className="text-gray-500 hover:text-gray-700"
              >
                ✕
              </button>
            </div>
            <iframe
              src={`/c/admin/users/${selectedUser}`}
              className="w-full h-[600px] border border-gray-300 rounded"
            />
          </div>
        </div>
      )}
    </div>
  );
}