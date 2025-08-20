'use client';

import { useState } from 'react';

interface SessionInfo {
  sessionId: number;
  type: string;
  subject?: string;
  tutor?: {
    name: string;
  };
  tutorMath?: {
    name: string;
  };
  tutorGrammar?: {
    name: string;
  };
  timeStamp: number;
  length: number;
}

interface FeedbackFormProps {
  sessionInfo: SessionInfo;
  onSubmit: (rating?: number, comment?: string) => Promise<void>;
}

export default function FeedbackForm({ sessionInfo, onSubmit }: FeedbackFormProps) {
  const [submitting, setSubmitting] = useState(false);
  const [rating, setRating] = useState<number | null>(null);
  const [comment, setComment] = useState('');

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setSubmitting(true);
    
    try {
      await onSubmit(rating || undefined, comment || undefined);
    } finally {
      setSubmitting(false);
    }
  };

  const sessionDate = new Date(sessionInfo.timeStamp * 1000);
  const endTime = new Date((sessionInfo.timeStamp + (sessionInfo.length || 60) * 60) * 1000);

  return (
    <form onSubmit={handleSubmit} className="space-y-6">
      {/* Session Info */}
      <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <p className="text-gray-700">
          The session took place on{' '}
          <strong className="text-blue-800">{sessionDate.toLocaleDateString()}</strong>{' '}
          and lasted from{' '}
          <strong className="text-blue-800">
            {sessionDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })} to{' '}
            {endTime.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
          </strong>.
        </p>
      </div>

      {/* Optional Rating */}
      <div>
        <label className="block text-sm font-medium text-gray-700 mb-2">
          Rate your session (optional)
        </label>
        <div className="flex space-x-2">
          {[1, 2, 3, 4, 5].map((value) => (
            <button
              key={value}
              type="button"
              onClick={() => setRating(value)}
              className={`p-2 rounded-full transition-colors ${
                rating && rating >= value
                  ? 'text-yellow-500 hover:text-yellow-600'
                  : 'text-gray-300 hover:text-gray-400'
              }`}
            >
              <svg className="w-8 h-8 fill-current" viewBox="0 0 20 20">
                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
              </svg>
            </button>
          ))}
        </div>
      </div>

      {/* Optional Comment */}
      <div>
        <label htmlFor="comment" className="block text-sm font-medium text-gray-700 mb-2">
          Additional feedback (optional)
        </label>
        <textarea
          id="comment"
          value={comment}
          onChange={(e) => setComment(e.target.value)}
          rows={4}
          className="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="Share any additional thoughts about your session..."
        />
      </div>

      {/* Confirmation Text */}
      <div className="italic text-gray-600">
        "The session was completed successfully and I would like to close the session."
      </div>

      <hr className="my-6" />

      {/* Submit Button */}
      <div>
        <button
          type="submit"
          disabled={submitting}
          className={`px-6 py-3 rounded-md font-medium transition-colors ${
            submitting
              ? 'bg-gray-400 text-gray-200 cursor-not-allowed'
              : 'bg-blue-600 text-white hover:bg-blue-700'
          }`}
        >
          {submitting ? 'Submitting...' : 'Confirm'}
        </button>
      </div>
    </form>
  );
}