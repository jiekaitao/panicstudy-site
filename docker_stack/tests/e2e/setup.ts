import { prismaTest, setupTestDatabase } from '../utils/db'

// E2E test setup
beforeAll(async () => {
  console.log('Setting up E2E test environment...')
  
  // Ensure test database is ready
  await setupTestDatabase()
  
  // Wait for server to be ready
  await waitForServer()
})

afterAll(async () => {
  await prismaTest.$disconnect()
})

// Helper to wait for server to be ready
async function waitForServer(maxRetries = 30, delay = 1000) {
  for (let i = 0; i < maxRetries; i++) {
    try {
      const response = await fetch('http://localhost:3000/api/auth/verify-status')
      if (response.status === 200 || response.status === 401) {
        console.log('Server is ready!')
        return
      }
    } catch (error) {
      // Server not ready yet
    }
    
    await new Promise(resolve => setTimeout(resolve, delay))
  }
  
  throw new Error('Server failed to start within timeout period')
}