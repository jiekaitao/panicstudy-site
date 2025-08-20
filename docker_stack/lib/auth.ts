import { NextAuthOptions } from 'next-auth';
import CredentialsProvider from 'next-auth/providers/credentials';
import { prisma } from '@/lib/prisma';
import { verifyPassword, isAccountLocked, needsParentalConsent, getUserIP } from '@/lib/auth/password';

const authOptions: NextAuthOptions = {
  providers: [
    CredentialsProvider({
      name: 'credentials',
      credentials: {
        email: { label: 'Email', type: 'email' },
        password: { label: 'Password', type: 'password' },
        recaptchaToken: { label: 'ReCAPTCHA Token', type: 'text' },
      },
      async authorize(credentials, req) {
        if (!credentials?.email || !credentials?.password) {
          throw new Error('Missing credentials');
        }

        // Fetch user with all necessary fields
        const user = await prisma.user.findUnique({
          where: {
            email: credentials.email,
          },
          include: {
            tutorProfile: true,
            tuteeProfile: true,
          },
        });

        if (!user) {
          throw new Error('User not found');
        }

        // Check if under 13 without parental consent
        if (needsParentalConsent(user.birthday, user.purge_date)) {
          throw new Error('Parental consent required');
        }

        // Check if account is locked
        if (isAccountLocked(user.failed_logins)) {
          // Increment failed login count if not already at 5
          if (user.failed_logins === 5) {
            // Send account locked email via SendGrid (handled separately)
          }
          await prisma.user.update({
            where: { id: user.id },
            data: { failed_logins: { increment: 1 } },
          });
          throw new Error('Account locked');
        }

        // Verify password using PHP-compatible salt method
        const isPasswordValid = await verifyPassword(
          credentials.password,
          user.password,
          user.created_at
        );

        if (!isPasswordValid) {
          // Increment failed login attempts
          await prisma.user.update({
            where: { id: user.id },
            data: { failed_logins: { increment: 1 } },
          });
          throw new Error('Invalid password');
        }

        // Check if email is verified
        if (user.status === 'unverified') {
          throw new Error('Email not verified');
        }

        // Reset failed login attempts and update last login info
        const currentTimestamp = Math.floor(Date.now() / 1000);
        await prisma.user.update({
          where: { id: user.id },
          data: {
            failed_logins: 0,
            last_ip: req?.headers?.['x-forwarded-for'] || req?.headers?.['x-real-ip'] || '',
            updated_at: currentTimestamp,
          },
        });

        // Determine user type based on profiles and admin_type
        let userType = 'student'; // default
        if (user.adminType) {
          userType = 'admin';
        } else if (user.tutorProfile) {
          userType = 'tutor';
        } else if (user.parentId === null && user.birthday) {
          // Check if user has children to determine if parent
          const hasChildren = await prisma.user.count({
            where: { parentId: user.id },
          });
          if (hasChildren > 0) {
            userType = 'parent';
          }
        }

        return {
          id: user.id.toString(),
          email: user.email,
          username: user.username,
          name: user.name,
          status: user.status,
          domain: user.domain,
          clubId: user.clubId,
          adminType: user.adminType,
          unredeemed_hours: user.unredeemed_hours,
          total_hours: user.total_hours,
          birthday: user.birthday,
          userType,
        };
      },
    }),
  ],
  session: {
    strategy: 'jwt',
    maxAge: 60 * 60 * 24 * 30, // 30 days
  },
  pages: {
    signIn: '/login',
    signOut: '/logout',
    error: '/auth/error',
  },
  callbacks: {
    async jwt({ token, user }) {
      if (user) {
        token.id = user.id;
        token.email = user.email;
        token.username = user.username;
        token.name = user.name;
        token.status = user.status;
        token.domain = user.domain;
        token.clubId = user.clubId;
        token.adminType = user.adminType;
        token.unredeemed_hours = user.unredeemed_hours;
        token.total_hours = user.total_hours;
        token.birthday = user.birthday;
        token.userType = user.userType;
      }
      return token;
    },
    async session({ session, token }) {
      if (session.user) {
        session.user.id = token.id as string;
        session.user.email = token.email as string;
        session.user.username = token.username as string;
        session.user.name = token.name as string;
        session.user.status = token.status as string;
        session.user.domain = token.domain as string;
        session.user.clubId = token.clubId as number;
        session.user.adminType = token.adminType as string | null;
        session.user.unredeemed_hours = token.unredeemed_hours as number;
        session.user.total_hours = token.total_hours as number;
        session.user.birthday = token.birthday as number;
        session.user.userType = token.userType as string;
      }
      return session;
    },
  },
  secret: process.env.NEXTAUTH_SECRET,
};

export { authOptions };