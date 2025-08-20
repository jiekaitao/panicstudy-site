interface EnrollmentStatusProps {
  status: string;
  type: 'SAT' | 'ACT' | 'SUBJECT';
  timeEnlisted?: number;
}

export default function EnrollmentStatus({ status, type, timeEnlisted }: EnrollmentStatusProps) {
  const getStatusInfo = () => {
    switch (status) {
      case `${type}.waiting`:
        return {
          color: 'text-green-600',
          icon: '🟢',
          title: 'Looking for Tutoring',
          subtitle: 'Waiting for a match',
          bgColor: 'bg-green-50',
          borderColor: 'border-green-200'
        };
      case `${type}.active`:
        return {
          color: 'text-purple-600',
          icon: '🟣',
          title: 'In Active Session',
          subtitle: 'Currently matched',
          bgColor: 'bg-purple-50',
          borderColor: 'border-purple-200'
        };
      case 'STANDBY':
      default:
        return {
          color: 'text-red-600',
          icon: '🔴',
          title: 'Not Looking For Tutoring',
          subtitle: 'On standby',
          bgColor: 'bg-red-50',
          borderColor: 'border-red-200'
        };
    }
  };

  const statusInfo = getStatusInfo();

  return (
    <div className={`rounded-lg p-4 ${statusInfo.bgColor} border ${statusInfo.borderColor}`}>
      <div className="flex items-start space-x-3">
        <span className={`text-2xl ${statusInfo.color}`}>{statusInfo.icon}</span>
        <div>
          <h4 className="font-semibold text-gray-900">{statusInfo.title}</h4>
          <p className="text-sm text-gray-600">{statusInfo.subtitle}</p>
          
          {status === `${type}.waiting` && timeEnlisted && (
            <p className="text-sm text-gray-500 mt-2">
              On the waiting list since: {new Date(timeEnlisted * 1000).toLocaleDateString()}
            </p>
          )}
          
          {status === 'STANDBY' && timeEnlisted && timeEnlisted !== 0 && (
            <p className="text-sm text-gray-500 mt-2">
              Off the tutee list since: {new Date(timeEnlisted * 1000).toLocaleDateString()}
            </p>
          )}
          
          {status === `${type}.active` && (
            <p className="text-sm text-red-600 font-medium mt-2">
              You've been matched to a tutoring session. Please check the portal for more information.
            </p>
          )}
        </div>
      </div>
    </div>
  );
}