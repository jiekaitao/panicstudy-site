'use client'

import { useState, useEffect } from 'react'
import { useRouter } from 'next/navigation'
import Layout from '@/components/layout/Layout'
import { MemberCard } from '../components/MemberCard'
import { Input } from '@/components/ui/input'
import { Badge } from '@/components/ui/badge'
import { Search, Users } from 'lucide-react'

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

interface ClubInfo {
  clubId: number
  clubName: string
  memberCount: number
}

export default function ClubMembersPage() {
  const router = useRouter()
  const [loading, setLoading] = useState(true)
  const [members, setMembers] = useState<Member[]>([])
  const [filteredMembers, setFilteredMembers] = useState<Member[]>([])
  const [searchQuery, setSearchQuery] = useState('')
  const [clubInfo, setClubInfo] = useState<ClubInfo | null>(null)
  const [roleFilter, setRoleFilter] = useState<string>('all')

  useEffect(() => {
    fetchData()
  }, [])

  useEffect(() => {
    filterMembers()
  }, [searchQuery, roleFilter, members])

  const fetchData = async () => {
    try {
      const [membersRes, clubRes] = await Promise.all([
        fetch('/api/club/members'),
        fetch('/api/club?endpoint=info')
      ])

      if (membersRes.ok) {
        const data = await membersRes.json()
        setMembers(data.members)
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

  const filterMembers = () => {
    let filtered = members

    // Filter by search query
    if (searchQuery) {
      filtered = filtered.filter(member =>
        member.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
        member.username.toLowerCase().includes(searchQuery.toLowerCase()) ||
        member.email.toLowerCase().includes(searchQuery.toLowerCase())
      )
    }

    // Filter by role
    if (roleFilter !== 'all') {
      filtered = filtered.filter(member => member.role === roleFilter)
    }

    setFilteredMembers(filtered)
  }

  const getRoleColor = (role: string) => {
    switch (role) {
      case 'admin':
        return 'bg-red-100 text-red-800'
      case 'tutor':
        return 'bg-blue-100 text-blue-800'
      default:
        return 'bg-gray-100 text-gray-800'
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
          <h1 className="text-3xl font-bold mb-2">Club Members</h1>
          <div className="text-gray-600">
            <span className="hover:text-blue-600 cursor-pointer" onClick={() => router.push('/portal')}>
              Portal
            </span>
            <span className="mx-2">/</span>
            <span className="hover:text-blue-600 cursor-pointer" onClick={() => router.push('/c/club')}>
              Club Space
            </span>
            <span className="mx-2">/</span>
            <span className="font-semibold">Members</span>
          </div>
        </div>

        {/* Stats */}
        <div className="grid md:grid-cols-4 gap-4 mb-8">
          <div className="bg-white rounded-lg shadow p-4">
            <div className="flex items-center gap-3">
              <Users className="h-8 w-8 text-blue-500" />
              <div>
                <p className="text-2xl font-bold">{members.length}</p>
                <p className="text-sm text-gray-600">Total Members</p>
              </div>
            </div>
          </div>
          
          <div className="bg-white rounded-lg shadow p-4">
            <div className="flex items-center gap-3">
              <div className="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                <span className="text-red-600 font-bold">A</span>
              </div>
              <div>
                <p className="text-2xl font-bold">
                  {members.filter(m => m.role === 'admin').length}
                </p>
                <p className="text-sm text-gray-600">Administrators</p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-4">
            <div className="flex items-center gap-3">
              <div className="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                <span className="text-blue-600 font-bold">T</span>
              </div>
              <div>
                <p className="text-2xl font-bold">
                  {members.filter(m => m.role === 'tutor').length}
                </p>
                <p className="text-sm text-gray-600">Tutors</p>
              </div>
            </div>
          </div>

          <div className="bg-white rounded-lg shadow p-4">
            <div className="flex items-center gap-3">
              <div className="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center">
                <span className="text-gray-600 font-bold">M</span>
              </div>
              <div>
                <p className="text-2xl font-bold">
                  {members.filter(m => m.role === 'member').length}
                </p>
                <p className="text-sm text-gray-600">Members</p>
              </div>
            </div>
          </div>
        </div>

        {/* Filters */}
        <div className="mb-6 flex flex-col md:flex-row gap-4">
          <div className="relative flex-1">
            <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 h-5 w-5" />
            <Input
              type="text"
              placeholder="Search members by name, username, or email..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pl-10"
            />
          </div>
          
          <div className="flex gap-2">
            <Badge
              variant={roleFilter === 'all' ? 'default' : 'outline'}
              className="cursor-pointer px-4 py-2"
              onClick={() => setRoleFilter('all')}
            >
              All ({members.length})
            </Badge>
            <Badge
              variant={roleFilter === 'admin' ? 'default' : 'outline'}
              className={`cursor-pointer px-4 py-2 ${roleFilter === 'admin' ? 'bg-red-500' : ''}`}
              onClick={() => setRoleFilter('admin')}
            >
              Admins ({members.filter(m => m.role === 'admin').length})
            </Badge>
            <Badge
              variant={roleFilter === 'tutor' ? 'default' : 'outline'}
              className={`cursor-pointer px-4 py-2 ${roleFilter === 'tutor' ? 'bg-blue-500' : ''}`}
              onClick={() => setRoleFilter('tutor')}
            >
              Tutors ({members.filter(m => m.role === 'tutor').length})
            </Badge>
            <Badge
              variant={roleFilter === 'member' ? 'default' : 'outline'}
              className="cursor-pointer px-4 py-2"
              onClick={() => setRoleFilter('member')}
            >
              Members ({members.filter(m => m.role === 'member').length})
            </Badge>
          </div>
        </div>

        {/* Members Grid */}
        {filteredMembers.length === 0 ? (
          <div className="text-center py-12 text-gray-500">
            {searchQuery || roleFilter !== 'all' 
              ? 'No members found matching your criteria.'
              : 'No members to display.'}
          </div>
        ) : (
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            {filteredMembers.map((member) => (
              <MemberCard key={member.id} member={member} />
            ))}
          </div>
        )}
      </div>
    </Layout>
  )
}