import { format } from 'date-fns';

interface PSPQuestion {
  id: number;
  question: string;
  comprehension: 'R' | 'Y' | 'G' | 'P';
  lastUpdated: string;
  updatedBy: number;
  updatedByName?: string;
  sessionAdded: number;
  timesReviewed: number;
}

interface QuestionCardProps {
  question: PSPQuestion;
}

export default function QuestionCard({ question }: QuestionCardProps) {
  const getComprehensionInfo = () => {
    switch (question.comprehension) {
      case 'R':
        return { color: 'bg-red-500', text: 'Red', textColor: 'text-white' };
      case 'Y':
        return { color: 'bg-orange-500', text: 'Yellow', textColor: 'text-white' };
      case 'G':
        return { color: 'bg-green-500', text: 'Green', textColor: 'text-white' };
      case 'P':
        return { color: 'bg-purple-500', text: 'Purple', textColor: 'text-white' };
    }
  };

  const getDueDate = () => {
    const lastUpdated = new Date(question.lastUpdated);
    let daysToAdd = 0;

    switch (question.comprehension) {
      case 'R':
        daysToAdd = 2;
        break;
      case 'Y':
        daysToAdd = 4;
        break;
      case 'G':
        daysToAdd = 30;
        break;
      case 'P':
        return 'Archived';
    }

    const dueDate = new Date(lastUpdated);
    dueDate.setDate(dueDate.getDate() + daysToAdd);
    return format(dueDate, 'MM/dd/yyyy');
  };

  const comprehension = getComprehensionInfo();

  return (
    <div className="border rounded-lg p-6 hover:shadow-lg transition-shadow">
      <div className="flex justify-between items-start">
        <div className="flex-1">
          <h4 className="text-xl font-bold underline mb-2">
            Question # {question.question}
          </h4>
          <p className="text-blue-900 font-semibold">
            Last Modified {format(new Date(question.lastUpdated), 'MM/dd/yyyy')}
          </p>
          <p className="text-blue-900">
            Due Date {getDueDate()}
          </p>
          {question.updatedByName && (
            <p className="text-black mt-2">
              Last Modified By: {question.updatedByName}
            </p>
          )}
          {question.timesReviewed > 0 && (
            <p className="text-gray-600 text-sm mt-1">
              Times Reviewed: {question.timesReviewed}
            </p>
          )}
        </div>
        
        <div className="ml-6 text-center">
          <h5 className="text-sm font-semibold mb-2">Comprehension Color</h5>
          <span className={`inline-block px-4 py-2 rounded ${comprehension.color} ${comprehension.textColor} font-semibold`}>
            {comprehension.text}
          </span>
        </div>
      </div>
    </div>
  );
}