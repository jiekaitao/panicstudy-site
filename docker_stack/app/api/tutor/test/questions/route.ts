import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';

// Test questions data
const testQuestions = {
  response_code: 0,
  results: [
    {
      category: "5.1",
      type: "multiple",
      difficulty: "easy",
      question: "What does PSP stand for?",
      correct_answer: "Personal Study Plan",
      incorrect_answers: [
        "Personalized Student Plan",
        "Personal Study Session",
        "Personalized Study Plan"
      ]
    },
    {
      category: "5.1",
      type: "multiple",
      difficulty: "hard",
      question: "What section is SAT® question 3.5.1 in?",
      correct_answer: "None of the above",
      incorrect_answers: [
        "Math (No Calc)",
        "Grammar",
        "Math (Calc)",
        "Reading"
      ]
    },
    {
      category: "2.2",
      type: "multiple",
      difficulty: "easy",
      question: "What does the acronym, ASF, stand for?",
      correct_answer: "Active Studying, Spaced Repetition, and Feynman Technique",
      incorrect_answers: [
        "Active Participation, Spaced Repetition, and Feynman Technique",
        "Automatic Participation, Single Speaker, Fair Points",
        "Automatic Participation, Switching Tutors, Fair Points"
      ]
    },
    {
      category: "5.2",
      type: "multiple",
      difficulty: "hard",
      question: "You share your screen, which contains question 3.2.12, a question that Jack, one of your tutees, got wrong before. You ask the group to attempt the question on the screen. Jack gets the question completely wrong while the three other peer tutees got the question right. In the PSP manager, what colors do you mark for whom? (Assuming that you didn't prompt someone who got it right to elaborate on his/her answer.)",
      correct_answer: "Mark a red for Jack and green for the others.",
      incorrect_answers: [
        "Mark a purple for Jack and greens for the others.",
        "Mark a yellow for Jack and a green for the others.",
        "Mark a red for Jack and a purple for the others."
      ]
    },
    {
      category: "5.2",
      type: "multiple",
      difficulty: "hard",
      question: "What should you be doing while your tutor counterpart is tutoring?",
      correct_answer: "Open up the next question and prepare to screenshare/show it.",
      incorrect_answers: [
        "Find another good question that best matches the test aptitude of your tutees.",
        "Refresh the question pool.",
        "Refresh the question pool and take a break."
      ]
    },
    {
      category: "5.2",
      type: "multiple",
      difficulty: "hard",
      question: "You screen-share up question 5.4.28. In the virtual meeting chat, Larry private messages you the correct answer. You give him a chance to use the Feynman technique by asking him to explain his answer. He explained it perfectly. You noticed that Sarah messaged you an answer that was off by a single decimal place. What colors do you mark for these tutees in their PSPs?",
      correct_answer: "Green for Larry, Yellow for Sarah",
      incorrect_answers: [
        "Purple for Larry, Yellow for Sarah",
        "Green for Larry, Purple for Sarah",
        "Green for Larry, Red for Sarah",
        "Purple for Sarah, Green for Larry"
      ]
    },
    {
      category: "3.3",
      type: "multiple",
      difficulty: "easy",
      question: "You've been matched with a tutoring session. What should you do before the session?",
      correct_answer: "Start a conversation in the session group chat. Arrange a good time for everybody. Figure out the meeting location and copy and paste the zoom link into the virtual meeting link box in the session editor.",
      incorrect_answers: [
        "Email your tutees and your peer tutor using their provided emails. Arrange a good time for everybody.",
        "Email your peer tutor for a common convenient time, then send the time to your tutees via the session group chat.",
        "Email your peer tutor for a common convenient time, then send the time to your tutees via the provided emails."
      ]
    },
    {
      category: "5.2",
      type: "multiple",
      difficulty: "easy",
      question: "What is included in a session's question pool?",
      correct_answer: "All of the tutees' past questions that are due for repetition, specific questions that your tutees want to go over, and some filler questions that Panic Study adds.",
      incorrect_answers: [
        "Tutee-specific questions that were suggested by a computer algorithm as well as notoriously difficult questions that tutees typically struggle with.",
        "Questions that you and your peer tutor pick.",
        "All of your tutees' past questions, specific questions, and enough questions to fill the rest of the 30 question pool."
      ]
    },
    {
      category: "2.3",
      type: "boolean",
      difficulty: "easy",
      question: "Marking a question purple in one's PSP archives that question.",
      correct_answer: "True",
      incorrect_answers: ["False"]
    }
  ]
};

export async function GET(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }
    
    return NextResponse.json(testQuestions);
    
  } catch (error) {
    console.error('Error fetching questions:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}