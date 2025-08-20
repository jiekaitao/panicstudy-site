'use client';

import { useState, useEffect } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import { Container, Row, Col, Card, Button, Form, Table, Alert, Spinner } from 'react-bootstrap';
import { toast } from 'react-toastify';
import StudentList from '../components/StudentList';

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

interface Student {
  id: number;
  name: string;
  email: string;
  timestamp: number;
}

export default function EditClassHelpPage({ params }: { params: { id: string } }) {
  const { data: session, status } = useSession();
  const router = useRouter();
  const [request, setRequest] = useState<ClassHelpRequest | null>(null);
  const [students, setStudents] = useState<Student[]>([]);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [confirmClose, setConfirmClose] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [formData, setFormData] = useState({
    teacher_name: '',
    location: '',
    time: '',
    description: '',
    spots: '1',
    notify_me: true
  });

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated') {
      if (session?.user?.status !== 'admin') {
        toast.error('You do not have permission to access this page');
        router.push('/c/classhelp');
        return;
      }
      fetchRequest();
    }
  }, [status, router, params.id]);

  const fetchRequest = async () => {
    try {
      const response = await fetch(`/api/classhelp/${params.id}`);
      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to fetch request');
      }
      
      const data = await response.json();
      
      // Check if user owns this request
      if (data.request.requester_id !== session?.user?.id) {
        toast.error('You do not have permission to access this listing');
        router.push('/c/classhelp');
        return;
      }

      if (data.request.status === 3) {
        toast.error('This class help listing has ended');
        router.push('/c/classhelp');
        return;
      }

      setRequest(data.request);
      setStudents(data.students || []);
      setFormData({
        teacher_name: data.request.teacher_name,
        location: data.request.location,
        time: data.request.time,
        description: data.request.description,
        spots: data.request.spots.toString(),
        notify_me: data.request.notify_new_signup === 1
      });
    } catch (error: any) {
      console.error('Error fetching request:', error);
      toast.error(error.message);
      router.push('/c/classhelp');
    } finally {
      setLoading(false);
    }
  };

  const handleSave = async () => {
    setSaving(true);
    try {
      const response = await fetch(`/api/classhelp/${params.id}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          ...formData,
          spots: parseInt(formData.spots)
        }),
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to save changes');
      }

      toast.success('Changes saved successfully');
      fetchRequest(); // Refresh data
    } catch (error: any) {
      toast.error(error.message);
    } finally {
      setSaving(false);
    }
  };

  const handleTogglePause = async () => {
    try {
      const response = await fetch(`/api/classhelp/${params.id}`, {
        method: 'PATCH',
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to toggle pause status');
      }

      const data = await response.json();
      toast.success(data.message);
      fetchRequest(); // Refresh data
    } catch (error: any) {
      toast.error(error.message);
    }
  };

  const handleClose = async () => {
    if (!confirmClose) return;

    try {
      const response = await fetch(`/api/classhelp/${params.id}`, {
        method: 'DELETE',
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to close listing');
      }

      toast.success('Listing closed successfully');
      router.push('/c/classhelp');
    } catch (error: any) {
      toast.error(error.message);
    }
  };

  const handleRemoveStudent = async (studentId: number) => {
    try {
      const response = await fetch(`/api/classhelp/${params.id}/join/remove`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ studentId }),
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to remove student');
      }

      const data = await response.json();
      toast.success(data.message);
      fetchRequest(); // Refresh data
    } catch (error: any) {
      toast.error(error.message);
    }
  };

  const filteredStudents = students.filter(student =>
    student.name.toLowerCase().includes(searchTerm.toLowerCase())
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

  if (!request) {
    return null;
  }

  return (
    <>
      {/* Hero Section */}
      <section 
        className="section-hero inner-page bg-image"
        style={{ 
          backgroundImage: 'linear-gradient(darkblue, navy)'
        }}
      >
        <Container>
          <Row>
            <Col md={7}>
              <h1 className="text-white font-weight-bold">Edit Class Help Listing</h1>
              <div className="custom-breadcrumbs">
                To return to the class help listing page,{' '}
                <a href="/c/classhelp">
                  <b><u>click here.</u></b>
                </a>
              </div>
            </Col>
          </Row>
        </Container>
      </section>

      {/* Main Content */}
      <section className="site-section mt-5">
        <Container>
          <Row>
            <Col lg={6} className="mb-5 mb-lg-0">
              <Alert variant="warning">
                <i className="fa-solid fa-triangle-exclamation"></i> Please <u>remember</u> to save the listing's settings!
              </Alert>

              <Button 
                onClick={handleSave}
                disabled={saving}
                className="mb-4"
                style={{ backgroundColor: '#1354bd', border: 'none' }}
              >
                {saving ? 'Saving...' : 'Save Listing'}
              </Button>

              <Form>
                <Form.Group className="mb-3">
                  <Form.Label>Teacher's Name <span className="text-danger">*</span></Form.Label>
                  <Form.Control
                    type="text"
                    value={formData.teacher_name}
                    onChange={(e) => setFormData({ ...formData, teacher_name: e.target.value })}
                    maxLength={50}
                    required
                    style={{ width: '60%' }}
                  />
                </Form.Group>

                <Form.Group className="mb-3">
                  <Form.Label>Location <span className="text-danger">*</span></Form.Label>
                  <Form.Control
                    type="text"
                    value={formData.location}
                    onChange={(e) => setFormData({ ...formData, location: e.target.value })}
                    maxLength={100}
                    required
                    style={{ width: '60%' }}
                  />
                </Form.Group>

                <Form.Group className="mb-3">
                  <Form.Label>Time <span className="text-danger">*</span></Form.Label>
                  <Form.Control
                    type="text"
                    value={formData.time}
                    onChange={(e) => setFormData({ ...formData, time: e.target.value })}
                    maxLength={100}
                    required
                    style={{ width: '60%' }}
                  />
                </Form.Group>

                <Form.Group className="mb-3">
                  <Form.Label>Request Description <span className="text-danger">*</span></Form.Label>
                  <Form.Control
                    type="text"
                    value={formData.description}
                    onChange={(e) => setFormData({ ...formData, description: e.target.value })}
                    maxLength={500}
                    required
                    style={{ width: '60%' }}
                  />
                </Form.Group>

                <Form.Group className="mb-3">
                  <Form.Label>How Many Volunteers? <span className="text-danger">*</span></Form.Label>
                  <Form.Select
                    value={formData.spots}
                    onChange={(e) => setFormData({ ...formData, spots: e.target.value })}
                    required
                    style={{ width: '10%' }}
                  >
                    {Array.from({ length: 50 }, (_, i) => i + 1).map(num => (
                      <option key={num} value={num}>{num}</option>
                    ))}
                  </Form.Select>
                </Form.Group>

                <Form.Group className="mb-3">
                  <Form.Label>Email me when someone signs up to help me or cancels their sign-up</Form.Label>
                  <div className="custom-control custom-checkbox">
                    <label className="switch" style={{ position: 'relative', right: '22.5px' }}>
                      <input
                        type="checkbox"
                        checked={formData.notify_me}
                        onChange={(e) => setFormData({ ...formData, notify_me: e.target.checked })}
                      />
                      <span className="slider round"></span>
                    </label>
                  </div>
                </Form.Group>
              </Form>
            </Col>

            <Col lg={6}>
              <Card style={{ borderStyle: 'dashed', borderRadius: '15px', padding: '15px' }}>
                <Card.Body>
                  <p className="mb-4">
                    <i>You can pause and unpause your listing.<br/><br/>
                    Pausing your listing will hide it from students but enlisted students will keep their spots.</i>
                  </p>

                  <Button
                    onClick={handleTogglePause}
                    style={{ 
                      backgroundColor: 'darkblue',
                      border: 'none',
                      width: '120px',
                      marginBottom: '20px'
                    }}
                  >
                    {request.status === 1 ? 'Unpause Listing' : 'Pause Listing'}
                  </Button>

                  <hr />

                  <Form.Check
                    type="checkbox"
                    id="confirmClose"
                    label={<i style={{ color: 'gray' }}>I understand that closing my listing is irreversible.</i>}
                    checked={confirmClose}
                    onChange={(e) => setConfirmClose(e.target.checked)}
                    className="mb-3"
                  />

                  <Button
                    onClick={handleClose}
                    disabled={!confirmClose}
                    style={{ 
                      backgroundColor: 'red',
                      border: 'none',
                      width: '120px',
                      opacity: confirmClose ? 1 : 0.3
                    }}
                  >
                    Close Listing
                  </Button>
                </Card.Body>
              </Card>
            </Col>
          </Row>

          <hr className="my-5" />

          {/* Student Management Section */}
          <h5 className="text-center mb-4"><b>Remove a Helper</b></h5>
          
          <Form.Control
            type="text"
            placeholder="Search for names..."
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

          <StudentList 
            students={filteredStudents}
            onRemove={handleRemoveStudent}
          />
        </Container>
      </section>
    </>
  );
}