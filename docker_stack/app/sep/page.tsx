'use client'

import { useEffect } from 'react'
import { useRouter } from 'next/navigation'

export default function SEPPage() {
  const router = useRouter()

  useEffect(() => {
    // Redirect to tutoring page
    router.replace('/tutoring')
  }, [router])

  return null
}