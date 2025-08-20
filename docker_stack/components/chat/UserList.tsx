'use client';

import styles from './UserList.module.css';

interface Participant {
  id: number;
  userId: number;
  user: {
    id: number;
    username: string;
    name: string;
  };
  role: string;
  isOnline: boolean;
  lastSeen: string;
  nickname?: string;
  color?: string;
}

interface UserListProps {
  participants: Participant[];
  currentUserId: number;
  onUserClick?: (userId: number) => void;
}

export default function UserList({ 
  participants, 
  currentUserId,
  onUserClick 
}: UserListProps) {
  // Sort participants: online first, then by role (admin > moderator > member)
  const sortedParticipants = [...participants].sort((a, b) => {
    if (a.isOnline !== b.isOnline) {
      return a.isOnline ? -1 : 1;
    }
    
    const roleOrder = { admin: 0, moderator: 1, member: 2 };
    return (roleOrder[a.role as keyof typeof roleOrder] || 2) - 
           (roleOrder[b.role as keyof typeof roleOrder] || 2);
  });

  const onlineCount = participants.filter(p => p.isOnline).length;

  return (
    <div className={styles.container}>
      <div className={styles.header}>
        <h4>Users ({onlineCount} online)</h4>
      </div>

      <div className={styles.userList}>
        {sortedParticipants.map((participant) => {
          const displayName = participant.nickname || 
                            participant.user.name || 
                            participant.user.username;
          const isCurrentUser = participant.userId === currentUserId;

          return (
            <div
              key={participant.id}
              className={`${styles.user} ${isCurrentUser ? styles.currentUser : ''}`}
              onClick={() => onUserClick?.(participant.userId)}
            >
              <div className={styles.userStatus}>
                <span 
                  className={`${styles.statusDot} ${
                    participant.isOnline ? styles.online : styles.offline
                  }`}
                />
              </div>

              <div className={styles.userInfo}>
                <span 
                  className={styles.userName}
                  style={{ color: participant.color }}
                >
                  {displayName}
                  {isCurrentUser && ' (You)'}
                </span>

                {participant.role !== 'member' && (
                  <span className={styles[`${participant.role}Badge`]}>
                    {participant.role.toUpperCase()}
                  </span>
                )}
              </div>

              {!participant.isOnline && (
                <span className={styles.lastSeen}>
                  Last seen: {new Date(participant.lastSeen).toLocaleTimeString()}
                </span>
              )}
            </div>
          );
        })}
      </div>
    </div>
  );
}