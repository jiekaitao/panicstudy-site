export default async function globalTeardown() {
  console.log('Starting global E2E teardown...')
  
  // Kill the test server
  const serverPid = process.env.TEST_SERVER_PID
  if (serverPid) {
    try {
      process.kill(parseInt(serverPid))
      console.log('Test server stopped')
    } catch (error) {
      console.warn('Failed to stop test server:', error)
    }
  }
  
  console.log('E2E teardown complete!')
}