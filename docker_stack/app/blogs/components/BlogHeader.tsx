interface BlogHeaderProps {
  title: string
  subtitle: string
  author: {
    name: string
    bio?: string
    club_id?: number
  }
  publishedAt: string
  backgroundUrl?: string
  backgroundCredit?: string
}

export default function BlogHeader({
  title,
  subtitle,
  author,
  publishedAt,
  backgroundUrl,
  backgroundCredit
}: BlogHeaderProps) {
  const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    })
  }

  // Generate background based on title hash
  const getBackgroundImage = () => {
    if (backgroundUrl) return backgroundUrl

    const backgrounds = [
      { url: 'https://images.unsplash.com/photo-1602464729960-f95937746b68?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=927&q=80', credit: 'Jené Stephaniuk' },
      { url: 'https://images.unsplash.com/photo-1608501821300-4f99e58bba77?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1287&q=80', credit: 'Pawel Czerwinski' },
      { url: 'https://images.unsplash.com/photo-1563089145-599997674d42?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2340&q=80', credit: 'Jr Korpa' },
      { url: 'https://images.unsplash.com/photo-1541512416146-3cf58d6b27cc?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1337&q=80', credit: 'Steve Johnson' },
      { url: 'https://images.unsplash.com/photo-1602532305019-3dbbd482dae9?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=3024&q=80', credit: 'Jené Stephaniuk' },
      { url: 'https://images.unsplash.com/photo-1533050401931-2900b7627a11?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=2180&q=80', credit: 'Steve Johnson' }
    ]

    // Calculate hash from title
    let hash = 0
    for (let i = 0; i < title.length; i++) {
      hash += title.charCodeAt(i)
    }
    const index = hash % backgrounds.length

    return backgrounds[index]
  }

  const background = getBackgroundImage()

  return (
    <section
      className="section-hero inner-page bg-image"
      style={{
        backgroundImage: `url('${background.url}')`,
        backgroundColor: '#303030',
        backgroundBlendMode: 'multiply',
        borderBottomRightRadius: '120px 120px',
        borderBottomLeftRadius: '120px 120px',
        position: 'relative'
      }}
      id="home-section"
    >
      {!backgroundUrl && (
        <span
          style={{
            position: 'absolute',
            right: '120px',
            top: '400px',
            color: 'white',
            opacity: 0.7,
            fontSize: '0.8em'
          }}
        >
          Credit: {background.credit} (Unsplash)
        </span>
      )}
      
      <div className="container" style={{ position: 'relative', right: '100px' }}>
        <br />
        <br />

        <h1 className="text-white animate__animated animate__fadeIn">
          {title}
        </h1>
        <p
          style={{ fontSize: '1.5em', color: 'white' }}
          className="animate__animated animate__fadeIn animate__delay-1s"
        >
          {subtitle}
        </p>
        <br />

        <div
          className="animate__animated animate__fadeIn animate__delay-2s"
          style={{ opacity: 0, animationFillMode: 'forwards' }}
        >
          <br />
          <span className="slash" style={{ color: '#a1a1a1' }}>
            A blog post by
          </span>
          <span style={{ color: 'white' }}> {author.name}</span>
          <span className="mx-2 slash">•</span>
          <span className="text-white">{formatDate(publishedAt)}</span>
        </div>
      </div>
    </section>
  )
}