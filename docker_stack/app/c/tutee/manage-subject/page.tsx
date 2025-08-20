'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Link from 'next/link';
import AvailabilityTable from '../components/AvailabilityTable';

interface Subject {
  id: number;
  name: string;
  available: boolean;
  hasAvailableTutor: boolean;
}

export default function ManageSubjectTutee() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const [loading, setLoading] = useState(true);
  const [subjects, setSubjects] = useState<Subject[]>([]);
  const [searchTerm, setSearchTerm] = useState('');
  const [blockSettings, setBlockSettings] = useState(false);
  const [blockReason, setBlockReason] = useState('');

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated' && session?.user) {
      fetchData();
    }
  }, [status, session, router]);

  const fetchData = async () => {
    try {
      // Check profile and availability
      const [profileRes, availabilityRes] = await Promise.all([
        fetch('/api/tutee/profile'),
        fetch('/api/tutee/subjects/availability')
      ]);

      const profileData = await profileRes.json();
      const availabilityData = await availabilityRes.json();

      // Check if settings should be blocked
      if (profileData.blockSettings) {
        setBlockSettings(true);
        setBlockReason(profileData.blockReason);
      }

      // Check if SEP subject is enabled
      if (!profileData.sepSubjectEnabled) {
        router.push('/c/sep_subject');
      }

      if (availabilityData.subjects) {
        setSubjects(availabilityData.subjects);
      }
    } catch (error) {
      console.error('Error fetching data:', error);
    } finally {
      setLoading(false);
    }
  };

  const filteredSubjects = subjects.filter(subject =>
    subject.name.toLowerCase().includes(searchTerm.toLowerCase())
  );

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-lg">Loading...</div>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div className="bg-gradient-to-r from-green-600 to-green-800 text-white py-20 px-4 rounded-b-3xl">
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl font-bold mb-4">Subject Tutoring Tutee Sign Up</h1>
          <p className="text-green-100">
            To return to the subject tutoring information page,{' '}
            <Link href="/c/sep_subject" className="text-white underline font-semibold">
              click here
            </Link>
            .
          </p>
          {blockReason && (
            <div className="mt-4 bg-orange-500 bg-opacity-20 border border-orange-300 rounded-lg p-4">
              <p className="text-orange-100">{blockReason}</p>
            </div>
          )}
        </div>
      </div>

      {/* Main Content */}
      <div className={`max-w-6xl mx-auto px-4 py-8 ${blockSettings ? 'opacity-30 pointer-events-none' : ''}`}>
        <div className="bg-white rounded-lg shadow-lg p-6">
          <h2 className="text-2xl font-semibold mb-4">Reserve a Tutoring Session</h2>
          <p className="text-gray-600 mb-6">
            To reserve a session, search for the subject you would like tutoring in. 
            There may not be availability for the subject or the subject may not be available for your school.
          </p>

          {/* Search Bar */}
          <div className="mb-6">
            <div className="relative">
              <input
                type="text"
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                placeholder="Search for courses..."
                className="w-full px-4 py-3 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
              />
              <svg
                className="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                />
              </svg>
            </div>
          </div>

          {/* Subjects Table */}
          <AvailabilityTable 
            subjects={filteredSubjects} 
            disabled={blockSettings}
          />

          {/* Info Section */}
          <div className="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 className="font-semibold text-blue-900 mb-2">How Subject Tutoring Works</h3>
            <ul className="list-disc list-inside space-y-1 text-sm text-blue-800">
              <li>Tutors self-certify and select subjects they can confidently tutor</li>
              <li>When they are available, their tutorable subjects will appear in the subject availability index</li>
              <li>You can also request for a specific subject to be tutored. Tutors in your study club will see demand for the subject</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  );
}