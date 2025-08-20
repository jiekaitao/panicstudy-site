'use client';

import { useEffect, useState } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter, useSearchParams } from 'next/navigation';
import Link from 'next/link';
import UserSearch from '../components/UserSearch';
import Loading from '@/components/Loading';

export default function ManageUsersPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const searchParams = useSearchParams();
  const [users, setUsers] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState(searchParams.get('search') || '');

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login?location=' + encodeURIComponent('/c/admin/users'));
      return;
    }

    if (session?.user?.status !== 'admin') {
      router.push('/portal');
      return;
    }

    if (searchTerm) {
      searchUsers(searchTerm);
    } else {
      setLoading(false);
    }
  }, [status, session, router, searchTerm]);

  const searchUsers = async (term: string) => {
    setLoading(true);
    try {
      const response = await fetch(`/api/admin/users?search=${encodeURIComponent(term)}`);
      if (response.ok) {
        const data = await response.json();
        setUsers(data.users || []);
      }
    } catch (error) {
      console.error('Error searching users:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleSearch = (term: string) => {
    setSearchTerm(term);
    if (term) {
      router.push(`/c/admin/users?search=${encodeURIComponent(term)}`);
      searchUsers(term);
    } else {
      setUsers([]);
    }
  };

  if (status === 'loading') {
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
          backgroundImage: "url('/images/dark_bg.jpg')",
          backgroundColor: '#48494a',
          backgroundBlendMode: 'multiply',
          borderBottomRightRadius: '120px',
          borderBottomLeftRadius: '120px'
        }}
      >
        <div className="container">
          <div className="row">
            <div className="col-md-7">
              <h1 className="text-white font-weight-bold">User Management</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Portal</Link> <span className="mx-2 slash">/</span>
                <Link href="/c/admin">Admin</Link> <span className="mx-2 slash">/</span>
                <span className="text-white"><strong>Manage Users</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section">
        <div className="container">
          <div className="row">
            <div className="col-md-8 mx-auto">
              <UserSearch onSearch={handleSearch} initialValue={searchTerm} />

              {loading ? (
                <div className="text-center mt-5">
                  <div className="spinner-border" role="status">
                    <span className="sr-only">Loading...</span>
                  </div>
                </div>
              ) : users.length > 0 ? (
                <div className="mt-5">
                  <h3>Search Results ({users.length})</h3>
                  <div className="table-responsive">
                    <table className="table table-striped">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Type</th>
                          <th>Status</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        {users.map((user) => (
                          <tr key={user.id}>
                            <td>{user.name}</td>
                            <td>{user.email}</td>
                            <td>{user.status}</td>
                            <td>
                              {user.verificationStatus === 1 ? (
                                <span className="badge badge-success">Verified</span>
                              ) : (
                                <span className="badge badge-warning">Unverified</span>
                              )}
                            </td>
                            <td>
                              <Link 
                                href={`/c/admin/users/${user.id}`}
                                className="btn btn-primary btn-sm"
                              >
                                Inspect
                              </Link>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              ) : searchTerm ? (
                <div className="alert alert-info mt-5">
                  No users found matching "{searchTerm}"
                </div>
              ) : (
                <div className="alert alert-info mt-5">
                  Enter an email or username to search for users
                </div>
              )}
            </div>
          </div>
        </div>
      </section>
    </>
  );
}