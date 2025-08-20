import { ReactNode } from 'react';

interface StatsCardProps {
  icon: ReactNode;
  title: string;
  value: string | number;
  label: string;
}

export default function StatsCard({ icon, title, value, label }: StatsCardProps) {
  return (
    <div className="stats-card">
      <div style={{ display: 'flex', alignItems: 'center', marginBottom: '15px' }}>
        <span style={{ fontSize: '1.5rem', marginRight: '10px' }}>{icon}</span>
        <h3 style={{ margin: 0 }}>{title}</h3>
      </div>
      <div className="stat-value">{value}</div>
      <div className="stat-label">{label}</div>
    </div>
  );
}