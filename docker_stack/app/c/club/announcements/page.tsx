'use client'

import { useState, useEffect } from 'react'
import { useRouter } from 'next/navigation'
import Layout from '@/components/layout/Layout'
import { Announcement } from '../components/Announcement'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Textarea } from '@/components/ui/textarea'
import { Alert, AlertDescription } from '@/components/ui/alert'
import { Megaphone, Plus, Calendar, User } from 'lucide-react'

interface AnnouncementType {
  id: string
  title: string
  content: string
  authorId: number
  authorName: string
  createdAt: Date
  priority: 'normal' | 'high' | 'urgent'
  pinned: boolean
}

interface ClubInfo {
  clubId: number
  clubName: string
  isAdmin: boolean
}

export default function ClubAnnouncementsPage() {
  const router = useRouter()
  const [loading, setLoading] = useState(true)
  const [announcements, setAnnouncements] = useState<AnnouncementType[]>([])
  const [clubInfo, setClubInfo] = useState<ClubInfo | null>(null)
  const [showCreateForm, setShowCreateForm] = useState(false)
  const [newAnnouncement, setNewAnnouncement] = useState({
    title: '',
    content: '',
    priority: 'normal' as 'normal' | 'high' | 'urgent'
  })
  const [submitting, setSubmitting] = useState(false)

  useEffect(() => {
    fetchData()
  }, [])

  const fetchData = async () => {
    try {
      const [announcementsRes, clubRes] = await Promise.all([
        fetch('/api/club?endpoint=announcements'),
        fetch('/api/club?endpoint=info')
      ])

      if (announcementsRes.ok) {
        const data = await announcementsRes.json()
        setAnnouncements(data.announcements)
      }

      if (clubRes.ok) {
        const data = await clubRes.json()
        setClubInfo(data)
      }
    } catch (error) {
      console.error('Error fetching data:', error)
    } finally {
      setLoading(false)
    }
  }

  const createAnnouncement = async () => {
    if (!newAnnouncement.title.trim() || !newAnnouncement.content.trim()) {
      return
    }

    setSubmitting(true)

    try {
      const response = await fetch('/api/club?endpoint=announcements', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(newAnnouncement),
      })

      if (response.ok) {
        setNewAnnouncement({ title: '', content: '', priority: 'normal' })
        setShowCreateForm(false)
        await fetchData() // Refresh announcements
      }
    } catch (error) {
      console.error('Error creating announcement:', error)
    } finally {
      setSubmitting(false)
    }
  }

  const deleteAnnouncement = async (id: string) => {
    if (!confirm('Are you sure you want to delete this announcement?')) {
      return
    }

    try {
      const response = await fetch(`/api/club/announcements/${id}`, {
        method: 'DELETE',
      })

      if (response.ok) {
        await fetchData() // Refresh announcements
      }
    } catch (error) {
      console.error('Error deleting announcement:', error)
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

  // Sort announcements: pinned first, then by priority, then by date
  const sortedAnnouncements = [...announcements].sort((a, b) => {
    if (a.pinned && !b.pinned) return -1
    if (!a.pinned && b.pinned) return 1
    
    const priorityOrder = { urgent: 0, high: 1, normal: 2 }
    if (priorityOrder[a.priority] !== priorityOrder[b.priority]) {
      return priorityOrder[a.priority] - priorityOrder[b.priority]
    }
    
    return new Date(b.createdAt).getTime() - new Date(a.createdAt).getTime()
  })

  return (
    <Layout>
      <div className="container mx-auto px-4 py-8">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-3xl font-bold mb-2">Club Announcements</h1>
          <div className="text-gray-600">
            <span className="hover:text-blue-600 cursor-pointer" onClick={() => router.push('/portal')}>
              Portal
            </span>
            <span className="mx-2">/</span>
            <span className="hover:text-blue-600 cursor-pointer" onClick={() => router.push('/c/club')}>
              Club Space
            </span>
            <span className="mx-2">/</span>
            <span className="font-semibold">Announcements</span>
          </div>
        </div>

        {/* Stats */}
        <div className="grid md:grid-cols-3 gap-4 mb-8">
          <Card>
            <CardHeader className="pb-3">
              <CardTitle className="text-lg flex items-center gap-2">
                <Megaphone className="h-5 w-5" />
                Total Announcements
              </CardTitle>
            </CardHeader>
            <CardContent>
              <p className="text-2xl font-bold">{announcements.length}</p>
            </CardContent>
          </Card>

          <Card>
            <CardHeader className="pb-3">
              <CardTitle className="text-lg flex items-center gap-2">
                <Calendar className="h-5 w-5" />
                This Week
              </CardTitle>
            </CardHeader>
            <CardContent>
              <p className="text-2xl font-bold">
                {announcements.filter(a => {
                  const weekAgo = new Date()
                  weekAgo.setDate(weekAgo.getDate() - 7)
                  return new Date(a.createdAt) > weekAgo
                }).length}
              </p>
            </CardContent>
          </Card>

          <Card>
            <CardHeader className="pb-3">
              <CardTitle className="text-lg flex items-center gap-2">
                <User className="h-5 w-5" />
                Urgent/High Priority
              </CardTitle>
            </CardHeader>
            <CardContent>
              <p className="text-2xl font-bold">
                {announcements.filter(a => a.priority === 'urgent' || a.priority === 'high').length}
              </p>
            </CardContent>
          </Card>
        </div>

        {/* Create Announcement (Admin Only) */}
        {clubInfo?.isAdmin && (
          <Card className="mb-8">
            <CardHeader>
              <CardTitle className="flex items-center justify-between">
                <span>Create Announcement</span>
                {!showCreateForm && (
                  <Button onClick={() => setShowCreateForm(true)} size="sm">
                    <Plus className="h-4 w-4 mr-1" />
                    New Announcement
                  </Button>
                )}
              </CardTitle>
            </CardHeader>
            {showCreateForm && (
              <CardContent>
                <div className="space-y-4">
                  <div>
                    <label className="block text-sm font-medium mb-1">Title</label>
                    <Input
                      value={newAnnouncement.title}
                      onChange={(e) => setNewAnnouncement({ ...newAnnouncement, title: e.target.value })}
                      placeholder="Announcement title..."
                      maxLength={100}
                    />
                  </div>
                  
                  <div>
                    <label className="block text-sm font-medium mb-1">Content</label>
                    <Textarea
                      value={newAnnouncement.content}
                      onChange={(e) => setNewAnnouncement({ ...newAnnouncement, content: e.target.value })}
                      placeholder="Announcement content..."
                      rows={4}
                      maxLength={1000}
                    />
                  </div>

                  <div>
                    <label className="block text-sm font-medium mb-1">Priority</label>
                    <select
                      value={newAnnouncement.priority}
                      onChange={(e) => setNewAnnouncement({ 
                        ...newAnnouncement, 
                        priority: e.target.value as 'normal' | 'high' | 'urgent' 
                      })}
                      className="w-full p-2 border rounded-md"
                    >
                      <option value="normal">Normal</option>
                      <option value="high">High</option>
                      <option value="urgent">Urgent</option>
                    </select>
                  </div>

                  <div className="flex gap-2">
                    <Button 
                      onClick={createAnnouncement} 
                      disabled={submitting || !newAnnouncement.title.trim() || !newAnnouncement.content.trim()}
                    >
                      {submitting ? 'Creating...' : 'Create Announcement'}
                    </Button>
                    <Button 
                      variant="outline" 
                      onClick={() => {
                        setShowCreateForm(false)
                        setNewAnnouncement({ title: '', content: '', priority: 'normal' })
                      }}
                    >
                      Cancel
                    </Button>
                  </div>
                </div>
              </CardContent>
            )}
          </Card>
        )}

        {/* Announcements List */}
        {sortedAnnouncements.length === 0 ? (
          <Alert>
            <AlertDescription>
              No announcements have been posted yet.
            </AlertDescription>
          </Alert>
        ) : (
          <div className="space-y-4">
            {sortedAnnouncements.map((announcement) => (
              <Announcement
                key={announcement.id}
                announcement={announcement}
                isAdmin={clubInfo?.isAdmin || false}
                onDelete={deleteAnnouncement}
              />
            ))}
          </div>
        )}
      </div>
    </Layout>
  )
}