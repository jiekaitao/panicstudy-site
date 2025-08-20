interface User {
  id: number;
  name: string;
  email: string;
}

interface Tutee {
  satMathScore?: number | null;
  satRandgScore?: number | null;
  user: User;
}

interface TuteeListProps {
  tutees: Tutee[];
  showScores?: boolean;
}

export default function TuteeList({ tutees, showScores = false }: TuteeListProps) {
  if (tutees.length === 0) {
    return (
      <div className="alert alert-info">
        No tutees assigned to this session yet.
      </div>
    );
  }

  // Calculate average SAT score if showing scores
  const averageScore = showScores && tutees.length > 0
    ? tutees.reduce((sum, tutee) => {
        const math = tutee.satMathScore || 0;
        const randg = tutee.satRandgScore || 0;
        return sum + math + randg;
      }, 0) / tutees.length
    : 0;

  return (
    <div className="mb-4">
      <h5 className="mb-3"><strong>Information for Tutors</strong></h5>
      {showScores && (
        <p className="text-danger mb-3">
          <em>Only you can see this because you are a tutor.</em>
        </p>
      )}
      
      {showScores && averageScore > 0 && (
        <div className="table-responsive mb-3">
          <table className="table table-bordered">
            <thead className="bg-light">
              <tr>
                <th>Average SAT® Score Of Tutees</th>
              </tr>
            </thead>
            <tbody>
              <tr className="bg-info bg-opacity-10">
                <td>{Math.round(averageScore)}</td>
              </tr>
            </tbody>
          </table>
        </div>
      )}

      <div className="table-responsive">
        <table className="table table-bordered">
          <thead className="bg-light">
            <tr>
              <th>Names of Tutees</th>
              {showScores && (
                <>
                  <th>Math Score</th>
                  <th>R&W Score</th>
                </>
              )}
            </tr>
          </thead>
          <tbody>
            {tutees.map((tutee) => (
              <tr key={tutee.user.id} className="bg-info bg-opacity-10">
                <td>{tutee.user.name}</td>
                {showScores && (
                  <>
                    <td>{tutee.satMathScore || 'N/A'}</td>
                    <td>{tutee.satRandgScore || 'N/A'}</td>
                  </>
                )}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}