'use client';

import { useEffect, useState } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import Loading from '@/components/Loading';
import useToast from '@/hooks/useToast';

export default function ManageAdminsPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const { showToast } = useToast();
  
  const [admins, setAdmins] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [newAdmin, setNewAdmin] = useState({
    email: '',
    jobTitle: ''
  });
  const [searchTerm, setSearchTerm] = useState('');

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login?location=' + encodeURIComponent('/c/admin/admins'));
      return;
    }

    if (session?.user?.status !== 'admin') {
      router.push('/portal');
      return;
    }

    fetchAdmins();
  }, [status, session, router]);

  const fetchAdmins = async () => {
    try {
      const response = await fetch('/api/admin/admins');
      if (response.ok) {
        const data = await response.json();
        setAdmins(data.admins || []);
      }
    } catch (error) {
      console.error('Error fetching admins:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleAddAdmin = async (e: React.FormEvent) => {
    e.preventDefault();
    
    try {
      const response = await fetch('/api/admin/admins', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newAdmin)
      });

      const data = await response.json();

      if (response.ok) {
        showToast('Successfully added a helper admin.', 'success');
        setShowModal(false);
        setNewAdmin({ email: '', jobTitle: '' });
        fetchAdmins();
      } else {
        showToast(data.message || 'Failed to add admin', 'error');
      }
    } catch (error) {
      console.error('Error adding admin:', error);
      showToast('Error adding admin', 'error');
    }
  };

  const handleRemoveAdmin = async (adminId: number) => {
    if (!confirm('Are you sure you want to remove this admin?')) return;

    try {
      const response = await fetch(`/api/admin/admins?id=${adminId}`, {
        method: 'DELETE'
      });

      const data = await response.json();

      if (response.ok) {
        showToast('Successfully removed the helper admin.', 'success');
        fetchAdmins();
      } else {
        showToast(data.message || 'Failed to remove admin', 'error');
      }
    } catch (error) {
      console.error('Error removing admin:', error);
      showToast('Error removing admin', 'error');
    }
  };

  const filteredAdmins = admins.filter(admin =>
    admin.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    admin.email.toLowerCase().includes(searchTerm.toLowerCase())
  );

  if (loading || status === 'loading') {
    return <Loading />;
  }

  if (!session?.user || session.user.status !== 'admin') {
    return null;
  }

  return (
    <>
      <section 
        className="section-hero inner-page bg-image"
        style={{
          backgroundColor: 'black',
          borderBottomRightRadius: '120px',
          borderBottomLeftRadius: '120px'
        }}
      >
        <div className="container">
          <div className="row">
            <div className="col-md-7">
              <h1 className="text-white font-weight-bold">Manage Admins</h1>
              <div className="custom-breadcrumbs">
                <span className="text-white">
                  This page was opened in a separate tab. To return to the club's settings, 
                  <span style={{ color: 'lightblue' }}> close this page.</span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section">
        <div className="container">
          <div className="row">
            <div className="col-lg-12">
              <h4><strong>Manage Your Club's Helper Admins</strong></h4>
              <p>Listed below are everyone who are administrators for your school's study club.</p>
              
              <h5>A few things to note...</h5>
              <ul>
                <li>The <strong>head</strong> administrator cannot be removed. Please contact us if this permission set needs to be transferred.</li>
                <li>Adding or removing <strong>helper</strong> administrators do <strong><em>not</em></strong> send emails. These people will not be notified.</li>
                <li>Club administrators <strong><em>can still</em></strong> participate in tutoring programs.</li>
                <li>New helper administrators <em>must</em> be registered, email-verified, and enrolled in your school's study club.</li>
              </ul>

              <hr />

              <input
                type="text"
                className="form-control mb-3"
                placeholder="Search for names..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                style={{
                  backgroundImage: "url('https://www.w3schools.com/css/searchicon.png')",
                  backgroundPosition: '10px 12px',
                  backgroundRepeat: 'no-repeat',
                  paddingLeft: '40px'
                }}
              />

              <div className="table-responsive">
                <table className="table table-striped">
                  <thead>
                    <tr>
                      <th style={{ width: '30%' }}>Name</th>
                      <th style={{ width: '30%' }}>E-Mail</th>
                      <th style={{ width: '20%' }}>Job Title</th>
                      <th style={{ width: '10%' }}>Type</th>
                      <th style={{ width: '10%' }}></th>
                    </tr>
                  </thead>
                  <tbody>
                    {filteredAdmins.map((admin) => (
                      <tr key={admin.id}>
                        <td>{admin.name}</td>
                        <td>{admin.email}</td>
                        <td>{admin.jobTitle || '-'}</td>
                        <td>{admin.adminType}</td>
                        <td>
                          <button
                            className="btn btn-warning btn-sm"
                            onClick={() => handleRemoveAdmin(admin.id)}
                            disabled={admin.adminType === 'HEAD'}
                            style={{ opacity: admin.adminType === 'HEAD' ? 0.3 : 1 }}
                          >
                            REMOVE
                          </button>
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>

              <button 
                className="btn btn-success btn-lg w-100 mt-4"
                onClick={() => setShowModal(true)}
              >
                ADD ( <i className="fa fa-plus"></i> )
              </button>
            </div>
          </div>
        </div>
      </section>

      {/* Modal for adding admin */}
      {showModal && (
        <div className="modal show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
          <div className="modal-dialog">
            <div className="modal-content">
              <div className="modal-header">
                <h5 className="modal-title">Add a Helper Admin</h5>
              </div>
              <div className="modal-body">
                <p><strong>Helper administrators <u>must be:</u></strong></p>
                <ul>
                  <li>Registered with your club domain</li>
                  <li>In your school's club. (School code)</li>
                  <li>Email Account Verified</li>
                </ul>
                
                <hr />
                
                <p><strong>Helper administrators <span style={{ color: 'blue' }}>will have access to:</span></strong></p>
                <ul>
                  <li>Checking club hours</li>
                  <li>Adding and removing other helpers</li>
                  <li>Removing club members</li>
                </ul>
                
                <hr />
                
                <p><strong>Helper administrators <span style={{ color: 'red' }}>cannot do the following:</span></strong></p>
                <ul>
                  <li>Remove the first "head" club administrator<br />
                    (Please email jietao@panicstudy.com for this.)</li>
                </ul>
                
                <hr />

                <form onSubmit={handleAddAdmin}>
                  <div className="form-group">
                    <label>New Helper Admin's School Email <span className="text-danger">*</span></label>
                    <input
                      type="email"
                      className="form-control"
                      placeholder={`example@${session.user.domain || 'school.edu'}`}
                      value={newAdmin.email}
                      onChange={(e) => setNewAdmin({...newAdmin, email: e.target.value})}
                      required
                    />
                  </div>
                  
                  <div className="form-group">
                    <label>New Helper Admin's Job Title <span className="text-danger">*</span></label>
                    <input
                      type="text"
                      className="form-control"
                      placeholder="Ex. NHS Student Board Member"
                      value={newAdmin.jobTitle}
                      onChange={(e) => setNewAdmin({...newAdmin, jobTitle: e.target.value})}
                      required
                    />
                  </div>
                  
                  <button type="submit" className="btn btn-success">
                    ADD ADMIN
                  </button>
                  
                  <button 
                    type="button" 
                    className="btn btn-secondary ml-2"
                    onClick={() => setShowModal(false)}
                  >
                    CANCEL
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      )}
    </>
  );
}