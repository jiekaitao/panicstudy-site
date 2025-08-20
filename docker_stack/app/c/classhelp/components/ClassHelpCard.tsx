import { Button } from 'react-bootstrap';
import Link from 'next/link';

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
}

interface ClassHelpCardProps {
  request: ClassHelpRequest;
  isOwn: boolean;
  isSignedUp: boolean;
  onSignUp: (requestId: number) => void;
  onCancel: (requestId: number) => void;
}

export default function ClassHelpCard({ 
  request, 
  isOwn, 
  isSignedUp, 
  onSignUp, 
  onCancel 
}: ClassHelpCardProps) {
  const studentIds = request.student_ids ? 
    (typeof request.student_ids === 'string' ? JSON.parse(request.student_ids) : request.student_ids) : {};
  const signedUpCount = Object.keys(studentIds).length;
  const spotsRemaining = Math.max(request.spots - signedUpCount, 0);

  return (
    <tr style={{ 
      backgroundColor: 'white',
      color: request.status === 1 ? 'lightgray' : 'inherit'
    }}>
      <td><b>{request.teacher_name}</b></td>
      <td>{request.description}</td>
      <td>{request.location}</td>
      <td>{request.time}</td>
      <td>{spotsRemaining} / {request.spots} Available</td>
      <td>
        <div className="text-center">
          {isOwn ? (
            <>
              {request.status === 1 && (
                <>
                  <br />
                  <i style={{ color: 'black' }}>You <b>paused</b> this listing.</i>
                  <br />
                  <br />
                </>
              )}
              <Link href={`/c/classhelp/${request.request_id}`}>
                <Button 
                  style={{ 
                    maxHeight: '80px', 
                    width: '120px',
                    backgroundColor: '#1354bd',
                    border: 'none'
                  }}
                >
                  Edit Listing
                </Button>
              </Link>
            </>
          ) : isSignedUp ? (
            <Button 
              style={{ 
                maxHeight: '80px', 
                width: '120px',
                backgroundColor: 'red',
                border: 'none'
              }}
              onClick={() => onCancel(request.request_id)}
            >
              Cancel Sign Up
            </Button>
          ) : spotsRemaining <= 0 ? (
            <Button 
              style={{ 
                maxHeight: '80px', 
                width: '120px',
                backgroundColor: 'darkgray',
                border: 'none'
              }}
              disabled
            >
              No Spots Remaining
            </Button>
          ) : (
            <Button 
              style={{ 
                maxHeight: '80px', 
                width: '120px',
                backgroundColor: 'green',
                border: 'none'
              }}
              onClick={() => onSignUp(request.request_id)}
            >
              Sign Up
            </Button>
          )}
        </div>
      </td>
    </tr>
  );
}