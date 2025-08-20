import Link from 'next/link';
import { FaPlus, FaCalendarAlt, FaComments, FaBook, FaUsers, FaChartBar } from 'react-icons/fa';

interface QuickActionsProps {
  userType: 'student' | 'tutor' | 'parent' | 'admin';
}

export default function QuickActions({ userType }: QuickActionsProps) {
  const getActions = () => {
    switch (userType) {
      case 'student':
        return [
          { icon: <FaPlus />, label: 'Book Session', href: '/c/book-session' },
          { icon: <FaCalendarAlt />, label: 'My Schedule', href: '/c/schedule' },
          { icon: <FaComments />, label: 'Messages', href: '/c/messages' },
          { icon: <FaBook />, label: 'Study Materials', href: '/c/materials' },
        ];
      case 'tutor':
        return [
          { icon: <FaCalendarAlt />, label: 'Availability', href: '/c/tutor/availability' },
          { icon: <FaUsers />, label: 'My Students', href: '/c/tutor/students' },
          { icon: <FaComments />, label: 'Messages', href: '/c/messages' },
          { icon: <FaChartBar />, label: 'Performance', href: '/c/tutor/performance' },
        ];
      case 'parent':
        return [
          { icon: <FaPlus />, label: 'Add Child', href: '/c/parent/add-child' },
          { icon: <FaCalendarAlt />, label: 'Schedule', href: '/c/parent/schedule' },
          { icon: <FaChartBar />, label: 'Reports', href: '/c/parent/reports' },
          { icon: <FaComments />, label: 'Contact Tutor', href: '/c/messages' },
        ];
      case 'admin':
        return [
          { icon: <FaUsers />, label: 'Users', href: '/c/admin/users' },
          { icon: <FaCalendarAlt />, label: 'Sessions', href: '/c/admin/sessions' },
          { icon: <FaChartBar />, label: 'Analytics', href: '/c/admin/analytics' },
          { icon: <FaBook />, label: 'Content', href: '/c/admin/content' },
        ];
      default:
        return [];
    }
  };

  const actions = getActions();

  return (
    <div className="quick-actions" style={{ background: 'rgba(255, 255, 255, 0.1)', borderRadius: '12px', padding: '20px' }}>
      <h3 style={{ color: 'white', marginBottom: '20px' }}>Quick Actions</h3>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(150px, 1fr))', gap: '15px' }}>
        {actions.map((action, index) => (
          <Link 
            key={index}
            href={action.href}
            style={{
              display: 'flex',
              flexDirection: 'column',
              alignItems: 'center',
              padding: '15px',
              background: 'rgba(255, 255, 255, 0.1)',
              borderRadius: '8px',
              textDecoration: 'none',
              color: 'white',
              transition: 'all 0.3s ease',
              textAlign: 'center'
            }}
            className="quick-action-item"
          >
            <span style={{ fontSize: '2rem', marginBottom: '10px' }}>{action.icon}</span>
            <span style={{ fontSize: '0.9rem' }}>{action.label}</span>
          </Link>
        ))}
      </div>
    </div>
  );
}