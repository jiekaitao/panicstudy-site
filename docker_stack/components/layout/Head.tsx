import Head from 'next/head';
import Script from 'next/script';

interface HeadComponentProps {
  title?: string;
  description?: string;
  showLoader?: boolean;
  displayHeadFoot?: boolean;
}

export default function HeadComponent({ 
  title = 'Panic Study | Quick-Deploy Peer Tutoring',
  description = 'Panic Study offers free structured peer SAT, ACT, and Subject tutoring. Everything is run by students with no intention of taking your money!',
  showLoader = false,
  displayHeadFoot = true
}: HeadComponentProps) {
  return (
    <>
      <Head>
        <title>{title}</title>
        <meta charSet="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta httpEquiv="x-ua-compatible" content="ie=edge" />
        <meta name="description" content={description} />
        <meta name="keywords" content="Study, sparknotes, gradesaver, scene, scene one, scene two, homework help, homework, online study, panic, panicstudy, panic study, course hero, SAT Test Prep" />
        <meta name="robots" content="index, follow" />
        <meta httpEquiv="Content-Type" content="text/html; charset=utf-8" />
        <meta name="language" content="English" />
        
        {/* Favicon */}
        <link rel="shortcut icon" href="/ftco-32x32.png" />
        <link rel="apple-touch-icon" sizes="180x180" href="/images/apple-touch-icon.png" />
        <link rel="icon" type="image/png" sizes="32x32" href="/images/favicon-32x32.png" />
        <link rel="icon" type="image/png" sizes="16x16" href="/images/favicon-16x16.png" />
        <link rel="manifest" href="/images/site.webmanifest" />

        {/* Fonts */}
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Oswald:300&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Shadows+Into+Light+Two&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Pacifico|Roboto:300&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Mukta:700&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />

        {/* Bootstrap 4.3.1 CSS */}
        <link 
          rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" 
          integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" 
          crossOrigin="anonymous"
        />

        {/* Custom CSS files - These should be migrated to Next.js styles */}
        <link rel="stylesheet" href="/css/custom-bs.css" />
        <link rel="stylesheet" href="/css/jquery.fancybox.min.css" />
        <link rel="stylesheet" href="/fonts/icomoon/style.css" />
        <link rel="stylesheet" href="/fonts/line-icons/style.css" />
        <link rel="stylesheet" href="/css/owl.carousel.min.css" />
        <link rel="stylesheet" href="/css/jquery.toast.css" />
        <link rel="stylesheet" href="/css/animate.min.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
        <link rel="stylesheet" href="/css/style.css" />
      </Head>

      {/* Font Awesome */}
      <Script 
        src="https://kit.fontawesome.com/9b09cc88f7.js" 
        crossOrigin="anonymous"
        strategy="afterInteractive"
      />

      {/* Google Analytics */}
      <Script 
        src="https://www.googletagmanager.com/gtag/js?id=UA-165859904-1"
        strategy="afterInteractive"
      />
      <Script id="google-analytics" strategy="afterInteractive">
        {`
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());
          gtag('config', 'UA-165859904-1');
        `}
      </Script>

      {/* jQuery - Required for legacy components */}
      <Script 
        src="/js/jquery.min.js"
        strategy="beforeInteractive"
      />
      <Script 
        src="/js/jquery.toast.js"
        strategy="afterInteractive"
      />

      {/* Google reCAPTCHA */}
      <Script 
        src="https://www.google.com/recaptcha/api.js"
        strategy="lazyOnload"
      />

      {/* Loader overlay */}
      {showLoader && (
        <div id="overlayer" className="position-fixed w-100 h-100 bg-white" style={{ zIndex: 9999 }}>
          <div className="loader position-fixed top-50 start-50 translate-middle">
            <div className="spinner-border text-primary" role="status">
              <span className="sr-only">Loading...</span>
            </div>
          </div>
        </div>
      )}
    </>
  );
}