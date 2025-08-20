import { prisma } from '@/lib/prisma';

/**
 * Generate a unique username from an email address
 * Format: john.doe@school.edu → john.doe#1234
 */
export async function generateUsername(email: string): Promise<string> {
  // Extract the part before @ from email
  const emailPrefix = email.split('@')[0];
  
  // Generate a random 4-digit number
  const randomId = Math.floor(Math.random() * (9999 - 1231 + 1)) + 1231;
  
  // Create the username
  let username = `${emailPrefix}#${randomId}`;
  
  // Check if username already exists
  const existingUser = await prisma.user.findUnique({
    where: { username }
  });
  
  // If username exists, recursively generate a new one
  if (existingUser) {
    return generateUsername(email);
  }
  
  return username;
}