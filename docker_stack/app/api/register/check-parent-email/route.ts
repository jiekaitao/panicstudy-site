import { NextResponse } from 'next/server';
import { cookies } from 'next/headers';

export async function GET() {
  try {
    const cookieStore = cookies();
    const hasParentEmail = cookieStore.has('parent_email_stored');
    
    // Clear the cookie after reading
    if (hasParentEmail) {
      cookieStore.delete('parent_email_stored');
    }
    
    return NextResponse.json({ hasParentEmail });
  } catch (error) {
    console.error('Check parent email error:', error);
    return NextResponse.json({ hasParentEmail: false });
  }
}