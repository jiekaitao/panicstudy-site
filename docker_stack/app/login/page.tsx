'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import { useAuth } from '@/hooks/useAuth';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import ReCAPTCHA from 'react-google-recaptcha';

const loginSchema = z.object({
  email: z.string().email('Invalid email address'),
  password: z.string().min(1, 'Password is required'),
});

type LoginFormData = z.infer<typeof loginSchema>;

export default function LoginPage() {
  const router = useRouter();
  const { login } = useAuth();
  const [error, setError] = useState<string | null>(null);
  const [loading, setLoading] = useState(false);
  const [showCaptcha, setShowCaptcha] = useState(false);
  const [recaptchaToken, setRecaptchaToken] = useState<string | null>(null);
  const [recaptchaV2Token, setRecaptchaV2Token] = useState<string | null>(null);

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<LoginFormData>({
    resolver: zodResolver(loginSchema),
  });

  const onSubmit = async (data: LoginFormData) => {
    setError(null);
    setLoading(true);

    try {
      // Get reCAPTCHA v3 token (background check)
      const token = await new Promise<string>((resolve) => {
        if (window.grecaptcha && window.grecaptcha.ready) {
          window.grecaptcha.ready(() => {
            window.grecaptcha
              .execute(process.env.NEXT_PUBLIC_RECAPTCHA_V3_SITE_KEY!, {
                action: 'login',
              })
              .then(resolve);
          });
        } else {
          resolve('');
        }
      });

      await login({
        email: data.email,
        password: data.password,
        recaptchaToken: token || undefined,
        recaptchaV2Token: recaptchaV2Token || undefined,
      });

      // Redirect handled by login function
    } catch (err: any) {
      if (err.message === 'CAPTCHA_REQUIRED') {
        setShowCaptcha(true);
        setError('Please complete the CAPTCHA verification');
      } else if (err.message === 'Account locked') {
        setError('Your account has been locked due to multiple failed login attempts. Please reset your password.');
      } else if (err.message === 'Email not verified') {
        setError('Please verify your email address before logging in.');
      } else if (err.message === 'Parental consent required') {
        setError('Parental consent is required for users under 13.');
      } else {
        setError(err.message || 'Invalid email or password');
      }
    } finally {
      setLoading(false);
    }
  };

  const handleCaptchaChange = (token: string | null) => {
    setRecaptchaV2Token(token);
    if (token) {
      // Clear the error and allow resubmission
      setError(null);
    }
  };

  return (
    <div className="container mt-5">
      <div className="row justify-content-center">
        <div className="col-md-6 col-lg-5">
          <div className="card shadow">
            <div className="card-body p-5">
              <h2 className="text-center mb-4">Login to PanicStudy</h2>
              
              {error && (
                <div className="alert alert-danger" role="alert">
                  {error}
                </div>
              )}

              <form onSubmit={handleSubmit(onSubmit)}>
                <div className="mb-3">
                  <label htmlFor="email" className="form-label">
                    Email Address
                  </label>
                  <input
                    {...register('email')}
                    type="email"
                    className={`form-control ${errors.email ? 'is-invalid' : ''}`}
                    id="email"
                    placeholder="Enter your email"
                    disabled={loading}
                  />
                  {errors.email && (
                    <div className="invalid-feedback">{errors.email.message}</div>
                  )}
                </div>

                <div className="mb-3">
                  <label htmlFor="password" className="form-label">
                    Password
                  </label>
                  <input
                    {...register('password')}
                    type="password"
                    className={`form-control ${errors.password ? 'is-invalid' : ''}`}
                    id="password"
                    placeholder="Enter your password"
                    disabled={loading}
                  />
                  {errors.password && (
                    <div className="invalid-feedback">{errors.password.message}</div>
                  )}
                </div>

                {showCaptcha && (
                  <div className="mb-3">
                    <ReCAPTCHA
                      sitekey={process.env.NEXT_PUBLIC_RECAPTCHA_SITE_KEY!}
                      onChange={handleCaptchaChange}
                    />
                  </div>
                )}

                <div className="d-grid">
                  <button
                    type="submit"
                    className="btn btn-primary"
                    disabled={loading || (showCaptcha && !recaptchaV2Token)}
                  >
                    {loading ? 'Logging in...' : 'Login'}
                  </button>
                </div>

                <div className="mt-3 text-center">
                  <p className="mb-1">
                    <a href="/reset-password" className="text-decoration-none">
                      Forgot your password?
                    </a>
                  </p>
                  <p>
                    Don't have an account?{' '}
                    <a href="/register" className="text-decoration-none">
                      Sign up
                    </a>
                  </p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

// Add type declaration for grecaptcha
declare global {
  interface Window {
    grecaptcha: {
      ready: (callback: () => void) => void;
      execute: (siteKey: string, options: { action: string }) => Promise<string>;
    };
  }
}