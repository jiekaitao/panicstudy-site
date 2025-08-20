'use client';

import { useState, useEffect } from 'react';
import Link from 'next/link';

interface ClubSettingsProps {
  settings: any;
  onSave: (settings: any) => void;
  onChange: () => void;
}

export default function ClubSettings({ settings, onSave, onChange }: ClubSettingsProps) {
  const [formData, setFormData] = useState({
    clubspace_enabled: false,
    classhelp_enabled: false,
    whitelist_enabled: false,
    sep_sat_enabled: false,
    sep_subject_enabled: false,
    time_multiplier: 1.4,
    sat_math_minimum: 750,
    sat_randg_minimum: 740,
    session_length_sat: 40,
    session_length_subject: 40
  });

  useEffect(() => {
    if (settings) {
      setFormData({
        clubspace_enabled: settings.clubspaceEnabled || false,
        classhelp_enabled: settings.classhelpEnabled || false,
        whitelist_enabled: settings.whitelistEnabled || false,
        sep_sat_enabled: settings.sepSatEnabled || false,
        sep_subject_enabled: settings.sepSubjectEnabled || false,
        time_multiplier: settings.timeMultiplier || 1.4,
        sat_math_minimum: settings.satMathMinimum || 750,
        sat_randg_minimum: settings.satRandgMinimum || 740,
        session_length_sat: settings.sessionLengthSat || 40,
        session_length_subject: settings.sessionLengthSubject || 40
      });
    }
  }, [settings]);

  const handleChange = (field: string, value: any) => {
    setFormData(prev => ({ ...prev, [field]: value }));
    onChange();
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onSave(formData);
  };

  const timeDifference = (formData.time_multiplier * formData.session_length_sat) - formData.session_length_sat;
  const totalMinutes = formData.time_multiplier * formData.session_length_sat;

  return (
    <form id="settings-form" onSubmit={handleSubmit}>
      <div className="bg-white rounded-lg shadow-sm overflow-hidden">
        <table className="w-full">
          <thead>
            <tr className="bg-gray-100 border-b border-gray-300">
              <th className="text-left py-4 px-6 font-semibold w-1/4">Setting</th>
              <th className="text-left py-4 px-6 font-semibold w-2/4">Description</th>
              <th className="text-left py-4 px-6 font-semibold w-1/4">Option</th>
            </tr>
          </thead>
          <tbody>
            {/* Club Space */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Club Space</td>
              <td className="py-4 px-6">
                <p>The club space is a chatroom that members of your school&apos;s study club can use.</p>
                <p className="font-semibold mt-2">Recommended for small organizations only.</p>
              </td>
              <td className="py-4 px-6">
                <label className="relative inline-flex items-center cursor-pointer">
                  <input
                    type="checkbox"
                    className="sr-only peer"
                    checked={formData.clubspace_enabled}
                    onChange={(e) => handleChange('clubspace_enabled', e.target.checked)}
                  />
                  <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
              </td>
            </tr>

            {/* Class Help Listings */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Class Help Listings</td>
              <td className="py-4 px-6">
                <p>Club admins can create class help listings.</p>
                <p className="text-sm text-gray-600 mt-1">(Eg. Help with lab cleanup)</p>
                <p className="text-sm text-gray-600 mt-2">
                  Class help listings are displayed by time-priority. (Oldest listings are displayed first)
                </p>
              </td>
              <td className="py-4 px-6">
                <label className="relative inline-flex items-center cursor-pointer">
                  <input
                    type="checkbox"
                    className="sr-only peer"
                    checked={formData.classhelp_enabled}
                    onChange={(e) => handleChange('classhelp_enabled', e.target.checked)}
                  />
                  <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
              </td>
            </tr>

            {/* Managing Club Admins */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Managing Club Admins</td>
              <td className="py-4 px-6">
                Any admin can add or remove helper admins.
              </td>
              <td className="py-4 px-6 text-center">
                <Link
                  href="/c/admin/admins"
                  target="_blank"
                  className="text-blue-600 hover:underline flex items-center justify-center space-x-1"
                >
                  <span>Manage Club Admins</span>
                  <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                  </svg>
                </Link>
              </td>
            </tr>

            {/* Tutoring Settings Header */}
            <tr className="bg-gray-100">
              <td className="py-3 px-6"></td>
              <td className="py-3 px-6 font-semibold">Tutoring Settings</td>
              <td className="py-3 px-6"></td>
            </tr>

            {/* Whitelist Student Tutors */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Whitelist Student Tutors</td>
              <td className="py-4 px-6">
                As the club admin, you can choose who in your study club can tutor. 
                <span className="block text-sm text-gray-600 mt-1">
                  (Ex. You can allow only NHS members to tutor.)
                </span>
              </td>
              <td className="py-4 px-6">
                <div className="text-center">
                  <label className="relative inline-flex items-center cursor-pointer mb-4">
                    <input
                      type="checkbox"
                      className="sr-only peer"
                      checked={formData.whitelist_enabled}
                      onChange={(e) => handleChange('whitelist_enabled', e.target.checked)}
                    />
                    <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                  </label>
                  {formData.whitelist_enabled && (
                    <div className="space-y-2">
                      <Link
                        href="/c/admin/settings/whitelist"
                        target="_blank"
                        className="text-blue-600 hover:underline flex items-center justify-center space-x-1"
                      >
                        <span>Whitelist Settings</span>
                        <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                      </Link>
                      <Link
                        href="/c/admin/settings/manage-whitelist"
                        target="_blank"
                        className="text-blue-600 hover:underline flex items-center justify-center space-x-1"
                      >
                        <span>Edit Whitelist</span>
                        <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                      </Link>
                    </div>
                  )}
                </div>
              </td>
            </tr>

            {/* Enable Group SAT Tutoring */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Enable Group SAT® Tutoring Sessions</td>
              <td className="py-4 px-6">
                Groups of 2-6 tutees are matched with one math tutor and one grammar tutor.
                Every question the group goes over is automatically logged in every tutee&apos;s{' '}
                <a href="/psp" target="_blank" className="text-blue-600 hover:underline">
                  personal study plan
                </a>.
              </td>
              <td className="py-4 px-6">
                <div className="text-center">
                  <label className="relative inline-flex items-center cursor-pointer mb-4">
                    <input
                      type="checkbox"
                      className="sr-only peer"
                      checked={formData.sep_sat_enabled}
                      onChange={(e) => handleChange('sep_sat_enabled', e.target.checked)}
                    />
                    <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                  </label>
                  {formData.sep_sat_enabled && (
                    <Link
                      href="/c/admin/settings/sat"
                      target="_blank"
                      className="text-blue-600 hover:underline flex items-center justify-center space-x-1"
                    >
                      <span>SAT Tutoring Settings</span>
                      <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                      </svg>
                    </Link>
                  )}
                </div>
              </td>
            </tr>

            {/* Enable Subject Tutoring */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Enable Subject Tutoring Sessions</td>
              <td className="py-4 px-6">
                One-on-one tutoring sessions for specific school subjects.
              </td>
              <td className="py-4 px-6">
                <div className="text-center">
                  <label className="relative inline-flex items-center cursor-pointer mb-4">
                    <input
                      type="checkbox"
                      className="sr-only peer"
                      checked={formData.sep_subject_enabled}
                      onChange={(e) => handleChange('sep_subject_enabled', e.target.checked)}
                    />
                    <div className="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                  </label>
                  {formData.sep_subject_enabled && (
                    <Link
                      href="/c/admin/settings/subjects"
                      target="_blank"
                      className="text-blue-600 hover:underline flex items-center justify-center space-x-1"
                    >
                      <span>Manage Tutorable Subjects</span>
                      <svg className="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                      </svg>
                    </Link>
                  )}
                </div>
              </td>
            </tr>

            {/* Community Service Time Multiplier */}
            <tr className="border-b border-gray-200">
              <td className="py-4 px-6 font-semibold">Community Service Time Multiplier</td>
              <td className="py-4 px-6">
                <p>
                  Multiply the amount of time awarded per peer tutoring session{' '}
                  <span className="font-semibold">with a decimal multiplier</span>. 
                  We <span className="font-semibold">strongly</span> recommend a{' '}
                  <span className="font-semibold text-purple-600">1.4</span>x multiplier 
                  for this value because tutors are <u>required</u> to plan the meeting 
                  and pre-emptively review the personal study plans or classwork/homework 
                  of each peer tutee.
                </p>
                <hr className="my-4" />
                <p className="mb-2">
                  For example, with your current multiplier, peer tutors are receiving{' '}
                  <span className="font-semibold">{totalMinutes}</span> minutes of community 
                  service for every {formData.session_length_sat}-minute SAT session tutored.
                </p>
                <p>
                  This means that the current time multiplier is adding{' '}
                  <span className="font-semibold">{timeDifference}</span> minutes of 
                  community service, which accounts for the estimated amount of time 
                  spent planning, reviewing, and communicating for the tutoring sessions.
                </p>
              </td>
              <td className="py-4 px-6">
                <input
                  type="number"
                  step="0.1"
                  min="1"
                  max="2"
                  value={formData.time_multiplier}
                  onChange={(e) => handleChange('time_multiplier', parseFloat(e.target.value))}
                  className="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="Time Multiplier"
                />
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </form>
  );
}