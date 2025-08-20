import Link from 'next/link';

interface SubjectCardProps {
  subject: {
    id: number;
    name: string;
    available: boolean;
    hasAvailableTutor: boolean;
    tutorCount?: number;
    description?: string;
    category?: string;
  };
  disabled?: boolean;
}

export default function SubjectCard({ subject, disabled = false }: SubjectCardProps) {
  const isAvailable = subject.available && subject.hasAvailableTutor && !disabled;

  return (
    <div className={`bg-white rounded-lg shadow-md overflow-hidden transition-all ${
      isAvailable ? 'hover:shadow-lg' : 'opacity-60'
    }`}>
      <div className={`h-2 ${
        isAvailable ? 'bg-green-500' : 'bg-gray-400'
      }`} />
      
      <div className="p-6">
        <div className="flex items-start justify-between mb-3">
          <h3 className="text-lg font-semibold text-gray-900">{subject.name}</h3>
          <span className={`text-2xl ${isAvailable ? 'text-green-600' : 'text-gray-400'}`}>
            {isAvailable ? '●' : '○'}
          </span>
        </div>
        
        {subject.category && (
          <p className="text-sm text-gray-500 mb-2">{subject.category}</p>
        )}
        
        {subject.description && (
          <p className="text-sm text-gray-600 mb-4">{subject.description}</p>
        )}
        
        <div className="flex items-center justify-between">
          <div className="text-sm">
            {isAvailable ? (
              <span className="text-green-600 font-medium">
                {subject.tutorCount ? `${subject.tutorCount} tutor${subject.tutorCount > 1 ? 's' : ''} available` : 'Available'}
              </span>
            ) : (
              <span className="text-gray-500">No tutors available</span>
            )}
          </div>
          
          {isAvailable ? (
            <Link
              href={`/c/tutee/reserve/${subject.id}`}
              className="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors"
            >
              Reserve
            </Link>
          ) : (
            <button
              disabled
              className="px-4 py-2 bg-gray-300 text-gray-500 text-sm font-medium rounded-md cursor-not-allowed"
            >
              Unavailable
            </button>
          )}
        </div>
      </div>
    </div>
  );
}