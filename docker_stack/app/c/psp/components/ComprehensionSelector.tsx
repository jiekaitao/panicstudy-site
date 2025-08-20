import { useState } from 'react';
import { useToast } from '@/hooks/useToast';

interface ComprehensionSelectorProps {
  tuteeId: number;
  tuteeName: string;
  tuteeNumber: number;
  currentQuestion: string;
  onSelect: (tuteeId: number, comprehension: string) => void;
  selected?: string;
}

export default function ComprehensionSelector({
  tuteeId,
  tuteeName,
  tuteeNumber,
  currentQuestion,
  onSelect,
  selected
}: ComprehensionSelectorProps) {
  const { showToast } = useToast();
  const [isSelected, setIsSelected] = useState(false);

  const handleSelect = (comprehension: string) => {
    onSelect(tuteeId, comprehension);
    setIsSelected(true);
    
    const comprehensionText = {
      'R': 'red',
      'Y': 'yellow', 
      'G': 'green',
      'P': 'purple'
    }[comprehension];
    
    showToast(`Successfully marked ${comprehensionText} for ${tuteeName}.`, 'success');
  };

  if (isSelected && selected) {
    return null; // Hide the card after selection
  }

  return (
    <div className="border-2 border-dotted border-gray-300 rounded-lg p-6">
      <div className="flex justify-between items-center mb-4">
        <div>
          <span className="text-sm">Tutee #<strong>{tuteeNumber}</strong></span>
          <h4 className="text-lg font-bold">{tuteeName}</h4>
        </div>
      </div>
      
      <hr className="my-4" />
      
      <div className="flex justify-center gap-2">
        <button
          onClick={() => handleSelect('R')}
          className="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold border-2 border-red-700 transition-colors"
        >
          Wrong
        </button>
        
        <button
          onClick={() => handleSelect('Y')}
          className="px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg font-semibold border-2 border-orange-700 transition-colors"
        >
          Fair
        </button>
        
        <button
          onClick={() => handleSelect('G')}
          className="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold border-2 border-green-700 transition-colors"
        >
          Good
        </button>
        
        <button
          onClick={() => handleSelect('P')}
          className="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg font-semibold border-2 border-purple-700 transition-colors"
        >
          Perfect
        </button>
      </div>
    </div>
  );
}