import React from 'react';

interface AgeVerificationProps {
  birthday: {
    month: string;
    day: string;
    year: string;
  };
  onChange: (field: 'month' | 'day' | 'year', value: string) => void;
  required?: boolean;
}

export const AgeVerification: React.FC<AgeVerificationProps> = ({
  birthday,
  onChange,
  required = true
}) => {
  const months = [
    'January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'
  ];

  const currentYear = new Date().getFullYear();
  const years = Array.from({ length: currentYear - 1950 + 1 }, (_, i) => currentYear - 6 - i);
  const days = Array.from({ length: 31 }, (_, i) => i + 1);

  return (
    <div>
      <label className="block text-sm font-medium text-gray-700 mb-2">
        Birthday{' '}
        <span
          className="text-indigo-600 cursor-help"
          title="Providing your birthday allows us to keep minors under 13 safe. For more details, please visit our privacy policy page."
        >
          Why?
        </span>
      </label>
      <div className="grid grid-cols-3 gap-3">
        <select
          value={birthday.month}
          onChange={(e) => onChange('month', e.target.value)}
          required={required}
          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
          aria-label="Birth month"
        >
          <option value="">Month</option>
          {months.map((month, i) => (
            <option key={month} value={i + 1}>
              {month}
            </option>
          ))}
        </select>
        <select
          value={birthday.day}
          onChange={(e) => onChange('day', e.target.value)}
          required={required}
          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
          aria-label="Birth day"
        >
          <option value="">Day</option>
          {days.map((day) => (
            <option key={day} value={day}>
              {day}
            </option>
          ))}
        </select>
        <select
          value={birthday.year}
          onChange={(e) => onChange('year', e.target.value)}
          required={required}
          className="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
          aria-label="Birth year"
        >
          <option value="">Year</option>
          {years.map((year) => (
            <option key={year} value={year}>
              {year}
            </option>
          ))}
        </select>
      </div>
    </div>
  );
};