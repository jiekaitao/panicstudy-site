'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Link from 'next/link';
import SubjectCard from '../components/SubjectCard';

interface Subject {
  id: number;
  name: string;
  available: boolean;
  hasAvailableTutor: boolean;
  tutorCount?: number;
  description?: string;
  category?: string;
}

export default function SubjectsPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const [loading, setLoading] = useState(true);
  const [subjects, setSubjects] = useState<Subject[]>([]);
  const [searchTerm, setSearchTerm] = useState('');
  const [selectedCategory, setSelectedCategory] = useState('all');
  const [categories, setCategories] = useState<string[]>([]);

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated' && session?.user) {
      fetchSubjects();
    }
  }, [status, session, router]);

  const fetchSubjects = async () => {
    try {
      const response = await fetch('/api/tutee/subjects/availability');
      const data = await response.json();

      if (data.subjects) {
        setSubjects(data.subjects);
        
        // Extract unique categories
        const uniqueCategories = [...new Set(data.subjects
          .map((s: Subject) => s.category)
          .filter(Boolean)
        )];
        setCategories(uniqueCategories);
      }
    } catch (error) {
      console.error('Error fetching subjects:', error);
    } finally {
      setLoading(false);
    }
  };

  const filteredSubjects = subjects.filter(subject => {
    const matchesSearch = subject.name.toLowerCase().includes(searchTerm.toLowerCase());
    const matchesCategory = selectedCategory === 'all' || subject.category === selectedCategory;
    return matchesSearch && matchesCategory;
  });

  const availableSubjects = filteredSubjects.filter(s => s.available && s.hasAvailableTutor);
  const unavailableSubjects = filteredSubjects.filter(s => !s.available || !s.hasAvailableTutor);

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
      <div className="bg-gradient-to-r from-purple-600 to-purple-800 text-white py-20 px-4">
        <div className="max-w-7xl mx-auto">
          <h1 className="text-4xl font-bold mb-4">Available Subjects</h1>
          <p className="text-purple-100 text-lg">
            Browse all subjects and find available tutors
          </p>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-7xl mx-auto px-4 py-8">
        {/* Search and Filter */}
        <div className="bg-white rounded-lg shadow p-6 mb-8">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            {/* Search Bar */}
            <div className="relative">
              <input
                type="text"
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                placeholder="Search subjects..."
                className="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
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

            {/* Category Filter */}
            <select
              value={selectedCategory}
              onChange={(e) => setSelectedCategory(e.target.value)}
              className="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
            >
              <option value="all">All Categories</option>
              {categories.map(category => (
                <option key={category} value={category}>
                  {category}
                </option>
              ))}
            </select>
          </div>
        </div>

        {/* Stats */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
          <div className="bg-white rounded-lg shadow p-6 text-center">
            <div className="text-3xl font-bold text-purple-600">{subjects.length}</div>
            <div className="text-gray-600">Total Subjects</div>
          </div>
          <div className="bg-white rounded-lg shadow p-6 text-center">
            <div className="text-3xl font-bold text-green-600">{availableSubjects.length}</div>
            <div className="text-gray-600">Available Now</div>
          </div>
          <div className="bg-white rounded-lg shadow p-6 text-center">
            <div className="text-3xl font-bold text-gray-600">{unavailableSubjects.length}</div>
            <div className="text-gray-600">Unavailable</div>
          </div>
        </div>

        {/* Available Subjects */}
        {availableSubjects.length > 0 && (
          <div className="mb-8">
            <h2 className="text-2xl font-semibold mb-4">Available Subjects</h2>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              {availableSubjects.map(subject => (
                <SubjectCard key={subject.id} subject={subject} />
              ))}
            </div>
          </div>
        )}

        {/* Unavailable Subjects */}
        {unavailableSubjects.length > 0 && (
          <div>
            <h2 className="text-2xl font-semibold mb-4 text-gray-600">Currently Unavailable</h2>
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 opacity-60">
              {unavailableSubjects.map(subject => (
                <SubjectCard key={subject.id} subject={subject} disabled />
              ))}
            </div>
          </div>
        )}

        {/* No Results */}
        {filteredSubjects.length === 0 && (
          <div className="text-center py-12">
            <p className="text-gray-600 text-lg">No subjects found matching your criteria.</p>
          </div>
        )}
      </div>
    </div>
  );
}