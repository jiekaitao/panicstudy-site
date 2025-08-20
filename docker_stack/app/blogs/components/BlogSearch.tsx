'use client'

import { useState, useEffect, useRef } from 'react'
import { useRouter } from 'next/navigation'
import $ from 'jquery'
import '../jquery-ui.css'

interface BlogSearchProps {
  initialQuery?: string
}

export default function BlogSearch({ initialQuery = '' }: BlogSearchProps) {
  const router = useRouter()
  const [query, setQuery] = useState(initialQuery)
  const [showButton, setShowButton] = useState(false)
  const searchRef = useRef<HTMLInputElement>(null)

  useEffect(() => {
    // Dynamically load jQuery UI for autocomplete
    const loadJQueryUI = async () => {
      if (typeof window !== 'undefined' && searchRef.current) {
        // @ts-ignore
        if (!$.ui) {
          await import('jquery-ui/dist/jquery-ui')
        }
        
        $(searchRef.current).autocomplete({
          source: async (request: any, response: any) => {
            try {
              const res = await fetch(`/api/blogs/search?term=${encodeURIComponent(request.term)}`)
              const data = await res.json()
              response(data)
            } catch (error) {
              response([])
            }
          },
          select: (event: any, ui: any) => {
            setQuery(ui.item.value)
            handleSearch(ui.item.value)
          }
        })
      }
    }

    loadJQueryUI()

    return () => {
      // Cleanup autocomplete
      if (searchRef.current && typeof $ !== 'undefined' && $.ui) {
        try {
          $(searchRef.current).autocomplete('destroy')
        } catch (e) {
          // Ignore errors during cleanup
        }
      }
    }
  }, [])

  const handleSearch = (searchQuery?: string) => {
    const queryToSearch = searchQuery || query
    if (queryToSearch.trim()) {
      router.push(`/blogs/search?query=${encodeURIComponent(queryToSearch)}`)
    }
  }

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    handleSearch()
  }

  const handleFocus = () => {
    setShowButton(true)
    
    // Animate search bar
    $(searchRef.current).animate({ width: '60%' }, 200)
    
    // Fade in button after animation
    setTimeout(() => {
      $('#search-button').fadeIn(500)
    }, 200)
    
    // Fade out other elements
    $('.translucent').animate({ opacity: 0.05 }, 200)
  }

  const handleBlur = () => {
    // Don't hide if clicking on the button
    setTimeout(() => {
      setShowButton(false)
      
      $('#search-button').fadeOut(300)
      
      setTimeout(() => {
        $(searchRef.current).animate({ width: '91.75%' }, 300)
      }, 400)
      
      $('.translucent').animate({ opacity: 1 }, 300)
    }, 200)
  }

  return (
    <form onSubmit={handleSubmit}>
      <div style={{ alignItems: 'center', display: 'flex' }}>
        <input
          ref={searchRef}
          type="text"
          style={{ width: '91.75%' }}
          id="search"
          className="form-control"
          placeholder="Search for blogs..."
          value={query}
          onChange={(e) => setQuery(e.target.value)}
          onFocus={handleFocus}
          onBlur={handleBlur}
        />
        <button
          type="submit"
          className="btn btn-dark btn-md px-4"
          style={{
            display: showButton ? 'block' : 'none',
            height: '80%',
            marginBottom: '15px',
            marginLeft: '60px',
            width: '300px',
            backgroundColor: 'seagreen'
          }}
          id="search-button"
        >
          Search
        </button>
      </div>
    </form>
  )
}