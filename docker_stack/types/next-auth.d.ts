import { DefaultSession, DefaultUser } from 'next-auth';

declare module 'next-auth' {
  interface User extends DefaultUser {
    username: string;
    status: string;
    domain: string;
    clubId: number | null;
    adminType: string | null;
    unredeemed_hours: number;
    total_hours: number;
    birthday: number;
    userType: string;
  }

  interface Session {
    user: {
      id: string;
      email: string;
      username: string;
      name: string;
      status: string;
      domain: string;
      clubId: number | null;
      adminType: string | null;
      unredeemed_hours: number;
      total_hours: number;
      birthday: number;
      userType: string;
    } & DefaultSession['user'];
  }
}

declare module 'next-auth/jwt' {
  interface JWT {
    id: string;
    email: string;
    username: string;
    name: string;
    status: string;
    domain: string;
    clubId: number | null;
    adminType: string | null;
    unredeemed_hours: number;
    total_hours: number;
    birthday: number;
    userType: string;
  }
}