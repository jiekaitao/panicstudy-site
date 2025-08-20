import Link from 'next/link';
import { FaUserTie } from 'react-icons/fa';

interface AdminDashboardProps {
  user: any;
}

export default function AdminDashboard({ user }: AdminDashboardProps) {
  return (
    <>
      <h1 className="section-heading">
        Administrative Panel <FaUserTie />
      </h1>

      <Link href="/c/admin" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://jiekaitao.github.io/assets/ps-img/admin_background.jpeg)',
            opacity: 0.9
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Admin</p>
          <h3 className="cardf__heading">
            Admin<span style={{ opacity: 0 }}>f</span>Dashboard
          </h3>
        </div>
      </Link>

      <Link href="/c/admin/sessions" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://jiekaitao.github.io/assets/ps-img/admin_background.jpeg)',
            opacity: 0.9
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Admin</p>
          <h3 className="cardf__heading">
            Manage<span style={{ opacity: 0 }}>f</span>Tutoring Sessions
          </h3>
        </div>
      </Link>

      <Link href="/c/admin/club_settings" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://jiekaitao.github.io/assets/ps-img/admin_background.jpeg)',
            opacity: 0.9
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Admin</p>
          <h3 className="cardf__heading">
            Manage<span style={{ opacity: 0 }}>f</span>My Club's<span style={{ opacity: 0 }}>f</span>Settings
          </h3>
        </div>
      </Link>
    </>
  );
}