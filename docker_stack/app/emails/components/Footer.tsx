import React from 'react';

interface FooterProps {
  email?: string;
  footerMessage?: string;
}

export const Footer: React.FC<FooterProps> = ({ email, footerMessage }) => {
  return (
    <>
      <table className="es-footer" cellSpacing="0" cellPadding="0" align="center" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, tableLayout: 'fixed !important', width: '100%', backgroundColor: 'transparent', backgroundRepeat: 'repeat', backgroundPosition: 'center top' }}>
        <tr style={{ borderCollapse: 'collapse' }}>
          <td style={{ padding: 0, margin: 0, backgroundColor: '#FAFAFA' }} bgcolor="#fafafa" align="center">
            <table className="es-footer-body" width="600" cellSpacing="0" cellPadding="0" bgcolor="#ffffff" align="center" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, backgroundColor: 'transparent' }}>
              <tr style={{ borderCollapse: 'collapse' }}>
                <td style={{ margin: 0, paddingTop: 10, paddingLeft: 20, paddingRight: 20, paddingBottom: 30, backgroundColor: '#0B5394', backgroundPosition: 'left top' }} bgcolor="#0b5394" align="left">
                  <table width="100%" cellSpacing="0" cellPadding="0" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                    <tr style={{ borderCollapse: 'collapse' }}>
                      <td width="560" valign="top" align="center" style={{ padding: 0, margin: 0 }}>
                        <table width="100%" cellSpacing="0" cellPadding="0" role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingTop: 5, paddingBottom: 5 }}>
                              <h2 style={{ margin: 0, lineHeight: 19, msoLineHeightRule: 'exactly', fontFamily: 'arial, "helvetica neue", helvetica, sans-serif', fontSize: 16, fontStyle: 'normal', fontWeight: 'normal', color: '#FFFFFF' }}>
                                <strong>Have questions?</strong>
                              </h2>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="left" style={{ padding: 0, margin: 0, paddingBottom: 5 }}>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 14, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 21, color: '#FFFFFF' }}>
                                We are here to help, learn more about us <a href="https://panicstudy.com/about" target="_blank" style={{ WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', fontSize: 14, textDecoration: 'none', color: '#FFFFFF' }}>here</a>
                              </p>
                              <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 14, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 21, color: '#FFFFFF' }}>
                                or <a target="_blank" style={{ WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', fontSize: 14, textDecoration: 'none', color: '#FFFFFF' }} href="https://panicstudy.com/contact">contact us</a>
                              </p>
                            </td>
                          </tr>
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
      
      <table className="es-content" cellSpacing="0" cellPadding="0" align="center" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, tableLayout: 'fixed !important', width: '100%' }}>
        <tr style={{ borderCollapse: 'collapse' }}>
          <td style={{ padding: 0, margin: 0, backgroundColor: '#FAFAFA' }} bgcolor="#fafafa" align="center">
            <table className="es-content-body" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, backgroundColor: 'transparent' }} width="600" cellSpacing="0" cellPadding="0" bgcolor="transparent" align="center">
              <tr style={{ borderCollapse: 'collapse' }}>
                <td style={{ padding: 0, margin: 0, paddingTop: 15, backgroundPosition: 'left top' }} align="left">
                  <table width="100%" cellSpacing="0" cellPadding="0" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                    <tr style={{ borderCollapse: 'collapse' }}>
                      <td width="600" valign="top" align="center" style={{ padding: 0, margin: 0 }}>
                        <table width="100%" cellSpacing="0" cellPadding="0" role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td style={{ padding: 0, margin: 0 }}>
                              <table className="es-menu" width="100%" cellSpacing="0" cellPadding="0" role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                                <tr className="links" style={{ borderCollapse: 'collapse' }}>
                                  <td style={{ margin: 0, paddingLeft: 5, paddingRight: 5, paddingTop: 0, paddingBottom: 1, border: 0 }} width="33.33%" valign="top" bgcolor="transparent" align="center">
                                    <a target="_blank" href="https://panicstudy.com" style={{ WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', fontSize: 14, textDecoration: 'none', display: 'block', color: '#3D5CA3' }}>Home Page</a>
                                  </td>
                                  <td style={{ margin: 0, paddingLeft: 5, paddingRight: 5, paddingTop: 0, paddingBottom: 1, border: 0, borderLeft: '1px solid #3D5CA3' }} width="33.33%" valign="top" bgcolor="transparent" align="center">
                                    <a target="_blank" href="https://panicstudy.com" style={{ WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', fontSize: 14, textDecoration: 'none', display: 'block', color: '#3D5CA3' }}>Panic Study</a>
                                  </td>
                                  <td style={{ margin: 0, paddingLeft: 5, paddingRight: 5, paddingTop: 0, paddingBottom: 1, border: 0, borderLeft: '1px solid #3D5CA3' }} width="33.33%" valign="top" bgcolor="transparent" align="center">
                                    <a target="_blank" href="https://panicstudy.com/about" style={{ WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', fontSize: 14, textDecoration: 'none', display: 'block', color: '#3D5CA3' }}>About us</a>
                                  </td>
                                </tr>
                              </table>
                            </td>
                          </tr>
                          <tr style={{ borderCollapse: 'collapse' }}>
                            <td align="center" style={{ padding: 0, margin: 0, paddingBottom: 20, paddingLeft: 20, paddingRight: 20, fontSize: 0 }}>
                              <table width="100%" height="100%" cellSpacing="0" cellPadding="0" border={0} role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                                <tr style={{ borderCollapse: 'collapse' }}>
                                  <td style={{ padding: 0, margin: 0, borderBottom: '1px solid #FAFAFA', background: 'none', height: 1, width: '100%' }}></td>
                                </tr>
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
          </td>
        </tr>
      </table>
      
      {footerMessage && (
        <table className="es-footer" cellSpacing="0" cellPadding="0" align="center" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, tableLayout: 'fixed !important', width: '100%', backgroundColor: 'transparent', backgroundRepeat: 'repeat', backgroundPosition: 'center top' }}>
          <tr style={{ borderCollapse: 'collapse' }}>
            <td style={{ padding: 0, margin: 0, backgroundColor: '#FAFAFA' }} bgcolor="#fafafa" align="center">
              <table className="es-footer-body" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, backgroundColor: 'transparent' }} width="600" cellSpacing="0" cellPadding="0" bgcolor="transparent" align="center">
                <tr style={{ borderCollapse: 'collapse' }}>
                  <td align="left" style={{ margin: 0, paddingBottom: 5, paddingTop: 15, paddingLeft: 20, paddingRight: 20 }}>
                    <table width="100%" cellSpacing="0" cellPadding="0" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                      <tr style={{ borderCollapse: 'collapse' }}>
                        <td width="560" valign="top" align="center" style={{ padding: 0, margin: 0 }}>
                          <table width="100%" cellSpacing="0" cellPadding="0" role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                            <tr style={{ borderCollapse: 'collapse' }}>
                              <td align="center" style={{ padding: 0, margin: 0 }}>
                                <p style={{ margin: 0, WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontSize: 12, fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', lineHeight: 18, color: '#666666' }}>
                                  {footerMessage.replace('{{email}}', email || '')}
                                </p>
                              </td>
                            </tr>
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
      )}
    </>
  );
};