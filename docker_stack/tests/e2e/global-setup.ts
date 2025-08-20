import { execSync } from 'child_process'

export default async function globalSetup() {
  console.log('Starting global E2E setup...')
  
  // Start the Next.js server
  console.log('Starting Next.js server...')
  const server = require('child_process').spawn('npm', ['run', 'dev'], {
    env: { ...process.env, NODE_ENV: 'test' },
    detached: false
  })
  
  // Store server process ID for cleanup
  process.env.TEST_SERVER_PID = server.pid.toString()
  
  // Wait for server to be ready
  await waitForServer()
  
  console.log('E2E setup complete!')
}

async function waitForServer(maxRetries = 60, delay = 1000) {
  for (let i = 0; i < maxRetries; i++) {
    try {
      const response = await fetch('http://localhost:3000')
      if (response.status === 200) {
        console.log('Server is ready!')
        return
      }
    } catch (error) {
      // Server not ready yet
    }
    
    process.stdout.write('.')
    await new Promise(resolve => setTimeout(resolve, delay))
  }
  
  throw new Error('Server failed to start within timeout period')
}