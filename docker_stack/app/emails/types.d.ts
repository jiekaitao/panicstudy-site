import { CSSProperties } from 'react';

// Extend CSSProperties to include email-specific CSS properties
declare module 'react' {
  interface CSSProperties {
    msoTableLspace?: string;
    msoTableRspace?: string;
    msoLineHeightRule?: string;
    msoStylePriority?: string;
    msInterpolationMode?: string;
    msTextSizeAdjust?: string;
    WebkitTextSizeAdjust?: string;
  }
}

// Extend HTML attributes to support email-specific attributes
declare module 'react' {
  interface HTMLAttributes<T> {
    bgcolor?: string;
    valign?: string;
    cellpadding?: string | number;
    cellspacing?: string | number;
  }
  
  interface TableHTMLAttributes<T> {
    cellpadding?: string | number;
    cellspacing?: string | number;
  }
}