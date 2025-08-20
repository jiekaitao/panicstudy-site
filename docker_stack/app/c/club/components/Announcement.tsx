import React from 'react'
import { Card, CardContent, CardHeader } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { AlertCircle, Clock, Pin, Trash2, User } from 'lucide-react'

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

interface AnnouncementProps {
  announcement: AnnouncementType
  isAdmin: boolean
  onDelete: (id: string) => void
}

export const Announcement: React.FC<AnnouncementProps> = ({
  announcement,
  isAdmin,
  onDelete
}) => {
  const getPriorityColor = (priority: string) => {
    switch (priority) {
      case 'urgent':
        return 'bg-red-100 text-red-800 border-red-200'
      case 'high':
        return 'bg-orange-100 text-orange-800 border-orange-200'
      default:
        return 'bg-gray-100 text-gray-800 border-gray-200'
    }
  }

  const getPriorityIcon = (priority: string) => {
    if (priority === 'urgent' || priority === 'high') {
      return <AlertCircle className="h-4 w-4" />
    }
    return null
  }

  const formatDate = (date: Date) => {
    const now = new Date()
    const announcementDate = new Date(date)
    const diffInHours = (now.getTime() - announcementDate.getTime()) / (1000 * 60 * 60)
    
    if (diffInHours < 1) {
      return 'Just now'
    } else if (diffInHours < 24) {
      return `${Math.floor(diffInHours)} hours ago`
    } else if (diffInHours < 168) { // 7 days
      return `${Math.floor(diffInHours / 24)} days ago`
    } else {
      return announcementDate.toLocaleDateString()
    }
  }

  return (
    <Card className={`${announcement.priority === 'urgent' ? 'border-red-300' : ''} ${announcement.pinned ? 'border-blue-300' : ''}`}>
      <CardHeader className="pb-3">
        <div className="flex items-start justify-between">
          <div className="flex-1">
            <div className="flex items-center gap-2 mb-1">
              {announcement.pinned && (
                <Pin className="h-4 w-4 text-blue-600" />
              )}
              <h3 className="font-semibold text-lg">{announcement.title}</h3>
              <Badge 
                variant="outline" 
                className={`text-xs ${getPriorityColor(announcement.priority)}`}
              >
                <span className="flex items-center gap-1">
                  {getPriorityIcon(announcement.priority)}
                  {announcement.priority.charAt(0).toUpperCase() + announcement.priority.slice(1)}
                </span>
              </Badge>
            </div>
            
            <div className="flex items-center gap-4 text-sm text-gray-600">
              <span className="flex items-center gap-1">
                <User className="h-3 w-3" />
                {announcement.authorName}
              </span>
              <span className="flex items-center gap-1">
                <Clock className="h-3 w-3" />
                {formatDate(announcement.createdAt)}
              </span>
            </div>
          </div>
          
          {isAdmin && (
            <Button
              variant="ghost"
              size="sm"
              onClick={() => onDelete(announcement.id)}
              className="text-red-600 hover:text-red-700 hover:bg-red-50"
            >
              <Trash2 className="h-4 w-4" />
            </Button>
          )}
        </div>
      </CardHeader>
      
      <CardContent>
        <p className="text-gray-700 whitespace-pre-wrap">{announcement.content}</p>
      </CardContent>
    </Card>
  )
}