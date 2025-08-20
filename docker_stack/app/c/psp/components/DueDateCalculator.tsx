import { addDays, format, differenceInDays } from 'date-fns';

interface DueDateCalculatorProps {
  comprehension: 'R' | 'Y' | 'G' | 'P';
  lastUpdated: string;
}

export function calculateDueDate(comprehension: string, lastUpdated: Date): Date | null {
  switch (comprehension) {
    case 'R':
      return addDays(lastUpdated, 2);
    case 'Y':
      return addDays(lastUpdated, 4);
    case 'G':
      return addDays(lastUpdated, 30);
    case 'P':
      return null; // Archived
    default:
      return null;
  }
}

export function isDue(comprehension: string, lastUpdated: Date): boolean {
  const dueDate = calculateDueDate(comprehension, lastUpdated);
  if (!dueDate) return false;
  
  return new Date() >= dueDate;
}

export function getDaysUntilDue(comprehension: string, lastUpdated: Date): number {
  const dueDate = calculateDueDate(comprehension, lastUpdated);
  if (!dueDate) return -1;
  
  const days = differenceInDays(dueDate, new Date());
  return Math.max(0, days);
}

export default function DueDateCalculator({ comprehension, lastUpdated }: DueDateCalculatorProps) {
  const lastUpdatedDate = new Date(lastUpdated);
  const dueDate = calculateDueDate(comprehension, lastUpdatedDate);
  const daysUntilDue = getDaysUntilDue(comprehension, lastUpdatedDate);
  const isOverdue = isDue(comprehension, lastUpdatedDate);

  if (comprehension === 'P') {
    return <span className="text-purple-600 font-semibold">Archived</span>;
  }

  return (
    <div className="text-sm">
      <span className={isOverdue ? 'text-red-600 font-semibold' : 'text-gray-600'}>
        {isOverdue ? 'Overdue' : `Due in ${daysUntilDue} days`}
      </span>
      {dueDate && (
        <span className="ml-2 text-gray-500">
          ({format(dueDate, 'MM/dd/yyyy')})
        </span>
      )}
    </div>
  );
}