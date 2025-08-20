import type { Metadata } from 'next';
import { Inter } from 'next/font/google';
import { SessionProvider } from '@/components/providers/SessionProvider';
import 'bootstrap/dist/css/bootstrap.min.css';
import '../styles/globals.css';

const inter = Inter({ subsets: ['latin'] });

export const metadata: Metadata = {
  title: 'PanicStudy - Quality Tutoring Services',
  description: 'PanicStudy provides personalized tutoring services, study groups, and educational resources to help students succeed.',
  keywords: 'tutoring, education, study groups, online learning, academic help',
  authors: [{ name: 'PanicStudy' }],
  viewport: 'width=device-width, initial-scale=1',
  robots: 'index, follow',
};

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="en">
      <head>
        <link rel="icon" href="/favicon.ico" />
        <meta name="theme-color" content="#000000" />
      </head>
      <body className={inter.className}>
        <SessionProvider>
          <div id="root">
            {children}
          </div>
        </SessionProvider>
      </body>
    </html>
  );
}