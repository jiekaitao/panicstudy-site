'use client';

import { useState } from 'react';

interface SessionTableProps {
  sessions: any[];
  onDelete: (sessionId: string) => void;
}

export default function SessionTable({ sessions, onDelete }: SessionTableProps) {
  const [searchTerm, setSearchTerm] = useState('');

  const filteredSessions = sessions.filter(session => {
    const tutorNames = session.tutors?.map((t: any) => t.name).join(' ').toLowerCase() || '';
    const tuteeNames = session.tutees?.map((t: any) => t.name).join(' ').toLowerCase() || '';
    const searchLower = searchTerm.toLowerCase();
    
    return tutorNames.includes(searchLower) || tuteeNames.includes(searchLower);
  });

  return (
    <div>
      <input
        type="text"
        className="form-control mb-3"
        placeholder="Search for tutors..."
        value={searchTerm}
        onChange={(e) => setSearchTerm(e.target.value)}
        style={{
          backgroundImage: "url('https://www.w3schools.com/css/searchicon.png')",
          backgroundPosition: '10px 12px',
          backgroundRepeat: 'no-repeat',
          paddingLeft: '40px'
        }}
      />

      <div className="table-responsive">
        <table className="table table-striped">
          <thead>
            <tr>
              <th style={{ width: '25%' }}>Tutor(s)</th>
              <th style={{ width: '25%' }}>Tutee(s)</th>
              <th style={{ width: '15%' }}>Date Created</th>
              <th style={{ width: '18%' }}>Type</th>
              <th style={{ width: '17%' }}>Delete?</th>
            </tr>
          </thead>
          <tbody>
            {filteredSessions.length > 0 ? (
              filteredSessions.map((session) => (
                <tr key={session.sessionId}>
                  <td>
                    {session.sessionType === 'SAT' || session.sessionType === 'ACT' ? (
                      <>
                        {session.mathTutor?.name} (Math Tutor)<br />
                        {session.grammarTutor?.name} (Grammar Tutor)
                      </>
                    ) : (
                      session.tutor?.name
                    )}
                  </td>
                  <td>
                    {session.sessionType === 'SAT' || session.sessionType === 'ACT' ? (
                      session.tutees?.map((tutee: any) => (
                        <div key={tutee.id}>{tutee.name}</div>
                      ))
                    ) : (
                      session.tutee?.name
                    )}
                  </td>
                  <td>
                    {new Date(session.createdAt).toLocaleDateString()}
                  </td>
                  <td>
                    <strong>{session.sessionType}</strong>
                    {session.sessionType === 'SUBJECT' && session.subject && (
                      <><br /><br />{session.subject.name}</>
                    )}
                  </td>
                  <td>
                    <button 
                      className="btn btn-danger btn-sm"
                      onClick={() => onDelete(session.sessionId)}
                    >
                      REMOVE
                    </button>
                  </td>
                </tr>
              ))
            ) : (
              <tr>
                <td colSpan={5} className="text-center">
                  There are no active tutoring sessions
                </td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}