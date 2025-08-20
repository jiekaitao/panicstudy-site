import React from 'react';

interface BaseLayoutProps {
  children: React.ReactNode;
  previewText?: string;
}

export const BaseLayout: React.FC<BaseLayoutProps> = ({ children, previewText }) => {
  return (
    <html style={{ width: '100%', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', WebkitTextSizeAdjust: '100%', msTextSizeAdjust: '100%', padding: 0, margin: 0 }}>
      <head>
        <meta charSet="UTF-8" />
        <meta content="width=device-width, initial-scale=1" name="viewport" />
        <meta name="x-apple-disable-message-reformatting" />
        <meta httpEquiv="X-UA-Compatible" content="IE=edge" />
        <meta content="telephone=no" name="format-detection" />
        {previewText && (
          <>
            <div style={{ display: 'none', fontSize: 1, color: '#fafafa', lineHeight: 1, maxHeight: 0, maxWidth: 0, opacity: 0, overflow: 'hidden' }}>
              {previewText}
            </div>
          </>
        )}
        <style dangerouslySetInnerHTML={{ __html: `
          @media only screen and (max-width:600px) {
            p, ul li, ol li, a { font-size:16px!important; line-height:150%!important }
            h1 { font-size:20px!important; text-align:center; line-height:120%!important }
            h2 { font-size:16px!important; text-align:left; line-height:120%!important }
            h3 { font-size:20px!important; text-align:center; line-height:120%!important }
            .es-content table, .es-header table, .es-footer table { width:100%!important; max-width:600px!important }
            .es-adapt-td { display:block!important; width:100%!important }
          }
          #outlook a { padding:0; }
          .ExternalClass { width:100%; }
          .ExternalClass, .ExternalClass p, .ExternalClass span, .ExternalClass font, .ExternalClass td, .ExternalClass div { line-height:100%; }
          .es-button { mso-style-priority:100!important; text-decoration:none!important; }
          a[x-apple-data-detectors] { color:inherit!important; text-decoration:none!important; font-size:inherit!important; font-family:inherit!important; font-weight:inherit!important; line-height:inherit!important; }
          .es-button-border:hover a.es-button { background:#ffffff!important; border-color:#ffffff!important; }
          .es-button-border:hover { background:#ffffff!important; border-style:solid solid solid solid!important; border-color:#3d5ca3 #3d5ca3 #3d5ca3 #3d5ca3!important; }
        ` }} />
      </head>
      <body style={{ width: '100%', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', WebkitTextSizeAdjust: '100%', msTextSizeAdjust: '100%', padding: 0, margin: 0 }}>
        <div className="es-wrapper-color" style={{ backgroundColor: '#FAFAFA' }}>
          {children}
        </div>
      </body>
    </html>
  );
};