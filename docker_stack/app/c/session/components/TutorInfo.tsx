interface User {
  id: number;
  name: string;
  email: string;
}

interface TutorInfoProps {
  sessionType: 'SAT' | 'SUBJECT';
  tutor?: User | null;
  tutorMath?: User | null;
  tutorGrammar?: User | null;
  sessionId: number;
}

export default function TutorInfo({ 
  sessionType, 
  tutor, 
  tutorMath, 
  tutorGrammar, 
  sessionId 
}: TutorInfoProps) {
  if (sessionType === 'SAT') {
    return (
      <div className="mb-4">
        <h5 className="mb-3"><strong>Your Session's Tutors</strong></h5>
        <p className="text-muted mb-3">
          Please include the session ID when contacting support.
        </p>
        <div className="table-responsive">
          <table className="table table-bordered">
            <thead className="bg-light">
              <tr>
                <th style={{ width: '40%' }}>Math Tutor</th>
                <th style={{ width: '40%' }}>Grammar Tutor</th>
                <th style={{ width: '20%' }}>Session ID</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>{tutorMath?.name || 'Not assigned'}</td>
                <td>{tutorGrammar?.name || 'Not assigned'}</td>
                <td>{sessionId}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    );
  }

  return (
    <div className="mb-4">
      <h5 className="mb-3"><strong>Your Session's Tutor</strong></h5>
      <div className="table-responsive">
        <table className="table table-bordered">
          <thead className="bg-light">
            <tr>
              <th style={{ width: '70%' }}>Tutor Name</th>
              <th style={{ width: '30%' }}>Session ID</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>{tutor?.name || 'Not assigned'}</td>
              <td>{sessionId}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  );
}