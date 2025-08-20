# PanicStudy Next.js Application

This is the Next.js 14 version of the PanicStudy tutoring platform, migrated from PHP to provide better performance, type safety, and modern development experience.

## Getting Started

### Prerequisites

- Node.js 18.17 or later
- MySQL 8.0 or later
- SendGrid API key for email functionality

### Installation

1. Install dependencies:
```bash
npm install
```

2. Set up environment variables:
```bash
cp .env.example .env
```
Then edit `.env` with your actual configuration values.

3. Set up the database:
```bash
# Generate Prisma client
npm run prisma:generate

# Push the database schema
npm run prisma:db:push

# Or run migrations (in production)
npm run prisma:migrate:dev
```

4. Run the development server:
```bash
npm run dev
```

Open [http://localhost:3000](http://localhost:3000) with your browser to see the result.

## Scripts

- `npm run dev` - Start development server
- `npm run build` - Build for production
- `npm run start` - Start production server
- `npm run lint` - Run ESLint
- `npm run type-check` - Run TypeScript type checking
- `npm run prisma:studio` - Open Prisma Studio for database management

## Project Structure

```
docker_stack/
├── app/              # Next.js 14 app directory
├── components/       # Reusable React components
├── lib/             # Utility functions and configurations
├── prisma/          # Database schema and migrations
├── public/          # Static assets
├── styles/          # Global styles
└── types/           # TypeScript type definitions
```

## Features

- **Authentication**: NextAuth.js with credential-based login
- **Database**: Prisma ORM with MySQL
- **Email**: SendGrid integration
- **Real-time**: Socket.io for chat functionality
- **UI**: Bootstrap 5 with React Bootstrap components
- **Type Safety**: Full TypeScript support

## Migration Notes

This Next.js application maintains the same functionality as the PHP version while providing:
- Better performance with server-side rendering
- Type safety with TypeScript
- Modern React patterns
- Improved developer experience
- Better scalability

## Security

- Environment variables for sensitive data
- NextAuth.js for secure authentication
- Middleware protection for routes
- CSRF protection built into Next.js
- Secure headers configuration

## Deployment

The application can be deployed to various platforms:
- Vercel (recommended)
- AWS
- Google Cloud
- Any Node.js hosting platform

For production deployment, ensure all environment variables are properly configured and run `npm run build` before starting the server.