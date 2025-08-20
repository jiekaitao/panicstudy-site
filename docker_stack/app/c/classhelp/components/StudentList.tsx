import { Table, Button } from 'react-bootstrap';

interface Student {
  id: number;
  name: string;
  email: string;
  timestamp: number;
}

interface StudentListProps {
  students: Student[];
  onRemove: (studentId: number) => void;
}

export default function StudentList({ students, onRemove }: StudentListProps) {
  if (students.length === 0) {
    return (
      <Table striped bordered hover>
        <thead>
          <tr className="header">
            <th style={{ width: '30%' }}>Name</th>
            <th style={{ width: '30%' }}>E-Mail</th>
            <th style={{ width: '30%' }}>Date Signed-Up</th>
            <th style={{ width: '10%' }}></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td colSpan={4} className="text-center">
              No one is signed up for your listing...
            </td>
          </tr>
        </tbody>
      </Table>
    );
  }

  return (
    <Table striped bordered hover id="myTable">
      <thead>
        <tr className="header">
          <th style={{ width: '30%' }}>Name</th>
          <th style={{ width: '30%' }}>E-Mail</th>
          <th style={{ width: '30%' }}>Date Signed-Up</th>
          <th style={{ width: '10%' }}></th>
        </tr>
      </thead>
      <tbody>
        {students.map(student => (
          <tr key={student.id} style={{ backgroundColor: 'white' }}>
            <td>{student.name}</td>
            <td>{student.email}</td>
            <td>{new Date(student.timestamp * 1000).toLocaleDateString()}</td>
            <td className="text-center">
              <span
                className="label bg-orange text-uppercase"
                style={{
                  height: '40px',
                  width: '80px',
                  cursor: 'pointer',
                  display: 'inline-block',
                  backgroundColor: 'orange',
                  color: 'white',
                  padding: '12px',
                  borderRadius: '4px'
                }}
                onClick={() => onRemove(student.id)}
              >
                REMOVE
              </span>
            </td>
          </tr>
        ))}
      </tbody>
    </Table>
  );
}