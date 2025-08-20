interface StatsOverviewProps {
  stats: {
    totalUsers: number;
    totalTutors: number;
    totalStudents: number;
    activeSessions: number;
    totalHours: number;
    todaysSessions: number;
  };
}

export default function StatsOverview({ stats }: StatsOverviewProps) {
  return (
    <div className="row">
      <div className="col-md-4 mb-4">
        <div className="card text-center">
          <div className="card-body">
            <h3 className="text-primary">{stats.totalUsers}</h3>
            <p className="mb-0">Total Users</p>
          </div>
        </div>
      </div>
      
      <div className="col-md-4 mb-4">
        <div className="card text-center">
          <div className="card-body">
            <h3 className="text-success">{stats.totalTutors}</h3>
            <p className="mb-0">Active Tutors</p>
          </div>
        </div>
      </div>
      
      <div className="col-md-4 mb-4">
        <div className="card text-center">
          <div className="card-body">
            <h3 className="text-info">{stats.totalStudents}</h3>
            <p className="mb-0">Active Students</p>
          </div>
        </div>
      </div>
      
      <div className="col-md-4 mb-4">
        <div className="card text-center">
          <div className="card-body">
            <h3 className="text-warning">{stats.activeSessions}</h3>
            <p className="mb-0">Active Sessions</p>
          </div>
        </div>
      </div>
      
      <div className="col-md-4 mb-4">
        <div className="card text-center">
          <div className="card-body">
            <h3 className="text-danger">{stats.totalHours.toFixed(2)}</h3>
            <p className="mb-0">Total Hours</p>
          </div>
        </div>
      </div>
      
      <div className="col-md-4 mb-4">
        <div className="card text-center">
          <div className="card-body">
            <h3 className="text-secondary">{stats.todaysSessions}</h3>
            <p className="mb-0">Today's Sessions</p>
          </div>
        </div>
      </div>
    </div>
  );
}