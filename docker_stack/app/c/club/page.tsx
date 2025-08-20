'use client'

import { useState, useEffect, useRef, FormEvent } from 'react'
import { useRouter } from 'next/navigation'
import Layout from '@/components/layout/Layout'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Alert, AlertDescription } from '@/components/ui/alert'
import { AlertCircle, Send, Users, MessageSquare, Megaphone } from 'lucide-react'

interface Message {
  id: string
  userId: number
  username: string
  content: string
  timestamp: Date
  isSystem?: boolean
}

interface ClubInfo {
  clubId: number
  clubName: string
  clubSpaceEnabled: boolean
}

export default function ClubSpacePage() {
  const router = useRouter()
  const [loading, setLoading] = useState(true)
  const [messages, setMessages] = useState<Message[]>([])
  const [newMessage, setNewMessage] = useState('')
  const [clubInfo, setClubInfo] = useState<ClubInfo | null>(null)
  const [sendingMessage, setSendingMessage] = useState(false)
  const messagesEndRef = useRef<HTMLDivElement>(null)
  const [autoScroll, setAutoScroll] = useState(true)

  useEffect(() => {
    fetchClubInfo()
  }, [])

  useEffect(() => {
    if (clubInfo?.clubSpaceEnabled) {
      // Fetch messages initially
      fetchMessages()
      
      // Poll for new messages every 300ms (matching PHP implementation)
      const interval = setInterval(fetchMessages, 300)
      
      return () => clearInterval(interval)
    }
  }, [clubInfo])

  useEffect(() => {
    if (autoScroll) {
      scrollToBottom()
    }
  }, [messages])

  const fetchClubInfo = async () => {
    try {
      const response = await fetch('/api/club?endpoint=info')
      if (response.ok) {
        const data = await response.json()
        setClubInfo(data)
      } else if (response.status === 403) {
        // Club space disabled
        router.push('/portal')
      }
    } catch (error) {
      console.error('Error fetching club info:', error)
    } finally {
      setLoading(false)
    }
  }

  const fetchMessages = async () => {
    try {
      const response = await fetch('/api/club?endpoint=messages')
      if (response.ok) {
        const data = await response.json()
        setMessages(data.messages)
      }
    } catch (error) {
      console.error('Error fetching messages:', error)
    }
  }

  const sendMessage = async (e: FormEvent) => {
    e.preventDefault()
    
    if (!newMessage.trim() || sendingMessage) return
    
    setSendingMessage(true)
    
    try {
      const response = await fetch('/api/club?endpoint=messages', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ message: newMessage }),
      })
      
      if (response.ok) {
        setNewMessage('')
        // Fetch messages immediately after sending
        await fetchMessages()
      }
    } catch (error) {
      console.error('Error sending message:', error)
    } finally {
      setSendingMessage(false)
    }
  }

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' })
  }

  const handleScroll = (e: React.UIEvent<HTMLDivElement>) => {
    const { scrollTop, scrollHeight, clientHeight } = e.currentTarget
    const isNearBottom = scrollHeight - scrollTop - clientHeight < 100
    setAutoScroll(isNearBottom)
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

  if (!clubInfo?.clubSpaceEnabled) {
    return (
      <Layout>
        <div className="container mx-auto px-4 py-8">
          <Alert className="border-red-200 bg-red-50">
            <AlertCircle className="h-4 w-4 text-red-600" />
            <AlertDescription className="text-red-800">
              Club space is currently disabled. Please contact your administrators.
            </AlertDescription>
          </Alert>
        </div>
      </Layout>
    )
  }

  return (
    <Layout>
      <div className="container mx-auto px-4 py-8">
        {/* Header */}
        <div className="mb-8">
          <h1 className="text-3xl font-bold mb-2">Club Space</h1>
          <div className="text-gray-600">
            <span className="hover:text-blue-600 cursor-pointer" onClick={() => router.push('/portal')}>
              Portal
            </span>
            <span className="mx-2">/</span>
            <span className="font-semibold">Club Space</span>
          </div>
        </div>

        {/* Quick Links */}
        <div className="grid md:grid-cols-3 gap-4 mb-8">
          <Card className="cursor-pointer hover:shadow-md transition-shadow" onClick={() => router.push('/c/club/members')}>
            <CardHeader className="pb-3">
              <CardTitle className="text-lg flex items-center gap-2">
                <Users className="h-5 w-5" />
                Member Directory
              </CardTitle>
            </CardHeader>
            <CardContent>
              <p className="text-sm text-gray-600">View all club members</p>
            </CardContent>
          </Card>

          <Card className="cursor-pointer hover:shadow-md transition-shadow" onClick={() => router.push('/c/club/announcements')}>
            <CardHeader className="pb-3">
              <CardTitle className="text-lg flex items-center gap-2">
                <Megaphone className="h-5 w-5" />
                Announcements
              </CardTitle>
            </CardHeader>
            <CardContent>
              <p className="text-sm text-gray-600">Latest club updates</p>
            </CardContent>
          </Card>

          <Card>
            <CardHeader className="pb-3">
              <CardTitle className="text-lg flex items-center gap-2">
                <MessageSquare className="h-5 w-5" />
                Chat Activity
              </CardTitle>
            </CardHeader>
            <CardContent>
              <p className="text-sm text-gray-600">{messages.length} messages today</p>
            </CardContent>
          </Card>
        </div>

        {/* Chat Box */}
        <Card className="max-w-5xl mx-auto">
          <CardHeader>
            <CardTitle>Club Chat Room</CardTitle>
          </CardHeader>
          <CardContent>
            <div 
              className="bg-gray-50 rounded-lg p-4 h-[600px] overflow-y-auto mb-4"
              onScroll={handleScroll}
            >
              {messages.length === 0 ? (
                <div className="text-center text-gray-500 mt-8">
                  No messages yet. Start the conversation!
                </div>
              ) : (
                messages.map((message) => (
                  <div key={message.id} className="mb-3">
                    {message.isSystem ? (
                      <div className="text-center text-gray-500 text-sm italic">
                        {message.content}
                      </div>
                    ) : (
                      <div>
                        <span className="font-semibold text-blue-600">
                          {message.username}
                        </span>
                        <span className="text-gray-500 text-sm ml-2">
                          {new Date(message.timestamp).toLocaleTimeString()}
                        </span>
                        <div className="text-gray-800 mt-1">{message.content}</div>
                      </div>
                    )}
                  </div>
                ))
              )}
              <div ref={messagesEndRef} />
            </div>

            {/* Message Input */}
            <form onSubmit={sendMessage} className="flex gap-2">
              <Input
                type="text"
                placeholder="Type your message..."
                value={newMessage}
                onChange={(e) => setNewMessage(e.target.value)}
                disabled={sendingMessage}
                className="flex-1"
                maxLength={500}
              />
              <Button type="submit" disabled={sendingMessage || !newMessage.trim()}>
                <Send className="h-4 w-4" />
              </Button>
            </form>

            {/* Auto-scroll indicator */}
            {!autoScroll && messages.length > 0 && (
              <Button
                variant="secondary"
                size="sm"
                className="mt-2"
                onClick={() => {
                  setAutoScroll(true)
                  scrollToBottom()
                }}
              >
                Scroll to bottom
              </Button>
            )}
          </CardContent>
        </Card>

        {/* Archive Link */}
        <div className="text-center mt-4">
          <a 
            href={`/c/chatrooms/archives/ROOM_${clubInfo.clubId}`}
            target="_blank"
            rel="noopener noreferrer"
            className="text-blue-600 hover:underline text-sm"
          >
            View message archive
          </a>
        </div>
      </div>
    </Layout>
  )
}