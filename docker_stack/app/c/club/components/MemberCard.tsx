import React from 'react'
import { Card, CardContent } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { User, Mail, Calendar, BookOpen } from 'lucide-react'

interface Member {
  id: number
  username: string
  name: string
  email: string
  role: 'admin' | 'tutor' | 'member'
  joinDate: Date
  tutorStatus?: 'enlisted' | 'standby' | 'tutoring'
  subjects?: string[]
}

interface MemberCardProps {
  member: Member
}

export const MemberCard: React.FC<MemberCardProps> = ({ member }) => {
  const getRoleBadgeColor = (role: string) => {
    switch (role) {
      case 'admin':
        return 'bg-red-100 text-red-800 border-red-200'
      case 'tutor':
        return 'bg-blue-100 text-blue-800 border-blue-200'
      default:
        return 'bg-gray-100 text-gray-800 border-gray-200'
    }
  }

  const getTutorStatusColor = (status?: string) => {
    switch (status) {
      case 'enlisted':
        return 'bg-green-100 text-green-800'
      case 'tutoring':
        return 'bg-purple-100 text-purple-800'
      case 'standby':
        return 'bg-orange-100 text-orange-800'
      default:
        return ''
    }
  }

  return (
    <Card className="hover:shadow-md transition-shadow">
      <CardContent className="p-4">
        <div className="flex items-start gap-3">
          <div className="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0">
            <User className="h-6 w-6 text-gray-600" />
          </div>
          
          <div className="flex-1 min-w-0">
            <div className="flex items-center gap-2 mb-1">
              <h3 className="font-semibold truncate">{member.name}</h3>
              <Badge 
                variant="outline" 
                className={`text-xs ${getRoleBadgeColor(member.role)}`}
              >
                {member.role.charAt(0).toUpperCase() + member.role.slice(1)}
              </Badge>
            </div>
            
            <p className="text-sm text-gray-600 truncate">@{member.username}</p>
            
            <div className="mt-2 space-y-1">
              <div className="flex items-center gap-2 text-xs text-gray-500">
                <Mail className="h-3 w-3" />
                <span className="truncate">{member.email}</span>
              </div>
              
              <div className="flex items-center gap-2 text-xs text-gray-500">
                <Calendar className="h-3 w-3" />
                <span>Joined {new Date(member.joinDate).toLocaleDateString()}</span>
              </div>
            </div>

            {member.role === 'tutor' && member.tutorStatus && (
              <div className="mt-2">
                <Badge className={`text-xs ${getTutorStatusColor(member.tutorStatus)}`}>
                  {member.tutorStatus.charAt(0).toUpperCase() + member.tutorStatus.slice(1)}
                </Badge>
              </div>
            )}

            {member.subjects && member.subjects.length > 0 && (
              <div className="mt-2 flex items-center gap-1 flex-wrap">
                <BookOpen className="h-3 w-3 text-gray-400" />
                {member.subjects.slice(0, 3).map((subject, index) => (
                  <Badge key={index} variant="secondary" className="text-xs">
                    {subject}
                  </Badge>
                ))}
                {member.subjects.length > 3 && (
                  <span className="text-xs text-gray-500">
                    +{member.subjects.length - 3} more
                  </span>
                )}
              </div>
            )}
          </div>
        </div>
      </CardContent>
    </Card>
  )
}