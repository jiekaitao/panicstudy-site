import Link from 'next/link';

interface SessionHeaderProps {
  title: string;
  sessionType: 'SAT' | 'SUBJECT';
}

export default function SessionHeader({ title, sessionType }: SessionHeaderProps) {
  const backgroundImage = sessionType === 'SAT'
    ? "url('https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1136&q=80')"
    : "url('https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1935&q=80')";

  return (
    <section 
      className="section-hero inner-page bg-image"
      style={{
        backgroundImage,
        backgroundColor: '#48494a',
        backgroundBlendMode: 'multiply',
        borderBottomRightRadius: '120px',
        borderBottomLeftRadius: '120px',
        minHeight: '300px',
        display: 'flex',
        alignItems: 'center',
        position: 'relative',
        marginBottom: '3rem'
      }}
    >
      <div className="container">
        <div className="row">
          <div className="col-md-7">
            <h1 className="text-white font-weight-bold">{title}</h1>
            <div className="custom-breadcrumbs">
              <span className="text-white">To return to the portal, </span>
              <Link href="/portal" className="text-primary">
                <b><u>click here</u></b>
              </Link>
              .
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}