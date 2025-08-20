interface PSPStatsProps {
  title: string;
  total: number;
  due: number;
  archived: number;
  onTotalClick: () => void;
  onDueClick: () => void;
  onArchivedClick: () => void;
  showWarning?: boolean;
}

export default function PSPStats({
  title,
  total,
  due,
  archived,
  onTotalClick,
  onDueClick,
  onArchivedClick,
  showWarning = false
}: PSPStatsProps) {
  return (
    <div className="bg-white rounded-lg shadow-lg overflow-hidden">
      <div className="border-l-4 border-green-500 p-6">
        <h3 className="text-xl font-bold mb-4">
          <a href="#" onClick={(e) => { e.preventDefault(); }}>{title}</a>
        </h3>
        
        <div className="grid grid-cols-3 gap-4 text-center">
          <div>
            <button
              onClick={onTotalClick}
              className="text-3xl font-bold text-black hover:text-blue-600 transition-colors"
            >
              {total}
            </button>
            <div className="text-sm text-gray-600 uppercase mt-1">Total Questions</div>
          </div>
          
          <div>
            <button
              onClick={onArchivedClick}
              className="text-3xl font-bold text-black hover:text-blue-600 transition-colors"
            >
              {archived}
            </button>
            <div className="text-sm text-gray-600 uppercase mt-1">Archived Questions</div>
          </div>
          
          <div>
            <button
              onClick={onDueClick}
              className="text-3xl font-bold text-green-600 hover:text-green-700 transition-colors"
            >
              {due}
            </button>
            <div className="text-sm text-gray-600 uppercase mt-1">Due Questions</div>
          </div>
        </div>

        {showWarning && (
          <div className="mt-6 pt-4 border-t">
            <p className="text-blue-800 text-sm">
              You have a lot of {title.toLowerCase()} questions due for review! 
              We strongly recommend that you enlist for another peer tutoring session 
              so the info stays fresh.
            </p>
          </div>
        )}
      </div>
    </div>
  );
}