import React from 'react';
import { BaseLayout } from './components/BaseLayout';
import { Header } from './components/Header';
import { Footer } from './components/Footer';
import { Button } from './components/Button';

interface WelcomeEmailProps {
  firstName: string;
  email: string;
  verificationHash: string;
}

export const WelcomeEmail: React.FC<WelcomeEmailProps> = ({ firstName, email, verificationHash }) => {
  const verificationUrl = `https://panicstudy.com/?verhash=${verificationHash}`;
  
  return (
    <BaseLayout previewText="Welcome to Panic Study! Please verify your account.">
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
                            <td align="center" style={{ padding: 0, margin: 0, paddingTop: 5, paddingBottom: 5, fontSize: 0 }}>
                              <img src="https://ifoqpg.stripocdn.email/content/guids/CABINET_dd354a98a803b60e2f0411e893c82f56/images/23891556799905703.png" alt="" style={{ display: 'block', border: 0, outline: 'none', textDecoration: 'none', msInterpolationMode: 'bicubic' }} width="175" />
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ padding: 0, margin: 0, paddingTop: 15, paddingBottom: 15 }}>
                              <h1 style={{ margin: 0, lineHeight: 24, msoLineHeightRule: 'exactly', fontFamily: 'arial, "helvetica neue", helvetica, sans-serif', fontSize: 20, fontStyle: 'normal', fontWeight: 'normal', color: '#333333' }}>
                                <strong>LET'S DO THIS!</strong>
                              </h1>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingLeft: 40, paddingRight: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 16, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 24, color: '#666666', textAlign: 'center' }}>
                                HI, {firstName}
                              </p>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingRight: 35, paddingLeft: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 16, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 24, color: '#666666', textAlign: 'center' }}>
                                Thanks for signing up for a <a href="https://panicstudy.com" style={{ textDecoration: 'none' }}>panicstudy</a> account! You have just unlocked the full online study club experience!
                              </p>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ padding: 0, margin: 0, paddingTop: 25, paddingLeft: 40, paddingRight: 40 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 16, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 24, color: '#666666' }}>
                                To start using your account, please click the 'verify account' button or copy and paste the link below.
                              </p>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ margin: 0, paddingLeft: 10, paddingRight: 10, paddingTop: 40, paddingBottom: 40 }}>
                              <Button href={verificationUrl} text="VERIFY" />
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
        footerMessage="This email was sent to {{email}} from Panic Study, a website from Panic Study, because your email was used to register an account on Panic Study. If you did not register for an account, please ignore this message and accept our apologies."
      />
    </BaseLayout>
  );
};

export default WelcomeEmail;