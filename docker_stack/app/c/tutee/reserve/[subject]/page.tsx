'use client';

import { useState, useEffect } from 'react';
import { useRouter, useParams } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Link from 'next/link';

interface SubjectInfo {
  id: number;
  name: string;
  available: boolean;
  hasAvailableTutor: boolean;
}

export default function ReserveSubjectSession() {
  const router = useRouter();
  const params = useParams();
  const { data: session, status } = useSession();
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [subject, setSubject] = useState<SubjectInfo | null>(null);
  const [formData, setFormData] = useState({
    description: '',
    file: null as File | null
  });

  const subjectId = params.subject as string;

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated' && session?.user && subjectId) {
      checkAvailabilityAndFetch();
    }
  }, [status, session, router, subjectId]);

  const checkAvailabilityAndFetch = async () => {
    try {
      // Check tutee status and subject availability
      const response = await fetch(`/api/tutee/subjects/availability?id=${subjectId}`);
      const data = await response.json();

      if (data.error) {
        alert(data.error);
        router.push('/c/tutee/manage-subject');
        return;
      }

      if (!data.subject || !data.subject.available || !data.subject.hasAvailableTutor) {
        alert('This subject is not available for tutoring at this time.');
        router.push('/c/tutee/manage-subject');
        return;
      }

      setSubject(data.subject);
    } catch (error) {
      console.error('Error checking availability:', error);
      alert('An error occurred. Please try again.');
      router.push('/c/tutee/manage-subject');
    } finally {
      setLoading(false);
    }
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      // Validate file type
      if (file.type !== 'application/pdf') {
        alert('Only PDF files are allowed');
        e.target.value = '';
        return;
      }
      // Validate file size (5MB)
      if (file.size > 5 * 1024 * 1024) {
        alert('File size must be less than 5MB');
        e.target.value = '';
        return;
      }
      setFormData({ ...formData, file });
    }
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!formData.description && !formData.file) {
      alert('Please provide either a description or upload a worksheet');
      return;
    }

    setSubmitting(true);

    try {
      const formDataToSend = new FormData();
      formDataToSend.append('subjectId', subjectId);
      formDataToSend.append('description', formData.description);
      if (formData.file) {
        formDataToSend.append('file', formData.file);
      }

      const response = await fetch('/api/tutee/reserve', {
        method: 'POST',
        body: formDataToSend,
      });

      const data = await response.json();

      if (response.ok) {
        router.push('/c/tutee/success');
      } else {
        alert(data.error || 'Failed to reserve session');
      }
    } catch (error) {
      console.error('Error reserving session:', error);
      alert('An error occurred while reserving the session');
    } finally {
      setSubmitting(false);
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-lg">Loading...</div>
      </div>
    );
  }

  if (!subject) {
    return null;
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div className="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20 px-4 rounded-b-3xl">
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl font-bold mb-4">Reserve a Subject Tutoring Session (Confirmation)</h1>
          <p className="text-blue-100">
            To cancel your session reservation,{' '}
            <Link href="/c/tutee/manage-subject" className="text-white underline font-semibold">
              click here
            </Link>
            .
          </p>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-4xl mx-auto px-4 py-8">
        <div className="bg-white rounded-lg shadow-lg p-8">
          <h2 className="text-2xl font-semibold mb-6">
            Sign up to get tutoring in{' '}
            <span className="text-blue-600 underline">{subject.name}</span>
          </h2>
          
          <div className="mb-8">
            <p className="text-gray-700 mb-4">A few things to note:</p>
            <ul className="list-disc list-inside space-y-2 text-gray-600">
              <li>
                You and your tutor will coordinate through the <span className="text-red-600 underline">on-site chat</span> for 
                a good time, session length, and location. (Virtual or Physical)
              </li>
              <li>
                You will need to <span className="italic">upload a document for your tutor to look at 
                <strong> and/or </strong>describe the topic</span> you would like tutoring in. 
                You have to provide at least one; this will help gauge where you are at in the course.
              </li>
              <li>
                <strong className="text-red-600">WARNING:</strong> This document is public and will be viewable to anyone.
              </li>
            </ul>
          </div>

          <hr className="my-6" />
          
          <p className="text-gray-700 mb-6">
            <span className="text-lg">↓</span> Provide subject information and confirm your tutoring session reservation below.
          </p>

          {/* Session Reservation Form */}
          <div className="border border-gray-300 rounded-lg p-6">
            <h3 className="text-2xl font-semibold text-blue-800 text-center mb-6">
              Session Reservation Form
            </h3>
            
            <form onSubmit={handleSubmit} className="space-y-6">
              {/* Description Field */}
              <div>
                <label htmlFor="description" className="block text-sm font-semibold text-gray-700 mb-2">
                  Description of Subject Material <i className="fas fa-text-height"></i>
                </label>
                <textarea
                  id="description"
                  name="description"
                  rows={6}
                  value={formData.description}
                  onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                  placeholder="Ex. I need some help with the Angle-Side-Angle postulate. (Max Length: 1000 Characters)"
                  maxLength={1000}
                  className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>

              <div className="text-center text-gray-600 font-semibold">
                AND / OR
              </div>

              {/* File Upload Field */}
              <div>
                <p className="text-sm text-gray-600 mb-2">.pdf files only. Maximum size 5 MB</p>
                <label htmlFor="file" className="block text-sm font-semibold text-gray-700 mb-2">
                  Worksheet to go over <i className="fas fa-file"></i>
                </label>
                <input
                  type="file"
                  id="file"
                  name="file"
                  accept=".pdf"
                  onChange={handleFileChange}
                  className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
              </div>

              <hr className="my-6" />

              {/* Submit Button */}
              <div className="text-center">
                <button
                  type="submit"
                  disabled={submitting}
                  className={`px-6 py-3 rounded-md font-medium transition-colors ${
                    submitting
                      ? 'bg-gray-400 text-gray-200 cursor-not-allowed'
                      : 'bg-blue-600 text-white hover:bg-blue-700'
                  }`}
                >
                  {submitting ? 'Reserving...' : 'Reserve Tutoring Session'}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  );
}