'use client';

import { useState, useEffect } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import { Container, Row, Col, Table, Spinner } from 'react-bootstrap';
import { toast } from 'react-toastify';
import ClassHelpCard from '../components/ClassHelpCard';

interface ClassHelpRequest {
  request_id: number;
  teacher_name: string;
  description: string;
  location: string;
  time: string;
  spots: number;
  requester_id: number;
  student_ids: any;
  status: number;
  notify_new_signup: number;
}

export default function MyClassHelpPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const [requests, setRequests] = useState<ClassHelpRequest[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated') {
      fetchMyRequests();
    }
  }, [status, router]);

  const fetchMyRequests = async () => {
    try {
      const response = await fetch('/api/classhelp/my');
      if (!response.ok) {
        throw new Error('Failed to fetch requests');
      }
      const data = await response.json();
      setRequests(data);
    } catch (error) {
      console.error('Error fetching my class help requests:', error);
      toast.error('Failed to load your class help requests');
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <Container className="text-center mt-5">
        <Spinner animation="border" role="status">
          <span className="visually-hidden">Loading...</span>
        </Spinner>
      </Container>
    );
  }

  return (
    <>
      {/* Hero Section */}
      <section 
        className="section-hero inner-page bg-image"
        style={{ 
          backgroundImage: "url('/images/portal-bottom-row-bg.jpeg')",
          backgroundColor: '#48494a',
          backgroundBlendMode: 'multiply',
          borderBottomRightRadius: '120px',
          borderBottomLeftRadius: '120px'
        }}
      >
        <Container>
          <Row>
            <Col md={7}>
              <h1 className="text-white font-weight-bold">My Class Help Requests</h1>
              <div className="custom-breadcrumbs">
                <a href="/portal">Portal</a>
                <span> / </span>
                <a href="/c/classhelp">Class Help</a>
                <span> / </span>
                <span className="text-white"><strong>My Requests</strong></span>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      {/* Main Content */}
      <section className="site-section mt-5">
        <Container>
          <h4 className="mb-4"><b>My Class Help Requests</b></h4>
          
          {session?.user?.status === 'admin' && (
            <>
              <h5 className="mb-3">Requests I Created</h5>
              <div style={{ 
                border: 'solid 1px #ccc', 
                borderRadius: '7px', 
                maxHeight: '600px',
                overflowY: 'scroll',
                marginBottom: '40px'
              }}>
                <Table striped hover>
                  <thead>
                    <tr className="header">
                      <th style={{ width: '17.5%' }}>Teacher</th>
                      <th style={{ width: '23%' }}>Description</th>
                      <th style={{ width: '12.5%' }}>Location</th>
                      <th style={{ width: '15.5%' }}>Time</th>
                      <th style={{ width: '10%' }}>Spots</th>
                      <th style={{ width: '10%' }}>Status</th>
                      <th style={{ width: '11.5%' }}></th>
                    </tr>
                  </thead>
                  <tbody>
                    {requests.filter(r => r.requester_id === session?.user?.id).map(request => (
                      <ClassHelpCard
                        key={request.request_id}
                        request={request}
                        isOwn={true}
                        isSignedUp={false}
                        onSignUp={() => {}}
                        onCancel={() => {}}
                      />
                    ))}
                    
                    {requests.filter(r => r.requester_id === session?.user?.id).length === 0 && (
                      <tr>
                        <td colSpan={7} className="text-center">
                          You haven't created any class help requests yet.
                        </td>
                      </tr>
                    )}
                  </tbody>
                </Table>
              </div>
            </>
          )}

          <h5 className="mb-3">Requests I'm Signed Up For</h5>
          <div style={{ 
            border: 'solid 1px #ccc', 
            borderRadius: '7px', 
            maxHeight: '600px',
            overflowY: 'scroll'
          }}>
            <Table striped hover>
              <thead>
                <tr className="header">
                  <th style={{ width: '17.5%' }}>Teacher</th>
                  <th style={{ width: '23%' }}>Description</th>
                  <th style={{ width: '12.5%' }}>Location</th>
                  <th style={{ width: '15.5%' }}>Time</th>
                  <th style={{ width: '10%' }}>Spots</th>
                  <th style={{ width: '21.5%' }}></th>
                </tr>
              </thead>
              <tbody>
                {requests.filter(r => {
                  const studentIds = r.student_ids ? 
                    (typeof r.student_ids === 'string' ? JSON.parse(r.student_ids) : r.student_ids) : {};
                  return studentIds[session?.user?.id];
                }).map(request => (
                  <ClassHelpCard
                    key={request.request_id}
                    request={request}
                    isOwn={false}
                    isSignedUp={true}
                    onSignUp={() => {}}
                    onCancel={async (requestId) => {
                      try {
                        const response = await fetch(`/api/classhelp/${requestId}/join`, {
                          method: 'DELETE',
                        });

                        if (!response.ok) {
                          const error = await response.json();
                          throw new Error(error.error || 'Failed to cancel sign up');
                        }

                        toast.success('Successfully cancelled your sign up');
                        fetchMyRequests();
                      } catch (error: any) {
                        toast.error(error.message);
                      }
                    }}
                  />
                ))}
                
                {requests.filter(r => {
                  const studentIds = r.student_ids ? 
                    (typeof r.student_ids === 'string' ? JSON.parse(r.student_ids) : r.student_ids) : {};
                  return studentIds[session?.user?.id];
                }).length === 0 && (
                  <tr>
                    <td colSpan={6} className="text-center">
                      You haven't signed up for any class help requests yet.
                    </td>
                  </tr>
                )}
              </tbody>
            </Table>
          </div>
        </Container>
      </section>
    </>
  );
}