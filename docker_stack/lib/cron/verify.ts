import crypto from 'crypto';

/**
 * Verify that a request is from our authorized cron service
 */
export function verifySignature(signature: string | null): boolean {
  if (!signature) {
    console.error('No cron signature provided');
    return false;
  }

  // In development, allow any signature for testing
  if (process.env.NODE_ENV === 'development' && process.env.SKIP_CRON_AUTH === 'true') {
    return true;
  }

  // In production, verify against known signatures or use a proper auth mechanism
  // This is a simplified example - in production you'd want something more robust
  const secret = process.env.CRON_SECRET || 'default-secret';
  
  // For Vercel Cron, you would verify the CRON_SECRET environment variable
  if (process.env.VERCEL) {
    return signature === process.env.CRON_SECRET;
  }

  // For other platforms, implement appropriate verification
  // This is just a basic example
  const expectedPrefix = crypto.createHash('sha256')
    .update(secret)
    .digest('hex')
    .substring(0, 16);

  return signature.startsWith(expectedPrefix);
}

/**
 * Middleware to protect cron endpoints
 */
export function cronAuth(handler: Function) {
  return async (req: Request, ...args: any[]) => {
    const signature = req.headers.get('x-cron-signature');
    
    if (!verifySignature(signature)) {
      return new Response(JSON.stringify({ error: 'Unauthorized' }), {
        status: 401,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    return handler(req, ...args);
  };
}