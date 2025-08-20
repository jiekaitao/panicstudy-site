'use client';

import { useState } from 'react';
import { useSession } from 'next-auth/react';
import { Form, Button } from 'react-bootstrap';
import { toast } from 'react-toastify';
import ReCAPTCHA from 'react-google-recaptcha';

interface CreateRequestFormProps {
  onSuccess: () => void;
}

export default function CreateRequestForm({ onSuccess }: CreateRequestFormProps) {
  const { data: session } = useSession();
  const [loading, setLoading] = useState(false);
  const [recaptchaToken, setRecaptchaToken] = useState<string | null>(null);
  const [formData, setFormData] = useState({
    teacher_name: session?.user?.name || '',
    location: '',
    time: '',
    description: '',
    spots: '1',
    notify_me: true
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    
    if (!recaptchaToken) {
      toast.error('Please complete the reCAPTCHA');
      return;
    }

    setLoading(true);
    
    try {
      const response = await fetch('/api/classhelp', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          ...formData,
          spots: parseInt(formData.spots),
          recaptchaToken
        }),
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to create request');
      }

      toast.success('Class help request submitted successfully!');
      onSuccess();
      
      // Reset form
      setFormData({
        teacher_name: session?.user?.name || '',
        location: '',
        time: '',
        description: '',
        spots: '1',
        notify_me: true
      });
      setRecaptchaToken(null);
    } catch (error: any) {
      toast.error(error.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <Form onSubmit={handleSubmit}>
      <Form.Group className="mb-3">
        <Form.Label>Teacher's Name <span className="text-danger">*</span></Form.Label>
        <Form.Control
          type="text"
          placeholder="Ex. Mister Schoifet"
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
          placeholder="Ex. Room 207"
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
          placeholder="Ex. 3:30 PM after school"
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
          placeholder="Ex. Need help with titration lab cleanup."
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

      <ReCAPTCHA
        sitekey={process.env.NEXT_PUBLIC_RECAPTCHA_SITE_KEY || ''}
        onChange={(token) => setRecaptchaToken(token)}
        className="mb-3"
      />

      <Button 
        type="submit" 
        variant="primary"
        disabled={loading || !recaptchaToken}
      >
        {loading ? 'Submitting...' : 'Submit Request'}
      </Button>
    </Form>
  );
}