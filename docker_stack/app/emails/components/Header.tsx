import React from 'react';

export const Header: React.FC = () => {
  return (
    <table cellPadding="0" cellSpacing="0" className="es-header" align="center" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, tableLayout: 'fixed !important', width: '100%', backgroundColor: 'transparent', backgroundRepeat: 'repeat', backgroundPosition: 'center top' }}>
      <tr style={{ borderCollapse: 'collapse' }}>
        <td className="es-adaptive" align="center" style={{ padding: 0, margin: 0 }}>
          <table className="es-header-body" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, backgroundColor: '#3D5CA3' }} width="600" cellSpacing="0" cellPadding="0" bgcolor="#3d5ca3" align="center">
            <tr style={{ borderCollapse: 'collapse' }}>
              <td style={{ margin: 0, paddingTop: 20, paddingBottom: 20, paddingLeft: 20, paddingRight: 20, backgroundColor: '#3D5CA3' }} bgcolor="#3d5ca3" align="left">
                <table className="es-left" cellSpacing="0" cellPadding="0" align="left" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, float: 'left' }}>
                  <tr style={{ borderCollapse: 'collapse' }}>
                    <td className="es-m-p20b" width="275" align="left" style={{ padding: 0, margin: 0 }}>
                      <table width="100%" cellSpacing="0" cellPadding="0" role="presentation" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0 }}>
                        <tr style={{ borderCollapse: 'collapse' }}>
                          <td className="es-m-p0l es-m-txt-c" align="left" style={{ padding: 0, margin: 0, fontSize: 0 }}>
                            <a href="https://panicstudy.com" target="_blank" style={{ WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'helvetica, "helvetica neue", arial, verdana, sans-serif', fontSize: 14, textDecoration: 'none', color: '#1376C8' }}>
                              <img src="https://jiekaitao.github.io/assets/ps-img/logo-white.png" style={{ display: 'block', border: 0, outline: 'none', textDecoration: 'none', msInterpolationMode: 'bicubic' }} width="200" alt="Panic Study" />
                            </a>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
                <table className="es-right" cellSpacing="0" cellPadding="0" align="right" style={{ msoTableLspace: '0pt', msoTableRspace: '0pt', borderCollapse: 'collapse', borderSpacing: 0, float: 'right' }}>
                  <tr style={{ borderCollapse: 'collapse' }}>
                    <td width="265" align="left" style={{ padding: 0, margin: 0 }}>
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
  );
};