import React from 'react'
import { Badge } from '@/components/ui/badge'

interface ClubHeaderProps {
  clubName: string
  clubLogo?: string
  memberCount: number
  isValidated?: boolean
}

export const ClubHeader: React.FC<ClubHeaderProps> = ({
  clubName,
  clubLogo,
  memberCount,
  isValidated = false
}) => {
  return (
    <div className="bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg p-6 mb-8">
      <div className="flex items-center justify-between">
        <div className="flex items-center gap-4">
          {clubLogo ? (
            <img 
              src={clubLogo} 
              alt={clubName} 
              className="w-16 h-16 rounded-lg bg-white p-1"
            />
          ) : (
            <div className="w-16 h-16 rounded-lg bg-white/20 flex items-center justify-center">
              <span className="text-2xl font-bold">
                {clubName.charAt(0).toUpperCase()}
              </span>
            </div>
          )}
          <div>
            <h1 className="text-2xl font-bold flex items-center gap-2">
              {clubName}
              {isValidated && (
                <Badge variant="secondary" className="bg-green-500 text-white">
                  Verified
                </Badge>
              )}
            </h1>
            <p className="opacity-90">{memberCount} members</p>
          </div>
        </div>
      </div>
    </div>
  )
}