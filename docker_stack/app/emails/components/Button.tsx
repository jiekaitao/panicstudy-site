import React from 'react';

interface ButtonProps {
  href: string;
  text: string;
}

export const Button: React.FC<ButtonProps> = ({ href, text }) => {
  return (
    <span className="es-button-border" style={{ borderStyle: 'solid', borderColor: '#3D5CA3', background: '#FFFFFF', borderWidth: 2, display: 'inline-block', borderRadius: 10, width: 'auto' }}>
      <a href={href} className="es-button" target="_blank" style={{ msoStylePriority: '100 !important', textDecoration: 'none', WebkitTextSizeAdjust: 'none', msTextSizeAdjust: 'none', msoLineHeightRule: 'exactly', fontFamily: 'arial, "helvetica neue", helvetica, sans-serif', fontSize: 14, color: '#3D5CA3', borderStyle: 'solid', borderColor: '#FFFFFF', borderWidth: '15px 20px 15px 20px', display: 'inline-block', background: '#FFFFFF', borderRadius: 10, fontWeight: 'bold', fontStyle: 'normal', lineHeight: 17, width: 'auto', textAlign: 'center' }}>
        {text}
      </a>
    </span>
  );
};