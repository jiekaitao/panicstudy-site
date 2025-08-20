'use client'

import { useState, useEffect } from 'react'
import { useRouter } from 'next/navigation'
import Layout from '@/components/layout/Layout'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Alert, AlertDescription } from '@/components/ui/alert'
import { CheckCircle, AlertCircle, Clock, Users, BookOpen, MessageSquare } from 'lucide-react'

interface TutorStatus {
  status: 'standby' | 'enlisted' | 'tutoring' | null
  passedQuiz: boolean
}

interface TuteeStatus {
  status: 'STANDBY' | 'SAT.waiting' | 'SAT.active' | null
}

interface ClubSettings {
  sepSatEnabled: boolean
  clubName: string
  clubId: number
}

export default function SEPSATPage() {
  const router = useRouter()
  const [loading, setLoading] = useState(true)
  const [tutorStatus, setTutorStatus] = useState<TutorStatus>({ status: null, passedQuiz: false })
  const [tuteeStatus, setTuteeStatus] = useState<TuteeStatus>({ status: null })
  const [clubSettings, setClubSettings] = useState<ClubSettings>({
    sepSatEnabled: true,
    clubName: '',
    clubId: 0
  })
  const [canTutor, setCanTutor] = useState(false)

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const [tutorRes, tuteeRes, clubRes, accessRes] = await Promise.all([
        fetch('/api/sep?endpoint=tutor-status'),
        fetch('/api/sep?endpoint=tutee-status'),
        fetch('/api/sep?endpoint=club-settings'),
        fetch('/api/sep?endpoint=tutor-access')
      ])

      if (tutorRes.ok) {
        const data = await tutorRes.json()
        setTutorStatus(data)
      }

      if (tuteeRes.ok) {
        const data = await tuteeRes.json()
        setTuteeStatus(data)
      }

      if (clubRes.ok) {
        const data = await clubRes.json()
        setClubSettings(data)
      }

      if (accessRes.ok) {
        const data = await accessRes.json()
        setCanTutor(data.canTutor)
      }
    } catch (error) {
      console.error('Error fetching data:', error)
    } finally {
      setLoading(false)
    }
  }

  const getStatusColor = (status: string | null) => {
    switch (status) {
      case 'STANDBY':
      case 'standby':
        return 'bg-red-500'
      case 'SAT.waiting':
      case 'enlisted':
        return 'bg-green-500'
      case 'SAT.active':
      case 'tutoring':
        return 'bg-purple-500'
      default:
        return 'bg-gray-500'
    }
  }

  const getStatusText = (status: string | null, type: 'tutor' | 'tutee') => {
    if (!status) return 'Not enrolled'
    
    if (type === 'tutee') {
      switch (status) {
        case 'STANDBY':
          return 'On Standby'
        case 'SAT.waiting':
          return 'Waiting for Match'
        case 'SAT.active':
          return 'Actively Being Tutored'
        default:
          return status
      }
    } else {
      switch (status) {
        case 'standby':
          return 'On Standby'
        case 'enlisted':
          return 'Enlisted for Tutoring'
        case 'tutoring':
          return 'Actively Tutoring'
        default:
          return status
      }
    }
  }

  if (loading) {
    return (
      <Layout>
        <div className="flex items-center justify-center min-h-screen">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        </div>
      </Layout>
    )
  }

  return (
    <Layout>
      <div className="container mx-auto px-4 py-8">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-3xl font-bold mb-2">Group SAT Peer Tutoring</h1>
          <div className="text-gray-600">
            <span className="hover:text-blue-600 cursor-pointer" onClick={() => router.push('/portal')}>
              Portal
            </span>
            <span className="mx-2">/</span>
            <span className="font-semibold">Group SAT® Peer Tutoring</span>
          </div>
        </div>

        {/* Disabled Alert */}
        {!clubSettings.sepSatEnabled && (
          <Alert className="mb-8 border-red-200 bg-red-50">
            <AlertCircle className="h-4 w-4 text-red-600" />
            <AlertDescription className="text-red-800">
              <strong>Important!</strong> Your school has temporarily disabled SAT tutoring. 
              Please contact your admins for more information.
            </AlertDescription>
          </Alert>
        )}

        {/* Main Cards */}
        <div className="grid md:grid-cols-2 gap-6 mb-12">
          {/* Get SAT Tutoring Card */}
          <Card className={`relative overflow-hidden transition-all duration-300 hover:shadow-lg ${!clubSettings.sepSatEnabled ? 'opacity-50 pointer-events-none' : ''}`}>
            <div className="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500 to-blue-600 rounded-bl-full opacity-10"></div>
            <CardHeader>
              <CardTitle className="flex items-center gap-2">
                <BookOpen className="h-5 w-5" />
                Get SAT® Tutoring
              </CardTitle>
              <CardDescription>Join group tutoring sessions to improve your SAT scores</CardDescription>
            </CardHeader>
            <CardContent>
              <div className="space-y-4">
                <div className="flex items-center gap-2">
                  <div className={`w-3 h-3 rounded-full ${getStatusColor(tuteeStatus.status)}`}></div>
                  <span className="text-sm font-medium">
                    Status: {getStatusText(tuteeStatus.status, 'tutee')}
                  </span>
                </div>
                <Button 
                  className="w-full"
                  variant={tuteeStatus.status ? "default" : "outline"}
                  onClick={() => router.push('/c/tutee/manage_tutee_sat')}
                >
                  {tuteeStatus.status ? 'Manage Settings' : 'Get Started'}
                </Button>
              </div>
            </CardContent>
          </Card>

          {/* Become/Manage SAT Tutor Card */}
          {canTutor ? (
            <Card className={`relative overflow-hidden transition-all duration-300 hover:shadow-lg ${!clubSettings.sepSatEnabled ? 'opacity-50 pointer-events-none' : ''}`}>
              <div className="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500 to-purple-600 rounded-bl-full opacity-10"></div>
              <CardHeader>
                <CardTitle className="flex items-center gap-2">
                  <Users className="h-5 w-5" />
                  {tutorStatus.passedQuiz ? 'SAT Tutor Dashboard' : 'Become an SAT Tutor'}
                </CardTitle>
                <CardDescription>
                  {tutorStatus.passedQuiz 
                    ? 'Manage your tutoring status and sessions' 
                    : 'Complete training to become a peer tutor'}
                </CardDescription>
              </CardHeader>
              <CardContent>
                <div className="space-y-4">
                  {tutorStatus.passedQuiz && (
                    <div className="flex items-center gap-2">
                      <div className={`w-3 h-3 rounded-full ${getStatusColor(tutorStatus.status)}`}></div>
                      <span className="text-sm font-medium">
                        Status: {getStatusText(tutorStatus.status, 'tutor')}
                      </span>
                    </div>
                  )}
                  <div className="space-y-2">
                    {tutorStatus.passedQuiz ? (
                      <>
                        <Button 
                          className="w-full"
                          onClick={() => router.push('/c/tutor/manage_tutor_sat')}
                        >
                          Manage Settings
                        </Button>
                        <Button 
                          className="w-full"
                          variant="outline"
                          onClick={() => router.push('/c/tutor/start')}
                        >
                          Review Training
                        </Button>
                      </>
                    ) : (
                      <Button 
                        className="w-full"
                        onClick={() => router.push('/c/tutor/start')}
                      >
                        Start Training
                      </Button>
                    )}
                  </div>
                </div>
              </CardContent>
            </Card>
          ) : (
            <Card className="relative overflow-hidden">
              <CardHeader>
                <CardTitle className="flex items-center gap-2">
                  <AlertCircle className="h-5 w-5" />
                  Tutoring Access Limited
                </CardTitle>
              </CardHeader>
              <CardContent>
                <p className="text-sm text-gray-600">
                  At the moment, your club admins have limited tutoring abilities to a list of students. 
                  Please contact your club admins to learn more.
                </p>
              </CardContent>
            </Card>
          )}
        </div>

        {/* Info Section */}
        <div className="grid md:grid-cols-2 gap-8 items-center">
          <div className="order-2 md:order-1">
            <h2 className="text-2xl font-bold mb-4">Group SAT Peer Tutoring</h2>
            <p className="text-gray-600 mb-6">
              Become a peer tutor to get community service hours signed by your school.
            </p>
            <ul className="space-y-3">
              <li className="flex items-start gap-2">
                <CheckCircle className="h-5 w-5 text-green-500 mt-0.5 flex-shrink-0" />
                <span>Work through hard <strong>SAT® Grammar/Math</strong> (Calc | No Calc) problems with your tutor(s)!</span>
              </li>
              <li className="flex items-start gap-2">
                <Clock className="h-5 w-5 text-blue-500 mt-0.5 flex-shrink-0" />
                <span><strong>Flexible scheduling</strong> for both tutors and tutees. Use our on-site chatrooms to arrange a good time.</span>
              </li>
              <li className="flex items-start gap-2">
                <Users className="h-5 w-5 text-purple-500 mt-0.5 flex-shrink-0" />
                <span>To ensure the session quality, we use a <strong>matching algorithm</strong> to balance tutors and tutees.</span>
              </li>
              <li className="flex items-start gap-2">
                <MessageSquare className="h-5 w-5 text-orange-500 mt-0.5 flex-shrink-0" />
                <span>
                  Tutors edit and go over past-missed questions stored in your{' '}
                  <strong>
                    <a href="/c/psp" className="text-blue-600 hover:underline">
                      personal study plan
                    </a>
                  </strong>
                </span>
              </li>
            </ul>
          </div>
          <div className="order-1 md:order-2">
            <div className="bg-gray-100 rounded-lg p-8 flex items-center justify-center">
              <div className="text-center">
                <BookOpen className="h-24 w-24 text-blue-500 mx-auto mb-4" />
                <p className="text-gray-600">SAT Tutoring Illustration</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Layout>
  )
}