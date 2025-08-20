import React from 'react';
import { BaseLayout } from './components/BaseLayout';
import { Header } from './components/Header';
import { Footer } from './components/Footer';
import { Button } from './components/Button';

interface ParentConsentEmailProps {
  childName: string;
  parentEmail: string;
  parentVerificationHash: string;
}

export const ParentConsentEmail: React.FC<ParentConsentEmailProps> = ({ childName, parentEmail, parentVerificationHash }) => {
  const consentUrl = `https://panicstudy.com/parent_register?parent_verhash=${parentVerificationHash}`;
  
  return (
    <BaseLayout previewText="Parental consent required for your child's Panic Study account.">
      <Header />
      
      <table className="es-content" cellSpacing="0" cellPadding="0" align="center" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, tableLayout: 'fixed !important', width: '100%' }}>
        <tr style={{ borderCollapse: 'collapse' }}>
          <td style={{ padding: 0, margin: 0, backgroundColor: '#FAFAFA' }} bgcolor="#fafafa" align="center">
            <table className="es-content-body" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, backgroundColor: '#FFFFFF' }} width="600" cellSpacing="0" cellPadding="0" bgcolor="#ffffff" align="center">
              <tr style={{ borderCollapse: 'collapse' }}>
                <td style={{ padding: 0, margin: 0, paddingLeft: 20, paddingRight: 20, paddingTop: 40, backgroundColor: 'transparent', backgroundPosition: 'left top' }} bgcolor="transparent" align="left">
                  <table width="100%" cellSpacing="0" cellPadding="0" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                    <tr style={{ borderCollapse: 'collapse' }}>
                      <td width="560" valign="top" align="center" style={{ padding: 0, margin: 0 }}>
                        <table style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, backgroundPosition: 'left top' }} width="100%" cellSpacing="0" cellPadding="0" role="presentation">
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ padding: 0, margin: 0, paddingTop: 15, paddingBottom: 15 }}>
                              <h1 style={{ margin: 0, lineHeight: 24, msoLineHeightRule: 'exactly', fontFamily: 'arial, "helvetica neue", helvetica, sans-serif', fontSize: 20, fontStyle: 'normal', fontWeight: 'normal', color: '#333333' }}>
                                <strong>Parental Consent Required for {childName}</strong>
                              </h1>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingLeft: 40, paddingRight: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 16, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 24, color: '#666666', textAlign: 'center' }}>
                                <a href="https://panicstudy.com" style={{ textDecoration: 'none' }}>Panic Study</a> is a peer-tutoring platform used by your child's school.
                                <br />
                                <br />
                                Because your child is <b>under 13</b>, you'll need to provide consent for data collection. Please click here to view our privacy policy: <a href="https://panicstudy.com/privacy">View Privacy Policy</a>
                              </p>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ margin: 0, paddingLeft: 10, paddingRight: 10, paddingTop: 40, paddingBottom: 40 }}>
                              <Button href={consentUrl} text="GIVE CONSENT" />
                            </td>
                          </tr>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr style={{ borderCollapse: 'collapse' }}>
                <td style={{ padding: 0, margin: 0, paddingLeft: 10, paddingRight: 10, paddingTop: 20, backgroundPosition: 'center center' }} align="left">
                  <table width="100%" cellSpacing="0" cellPadding="0" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                    <tr style={{ borderCollapse: 'collapse' }}>
                      <td width="580" valign="top" align="center" style={{ padding: 0, margin: 0 }}>
                        <table width="100%" cellSpacing="0" cellPadding="0" role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                        </table>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
      
      <Footer 
        email={parentEmail} 
        footerMessage="This email was sent to {{email}} from Panic Study because your child used their school email to register an account on Panic Study."
      />
    </BaseLayout>
  );
};

export default ParentConsentEmail;