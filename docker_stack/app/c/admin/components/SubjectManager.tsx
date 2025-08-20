'use client';

import { useState } from 'react';

interface Subject {
  id: number;
  subject_name: string;
  description: string;
}

interface SubjectManagerProps {
  subjects: Subject[];
  onSave: (subjects: Subject[]) => Promise<void>;
  onAdd: (subject: { subject_name: string; description: string }) => Promise<void>;
  onRemove: (subjectId: number) => Promise<void>;
  onImportTemplate: () => void;
  onChange: () => void;
}

export default function SubjectManager({ 
  subjects, 
  onSave, 
  onAdd, 
  onRemove, 
  onImportTemplate,
  onChange 
}: SubjectManagerProps) {
  const [editedSubjects, setEditedSubjects] = useState<Subject[]>(subjects);
  const [showAddModal, setShowAddModal] = useState(false);
  const [newSubject, setNewSubject] = useState({ subject_name: '', description: '' });
  const [saving, setSaving] = useState(false);
  const [adding, setAdding] = useState(false);

  const handleEdit = (id: number, field: 'subject_name' | 'description', value: string) => {
    const updated = editedSubjects.map(s => 
      s.id === id ? { ...s, [field]: value } : s
    );
    setEditedSubjects(updated);
    onChange();
  };

  const handleSave = async (e: React.FormEvent) => {
    e.preventDefault();
    setSaving(true);
    try {
      await onSave(editedSubjects);
    } finally {
      setSaving(false);
    }
  };

  const handleAdd = async () => {
    if (!newSubject.subject_name.trim()) return;
    
    setAdding(true);
    try {
      await onAdd(newSubject);
      setNewSubject({ subject_name: '', description: '' });
      setShowAddModal(false);
    } finally {
      setAdding(false);
    }
  };

  const handleRemove = async (id: number) => {
    if (!confirm('Are you sure you want to remove this subject?')) return;
    await onRemove(id);
  };

  return (
    <>
      <form id="subjects-form" onSubmit={handleSave}>
        <div className="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-300">
          <div className="max-h-[600px] overflow-y-auto">
            <table className="w-full">
              <thead className="sticky top-0 bg-gray-100">
                <tr className="border-b border-gray-300">
                  <th className="text-left py-3 px-4 font-semibold w-2/5">
                    Subject Name <span className="text-red-500">*</span>
                  </th>
                  <th className="text-left py-3 px-4 font-semibold w-2/5">Description</th>
                  <th className="text-center py-3 px-4 font-semibold w-1/5">Action</th>
                </tr>
              </thead>
              <tbody>
                {editedSubjects.length === 0 ? (
                  <tr>
                    <td colSpan={3} className="text-center py-12">
                      <div className="space-y-4">
                        <p className="text-lg font-semibold">Your club has no tutorable subjects...</p>
                        <p className="text-gray-600 italic">
                          You can add tutorable subjects by clicking the &apos;Add Subject&apos; button below.
                        </p>
                        <p className="text-gray-600">
                          If you&apos;d like, you can one-click import our template subject list. 
                          It contains most of the core classes found across high schools in America.
                        </p>
                        <hr className="my-4" />
                        <a 
                          href="https://docs.google.com/document/d/1n13B2l4nP7DvyjQkbDHgqbUFKxKyYVKlEBYZ8NAG-Eg/edit?usp=sharing"
                          target="_blank"
                          rel="noopener noreferrer"
                          className="text-blue-600 hover:underline inline-flex items-center"
                        >
                          Click here to check our template list
                          <svg className="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} 
                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" 
                            />
                          </svg>
                        </a>
                        <br />
                        <button
                          type="button"
                          onClick={onImportTemplate}
                          className="text-blue-600 hover:underline"
                        >
                          Click here to import the list
                        </button>
                      </div>
                    </td>
                  </tr>
                ) : (
                  editedSubjects.map((subject, index) => (
                    <tr key={subject.id} className="border-b border-gray-200">
                      <td className="py-4 px-4">
                        <input
                          type="text"
                          value={subject.subject_name}
                          onChange={(e) => handleEdit(subject.id, 'subject_name', e.target.value)}
                          className="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Ex. Algebra I (CP / H) (Required)"
                          maxLength={100}
                        />
                      </td>
                      <td className="py-4 px-4">
                        <textarea
                          value={subject.description}
                          onChange={(e) => handleEdit(subject.id, 'description', e.target.value)}
                          className="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"
                          placeholder="Ex. Recommended good understanding of Algebra II."
                          rows={2}
                          maxLength={500}
                        />
                      </td>
                      <td className="py-4 px-4 text-center">
                        <button
                          type="button"
                          onClick={() => handleRemove(subject.id)}
                          className="px-4 py-2 bg-red-700 text-white rounded hover:bg-red-800"
                        >
                          Delete
                        </button>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </form>

      {/* Add Button */}
      <button
        type="button"
        onClick={() => setShowAddModal(true)}
        className="w-full mt-4 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 font-medium"
      >
        ADD SUBJECT ( <span className="text-lg">+</span> )
      </button>

      {/* Add Modal */}
      {showAddModal && (
        <div className="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50">
          <div className="bg-white rounded-lg p-6 max-w-md w-full">
            <h3 className="text-xl font-bold text-center mb-6">Add a Tutorable Subject</h3>
            <hr className="mb-6" />
            
            <div className="space-y-4">
              <div>
                <label htmlFor="subject" className="block mb-2">
                  Subject Name & Levels <span className="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  id="subject"
                  value={newSubject.subject_name}
                  onChange={(e) => setNewSubject({ ...newSubject, subject_name: e.target.value })}
                  placeholder="Ex. Physics (CP / H) (Max. 100 Characters)"
                  maxLength={100}
                  className="w-full px-3 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                  required
                />
              </div>

              <div>
                <label htmlFor="description" className="block mb-2">
                  Subject Description / Recommendations
                </label>
                <textarea
                  id="description"
                  value={newSubject.description}
                  onChange={(e) => setNewSubject({ ...newSubject, description: e.target.value })}
                  placeholder="Ex. Recommended 93+ in Physics H or a 4+ in AP Physics. Must have a good understanding of kinematic equations and vector mathematics. (Max. 500 Characters)"
                  maxLength={500}
                  rows={4}
                  className="w-full px-3 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 resize-none"
                />
              </div>
            </div>

            <div className="flex justify-center space-x-4 mt-6">
              <button
                onClick={handleAdd}
                disabled={adding || !newSubject.subject_name.trim()}
                className="px-6 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {adding ? 'ADDING...' : 'ADD SUBJECT'}
              </button>
              <button
                onClick={() => {
                  setShowAddModal(false);
                  setNewSubject({ subject_name: '', description: '' });
                }}
                className="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500"
              >
                CANCEL
              </button>
            </div>
          </div>
        </div>
      )}
    </>
  );
}