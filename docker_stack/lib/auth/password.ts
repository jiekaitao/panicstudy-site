import bcrypt from 'bcryptjs';

/**
 * Replicates PHP's custom salt-based password transformation
 * This matches the logic in /imports/saltPassword.php
 */
export function saltPassword(password: string, createdAt: number): string {
  // Get the last digit of the created_at timestamp
  const createdAtShortened = createdAt.toString().slice(-1);
  
  // Create salts array matching PHP's SALT_1 through SALT_26
  const salts: Record<number, string> = {
    1: process.env.SALT_1 || '341',
    2: process.env.SALT_2 || '07f',
    3: process.env.SALT_3 || 'o4M',
    4: process.env.SALT_4 || 'o4N',
    5: process.env.SALT_5 || '7@K',
    6: process.env.SALT_6 || 'yR!',
    7: process.env.SALT_7 || 'I&9',
    8: process.env.SALT_8 || '1!3',
    9: process.env.SALT_9 || '41!',
    10: process.env.SALT_10 || '!16',
    11: process.env.SALT_11 || '27&',
    12: process.env.SALT_12 || '407',
    13: process.env.SALT_13 || '1@T',
    14: process.env.SALT_14 || 'b&1',
    15: process.env.SALT_15 || '1!4',
    16: process.env.SALT_16 || '&2j',
    17: process.env.SALT_17 || 'eN8',
    18: process.env.SALT_18 || '#89',
    19: process.env.SALT_19 || 'kV4',
    20: process.env.SALT_20 || 'tL5',
    21: process.env.SALT_21 || 's1R',
    22: process.env.SALT_22 || '71(',
    23: process.env.SALT_23 || '7B$',
    24: process.env.SALT_24 || 'u46',
    25: process.env.SALT_25 || '&9A',
    26: process.env.SALT_26 || '3u1',
  };
  
  // Replace each letter a-z with corresponding salt value
  let saltedPassword = password;
  let i = 1;
  for (let charCode = 97; charCode <= 122; charCode++) { // 'a' = 97, 'z' = 122
    const letter = String.fromCharCode(charCode);
    saltedPassword = saltedPassword.replace(new RegExp(letter, 'g'), salts[i]);
    i++;
  }
  
  // Prepend the last digit of created_at timestamp
  return createdAtShortened + saltedPassword;
}

/**
 * Verify a password against the stored hash
 * Uses PHP's password_verify compatible method
 */
export async function verifyPassword(
  inputPassword: string, 
  hashedPassword: string, 
  createdAt: number
): Promise<boolean> {
  const saltedPassword = saltPassword(inputPassword, createdAt);
  return bcrypt.compare(saltedPassword, hashedPassword);
}

/**
 * Hash a password for storage
 * Uses bcrypt like PHP's password_hash
 */
export async function hashPassword(
  password: string, 
  createdAt: number
): Promise<string> {
  const saltedPassword = saltPassword(password, createdAt);
  return bcrypt.hash(saltedPassword, 10);
}

/**
 * Check if an account is locked due to failed login attempts
 */
export function isAccountLocked(failedLogins: number): boolean {
  return failedLogins >= 5;
}

/**
 * Check if a user needs parental consent based on age
 * User must be 13 or older, or have parental consent
 */
export function needsParentalConsent(birthday: number, purgeDate: number | null): boolean {
  const ageInSeconds = Date.now() / 1000 - birthday;
  const thirteenYearsInSeconds = 409968000; // 13 years in seconds
  
  return ageInSeconds < thirteenYearsInSeconds && purgeDate !== null;
}

/**
 * Format user's IP address for logging
 */
export function getUserIP(request: Request): string {
  // Check Cloudflare headers first
  const cfConnectingIP = request.headers.get('CF-Connecting-IP');
  if (cfConnectingIP) return cfConnectingIP;
  
  // Check other common headers
  const xForwardedFor = request.headers.get('X-Forwarded-For');
  if (xForwardedFor) {
    // X-Forwarded-For can contain multiple IPs, take the first one
    return xForwardedFor.split(',')[0].trim();
  }
  
  const xRealIP = request.headers.get('X-Real-IP');
  if (xRealIP) return xRealIP;
  
  // Default to remote address (this might not work in all environments)
  return '0.0.0.0';
}