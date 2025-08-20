import Link from 'next/link';

interface Subject {
  id: number;
  name: string;
  available: boolean;
  hasAvailableTutor: boolean;
}

interface AvailabilityTableProps {
  subjects: Subject[];
  disabled?: boolean;
}

export default function AvailabilityTable({ subjects, disabled = false }: AvailabilityTableProps) {
  return (
    <div className="border border-gray-300 rounded-lg overflow-hidden">
      <table className="min-w-full divide-y divide-gray-200">
        <thead className="bg-gray-50">
          <tr>
            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Course Name
            </th>
            <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
              Availability
            </th>
            <th className="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
              Reserve Session?
            </th>
          </tr>
        </thead>
        <tbody className="bg-white divide-y divide-gray-200">
          {subjects.map((subject) => {
            const isAvailable = subject.available && subject.hasAvailableTutor && !disabled;
            
            return (
              <tr 
                key={subject.id} 
                className={!isAvailable ? 'opacity-55' : 'hover:bg-gray-50'}
              >
                <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                  {subject.name}
                </td>
                <td className="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                  {isAvailable ? (
                    <span className="flex items-center">
                      <span className="text-green-600 text-lg mr-2">●</span>
                      There is an available tutor for this subject
                    </span>
                  ) : (
                    <span className="flex items-center">
                      <span className="text-red-600 text-lg mr-2">●</span>
                      There are no available tutors for this subject
                    </span>
                  )}
                </td>
                <td className="px-6 py-4 whitespace-nowrap text-center">
                  {isAvailable ? (
                    <Link
                      href={`/c/tutee/reserve/${subject.id}`}
                      className="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors"
                    >
                      Reserve Tutoring Session
                    </Link>
                  ) : (
                    <button
                      disabled
                      className="inline-flex items-center px-4 py-2 bg-black text-white text-sm font-medium rounded-md cursor-not-allowed opacity-50"
                    >
                      Unavailable
                    </button>
                  )}
                </td>
              </tr>
            );
          })}
        </tbody>
      </table>
      
      {subjects.length === 0 && (
        <div className="text-center py-8 text-gray-500">
          No subjects found matching your search criteria.
        </div>
      )}
    </div>
  );
}