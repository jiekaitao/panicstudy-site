# Testing Guide for PanicStudy Next.js Application

This guide covers the comprehensive testing strategy for the PanicStudy platform, including unit tests, integration tests, and end-to-end tests.

## Table of Contents

1. [Testing Stack](#testing-stack)
2. [Running Tests](#running-tests)
3. [Test Structure](#test-structure)
4. [Writing Tests](#writing-tests)
5. [Test Coverage](#test-coverage)
6. [CI/CD Integration](#cicd-integration)

## Testing Stack

- **Jest**: Main testing framework
- **Testing Library**: React component testing
- **Playwright**: E2E testing (optional)
- **ts-jest**: TypeScript support
- **Prisma Test Client**: Database testing

## Running Tests

### Unit Tests

```bash
# Run all unit tests
npm test

# Run tests in watch mode
npm run test:watch

# Run tests with coverage
npm run test:coverage

# Run specific test file
npm test auth.test.ts

# Run tests matching pattern
npm test -- --testNamePattern="login"
```

### E2E Tests

```bash
# Run all E2E tests
npm run test:e2e

# Run specific E2E test
npm run test:e2e user-flow.test.ts
```

### Database Setup for Tests

Tests use a separate test database. Configure it in your `.env.test`:

```env
DATABASE_URL="postgresql://ps_user:password@localhost:5432/panicstudy_test"
DATABASE_TEST_URL="postgresql://ps_user:password@localhost:5432/panicstudy_test"
```

Create the test database:

```bash
createdb panicstudy_test
npx prisma db push --force-reset
```

## Test Structure

```
tests/
├── unit/               # Unit tests
│   ├── auth.test.ts
│   ├── registration.test.ts
│   └── tutoring.test.ts
├── api/               # API route tests
│   └── routes.test.ts
├── e2e/               # End-to-end tests
│   ├── user-flow.test.ts
│   ├── tutor-flow.test.ts
│   └── session-flow.test.ts
└── utils/             # Test utilities
    ├── db.ts          # Database helpers
    └── auth.ts        # Auth mocking
```

## Writing Tests

### Unit Test Example

```typescript
import { describe, it, expect } from '@jest/globals'
import { validateEmailDomain } from '@/lib/registration/domain-validator'

describe('Email Domain Validation', () => {
  it('should accept school email domains', async () => {
    const result = await validateEmailDomain('student@school.edu')
    expect(result.isValid).toBe(true)
    expect(result.school).toBeTruthy()
  })

  it('should reject personal email domains', async () => {
    const result = await validateEmailDomain('user@gmail.com')
    expect(result.isValid).toBe(false)
    expect(result.error).toContain('school email')
  })
})
```

### API Test Example

```typescript
describe('POST /api/register', () => {
  it('should create new user account', async () => {
    const response = await fetch('http://localhost:3000/api/register', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        email: 'newuser@school.edu',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'Test',
        lastName: 'User',
        grade: 11,
        userType: 'tutee',
        recaptchaToken: 'test-token'
      })
    })

    expect(response.status).toBe(201)
    const data = await response.json()
    expect(data.success).toBe(true)
    expect(data.user.email).toBe('newuser@school.edu')
  })
})
```

### Component Test Example

```typescript
import { render, screen, fireEvent } from '@testing-library/react'
import LoginForm from '@/components/auth/LoginForm'

describe('LoginForm', () => {
  it('should submit with valid credentials', async () => {
    const onSubmit = jest.fn()
    render(<LoginForm onSubmit={onSubmit} />)

    fireEvent.change(screen.getByLabelText('Email'), {
      target: { value: 'test@school.edu' }
    })
    fireEvent.change(screen.getByLabelText('Password'), {
      target: { value: 'Password123!' }
    })
    fireEvent.click(screen.getByText('Login'))

    await waitFor(() => {
      expect(onSubmit).toHaveBeenCalledWith({
        email: 'test@school.edu',
        password: 'Password123!'
      })
    })
  })
})
```

### E2E Test Example

```typescript
describe('Complete Tutoring Session', () => {
  it('should complete full session lifecycle', async () => {
    // Step 1: Tutor creates session
    const sessionResponse = await createSession(tutorAuth, {
      subject: 'Mathematics',
      date: tomorrow,
      time: '15:00'
    })
    
    // Step 2: Student reserves session
    await reserveSession(studentAuth, sessionResponse.sessionId)
    
    // Step 3: Both join session
    await joinSession(tutorAuth, sessionResponse.sessionId)
    await joinSession(studentAuth, sessionResponse.sessionId)
    
    // Step 4: Complete session
    await completeSession(tutorAuth, sessionResponse.sessionId, {
      comprehension: 4,
      notes: 'Good progress'
    })
    
    // Step 5: Student provides feedback
    await submitFeedback(studentAuth, sessionResponse.sessionId, {
      rating: 5,
      comment: 'Excellent tutor!'
    })
    
    // Verify session completed
    const session = await getSession(sessionResponse.sessionId)
    expect(session.status).toBe('completed')
    expect(session.rating).toBe(5)
  })
})
```

## Test Utilities

### Database Helpers

```typescript
// tests/utils/db.ts
import { PrismaClient } from '@prisma/client'

export const prismaTest = new PrismaClient({
  datasources: {
    db: {
      url: process.env.DATABASE_TEST_URL
    }
  }
})

export async function setupTestDatabase() {
  // Reset database
  await prismaTest.$executeRawUnsafe('TRUNCATE TABLE users CASCADE')
  
  // Seed test data
  return await seedTestData()
}

export async function cleanTables(tables: string[]) {
  for (const table of tables) {
    await prismaTest.$executeRawUnsafe(`TRUNCATE TABLE "${table}" CASCADE`)
  }
}
```

### Authentication Helpers

```typescript
// tests/utils/auth.ts
export async function createAuthHeaders(userType: string): Promise<string> {
  const credentials = getTestCredentials(userType)
  
  const response = await fetch('http://localhost:3000/api/auth/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(credentials)
  })
  
  return response.headers.get('set-cookie') || ''
}

export function mockAuth(userId: number, userType: string) {
  return {
    user: {
      id: userId,
      email: `${userType}@test.com`,
      user_type: userType
    },
    expires: new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString()
  }
}
```

## Test Coverage

### Running Coverage Reports

```bash
# Generate coverage report
npm run test:coverage

# View HTML report
open coverage/lcov-report/index.html
```

### Coverage Thresholds

Configure in `jest.config.js`:

```javascript
coverageThreshold: {
  global: {
    branches: 70,
    functions: 70,
    lines: 70,
    statements: 70
  }
}
```

### Key Areas to Test

1. **Authentication**
   - Login/logout flows
   - Password security
   - Session management
   - Role-based access

2. **Registration**
   - Email validation
   - Username generation
   - Parent registration
   - Email verification

3. **Tutoring System**
   - Session creation/cancellation
   - Enrollment/qualification
   - Availability management
   - Hour logging

4. **Communication**
   - Chat functionality
   - Email notifications
   - Real-time updates

5. **Data Integrity**
   - Foreign key constraints
   - Transaction handling
   - Concurrent operations

## Best Practices

### 1. Test Isolation

Each test should be independent:

```typescript
beforeEach(async () => {
  await cleanTables(['users', 'sessions'])
})

afterEach(async () => {
  jest.clearAllMocks()
})
```

### 2. Use Descriptive Names

```typescript
describe('User Registration', () => {
  describe('when email domain is not whitelisted', () => {
    it('should return validation error with helpful message', () => {
      // Test implementation
    })
  })
})
```

### 3. Test Edge Cases

```typescript
it('should handle session cancellation less than 24 hours before start', async () => {
  // Test last-minute cancellation policy
})

it('should prevent double-booking for individual sessions', async () => {
  // Test concurrent reservation attempts
})
```

### 4. Mock External Services

```typescript
jest.mock('@sendgrid/mail', () => ({
  setApiKey: jest.fn(),
  send: jest.fn().mockResolvedValue([{ statusCode: 202 }])
}))
```

### 5. Use Test Data Builders

```typescript
function createTestUser(overrides = {}) {
  return {
    email: 'test@school.edu',
    password: 'TestPass123!',
    firstName: 'Test',
    lastName: 'User',
    grade: 11,
    userType: 'tutee',
    ...overrides
  }
}
```

## CI/CD Integration

### GitHub Actions Example

```yaml
name: Tests

on:
  push:
    branches: [ main, develop ]
  pull_request:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    
    services:
      postgres:
        image: postgres:15
        env:
          POSTGRES_PASSWORD: password
          POSTGRES_DB: panicstudy_test
        options: >-
          --health-cmd pg_isready
          --health-interval 10s
          --health-timeout 5s
          --health-retries 5

    steps:
    - uses: actions/checkout@v3
    
    - name: Setup Node.js
      uses: actions/setup-node@v3
      with:
        node-version: '18'
        cache: 'npm'
    
    - name: Install dependencies
      run: npm ci
    
    - name: Setup test database
      run: |
        npx prisma generate
        npx prisma db push
      env:
        DATABASE_URL: postgresql://postgres:password@localhost:5432/panicstudy_test
    
    - name: Run unit tests
      run: npm run test:unit
    
    - name: Run API tests
      run: npm test -- tests/api
    
    - name: Generate coverage report
      run: npm run test:coverage
    
    - name: Upload coverage
      uses: codecov/codecov-action@v3
      with:
        file: ./coverage/lcov.info
```

## Debugging Tests

### Running Single Test

```bash
# Run specific test
npm test -- --testNamePattern="should create new user"

# Run with debugging
node --inspect-brk node_modules/.bin/jest --runInBand
```

### Viewing Database State

```typescript
// Add console logs to debug database state
console.log(await prismaTest.user.findMany())

// Use Prisma Studio for test database
DATABASE_URL=$DATABASE_TEST_URL npx prisma studio
```

### Common Issues

1. **Test Timeouts**
   ```typescript
   jest.setTimeout(10000) // Increase timeout for slow operations
   ```

2. **Database Connection Errors**
   ```typescript
   beforeAll(async () => {
     await prismaTest.$connect()
   })
   
   afterAll(async () => {
     await prismaTest.$disconnect()
   })
   ```

3. **Async Test Failures**
   ```typescript
   // Always await async operations
   await expect(asyncFunction()).resolves.toBe(expected)
   await expect(asyncFunction()).rejects.toThrow('error')
   ```

## Performance Testing

### Load Testing Sessions

```typescript
describe('Session Performance', () => {
  it('should handle 50 concurrent session reservations', async () => {
    const promises = []
    
    for (let i = 0; i < 50; i++) {
      promises.push(
        reserveSession(createUser(i), sessionId)
      )
    }
    
    const results = await Promise.allSettled(promises)
    const successful = results.filter(r => r.status === 'fulfilled')
    
    expect(successful.length).toBe(1) // Only one should succeed for individual session
  })
})
```

### Database Query Performance

```typescript
it('should load user dashboard in under 200ms', async () => {
  const start = Date.now()
  
  const dashboardData = await getDashboardData(userId)
  
  const duration = Date.now() - start
  expect(duration).toBeLessThan(200)
})
```

## Next Steps

1. Set up continuous integration
2. Add visual regression tests
3. Implement performance benchmarks
4. Create test data factories
5. Add mutation testing
6. Set up test reporting dashboard