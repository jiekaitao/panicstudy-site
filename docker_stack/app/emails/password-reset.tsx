import React from 'react';
import { BaseLayout } from './components/BaseLayout';
import { Header } from './components/Header';
import { Footer } from './components/Footer';
import { Button } from './components/Button';

interface PasswordResetEmailProps {
  name: string;
  email: string;
  resetToken: string;
}

export const PasswordResetEmail: React.FC<PasswordResetEmailProps> = ({ name, email, resetToken }) => {
  const resetUrl = `https://panicstudy.com/reset-password?token=${resetToken}`;
  
  return (
    <BaseLayout previewText="Reset your Panic Study password">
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
                                <strong>Password Reset Request</strong>
                              </h1>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingLeft: 40, paddingRight: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 16, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 24, color: '#666666', textAlign: 'center' }}>
                                Hi {name},
                              </p>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingRight: 35, paddingLeft: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 16, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 24, color: '#666666', textAlign: 'center' }}>
                                We received a request to reset your password. If you didn't make this request, you can safely ignore this email.
                                <br />
                                <br />
                                To reset your password, click the button below:
                              </p>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ margin: 0, paddingLeft: 10, paddingRight: 10, paddingTop: 40, paddingBottom: 40 }}>
                              <Button href={resetUrl} text="RESET PASSWORD" />
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ padding: 0, margin: 0, paddingLeft: 40, paddingRight: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 14, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 21, color: '#999999' }}>
                                This password reset link will expire in 24 hours.
                              </p>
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
        email={email} 
        footerMessage="This email was sent to {{email}} because a password reset was requested for your Panic Study account."
      />
    </BaseLayout>
  );
};

export default PasswordResetEmail;