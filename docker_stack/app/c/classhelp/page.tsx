'use client';

import { useState, useEffect } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import { Container, Row, Col, Card, Button, Form, Table, Alert, Spinner, Modal } from 'react-bootstrap';
import { toast } from 'react-toastify';
import ClassHelpCard from './components/ClassHelpCard';
import CreateRequestForm from './components/CreateRequestForm';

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

export default function ClassHelpPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const [requests, setRequests] = useState<ClassHelpRequest[]>([]);
  const [loading, setLoading] = useState(true);
  const [searchTerm, setSearchTerm] = useState('');
  const [showCreateForm, setShowCreateForm] = useState(false);
  const [userSignedUpRequests, setUserSignedUpRequests] = useState<number[]>([]);

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated') {
      fetchRequests();
    }
  }, [status, router]);

  const fetchRequests = async () => {
    try {
      const response = await fetch('/api/classhelp');
      if (!response.ok) {
        throw new Error('Failed to fetch requests');
      }
      const data = await response.json();
      setRequests(data.requests);
      setUserSignedUpRequests(data.userSignedUpRequests || []);
    } catch (error) {
      console.error('Error fetching class help requests:', error);
      toast.error('Failed to load class help requests');
    } finally {
      setLoading(false);
    }
  };

  const handleSignUp = async (requestId: number) => {
    try {
      const response = await fetch(`/api/classhelp/${requestId}/join`, {
        method: 'POST',
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to sign up');
      }

      toast.success('Successfully signed up for class help!');
      fetchRequests(); // Refresh the list
    } catch (error: any) {
      toast.error(error.message);
    }
  };

  const handleCancel = async (requestId: number) => {
    try {
      const response = await fetch(`/api/classhelp/${requestId}/join`, {
        method: 'DELETE',
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to cancel sign up');
      }

      toast.success('Successfully cancelled your sign up');
      fetchRequests(); // Refresh the list
    } catch (error: any) {
      toast.error(error.message);
    }
  };

  const filteredRequests = requests.filter(request =>
    request.teacher_name.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const myRequests = filteredRequests.filter(request => 
    request.requester_id === session?.user?.id
  );

  const otherRequests = filteredRequests.filter(request => 
    request.requester_id !== session?.user?.id && request.status === 0
  );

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
              <h1 className="text-white font-weight-bold">Class Help Listings</h1>
              <div className="custom-breadcrumbs">
                <a href="/portal">Portal</a>
                <span> / </span>
                <span className="text-white"><strong>Class Help Listings</strong></span>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      {/* Admin Section */}
      {session?.user?.status === 'admin' && (
        <Container className="mt-5">
          <Card style={{ borderStyle: 'dashed', borderRadius: '15px' }}>
            <Card.Body className="p-4">
              <h5 className="mb-4">
                <i className="fa-solid fa-person-circle-check"></i> Administrators
              </h5>
              
              <details>
                <summary className="cursor-pointer mb-3">
                  <b>Click here</b> to expand the class help request form
                </summary>
                
                <CreateRequestForm onSuccess={() => {
                  fetchRequests();
                  setShowCreateForm(false);
                }} />
              </details>
            </Card.Body>
          </Card>
        </Container>
      )}

      {/* Main Content */}
      <section className="site-section mt-5">
        <Container>
          <h4 className="mb-3"><b>Class Help Listings</b></h4>
          <p className="mb-4">Teachers can request for class help. If you reserve a session, the teacher will be notified.</p>
          
          {/* Search Bar */}
          <Form.Control
            type="text"
            placeholder="Search for teachers..."
            value={searchTerm}
            onChange={(e) => setSearchTerm(e.target.value)}
            className="mb-4"
            style={{
              backgroundImage: "url('https://www.w3schools.com/css/searchicon.png')",
              backgroundPosition: '10px 12px',
              backgroundRepeat: 'no-repeat',
              paddingLeft: '40px',
            }}
          />

          {/* Requests Table */}
          <div style={{ 
            border: 'solid 1px #ccc', 
            borderRadius: '7px', 
            maxHeight: '900px',
            overflowY: 'scroll'
          }}>
            <Table striped hover id="myTable">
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
                {/* User's own requests */}
                {myRequests.map(request => (
                  <ClassHelpCard
                    key={request.request_id}
                    request={request}
                    isOwn={true}
                    isSignedUp={false}
                    onSignUp={handleSignUp}
                    onCancel={handleCancel}
                  />
                ))}
                
                {/* Other requests */}
                {otherRequests.map(request => (
                  <ClassHelpCard
                    key={request.request_id}
                    request={request}
                    isOwn={false}
                    isSignedUp={userSignedUpRequests.includes(request.request_id)}
                    onSignUp={handleSignUp}
                    onCancel={handleCancel}
                  />
                ))}
                
                {filteredRequests.length === 0 && (
                  <tr>
                    <td colSpan={6} className="text-center">
                      No class help listings active...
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